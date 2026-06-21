"""
Obtiene todos los datos de una oferta a partir de su URL.

JobSpy no incluye esta función de forma nativa; este script reutiliza
sus scrapers internos y parsea la página de la oferta.

Uso:
    python fetch_job.py "https://www.linkedin.com/jobs/view/4429568072"
    python fetch_job.py "https://es.indeed.com/viewjob?jk=c03e22011e6bfa2c"
"""
from __future__ import annotations

import argparse
import json
import re
import sys
from datetime import datetime
from urllib.parse import parse_qs, urlparse

from bs4 import BeautifulSoup

from jobspy.indeed.constant import api_headers as indeed_headers
from jobspy.linkedin import LinkedIn
from jobspy.model import DescriptionFormat, ScraperInput, Site
from jobspy.util import create_session, extract_emails_from_text, markdown_converter


def detect_site(url: str) -> str:
    host = urlparse(url).netloc.lower()
    if "linkedin.com" in host:
        return "linkedin"
    if "indeed." in host:
        return "indeed"
    if "ziprecruiter.com" in host:
        return "ziprecruiter"
    if "glassdoor." in host:
        return "glassdoor"
    raise ValueError(f"Portal no soportado: {host}")


def extract_linkedin_job_id(url: str) -> str:
    parsed = urlparse(url)
    query = parse_qs(parsed.query)

    for param in ("currentJobId", "jobId", "id"):
        if query.get(param, [None])[0] and query[param][0].isdigit():
            return query[param][0]

    path = parsed.path.rstrip("/")
    match = re.search(r"(?:/jobs/view/|/jobs/collections/[^/]+/jobs/)(\d+)", path)
    if match:
        return match.group(1)
    job_id = path.split("-")[-1]
    if job_id.isdigit():
        return job_id
    raise ValueError(f"No se pudo extraer el ID de LinkedIn de: {url}")


def extract_indeed_job_key(url: str) -> tuple[str, str]:
    parsed = urlparse(url)
    jk = parse_qs(parsed.query).get("jk", [None])[0]
    if not jk:
        raise ValueError(f"No se encontró el parámetro jk en: {url}")
    domain = parsed.netloc.replace("www.", "")
    return jk, domain


def fetch_linkedin(url: str) -> dict:
    job_id = extract_linkedin_job_id(url)
    scraper = LinkedIn()
    scraper.scraper_input = ScraperInput(
        site_type=[Site.LINKEDIN],
        description_format=DescriptionFormat.MARKDOWN,
    )

    details = scraper._get_job_details(job_id)
    response = scraper.session.get(
        f"https://www.linkedin.com/jobs/view/{job_id}", timeout=10
    )
    soup = BeautifulSoup(response.text, "html.parser")

    title_el = soup.select_one("h1.top-card-layout__title, h1.topcard__title, h1")
    company_el = soup.select_one(".topcard__org-name-link, .topcard__flavor a")
    location_el = soup.select_one(".topcard__flavor--bullet, .top-card-layout__bullet")
    if not location_el:
        for el in soup.select(".topcard__flavor"):
            text = el.get_text(strip=True)
            company_name = company_el.get_text(strip=True) if company_el else ""
            if text and text != company_name:
                location_el = el
                break
    time_el = soup.find("time")

    date_posted = None
    if time_el and time_el.get("datetime"):
        try:
            date_posted = datetime.strptime(time_el["datetime"], "%Y-%m-%d").date().isoformat()
        except ValueError:
            date_posted = time_el["datetime"]

    description = details.get("description")
    job_type = details.get("job_type")
    if job_type and hasattr(job_type, "value"):
        job_type = job_type.value[0] if job_type.value else None
    elif isinstance(job_type, list) and job_type:
        job_type = job_type[0].value[0] if hasattr(job_type[0], "value") else str(job_type[0])

    location = location_el.get_text(strip=True) if location_el else None

    return {
        "site": "linkedin",
        "id": f"li-{job_id}",
        "job_url": f"https://www.linkedin.com/jobs/view/{job_id}",
        "job_url_direct": details.get("job_url_direct"),
        "title": title_el.get_text(strip=True) if title_el else None,
        "company": company_el.get_text(strip=True) if company_el else None,
        "company_url": company_el.get("href") if company_el else None,
        "location": location,
        "date_posted": date_posted,
        "job_type": job_type,
        "job_level": details.get("job_level"),
        "job_function": details.get("job_function"),
        "company_industry": details.get("company_industry"),
        "company_logo": details.get("company_logo"),
        "description": description,
        "emails": extract_emails_from_text(description) if description else [],
    }


def _parse_indeed_json_ld(soup: BeautifulSoup) -> dict | None:
    for script in soup.find_all("script", type="application/ld+json"):
        try:
            data = json.loads(script.string)
        except (json.JSONDecodeError, TypeError):
            continue
        if isinstance(data, dict) and data.get("@type") == "JobPosting":
            return data
    return None


def fetch_indeed(url: str) -> dict:
    jk, domain = extract_indeed_job_key(url)
    base_url = f"https://{domain}"
    job_url = f"{base_url}/viewjob?jk={jk}"

    session = create_session(is_tls=False)
    response = session.get(
        job_url,
        headers={"User-Agent": indeed_headers["user-agent"], "Accept": "text/html"},
        timeout=15,
        verify=False,
    )
    response.raise_for_status()

    soup = BeautifulSoup(response.text, "html.parser")
    ld = _parse_indeed_json_ld(soup)
    if not ld:
        raise RuntimeError("No se encontraron datos de la oferta en Indeed")

    hiring = ld.get("hiringOrganization") or {}
    location_parts = []
    job_location = ld.get("jobLocation") or {}
    if isinstance(job_location, dict):
        address = job_location.get("address") or {}
        if isinstance(address, dict):
            for key in ("addressLocality", "addressRegion", "addressCountry"):
                if address.get(key):
                    location_parts.append(str(address[key]))

    description_html = ld.get("description") or ""
    description = markdown_converter(f"<div>{description_html}</div>")

    salary = ld.get("baseSalary") or {}
    salary_value = salary.get("value") if isinstance(salary, dict) else {}
    min_amount = max_amount = currency = interval = None
    if isinstance(salary_value, dict):
        min_amount = salary_value.get("minValue")
        max_amount = salary_value.get("maxValue")
        unit = (salary_value.get("unitText") or "").upper()
        interval = "yearly" if unit == "YEAR" else unit.lower() if unit else None
    if isinstance(salary, dict):
        currency = salary.get("currency")

    date_posted = ld.get("datePosted")
    if date_posted and "T" in date_posted:
        date_posted = date_posted.split("T")[0]

    company_url = hiring.get("sameAs")
    if not company_url:
        company_link = soup.select_one(
            "[data-testid='inlineHeader-companyName'] a, .jobsearch-CompanyInfoContainer a"
        )
        company_url = company_link.get("href") if company_link else f"{base_url}/cmp/{hiring.get('name', '').replace(' ', '-')}"

    apply_link = soup.select_one(
        "a[data-testid='applyButtonLink'], #applyButtonLinkContainer a[href]"
    )
    job_url_direct = apply_link.get("href") if apply_link else None
    if job_url_direct and job_url_direct.startswith("/"):
        job_url_direct = f"{base_url}{job_url_direct}"

    employment = ld.get("employmentType")
    job_type = employment if isinstance(employment, str) else None
    if isinstance(employment, list):
        job_type = ", ".join(employment)

    return {
        "site": "indeed",
        "id": f"in-{jk}",
        "job_url": job_url,
        "job_url_direct": job_url_direct,
        "title": ld.get("title"),
        "company": hiring.get("name"),
        "company_url": company_url,
        "company_url_direct": hiring.get("url"),
        "location": ", ".join(location_parts) if location_parts else ld.get("jobLocationType"),
        "date_posted": date_posted,
        "job_type": job_type,
        "is_remote": ld.get("jobLocationType") == "TELECOMMUTE",
        "interval": interval,
        "min_amount": min_amount,
        "max_amount": max_amount,
        "currency": currency,
        "description": description,
        "emails": extract_emails_from_text(description) if description else None,
        "company_industry": None,
        "company_logo": hiring.get("logo"),
        "company_num_employees": None,
        "company_revenue": None,
        "company_description": None,
        "company_addresses": None,
    }


def fetch_job(url: str) -> dict:
    site = detect_site(url)
    if site == "linkedin":
        return fetch_linkedin(url)
    if site == "indeed":
        return fetch_indeed(url)
    raise ValueError(f"Extracción por URL aún no implementada para: {site}")


def main() -> int:
    parser = argparse.ArgumentParser(description="Obtiene datos completos de una oferta por URL")
    parser.add_argument("url", help="URL de la oferta (LinkedIn, Indeed, ...)")
    parser.add_argument(
        "-o", "--output", help="Archivo JSON de salida (por defecto: imprime en consola)"
    )
    args = parser.parse_args()

    try:
        job = fetch_job(args.url.strip())
    except Exception as exc:
        print(f"Error: {exc}", file=sys.stderr)
        return 1

    payload = json.dumps(job, ensure_ascii=False, indent=2)

    if args.output:
        with open(args.output, "w", encoding="utf-8") as f:
            f.write(payload)
        print(f"Guardado en {args.output}")
    else:
        print(payload)

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
