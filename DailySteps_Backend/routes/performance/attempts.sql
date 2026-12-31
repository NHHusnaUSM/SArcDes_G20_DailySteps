-- Existing results stay valid without an attempt detail row.
CREATE TABLE IF NOT EXISTS ATTEMPT_DETAILS (
    result_id INT UNSIGNED NOT NULL,
    attempt_id CHAR(36) NOT NULL,
    period_id VARCHAR(24) NOT NULL,
    duration_seconds INT UNSIGNED NOT NULL,
    score TINYINT UNSIGNED NOT NULL,
    first_try_correct TINYINT UNSIGNED NOT NULL,
    total_questions TINYINT UNSIGNED NOT NULL,
    step_mistakes JSON NOT NULL,
    choices JSON NOT NULL,
    PRIMARY KEY (result_id),
    UNIQUE KEY uq_attempt_uuid (attempt_id),
    CONSTRAINT fk_attempt_result FOREIGN KEY (result_id)
        REFERENCES ASSESSMENT_RESULTS(result_id) ON DELETE CASCADE,
    CONSTRAINT fk_attempt_period FOREIGN KEY (period_id)
        REFERENCES PERIODS(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
