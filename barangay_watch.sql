-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2026 at 07:34 PM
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
-- Database: `barangay_watch`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `status`) VALUES
(1, 'admin_luis', 'lowest', 'Luis Miguel Asuncion', 'Inactive'),
(2, 'admin_steven', 'pogiako123', 'Steven Angelo Martinez', 'Inactive'),
(3, 'admin_dominic', 'pogipogi', 'Dominic Aquino', 'Inactive'),
(4, 'admin_julian', 'joshuag', 'Julian Magrata', 'Inactive'),
(5, 'admin_leo', 'mcdomcdo', 'Leo Almazar', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

DROP TABLE IF EXISTS `otp_codes`;
CREATE TABLE `otp_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp_hash` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `email`, `otp_hash`, `expires_at`, `attempts`, `is_used`, `created_at`) VALUES
(2, 'leywinarthur261@gmail.com', '3aafa80b9f927c736dcba1b43bbbf1059a4f2aa796558b7f11c128dfe8b4ec93', '2026-06-16 12:47:04', 0, 1, '2026-06-16 10:37:04'),
(3, 'angelomartinezsteven@gmail.com', 'c1d728e3aa68b38722222003c771e794215e19573d7757f38b307becdab97b8e', '2026-06-16 16:33:48', 0, 1, '2026-06-16 14:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `report_type` varchar(50) NOT NULL,
  `priority` varchar(20) DEFAULT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `handled_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user`, `report_type`, `priority`, `description`, `location`, `status`, `handled_by`, `updated_at`, `created_at`) VALUES
(10, 9, 'Barangay Issue', 'Urgent', 'MAY BUMAGSAK NA PUNO SA KALSADA', 'Sa may loyola. Tabi ng bentahan ng bulaklak', 'Rejected', 1, '2026-06-16 18:49:25', '2026-06-16 04:31:06'),
(11, 9, 'Official', 'Normal', 'Officials: SK Official: sk_kagawad_1 | Complaint: harassment | Incident Date: 2026-06-05 | Details: Nangsaksak ng matanda', '', 'Under Review', 2, '2026-06-16 22:19:57', '2026-06-16 08:18:37'),
(12, 8, 'Barangay Issue', 'High', 'faasawatwersatwrasdw', 'adadwa', 'Rejected', 2, '2026-06-17 00:32:38', '2026-06-16 10:16:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `age` int(11) NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(20) NOT NULL,
  `civil_status` varchar(50) DEFAULT NULL,
  `verification_id` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT '',
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_hidden` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `address`, `phone`, `email`, `occupation`, `age`, `birthday`, `gender`, `civil_status`, `verification_id`, `status`, `verified_by`, `verified_at`, `created_at`, `is_hidden`) VALUES
(8, 'CallMeGelooo', '$2y$10$ORNYn81i/nk0ASSiVXxYRucb2H9zzvZIU.iD28mBubeBiwQhqFniG', 'Martinez, Steven Angelo G.', '123 General Ordoñez St., Marikina Heights', '09212784905', 'angelomartinezsteven@gmail.com', NULL, 18, NULL, 'male', NULL, 'uploads/verification_ids/verif_1781602946_c857f674.png', 'Verified', 2, '2026-06-16 22:22:09', '2026-06-16 09:42:26', 0),
(9, 'umagiee', '$2y$10$NGKU9KQnI5IqCkwqn9n19uzD/DXHStdjM1xmmGTEdBi.hOIf3etee', 'Umag, Noa', '124 Mckinley Hill, Makati City', '09292779432', 'leywinarthur261@gmail.com', 'Student', 22, '2004-08-11', 'female', 'single', 'uploads/verification_ids/verif_1781605661_bcd95b3a.png', 'Verified', 1, '2026-06-16 18:28:27', '2026-06-16 10:27:41', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_email` (`email`),
  ADD KEY `idx_otp_expires` (`expires_at`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user`),
  ADD KEY `fk_reports_handled_by` (`handled_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_verified_by` (`verified_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_reports_handled_by` FOREIGN KEY (`handled_by`) REFERENCES `admins` (`id`),
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `admins` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
