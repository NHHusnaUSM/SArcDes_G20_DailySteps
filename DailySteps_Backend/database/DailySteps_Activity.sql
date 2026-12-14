SET NAMES utf8mb4;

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
    FOREIGN KEY (activity_id) REFERENCES ACTIVITIES (id),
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
    CHECK (step_order BETWEEN 1 AND 5),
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
    FOREIGN KEY (activity_id) REFERENCES ACTIVITIES (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;

INSERT INTO PERIODS (id, title, display_order)
SELECT s.id, s.title, s.display_order
FROM (
    SELECT 'morning' AS id, 'Morning' AS title, 1 AS display_order
    UNION ALL
    SELECT 'afternoon', 'Afternoon', 2
    UNION ALL
    SELECT 'evening', 'Evening', 3
    UNION ALL
    SELECT 'night', 'Night', 4
) AS s
LEFT JOIN PERIODS AS existing ON existing.id = s.id
WHERE existing.id IS NULL;

INSERT INTO ACTIVITIES (slug, title)
SELECT s.slug, s.title
FROM (
    SELECT 'brush-teeth' AS slug, 'Brush Teeth' AS title
    UNION ALL
    SELECT 'wash-hands', 'Wash Hands'
    UNION ALL
    SELECT 'water-plants', 'Water Plants'
    UNION ALL
    SELECT 'prepare-for-bed', 'Prepare for Bed'
) AS s
LEFT JOIN ACTIVITIES AS existing ON existing.slug = s.slug
WHERE existing.slug IS NULL;

INSERT INTO ACTIVITY_PERIODS (activity_id, period_id)
SELECT a.id, s.period_id
FROM (
    SELECT 'brush-teeth' AS activity_slug, 'morning' AS period_id
    UNION ALL
    SELECT 'wash-hands', 'afternoon'
    UNION ALL
    SELECT 'water-plants', 'evening'
    UNION ALL
    SELECT 'prepare-for-bed', 'night'
) AS s
JOIN ACTIVITIES AS a ON a.slug = s.activity_slug
LEFT JOIN ACTIVITY_PERIODS AS existing ON existing.activity_id = a.id AND existing.period_id = s.period_id
WHERE existing.period_id IS NULL;

INSERT INTO ACTIVITY_OBJECTS (activity_id, object_id, display_order, name, purpose, alt_text, narration, image_src, audio_src)
SELECT a.id, s.object_id, s.display_order, s.name, s.purpose, s.alt_text, s.narration, s.image_src, s.audio_src
FROM (
    SELECT 'brush-teeth' AS activity_slug, 'toothbrush' AS object_id, 1 AS display_order, 'Toothbrush' AS name, 'A toothbrush cleans your teeth.' AS purpose, 'A blue toothbrush with soft white bristles.' AS alt_text, 'This is a toothbrush.' AS narration, NULL AS image_src, NULL AS audio_src
    UNION ALL
    SELECT 'brush-teeth', 'toothpaste', 2, 'Toothpaste', 'Toothpaste helps your toothbrush clean your teeth.', 'A tube of toothpaste with a small white cap.', 'This is toothpaste.', NULL, NULL
    UNION ALL
    SELECT 'brush-teeth', 'cup', 3, 'Cup of water', 'The cup holds water for rinsing.', 'A clear cup with water inside.', 'This is a cup of water.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'tap', 1, 'Tap', 'A tap gives you water to wash with.', 'A silver tap above a sink.', 'This is a tap.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'soap', 2, 'Soap', 'Soap helps clean your hands.', 'A bottle of liquid soap with a pump.', 'This is soap.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'towel', 3, 'Towel', 'A towel dries your hands.', 'A yellow hand towel hanging on a hook.', 'This is a towel.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'watering-can', 1, 'Watering can', 'A watering can helps you pour water on the soil.', 'A small red watering can with a handle and a long spout.', 'This is a watering can.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'plant', 2, 'Plant', 'A plant needs water to grow.', 'A green plant growing in a pot of soil.', 'This is a plant.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'pyjamas', 1, 'Pyjamas', 'Pyjamas are clothes for sleeping.', 'A matching pyjama top and trousers with stars on them.', 'These are pyjamas.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'blanket', 2, 'Blanket', 'A blanket keeps you warm.', 'A soft green blanket spread across a bed.', 'This is a blanket.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'pillow', 3, 'Pillow', 'A pillow supports your head.', 'A white pillow at the top of a bed.', 'This is a pillow.', NULL, NULL
) AS s
JOIN ACTIVITIES AS a ON a.slug = s.activity_slug
LEFT JOIN ACTIVITY_OBJECTS AS existing ON existing.activity_id = a.id AND existing.object_id = s.object_id
WHERE existing.object_id IS NULL;

INSERT INTO ACTIVITY_STEPS (activity_id, step_id, step_order, instruction, alt_text, image_src, audio_src)
SELECT a.id, s.step_id, s.step_order, s.instruction, s.alt_text, s.image_src, s.audio_src
FROM (
    SELECT 'brush-teeth' AS activity_slug, 'dc710b' AS step_id, 1 AS step_order, 'Pick up your toothbrush.' AS instruction, 'A hand lifts a clean toothbrush from its holder.' AS alt_text, NULL AS image_src, NULL AS audio_src
    UNION ALL
    SELECT 'brush-teeth', 'a841cf', 2, 'Put a little toothpaste on your toothbrush.', 'A small dab of toothpaste goes onto the bristles.', NULL, NULL
    UNION ALL
    SELECT 'brush-teeth', 'f935aa', 3, 'Brush your teeth gently.', 'A child brushes their teeth with the blue toothbrush.', NULL, NULL
    UNION ALL
    SELECT 'brush-teeth', 'b69d01', 4, 'Rinse your mouth with water from the cup.', 'A child rinses their mouth at the sink, cup in hand.', NULL, NULL
    UNION ALL
    SELECT 'brush-teeth', 'e21b8f', 5, 'Rinse your toothbrush and put it away.', 'A child puts the rinsed toothbrush back in its holder.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'ce409a', 1, 'Wet your hands under the tap.', 'Water flows from the tap onto two hands.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'f72aad', 2, 'Put soap on your hands.', 'A pump puts a drop of soap on a wet palm.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'b11e73', 3, 'Rub your hands and between your fingers.', 'Two hands rub together with bubbles between the fingers.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'e521bd', 4, 'Rinse off the soap.', 'Water washes soap bubbles off the hands into the sink.', NULL, NULL
    UNION ALL
    SELECT 'wash-hands', 'aa48fb', 5, 'Dry your hands with a towel.', 'A child dries both hands with the yellow towel.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'f67a3c', 1, 'Pick up the empty watering can.', 'A child lifts an empty red watering can from a shelf.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'b581ef', 2, 'Put a little water in the can.', 'Water runs from a tap into the watering can.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'df61a8', 3, 'Carry the can to the plant.', 'A child carries the can of water towards a potted plant.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'a47dc5', 4, 'Pour the water slowly onto the soil.', 'Water flows from the spout onto the soil around the plant.', NULL, NULL
    UNION ALL
    SELECT 'water-plants', 'cbe324', 5, 'Put the watering can back on the shelf.', 'A child sets the can on the shelf beside the freshly watered plant.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'bd5f21', 1, 'Pick up your pyjamas.', 'A child picks up folded pyjamas with stars on them.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'ebe816', 2, 'Put on your pyjamas.', 'A child fastens the buttons on their pyjama top.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'ab9754', 3, 'Pull the blanket back.', 'A child in pyjamas folds back the green blanket to get into bed.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'dfa041', 4, 'Lie down with your head on the pillow.', 'A child rests on the white pillow with the blanket at their feet.', NULL, NULL
    UNION ALL
    SELECT 'prepare-for-bed', 'c10bb6', 5, 'Pull the blanket up to your chest.', 'A child lies in bed with the green blanket up to their chest.', NULL, NULL
) AS s
JOIN ACTIVITIES AS a ON a.slug = s.activity_slug
LEFT JOIN ACTIVITY_STEPS AS existing ON existing.activity_id = a.id AND existing.step_id = s.step_id
WHERE existing.step_id IS NULL;

INSERT INTO QUIZZES (activity_id, id, quiz_type, prompt)
SELECT a.id, s.id, s.quiz_type, s.prompt
FROM (
    SELECT 'brush-teeth' AS activity_slug, 'brush-teeth-sequence' AS id, 'sequence' AS quiz_type, 'Tap the pictures in order.' AS prompt
    UNION ALL
    SELECT 'wash-hands', 'wash-hands-sequence', 'sequence', 'Tap the pictures in order.'
    UNION ALL
    SELECT 'water-plants', 'water-plants-sequence', 'sequence', 'Tap the pictures in order.'
    UNION ALL
    SELECT 'prepare-for-bed', 'prepare-for-bed-sequence', 'sequence', 'Tap the pictures in order.'
) AS s
JOIN ACTIVITIES AS a ON a.slug = s.activity_slug
LEFT JOIN QUIZZES AS existing ON existing.activity_id = a.id AND existing.id = s.id
WHERE existing.id IS NULL;

COMMIT;

SELECT p.title AS period, a.title AS activity, a.slug, q.id AS quiz_id,
       (SELECT COUNT(*) FROM ACTIVITY_OBJECTS AS o WHERE o.activity_id = a.id) AS object_count,
       (SELECT COUNT(*) FROM ACTIVITY_STEPS AS s WHERE s.activity_id = a.id) AS step_count
FROM PERIODS AS p
JOIN ACTIVITY_PERIODS AS ap ON ap.period_id = p.id
JOIN ACTIVITIES AS a ON a.id = ap.activity_id
LEFT JOIN QUIZZES AS q ON q.activity_id = a.id
ORDER BY p.display_order, a.title;
