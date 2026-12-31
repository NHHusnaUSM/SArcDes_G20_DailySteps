-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2026 at 04:17 PM
-- Server version: 26.10.0
-- PHP Version: 8.6.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dailysteps_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `assessment_attempts`
--

CREATE TABLE `assessment_attempts` (
  `assessment_id` int NOT NULL,
  `learner_id` int NOT NULL,
  `routine_id` int NOT NULL,
  `object_id` int NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `correct_answers` int NOT NULL,
  `total_questions` int NOT NULL,
  `first_try_correct` int NOT NULL,
  `total_taps` int NOT NULL,
  `wrong_taps` int NOT NULL,
  `duration_seconds` int NOT NULL,
  `status` enum('completed') DEFAULT 'completed',
  `assessment_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `assessment_attempts`
--

INSERT INTO `assessment_attempts` (`assessment_id`, `learner_id`, `routine_id`, `object_id`, `score`, `correct_answers`, `total_questions`, `first_try_correct`, `total_taps`, `wrong_taps`, `duration_seconds`, `status`, `assessment_date`, `created_at`) VALUES
(1, 2, 1, 101, 67.00, 2, 3, 2, 4, 1, 20, 'completed', '2026-12-31', '2026-12-31 06:23:57'),
(2, 2, 1, 101, 67.00, 2, 3, 2, 4, 1, 20, 'completed', '2026-12-31', '2026-12-31 06:27:50'),
(3, 2, 1, 101, 67.00, 2, 3, 2, 4, 1, 25, 'completed', '2026-12-31', '2026-12-31 07:22:40'),
(4, 6, 6, 601, 67.00, 2, 3, 2, 4, 1, 12, 'completed', '2026-12-31', '2026-12-31 09:24:28'),
(5, 6, 6, 601, 67.00, 2, 3, 2, 5, 2, 5, 'completed', '2026-12-31', '2026-12-31 09:24:55'),
(6, 6, 6, 601, 33.00, 1, 3, 1, 5, 2, 4, 'completed', '2026-12-31', '2026-12-31 09:25:06'),
(7, 5, 8, 801, 33.00, 1, 3, 1, 6, 3, 28, 'completed', '2026-12-31', '2026-12-31 09:28:26'),
(8, 8, 6, 601, 67.00, 2, 3, 2, 4, 1, 16, 'completed', '2026-12-31', '2026-12-31 09:39:50'),
(9, 8, 5, 501, 67.00, 2, 3, 2, 4, 1, 24, 'completed', '2026-12-31', '2026-12-31 09:41:49'),
(10, 6, 1, 101, 100.00, 3, 3, 3, 3, 0, 30, 'completed', '2026-12-31', '2026-12-31 11:37:12'),
(11, 6, 3, 301, 33.00, 1, 3, 1, 5, 2, 10, 'completed', '2026-12-31', '2026-12-31 15:36:11'),
(12, 6, 3, 301, 67.00, 2, 3, 2, 4, 1, 10, 'completed', '2026-12-31', '2026-12-31 15:36:27'),
(13, 9, 7, 701, 50.00, 2, 4, 2, 6, 2, 19, 'completed', '2026-12-31', '2026-12-31 16:16:18'),
(14, 9, 7, 701, 25.00, 1, 4, 1, 8, 4, 7, 'completed', '2026-12-31', '2026-12-31 16:16:27');

-- --------------------------------------------------------

--
-- Table structure for table `assessment_step_mistakes`
--

CREATE TABLE `assessment_step_mistakes` (
  `mistake_id` int NOT NULL,
  `assessment_id` int NOT NULL,
  `step_number` int NOT NULL,
  `mistake_count` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `assessment_step_mistakes`
--

INSERT INTO `assessment_step_mistakes` (`mistake_id`, `assessment_id`, `step_number`, `mistake_count`) VALUES
(1, 2, 1, 1),
(2, 3, 1, 1),
(3, 4, 1, 1),
(4, 5, 2, 2),
(5, 6, 1, 1),
(6, 6, 2, 1),
(7, 7, 1, 2),
(8, 7, 2, 1),
(9, 8, 2, 1),
(10, 9, 1, 1),
(11, 11, 1, 1),
(12, 11, 2, 1),
(13, 12, 2, 1),
(14, 13, 2, 1),
(15, 13, 3, 1),
(16, 14, 1, 2),
(17, 14, 2, 1),
(18, 14, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `learner_disabilities`
--

CREATE TABLE `learner_disabilities` (
  `disability_id` int NOT NULL,
  `learner_id` int NOT NULL,
  `disability_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `learner_disabilities`
--

INSERT INTO `learner_disabilities` (`disability_id`, `learner_id`, `disability_type`) VALUES
(1, 2, 'Autism'),
(2, 2, 'Hearing Impairment'),
(3, 3, 'Hearing Impairment'),
(4, 5, 'Autism Spectrum Disorder (ASD)'),
(5, 6, 'Visual Impairment'),
(6, 8, 'Autism Spectrum Disorder (ASD)'),
(7, 9, 'Intellectual Disability');

-- --------------------------------------------------------

--
-- Table structure for table `learning_activity_progress`
--

CREATE TABLE `learning_activity_progress` (
  `progress_id` int NOT NULL,
  `learner_id` int NOT NULL,
  `routine_id` int NOT NULL,
  `status` enum('completed') DEFAULT 'completed',
  `completed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `learning_activity_progress`
--

INSERT INTO `learning_activity_progress` (`progress_id`, `learner_id`, `routine_id`, `status`, `completed_at`) VALUES
(1, 2, 1, 'completed', '2026-12-31 07:22:40'),
(2, 6, 6, 'completed', '2026-12-31 09:25:06'),
(5, 5, 8, 'completed', '2026-12-31 09:28:26'),
(6, 8, 6, 'completed', '2026-12-31 09:39:50'),
(7, 8, 5, 'completed', '2026-12-31 09:41:49'),
(8, 6, 1, 'completed', '2026-12-31 11:37:12'),
(9, 6, 3, 'completed', '2026-12-31 15:36:27'),
(11, 9, 7, 'completed', '2026-12-31 16:16:27');

-- --------------------------------------------------------

--
-- Table structure for table `learning_dayparts`
--

CREATE TABLE `learning_dayparts` (
  `daypart_id` int NOT NULL,
  `daypart_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `learning_dayparts`
--

INSERT INTO `learning_dayparts` (`daypart_id`, `daypart_name`) VALUES
(2, 'afternoon'),
(3, 'evening'),
(1, 'morning'),
(4, 'night');

-- --------------------------------------------------------

--
-- Table structure for table `learning_objects`
--

CREATE TABLE `learning_objects` (
  `object_id` int NOT NULL,
  `routine_id` int NOT NULL,
  `object_name` varchar(150) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `animation_path` varchar(255) DEFAULT NULL,
  `audio_path` varchar(255) DEFAULT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `learning_objects`
--

INSERT INTO `learning_objects` (`object_id`, `routine_id`, `object_name`, `image_path`, `animation_path`, `audio_path`, `description`) VALUES
(101, 1, 'Toothbrush', 'toothbrush.png', 'morning/toothbrush.json', 'assets/audio/routines/morning/1-brush-your-teeth/objects/101.mp3', 'Used to clean your teeth.'),
(201, 2, 'Soap', 'soap.png', 'morning/soap.json', 'assets/audio/routines/morning/2-take-a-bath/objects/201.mp3', 'Used to clean your body.'),
(202, 2, 'Shampoo', 'shampoo.png', 'morning/shampoo.json', 'assets/audio/routines/morning/2-take-a-bath/objects/202.mp3', 'Used to wash your hair.'),
(203, 2, 'Towel', 'towel.png', 'morning/towel.json', 'assets/audio/routines/morning/2-take-a-bath/objects/203.mp3', 'Used to dry your body.'),
(301, 3, 'Plate', 'plate.png', 'morning/plate.json', 'assets/audio/routines/morning/3-breakfast/objects/301.mp3', 'Used to hold your breakfast food.'),
(302, 3, 'Spoon', 'spoon.png', 'morning/spoon.json', 'assets/audio/routines/morning/3-breakfast/objects/302.mp3', 'Used to scoop and eat your food.'),
(303, 3, 'Cup', 'cup.png', 'morning/cup.json', 'assets/audio/routines/morning/3-breakfast/objects/303.mp3', 'Used to drink water or milk.'),
(401, 4, 'Hand Soap', 'hand-soap.png', 'afternoon/hand-soap.json', 'assets/audio/routines/afternoon/4-wash-your-hands/objects/401.mp3', 'Used to clean your hands.'),
(402, 4, 'Water', 'water.png', 'afternoon/water.json', 'assets/audio/routines/afternoon/4-wash-your-hands/objects/402.mp3', 'Used to wash away dirt and soap.'),
(403, 4, 'Hand Towel', 'hand-towel.png', 'afternoon/hand-towel.json', 'assets/audio/routines/afternoon/4-wash-your-hands/objects/403.mp3', 'Used to dry your hands.'),
(501, 5, 'Plate', 'plate.png', 'afternoon/plate.json', 'assets/audio/routines/afternoon/5-eat-lunch/objects/501.mp3', 'Used to hold food.'),
(502, 5, 'Spoon', 'spoon.png', 'afternoon/spoon.json', 'assets/audio/routines/afternoon/5-eat-lunch/objects/502.mp3', 'Used to scoop and eat food.'),
(503, 5, 'Fork', 'fork.png', 'afternoon/fork.json', 'assets/audio/routines/afternoon/5-eat-lunch/objects/503.mp3', 'Used to pick up food.'),
(601, 6, 'Soap', 'soap.png', 'evening/soap.json', 'assets/audio/routines/evening/6-take-a-bath/objects/601.mp3', 'Used to clean your body.'),
(602, 6, 'Shampoo', 'shampoo.png', 'evening/shampoo.json', 'assets/audio/routines/evening/6-take-a-bath/objects/602.mp3', 'Used to wash your hair.'),
(603, 6, 'Towel', 'towel.png', 'evening/towel.json', 'assets/audio/routines/evening/6-take-a-bath/objects/603.mp3', 'Used to dry your body.'),
(701, 7, 'Shirt', 'shirt.png', 'evening/shirt.json', 'assets/audio/routines/evening/7-change-clothes/objects/701.mp3', 'Worn to cover your upper body.'),
(702, 7, 'Pants', 'pants.png', 'evening/pants.json', 'assets/audio/routines/evening/7-change-clothes/objects/702.mp3', 'Worn to cover your lower body.'),
(703, 7, 'Hanger', 'hanger.png', 'evening/hanger.json', 'assets/audio/routines/evening/7-change-clothes/objects/703.mp3', 'Used to hang clothes neatly.'),
(801, 8, 'Toothbrush', 'toothbrush.png', 'night/toothbrush.json', 'assets/audio/routines/night/8-brush-your-teeth/objects/801.mp3', 'Used to clean your teeth before sleeping.'),
(802, 8, 'Toothpaste', 'toothpaste.png', 'night/toothpaste.json', 'assets/audio/routines/night/8-brush-your-teeth/objects/802.mp3', 'Used with a toothbrush to clean your teeth.'),
(901, 9, 'Pyjamas', 'pyjamas.png', 'night/pyjamas.json', 'assets/audio/routines/night/9-get-ready-for-bed/objects/901.mp3', 'Comfortable clothes worn for sleeping.'),
(902, 9, 'Pillow', 'pillow.png', 'night/pillow.json', 'assets/audio/routines/night/9-get-ready-for-bed/objects/902.mp3', 'Used to support your head while sleeping.'),
(903, 9, 'Blanket', 'blanket.png', 'night/blanket.json', 'assets/audio/routines/night/9-get-ready-for-bed/objects/903.mp3', 'Used to keep your body warm while sleeping.');

-- --------------------------------------------------------

--
-- Table structure for table `learning_routines`
--

CREATE TABLE `learning_routines` (
  `routine_id` int NOT NULL,
  `daypart_id` int NOT NULL,
  `routine_name` varchar(150) NOT NULL,
  `description` text,
  `icon` varchar(50) DEFAULT NULL,
  `animation_path` varchar(255) DEFAULT NULL,
  `audio_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `learning_routines`
--

INSERT INTO `learning_routines` (`routine_id`, `daypart_id`, `routine_name`, `description`, `icon`, `animation_path`, `audio_path`) VALUES
(1, 1, 'Brush Your Teeth', 'Learn how to brush your teeth.', '🪥', 'morning/brushing.json', 'assets/audio/routines/morning/1-brush-your-teeth/1.mp3'),
(2, 1, 'Take a Bath', 'Learn how to clean your body.', '🚿', 'morning/shower.json', 'assets/audio/routines/morning/2-take-a-bath/2.mp3'),
(3, 1, 'Breakfast', 'Learn your morning breakfast routine.', '🍳', 'morning/breakfast.json', 'assets/audio/routines/morning/3-breakfast/3.mp3'),
(4, 2, 'Wash Your Hands', 'Learn how to wash your hands.', '🧴', 'afternoon/wash-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/4.mp3'),
(5, 2, 'Eat Lunch', 'Learn your lunchtime routine.', '🍽️', 'afternoon/eat-lunch.lottie', 'assets/audio/routines/afternoon/5-eat-lunch/5.mp3'),
(6, 3, 'Take a Bath', 'Freshen up after your day.', '🚿', 'evening/shower.json', 'assets/audio/routines/evening/6-take-a-bath/6.mp3'),
(7, 3, 'Change Clothes', 'Put on comfortable clothes.', '👕', 'evening/change-clothes.json', 'assets/audio/routines/evening/7-change-clothes/7.mp3'),
(8, 4, 'Brush Your Teeth', 'Brush your teeth before bed.', '🪥', 'night/brushing.lottie', 'assets/audio/routines/night/8-brush-your-teeth/8.mp3'),
(9, 4, 'Get Ready for Bed', 'Prepare yourself for bedtime.', '🛏️', 'night/bedtime.lottie', 'assets/audio/routines/night/9-get-ready-for-bed/9.mp3');

-- --------------------------------------------------------

--
-- Table structure for table `learning_steps`
--

CREATE TABLE `learning_steps` (
  `step_id` int NOT NULL,
  `object_id` int NOT NULL,
  `step_number` int NOT NULL,
  `instruction` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `animation_path` varchar(255) DEFAULT NULL,
  `audio_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `learning_steps`
--

INSERT INTO `learning_steps` (`step_id`, `object_id`, `step_number`, `instruction`, `image_path`, `animation_path`, `audio_path`) VALUES
(1, 101, 1, 'Put the toothpaste on the toothbrush.', 'step1-toothpaste.png', 'morning/brushing_step1.json', 'assets/audio/routines/morning/1-brush-your-teeth/steps/101_step1.mp3'),
(2, 101, 2, 'Brush your teeth.', 'step2-brushing.png', 'morning/brushing_step2.json', 'assets/audio/routines/morning/1-brush-your-teeth/steps/101_step2.mp3'),
(3, 101, 3, 'Your teeth are clean!', 'step3-teeth-clean.png', 'morning/done_brushing_v2.json', 'assets/audio/routines/morning/1-brush-your-teeth/steps/101_step3.mp3'),
(4, 201, 1, 'Wet your body with water.', 'step1-wet-body.png', 'morning/step1-wet-body.json', 'assets/audio/routines/morning/2-take-a-bath/steps/201_step1.mp3'),
(5, 201, 2, 'Rub soap gently onto your body.', 'step2-use-soap.png', 'morning/step2-use-soap.json', 'assets/audio/routines/morning/2-take-a-bath/steps/201_step2.mp3'),
(6, 201, 3, 'Rinse your body with clean water.', 'step3-rinse-body.png', 'morning/step3-rinse-body.json', 'assets/audio/routines/morning/2-take-a-bath/steps/201_step3.mp3'),
(7, 202, 1, 'Wet your hair with water.', 'step1-wet-hair.png', 'morning/step1-wet-hair.json', 'assets/audio/routines/morning/2-take-a-bath/steps/202_step1.mp3'),
(8, 202, 2, 'Put a small amount of shampoo on your hand.', 'step2-shampoo-hand.png', 'morning/step2-shampoo-hand.json', 'assets/audio/routines/morning/2-take-a-bath/steps/202_step2.mp3'),
(9, 202, 3, 'Gently massage the shampoo into your hair.', 'step3-wash-hair.png', 'morning/step3-wash-hair.json', 'assets/audio/routines/morning/2-take-a-bath/steps/202_step3.mp3'),
(10, 202, 4, 'Rinse your hair thoroughly with water.', 'step4-rinse-hair.png', 'morning/step4-rinse-hair.json', 'assets/audio/routines/morning/2-take-a-bath/steps/202_step4.mp3'),
(11, 203, 1, 'Take a clean towel.', 'step1-take-towel.png', 'morning/step1-take-towel.json', 'assets/audio/routines/morning/2-take-a-bath/steps/203_step1.mp3'),
(12, 203, 2, 'Wrap the towel around your body.', 'step2-wrap-towel.png', 'morning/step2-wrap-towel.json', 'assets/audio/routines/morning/2-take-a-bath/steps/203_step2.mp3'),
(13, 203, 3, 'Gently dry your body.', 'step3-dry-body.png', 'morning/step3-dry-body.json', 'assets/audio/routines/morning/2-take-a-bath/steps/203_step3.mp3'),
(14, 301, 1, 'Place the plate on the table.', 'step1-place-plate.png', 'morning/step1-place-plate.json', 'assets/audio/routines/morning/3-breakfast/steps/301_step1.mp3'),
(15, 301, 2, 'Put your breakfast on the plate.', 'step2-food-on-plate.png', 'morning/step2-food-on-plate.json', 'assets/audio/routines/morning/3-breakfast/steps/301_step2.mp3'),
(16, 301, 3, 'Sit down and enjoy your breakfast.', 'step3-eat-breakfast.png', 'morning/step3-eat-breakfast.json', 'assets/audio/routines/morning/3-breakfast/steps/301_step3.mp3'),
(17, 302, 1, 'Hold the spoon properly.', 'step1-hold-spoon.png', 'morning/step1-hold-spoon.json', 'assets/audio/routines/morning/3-breakfast/steps/302_step1.mp3'),
(18, 302, 2, 'Scoop a small amount of food.', 'step2-scoop-food.png', 'morning/step2-scoop-food.json', 'assets/audio/routines/morning/3-breakfast/steps/302_step2.mp3'),
(19, 302, 3, 'Bring the spoon gently to your mouth.', 'step3-eat-with-spoon.png', 'morning/step3-eat-with-spoon.json', 'assets/audio/routines/morning/3-breakfast/steps/302_step3.mp3'),
(20, 303, 1, 'Hold the cup with both hands.', 'step1-hold-cup.png', 'morning/step1-hold-cup.json', 'assets/audio/routines/morning/3-breakfast/steps/303_step1.mp3'),
(21, 303, 2, 'Take a small sip of your drink.', 'step2-sip-drink.png', 'morning/step2-sip-drink.json', 'assets/audio/routines/morning/3-breakfast/steps/303_step2.mp3'),
(22, 303, 3, 'Place the cup gently back on the table.', 'step3-place-cup.png', 'morning/step3-place-cup.json', 'assets/audio/routines/morning/3-breakfast/steps/303_step3.mp3'),
(23, 401, 1, 'Wet your hands with clean water.', 'step1-wet-hands.png', 'afternoon/step1-wet-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/401_step1.mp3'),
(24, 401, 2, 'Put soap on your hands.', 'step2-apply-soap.png', 'afternoon/step2-apply-soap.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/401_step2.mp3'),
(25, 401, 3, 'Rub your palms, fingers and the backs of your hands.', 'step3-rub-hands.png', 'afternoon/step3-rub-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/401_step3.mp3'),
(26, 401, 4, 'Rinse your hands with clean water.', 'step4-rinse-hands.png', 'afternoon/step4-rinse-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/401_step4.mp3'),
(27, 402, 1, 'Turn on the tap.', 'step1-turn-on-tap.png', 'afternoon/step1-turn-on-tap.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/402_step1.mp3'),
(28, 402, 2, 'Wet your hands with clean water.', 'step2-wet-hands.png', 'afternoon/step2-wet-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/402_step2.mp3'),
(29, 402, 3, 'Rinse all the soap from your hands.', 'step3-rinse-hands.png', 'afternoon/step3-rinse-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/402_step3.mp3'),
(30, 402, 4, 'Turn off the tap.', 'step4-turn-off-tap.png', 'afternoon/step4-turn-off-tap.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/402_step4.mp3'),
(31, 403, 1, 'Take a clean hand towel.', 'step1-take-towel.png', 'afternoon/step1-take-towel.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/403_step1.mp3'),
(32, 403, 2, 'Gently dry both hands with the towel.', 'step2-dry-hands.png', 'afternoon/step2-dry-hands.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/403_step2.mp3'),
(33, 403, 3, 'Hang the towel to dry.', 'step3-hang-towel.png', 'afternoon/step3-hang-towel.json', 'assets/audio/routines/afternoon/4-wash-your-hands/steps/403_step3.mp3'),
(34, 501, 1, 'Place the plate on the table.', 'step1-place-plate.png', 'afternoon/step1-place-plate.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/501_step1.mp3'),
(35, 501, 2, 'Put your food on the plate.', 'step2-food-on-plate.png', 'afternoon/step2-food-on-plate.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/501_step2.mp3'),
(36, 501, 3, 'Keep your plate on the table while eating.', 'step3-eating-plate.png', 'afternoon/step3-eating-plate.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/501_step3.mp3'),
(37, 502, 1, 'Hold the spoon properly.', 'step1-hold-spoon.png', 'afternoon/step1-hold-spoon.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/502_step1.mp3'),
(38, 502, 2, 'Scoop a small amount of food.', 'step2-scoop-food.png', 'afternoon/step2-scoop-food.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/502_step2.mp3'),
(39, 502, 3, 'Bring the spoon gently to your mouth.', 'step3-eat-with-spoon.png', 'afternoon/step3-eat-with-spoon.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/502_step3.mp3'),
(40, 503, 1, 'Hold the fork properly.', 'step1-hold-fork.png', 'afternoon/step1-hold-fork.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/503_step1.mp3'),
(41, 503, 2, 'Use the fork to pick up a small piece of food.', 'step2-pick-up-food.png', 'afternoon/step2-pick-up-food.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/503_step2.mp3'),
(42, 503, 3, 'Bring the fork gently to your mouth.', 'step3-eat-with-fork.png', 'afternoon/step3-eat-with-fork.json', 'assets/audio/routines/afternoon/5-eat-lunch/steps/503_step3.mp3'),
(43, 601, 1, 'Wet your body with water.', 'step1-wet-body.png', 'evening/step1-wet-body.json', 'assets/audio/routines/evening/6-take-a-bath/steps/601_step1.mp3'),
(44, 601, 2, 'Rub soap gently onto your body.', 'step2-use-soap.png', 'evening/step2-use-soap.json', 'assets/audio/routines/evening/6-take-a-bath/steps/601_step2.mp3'),
(45, 601, 3, 'Rinse your body with clean water.', 'step3-rinse-body.png', 'evening/step3-rinse-body.json', 'assets/audio/routines/evening/6-take-a-bath/steps/601_step3.mp3'),
(46, 602, 1, 'Wet your hair with water.', 'step1-wet-hair.png', 'evening/step1-wet-hair.json', 'assets/audio/routines/evening/6-take-a-bath/steps/602_step1.mp3'),
(47, 602, 2, 'Apply a small amount of shampoo.', 'step2-shampoo-hand.png', 'evening/step2-shampoo-hand.json', 'assets/audio/routines/evening/6-take-a-bath/steps/602_step2.mp3'),
(48, 602, 3, 'Massage your hair gently.', 'step3-wash-hair.png', 'evening/step3-wash-hair.json', 'assets/audio/routines/evening/6-take-a-bath/steps/602_step3.mp3'),
(49, 602, 4, 'Rinse your hair thoroughly.', 'step4-rinse-hair.png', 'evening/step4-rinse-hair.json', 'assets/audio/routines/evening/6-take-a-bath/steps/602_step4.mp3'),
(50, 603, 1, 'Take a clean towel.', 'step1-take-towel.png', 'evening/step1-take-towel.json', 'assets/audio/routines/evening/6-take-a-bath/steps/603_step1.mp3'),
(51, 603, 2, 'Wrap the towel around your body.', 'step2-wrap-towel.png', 'evening/step2-wrap-towel.json', 'assets/audio/routines/evening/6-take-a-bath/steps/603_step2.mp3'),
(52, 603, 3, 'Gently dry your body.', 'step3-dry-body.png', 'evening/step3-dry-body.json', 'assets/audio/routines/evening/6-take-a-bath/steps/603_step3.mp3'),
(53, 701, 1, 'Hold your shirt.', 'step1-hold-shirt.png', 'evening/step1-hold-shirt.json', 'assets/audio/routines/evening/7-change-clothes/steps/701_step1.mp3'),
(54, 701, 2, 'Put your head through the neck opening.', 'step2-head-through-shirt.png', 'evening/step2-head-through-shirt.json', 'assets/audio/routines/evening/7-change-clothes/steps/701_step2.mp3'),
(55, 701, 3, 'Put your arms through the sleeves.', 'step3-arms-through-sleeves.png', 'evening/step3-arms-through-sleeves.json', 'assets/audio/routines/evening/7-change-clothes/steps/701_step3.mp3'),
(56, 701, 4, 'Pull your shirt down comfortably.', 'step4-adjust-shirt.png', 'evening/step4-adjust-shirt.json', 'assets/audio/routines/evening/7-change-clothes/steps/701_step4.mp3'),
(57, 702, 1, 'Hold your pants by the waistband.', 'step1-hold-pants.png', 'evening/step1-hold-pants.json', 'assets/audio/routines/evening/7-change-clothes/steps/702_step1.mp3'),
(58, 702, 2, 'Put one leg into each leg opening.', 'step2-legs-in-pants.png', 'evening/step2-legs-in-pants.json', 'assets/audio/routines/evening/7-change-clothes/steps/702_step2.mp3'),
(59, 702, 3, 'Pull your pants up to your waist.', 'step3-pull-up-pants.png', 'evening/step3-pull-up-pants.json', 'assets/audio/routines/evening/7-change-clothes/steps/702_step3.mp3'),
(60, 703, 1, 'Hold the hanger.', 'step1-hold-hanger.png', 'evening/step1-hold-hanger.json', 'assets/audio/routines/evening/7-change-clothes/steps/703_step1.mp3'),
(61, 703, 2, 'Place your shirt on the hanger.', 'step2-shirt-on-hanger.png', 'evening/step2-shirt-on-hanger.json', 'assets/audio/routines/evening/7-change-clothes/steps/703_step2.mp3'),
(62, 703, 3, 'Hang the clothes in the wardrobe.', 'step3-hang-clothes.png', 'evening/step3-hang-clothes.json', 'assets/audio/routines/evening/7-change-clothes/steps/703_step3.mp3'),
(63, 801, 1, 'Put the toothpaste on the toothbrush.', 'step1-toothpaste.png', 'night/brushing_step1.json', 'assets/audio/routines/night/8-brush-your-teeth/steps/801_step1.mp3'),
(64, 801, 2, 'Brush your teeth.', 'step2-brushing.png', 'night/brushing_step2.json', 'assets/audio/routines/night/8-brush-your-teeth/steps/801_step2.mp3'),
(65, 801, 3, 'Your teeth are clean!', 'step3-teeth-clean.png', 'night/done_brushing_v2.json', 'assets/audio/routines/night/8-brush-your-teeth/steps/801_step3.mp3'),
(66, 802, 1, 'Open the toothpaste cap.', 'step1-open-cap.png', 'night/step1-open-cap.json', 'assets/audio/routines/night/8-brush-your-teeth/steps/802_step1.mp3'),
(67, 802, 2, 'Squeeze a small amount onto your toothbrush.', 'step2-squeeze-toothpaste.png', 'night/step2-squeeze-toothpaste.json', 'assets/audio/routines/night/8-brush-your-teeth/steps/802_step2.mp3'),
(68, 802, 3, 'Close the toothpaste cap.', 'step3-close-cap.png', 'night/step3-close-cap.json', 'assets/audio/routines/night/8-brush-your-teeth/steps/802_step3.mp3'),
(69, 901, 1, 'Choose your clean pyjamas.', 'step1-choose-pyjamas.png', 'night/step1-choose-pyjamas.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/901_step1.mp3'),
(70, 901, 2, 'Put on your pyjama top.', 'step2-pyjama-top.png', 'night/step2-pyjama-top.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/901_step2.mp3'),
(71, 901, 3, 'Put on your pyjama bottoms.', 'step3-pyjama-bottom.png', 'night/step3-pyjama-bottom.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/901_step3.mp3'),
(72, 902, 1, 'Place the pillow at the top of your bed.', 'step1-place-pillow.png', 'night/step1-place-pillow.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/902_step1.mp3'),
(73, 902, 2, 'Adjust the pillow comfortably.', 'step2-adjust-pillow.png', 'night/step2-adjust-pillow.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/902_step2.mp3'),
(74, 902, 3, 'Rest your head on the pillow.', 'step3-rest-head.png', 'night/step3-rest-head.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/902_step3.mp3'),
(75, 903, 1, 'Take your blanket.', 'step1-take-blanket.png', 'night/step1-take-blanket.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/903_step1.mp3'),
(76, 903, 2, 'Spread the blanket over your body.', 'step2-spread-blanket.png', 'night/step2-spread-blanket.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/903_step2.mp3'),
(77, 903, 3, 'Make yourself comfortable and rest.', 'step3-rest-under-blanket.png', 'night/step3-rest-under-blanket.json', 'assets/audio/routines/night/9-get-ready-for-bed/steps/903_step3.mp3');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_learner`
--

CREATE TABLE `teacher_learner` (
  `assignment_id` int NOT NULL,
  `learner_id` int NOT NULL,
  `teacher_id` int NOT NULL,
  `assigned_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teacher_learner`
--

INSERT INTO `teacher_learner` (`assignment_id`, `learner_id`, `teacher_id`, `assigned_at`) VALUES
(1, 2, 1, '2026-12-31 04:59:22'),
(2, 3, 1, '2026-12-31 08:16:17'),
(3, 5, 4, '2026-12-31 08:24:33'),
(4, 6, 4, '2026-12-31 08:44:46'),
(5, 8, 7, '2026-12-31 09:38:07'),
(6, 9, 4, '2026-12-31 16:13:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('teacher','learner') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Test Teacher', 'teacher.test@dailysteps.com', '$2b$12$ULHC3DedhybbRl7OFp7WfOX3.ubVjjDKbPs9Ay3xHF8Wh6sqbDUBa', 'teacher', '2026-12-31 04:57:42'),
(2, 'Test Learner', 'learner.test@dailysteps.com', '$2b$12$UaIVnbhH5uMZkjEQwjZBROz7vduhLQ9laJZ3uw8RrA7vODPzUd46G', 'learner', '2026-12-31 04:59:22'),
(3, 'ahmad', 'ahmad@gmail.com', '$2b$12$LGLPTQsHczyyOVhv7t7A.u9AglCBwThPQiezywwBstYNwuAfumpOy', 'learner', '2026-12-31 08:16:17'),
(4, 'Husna', 'nhusna1424@gmail.com', '$2b$12$xUMdVBAqYPlM4eLE/lHAlOanOelnIDxttAHfTEJqetd8cZO0T4nV.', 'teacher', '2026-12-31 08:23:43'),
(5, 'Muhammad Taufiq', 'taufiqusm26@gmail.com', '$2b$12$CeQbQ9bkAZu0kOggkeQAUuUcWvalWqOZvo1NR044Z3RA4MYKZJ8P6', 'learner', '2026-12-31 08:24:33'),
(6, 'siti', 'siti@gmail.com', '$2b$12$U2Av.h4l7bRhy3wtQnNJoeds4YBK.Tq19/k9/LnYt3N1L09o/NpJO', 'learner', '2026-12-31 08:44:46'),
(7, 'Ali', 'ali@gmail.com', '$2b$12$JXyDizUPHec7/2izGVShFuirSnZnTfSATfRn0Du9Lu1xB5yQmhKLC', 'teacher', '2026-12-31 09:33:14'),
(8, 'Abdul Ahmad', 'abdahmad@gmail.com', '$2b$12$FNRyXti1GeMj6oW0mc.7h.z2Nc69/fxecYcfP5WI80d3WfIEjUK4a', 'learner', '2026-12-31 09:38:07'),
(9, 'abu', 'abu@gmail.com', '$2b$12$uOKmntt/KN16UXqVS63dSORHxmlCE4diU9N8xfRmM8isdSa.wEOXa', 'learner', '2026-12-31 16:13:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessment_attempts`
--
ALTER TABLE `assessment_attempts`
  ADD PRIMARY KEY (`assessment_id`),
  ADD KEY `fk_assessment_routine` (`routine_id`),
  ADD KEY `fk_assessment_object` (`object_id`),
  ADD KEY `idx_assessment_learner` (`learner_id`),
  ADD KEY `idx_assessment_date` (`assessment_date`);

--
-- Indexes for table `assessment_step_mistakes`
--
ALTER TABLE `assessment_step_mistakes`
  ADD PRIMARY KEY (`mistake_id`),
  ADD UNIQUE KEY `unique_assessment_step` (`assessment_id`,`step_number`);

--
-- Indexes for table `learner_disabilities`
--
ALTER TABLE `learner_disabilities`
  ADD PRIMARY KEY (`disability_id`),
  ADD UNIQUE KEY `unique_learner_disability` (`learner_id`,`disability_type`);

--
-- Indexes for table `learning_activity_progress`
--
ALTER TABLE `learning_activity_progress`
  ADD PRIMARY KEY (`progress_id`),
  ADD UNIQUE KEY `unique_learner_routine` (`learner_id`,`routine_id`),
  ADD KEY `fk_progress_routine` (`routine_id`),
  ADD KEY `idx_progress_learner` (`learner_id`),
  ADD KEY `idx_progress_completed_at` (`completed_at`);

--
-- Indexes for table `learning_dayparts`
--
ALTER TABLE `learning_dayparts`
  ADD PRIMARY KEY (`daypart_id`),
  ADD UNIQUE KEY `daypart_name` (`daypart_name`);

--
-- Indexes for table `learning_objects`
--
ALTER TABLE `learning_objects`
  ADD PRIMARY KEY (`object_id`),
  ADD KEY `fk_object_routine` (`routine_id`);

--
-- Indexes for table `learning_routines`
--
ALTER TABLE `learning_routines`
  ADD PRIMARY KEY (`routine_id`),
  ADD KEY `fk_routine_daypart` (`daypart_id`);

--
-- Indexes for table `learning_steps`
--
ALTER TABLE `learning_steps`
  ADD PRIMARY KEY (`step_id`),
  ADD UNIQUE KEY `unique_object_step` (`object_id`,`step_number`);

--
-- Indexes for table `teacher_learner`
--
ALTER TABLE `teacher_learner`
  ADD PRIMARY KEY (`assignment_id`),
  ADD UNIQUE KEY `learner_id` (`learner_id`),
  ADD KEY `fk_assignment_teacher` (`teacher_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assessment_attempts`
--
ALTER TABLE `assessment_attempts`
  MODIFY `assessment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `assessment_step_mistakes`
--
ALTER TABLE `assessment_step_mistakes`
  MODIFY `mistake_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `learner_disabilities`
--
ALTER TABLE `learner_disabilities`
  MODIFY `disability_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `learning_activity_progress`
--
ALTER TABLE `learning_activity_progress`
  MODIFY `progress_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `learning_dayparts`
--
ALTER TABLE `learning_dayparts`
  MODIFY `daypart_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `learning_steps`
--
ALTER TABLE `learning_steps`
  MODIFY `step_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `teacher_learner`
--
ALTER TABLE `teacher_learner`
  MODIFY `assignment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assessment_attempts`
--
ALTER TABLE `assessment_attempts`
  ADD CONSTRAINT `fk_assessment_learner` FOREIGN KEY (`learner_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assessment_object` FOREIGN KEY (`object_id`) REFERENCES `learning_objects` (`object_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assessment_routine` FOREIGN KEY (`routine_id`) REFERENCES `learning_routines` (`routine_id`) ON DELETE CASCADE;

--
-- Constraints for table `assessment_step_mistakes`
--
ALTER TABLE `assessment_step_mistakes`
  ADD CONSTRAINT `fk_mistake_assessment` FOREIGN KEY (`assessment_id`) REFERENCES `assessment_attempts` (`assessment_id`) ON DELETE CASCADE;

--
-- Constraints for table `learner_disabilities`
--
ALTER TABLE `learner_disabilities`
  ADD CONSTRAINT `fk_disability_learner` FOREIGN KEY (`learner_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `learning_activity_progress`
--
ALTER TABLE `learning_activity_progress`
  ADD CONSTRAINT `fk_progress_learner` FOREIGN KEY (`learner_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_progress_routine` FOREIGN KEY (`routine_id`) REFERENCES `learning_routines` (`routine_id`) ON DELETE CASCADE;

--
-- Constraints for table `learning_objects`
--
ALTER TABLE `learning_objects`
  ADD CONSTRAINT `fk_object_routine` FOREIGN KEY (`routine_id`) REFERENCES `learning_routines` (`routine_id`) ON DELETE CASCADE;

--
-- Constraints for table `learning_routines`
--
ALTER TABLE `learning_routines`
  ADD CONSTRAINT `fk_routine_daypart` FOREIGN KEY (`daypart_id`) REFERENCES `learning_dayparts` (`daypart_id`) ON DELETE CASCADE;

--
-- Constraints for table `learning_steps`
--
ALTER TABLE `learning_steps`
  ADD CONSTRAINT `fk_step_object` FOREIGN KEY (`object_id`) REFERENCES `learning_objects` (`object_id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_learner`
--
ALTER TABLE `teacher_learner`
  ADD CONSTRAINT `fk_assignment_learner` FOREIGN KEY (`learner_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assignment_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
