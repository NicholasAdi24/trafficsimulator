-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2025 at 05:54 PM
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
-- Database: `trafficsim`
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
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_12_115604_create_videos_table', 1),
(5, '2025_08_12_115609_create_threats_table', 1),
(6, '2025_08_12_115615_create_user_attempts_table', 1),
(7, '2025_08_12_115620_create_user_clicks_table', 1),
(8, '2025_08_12_121650_add_role_to_users_table', 2),
(9, '2025_09_02_125545_add_is_tutorial_to_videos_table', 3),
(10, '2025_09_02_134154_add_tutorial_done_to_users_table', 4),
(11, '2025_09_16_043531_add_extra_fields_to_users_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('pcsJb1NQuzjaz9bBcwQ4OvZ8iwKCPKSddpz0Y7A6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNnhpWE1vSFNsbHNKZGp0d1FsOGQyYkhGYVdpd1lqNFJXYzhjeUE3TiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1758124439);

-- --------------------------------------------------------

--
-- Table structure for table `threats`
--

CREATE TABLE `threats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `video_id` bigint(20) UNSIGNED NOT NULL,
  `second_mark` int(11) NOT NULL,
  `max_score` int(11) NOT NULL DEFAULT 5,
  `pre_awareness_window` int(11) NOT NULL DEFAULT 3,
  `decrement_per_second` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `threats`
--

INSERT INTO `threats` (`id`, `video_id`, `second_mark`, `max_score`, `pre_awareness_window`, `decrement_per_second`, `created_at`, `updated_at`) VALUES
(9, 2, 29, 5, 5, 1, '2025-08-21 07:09:22', '2025-08-21 07:09:22'),
(10, 3, 15, 5, 4, 1, '2025-08-21 12:23:04', '2025-08-21 12:23:04'),
(11, 3, 34, 5, 5, 1, '2025-08-21 12:23:44', '2025-08-21 12:23:44'),
(12, 4, 33, 5, 5, 1, '2025-09-02 04:54:29', '2025-09-02 04:54:29'),
(13, 5, 21, 5, 5, 1, '2025-09-02 05:38:40', '2025-09-02 05:38:40'),
(14, 6, 35, 5, 5, 1, '2025-09-02 06:20:21', '2025-09-02 06:20:21');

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `tutorial_done` tinyint(1) NOT NULL DEFAULT 0,
  `jenis_kelamin` varchar(255) DEFAULT NULL,
  `usia` int(11) DEFAULT NULL,
  `pengalaman_mengemudi` varchar(255) DEFAULT NULL,
  `jumlah_kecelakaan` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `tutorial_done`, `jenis_kelamin`, `usia`, `pengalaman_mengemudi`, `jumlah_kecelakaan`) VALUES
(2, 'admin', 'admin@gmail.com', NULL, '$2y$12$SEd714YrIXL676m/ukdAPeBO5W1Zq1kkW5X9V.w41hLJufc5t61V.', NULL, '2025-08-12 05:33:19', '2025-08-12 05:33:19', 'admin', 0, NULL, NULL, NULL, 0),
(3, 'user', 'user@gmail.com', NULL, '$2y$12$eJPcXN/r1pOM.yHUOswyle/iGGXVwn8Ft7VrfZuBFlkNtP4UO9r1y', NULL, '2025-08-12 06:03:42', '2025-09-02 09:27:16', 'user', 1, NULL, NULL, NULL, 0),
(4, 'user2', 'user2@gmail.com', NULL, '$2y$12$Oht0gLIkFlDw9YBzFSIBbeuR6o80wodsSiqdSWgW4ncrKlFM/q.Au', NULL, '2025-09-01 11:00:25', '2025-09-02 09:47:53', 'user', 1, NULL, NULL, NULL, 0),
(5, 'user3', 'user3@gmail.com', NULL, '$2y$12$Fo3p0oRkZyTUf6motEzedufJuprygSIsVrJVGJ9fWmQ/AOlz4SKbq', NULL, '2025-09-08 23:23:40', '2025-09-08 23:25:40', 'user', 1, NULL, NULL, NULL, 0),
(6, 'user4', 'user4@gmail.com', NULL, '$2y$12$ryp/ML.aId3ildVL.Q9k2Oh7kIWvfL1w8VtXOH0UxBcHNtAEJheY6', NULL, '2025-09-15 21:53:45', '2025-09-15 21:53:45', 'user', 0, 'Laki-laki', 22, '3-5 tahun', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_attempts`
--

CREATE TABLE `user_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `video_id` bigint(20) UNSIGNED NOT NULL,
  `total_score` int(11) NOT NULL DEFAULT 0,
  `clicks_summary` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`clicks_summary`)),
  `played_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_attempts`
--

INSERT INTO `user_attempts` (`id`, `user_id`, `video_id`, `total_score`, `clicks_summary`, `played_at`, `created_at`, `updated_at`) VALUES
(4, 3, 2, 2, '[{\"second\":27,\"score\":2,\"threat_id\":9}]', '2025-08-21 11:19:12', '2025-08-21 11:19:12', '2025-08-21 11:19:12'),
(5, 3, 2, 8, '[{\"second\":25,\"score\":4,\"threat_id\":9},{\"second\":25,\"score\":4,\"threat_id\":9}]', '2025-08-21 11:33:20', '2025-08-21 11:33:20', '2025-08-21 11:33:20'),
(6, 3, 2, 5, '[{\"second\":24,\"score\":5,\"threat_id\":9}]', '2025-08-21 11:35:00', '2025-08-21 11:35:00', '2025-08-21 11:35:00'),
(7, 3, 2, 20, '[{\"second\":23,\"score\":0,\"threat_id\":null},{\"second\":23,\"score\":0,\"threat_id\":null},{\"second\":23,\"score\":0,\"threat_id\":null},{\"second\":23,\"score\":0,\"threat_id\":null},{\"second\":24,\"score\":5,\"threat_id\":9},{\"second\":24,\"score\":5,\"threat_id\":9},{\"second\":25,\"score\":4,\"threat_id\":9},{\"second\":26,\"score\":3,\"threat_id\":9},{\"second\":27,\"score\":2,\"threat_id\":9},{\"second\":28,\"score\":1,\"threat_id\":9}]', '2025-08-21 11:37:30', '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(8, 3, 2, 16, '[{\"second\":24,\"score\":5,\"threat_id\":9},{\"second\":25,\"score\":4,\"threat_id\":9},{\"second\":26,\"score\":3,\"threat_id\":9},{\"second\":27,\"score\":2,\"threat_id\":9},{\"second\":28,\"score\":1,\"threat_id\":9},{\"second\":28,\"score\":1,\"threat_id\":9},{\"second\":30,\"score\":0,\"threat_id\":null}]', '2025-08-21 11:52:20', '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(9, 3, 3, 6, '[{\"second\":12,\"score\":4,\"threat_id\":10},{\"second\":32,\"score\":2,\"threat_id\":11},{\"second\":32,\"score\":0,\"threat_id\":null},{\"second\":33,\"score\":0,\"threat_id\":null},{\"second\":33,\"score\":0,\"threat_id\":null},{\"second\":33,\"score\":0,\"threat_id\":null},{\"second\":33,\"score\":0,\"threat_id\":null}]', '2025-08-21 12:25:42', '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(11, 4, 2, 4, '[{\"second\":25,\"score\":4,\"threat_id\":9},{\"second\":25,\"score\":0,\"threat_id\":null}]', '2025-09-02 03:21:43', '2025-09-02 03:21:43', '2025-09-02 03:21:43'),
(13, 5, 2, 0, '[{\"second\":0,\"score\":0,\"threat_id\":null},{\"second\":0,\"score\":0,\"threat_id\":null},{\"second\":7,\"score\":0,\"threat_id\":null},{\"second\":46,\"score\":0,\"threat_id\":null},{\"second\":49,\"score\":0,\"threat_id\":null},{\"second\":50,\"score\":0,\"threat_id\":null},{\"second\":51,\"score\":0,\"threat_id\":null},{\"second\":58,\"score\":0,\"threat_id\":null},{\"second\":58,\"score\":0,\"threat_id\":null},{\"second\":59,\"score\":0,\"threat_id\":null}]', '2025-09-08 23:28:07', '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(14, 5, 3, 1, '[{\"second\":18,\"score\":0,\"threat_id\":null},{\"second\":33,\"score\":1,\"threat_id\":11}]', '2025-09-08 23:29:41', '2025-09-08 23:29:41', '2025-09-08 23:29:41'),
(15, 5, 4, 3, '[{\"second\":6,\"score\":0,\"threat_id\":null},{\"second\":30,\"score\":3,\"threat_id\":12}]', '2025-09-08 23:31:24', '2025-09-08 23:31:24', '2025-09-08 23:31:24'),
(16, 5, 5, 4, '[{\"second\":17,\"score\":4,\"threat_id\":13},{\"second\":17,\"score\":0,\"threat_id\":null}]', '2025-09-09 00:05:45', '2025-09-09 00:05:45', '2025-09-09 00:05:45'),
(17, 5, 6, 0, '[{\"second\":28,\"score\":0,\"threat_id\":null}]', '2025-09-09 00:07:53', '2025-09-09 00:07:53', '2025-09-09 00:07:53'),
(18, 6, 2, 4, '[{\"second\":25,\"score\":4,\"threat_id\":9}]', '2025-09-17 06:57:53', '2025-09-17 06:57:53', '2025-09-17 06:57:53'),
(19, 6, 4, 3, '[{\"second\":30,\"score\":3,\"threat_id\":12}]', '2025-09-17 07:48:47', '2025-09-17 07:48:47', '2025-09-17 07:48:47'),
(20, 6, 4, 5, '[{\"second\":28,\"score\":5,\"threat_id\":12}]', '2025-09-17 07:56:01', '2025-09-17 07:56:01', '2025-09-17 07:56:01'),
(21, 6, 4, 3, '[{\"second\":30,\"score\":3,\"threat_id\":12}]', '2025-09-17 08:04:57', '2025-09-17 08:04:57', '2025-09-17 08:04:57');

-- --------------------------------------------------------

--
-- Table structure for table `user_clicks`
--

CREATE TABLE `user_clicks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `click_second` float NOT NULL,
  `score_awarded` int(11) NOT NULL DEFAULT 0,
  `threat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_clicks`
--

INSERT INTO `user_clicks` (`id`, `attempt_id`, `click_second`, `score_awarded`, `threat_id`, `created_at`, `updated_at`) VALUES
(4, 4, 27, 2, 9, '2025-08-21 11:19:12', '2025-08-21 11:19:12'),
(5, 5, 25, 4, 9, '2025-08-21 11:33:20', '2025-08-21 11:33:20'),
(6, 5, 25, 4, 9, '2025-08-21 11:33:20', '2025-08-21 11:33:20'),
(7, 6, 24, 5, 9, '2025-08-21 11:35:00', '2025-08-21 11:35:00'),
(8, 7, 23, 0, NULL, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(9, 7, 23, 0, NULL, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(10, 7, 23, 0, NULL, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(11, 7, 23, 0, NULL, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(12, 7, 24, 5, 9, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(13, 7, 24, 5, 9, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(14, 7, 25, 4, 9, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(15, 7, 26, 3, 9, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(16, 7, 27, 2, 9, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(17, 7, 28, 1, 9, '2025-08-21 11:37:30', '2025-08-21 11:37:30'),
(18, 8, 24, 5, 9, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(19, 8, 25, 4, 9, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(20, 8, 26, 3, 9, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(21, 8, 27, 2, 9, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(22, 8, 28, 1, 9, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(23, 8, 28, 1, 9, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(24, 8, 30, 0, NULL, '2025-08-21 11:52:20', '2025-08-21 11:52:20'),
(25, 9, 12, 4, 10, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(26, 9, 32, 2, 11, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(27, 9, 32, 0, NULL, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(28, 9, 33, 0, NULL, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(29, 9, 33, 0, NULL, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(30, 9, 33, 0, NULL, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(31, 9, 33, 0, NULL, '2025-08-21 12:25:42', '2025-08-21 12:25:42'),
(33, 11, 25, 4, 9, '2025-09-02 03:21:43', '2025-09-02 03:21:43'),
(34, 11, 25, 0, NULL, '2025-09-02 03:21:43', '2025-09-02 03:21:43'),
(36, 13, 0, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(37, 13, 0, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(38, 13, 7, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(39, 13, 46, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(40, 13, 49, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(41, 13, 50, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(42, 13, 51, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(43, 13, 58, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(44, 13, 58, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(45, 13, 59, 0, NULL, '2025-09-08 23:28:07', '2025-09-08 23:28:07'),
(46, 14, 18, 0, NULL, '2025-09-08 23:29:41', '2025-09-08 23:29:41'),
(47, 14, 33, 1, 11, '2025-09-08 23:29:41', '2025-09-08 23:29:41'),
(48, 15, 6, 0, NULL, '2025-09-08 23:31:24', '2025-09-08 23:31:24'),
(49, 15, 30, 3, 12, '2025-09-08 23:31:25', '2025-09-08 23:31:25'),
(50, 16, 17, 4, 13, '2025-09-09 00:05:45', '2025-09-09 00:05:45'),
(51, 16, 17, 0, NULL, '2025-09-09 00:05:45', '2025-09-09 00:05:45'),
(52, 17, 28, 0, NULL, '2025-09-09 00:07:53', '2025-09-09 00:07:53'),
(53, 18, 25, 4, 9, '2025-09-17 06:57:53', '2025-09-17 06:57:53'),
(54, 19, 30, 3, 12, '2025-09-17 07:48:47', '2025-09-17 07:48:47'),
(55, 20, 28, 5, 12, '2025-09-17 07:56:01', '2025-09-17 07:56:01'),
(56, 21, 30, 3, 12, '2025-09-17 08:04:57', '2025-09-17 08:04:57');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_tutorial` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `file_path`, `duration`, `created_at`, `updated_at`, `is_tutorial`) VALUES
(2, 'Video 3 (25-29)', 'videos/lRuTLwxfplEXxm3BCgMzJUjvonGxXKPxfOQmlcSF.mp4', NULL, '2025-08-21 07:07:46', '2025-08-21 07:07:46', 0),
(3, 'Video 2 (15, 34)', 'videos/nyIKSrdAPkQ5TKqGYFRh9NyVV3YkDUXkUcO695zy.mp4', NULL, '2025-08-21 12:18:50', '2025-08-21 12:18:50', 0),
(4, 'Video 4 (29-33)', 'videos/ImMu2EaBb3T2PO7jShDlgUN5eYKpWHX4AOhCz2gB.mp4', NULL, '2025-09-02 04:24:28', '2025-09-02 04:24:28', 0),
(5, 'video 5 (17-21)', 'videos/oIuZq4XmyKi5b1DbesxDYCmSbnFcqVEmO9WWPRoH.mp4', NULL, '2025-09-02 05:06:33', '2025-09-02 05:06:33', 0),
(6, 'video tutorial (31-35)', 'videos/ZEWojG6nDUPidN2DZMxmnx99v3Znk7wSjNMHCrfv.mp4', NULL, '2025-09-02 06:17:55', '2025-09-17 06:54:41', 1);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `threats`
--
ALTER TABLE `threats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `threats_video_id_foreign` (`video_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_attempts`
--
ALTER TABLE `user_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_attempts_user_id_foreign` (`user_id`),
  ADD KEY `user_attempts_video_id_foreign` (`video_id`);

--
-- Indexes for table `user_clicks`
--
ALTER TABLE `user_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_clicks_attempt_id_foreign` (`attempt_id`),
  ADD KEY `user_clicks_threat_id_foreign` (`threat_id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `threats`
--
ALTER TABLE `threats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_attempts`
--
ALTER TABLE `user_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user_clicks`
--
ALTER TABLE `user_clicks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `threats`
--
ALTER TABLE `threats`
  ADD CONSTRAINT `threats_video_id_foreign` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_attempts`
--
ALTER TABLE `user_attempts`
  ADD CONSTRAINT `user_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_attempts_video_id_foreign` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_clicks`
--
ALTER TABLE `user_clicks`
  ADD CONSTRAINT `user_clicks_attempt_id_foreign` FOREIGN KEY (`attempt_id`) REFERENCES `user_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_clicks_threat_id_foreign` FOREIGN KEY (`threat_id`) REFERENCES `threats` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
