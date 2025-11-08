-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 08:10 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `covid_test_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `full_name`, `created_at`) VALUES
(1, 'admin', 'admin@covidtest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', '2025-11-01 15:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `name`, `address`, `phone`, `email`, `city`, `state`, `pincode`, `latitude`, `longitude`, `created_at`) VALUES
(1, 'City General Hospital', '123 Main Street, Downtown', '+1234567890', 'info@citygeneral.com', 'Mumbai', 'Maharashtra', '400001', NULL, NULL, '2025-11-01 15:51:11'),
(2, 'Metro Medical Center', '456 Health Avenue, Central District', '+1234567891', 'contact@metromedical.com', 'Mumbai', 'Maharashtra', '400002', NULL, NULL, '2025-11-01 15:51:11'),
(3, 'Community Health Clinic', '789 Wellness Road, Suburb Area', '+1234567892', 'help@communityclinic.com', 'Mumbai', 'Maharashtra', '400003', NULL, NULL, '2025-11-01 15:51:11'),
(4, 'Advanced Diagnostics Lab', '321 Science Park, Tech Hub', '+1234567893', 'lab@advanceddiag.com', 'Mumbai', 'Maharashtra', '400004', NULL, NULL, '2025-11-01 15:51:11'),
(5, 'Emergency Care Hospital', '654 Emergency Lane, Medical District', '+1234567894', 'emergency@carehosp.com', 'Mumbai', 'Maharashtra', '400005', NULL, NULL, '2025-11-01 15:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `test_requests`
--

CREATE TABLE `test_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `test_id` varchar(20) NOT NULL,
  `test_type` enum('RT-PCR','Rapid Antigen','Antibody') NOT NULL,
  `symptoms` text DEFAULT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time NOT NULL,
  `status` enum('Pending','Approved','Sample Collected','Testing','Completed','Cancelled') DEFAULT 'Pending',
  `hospital_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_requests`
--

INSERT INTO `test_requests` (`id`, `user_id`, `test_id`, `test_type`, `symptoms`, `preferred_date`, `preferred_time`, `status`, `hospital_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'COVID202511018652', 'RT-PCR', 'mujhe kuch to hua hai', '2025-11-02', '10:00:00', 'Completed', 3, '2025-11-01 16:03:01', '2025-11-02 14:28:44'),
(2, 1, 'COVID202511033433', 'RT-PCR', 'Mereko kuch to hua hai ', '2025-11-10', '14:00:00', 'Completed', 3, '2025-11-03 05:46:57', '2025-11-03 05:49:15');

-- --------------------------------------------------------

--
-- Table structure for table `test_results`
--

CREATE TABLE `test_results` (
  `id` int(11) NOT NULL,
  `test_request_id` int(11) NOT NULL,
  `result` enum('Positive','Negative','Inconclusive') NOT NULL,
  `tested_date` date NOT NULL,
  `report_file` varchar(255) DEFAULT NULL,
  `lab_technician` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_results`
--

INSERT INTO `test_results` (`id`, `test_request_id`, `result`, `tested_date`, `report_file`, `lab_technician`, `notes`, `created_at`) VALUES
(1, 1, 'Positive', '2025-11-02', NULL, 'Dr KJ', 'iska positive hai 14 din quarantine kro\r\n', '2025-11-02 14:28:44'),
(2, 2, 'Positive', '2025-11-03', NULL, 'Ritesh', 'Isko positive hai ', '2025-11-03 05:49:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `address`, `date_of_birth`, `gender`, `created_at`, `updated_at`) VALUES
(1, 'Aryan Motwani', 'motwaniaryan735@gmail.com', '07000270580', '$2y$10$GsxtOCPZWl4IENVr7FDjq.SYe/E84mVxibQvt1yYZZAVHc1sM41BS', 'Front of sindhi dharam shala\r\nNear nagarpalika', '2003-11-12', 'Male', '2025-11-01 16:00:55', '2025-11-01 16:00:55'),
(2, 'Pawan Kumar', 'pawan@gmail.com', '123456', '$2y$10$0ayU.h2qhm0qr3fiKuV1seyxi/RtuJbxBN6J2MNjLC/E6ftu33.zi', 'Motihari', '2002-03-10', 'Male', '2025-11-03 06:58:20', '2025-11-03 06:58:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_requests`
--
ALTER TABLE `test_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `test_id` (`test_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- Indexes for table `test_results`
--
ALTER TABLE `test_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_request_id` (`test_request_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `test_requests`
--
ALTER TABLE `test_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `test_results`
--
ALTER TABLE `test_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `test_requests`
--
ALTER TABLE `test_requests`
  ADD CONSTRAINT `test_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `test_requests_ibfk_2` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `test_results`
--
ALTER TABLE `test_results`
  ADD CONSTRAINT `test_results_ibfk_1` FOREIGN KEY (`test_request_id`) REFERENCES `test_requests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
