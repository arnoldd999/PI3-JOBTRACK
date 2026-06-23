-- Fase 10: CV upload metadata (file stored on disk, not in PostgreSQL)

ALTER TABLE user_profiles
    ADD COLUMN IF NOT EXISTS cv_filename VARCHAR(255),
    ADD COLUMN IF NOT EXISTS cv_mime_type VARCHAR(100),
    ADD COLUMN IF NOT EXISTS cv_uploaded_at TIMESTAMPTZ;
