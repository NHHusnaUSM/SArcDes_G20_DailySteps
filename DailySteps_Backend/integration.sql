-- Run after dailystep.sql. Existing accounts and results remain unchanged.
CREATE TABLE IF NOT EXISTS LEARNER_TEACHERS (
    student_id CHAR(36) PRIMARY KEY,
    teacher_id CHAR(36) NOT NULL,
    KEY ix_teacher_students (teacher_id, student_id),
    CONSTRAINT fk_learner_user FOREIGN KEY (student_id) REFERENCES USERS(user_id),
    CONSTRAINT fk_assigned_teacher FOREIGN KEY (teacher_id) REFERENCES USERS(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ROUTINES (
    id INT UNSIGNED PRIMARY KEY,
    period_id VARCHAR(24) NOT NULL,
    name VARCHAR(150) NOT NULL,
    description VARCHAR(500) NOT NULL,
    animation VARCHAR(512) NOT NULL,
    audio VARCHAR(512) NOT NULL,
    CONSTRAINT fk_routine_period FOREIGN KEY (period_id) REFERENCES PERIODS(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One assessed object links to one activity and quiz.
CREATE TABLE IF NOT EXISTS ROUTINE_ACTIVITIES (
    object_id INT UNSIGNED PRIMARY KEY,
    routine_id INT UNSIGNED NOT NULL,
    activity_id BIGINT UNSIGNED NOT NULL,
    display_order SMALLINT UNSIGNED NOT NULL,
    UNIQUE KEY uq_object_activity (activity_id),
    UNIQUE KEY uq_routine_order (routine_id, display_order),
    CONSTRAINT fk_routine_parent FOREIGN KEY (routine_id) REFERENCES ROUTINES(id),
    CONSTRAINT fk_routine_activity FOREIGN KEY (activity_id) REFERENCES ACTIVITIES(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
