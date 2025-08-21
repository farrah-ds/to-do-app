-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2025 at 06:43 PM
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
-- Database: `todo_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `task_date` date NOT NULL,
  `priority` enum('High','Medium','Low') NOT NULL,
  `status` enum('ongoing','completed','late','completed_late') NOT NULL DEFAULT 'ongoing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `title`, `task_date`, `priority`, `status`, `created_at`, `completed_at`) VALUES
(64, 3, 'Review quarterly budget report', '2025-08-15', 'High', 'late', '2025-08-19 16:22:29', NULL),
(65, 3, 'Update website security certificates', '2025-08-16', 'High', 'completed_late', '2025-08-19 16:22:29', '2025-08-19 11:41:44'),
(66, 3, 'Call client about project requirements', '2025-08-17', 'Medium', 'completed_late', '2025-08-19 16:22:29', '2025-08-19 11:41:25'),
(67, 3, 'Prepare presentation for team meeting', '2025-08-18', 'High', 'late', '2025-08-19 16:22:29', NULL),
(68, 3, 'Submit expense reports', '2025-08-19', 'Medium', 'ongoing', '2025-08-19 16:22:29', NULL),
(69, 3, 'Code review for new feature', '2025-08-19', 'High', 'completed', '2025-08-19 16:22:29', '2025-08-19 11:41:25'),
(70, 3, 'Update project documentation', '2025-08-20', 'Medium', 'ongoing', '2025-08-19 16:22:29', NULL),
(71, 3, 'Schedule dentist appointment', '2025-08-21', 'Low', 'ongoing', '2025-08-19 16:22:29', NULL),
(72, 3, 'Plan weekend trip itinerary', '2025-08-22', 'Low', 'ongoing', '2025-08-19 16:22:29', NULL),
(73, 3, 'Research new development tools', '2025-08-23', 'Medium', 'completed', '2025-08-19 16:22:29', '2025-08-19 11:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `created_at`) VALUES
(3, 'robby@gmail.com', '$2y$10$NwbF0Rft8khmFPwsEUTs0OtgtG41EwEuA7vtTk79NjZX9x.tBQ7WC', '2025-08-18 08:35:14'),
(4, 'user@gmail.com', '$2y$10$sdfZoWhTGhBEm8AGy.il1.rPrP.hqw2cSXsWXkXxu8ZG4g14jND6K', '2025-08-18 08:49:42');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `full_name`, `position`, `avatar`, `created_at`) VALUES
(3, 3, 'Robby Saputra', 'Ceo', 'avatar-2.jpg', '2025-08-18 08:35:32'),
(4, 4, 'Amelia Putri', 'Manager', 'avatar-5.jpg', '2025-08-18 08:53:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
