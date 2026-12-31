-- DailySteps Performance Module
-- Import after the unified database skeleton.

CREATE TABLE IF NOT EXISTS ASSESSMENT_RESULTS (
    result_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id CHAR(36) NOT NULL,
    quiz_id VARCHAR(128) NOT NULL,
    is_correct TINYINT(1) NOT NULL,
    attempt_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (result_id),
    KEY ix_results_student (student_id),
    KEY ix_results_quiz (quiz_id),

    CONSTRAINT fk_results_student
        FOREIGN KEY (student_id)
        REFERENCES USERS(user_id) ON DELETE CASCADE,

    CONSTRAINT fk_results_quiz
        FOREIGN KEY (quiz_id)
        REFERENCES QUIZZES(id)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS PERFORMANCE (
    performance_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    result_id INT UNSIGNED NOT NULL,
    points_earned INT UNSIGNED NOT NULL DEFAULT 0,

    PRIMARY KEY (performance_id),
    UNIQUE KEY uq_performance_result (result_id),

    CONSTRAINT fk_performance_result
        FOREIGN KEY (result_id)
        REFERENCES ASSESSMENT_RESULTS(result_id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;