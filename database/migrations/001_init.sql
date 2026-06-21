-- JobTrack MVP schema (Fase 1)
-- Applied automatically on first Postgres container start via docker-entrypoint-initdb.d

CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- ---------------------------------------------------------------------------
-- users
-- ---------------------------------------------------------------------------
CREATE TABLE users (
    id              SERIAL PRIMARY KEY,
    email           VARCHAR(255) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_users_email ON users (email);

-- ---------------------------------------------------------------------------
-- user_profiles (1:1 with users)
-- ---------------------------------------------------------------------------
CREATE TABLE user_profiles (
    id                  SERIAL PRIMARY KEY,
    user_id             INTEGER NOT NULL UNIQUE REFERENCES users (id) ON DELETE CASCADE,
    skills              TEXT[] DEFAULT '{}',
    experience_years    INTEGER,
    remote_preference   VARCHAR(20) CHECK (remote_preference IN ('onsite', 'remote', 'hybrid')),
    min_salary          NUMERIC(12, 2),
    bio                 TEXT,
    created_at          TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- ---------------------------------------------------------------------------
-- job_postings (scrape cache)
-- ---------------------------------------------------------------------------
CREATE TABLE job_postings (
    id              SERIAL PRIMARY KEY,
    job_url         VARCHAR(2048) NOT NULL UNIQUE,
    source          VARCHAR(50) NOT NULL,
    external_id     VARCHAR(100),
    title           VARCHAR(500),
    company         VARCHAR(255),
    location        VARCHAR(255),
    description     TEXT,
    raw_json        JSONB NOT NULL,
    scraped_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    salary_min      NUMERIC(12, 2),
    salary_max      NUMERIC(12, 2),
    salary_currency VARCHAR(10),
    company_logo    TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_job_postings_source ON job_postings (source);
CREATE INDEX idx_job_postings_scraped_at ON job_postings (scraped_at DESC);

-- ---------------------------------------------------------------------------
-- applications
-- ---------------------------------------------------------------------------
CREATE TABLE applications (
    id                  SERIAL PRIMARY KEY,
    user_id             INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    job_posting_id      INTEGER REFERENCES job_postings (id) ON DELETE SET NULL,
    status              VARCHAR(20) NOT NULL DEFAULT 'to_apply'
                            CHECK (status IN ('to_apply', 'applied', 'interview', 'offer', 'rejected')),
    title               VARCHAR(500),
    company             VARCHAR(255),
    notes               TEXT,
    applied_at          TIMESTAMPTZ,
    next_followup_at    TIMESTAMPTZ,
    position_in_column  INTEGER NOT NULL DEFAULT 0,
    created_at          TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_applications_user_id ON applications (user_id);
CREATE INDEX idx_applications_status ON applications (user_id, status);
CREATE INDEX idx_applications_position ON applications (user_id, status, position_in_column);

-- ---------------------------------------------------------------------------
-- application_status_history
-- ---------------------------------------------------------------------------
CREATE TABLE application_status_history (
    id              SERIAL PRIMARY KEY,
    application_id  INTEGER NOT NULL REFERENCES applications (id) ON DELETE CASCADE,
    from_status     VARCHAR(20),
    to_status       VARCHAR(20) NOT NULL,
    changed_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_status_history_application ON application_status_history (application_id, changed_at DESC);
