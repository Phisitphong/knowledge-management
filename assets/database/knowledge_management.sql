-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 03:44 PM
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
-- Database: `knowledge_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth_logs`
--

CREATE TABLE `auth_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `log_action` enum('LOGIN','LOGOUT') NOT NULL,
  `log_status` enum('SUCCESS','FAILED') NOT NULL,
  `log_message` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `log_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auth_logs`
--

INSERT INTO `auth_logs` (`log_id`, `user_id`, `log_action`, `log_status`, `log_message`, `ip_address`, `user_agent`, `log_date`) VALUES
(1, 23438, 'LOGIN', 'SUCCESS', 'เข้าสู่ระบบสำเร็จ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-10-31 14:36:58');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) NOT NULL,
  `img` varchar(50) NOT NULL,
  `pdfFile` varchar(50) NOT NULL,
  `book_name` varchar(100) NOT NULL,
  `category` set('สารบรรณ','งานศึกษา','งานพิมพ์') NOT NULL,
  `pages` smallint(5) UNSIGNED NOT NULL,
  `fiscal_year` mediumint(4) NOT NULL,
  `department` set('กองสารบรรณ','กองโรงพิมพ์','โรงเรียนสารบรรณ','กองแผนและโครงการ','แผนกธุรการ') NOT NULL,
  `status` enum('publish','unpublish') NOT NULL,
  `published` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `uploaded` datetime NOT NULL,
  `last_modified` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `views` int(10) UNSIGNED NOT NULL,
  `downloads` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `books_logs`
--

CREATE TABLE `books_logs` (
  `log_id` int(10) UNSIGNED NOT NULL,
  `log_book_id` int(10) UNSIGNED NOT NULL,
  `log_action` enum('CREATE','UPDATE','DELETE') NOT NULL,
  `log_status` enum('SUCCESS','FAIL') NOT NULL DEFAULT 'SUCCESS',
  `log_bookname` varchar(255) DEFAULT NULL,
  `log_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`log_details`)),
  `log_newdetails` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`log_newdetails`)),
  `log_message` text DEFAULT NULL,
  `log_action_by` varchar(50) DEFAULT NULL,
  `log_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `title` set('จ.ต.','จ.ท.','จ.อ.','พ.จ.ต.','พ.จ.ท.','พ.จ.อ.','ร.ต.','ร.ท.','ร.อ.','น.ต.','น.ท.','น.อ.') NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `urole` enum('1','2') NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT 'status 1 meaning Online\r\nstatus 2 meaning Offline',
  `create_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_modified` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `username`, `password`, `title`, `firstname`, `lastname`, `urole`, `status`, `create_at`, `last_modified`) VALUES
(1, 10001, 'services', '$2y$10$CxR2QBnKgkTZESTKkIDjNuU8M9oBKh8lTsgM6.jopyxuQzQMJ11TO', 'ร.ต.', 'ทดสอบ', 'ทดสอบ...', '1', '1', '2025-10-31 14:37:23', '2025-10-31 14:37:38');

-- --------------------------------------------------------

--
-- Table structure for table `users_logs`
--

CREATE TABLE `users_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action_by` varchar(50) NOT NULL,
  `log_action` enum('CREATE','UPDATE','DELETE') NOT NULL,
  `target_user` varchar(100) NOT NULL,
  `target_user_id` int(10) UNSIGNED DEFAULT NULL,
  `log_status` enum('SUCCESS','FAIL') NOT NULL DEFAULT 'SUCCESS',
  `log_message` text DEFAULT NULL,
  `log_details` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `log_newdetails` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `log_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth_logs`
--
ALTER TABLE `auth_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `books_logs`
--
ALTER TABLE `books_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_logs`
--
ALTER TABLE `users_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth_logs`
--
ALTER TABLE `auth_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `books_logs`
--
ALTER TABLE `books_logs`
  MODIFY `log_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users_logs`
--
ALTER TABLE `users_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
