-- Employer Details Schema for JobBaskets
-- Run this after jobbaskets.sql

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

-- --------------------------------------------------------
-- Master: Company Types
-- --------------------------------------------------------

CREATE TABLE `company_type_master` (
  `ct_id` int(11) NOT NULL AUTO_INCREMENT,
  `ct_value` varchar(100) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_on` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`ct_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `company_type_master` (`ct_value`) VALUES
('Private Limited'),
('Public Limited'),
('LLP'),
('Partnership'),
('Proprietorship'),
('NGO'),
('Startup');

-- --------------------------------------------------------
-- Master: Industry Types
-- --------------------------------------------------------

CREATE TABLE `industry_type_master` (
  `it_id` int(11) NOT NULL AUTO_INCREMENT,
  `it_value` varchar(100) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_on` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`it_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `industry_type_master` (`it_value`) VALUES
('IT & Software'),
('Manufacturing'),
('Healthcare'),
('Education'),
('Banking & Finance'),
('Retail'),
('Hospitality'),
('Construction'),
('Media & Entertainment'),
('Logistics & Transportation'),
('Consulting'),
('Telecom'),
('Real Estate'),
('Agriculture'),
('Others');

-- --------------------------------------------------------
-- Master: Job Types
-- --------------------------------------------------------

CREATE TABLE `job_type_master` (
  `jt_id` int(11) NOT NULL AUTO_INCREMENT,
  `jt_value` varchar(50) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_on` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`jt_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `job_type_master` (`jt_value`) VALUES
('Full-time'),
('Part-time'),
('Internship'),
('Contract');

-- --------------------------------------------------------
-- Main: Employer Details
-- --------------------------------------------------------

CREATE TABLE `employer_details_master` (
  `ed_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,

  -- Section 1: Basic Company Information
  `company_name` varchar(250) NOT NULL,
  `trade_name` varchar(250) DEFAULT NULL,
  `company_type_id` int(11) DEFAULT NULL,
  `industry_type_id` int(11) DEFAULT NULL,
  `company_description` text DEFAULT NULL,
  `year_of_establishment` year DEFAULT NULL,
  `company_size` varchar(50) DEFAULT NULL,
  `company_website` varchar(250) DEFAULT NULL,
  `company_logo` varchar(250) DEFAULT NULL,

  -- Section 2: Registered Office Address
  `addr_line1` varchar(250) DEFAULT NULL,
  `addr_line2` varchar(250) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `gst_registered_address` enum('yes','no') DEFAULT 'no',

  -- Section 3: Contact Person Details
  `contact_person_name` varchar(150) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `official_email` varchar(150) DEFAULT NULL,
  `alternate_contact_no` varchar(20) DEFAULT NULL,
  `linkedin_profile` varchar(250) DEFAULT NULL,

  -- Section 4: Legal & Compliance Documents
  `pan_card` varchar(20) DEFAULT NULL,
  `gst_certificate` varchar(50) DEFAULT NULL,
  `incorporation_cert` varchar(100) DEFAULT NULL,
  `shop_establishment_cert` varchar(100) DEFAULT NULL,
  `msme_certificate` varchar(100) DEFAULT NULL,
  `cin_number` varchar(30) DEFAULT NULL,
  `llpin` varchar(30) DEFAULT NULL,
  `tan_number` varchar(20) DEFAULT NULL,
  `company_reg_number` varchar(50) DEFAULT NULL,

  -- Section 6: Job Posting Preferences
  `hiring_locations` varchar(500) DEFAULT NULL,
  `remote_option` enum('yes','no') DEFAULT 'no',
  `salary_disclosure` enum('yes','no') DEFAULT 'yes',
  `profile_visibility` enum('public','private') DEFAULT 'public',

  -- Audit
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL,

  PRIMARY KEY (`ed_id`),
  UNIQUE KEY `fk_user_id_employer_details` (`user_id`),
  KEY `fk_employer_company_type` (`company_type_id`),
  KEY `fk_employer_industry_type` (`industry_type_id`),
  CONSTRAINT `fk_employer_details_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_employer_company_type` FOREIGN KEY (`company_type_id`) REFERENCES `company_type_master` (`ct_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_employer_industry_type` FOREIGN KEY (`industry_type_id`) REFERENCES `industry_type_master` (`it_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Junction: Employer Job Types (many-to-many)
-- --------------------------------------------------------

CREATE TABLE `employer_job_types` (
  `ejt_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `jt_id` int(11) NOT NULL,
  PRIMARY KEY (`ejt_id`),
  UNIQUE KEY `unique_user_jobtype` (`user_id`, `jt_id`),
  CONSTRAINT `fk_ejt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ejt_jobtype` FOREIGN KEY (`jt_id`) REFERENCES `job_type_master` (`jt_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
