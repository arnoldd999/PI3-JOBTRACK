-- Onboarding: rol objetivo y flag de wizard completado (Bloque B UX)

ALTER TABLE user_profiles
    ADD COLUMN IF NOT EXISTS target_role VARCHAR(255),
    ADD COLUMN IF NOT EXISTS onboarding_completed BOOLEAN NOT NULL DEFAULT FALSE;
