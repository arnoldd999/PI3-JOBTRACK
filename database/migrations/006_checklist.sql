-- Checklist de tareas por candidatura (Oleada 2)
-- En volúmenes Postgres ya existentes:
-- Get-Content database\migrations\006_checklist.sql | docker exec -i jobtrack-postgres psql -U jobtrack -d jobtrack

ALTER TABLE applications
    ADD COLUMN IF NOT EXISTS checklist JSONB NOT NULL DEFAULT '[]'::jsonb;
