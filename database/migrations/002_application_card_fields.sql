-- Campos enriquecidos para tarjetas de candidatura (import + edición manual)
-- En volúmenes Postgres ya existentes: docker exec -i jobtrack-postgres psql -U jobtrack -d jobtrack < database/migrations/002_application_card_fields.sql

ALTER TABLE applications
    ADD COLUMN IF NOT EXISTS location VARCHAR(255),
    ADD COLUMN IF NOT EXISTS employment_type VARCHAR(50),
    ADD COLUMN IF NOT EXISTS is_remote BOOLEAN,
    ADD COLUMN IF NOT EXISTS experience_years INTEGER,
    ADD COLUMN IF NOT EXISTS skills TEXT[] DEFAULT '{}',
    ADD COLUMN IF NOT EXISTS qualifications TEXT,
    ADD COLUMN IF NOT EXISTS salary_min NUMERIC(12, 2),
    ADD COLUMN IF NOT EXISTS salary_max NUMERIC(12, 2),
    ADD COLUMN IF NOT EXISTS salary_currency VARCHAR(10),
    ADD COLUMN IF NOT EXISTS date_posted DATE;

CREATE INDEX IF NOT EXISTS idx_applications_location ON applications (user_id, location);
