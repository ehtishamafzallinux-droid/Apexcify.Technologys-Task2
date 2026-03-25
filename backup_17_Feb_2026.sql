-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 17, 2026 at 12:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `Username`, `Email`, `Password`) VALUES
(1, 'admin', 'admin@school.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `adminss`
--

CREATE TABLE `adminss` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `teacher_name` varchar(100) NOT NULL,
  `teacher_qualification` varchar(100) DEFAULT NULL,
  `teacher_contact` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `teacher_name`, `teacher_qualification`, `teacher_contact`, `created_at`, `updated_at`) VALUES
(50, 'Playgroup', 'Ma\'am Alishba', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(51, 'Nursery', 'Ma\'am Iram', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(52, 'Prep', 'Ma\'am Samra', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(53, 'Class 1', 'Ma\'am Seema', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(54, '1st', 'Ma\'am Seema', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(55, 'Class 2', 'Ma\'am Aaliya', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(56, '2nd', 'Ma\'am Aaliya', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(57, 'Class 3', 'Ma\'am Shakeela', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(58, '3rd', 'Ma\'am Shakeela', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(59, 'Class 4', 'Ma\'am Saniya', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(60, '4th', 'Ma\'am Saniya', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(61, 'Class 5', 'Ma\'am Safeena', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(62, '5th', 'Ma\'am Safeena', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(63, 'Class 6', 'Ma\'am Najma', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(64, '6th', 'Ma\'am Najma', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(65, 'Class 7', 'Ma\'am Rabia', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(66, '7th', 'Ma\'am Rabia', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(67, 'Class 8', 'Ma\'am Maria', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(68, '8th', 'Ma\'am Maria', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(69, 'Class 9', 'Ma\'am Aasiya', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(70, '9th', 'Ma\'am Aasiya', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(71, 'Class 10', 'Sir Ghazi Abbas', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56'),
(72, '10th', 'Sir Ghazi Abbas', NULL, NULL, '2026-02-16 15:10:56', '2026-02-16 15:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `fee_structure`
--

CREATE TABLE `fee_structure` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `monthly_fee` decimal(10,2) NOT NULL,
  `admission_fee` decimal(10,2) DEFAULT 0.00,
  `exam_fee` decimal(10,2) DEFAULT 0.00,
  `transport_fee` decimal(10,2) DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_structure`
--

INSERT INTO `fee_structure` (`id`, `class_name`, `monthly_fee`, `admission_fee`, `exam_fee`, `transport_fee`, `updated_at`) VALUES
(1, 'Nursery', 1500.00, 500.00, 200.00, 0.00, '2026-02-12 18:48:29'),
(2, 'KG', 1800.00, 500.00, 200.00, 0.00, '2026-02-12 18:48:29'),
(3, '1st', 2000.00, 1000.00, 300.00, 500.00, '2026-02-12 18:48:29'),
(4, '2nd', 2000.00, 1000.00, 300.00, 500.00, '2026-02-12 18:48:29'),
(5, '3rd', 2200.00, 1000.00, 300.00, 500.00, '2026-02-12 18:48:29'),
(6, '4th', 2200.00, 1000.00, 300.00, 500.00, '2026-02-12 18:48:29'),
(7, '5th', 2500.00, 1000.00, 300.00, 500.00, '2026-02-12 18:48:29'),
(8, '6th', 2800.00, 1500.00, 400.00, 600.00, '2026-02-12 18:48:29'),
(9, '7th', 2800.00, 1500.00, 400.00, 600.00, '2026-02-12 18:48:29'),
(10, '8th', 3000.00, 1500.00, 400.00, 600.00, '2026-02-12 18:48:29'),
(11, '9th', 3500.00, 2000.00, 500.00, 700.00, '2026-02-12 18:48:29'),
(12, '10th', 3500.00, 2000.00, 500.00, 700.00, '2026-02-12 18:48:29');

-- --------------------------------------------------------

--
-- Table structure for table `fee_submission`
--

CREATE TABLE `fee_submission` (
  `id` int(11) NOT NULL,
  `Student_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `month` varchar(20) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'cash',
  `receipt_no` varchar(50) NOT NULL,
  `submitted_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `FOREIGN KEY` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_submission`
--

INSERT INTO `fee_submission` (`id`, `Student_id`, `amount`, `payment_date`, `month`, `year`, `payment_method`, `receipt_no`, `submitted_by`, `created_at`, `FOREIGN KEY`) VALUES
(1, 1, 2500.00, '2026-02-01', 'February', '2026', 'Cash', 'RCP-20260201-001', 1, '2026-02-12 19:08:19', 0),
(2, 2, 2800.00, '2026-02-01', 'February', '2026', 'Online', 'RCP-20260201-002', 1, '2026-02-12 19:08:19', 0),
(3, 3, 2000.00, '2026-02-02', 'February', '2026', 'Cash', 'RCP-20260202-001', 1, '2026-02-12 19:08:19', 0),
(4, 4, 3000.00, '2026-02-03', 'February', '2026', 'Card', 'RCP-20260203-001', 1, '2026-02-12 19:08:19', 0),
(5, 5, 3500.00, '2026-02-05', 'February', '2026', 'Cheque', 'RCP-20260205-001', 1, '2026-02-12 19:08:19', 0),
(6, 1, 2500.00, '2026-02-13', 'March', '2026', 'Cash', 'RCP-MAR-001', 1, '2026-02-12 19:09:26', 0),
(7, 2, 2800.00, '2026-02-13', 'March', '2026', 'Online', 'RCP-MAR-002', 1, '2026-02-12 19:09:26', 0);

-- --------------------------------------------------------

--
-- Table structure for table `fee_submissions`
--

CREATE TABLE `fee_submissions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'cash',
  `receipt_no` varchar(50) DEFAULT NULL,
  `submitted_by` int(11) DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_submissions`
--

INSERT INTO `fee_submissions` (`id`, `student_id`, `amount`, `payment_date`, `month`, `year`, `payment_method`, `receipt_no`, `submitted_by`, `created_at`) VALUES
(21, 6, 2500.00, '2026-02-15', 'February', '2026', 'Cash', NULL, 2147483647, '2026-02-16 15:31:03'),
(22, 5, 6700.00, '2026-02-16', 'March', '2026', 'Online', 'RCP-20260216-253', 1, '2026-02-16 18:33:20'),
(23, 5, 6700.00, '2026-02-16', 'March', '2026', 'Online', 'RCP-20260216-822', 1, '2026-02-16 18:33:39'),
(24, 2, 6700.00, '2026-02-16', 'April', '2026', 'Cash', 'RCP-20260216-118', 1, '2026-02-16 18:40:46'),
(25, 7, 2300.00, '2026-02-17', 'April', '2026', 'Cash', 'RCP-20260217-655', 1, '2026-02-17 06:12:27');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `type` enum('fee_reminder','holiday','exam','general') DEFAULT 'general',
  `target_class` varchar(50) DEFAULT 'all',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `message`, `type`, `target_class`, `created_by`, `created_at`) VALUES
(1, 'Welcome to New Session', 'School will reopen on March 1st, 2026', 'general', 'all', NULL, '2026-02-16 08:00:45'),
(2, 'Fee Reminder', 'February fee due date is approaching', 'fee_reminder', 'all', NULL, '2026-02-16 08:00:45');

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(11) NOT NULL,
  `receipt_no` varchar(50) NOT NULL,
  `fee_submission_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `late_fine` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT 'Cash',
  `generated_by` int(11) DEFAULT NULL,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pdf_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `receipts`
--

INSERT INTO `receipts` (`id`, `receipt_no`, `fee_submission_id`, `student_id`, `amount`, `month`, `year`, `late_fine`, `payment_method`, `generated_by`, `generated_at`, `pdf_path`) VALUES
(1, 'RCP-20260216-118', 24, 2, 6700.00, 'April', '2026', 0.00, 'Cash', 1, '2026-02-16 18:40:46', NULL),
(2, 'RCP-20260217-655', 25, 7, 2300.00, 'April', '2026', 0.00, 'Cash', 1, '2026-02-17 06:12:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `Student_name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Roll_No` varchar(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `Class` varchar(50) NOT NULL,
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `Student_name`, `Email`, `Roll_No`, `username`, `password`, `is_active`, `Class`, `Created_At`) VALUES
(1, 'Alia ', 'alia@gmail.com', '217', '217', '$2y$10$H3kZ.QpshJG4Yk1yEJZuAeBtJp.lPDUHjGioKE8PKdLwssjrbAHW2', 1, '8th', '2026-02-16 05:42:58'),
(2, 'Sana', 'sana@gmail.com', '678', '678', '$2y$10$q1kUcIrETPOV1ED6/pza1OOjghjR/6IPUa3XhFkJM0d9lO.vPOP5S', 1, '4th', '2026-02-16 05:42:58'),
(3, 'Alia', 'aliamuhafzal@gmail.com', '567', '567', '$2y$10$QujO.HNIfJSY.gDtc1ZwtuW1zt9F5N4t/z68orzwVfOkHYZHz447i', 1, '10th', '2026-02-16 05:42:58'),
(4, 'wuyeuq', 'uweiw@gmail.com', '87', '87', '$2y$10$APjpxwPsl37BqTvvlNKHYOqzG2Xk4H54qw5505a0nvvAzwCh.yURS', 1, '8th', '2026-02-16 05:42:59'),
(5, 'Sidra', 'sidra@gmail.com', '456', '456', '$2y$10$eNusOGe4xr4U.E7hmseXo.MLEAoBxWL6xdbstryaHFdWKT/al/R0C', 1, '8th', '2026-02-16 05:42:59'),
(6, 'Fareena', 'Fareena@gmail.com', '123', '123', '$2y$10$af1sPNJKgIccmLhlgIK.GOzRmCnhR59GMmTge4cmXeGNuYAICt3Ru', 1, '5th', '2026-02-16 05:42:59'),
(7, 'Areeba', 'areeba@gmail.com', '789', '789', '$2y$10$65oC.co5qEoKJ7WtGRkOseLfB1hx4QLr0cijzh4TmMxQZCMcZ0eJ.', 1, '4th', '2026-02-16 05:42:59'),
(8, 'jdhs', 'sidra@gmail.com', '456', '456', '$2y$10$EvyUE7zlsfeo1dPXjXuWOeNodG3EI0KJ7KxNHxlbwUZ.Kodzq.Z22', 1, '8th', '2026-02-16 05:42:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adminss`
--
ALTER TABLE `adminss`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`class_name`);

--
-- Indexes for table `fee_structure`
--
ALTER TABLE `fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_submission`
--
ALTER TABLE `fee_submission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Student_id` (`Student_id`);

--
-- Indexes for table `fee_submissions`
--
ALTER TABLE `fee_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD KEY `fee_submission_id` (`fee_submission_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `generated_by` (`generated_by`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `adminss`
--
ALTER TABLE `adminss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `fee_structure`
--
ALTER TABLE `fee_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `fee_submission`
--
ALTER TABLE `fee_submission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `fee_submissions`
--
ALTER TABLE `fee_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`);

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`fee_submission_id`) REFERENCES `fee_submissions` (`id`),
  ADD CONSTRAINT `receipts_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `receipts_ibfk_3` FOREIGN KEY (`generated_by`) REFERENCES `admins` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
