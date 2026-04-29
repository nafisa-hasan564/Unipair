-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 29, 2026 at 03:29 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `unipair_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'admin@unipair.com', '$2y$10$NSDQZzQNtFvkZndraUfFke7HDid6ilpDmYvKhcLuaFw6towhzUP86');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Accepted','Rejected') DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `project_id`, `student_id`, `message`, `status`, `applied_at`) VALUES
(4, 2, 5, 'ddd', 'Pending', '2026-04-10 10:10:04'),
(5, 7, 4, 'Please i want to join...', 'Accepted', '2026-04-25 16:47:57'),
(6, 2, 4, 'I want to join this project', 'Pending', '2026-04-25 17:05:17'),
(7, 6, 6, 'hi', 'Pending', '2026-04-25 17:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `content` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `project_id`, `student_id`, `content`, `created_at`) VALUES
(3, 6, 4, 'We will have a meeting at 9pm\r\nMeet link:....', '2026-04-25 16:52:49'),
(4, 6, 4, 'Cancel meeting', '2026-04-25 17:06:48');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `required_skills` text DEFAULT NULL,
  `project_type` enum('Class','Competition','Personal') NOT NULL,
  `max_members` int(11) DEFAULT 3,
  `status` enum('Idea','In Progress','Completed') DEFAULT 'Idea',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `owner_id`, `title`, `description`, `required_skills`, `project_type`, `max_members`, `status`, `created_at`) VALUES
(2, 2, 'Smart Campus IoT', 'Monitor classroom temperature and occupancy using Arduino sensors with a web dashboard.', 'Arduino, C++, JavaScript', 'Competition', 4, 'In Progress', '2026-04-07 15:25:19'),
(6, 4, 'Exam Prep Chatbot', 'A unique chatbot for exam preparation', 'Python,react', 'Competition', 1, 'Idea', '2026-04-23 14:11:45'),
(7, 6, 'Business Model Generator', 'An AI based business model generator.', 'ML,NLP', 'Personal', 1, 'In Progress', '2026-04-23 14:15:46'),
(8, 6, 'Online shop', 'online shop', 'html', 'Personal', 2, 'Idea', '2026-04-25 17:10:42');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` int(11) NOT NULL,
  `skills` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `full_name`, `department`, `semester`, `skills`, `password`, `created_at`) VALUES
(2, '231-15-321', 'Rafiul Hasan', 'Electrical Engineering', 3, 'Arduino, C++, Circuit Design', '$2y$10$cnb78R6AcMBYQsnTuwbOJOV2baAyKEunn8J7f4UI5WMmqM3g1Jwua', '2026-04-07 15:25:19'),
(4, '232-35-565', 'Nafi Yaqub', 'Computer Science', 8, 'Python', '$2y$10$JQ7MvJDvm6FRiJrBSmjnWOTldEq.MbFdD5yKkcKZTvx7gkjzkZD/e', '2026-04-07 20:28:03'),
(5, '231-35-765', 'Hasan', 'SWE', 3, 'Figma', '$2y$10$SF1W5N99J8ZsNOcmJucu2ufdAlhOGZtBLgb7QYVFfGonenrm8VyHm', '2026-04-08 03:56:11'),
(6, '232-45-056', 'Sadia Tasnim', 'BBA', 7, 'React', '$2y$10$NcU6CQyvJzNSkruT55d.N.ePDjDlya/n1yF3E7X5fmRZ4C0xR0Z2S', '2026-04-23 14:13:37'),
(7, '232-35-564', 'Nafisa Hasan', 'SWE', 7, 'UI', '$2y$10$AUjz05cra4F.oriIHFNNLOp3ccTxV9I5YzqTLG6C3qtEy8JH1imWK', '2026-04-23 14:20:27'),
(9, '232-35-534', 'Daniyel', 'SWE', 6, 'Python', '$2y$10$u79Ha9CdyVkRCJK5s9YpO.RA3GFdYIgEXC2kHwY8CbR7WSqbSmYqW', '2026-04-25 17:01:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_application` (`project_id`,`student_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `idx_applications_status` (`status`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`),
  ADD KEY `idx_projects_type` (`project_type`),
  ADD KEY `idx_projects_status` (`status`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notices_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
