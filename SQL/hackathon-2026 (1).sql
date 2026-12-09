-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 06:18 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hackathon-2026`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event` varchar(80) NOT NULL,
  `subject_type` varchar(120) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `geo_location` varchar(64) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `actor_user_id`, `event`, `subject_type`, `subject_id`, `changes`, `geo_location`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'updated', 'users', 2, '{\"is_admin\":{\"before\":false,\"after\":true}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-14 18:59:10'),
(2, 1, 'updated', 'users', 2, '{\"is_admin\":{\"before\":true,\"after\":false}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-14 18:59:30'),
(3, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-14 20:17:59'),
(4, NULL, 'created', 'users', 7, '{\"after\":{\"name\":\"er\",\"email\":\"er@gmail.com\",\"location\":null,\"password\":\"[redacted]\",\"updated_at\":\"2026-11-14 21:18:32\",\"created_at\":\"2026-11-14 21:18:32\",\"id\":7}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-14 20:18:32'),
(5, 7, 'login.succeeded', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-14 20:18:32'),
(6, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-14 20:31:31'),
(7, 7, 'login.succeeded', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 10:50:56'),
(8, 7, 'created', 'support_tickets', 1, '{\"after\":{\"subject\":\"miss-typed password\",\"category\":\"account\",\"message\":\"Hello i accidentally mistyped my password can request to change it\",\"user_id\":7,\"status\":\"open\",\"updated_at\":\"2026-11-15 11:54:32\",\"created_at\":\"2026-11-15 11:54:32\",\"id\":1}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 10:54:32'),
(9, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 10:55:15'),
(10, 1, 'login.succeeded', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 10:55:32'),
(11, 1, 'updated', 'support_tickets', 1, '{\"status\":{\"before\":\"open\",\"after\":\"in_progress\"},\"claimed_by\":{\"before\":null,\"after\":1},\"claimed_at\":{\"before\":null,\"after\":\"2026-11-15 12:48:01\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:48:01'),
(12, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T12:48:01.000000Z\",\"after\":\"2026-11-15 12:54:22\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:54:22'),
(13, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T12:54:22.000000Z\",\"after\":\"2026-11-15 12:56:42\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:56:42'),
(14, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:57:10'),
(15, 7, 'login.succeeded', 'users', 7, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:57:25'),
(16, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:57:34'),
(17, 1, 'login.succeeded', 'users', 1, NULL, '42.2365869289,20.7654465907', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:57:47'),
(18, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T12:56:42.000000Z\",\"after\":\"2026-11-15 12:58:17\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 11:58:17'),
(19, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T12:58:17.000000Z\",\"after\":\"2026-11-15 13:04:19\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 12:04:19'),
(20, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T13:04:19.000000Z\",\"after\":\"2026-11-15 13:04:50\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 12:04:50'),
(21, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T13:04:50.000000Z\",\"after\":\"2026-11-15 13:05:35\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 12:05:35'),
(22, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T13:05:35.000000Z\",\"after\":\"2026-11-15 13:13:10\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 12:13:10'),
(23, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T13:13:10.000000Z\",\"after\":\"2026-11-15 13:14:41\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-15 12:14:41'),
(24, 1, 'login.succeeded', 'users', 1, NULL, '42.2365869289,20.7654465907', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 16:21:41'),
(25, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-15T13:14:41.000000Z\",\"after\":\"2026-11-18 17:21:43\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 16:21:43'),
(26, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T17:21:43.000000Z\",\"after\":\"2026-11-18 17:24:03\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 16:24:03'),
(27, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T17:24:03.000000Z\",\"after\":\"2026-11-18 17:24:24\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 16:24:24'),
(28, NULL, 'created', 'reports', 29, '{\"after\":{\"title\":\"Streetlight flickers near Sheshi i Lidhjes\",\"address\":\"Sheshi i Lidhjes, Prizren, Kosovo\",\"description\":\"The streetlight switches between dim and bright after dark. The photo caught it while it was lit, but the light has been flickering on several evenings and leaves the crossing poorly lit at times.\",\"category\":\"Street lighting\",\"status\":\"In progress\",\"latitude\":42.2126,\"longitude\":20.7424,\"reported_by\":\"Blerim Hoxha\",\"user_id\":6,\"priority\":\"Normal\",\"image_path\":\"reports\\/prizren-sheshi-i-lidhjes-streetlight.png\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-15 17:47:26\",\"moderation_note\":null,\"created_at\":\"2026-11-15 17:47:26\",\"updated_at\":\"2026-11-16 17:47:26\",\"id\":29}}', NULL, '127.0.0.1', 'Symfony', '2026-11-18 16:47:26'),
(29, NULL, 'created', 'report_status_histories', 41, '{\"after\":{\"report_id\":29,\"status\":\"Reported\",\"created_at\":\"2026-11-15 17:47:26\",\"id\":41}}', NULL, '127.0.0.1', 'Symfony', '2026-11-18 16:47:26'),
(30, NULL, 'created', 'report_status_histories', 42, '{\"after\":{\"report_id\":29,\"status\":\"In progress\",\"created_at\":\"2026-11-16 17:47:26\",\"id\":42}}', NULL, '127.0.0.1', 'Symfony', '2026-11-18 16:47:26'),
(31, NULL, 'created', 'reports', 30, '{\"after\":{\"title\":\"Two water-filled potholes near the bus station\",\"address\":\"Road approach to Prizren central bus station, Kosovo\",\"description\":\"Two deep potholes collect rainwater on the approach to the central bus station. Drivers are swerving around them, and their depth is hard to judge when they are full of water.\",\"category\":\"Roads & paths\",\"status\":\"Reported\",\"latitude\":42.2182,\"longitude\":20.7395,\"reported_by\":\"Arta Krasniqi\",\"user_id\":3,\"priority\":\"High\",\"image_path\":\"reports\\/prizren-central-bus-station-potholes.png\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-18 09:47:26\",\"moderation_note\":null,\"created_at\":\"2026-11-18 09:47:26\",\"updated_at\":\"2026-11-18 09:47:26\",\"id\":30}}', NULL, '127.0.0.1', 'Symfony', '2026-11-18 16:47:26'),
(32, NULL, 'created', 'report_status_histories', 43, '{\"after\":{\"report_id\":30,\"status\":\"Reported\",\"created_at\":\"2026-11-18 09:47:26\",\"id\":43}}', NULL, '127.0.0.1', 'Symfony', '2026-11-18 16:47:26'),
(33, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 17:09:43'),
(34, 1, 'login.succeeded', 'users', 1, NULL, '42.2365869289,20.7654465907', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:12:32'),
(35, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T17:24:24.000000Z\",\"after\":\"2026-11-18 18:15:03\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:15:03'),
(36, 1, 'created', 'support_change_requests', 1, '{\"after\":{\"support_agent_id\":1,\"target_user_id\":7,\"field\":\"name\",\"old_value\":\"er\",\"new_value\":\"Er\",\"status\":\"pending\",\"updated_at\":\"2026-11-18 18:16:54\",\"created_at\":\"2026-11-18 18:16:54\",\"id\":1}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:16:55'),
(37, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T18:15:03.000000Z\",\"after\":\"2026-11-18 18:16:55\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:16:55'),
(38, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:17:21'),
(39, 7, 'login.succeeded', 'users', 7, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:17:45'),
(40, 7, 'updated', 'support_change_requests', 1, '{\"status\":{\"before\":\"pending\",\"after\":\"accepted\"},\"owner_responded_at\":{\"before\":null,\"after\":\"2026-11-18 18:18:04\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:18:04'),
(41, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:18:43'),
(42, 1, 'login.succeeded', 'users', 1, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:18:57'),
(43, 1, 'updated', 'users', 7, '{\"name\":{\"before\":\"er\",\"after\":\"Er\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:19:42'),
(44, 1, 'updated', 'support_change_requests', 1, '{\"status\":{\"before\":\"accepted\",\"after\":\"approved\"},\"reviewed_by\":{\"before\":null,\"after\":1},\"reviewed_at\":{\"before\":null,\"after\":\"2026-11-18 18:19:42\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:19:42'),
(45, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T18:16:55.000000Z\",\"after\":\"2026-11-18 18:19:54\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:19:54'),
(46, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T18:19:54.000000Z\",\"after\":\"2026-11-18 18:23:46\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:23:46'),
(47, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T18:23:46.000000Z\",\"after\":\"2026-11-18 18:24:20\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 17:24:20'),
(48, 1, 'login.succeeded', 'users', 1, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:48:36'),
(49, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T18:24:20.000000Z\",\"after\":\"2026-11-18 19:48:58\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:48:58'),
(50, 1, 'created', 'support_password_change_requests', 1, '{\"after\":{\"support_ticket_id\":1,\"support_agent_id\":1,\"target_user_id\":7,\"status\":\"pending\",\"updated_at\":\"2026-11-18 19:49:03\",\"created_at\":\"2026-11-18 19:49:03\",\"id\":1}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:49:03'),
(51, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T19:48:58.000000Z\",\"after\":\"2026-11-18 19:49:04\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:49:04'),
(52, 1, 'created', 'support_change_requests', 2, '{\"after\":{\"support_agent_id\":1,\"target_user_id\":7,\"field\":\"email\",\"old_value\":\"er@gmail.com\",\"new_value\":\"Er@gmail.com\",\"status\":\"pending\",\"updated_at\":\"2026-11-18 19:49:56\",\"created_at\":\"2026-11-18 19:49:56\",\"id\":2}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:49:56'),
(53, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T19:49:04.000000Z\",\"after\":\"2026-11-18 19:49:56\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:49:56'),
(54, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:50:01'),
(55, 7, 'login.succeeded', 'users', 7, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:50:17'),
(56, 7, 'updated', 'users', 7, '{\"password\":\"[redacted]\",\"remember_token\":\"[redacted]\"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:50:49'),
(57, 7, 'updated', 'support_password_change_requests', 1, '{\"status\":{\"before\":\"pending\",\"after\":\"completed\"},\"responded_at\":{\"before\":null,\"after\":\"2026-11-18 19:50:49\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:50:49'),
(58, 7, 'updated', 'support_change_requests', 2, '{\"status\":{\"before\":\"pending\",\"after\":\"denied\"},\"owner_responded_at\":{\"before\":null,\"after\":\"2026-11-18 19:50:58\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:50:58'),
(59, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:51:05'),
(60, 7, 'updated', 'users', 7, '{\"remember_token\":\"[redacted]\"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:51:05'),
(61, 7, 'login.succeeded', 'users', 7, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:51:33'),
(62, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:51:58'),
(63, 7, 'updated', 'users', 7, '{\"remember_token\":\"[redacted]\"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:51:58'),
(64, 1, 'login.succeeded', 'users', 1, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 18:52:16'),
(65, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T19:49:56.000000Z\",\"after\":\"2026-11-18 20:07:43\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', '2026-11-18 19:07:43'),
(66, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 19:25:21'),
(67, 1, 'account.password_reset_requested', 'users', 1, '{\"device\":\"Windows \\u00b7 Edge\",\"new_device\":false,\"new_network\":false,\"security_alert\":false}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 19:26:48'),
(68, 1, 'login.succeeded', 'users', 1, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 19:27:28'),
(69, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 19:35:55'),
(70, 1, 'login.succeeded', 'users', 1, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 19:50:28'),
(71, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-18 19:52:53'),
(72, 1, 'account.password_reset_requested', 'users', 1, '{\"device\":\"Windows \\u00b7 Edge\",\"new_device\":false,\"new_network\":false,\"security_alert\":false}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 10:31:39'),
(73, 1, 'login.succeeded', 'users', 1, NULL, '42.2365855,20.7654475', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 10:33:17'),
(74, NULL, 'created', 'reports', 31, '{\"after\":{\"title\":\"Damaged paving on Mother Teresa Boulevard\",\"address\":\"Mother Teresa Boulevard, Prishtina, Kosovo\",\"description\":\"Several paving slabs are loose along this busy pedestrian stretch and shift when stepped on.\",\"category\":\"Accessibility\",\"status\":\"Reported\",\"latitude\":42.6627,\"longitude\":21.1655,\"reported_by\":\"Arta Krasniqi\",\"user_id\":3,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-19 14:07:48\",\"created_at\":\"2026-11-19 14:07:48\",\"updated_at\":\"2026-11-19 14:07:48\",\"id\":31}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(75, NULL, 'created', 'report_status_histories', 44, '{\"after\":{\"report_id\":31,\"status\":\"Reported\",\"created_at\":\"2026-11-19 14:07:48\",\"id\":44}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(76, NULL, 'created', 'reports', 32, '{\"after\":{\"title\":\"Overflowing public bin by Skanderbeg Square\",\"address\":\"Skanderbeg Square, Prishtina, Kosovo\",\"description\":\"The litter bin near the square is overflowing after the weekend and paper is spreading into the walkway.\",\"category\":\"Waste & recycling\",\"status\":\"In progress\",\"latitude\":42.6622,\"longitude\":21.1658,\"reported_by\":\"Luan Berisha\",\"user_id\":4,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-17 11:07:48\",\"created_at\":\"2026-11-17 11:07:48\",\"updated_at\":\"2026-11-17 11:07:48\",\"id\":32}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(77, NULL, 'created', 'report_status_histories', 45, '{\"after\":{\"report_id\":32,\"status\":\"Reported\",\"created_at\":\"2026-11-17 11:07:48\",\"id\":45}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(78, NULL, 'created', 'report_status_histories', 46, '{\"after\":{\"report_id\":32,\"status\":\"In progress\",\"created_at\":\"2026-11-17 13:07:48\",\"id\":46}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(79, NULL, 'created', 'reports', 33, '{\"after\":{\"title\":\"Pothole at the Peja bazaar approach\",\"address\":\"Old Bazaar, Peja, Kosovo\",\"description\":\"A broken patch of asphalt has formed near the market entrance and forces cyclists toward moving traffic.\",\"category\":\"Roads & paths\",\"status\":\"Reported\",\"latitude\":42.6591,\"longitude\":20.2882,\"reported_by\":\"Elira Gashi\",\"user_id\":5,\"priority\":\"High\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-15 08:07:48\",\"created_at\":\"2026-11-15 08:07:48\",\"updated_at\":\"2026-11-15 08:07:48\",\"id\":33}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(80, NULL, 'created', 'report_status_histories', 47, '{\"after\":{\"report_id\":33,\"status\":\"Reported\",\"created_at\":\"2026-11-15 08:07:48\",\"id\":47}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(81, NULL, 'created', 'reports', 34, '{\"after\":{\"title\":\"Streetlight out near Peja town park\",\"address\":\"Town Park, Peja, Kosovo\",\"description\":\"One lamp on the park-side footpath has not been working for several nights.\",\"category\":\"Street lighting\",\"status\":\"In progress\",\"latitude\":42.6599,\"longitude\":20.2921,\"reported_by\":\"Blerim Hoxha\",\"user_id\":6,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-13 05:07:48\",\"created_at\":\"2026-11-13 05:07:48\",\"updated_at\":\"2026-11-13 05:07:48\",\"id\":34}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(82, NULL, 'created', 'report_status_histories', 48, '{\"after\":{\"report_id\":34,\"status\":\"Reported\",\"created_at\":\"2026-11-13 05:07:48\",\"id\":48}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(83, NULL, 'created', 'report_status_histories', 49, '{\"after\":{\"report_id\":34,\"status\":\"In progress\",\"created_at\":\"2026-11-13 07:07:48\",\"id\":49}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(84, NULL, 'created', 'reports', 35, '{\"after\":{\"title\":\"Blocked drain beside the Ib\\u00ebr riverside walk\",\"address\":\"Ib\\u00ebr Riverside Walk, Mitrovica, Kosovo\",\"description\":\"Leaves and litter are covering the drain grate, leaving standing water along the pedestrian route.\",\"category\":\"Water & drainage\",\"status\":\"Reported\",\"latitude\":42.8856,\"longitude\":20.8668,\"reported_by\":\"Arta Krasniqi\",\"user_id\":3,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-18 14:07:48\",\"created_at\":\"2026-11-18 14:07:48\",\"updated_at\":\"2026-11-18 14:07:48\",\"id\":35}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(85, NULL, 'created', 'report_status_histories', 50, '{\"after\":{\"report_id\":35,\"status\":\"Reported\",\"created_at\":\"2026-11-18 14:07:48\",\"id\":50}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(86, NULL, 'created', 'reports', 36, '{\"after\":{\"title\":\"Uneven curb ramp near Mitrovica city square\",\"address\":\"City Square, Mitrovica, Kosovo\",\"description\":\"The curb ramp has a broken edge and a steep lip that makes wheelchair access difficult.\",\"category\":\"Accessibility\",\"status\":\"In progress\",\"latitude\":42.8852,\"longitude\":20.8682,\"reported_by\":\"Luan Berisha\",\"user_id\":4,\"priority\":\"High\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-16 11:07:48\",\"created_at\":\"2026-11-16 11:07:48\",\"updated_at\":\"2026-11-16 11:07:48\",\"id\":36}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(87, NULL, 'created', 'report_status_histories', 51, '{\"after\":{\"report_id\":36,\"status\":\"Reported\",\"created_at\":\"2026-11-16 11:07:48\",\"id\":51}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(88, NULL, 'created', 'report_status_histories', 52, '{\"after\":{\"report_id\":36,\"status\":\"In progress\",\"created_at\":\"2026-11-16 13:07:48\",\"id\":52}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(89, NULL, 'created', 'reports', 37, '{\"after\":{\"title\":\"Crossing signal button is unresponsive\",\"address\":\"D\\u00ebshmor\\u00ebt e Kombit Boulevard, Prizren, Kosovo\",\"description\":\"The pedestrian crossing call button does not appear to activate the crossing signal.\",\"category\":\"Traffic safety\",\"status\":\"Reported\",\"latitude\":42.213,\"longitude\":20.7415,\"reported_by\":\"Elira Gashi\",\"user_id\":5,\"priority\":\"High\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-14 08:07:48\",\"created_at\":\"2026-11-14 08:07:48\",\"updated_at\":\"2026-11-14 08:07:48\",\"id\":37}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(90, NULL, 'created', 'report_status_histories', 53, '{\"after\":{\"report_id\":37,\"status\":\"Reported\",\"created_at\":\"2026-11-14 08:07:48\",\"id\":53}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(91, NULL, 'created', 'reports', 38, '{\"after\":{\"title\":\"Loose paving near the Prizren riverside path\",\"address\":\"Lumbardhi riverside path, Prizren, Kosovo\",\"description\":\"A few paving stones have lifted near the riverside and create a trip hazard for pedestrians.\",\"category\":\"Roads & paths\",\"status\":\"Reported\",\"latitude\":42.2141,\"longitude\":20.7371,\"reported_by\":\"Blerim Hoxha\",\"user_id\":6,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-19 05:07:48\",\"created_at\":\"2026-11-19 05:07:48\",\"updated_at\":\"2026-11-19 05:07:48\",\"id\":38}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(92, NULL, 'created', 'report_status_histories', 54, '{\"after\":{\"report_id\":38,\"status\":\"Reported\",\"created_at\":\"2026-11-19 05:07:48\",\"id\":54}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(93, NULL, 'created', 'reports', 39, '{\"after\":{\"title\":\"Damaged pavement beside Ferizaj station\",\"address\":\"Railway station approach, Ferizaj, Kosovo\",\"description\":\"The pavement edge is broken at the station approach, narrowing the accessible route.\",\"category\":\"Accessibility\",\"status\":\"Reported\",\"latitude\":42.3704,\"longitude\":21.1555,\"reported_by\":\"Arta Krasniqi\",\"user_id\":3,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-17 14:07:48\",\"created_at\":\"2026-11-17 14:07:48\",\"updated_at\":\"2026-11-17 14:07:48\",\"id\":39}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(94, NULL, 'created', 'report_status_histories', 55, '{\"after\":{\"report_id\":39,\"status\":\"Reported\",\"created_at\":\"2026-11-17 14:07:48\",\"id\":55}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(95, NULL, 'created', 'reports', 40, '{\"after\":{\"title\":\"Streetlight flickering on Ahmet Ka\\u00e7iku Street\",\"address\":\"Ahmet Ka\\u00e7iku Street, Ferizaj, Kosovo\",\"description\":\"The streetlight flickers and goes dark intermittently after sunset on this residential block.\",\"category\":\"Street lighting\",\"status\":\"In progress\",\"latitude\":42.3717,\"longitude\":21.1571,\"reported_by\":\"Luan Berisha\",\"user_id\":4,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-15 11:07:48\",\"created_at\":\"2026-11-15 11:07:48\",\"updated_at\":\"2026-11-15 11:07:48\",\"id\":40}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(96, NULL, 'created', 'report_status_histories', 56, '{\"after\":{\"report_id\":40,\"status\":\"Reported\",\"created_at\":\"2026-11-15 11:07:48\",\"id\":56}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(97, NULL, 'created', 'report_status_histories', 57, '{\"after\":{\"report_id\":40,\"status\":\"In progress\",\"created_at\":\"2026-11-15 13:07:48\",\"id\":57}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(98, NULL, 'created', 'reports', 41, '{\"after\":{\"title\":\"Overflowing bin at Gjilan city park entrance\",\"address\":\"City Park entrance, Gjilan, Kosovo\",\"description\":\"The public bin is full and lightweight litter has blown along the park entrance path.\",\"category\":\"Waste & recycling\",\"status\":\"Reported\",\"latitude\":42.461,\"longitude\":21.469,\"reported_by\":\"Elira Gashi\",\"user_id\":5,\"priority\":\"Low\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-13 08:07:48\",\"created_at\":\"2026-11-13 08:07:48\",\"updated_at\":\"2026-11-13 08:07:48\",\"id\":41}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(99, NULL, 'created', 'report_status_histories', 58, '{\"after\":{\"report_id\":41,\"status\":\"Reported\",\"created_at\":\"2026-11-13 08:07:48\",\"id\":58}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(100, NULL, 'created', 'reports', 42, '{\"after\":{\"title\":\"Pothole near Gjilan central bus station\",\"address\":\"Central bus station, Gjilan, Kosovo\",\"description\":\"A pothole has opened at the road edge close to the bus station and is difficult to see after rain.\",\"category\":\"Roads & paths\",\"status\":\"In progress\",\"latitude\":42.463,\"longitude\":21.468,\"reported_by\":\"Blerim Hoxha\",\"user_id\":6,\"priority\":\"High\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-18 05:07:48\",\"created_at\":\"2026-11-18 05:07:48\",\"updated_at\":\"2026-11-18 05:07:48\",\"id\":42}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(101, NULL, 'created', 'report_status_histories', 59, '{\"after\":{\"report_id\":42,\"status\":\"Reported\",\"created_at\":\"2026-11-18 05:07:48\",\"id\":59}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(102, NULL, 'created', 'report_status_histories', 60, '{\"after\":{\"report_id\":42,\"status\":\"In progress\",\"created_at\":\"2026-11-18 07:07:48\",\"id\":60}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(103, NULL, 'created', 'reports', 43, '{\"after\":{\"title\":\"Loose stone on the Gjakova old bazaar walkway\",\"address\":\"Old Bazaar, Gjakova, Kosovo\",\"description\":\"A loose stone rocks underfoot in the pedestrian lane and could catch a shoe or mobility aid.\",\"category\":\"Roads & paths\",\"status\":\"Reported\",\"latitude\":42.38,\"longitude\":20.4303,\"reported_by\":\"Arta Krasniqi\",\"user_id\":3,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-16 14:07:48\",\"created_at\":\"2026-11-16 14:07:48\",\"updated_at\":\"2026-11-16 14:07:48\",\"id\":43}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(104, NULL, 'created', 'report_status_histories', 61, '{\"after\":{\"report_id\":43,\"status\":\"Reported\",\"created_at\":\"2026-11-16 14:07:48\",\"id\":61}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(105, NULL, 'created', 'reports', 44, '{\"after\":{\"title\":\"Blocked storm drain near Gjakova park\",\"address\":\"City Park, Gjakova, Kosovo\",\"description\":\"The storm drain is covered by leaves and standing water is beginning to collect at the curb.\",\"category\":\"Water & drainage\",\"status\":\"Reported\",\"latitude\":42.382,\"longitude\":20.4287,\"reported_by\":\"Luan Berisha\",\"user_id\":4,\"priority\":\"Normal\",\"review_status\":\"approved\",\"reviewed_by\":1,\"reviewed_at\":\"2026-11-14 11:07:48\",\"created_at\":\"2026-11-14 11:07:48\",\"updated_at\":\"2026-11-14 11:07:48\",\"id\":44}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(106, NULL, 'created', 'report_status_histories', 62, '{\"after\":{\"report_id\":44,\"status\":\"Reported\",\"created_at\":\"2026-11-14 11:07:48\",\"id\":62}}', NULL, '127.0.0.1', 'Symfony', '2026-11-19 13:07:48'),
(107, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:25:35'),
(108, NULL, 'login.failed', 'users', 7, '{\"email\":\"er@gmail.com\"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:26:25'),
(109, 7, 'login.succeeded', 'users', 7, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:26:35'),
(110, 7, 'logout', 'users', 7, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:34:32'),
(111, 7, 'updated', 'users', 7, '{\"remember_token\":\"[redacted]\"}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:34:32'),
(112, 1, 'login.succeeded', 'users', 1, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:38:09'),
(113, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-18T20:07:43.000000Z\",\"after\":\"2026-11-19 14:41:18\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:41:18'),
(114, 1, 'created', 'support_password_change_requests', 2, '{\"after\":{\"support_ticket_id\":1,\"support_agent_id\":1,\"target_user_id\":7,\"status\":\"pending\",\"updated_at\":\"2026-11-19 14:42:55\",\"created_at\":\"2026-11-19 14:42:55\",\"id\":2}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:42:55'),
(115, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:41:18.000000Z\",\"after\":\"2026-11-19 14:42:55\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:42:55'),
(116, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:42:55.000000Z\",\"after\":\"2026-11-19 14:43:58\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:43:58'),
(117, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:43:58.000000Z\",\"after\":\"2026-11-19 14:44:17\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:44:17'),
(118, 1, 'created', 'support_change_requests', 3, '{\"after\":{\"support_agent_id\":1,\"target_user_id\":7,\"field\":\"name\",\"old_value\":\"Er\",\"new_value\":\"Er01\",\"status\":\"pending\",\"updated_at\":\"2026-11-19 14:44:36\",\"created_at\":\"2026-11-19 14:44:36\",\"id\":3}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:44:36'),
(119, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:44:17.000000Z\",\"after\":\"2026-11-19 14:44:36\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:44:36'),
(120, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:44:36.000000Z\",\"after\":\"2026-11-19 14:45:08\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:45:08'),
(121, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:45:08.000000Z\",\"after\":\"2026-11-19 14:52:44\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:52:44'),
(122, 1, 'created', 'support_change_requests', 4, '{\"after\":{\"support_agent_id\":1,\"target_user_id\":7,\"field\":\"name\",\"old_value\":\"Er\",\"new_value\":\"Er01\",\"status\":\"pending\",\"updated_at\":\"2026-11-19 14:53:55\",\"created_at\":\"2026-11-19 14:53:55\",\"id\":4}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:53:55'),
(123, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:52:44.000000Z\",\"after\":\"2026-11-19 14:53:55\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 13:53:55'),
(124, 1, 'updated', 'users', 3, '{\"is_work_admin\":{\"before\":false,\"after\":true}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 14:14:11'),
(125, 1, 'updated', 'users', 3, '{\"is_work_admin\":{\"before\":true,\"after\":false}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 14:14:18'),
(126, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 15:25:45'),
(127, 1, 'login.succeeded', 'users', 1, NULL, '42.214409151582,20.730103188798', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 15:30:50'),
(128, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T14:53:55.000000Z\",\"after\":\"2026-11-19 16:33:21\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 15:33:21'),
(129, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T16:33:21.000000Z\",\"after\":\"2026-11-19 16:42:15\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-11-19 15:42:15'),
(130, 1, 'login.succeeded', 'users', 1, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 18:27:11'),
(131, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-11-19T16:42:15.000000Z\",\"after\":\"2026-12-01 19:40:00\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 18:40:00'),
(132, 7, 'login.succeeded', 'users', 7, NULL, '42.236538219962,20.765445651857', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 18:56:47'),
(133, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-12-01T19:40:00.000000Z\",\"after\":\"2026-12-01 20:32:34\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:32:34'),
(134, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-12-01T20:32:34.000000Z\",\"after\":\"2026-12-01 20:38:17\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:38:17'),
(135, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:42:08'),
(136, 1, 'login.succeeded', 'users', 1, NULL, '42.236591,20.765451', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:52:12'),
(137, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-12-01T20:38:17.000000Z\",\"after\":\"2026-12-01 20:54:44\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:54:44'),
(138, 1, 'updated', 'users', 1, '{\"credit_balance\":{\"before\":4294967295,\"after\":4294963545}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:58:08'),
(139, 1, 'created', 'shop_orders', 3, '{\"after\":{\"user_id\":1,\"shop_item_id\":6,\"credits_spent\":3750,\"euro_value\":25,\"status\":\"requested\",\"updated_at\":\"2026-12-01 20:58:08\",\"created_at\":\"2026-12-01 20:58:08\",\"id\":3}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:58:08'),
(140, 1, 'created', 'credit_transactions', 6, '{\"after\":{\"user_id\":1,\"amount\":-3750,\"balance_after\":4294963545,\"source_type\":\"shop_spend\",\"source_id\":3,\"description\":\"Reward request: Contigo FreeFlow 1 L Bottle\",\"updated_at\":\"2026-12-01 20:58:08\",\"created_at\":\"2026-12-01 20:58:08\",\"id\":6}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:58:08'),
(141, 1, 'updated', 'users', 1, '{\"credit_balance\":{\"before\":4294963545,\"after\":4294967295}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:58:32'),
(142, 1, 'created', 'credit_transactions', 7, '{\"after\":{\"user_id\":1,\"amount\":3750,\"balance_after\":4294967295,\"source_type\":\"shop_refund\",\"source_id\":3,\"description\":\"Credits returned for a declined reward request\",\"updated_at\":\"2026-12-01 20:58:32\",\"created_at\":\"2026-12-01 20:58:32\",\"id\":7}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:58:32'),
(143, 1, 'updated', 'shop_orders', 3, '{\"status\":{\"before\":\"requested\",\"after\":\"rejected\"},\"reviewed_by\":{\"before\":null,\"after\":1},\"reviewed_at\":{\"before\":null,\"after\":\"2026-12-01 20:58:32\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:58:32'),
(144, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 19:59:17'),
(145, 1, 'login.succeeded', 'users', 1, NULL, '42.236558152235,20.765444863795', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:17:17'),
(146, 1, 'created', 'reports', 45, '{\"after\":{\"title\":\"Pothole\",\"description\":\"A large pothole\",\"category\":\"Roads & paths\",\"status\":\"Reported\",\"review_status\":\"pending\",\"address\":\"east side of the road\",\"latitude\":\"42.2370431\",\"longitude\":\"20.7659258\",\"reported_by\":\"Ensar\",\"priority\":\"Normal\",\"image_path\":\"reports\\/sTEbLZUx8QweAoZuOcg2lkGWZ1ZkVmu9qrvdHwnh.jpg\",\"user_id\":1,\"updated_at\":\"2026-12-01 21:18:55\",\"created_at\":\"2026-12-01 21:18:55\",\"id\":45}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:18:55'),
(147, 1, 'created', 'report_status_histories', 63, '{\"after\":{\"report_id\":45,\"status\":\"Reported\",\"created_at\":\"2026-12-01 21:18:55\",\"id\":63}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:18:55'),
(154, 1, 'updated', 'reports', 45, '{\"reviewed_by\":{\"before\":null,\"after\":1},\"review_status\":{\"before\":\"pending\",\"after\":\"approved\"},\"reviewed_at\":{\"before\":null,\"after\":\"2026-12-01 21:21:45\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:21:45'),
(155, 1, 'created', 'report_status_histories', 67, '{\"after\":{\"report_id\":45,\"status\":\"Reported\",\"created_at\":\"2026-12-01 21:21:45\",\"id\":67}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:21:45'),
(156, 1, 'updated', 'users', 1, '{\"credit_balance\":{\"before\":1000,\"after\":1010}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:21:45');
INSERT INTO `activity_logs` (`id`, `actor_user_id`, `event`, `subject_type`, `subject_id`, `changes`, `geo_location`, `ip_address`, `user_agent`, `created_at`) VALUES
(157, 1, 'created', 'credit_transactions', 8, '{\"after\":{\"user_id\":1,\"amount\":10,\"balance_after\":1010,\"source_type\":\"report_approval\",\"source_id\":45,\"description\":\"Report approved by a moderator\",\"updated_at\":\"2026-12-01 21:21:45\",\"created_at\":\"2026-12-01 21:21:45\",\"id\":8}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:21:45'),
(158, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-12-01T20:54:44.000000Z\",\"after\":\"2026-12-01 21:23:02\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:23:02'),
(159, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:27:15'),
(160, 1, 'login.succeeded', 'users', 1, NULL, '42.236538219962,20.765445651857', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:29:09'),
(161, 1, 'created', 'reports', 46, '{\"after\":{\"title\":\"Pothole\",\"description\":\"A large pothole\",\"category\":\"Roads & paths\",\"status\":\"Reported\",\"review_status\":\"pending\",\"address\":\"north side of the road\",\"latitude\":\"42.2147387\",\"longitude\":\"20.7309739\",\"reported_by\":\"Ensar\",\"priority\":\"Normal\",\"image_path\":\"reports\\/OslYgJwJiHr6AuzvKaqGvAftdkkd1e8KLWAowiZA.jpg\",\"user_id\":1,\"updated_at\":\"2026-12-01 21:30:51\",\"created_at\":\"2026-12-01 21:30:51\",\"id\":46}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:30:51'),
(162, 1, 'created', 'report_status_histories', 68, '{\"after\":{\"report_id\":46,\"status\":\"Reported\",\"created_at\":\"2026-12-01 21:30:51\",\"id\":68}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:30:51'),
(163, 1, 'updated', 'reports', 46, '{\"reviewed_by\":{\"before\":null,\"after\":1},\"review_status\":{\"before\":\"pending\",\"after\":\"approved\"},\"reviewed_at\":{\"before\":null,\"after\":\"2026-12-01 21:31:09\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:31:09'),
(164, 1, 'created', 'report_status_histories', 69, '{\"after\":{\"report_id\":46,\"status\":\"Reported\",\"created_at\":\"2026-12-01 21:31:09\",\"id\":69}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:31:09'),
(165, 1, 'updated', 'users', 1, '{\"credit_balance\":{\"before\":1010,\"after\":1020}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:31:09'),
(166, 1, 'created', 'credit_transactions', 9, '{\"after\":{\"user_id\":1,\"amount\":10,\"balance_after\":1020,\"source_type\":\"report_approval\",\"source_id\":46,\"description\":\"Report approved by a moderator\",\"updated_at\":\"2026-12-01 21:31:09\",\"created_at\":\"2026-12-01 21:31:09\",\"id\":9}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:31:09'),
(167, 1, 'updated', 'support_tickets', 1, '{\"claimed_at\":{\"before\":\"2026-12-01T21:23:02.000000Z\",\"after\":\"2026-12-01 21:32:31\"}}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:32:31'),
(168, 1, 'logout', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', '2026-12-01 20:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `credit_transactions`
--

CREATE TABLE `credit_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` int(11) NOT NULL,
  `balance_after` int(10) UNSIGNED NOT NULL,
  `source_type` varchar(40) NOT NULL,
  `source_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(180) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `credit_transactions`
--

INSERT INTO `credit_transactions` (`id`, `user_id`, `amount`, `balance_after`, `source_type`, `source_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 10, 'report_approval', 14, 'Report approved by a moderator', '2026-10-29 10:30:56', '2026-10-29 10:30:56'),
(2, 1, -300, 700, 'shop_spend', 1, 'Reward request: €2 neighborhood reward', '2026-10-29 11:26:38', '2026-10-29 11:26:38'),
(3, 1, 300, 1000, 'shop_refund', 1, 'Credits returned for a declined reward request', '2026-10-29 11:26:56', '2026-10-29 11:26:56'),
(4, 1, -300, 700, 'shop_spend', 2, 'Reward request: €2 neighborhood reward', '2026-10-29 12:30:51', '2026-10-29 12:30:51'),
(5, 1, 300, 1000, 'shop_refund', 2, 'Credits returned for a declined reward request', '2026-10-29 12:31:11', '2026-10-29 12:31:11'),
(6, 1, -3750, 4294963545, 'shop_spend', 3, 'Reward request: Contigo FreeFlow 1 L Bottle', '2026-12-01 19:58:08', '2026-12-01 19:58:08'),
(7, 1, 3750, 4294967295, 'shop_refund', 3, 'Credits returned for a declined reward request', '2026-12-01 19:58:32', '2026-12-01 19:58:32'),
(8, 1, 10, 1010, 'report_approval', 45, 'Report approved by a moderator', '2026-12-01 20:21:45', '2026-12-01 20:21:45'),
(9, 1, 10, 1020, 'report_approval', 46, 'Report approved by a moderator', '2026-12-01 20:31:09', '2026-12-01 20:31:09');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_10_29_000000_create_reports_table', 2),
(6, '2026_10_29_000001_add_report_photos_and_status_history', 3),
(7, '2026_10_29_000002_add_admin_roles', 4),
(8, '2026_10_29_000003_add_moderation_credits_and_shop', 5),
(9, '2026_10_29_000004_add_shop_item_catalog_metadata', 6),
(10, '2026_11_14_000001_add_profile_location_and_activity_logs', 7),
(11, '2026_11_14_000002_add_support_agents_and_change_requests', 8),
(12, '2026_11_14_000003_create_support_tickets_table', 9),
(13, '2026_11_15_000001_add_login_location_tracking', 10),
(14, '2026_11_15_000002_expand_support_review_workflow', 11),
(15, '2026_11_18_000001_create_support_password_change_requests', 12),
(16, '2026_11_19_000001_add_work_administrator_role_and_updates', 13),
(17, '2026_11_19_000002_add_email_verification_and_two_factor', 14);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('enserramani@gmail.com', '$2y$12$uDU4bDFBtZ7Uxa46fxTNWegGsl8AHyF5f7T5gCSQO3Kb23x4g.aQa', '2026-11-19 10:31:40');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Reported',
  `review_status` varchar(20) NOT NULL DEFAULT 'pending',
  `address` varchar(255) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `reported_by` varchar(255) NOT NULL DEFAULT 'Community member',
  `priority` varchar(255) NOT NULL DEFAULT 'Normal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `moderation_note` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `reviewed_by`, `image_path`, `title`, `description`, `category`, `status`, `review_status`, `address`, `latitude`, `longitude`, `reported_by`, `priority`, `created_at`, `updated_at`, `reviewed_at`, `moderation_note`) VALUES
(13, 1, NULL, 'reports/hfrrtlQG0d3temVKnmbFnYWAo4ur7c2Vx7DgI57C.png', 'Road Pothole', 'the pothole contains sharp rigid surfaces you might puncture your tires', 'Roads & paths', 'Reported', 'approved', 'Northern side of the street', 42.2144162, 20.7300868, 'Ensar', 'Normal', '2026-10-29 09:48:28', '2026-10-29 09:48:28', '2026-10-29 09:48:28', NULL),
(14, 1, 1, 'reports/DsJQ6wubRLHhpuaB7DYpZALj9ITdcluLQVxvPMku.png', 'hi', 'gnsihu', 'Parks & trees', 'Reported', 'approved', 'south east', 42.2151020, 20.7312350, 'Ensar', 'Normal', '2026-10-29 10:30:08', '2026-10-29 10:30:56', '2026-10-29 10:30:56', NULL),
(15, 3, 1, 'reports/demo/pothole-before.jpg', 'Pothole by Shadervan Square', 'A deep pothole is forcing cyclists into the road near the busy square.', 'Roads & paths', 'Reported', 'approved', 'Shadervan Square, Prizren, Kosovo', 42.2132000, 20.7397000, 'Arta Krasniqi', 'High', '2026-10-23 04:20:00', '2026-11-19 13:20:24', '2026-10-23 04:20:00', NULL),
(16, 4, 1, 'reports/demo/streetlight-before.jpg', 'Streetlight out on Remzi Ademaj Street', 'This lamp has been dark for several evenings on a well-used walking route.', 'Street lighting', 'In progress', 'approved', 'Remzi Ademaj Street, Prizren, Kosovo', 42.2163000, 20.7427000, 'Luan Berisha', 'Normal', '2026-10-24 05:20:00', '2026-11-19 13:20:24', '2026-10-24 05:20:00', NULL),
(17, 5, 1, 'reports/demo/overflowing-bin-before.jpg', 'Overflowing bin near the river', 'The public bin is full and litter is spreading along the riverside path.', 'Waste & recycling', 'Reported', 'approved', 'Lumbardhi riverside path, Prizren, Kosovo', 42.2145000, 20.7362000, 'Elira Gashi', 'Normal', '2026-10-25 07:20:00', '2026-11-19 13:20:24', '2026-10-25 07:20:00', NULL),
(18, 6, 1, 'reports/demo/cracked-pavement-before.jpg', 'Uneven pavement by the old bridge', 'Several loose paving stones make the crossing difficult for wheelchair users.', 'Accessibility', 'In progress', 'approved', 'Stone Bridge, Prizren, Kosovo', 42.2135000, 20.7407000, 'Blerim Hoxha', 'High', '2026-10-26 05:20:00', '2026-11-19 13:20:24', '2026-10-26 05:20:00', NULL),
(19, 3, 1, 'reports/demo/cracked-pavement-before.jpg', 'Blocked rain drain on Tirana Street', 'Water is collecting around a blocked drain after rain.', 'Water & drainage', 'Reported', 'approved', 'Tirana Street, Prizren, Kosovo', 42.2160000, 20.7385000, 'Arta Krasniqi', 'Normal', '2026-10-27 06:20:00', '2026-11-19 13:20:24', '2026-10-27 06:20:00', NULL),
(20, 4, 1, 'reports/demo/cracked-pavement-before.jpg', 'Branch blocking the footpath', 'A low branch blocks much of the walking path near the riverside.', 'Parks & trees', 'Reported', 'approved', 'Near Lumbardhi River, Prizren, Kosovo', 42.2125000, 20.7368000, 'Luan Berisha', 'Normal', '2026-10-28 07:20:00', '2026-11-19 13:20:24', '2026-10-28 07:20:00', NULL),
(21, 5, 1, 'reports/demo/streetlight-before.jpg', 'Crossing button not responding', 'The pedestrian signal button appears unresponsive at this crossing.', 'Traffic safety', 'Reported', 'approved', 'Sheshi i Lidhjes, Prizren, Kosovo', 42.2126000, 20.7424000, 'Elira Gashi', 'High', '2026-10-29 05:20:00', '2026-11-19 13:20:24', '2026-10-29 05:20:00', NULL),
(22, 6, 1, 'reports/demo/cracked-pavement-before.jpg', 'Graffiti on the public notice wall', 'Fresh graffiti covers part of the notice wall beside the square.', 'Public spaces', 'Resolved', 'approved', 'Mother Teresa Boulevard, Prizren, Kosovo', 42.2138000, 20.7388000, 'Blerim Hoxha', 'Low', '2026-10-23 05:20:00', '2026-11-19 13:20:24', '2026-10-23 05:20:00', NULL),
(23, 3, 1, 'reports/demo/cracked-pavement-before.jpg', 'Loose drain cover near the market', 'The cover rocks when people step on it and could cause someone to trip.', 'Water & drainage', 'In progress', 'approved', 'Bazaar area, Prizren, Kosovo', 42.2115000, 20.7390000, 'Arta Krasniqi', 'Normal', '2026-10-24 06:20:00', '2026-11-19 13:20:24', '2026-10-24 06:20:00', NULL),
(24, 4, 1, 'reports/demo/cracked-pavement-before.jpg', 'Playground swing needs attention', 'One swing chain looks worn; please inspect it before it becomes unsafe.', 'Parks & trees', 'Reported', 'approved', 'City Park, Prizren, Kosovo', 42.2151000, 20.7344000, 'Luan Berisha', 'Normal', '2026-10-25 05:20:00', '2026-11-19 13:20:24', '2026-10-25 05:20:00', NULL),
(25, 5, 1, 'reports/demo/overflowing-bin-before.jpg', 'Litter at the bus stop', 'Several bags of litter have been left beside the central bus stop.', 'Waste & recycling', 'Resolved', 'approved', 'Central bus station, Prizren, Kosovo', 42.2186000, 20.7391000, 'Elira Gashi', 'Low', '2026-10-26 06:20:00', '2026-11-19 13:20:24', '2026-10-26 06:20:00', NULL),
(26, 6, 1, 'reports/demo/cracked-pavement-before.jpg', 'Curb ramp blocked by a parked car', 'A vehicle is blocking the accessible curb ramp at the crossing.', 'Accessibility', 'Reported', 'approved', 'Adem Jashari Street, Prizren, Kosovo', 42.2149000, 20.7437000, 'Blerim Hoxha', 'High', '2026-10-27 07:20:00', '2026-11-19 13:20:24', '2026-10-27 07:20:00', NULL),
(27, 1, 1, 'reports/xt2lC7WUS0cVsIN6vtHG3bMW0pGLURTmQlKrbK63.png', 'Streetlight is flickering', 'The streetlight on the northern side of the road isn\'t working properly', 'Street lighting', 'Reported', 'rejected', 'The northern side of the street', 42.2119245, 20.7315820, 'Ensar', 'Normal', '2026-10-29 11:24:32', '2026-10-29 11:25:36', '2026-10-29 11:25:36', 'The location of image is unreadable please provide the proper background to the image'),
(28, 1, 1, 'reports/aiSpejPFVQB9l2e8ESRAznYkNnIP7NX1CoWsRjHR.png', 'Streetlight is out', 'the street light on the northern side is out', 'Street lighting', 'Reported', 'rejected', 'The northern side of the street', 42.2151650, 20.7354774, 'Ensar', 'Normal', '2026-10-29 12:29:29', '2026-10-29 12:29:48', '2026-10-29 12:29:48', 'The location of image is unreadable please provide the proper background to the image'),
(29, 6, 1, 'reports/prizren-sheshi-i-lidhjes-streetlight.png', 'Streetlight flickers near Sheshi i Lidhjes', 'The streetlight switches between dim and bright after dark. The photo caught it while it was lit, but the light has been flickering on several evenings and leaves the crossing poorly lit at times.', 'Street lighting', 'In progress', 'approved', 'Sheshi i Lidhjes, Prizren, Kosovo', 42.2126000, 20.7424000, 'Blerim Hoxha', 'Normal', '2026-11-15 16:47:26', '2026-11-16 16:47:26', '2026-11-15 16:47:26', NULL),
(30, 3, 1, 'reports/prizren-central-bus-station-potholes.png', 'Two water-filled potholes near the bus station', 'Two deep potholes collect rainwater on the approach to the central bus station. Drivers are swerving around them, and their depth is hard to judge when they are full of water.', 'Roads & paths', 'Reported', 'approved', 'Road approach to Prizren central bus station, Kosovo', 42.2182000, 20.7395000, 'Arta Krasniqi', 'High', '2026-11-18 08:47:26', '2026-11-18 08:47:26', '2026-11-18 08:47:26', NULL),
(31, 3, 1, 'reports/demo/cracked-pavement-before.jpg', 'Damaged paving on Mother Teresa Boulevard', 'Several paving slabs are loose along this busy pedestrian stretch and shift when stepped on.', 'Accessibility', 'Reported', 'approved', 'Mother Teresa Boulevard, Prishtina, Kosovo', 42.6627000, 21.1655000, 'Arta Krasniqi', 'Normal', '2026-11-19 13:07:48', '2026-11-19 13:20:24', '2026-11-19 13:07:48', NULL),
(32, 4, 1, 'reports/demo/overflowing-bin-before.jpg', 'Overflowing public bin by Skanderbeg Square', 'The litter bin near the square is overflowing after the weekend and paper is spreading into the walkway.', 'Waste & recycling', 'In progress', 'approved', 'Skanderbeg Square, Prishtina, Kosovo', 42.6622000, 21.1658000, 'Luan Berisha', 'Normal', '2026-11-17 10:07:48', '2026-11-19 13:20:24', '2026-11-17 10:07:48', NULL),
(33, 5, 1, 'reports/demo/pothole-before.jpg', 'Pothole at the Peja bazaar approach', 'A broken patch of asphalt has formed near the market entrance and forces cyclists toward moving traffic.', 'Roads & paths', 'Reported', 'approved', 'Old Bazaar, Peja, Kosovo', 42.6591000, 20.2882000, 'Elira Gashi', 'High', '2026-11-15 07:07:48', '2026-11-19 13:20:24', '2026-11-15 07:07:48', NULL),
(34, 6, 1, 'reports/demo/streetlight-before.jpg', 'Streetlight out near Peja town park', 'One lamp on the park-side footpath has not been working for several nights.', 'Street lighting', 'In progress', 'approved', 'Town Park, Peja, Kosovo', 42.6599000, 20.2921000, 'Blerim Hoxha', 'Normal', '2026-11-13 04:07:48', '2026-11-19 13:20:24', '2026-11-13 04:07:48', NULL),
(35, 3, 1, 'reports/demo/cracked-pavement-before.jpg', 'Blocked drain beside the Ibër riverside walk', 'Leaves and litter are covering the drain grate, leaving standing water along the pedestrian route.', 'Water & drainage', 'Reported', 'approved', 'Ibër Riverside Walk, Mitrovica, Kosovo', 42.8856000, 20.8668000, 'Arta Krasniqi', 'Normal', '2026-11-18 13:07:48', '2026-11-19 13:20:24', '2026-11-18 13:07:48', NULL),
(36, 4, 1, 'reports/demo/cracked-pavement-before.jpg', 'Uneven curb ramp near Mitrovica city square', 'The curb ramp has a broken edge and a steep lip that makes wheelchair access difficult.', 'Accessibility', 'In progress', 'approved', 'City Square, Mitrovica, Kosovo', 42.8852000, 20.8682000, 'Luan Berisha', 'High', '2026-11-16 10:07:48', '2026-11-19 13:20:24', '2026-11-16 10:07:48', NULL),
(37, 5, 1, 'reports/demo/streetlight-before.jpg', 'Crossing signal button is unresponsive', 'The pedestrian crossing call button does not appear to activate the crossing signal.', 'Traffic safety', 'Reported', 'approved', 'Dëshmorët e Kombit Boulevard, Prizren, Kosovo', 42.2130000, 20.7415000, 'Elira Gashi', 'High', '2026-11-14 07:07:48', '2026-11-19 13:20:24', '2026-11-14 07:07:48', NULL),
(38, 6, 1, 'reports/demo/pothole-before.jpg', 'Loose paving near the Prizren riverside path', 'A few paving stones have lifted near the riverside and create a trip hazard for pedestrians.', 'Roads & paths', 'Reported', 'approved', 'Lumbardhi riverside path, Prizren, Kosovo', 42.2141000, 20.7371000, 'Blerim Hoxha', 'Normal', '2026-11-19 04:07:48', '2026-11-19 13:20:24', '2026-11-19 04:07:48', NULL),
(39, 3, 1, 'reports/demo/cracked-pavement-before.jpg', 'Damaged pavement beside Ferizaj station', 'The pavement edge is broken at the station approach, narrowing the accessible route.', 'Accessibility', 'Reported', 'approved', 'Railway station approach, Ferizaj, Kosovo', 42.3704000, 21.1555000, 'Arta Krasniqi', 'Normal', '2026-11-17 13:07:48', '2026-11-19 13:20:24', '2026-11-17 13:07:48', NULL),
(40, 4, 1, 'reports/demo/streetlight-before.jpg', 'Streetlight flickering on Ahmet Kaçiku Street', 'The streetlight flickers and goes dark intermittently after sunset on this residential block.', 'Street lighting', 'In progress', 'approved', 'Ahmet Kaçiku Street, Ferizaj, Kosovo', 42.3717000, 21.1571000, 'Luan Berisha', 'Normal', '2026-11-15 10:07:48', '2026-11-19 13:20:24', '2026-11-15 10:07:48', NULL),
(41, 5, 1, 'reports/demo/overflowing-bin-before.jpg', 'Overflowing bin at Gjilan city park entrance', 'The public bin is full and lightweight litter has blown along the park entrance path.', 'Waste & recycling', 'Reported', 'approved', 'City Park entrance, Gjilan, Kosovo', 42.4610000, 21.4690000, 'Elira Gashi', 'Low', '2026-11-13 07:07:48', '2026-11-19 13:20:24', '2026-11-13 07:07:48', NULL),
(42, 6, 1, 'reports/demo/pothole-before.jpg', 'Pothole near Gjilan central bus station', 'A pothole has opened at the road edge close to the bus station and is difficult to see after rain.', 'Roads & paths', 'In progress', 'approved', 'Central bus station, Gjilan, Kosovo', 42.4630000, 21.4680000, 'Blerim Hoxha', 'High', '2026-11-18 04:07:48', '2026-11-19 13:20:24', '2026-11-18 04:07:48', NULL),
(43, 3, 1, 'reports/demo/pothole-before.jpg', 'Loose stone on the Gjakova old bazaar walkway', 'A loose stone rocks underfoot in the pedestrian lane and could catch a shoe or mobility aid.', 'Roads & paths', 'Reported', 'approved', 'Old Bazaar, Gjakova, Kosovo', 42.3800000, 20.4303000, 'Arta Krasniqi', 'Normal', '2026-11-16 13:07:48', '2026-11-19 13:20:24', '2026-11-16 13:07:48', NULL),
(44, 4, 1, 'reports/demo/cracked-pavement-before.jpg', 'Blocked storm drain near Gjakova park', 'The storm drain is covered by leaves and standing water is beginning to collect at the curb.', 'Water & drainage', 'Reported', 'approved', 'City Park, Gjakova, Kosovo', 42.3820000, 20.4287000, 'Luan Berisha', 'Normal', '2026-11-14 10:07:48', '2026-11-19 13:20:24', '2026-11-14 10:07:48', NULL),
(45, 1, 1, 'reports/sTEbLZUx8QweAoZuOcg2lkGWZ1ZkVmu9qrvdHwnh.jpg', 'Pothole', 'A large pothole', 'Roads & paths', 'Reported', 'approved', 'east side of the road', 42.2370431, 20.7659258, 'Ensar', 'Normal', '2026-12-01 20:18:55', '2026-12-01 20:21:45', '2026-12-01 20:21:45', NULL),
(46, 1, 1, 'reports/OslYgJwJiHr6AuzvKaqGvAftdkkd1e8KLWAowiZA.jpg', 'Pothole', 'A large pothole', 'Roads & paths', 'Reported', 'approved', 'north side of the road', 42.2147387, 20.7309739, 'Ensar', 'Normal', '2026-12-01 20:30:51', '2026-12-01 20:31:09', '2026-12-01 20:31:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `report_status_histories`
--

CREATE TABLE `report_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_status_histories`
--

INSERT INTO `report_status_histories` (`id`, `report_id`, `status`, `created_at`) VALUES
(19, 13, 'Reported', '2026-10-29 09:48:28'),
(20, 14, 'Reported', '2026-10-29 10:30:08'),
(21, 14, 'Reported', '2026-10-29 10:30:56'),
(22, 15, 'Reported', '2026-10-23 04:20:00'),
(23, 16, 'Reported', '2026-10-24 05:20:00'),
(24, 16, 'In progress', '2026-10-24 07:20:00'),
(25, 17, 'Reported', '2026-10-25 07:20:00'),
(26, 18, 'Reported', '2026-10-26 05:20:00'),
(27, 18, 'In progress', '2026-10-26 06:20:00'),
(28, 19, 'Reported', '2026-10-27 06:20:00'),
(29, 20, 'Reported', '2026-10-28 07:20:00'),
(30, 21, 'Reported', '2026-10-29 05:20:00'),
(31, 22, 'Reported', '2026-10-23 05:20:00'),
(32, 22, 'Resolved', '2026-10-23 07:20:00'),
(33, 23, 'Reported', '2026-10-24 06:20:00'),
(34, 23, 'In progress', '2026-10-24 09:20:00'),
(35, 24, 'Reported', '2026-10-25 05:20:00'),
(36, 25, 'Reported', '2026-10-26 06:20:00'),
(37, 25, 'Resolved', '2026-10-26 08:20:00'),
(38, 26, 'Reported', '2026-10-27 07:20:00'),
(39, 27, 'Reported', '2026-10-29 11:24:32'),
(40, 28, 'Reported', '2026-10-29 12:29:29'),
(41, 29, 'Reported', '2026-11-15 16:47:26'),
(42, 29, 'In progress', '2026-11-16 16:47:26'),
(43, 30, 'Reported', '2026-11-18 08:47:26'),
(44, 31, 'Reported', '2026-11-19 13:07:48'),
(45, 32, 'Reported', '2026-11-17 10:07:48'),
(46, 32, 'In progress', '2026-11-17 12:07:48'),
(47, 33, 'Reported', '2026-11-15 07:07:48'),
(48, 34, 'Reported', '2026-11-13 04:07:48'),
(49, 34, 'In progress', '2026-11-13 06:07:48'),
(50, 35, 'Reported', '2026-11-18 13:07:48'),
(51, 36, 'Reported', '2026-11-16 10:07:48'),
(52, 36, 'In progress', '2026-11-16 12:07:48'),
(53, 37, 'Reported', '2026-11-14 07:07:48'),
(54, 38, 'Reported', '2026-11-19 04:07:48'),
(55, 39, 'Reported', '2026-11-17 13:07:48'),
(56, 40, 'Reported', '2026-11-15 10:07:48'),
(57, 40, 'In progress', '2026-11-15 12:07:48'),
(58, 41, 'Reported', '2026-11-13 07:07:48'),
(59, 42, 'Reported', '2026-11-18 04:07:48'),
(60, 42, 'In progress', '2026-11-18 06:07:48'),
(61, 43, 'Reported', '2026-11-16 13:07:48'),
(62, 44, 'Reported', '2026-11-14 10:07:48'),
(63, 45, 'Reported', '2026-12-01 20:18:55'),
(67, 45, 'Reported', '2026-12-01 20:21:45'),
(68, 46, 'Reported', '2026-12-01 20:30:51'),
(69, 46, 'Reported', '2026-12-01 20:31:09');

-- --------------------------------------------------------

--
-- Table structure for table `resolution_claims`
--

CREATE TABLE `resolution_claims` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `photo_path` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `moderation_note` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shop_items`
--

CREATE TABLE `shop_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price_credits` int(10) UNSIGNED NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_name` varchar(120) DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `product_url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shop_items`
--

INSERT INTO `shop_items` (`id`, `name`, `description`, `price_credits`, `available`, `created_at`, `updated_at`, `store_name`, `image_url`, `product_url`) VALUES
(1, '€1 local reward', 'Request a small local voucher or treat. An admin confirms the local fulfilment details.', 150, 1, '2026-10-29 10:25:26', '2026-10-29 10:25:26', NULL, NULL, NULL),
(2, '€2 neighborhood reward', 'Request a slightly bigger local reward. An admin confirms the local fulfilment details.', 300, 1, '2026-10-29 10:25:26', '2026-10-29 10:25:26', NULL, NULL, NULL),
(3, '€3 community reward', 'Request a community reward worth three euros. An admin confirms the local fulfilment details.', 450, 1, '2026-10-29 10:25:26', '2026-10-29 10:25:26', NULL, NULL, NULL),
(4, 'Ashley Colorama Yellow Mug', 'A small everyday ceramic mug from an online retailer. Product request value follows the displayed listing estimate.', 368, 1, '2026-10-29 11:02:44', '2026-10-29 11:02:44', 'Ashley HomeStore Armenia', 'https://ashleyhome.am/cdn/shop/files/e-2025-06-19T151911.349.png?v=1750332019', 'https://ashleyhome.am/en/products/colorama-yellow-mug'),
(5, 'Ashley Colorama Red Mug', 'A bright ceramic mug from the same online shop. Product requests are confirmed locally before fulfilment.', 450, 1, '2026-10-29 11:02:44', '2026-10-29 11:02:44', 'Ashley HomeStore Armenia', 'https://ashleyhome.am/cdn/shop/files/e-2025-06-19T182029.682.png?v=1750342918', 'https://ashleyhome.am/en/products/colorama-big-red-mug'),
(6, 'Contigo FreeFlow 1 L Bottle', 'A reusable leak-resistant bottle with one-handed drinking. Final stock and delivery are confirmed before fulfilment.', 3750, 1, '2026-10-29 11:02:44', '2026-10-29 11:02:44', 'Stein Schwimmsport', 'https://www.stein-schwimmsport.de/cdn/shop/files/2155963_FreeFlowTritan_Charcoal_0001_withshadow.jpg?v=1698931861', 'https://www.stein-schwimmsport.de/collections/dies-und-das/products/contigo-flasche-freeflow');

-- --------------------------------------------------------

--
-- Table structure for table `shop_orders`
--

CREATE TABLE `shop_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `shop_item_id` bigint(20) UNSIGNED NOT NULL,
  `credits_spent` int(10) UNSIGNED NOT NULL,
  `euro_value` decimal(8,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'requested',
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shop_orders`
--

INSERT INTO `shop_orders` (`id`, `user_id`, `shop_item_id`, `credits_spent`, `euro_value`, `status`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 300, 2.00, 'rejected', 1, '2026-10-29 11:26:56', '2026-10-29 11:26:38', '2026-10-29 11:26:56'),
(2, 1, 2, 300, 2.00, 'rejected', 1, '2026-10-29 12:31:11', '2026-10-29 12:30:51', '2026-10-29 12:31:11'),
(3, 1, 6, 3750, 25.00, 'rejected', 1, '2026-12-01 19:58:32', '2026-12-01 19:58:08', '2026-12-01 19:58:32');

-- --------------------------------------------------------

--
-- Table structure for table `support_change_requests`
--

CREATE TABLE `support_change_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_agent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `target_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `field` varchar(32) NOT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text NOT NULL,
  `status` varchar(24) NOT NULL DEFAULT 'pending',
  `owner_responded_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_note` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_change_requests`
--

INSERT INTO `support_change_requests` (`id`, `support_agent_id`, `target_user_id`, `field`, `old_value`, `new_value`, `status`, `owner_responded_at`, `reviewed_by`, `reviewed_at`, `review_note`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'name', 'er', 'Er', 'approved', '2026-11-18 17:18:04', 1, '2026-11-18 17:19:42', NULL, '2026-11-18 17:16:54', '2026-11-18 17:19:42'),
(2, 1, 7, 'email', 'er@gmail.com', 'Er@gmail.com', 'denied', '2026-11-18 18:50:58', NULL, NULL, NULL, '2026-11-18 18:49:56', '2026-11-18 18:50:58'),
(3, 1, 7, 'name', 'Er', 'Er01', 'pending', NULL, NULL, NULL, NULL, '2026-11-19 13:44:36', '2026-11-19 13:44:36'),
(4, 1, 7, 'name', 'Er', 'Er01', 'pending', NULL, NULL, NULL, NULL, '2026-11-19 13:53:55', '2026-11-19 13:53:55');

-- --------------------------------------------------------

--
-- Table structure for table `support_password_change_requests`
--

CREATE TABLE `support_password_change_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_ticket_id` bigint(20) UNSIGNED DEFAULT NULL,
  `support_agent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `target_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(24) NOT NULL DEFAULT 'pending',
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_password_change_requests`
--

INSERT INTO `support_password_change_requests` (`id`, `support_ticket_id`, `support_agent_id`, `target_user_id`, `status`, `responded_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 7, 'completed', '2026-11-18 18:50:49', '2026-11-18 18:49:03', '2026-11-18 18:50:49'),
(2, 1, 1, 7, 'pending', NULL, '2026-11-19 13:42:55', '2026-11-19 13:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `support_review_pins`
--

CREATE TABLE `support_review_pins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_ticket_id` bigint(20) UNSIGNED NOT NULL,
  `activity_log_id` bigint(20) UNSIGNED NOT NULL,
  `reviewer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject` varchar(140) NOT NULL,
  `category` varchar(40) NOT NULL DEFAULT 'account',
  `message` text NOT NULL,
  `status` varchar(24) NOT NULL DEFAULT 'open',
  `claimed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `claimed_at` timestamp NULL DEFAULT NULL,
  `support_reply` text DEFAULT NULL,
  `replied_by` bigint(20) UNSIGNED DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `user_id`, `subject`, `category`, `message`, `status`, `claimed_by`, `claimed_at`, `support_reply`, `replied_by`, `replied_at`, `created_at`, `updated_at`) VALUES
(1, 7, 'miss-typed password', 'account', 'Hello i accidentally mistyped my password can request to change it', 'in_progress', 1, '2026-12-01 20:32:31', NULL, NULL, NULL, '2026-11-15 10:54:32', '2026-12-01 20:32:31');

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_messages`
--

CREATE TABLE `support_ticket_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_ticket_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_ticket_messages`
--

INSERT INTO `support_ticket_messages` (`id`, `support_ticket_id`, `user_id`, `message`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'Hello i accidentally mistyped my password can request to change it', '2026-11-15 10:54:32', '2026-11-15 10:54:32'),
(2, 1, 1, 'I reviewed your request and suggested changing your Name. Please review and accept or decline this proposal in Account settings. No change is made unless you accept it and a superadmin approves it.', '2026-11-18 17:16:55', '2026-11-18 17:16:55'),
(3, 1, 1, 'After reviewing your request, I recommend that you change your password. Open Account settings to choose and set a new password yourself. Support cannot see or choose your password.', '2026-11-18 18:49:03', '2026-11-18 18:49:03'),
(4, 1, 1, 'I reviewed your request and suggested changing your Email. Please review and accept or decline this proposal in Account settings. No change is made unless you accept it and a superadmin approves it.', '2026-11-18 18:49:56', '2026-11-18 18:49:56'),
(5, 1, 7, 'The account holder chose and set a new password in Account settings. The password itself is private and is not included in this conversation.', '2026-11-18 18:50:49', '2026-11-18 18:50:49'),
(6, 1, 1, 'After reviewing your request, I recommend that you change your password. Open Account settings to choose and set a new password yourself. Support cannot see or choose your password.', '2026-11-19 13:42:55', '2026-11-19 13:42:55'),
(7, 1, 1, 'I reviewed your request and suggested changing your Name. Please review and accept or decline this proposal in Account settings. No change is made unless you accept it and a superadmin approves it.', '2026-11-19 13:44:36', '2026-11-19 13:44:36'),
(8, 1, 1, 'I reviewed your request and suggested changing your Name. Please review and accept or decline this proposal in Account settings. No change is made unless you accept it and an admin approves it.', '2026-11-19 13:53:55', '2026-11-19 13:53:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `location` varchar(160) DEFAULT NULL,
  `location_tracking_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `email_two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_support_agent` tinyint(1) NOT NULL DEFAULT 0,
  `is_work_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_superadmin` tinyint(1) NOT NULL DEFAULT 0,
  `credit_balance` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `location`, `location_tracking_enabled`, `email_verified_at`, `email_two_factor_enabled`, `password`, `remember_token`, `created_at`, `updated_at`, `is_admin`, `is_support_agent`, `is_work_admin`, `is_superadmin`, `credit_balance`) VALUES
(1, 'Ensar', 'enserramani@gmail.com', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$CMQqKDcaeobaAoy3k3.HvuIgTKZH2E0g26DHJGkDIIh4jpBHr54Uq', NULL, '2026-10-29 09:43:01', '2026-12-01 20:31:09', 1, 0, 0, 1, 1020),
(2, 'Ensar', 'ensar@gmail.com', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$Ew97qnGE4WjYda9tzYi54.Ku0kCSV07c0lg9I3QmxKYJcUhWCM89K', NULL, '2026-10-29 10:05:56', '2026-11-14 18:59:30', 0, 0, 0, 0, 0),
(3, 'Arta Krasniqi', 'arta.krasniqi@fixmyblock.test', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$k.J1mI2gwpJ1884oLYARV.3HX8P1p1e6weLEzTWoo7yVuN0NFB3QW', NULL, '2026-10-29 10:47:24', '2026-11-19 14:14:18', 0, 0, 0, 0, 0),
(4, 'Luan Berisha', 'luan.berisha@fixmyblock.test', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$QxYVk7.L85NpWA0x9dEeo.2f6KIx8Ao8r5tdelZ8Zs31PUoYqhqfC', NULL, '2026-10-29 10:47:24', '2026-10-29 10:47:24', 0, 0, 0, 0, 0),
(5, 'Elira Gashi', 'elira.gashi@fixmyblock.test', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$2F9zMHGxvRRm4YZQ38OIa.8FVTjh7KiyJf0hwA5RxusNF6DdYxhKy', NULL, '2026-10-29 10:47:25', '2026-10-29 10:47:25', 0, 0, 0, 0, 0),
(6, 'Blerim Hoxha', 'blerim.hoxha@fixmyblock.test', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$W4MI0yf5x9GS/VOvaDnIvuj8BUsfJ2d6jP6T3.SFlBL/9aJ4aLOrq', NULL, '2026-10-29 10:47:25', '2026-10-29 10:47:25', 0, 0, 0, 0, 0),
(7, 'Er', 'er@gmail.com', NULL, 1, '2026-11-19 11:50:12', 0, '$2y$12$KoO..A.RUv3u6NzDHBtI1eoCBhc7nZD3m8wtNMYzX4aVEG/7HC8FG', 'XMAHdKeQSXn3B3kGJKEi58LwpPe2tkNaOYY8kIjCNxgYZnxzQNGeBuGA7DU1', '2026-11-14 20:18:32', '2026-11-18 18:50:49', 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `work_status_updates`
--

CREATE TABLE `work_status_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `submitted_by` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(24) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `review_status` varchar(24) NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_note` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_actor_user_id_foreign` (`actor_user_id`),
  ADD KEY `activity_logs_subject_type_subject_id_created_at_index` (`subject_type`,`subject_id`,`created_at`),
  ADD KEY `activity_logs_event_index` (`event`),
  ADD KEY `activity_logs_subject_type_index` (`subject_type`),
  ADD KEY `activity_logs_subject_id_index` (`subject_id`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `credit_source_once` (`source_type`,`source_id`,`user_id`),
  ADD KEY `credit_transactions_user_id_created_at_index` (`user_id`,`created_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_user_id_foreign` (`user_id`),
  ADD KEY `reports_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `reports_review_status_index` (`review_status`);

--
-- Indexes for table `report_status_histories`
--
ALTER TABLE `report_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_status_histories_report_id_created_at_index` (`report_id`,`created_at`),
  ADD KEY `report_status_histories_created_at_index` (`created_at`);

--
-- Indexes for table `resolution_claims`
--
ALTER TABLE `resolution_claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resolution_claims_user_id_foreign` (`user_id`),
  ADD KEY `resolution_claims_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `resolution_claims_report_id_user_id_status_index` (`report_id`,`user_id`,`status`),
  ADD KEY `resolution_claims_status_index` (`status`);

--
-- Indexes for table `shop_items`
--
ALTER TABLE `shop_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop_orders`
--
ALTER TABLE `shop_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_orders_user_id_foreign` (`user_id`),
  ADD KEY `shop_orders_shop_item_id_foreign` (`shop_item_id`),
  ADD KEY `shop_orders_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `shop_orders_status_index` (`status`);

--
-- Indexes for table `support_change_requests`
--
ALTER TABLE `support_change_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_change_requests_support_agent_id_foreign` (`support_agent_id`),
  ADD KEY `support_change_requests_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `support_change_requests_target_user_id_status_created_at_index` (`target_user_id`,`status`,`created_at`),
  ADD KEY `support_change_requests_status_index` (`status`);

--
-- Indexes for table `support_password_change_requests`
--
ALTER TABLE `support_password_change_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_password_change_requests_support_ticket_id_foreign` (`support_ticket_id`),
  ADD KEY `support_password_change_requests_support_agent_id_foreign` (`support_agent_id`),
  ADD KEY `support_password_change_requests_target_user_id_status_index` (`target_user_id`,`status`),
  ADD KEY `support_password_change_requests_status_index` (`status`);

--
-- Indexes for table `support_review_pins`
--
ALTER TABLE `support_review_pins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `support_review_pin_unique` (`support_ticket_id`,`activity_log_id`,`reviewer_id`),
  ADD KEY `support_review_pins_activity_log_id_foreign` (`activity_log_id`),
  ADD KEY `support_review_pins_reviewer_id_foreign` (`reviewer_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_tickets_replied_by_foreign` (`replied_by`),
  ADD KEY `support_tickets_status_created_at_index` (`status`,`created_at`),
  ADD KEY `support_tickets_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `support_tickets_status_index` (`status`),
  ADD KEY `support_tickets_claimed_by_foreign` (`claimed_by`);

--
-- Indexes for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_ticket_messages_user_id_foreign` (`user_id`),
  ADD KEY `support_ticket_messages_support_ticket_id_created_at_index` (`support_ticket_id`,`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `work_status_updates`
--
ALTER TABLE `work_status_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `work_status_updates_submitted_by_foreign` (`submitted_by`),
  ADD KEY `work_status_updates_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `work_status_updates_report_id_review_status_created_at_index` (`report_id`,`review_status`,`created_at`),
  ADD KEY `work_status_updates_review_status_index` (`review_status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `report_status_histories`
--
ALTER TABLE `report_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `resolution_claims`
--
ALTER TABLE `resolution_claims`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shop_items`
--
ALTER TABLE `shop_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shop_orders`
--
ALTER TABLE `shop_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `support_change_requests`
--
ALTER TABLE `support_change_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `support_password_change_requests`
--
ALTER TABLE `support_password_change_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `support_review_pins`
--
ALTER TABLE `support_review_pins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `work_status_updates`
--
ALTER TABLE `work_status_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  ADD CONSTRAINT `credit_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `report_status_histories`
--
ALTER TABLE `report_status_histories`
  ADD CONSTRAINT `report_status_histories_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resolution_claims`
--
ALTER TABLE `resolution_claims`
  ADD CONSTRAINT `resolution_claims_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `resolution_claims_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `resolution_claims_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shop_orders`
--
ALTER TABLE `shop_orders`
  ADD CONSTRAINT `shop_orders_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `shop_orders_shop_item_id_foreign` FOREIGN KEY (`shop_item_id`) REFERENCES `shop_items` (`id`),
  ADD CONSTRAINT `shop_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_change_requests`
--
ALTER TABLE `support_change_requests`
  ADD CONSTRAINT `support_change_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_change_requests_support_agent_id_foreign` FOREIGN KEY (`support_agent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_change_requests_target_user_id_foreign` FOREIGN KEY (`target_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_password_change_requests`
--
ALTER TABLE `support_password_change_requests`
  ADD CONSTRAINT `support_password_change_requests_support_agent_id_foreign` FOREIGN KEY (`support_agent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_password_change_requests_support_ticket_id_foreign` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_password_change_requests_target_user_id_foreign` FOREIGN KEY (`target_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_review_pins`
--
ALTER TABLE `support_review_pins`
  ADD CONSTRAINT `support_review_pins_activity_log_id_foreign` FOREIGN KEY (`activity_log_id`) REFERENCES `activity_logs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_review_pins_reviewer_id_foreign` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_review_pins_support_ticket_id_foreign` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_claimed_by_foreign` FOREIGN KEY (`claimed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_tickets_replied_by_foreign` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  ADD CONSTRAINT `support_ticket_messages_support_ticket_id_foreign` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `work_status_updates`
--
ALTER TABLE `work_status_updates`
  ADD CONSTRAINT `work_status_updates_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `work_status_updates_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `work_status_updates_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
