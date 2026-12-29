-- XAMPP MariaDB 10.4. Existing accounts have no recovery method until they opt in.
ALTER TABLE `user`
    ADD COLUMN IF NOT EXISTS security_question VARCHAR(150) NULL,
    ADD COLUMN IF NOT EXISTS security_answer_hash VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS auth_version INT UNSIGNED NOT NULL DEFAULT 0;
