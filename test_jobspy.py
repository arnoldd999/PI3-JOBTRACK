"""Prueba rápida de JobSpy — busca ofertas en Indeed y LinkedIn."""
from jobspy import scrape_jobs

print("Buscando ofertas (Indeed + LinkedIn)...")
print("Término: 'desarrollador python' | Ubicación: Madrid, Spain\n")

jobs = scrape_jobs(
    site_name=["indeed", "linkedin"],
    search_term="desarrollador python",
    location="Madrid, Spain",
    results_wanted=5,
    country_indeed="Spain",
    verbose=1,
)

print(f"\n{'='*60}")
print(f"Total ofertas encontradas: {len(jobs)}")
print(f"{'='*60}\n")

if jobs.empty:
    print("No se encontraron ofertas.")
else:
    cols = [c for c in ["site", "title", "company", "location", "job_url"] if c in jobs.columns]
    for i, row in jobs[cols].iterrows():
        print(f"--- Oferta {i + 1} ({row.get('site', '?')}) ---")
        print(f"  Título:   {row.get('title', 'N/A')}")
        print(f"  Empresa:  {row.get('company', 'N/A')}")
        print(f"  Lugar:    {row.get('location', 'N/A')}")
        print(f"  URL:      {row.get('job_url', 'N/A')}")
        print()

    out = "ofertas_prueba.csv"
    jobs.to_csv(out, index=False, encoding="utf-8-sig")
    print(f"Resultados guardados en: {out}")
