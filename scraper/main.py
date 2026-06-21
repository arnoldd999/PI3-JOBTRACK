"""JobTrack scraper — FastAPI wrapper around fetch_job.py."""

from __future__ import annotations

from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field, HttpUrl

from fetch_job import fetch_job

app = FastAPI(title="JobTrack Scraper", version="0.1.0")


class ImportRequest(BaseModel):
    url: HttpUrl


class HealthResponse(BaseModel):
    status: str = "ok"
    service: str = "jobtrack-scraper"


@app.get("/health", response_model=HealthResponse)
def health() -> HealthResponse:
    return HealthResponse()


@app.post("/import")
def import_job(body: ImportRequest) -> dict:
    try:
        return fetch_job(str(body.url))
    except ValueError as exc:
        raise HTTPException(status_code=422, detail=str(exc)) from exc
    except Exception as exc:
        raise HTTPException(status_code=502, detail=str(exc)) from exc
