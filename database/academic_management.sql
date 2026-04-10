-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 07:25 AM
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
-- Database: `academic_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `course_code` varchar(255) NOT NULL,
  `credit_hours` int(11) NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `semester` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `course_code`, `credit_hours`, `teacher_id`, `description`, `semester`, `created_at`, `updated_at`) VALUES
(1, 'Introduction to Web Development', 'CS101', 3, 2, 'Learn the basics of web development', 'Semester 1', '2026-04-05 02:06:48', '2026-04-05 02:06:48'),
(2, 'Introduction to Cloud Computing', 'ITS62044', 4, 2, NULL, 'Semester 2', '2026-04-05 03:08:18', '2026-04-05 03:08:18'),
(3, 'Internet of things', 'ITS65504', 4, 9, NULL, 'Semester 5', '2026-04-05 09:26:45', '2026-04-05 09:26:45');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','completed','dropped') NOT NULL DEFAULT 'active',
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `status`, `enrolled_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'completed', '2026-04-05 18:23:08', '2026-04-05 18:23:08', '2026-04-05 18:23:08'),
(2, 6, 2, 'completed', '2026-04-05 18:23:08', '2026-04-05 18:23:08', '2026-04-05 18:23:08'),
(4, 6, 3, 'active', '2026-04-05 19:23:37', '2026-04-05 13:38:37', '2026-04-05 13:38:37'),
(5, 5, 3, 'active', '2026-04-05 19:26:02', '2026-04-05 13:41:02', '2026-04-05 13:41:02'),
(6, 4, 3, 'active', '2026-04-06 03:15:21', '2026-04-05 21:30:21', '2026-04-05 21:30:21');

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

CREATE TABLE `marks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `assignment_marks` decimal(5,2) DEFAULT NULL,
  `mid_term_marks` decimal(5,2) DEFAULT NULL,
  `final_marks` decimal(5,2) DEFAULT NULL,
  `total_marks` decimal(5,2) DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`id`, `student_id`, `course_id`, `assignment_marks`, `mid_term_marks`, `final_marks`, `total_marks`, `grade`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 20.00, 10.00, 50.00, 32.00, 'F', '2026-04-05 02:51:30', '2026-04-05 02:51:30'),
(2, 6, 2, 50.00, 50.00, 50.00, 50.00, 'D', '2026-04-05 03:23:59', '2026-04-05 03:23:59'),
(3, 1, 3, 50.00, 75.00, 80.00, 72.50, 'B', '2026-04-05 13:27:55', '2026-04-05 13:27:55'),
(4, 6, 3, 90.00, 95.00, 100.00, 96.50, 'A+', '2026-04-05 13:28:08', '2026-04-05 13:28:08');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_roles_table', 1),
(2, '2014_10_12_000001_create_users_table', 1),
(3, '2014_10_12_100000_create_sessions_table', 1),
(4, '2024_01_01_000002_create_students_table', 1),
(5, '2024_01_01_000003_create_courses_table', 1),
(6, '2024_01_01_000004_create_enrollments_table', 1),
(7, '2024_01_01_000005_create_marks_table', 1),
(8, '2024_01_01_000006_create_cache_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Administrator', '2026-04-05 02:06:48', '2026-04-05 02:06:48'),
(2, 'Teacher', 'Teacher', '2026-04-05 02:06:48', '2026-04-05 02:06:48'),
(3, 'Student', 'Student', '2026-04-05 02:06:48', '2026-04-05 02:06:48');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('kXDZDqneLecWNpGHI0c3FgXYzh1fmPoGj4vn8bSr', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiaHdPNGxWVEdwOW5ScUdVZDVIRldSUkNBbHUxeEdzbHFVejVuVmJaSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjg7fQ==', 1775445393);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `registration_number` varchar(255) NOT NULL,
  `enrollment_year` year(4) NOT NULL,
  `department` varchar(255) NOT NULL,
  `cgpa` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `registration_number`, `enrollment_year`, `department`, `cgpa`, `created_at`, `updated_at`) VALUES
(1, 3, 'REG-0001', '2024', 'Computer Science', 0.00, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(2, 4, 'REG-0002', '2024', 'Computer Science', 0.00, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(3, 5, 'REG-0003', '2024', 'Computer Science', 0.00, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(4, 6, 'REG-0004', '2024', 'Computer Science', 0.00, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(5, 7, 'REG-0005', '2024', 'Computer Science', 0.00, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(6, 8, 'REG-0006', '2026', 'computer', 1.00, '2026-04-05 02:22:05', '2026-04-05 13:43:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `address`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', NULL, '$2y$12$uCculxdU9d8oEKjoVzzP0uGqiuzcdykPRY.elJQ4hrE.T3sUvulo2', '1234567890', 'Admin Address', 1, NULL, '2026-04-05 02:06:48', '2026-04-05 02:06:48'),
(2, 'John Doe', 'teacher@example.com', NULL, '$2y$12$RukoGtjss4EU0jt3IYRmge6QNSCa9n3zy2WvjRnQ4ZKoBYoGooOeq', '9876543210', 'Teacher Address', 2, NULL, '2026-04-05 02:06:48', '2026-04-05 02:06:48'),
(3, 'Student 1', 'student1@example.com', NULL, '$2y$12$zK82KPBMUK6ujfqzWaj6ver5H3cfzqvgWJbEKFu1kLXJM.T5kNuAm', '5550001', 'Student Address 1', 3, NULL, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(4, 'Student 2', 'student2@example.com', NULL, '$2y$12$Acwt.4JVzNu1lR8LfY1SveXWhhqA1KeBCNImgoovrAvc8hFOm61VK', '5550002', 'Student Address 2', 3, NULL, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(5, 'Student 3', 'student3@example.com', NULL, '$2y$12$SSKajVSwXwuLXcL1C5aaqePvmQlauywpbAcDDSoY5mShMkGTR0eBi', '5550003', 'Student Address 3', 3, NULL, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(6, 'Student 4', 'student4@example.com', NULL, '$2y$12$i7kK9UjTR7/r3.8Qu4iWwOvqEv7Yf3GQE4XNuzQDsDNdONlVopOrS', '5550004', 'Student Address 4', 3, NULL, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(7, 'Student 5', 'student5@example.com', NULL, '$2y$12$no6MQ.k/fJDWDWLBJdJwEOeJN0xVC8wjjBVcxNKJtJJQI57oi8.NS', '5550005', 'Student Address 5', 3, NULL, '2026-04-05 02:06:49', '2026-04-05 02:06:49'),
(8, 'Moneku', 'monkey@example.com', NULL, '$2y$12$BjwteZtrRZFFVCCVf1ZJPuTgdyFrhwWuvXN0CwTJ9vr4sfljgvovy', '545662321', 'Not Provided', 3, NULL, '2026-04-05 02:22:05', '2026-04-05 13:43:57'),
(9, 'Sudip Kumar Adhikari', 'donadr43@gmail.com', NULL, '$2y$12$D0aLtTbJcbGvMMm/LmlOiucrPq0zuxhqvG6rEmNkBuJTbQY5Z8OYS', '+977-9842030298', 'Kathmandu,Nepal', 2, NULL, '2026-04-05 09:25:07', '2026-04-05 09:25:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_course_code_unique` (`course_code`),
  ADD KEY `idx_courses_teacher_id` (`teacher_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `enrollments_student_id_course_id_unique` (`student_id`,`course_id`),
  ADD KEY `idx_enrollments_student_id` (`student_id`),
  ADD KEY `idx_enrollments_course_id` (`course_id`);

--
-- Indexes for table `marks`
--
ALTER TABLE `marks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `marks_student_id_course_id_unique` (`student_id`,`course_id`),
  ADD KEY `idx_marks_student_id` (`student_id`),
  ADD KEY `idx_marks_course_id` (`course_id`),
  ADD KEY `idx_marks_total_marks` (`total_marks`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_registration_number_unique` (`registration_number`),
  ADD UNIQUE KEY `uq_students_user_id` (`user_id`),
  ADD KEY `idx_students_user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `marks`
--
ALTER TABLE `marks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `marks`
--
ALTER TABLE `marks`
  ADD CONSTRAINT `marks_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `marks_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
