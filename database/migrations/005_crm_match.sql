-- CRM + match score (Oleada 1)
-- En volúmenes Postgres ya existentes:
-- Get-Content database\migrations\005_crm_match.sql | docker exec -i jobtrack-postgres psql -U jobtrack -d jobtrack

ALTER TABLE applications
    ADD COLUMN IF NOT EXISTS match_score SMALLINT CHECK (match_score >= 0 AND match_score <= 100),
    ADD COLUMN IF NOT EXISTS match_details JSONB,
    ADD COLUMN IF NOT EXISTS match_computed_at TIMESTAMPTZ,
    ADD COLUMN IF NOT EXISTS interview_at TIMESTAMPTZ,
    ADD COLUMN IF NOT EXISTS recruiter_name VARCHAR(255),
    ADD COLUMN IF NOT EXISTS recruiter_email VARCHAR(255),
    ADD COLUMN IF NOT EXISTS recruiter_phone VARCHAR(50);

CREATE INDEX IF NOT EXISTS idx_applications_interview_at
    ON applications (user_id, interview_at)
    WHERE interview_at IS NOT NULL;
