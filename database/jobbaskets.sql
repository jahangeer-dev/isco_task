-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 02:24 PM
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
-- Database: `jobbaskets`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidate_master`
--

CREATE TABLE `candidate_master` (
  `can_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `can_name` varchar(150) NOT NULL,
  `can_photo` varchar(250) DEFAULT NULL,
  `can_gender` enum('male','female','transgender') DEFAULT NULL,
  `can_dob` date DEFAULT NULL,
  `can_work_status` enum('fresher','experienced') NOT NULL,
  `can_exp_year` int(11) DEFAULT NULL,
  `can_exp_month` int(11) DEFAULT NULL,
  `can_curr_salary` decimal(10,2) DEFAULT NULL,
  `can_np_id` int(11) DEFAULT NULL,
  `can_city` varchar(50) DEFAULT NULL,
  `can_area` varchar(100) DEFAULT NULL,
  `can_facebook` varchar(250) DEFAULT NULL,
  `can_twitter` varchar(250) DEFAULT NULL,
  `can_linkedin` varchar(250) DEFAULT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidate_master`
--

INSERT INTO `candidate_master` (`can_id`, `user_id`, `can_name`, `can_photo`, `can_gender`, `can_dob`, `can_work_status`, `can_exp_year`, `can_exp_month`, `can_curr_salary`, `can_np_id`, `can_city`, `can_area`, `can_facebook`, `can_twitter`, `can_linkedin`, `created_on`, `updated_on`, `created_by`, `updated_by`) VALUES
(1, 1, 'Deepa', NULL, 'female', '1984-04-27', 'experienced', 4, 3, 75000.00, 4, '', '', 'asdfas34r32432', '', '', '2026-02-06 10:27:48', '2026-02-12 08:25:26', 1, 0),
(2, 2, 'Sivani', NULL, NULL, NULL, 'experienced', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-06 10:31:39', '2026-02-06 10:31:39', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `employer_master`
--

CREATE TABLE `employer_master` (
  `emp_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `emp_company_name` varchar(250) NOT NULL,
  `emp_contact_name` varchar(250) NOT NULL,
  `emp_add_contact_no` varchar(20) DEFAULT NULL,
  `emp_city` varchar(150) DEFAULT NULL,
  `emp_area` varchar(250) DEFAULT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notice_period_master`
--

CREATE TABLE `notice_period_master` (
  `np_id` int(11) NOT NULL,
  `np_value` varchar(50) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_on` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notice_period_master`
--

INSERT INTO `notice_period_master` (`np_id`, `np_value`, `status`, `created_on`, `updated_on`, `created_by`, `updated_by`) VALUES
(1, '15 days', 'active', '2026-02-06 14:31:44', '2026-02-06 14:31:44', 1, 1),
(2, '1 Month', 'active', '2026-02-06 14:31:44', '2026-02-06 14:31:44', 1, 1),
(3, '2 Months', 'active', '2026-02-06 14:31:44', '2026-02-06 14:31:44', 1, 1),
(4, '3 Months', 'active', '2026-02-06 14:31:44', '2026-02-06 14:31:44', 1, 1),
(5, 'More than 3 months', 'active', '2026-02-06 14:31:44', '2026-02-06 14:31:44', 1, 1),
(6, 'Serving Notice Period', 'active', '2026-02-06 14:31:44', '2026-02-06 14:31:44', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` bigint(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `email_verified` enum('yes','no') NOT NULL DEFAULT 'no',
  `phone_no` varchar(20) NOT NULL,
  `phone_no_verified` enum('yes','no') NOT NULL DEFAULT 'no',
  `password` varchar(255) NOT NULL,
  `user_type` enum('employer','candidate','jbsuperadmin') NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `email_verified`, `phone_no`, `phone_no_verified`, `password`, `user_type`, `created_on`, `updated_on`, `created_by`, `updated_by`) VALUES
(1, 'deepsnd@gmail.com', 'no', '9940368028', 'no', '$2y$10$KFXdLuvaW0yt/5kXKjqv6eZAplyLcSu/9Sda9/o/eLDEWwuR0EMga', 'candidate', '2026-02-06 10:27:48', '2026-02-06 10:27:48', 1, 1),
(2, 'sivani@gmail.com', 'no', '9940368029', 'no', '$2y$10$kZL/XzdM.4YkcwB./AEi2u7LAlILVj07XePgWdra/p/8Oz.UW32De', 'candidate', '2026-02-06 10:31:39', '2026-02-06 10:31:39', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidate_master`
--
ALTER TABLE `candidate_master`
  ADD PRIMARY KEY (`can_id`),
  ADD UNIQUE KEY `fk_user_id_user_candidate` (`user_id`) USING BTREE,
  ADD KEY `fk_candidate_notice_period` (`can_np_id`) USING BTREE;

--
-- Indexes for table `employer_master`
--
ALTER TABLE `employer_master`
  ADD PRIMARY KEY (`emp_id`),
  ADD KEY `fk_user_id_user_employer` (`user_id`);

--
-- Indexes for table `notice_period_master`
--
ALTER TABLE `notice_period_master`
  ADD PRIMARY KEY (`np_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone_no` (`phone_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidate_master`
--
ALTER TABLE `candidate_master`
  MODIFY `can_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employer_master`
--
ALTER TABLE `employer_master`
  MODIFY `emp_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notice_period_master`
--
ALTER TABLE `notice_period_master`
  MODIFY `np_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidate_master`
--
ALTER TABLE `candidate_master`
  ADD CONSTRAINT `fk_candidate_notice_period` FOREIGN KEY (`can_np_id`) REFERENCES `notice_period_master` (`np_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_candidate_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `employer_master`
--
ALTER TABLE `employer_master`
  ADD CONSTRAINT `fk_user_id_user_employer` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
