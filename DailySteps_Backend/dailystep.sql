-- Shared schema for a fresh installation. Existing tables are left unchanged.
CREATE DATABASE IF NOT EXISTS dailystep
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dailystep;
SET NAMES utf8mb4;

-- Authentication
CREATE TABLE IF NOT EXISTS USERS (
    user_id CHAR(36) NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('learner', 'teacher') NOT NULL,
    classroom VARCHAR(100) NOT NULL,
    type_of_disability VARCHAR(120) DEFAULT NULL,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS AUTH_SESSIONS (
    token_hash BINARY(32) NOT NULL,
    user_id CHAR(36) NOT NULL,
    expires_at DATETIME NOT NULL,
    PRIMARY KEY (token_hash),
    KEY ix_auth_sessions_user (user_id),
    CONSTRAINT fk_auth_sessions_user
        FOREIGN KEY (user_id) REFERENCES USERS(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity
-- Times of day and their display order
CREATE TABLE IF NOT EXISTS PERIODS (
    id VARCHAR(24) NOT NULL,
    title VARCHAR(64) NOT NULL,
    display_order SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY UQ_PERIOD_ORDER (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity names and IDs used in the API
CREATE TABLE IF NOT EXISTS ACTIVITIES (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(100) NOT NULL,
    title VARCHAR(150) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY UQ_ACTIVITY_SLUG (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Which activities appear in each period
CREATE TABLE IF NOT EXISTS ACTIVITY_PERIODS (
    activity_id BIGINT UNSIGNED NOT NULL,
    period_id VARCHAR(24) NOT NULL,
    PRIMARY KEY (activity_id, period_id),
    KEY IX_PERIOD_ACTIVITIES (period_id, activity_id),
    CONSTRAINT fk_activity_periods_activity
        FOREIGN KEY (activity_id) REFERENCES ACTIVITIES (id),
    CONSTRAINT fk_activity_periods_period
        FOREIGN KEY (period_id) REFERENCES PERIODS (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Objects to recognise and what they do
CREATE TABLE IF NOT EXISTS ACTIVITY_OBJECTS (
    activity_id BIGINT UNSIGNED NOT NULL,
    object_id VARCHAR(100) NOT NULL,
    display_order SMALLINT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    purpose VARCHAR(500) NOT NULL,
    alt_text VARCHAR(500) NOT NULL,
    narration VARCHAR(500) NOT NULL,
    image_src VARCHAR(512) DEFAULT NULL,
    audio_src VARCHAR(512) DEFAULT NULL,
    PRIMARY KEY (activity_id, object_id),
    UNIQUE KEY UQ_OBJECT_ORDER (activity_id, display_order),
    CONSTRAINT fk_activity_objects_activity
        FOREIGN KEY (activity_id) REFERENCES ACTIVITIES (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tutorial steps in the correct order
CREATE TABLE IF NOT EXISTS ACTIVITY_STEPS (
    activity_id BIGINT UNSIGNED NOT NULL,
    step_id CHAR(6) NOT NULL,
    step_order TINYINT UNSIGNED NOT NULL,
    instruction VARCHAR(500) NOT NULL,
    alt_text VARCHAR(500) NOT NULL,
    image_src VARCHAR(512) DEFAULT NULL,
    audio_src VARCHAR(512) DEFAULT NULL,
    PRIMARY KEY (activity_id, step_id),
    UNIQUE KEY UQ_STEP_ORDER (activity_id, step_order),
    CONSTRAINT ck_activity_steps_order CHECK (step_order BETWEEN 1 AND 5),
    CONSTRAINT fk_activity_steps_activity
        FOREIGN KEY (activity_id) REFERENCES ACTIVITIES (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quiz type and prompt for each activity
CREATE TABLE IF NOT EXISTS QUIZZES (
    id VARCHAR(128) NOT NULL,
    activity_id BIGINT UNSIGNED NOT NULL,
    quiz_type VARCHAR(32) NOT NULL,
    prompt VARCHAR(500) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY UQ_QUIZ_ACTIVITY (activity_id),
    CONSTRAINT fk_quizzes_activity
        FOREIGN KEY (activity_id) REFERENCES ACTIVITIES (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Performance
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
