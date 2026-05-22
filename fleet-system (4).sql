-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 09 فبراير 2026 الساعة 21:18
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fleet-system`
--

-- --------------------------------------------------------

--
-- بنية الجدول `car_washes`
--

CREATE TABLE `car_washes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `type` enum('manual','automatic','internal','external') NOT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `car_washes`
--

INSERT INTO `car_washes` (`id`, `vehicle_id`, `date`, `type`, `cost`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-29', 'manual', 25.00, 'غسيل يدوي', NULL, NULL),
(3, 3, '2026-01-22', 'internal', 20.00, 'تنظيف داخلي', NULL, '2026-02-02 15:37:39'),
(4, 1, '2025-12-09', 'manual', 25.00, 'غسيل يدوي', '2026-02-02 11:32:40', '2026-02-02 15:36:34'),
(5, 1, '2026-01-23', 'manual', 25.00, 'غسيل يدوي', '2026-02-02 11:32:42', '2026-02-02 15:37:26'),
(6, 1, '2026-02-04', 'manual', 25.00, 'غسيل يدوي', '2026-02-02 11:32:44', '2026-02-04 05:09:19'),
(12, 1, '2026-02-02', 'manual', 20.00, NULL, '2026-02-02 15:46:18', '2026-02-02 15:46:39');

-- --------------------------------------------------------

--
-- بنية الجدول `cost_centers`
--

CREATE TABLE `cost_centers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `cost_centers`
--

INSERT INTO `cost_centers` (`id`, `name`, `code`, `description`, `created_at`, `updated_at`) VALUES
(1, 'الإدارة العامة', 'CC001', 'General Management', NULL, NULL),
(2, 'الصيانة', 'CC002', 'Maintenance Dept', NULL, NULL),
(3, 'التشغيل', 'CC003', 'Operations Dept', NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `driver_image` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `status` enum('active','suspended','resigned') NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `id_number` varchar(255) DEFAULT NULL,
  `id_expiry_date` date DEFAULT NULL,
  `license_number` varchar(255) DEFAULT NULL,
  `license_expiry_date` date DEFAULT NULL,
  `operation_card_expiry` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `driver_image`, `phone`, `nationality`, `birth_date`, `join_date`, `status`, `notes`, `id_number`, `id_expiry_date`, `license_number`, `license_expiry_date`, `operation_card_expiry`, `created_at`, `updated_at`) VALUES
(1, 'محمد علي بدوي', '1770102559.png', '0500000001', 'مصري', '1987-01-10', '2025-01-01', 'active', NULL, '46498987', '2027-01-01', 'DR005684', '2026-05-01', '2026-05-04', NULL, '2026-02-05 04:14:56'),
(2, 'شابير احمد هاماي', '1770102698.png', '0500000002', 'اندونيسي', '1993-01-13', '2020-01-01', 'active', NULL, '78798778777', '2027-01-01', 'DR002986', '2027-01-01', '2026-02-12', NULL, '2026-02-05 04:15:19'),
(3, 'سعيد سالم جعفر', '1770102813.png', '0500000003', 'سوداني', NULL, '2025-01-01', 'active', NULL, '44545756435', '2026-03-11', 'DR003125', '2026-03-01', '2026-02-04', NULL, '2026-02-05 04:15:32'),
(4, 'خالد يوسف', '1770103141.png', '0500000004', 'ارتري', '1985-01-03', NULL, 'active', NULL, '46787587875', '2026-03-03', 'DR004265', '2026-02-28', '2026-03-05', NULL, '2026-02-05 04:15:44'),
(5, 'محمد سمير', '1770103199.png', '0558559723', 'مصري', '1993-01-03', '2024-01-01', 'active', NULL, '4545645654', '2026-05-03', 'HG009874', '2031-01-28', '2025-10-05', '2026-01-29 11:38:17', '2026-02-05 04:15:59'),
(6, 'خالد احمد طه', '1770102354.png', '0558559723', 'هندي', '1995-01-03', '2024-01-01', 'active', NULL, '465456455', '2026-07-10', 'DF0055454', '2025-12-28', '2025-10-05', '2026-02-03 04:05:54', '2026-02-05 04:16:25'),
(8, 'عصام جمال', '1770219037.png', '0500000001', 'مصري', '1987-01-10', '2025-01-01', 'active', NULL, '464564545', '2027-01-01', 'DR045555', '2026-05-01', '2026-05-04', '2026-02-04 12:30:37', '2026-02-04 12:30:37');

-- --------------------------------------------------------

--
-- بنية الجدول `failed_jobs`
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
-- بنية الجدول `maintenances`
--

CREATE TABLE `maintenances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('open','in_progress','closed') NOT NULL DEFAULT 'open',
  `type` enum('scheduled','emergency','internal','external') NOT NULL DEFAULT 'internal',
  `problem_description` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `work_done` text DEFAULT NULL,
  `labor_cost` decimal(10,2) DEFAULT NULL,
  `external_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `spare_parts_cost` decimal(10,2) DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `requested_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `maintenances`
--

INSERT INTO `maintenances` (`id`, `vehicle_id`, `status`, `type`, `problem_description`, `diagnosis`, `work_done`, `labor_cost`, `external_cost`, `spare_parts_cost`, `total_cost`, `requested_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'closed', 'external', 'صوت في المحرك لابلابلاب', NULL, NULL, 200.00, 0.00, 75.00, 275.00, '2026-01-29 13:08:32', NULL, NULL, '2026-01-30 16:06:18'),
(4, 1, 'open', 'external', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, '2026-01-22 16:51:00', NULL, '2026-01-29 10:52:07', '2026-02-09 10:56:04'),
(5, 1, 'closed', 'external', 'يلبي', NULL, NULL, 50.00, 0.00, 25.00, 75.00, '2026-01-29 17:19:00', '2026-02-09 13:54:29', '2026-01-29 11:19:42', '2026-02-09 10:54:29'),
(6, 1, 'in_progress', 'external', 'و زوةوزة', NULL, NULL, 0.00, 0.00, 0.00, 0.00, '2026-01-29 21:31:00', NULL, '2026-01-29 15:31:44', '2026-01-29 15:31:44'),
(7, 1, 'closed', 'internal', NULL, NULL, NULL, 0.00, 0.00, 50.00, 50.00, '2026-01-30 20:48:00', '2026-02-09 13:27:26', '2026-01-30 14:48:13', '2026-02-09 10:27:26'),
(8, 1, 'closed', 'internal', NULL, NULL, NULL, 0.00, 0.00, 90.00, 90.00, '2026-01-30 20:58:00', '2026-02-09 13:27:12', '2026-01-30 14:59:00', '2026-02-09 10:27:12'),
(9, 3, 'closed', 'external', NULL, NULL, NULL, 500.00, 0.00, 0.00, 0.00, '2026-01-30 22:15:00', NULL, '2026-01-30 16:15:36', '2026-01-30 16:15:36'),
(10, 3, 'open', 'external', NULL, NULL, NULL, 5655.00, 0.00, 0.00, 5655.00, '2026-01-30 22:35:00', NULL, '2026-01-30 16:43:19', '2026-01-30 17:39:13'),
(11, 2, 'closed', 'external', NULL, NULL, NULL, 455.00, 0.00, 37.00, 492.00, NULL, NULL, '2026-01-30 16:58:20', '2026-01-30 16:58:20'),
(12, 2, 'open', 'external', 'متنتمنتنتالاتلا', NULL, NULL, 52.00, 0.00, 0.00, 52.00, '2026-01-30 23:46:00', NULL, '2026-01-30 17:48:12', '2026-01-30 17:48:12'),
(13, 1, 'closed', 'external', 'زوظزوزظو', NULL, NULL, 5000.00, 0.00, 135.00, 5135.00, '2026-01-30 23:50:00', '2026-01-30 20:58:17', '2026-01-30 17:54:14', '2026-01-30 18:05:03'),
(14, 2, 'closed', 'internal', 'الاتلالاتلا', NULL, NULL, 0.00, 0.00, 180.00, 180.00, '2026-01-31 10:51:00', '2026-01-31 07:52:36', '2026-01-31 04:51:51', '2026-01-31 04:54:35'),
(15, 2, 'closed', 'external', 'ةىةوىةىت', NULL, NULL, 50.00, 0.00, 300.00, 350.00, '2026-02-09 16:07:00', NULL, '2026-01-31 04:55:46', '2026-02-09 10:07:32'),
(16, 1, 'closed', 'internal', 'غيار مكينة', NULL, NULL, 0.00, 0.00, 25040.00, 25040.00, '2026-01-31 12:51:00', '2026-02-04 14:17:32', '2026-01-31 06:51:25', '2026-02-04 11:17:32'),
(17, 1, 'closed', 'internal', 'عمرة ماكينة', NULL, NULL, 0.00, 0.00, 20460.00, 20460.00, '2026-01-31 13:13:00', '2026-02-04 14:17:24', '2026-01-31 07:13:43', '2026-02-04 11:17:24'),
(18, 2, 'closed', 'internal', NULL, NULL, NULL, 0.00, 0.00, 40.00, 40.00, '2026-02-02 09:47:00', '2026-02-04 14:17:16', '2026-02-02 03:47:16', '2026-02-04 11:17:16'),
(19, 1, 'closed', 'internal', NULL, NULL, NULL, 0.00, 0.00, 125.00, 125.00, '2026-02-02 23:08:00', '2026-02-02 20:09:53', '2026-02-02 17:09:27', '2026-02-02 17:09:53'),
(20, 1, 'closed', 'internal', 'ddhdvhvjhjvhjkhjk m tyr', NULL, NULL, 0.00, 0.00, 290.00, 290.00, '2026-02-03 10:38:00', '2026-02-03 07:40:44', '2026-02-03 04:38:34', '2026-02-03 04:40:44'),
(21, 2, 'closed', 'internal', 'اتناا ان تاتنا تناتاتناتاتات', NULL, NULL, 0.00, 0.00, 80.00, 80.00, '2026-02-04 09:08:00', '2026-02-04 06:10:30', '2026-02-04 03:08:37', '2026-02-04 03:10:30'),
(22, 1, 'closed', 'internal', NULL, NULL, NULL, 0.00, 0.00, 4080.00, 4080.00, '2026-02-04 10:39:00', '2026-02-04 07:41:46', '2026-02-04 04:40:11', '2026-02-04 04:41:46'),
(23, 4, 'closed', 'internal', 'غغهعغهعغهعغعهغ', NULL, NULL, 0.00, 0.00, 8000.00, 8000.00, '2026-02-04 10:50:00', '2026-02-04 14:16:50', '2026-02-04 04:50:45', '2026-02-09 08:06:12'),
(24, 2, 'in_progress', 'internal', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, '2026-02-05 09:31:00', '2026-02-09 12:28:33', '2026-02-05 03:31:47', '2026-02-09 10:56:16'),
(25, 1, 'closed', 'internal', 'تابابلغلتنتانا', NULL, NULL, 0.00, 0.00, 50.00, 50.00, '2026-02-06 21:58:00', '2026-02-06 19:02:11', '2026-02-06 15:59:40', '2026-02-09 08:06:00'),
(26, 2, 'closed', 'external', 'هخهعهعهخعهعه', NULL, NULL, NULL, 0.00, 0.00, 0.00, '2026-02-09 13:42:00', '2026-02-09 11:04:42', '2026-02-09 07:42:24', '2026-02-09 09:23:11'),
(27, 4, 'closed', 'external', 'هع نت لنت', NULL, NULL, 50.00, 0.00, 37.00, 87.00, '2026-02-09 15:07:00', '2026-02-09 12:24:18', '2026-02-09 09:08:01', '2026-02-09 09:24:18'),
(28, 2, 'closed', 'external', 'hfghfhgf', NULL, NULL, 50.00, 0.00, 37.00, 87.00, '2026-02-09 16:28:00', '2026-02-09 13:29:39', '2026-02-09 10:28:27', '2026-02-09 10:29:39'),
(29, 2, 'closed', 'external', 'ختمتتت', NULL, NULL, NULL, 0.00, 35.00, 35.00, '2026-02-09 16:59:00', '2026-02-09 13:59:47', '2026-02-09 10:59:39', '2026-02-09 10:59:47');

-- --------------------------------------------------------

--
-- بنية الجدول `maintenance_attachments`
--

CREATE TABLE `maintenance_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `maintenance_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `maintenance_attachments`
--

INSERT INTO `maintenance_attachments` (`id`, `maintenance_id`, `file_path`, `file_name`, `file_type`, `created_at`, `updated_at`) VALUES
(1, 1, 'uploads/1769795012_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1769795012_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-01-30 14:43:32', '2026-01-30 14:43:32'),
(2, 1, 'uploads/1769799978_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1769799978_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-01-30 16:06:18', '2026-01-30 16:06:18'),
(3, 10, 'uploads/1769802199_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1769802199_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-01-30 16:43:19', '2026-01-30 16:43:19'),
(4, 11, 'uploads/1769803100_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1769803100_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-01-30 16:58:20', '2026-01-30 16:58:20'),
(5, 13, 'uploads/1769806697_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1769806697_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-01-30 17:58:17', '2026-01-30 17:58:17'),
(6, 17, 'uploads/1769854423_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1769854423_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-01-31 07:13:43', '2026-01-31 07:13:43'),
(7, 20, 'uploads/1770104431_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1770104431_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-02-03 04:40:31', '2026-02-03 04:40:31'),
(8, 21, 'uploads/1770185423_1769787760_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1770185423_1769787760_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-02-04 03:10:23', '2026-02-04 03:10:23'),
(9, 22, 'uploads/1770190906_1770185423_1769787760_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1770190906_1770185423_1769787760_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-02-04 04:41:46', '2026-02-04 04:41:46'),
(10, 23, 'uploads/1770191445_1770190906_1770185423_1769787760_4564 & مدارس غراس GHERAS SCHOOLS.pdf', '1770191445_1770190906_1770185423_1769787760_4564 & مدارس غراس GHERAS SCHOOLS.pdf', NULL, '2026-02-04 04:50:45', '2026-02-04 04:50:45'),
(11, 25, 'uploads/1770404517_robots.txt', '1770404517_robots.txt', NULL, '2026-02-06 16:01:57', '2026-02-06 16:01:57'),
(12, 27, 'uploads/1770638881_robots.txt', '1770638881_robots.txt', NULL, '2026-02-09 09:08:01', '2026-02-09 09:08:01'),
(13, 28, 'uploads/1770643707_robots.txt', '1770643707_robots.txt', NULL, '2026-02-09 10:28:27', '2026-02-09 10:28:27'),
(14, 24, 'uploads/1770645387_robots.txt', '1770645387_robots.txt', NULL, '2026-02-09 10:56:27', '2026-02-09 10:56:27'),
(15, 29, 'uploads/1770645579_robots.txt', '1770645579_robots.txt', NULL, '2026-02-09 10:59:39', '2026-02-09 10:59:39');

-- --------------------------------------------------------

--
-- بنية الجدول `maintenance_spare_parts`
--

CREATE TABLE `maintenance_spare_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `maintenance_id` bigint(20) UNSIGNED NOT NULL,
  `spare_part_id` bigint(20) UNSIGNED DEFAULT NULL,
  `external_name` varchar(255) DEFAULT NULL,
  `quantity_used` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `source_type` enum('stock','external') NOT NULL DEFAULT 'stock',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `maintenance_spare_parts`
--

INSERT INTO `maintenance_spare_parts` (`id`, `maintenance_id`, `spare_part_id`, `external_name`, `quantity_used`, `unit_price`, `total_price`, `source_type`, `created_at`, `updated_at`) VALUES
(4, 1, 1, NULL, 2, 25.00, 50.00, 'stock', '2026-01-30 16:06:18', '2026-01-30 16:06:18'),
(5, 1, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-01-30 16:06:18', '2026-01-30 16:06:18'),
(9, 9, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-01-30 16:15:36', '2026-01-30 16:15:36'),
(10, 11, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-01-30 16:58:20', '2026-01-30 16:58:20'),
(11, 11, NULL, 'من', 1, 12.00, 12.00, 'external', '2026-01-30 16:58:20', '2026-01-30 16:58:20'),
(16, 13, 2, NULL, 2, 40.00, 80.00, 'stock', '2026-01-30 18:05:03', '2026-01-30 18:05:03'),
(17, 13, NULL, 'تاتا', 1, 55.00, 55.00, 'external', '2026-01-30 18:05:03', '2026-01-30 18:05:03'),
(35, 19, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-02-02 17:09:53', '2026-02-02 17:09:53'),
(36, 19, NULL, 'jhjjhj', 2, 50.00, 100.00, 'external', '2026-02-02 17:09:53', '2026-02-02 17:09:53'),
(39, 20, 4, NULL, 4, 60.00, 240.00, 'stock', '2026-02-03 04:40:44', '2026-02-03 04:40:44'),
(40, 20, NULL, 'لباد مكنة', 1, 50.00, 50.00, 'external', '2026-02-03 04:40:44', '2026-02-03 04:40:44'),
(43, 21, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-04 03:10:30', '2026-02-04 03:10:30'),
(44, 21, NULL, 'بلي عجل', 4, 10.00, 40.00, 'external', '2026-02-04 03:10:30', '2026-02-04 03:10:30'),
(45, 22, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-04 04:41:46', '2026-02-04 04:41:46'),
(46, 22, NULL, 'بلي عجل', 4, 1010.00, 4040.00, 'external', '2026-02-04 04:41:46', '2026-02-04 04:41:46'),
(50, 18, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-04 11:17:16', '2026-02-04 11:17:16'),
(51, 17, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-04 11:17:24', '2026-02-04 11:17:24'),
(52, 17, 3, NULL, 1, 20.00, 20.00, 'stock', '2026-02-04 11:17:24', '2026-02-04 11:17:24'),
(53, 17, NULL, 'بساتم', 4, 100.00, 400.00, 'external', '2026-02-04 11:17:24', '2026-02-04 11:17:24'),
(54, 17, NULL, 'شنبر', 1, 20000.00, 20000.00, 'external', '2026-02-04 11:17:24', '2026-02-04 11:17:24'),
(55, 16, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-04 11:17:32', '2026-02-04 11:17:32'),
(56, 16, NULL, 'ماكينة', 1, 25000.00, 25000.00, 'external', '2026-02-04 11:17:32', '2026-02-04 11:17:32'),
(63, 25, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-09 08:06:00', '2026-02-09 08:06:00'),
(64, 25, NULL, 'لمبة', 1, 10.00, 10.00, 'external', '2026-02-09 08:06:00', '2026-02-09 08:06:00'),
(65, 23, NULL, 'قير', 1, 8000.00, 8000.00, 'external', '2026-02-09 08:06:12', '2026-02-09 08:06:12'),
(74, 27, NULL, 'بلي عجل', 1, 12.00, 12.00, 'external', '2026-02-09 09:24:18', '2026-02-09 09:24:18'),
(75, 27, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-02-09 09:24:18', '2026-02-09 09:24:18'),
(80, 15, 2, NULL, 5, 40.00, 200.00, 'stock', '2026-02-09 10:11:32', '2026-02-09 10:11:32'),
(81, 15, NULL, 'تاتا', 5, 20.00, 100.00, 'external', '2026-02-09 10:11:32', '2026-02-09 10:11:32'),
(82, 14, NULL, 'فرامل', 2, 50.00, 100.00, 'external', '2026-02-09 10:12:02', '2026-02-09 10:12:02'),
(83, 14, 2, NULL, 2, 40.00, 80.00, 'stock', '2026-02-09 10:12:02', '2026-02-09 10:12:02'),
(84, 8, 1, NULL, 2, 25.00, 50.00, 'stock', '2026-02-09 10:27:12', '2026-02-09 10:27:12'),
(85, 8, 2, NULL, 1, 40.00, 40.00, 'stock', '2026-02-09 10:27:12', '2026-02-09 10:27:12'),
(86, 7, 1, NULL, 2, 25.00, 50.00, 'stock', '2026-02-09 10:27:26', '2026-02-09 10:27:26'),
(89, 28, NULL, 'بلي عجل', 1, 12.00, 12.00, 'external', '2026-02-09 10:29:39', '2026-02-09 10:29:39'),
(90, 28, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-02-09 10:29:39', '2026-02-09 10:29:39'),
(91, 5, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-02-09 10:54:29', '2026-02-09 10:54:29'),
(94, 29, 1, NULL, 1, 25.00, 25.00, 'stock', '2026-02-09 10:59:47', '2026-02-09 10:59:47'),
(95, 29, NULL, 'بلي عجل', 1, 10.00, 10.00, 'external', '2026-02-09 10:59:47', '2026-02-09 10:59:47');

-- --------------------------------------------------------

--
-- بنية الجدول `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_29_080016_create_maintenance_attachments_table', 1),
(6, '2026_01_29_080120_create_cost_centers_table', 1),
(7, '2026_01_29_080120_create_drivers_table', 1),
(8, '2026_01_29_080121_create_maintenance_spare_parts_table', 1),
(9, '2026_01_29_080121_create_maintenance_table', 1),
(10, '2026_01_29_080121_create_spare_parts_table', 1),
(11, '2026_01_29_080121_create_vehicles_table', 1),
(12, '2026_01_29_080122_create_car_washes_table', 1),
(13, '2026_01_29_080122_create_oil_changes_table', 1),
(14, '2026_01_29_111139_add_foreign_keys_to_all_tables', 1),
(15, '2026_01_30_204826_make_labor_cost_nullable', 2),
(16, '2026_01_30_181348_update_source_type_and_add_labor_cost', 3),
(17, '2026_01_30_192450_update_source_type_in_maintenance_spare_parts', 3),
(18, '2026_01_30_203435_make_maintenance_fields_nullable', 3),
(19, '2026_01_31_190857_create_oil_types_table', 3),
(20, '2026_01_31_190905_create_oil_stock_table', 3),
(21, '2026_01_31_191336_update_oil_changes_table', 3),
(22, '2026_02_01_061302_alter_cost_nullable_in_oil_changes_table', 4),
(23, '2026_02_01_061443_add_purchase_cost_to_oil_stocks_table', 5),
(24, '2026_02_01_114641_update_spare_parts_table', 6),
(25, '2026_02_01_121115_create_spare_part_categories_table', 7),
(26, 'update_cost_nullable_in_car_washes_table', 8),
(27, '2026_02_03_053304_add_extra_fields_to_drivers_table', 9),
(28, '2026_02_02_135901_create_washings_table', 10),
(29, '2026_02_03_065908_add_driver_extra_fields_to_drivers_table', 11),
(30, '2026_02_03_113745_add_id_expiry_date_to_drivers_table', 12),
(31, '2026_02_04_120457_rename_model_to_type_in_vehicles_table', 13),
(32, '2026_02_04_140843_add_operation_card_expiry_to_drivers_table', 14),
(33, '2026_02_04_155048_add_expected_change_date_to_oil_changes_table', 15),
(34, '2026_02_05_050703_add_branch_and_route_line_to_vehicles_table', 16),
(35, '2026_02_05_133148_add_role_to_users_table', 17),
(36, '2026_02_05_184821_add_total_cost_to_oil_stock_table', 18);

-- --------------------------------------------------------

--
-- بنية الجدول `oil_changes`
--

CREATE TABLE `oil_changes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `expected_change_date` date DEFAULT NULL,
  `mileage_at_change` int(11) NOT NULL,
  `oil_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `filter_changed` tinyint(1) NOT NULL DEFAULT 0,
  `oil_quantity_used` decimal(8,2) DEFAULT NULL,
  `unit` enum('liter','barrel') DEFAULT NULL,
  `oil_quantity_liters` decimal(8,2) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `oil_changes`
--

INSERT INTO `oil_changes` (`id`, `vehicle_id`, `date`, `expected_change_date`, `mileage_at_change`, `oil_type_id`, `filter_changed`, `oil_quantity_used`, `unit`, `oil_quantity_liters`, `cost`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-29', NULL, 150000, 1, 1, 4.00, 'liter', 4.00, 120.00, 'تغيير زيت مع فلتر', NULL, '2026-01-31 17:07:40'),
(2, 2, '2026-01-29', NULL, 180000, 1, 0, 4.00, 'liter', 4.00, 150.00, 'تغيير زيت فقط', NULL, '2026-01-31 17:08:06'),
(3, 1, '2026-01-31', NULL, 220000, 1, 0, 4.00, 'liter', 4.00, 150.00, NULL, '2026-01-31 17:07:12', '2026-01-31 17:07:12'),
(5, 3, '2026-02-01', NULL, 2300, 1, 1, 4.00, 'liter', 4.00, NULL, NULL, '2026-02-01 03:29:45', '2026-02-01 03:29:45'),
(6, 4, '2026-02-01', '2026-02-19', 250000, 1, 1, 4.00, 'liter', 4.00, NULL, NULL, '2026-02-01 03:31:14', '2026-02-09 11:04:32'),
(7, 2, '2026-02-01', '2026-02-10', 24555, 1, 0, 4.00, 'liter', 4.00, NULL, NULL, '2026-02-01 03:47:48', '2026-02-04 13:54:15'),
(8, 2, '2026-02-01', '2026-02-09', 400000, 1, 0, 4.00, 'liter', 4.00, NULL, NULL, '2026-02-01 04:15:15', '2026-02-04 13:53:54'),
(9, 4, '2025-12-01', '2026-03-04', 400, 1, 1, 4.00, 'liter', 4.00, NULL, NULL, '2026-02-01 06:59:03', '2026-02-04 13:53:31'),
(10, 3, '2025-10-01', '2026-02-04', 380, 1, 1, 6.00, 'liter', 6.00, NULL, NULL, '2026-02-01 06:59:57', '2026-02-04 13:52:11'),
(11, 1, '2026-03-04', '2026-02-17', 566444, 1, 1, 9.00, 'liter', 9.00, NULL, 'غسيل ماكينة', '2026-02-04 13:20:25', '2026-02-09 11:03:20'),
(12, 2, '2026-02-09', '2026-03-09', 56888, 1, 1, 9.00, 'liter', 9.00, NULL, 'تنتنت  تل ننن', '2026-02-09 11:11:27', '2026-02-09 11:36:16');

-- --------------------------------------------------------

--
-- بنية الجدول `oil_stock`
--

CREATE TABLE `oil_stock` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `oil_type_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_liters` int(11) NOT NULL,
  `purchase_cost` decimal(10,2) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `total_cost` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `oil_stock`
--

INSERT INTO `oil_stock` (`id`, `oil_type_id`, `quantity_liters`, `purchase_cost`, `source`, `notes`, `created_at`, `updated_at`, `total_cost`) VALUES
(8, 3, 150, 20000.00, 'شركة بترومين', NULL, '2026-02-01 03:48:25', '2026-02-07 01:35:07', 20000.00),
(9, 4, 30, 2000.00, 'شركة بترومين', NULL, '2026-02-01 04:04:32', '2026-02-07 01:35:07', 2000.00),
(10, 2, 250, 10000.00, 'شركة بترومين', NULL, '2026-02-01 04:10:32', '2026-02-07 01:35:07', 10000.00),
(11, 2, 250, 10000.00, 'شركة بترومين', NULL, '2026-02-01 04:10:52', '2026-02-07 01:35:07', 10000.00),
(12, 1, -4, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 8', '2026-02-01 04:15:15', '2026-02-07 01:36:48', 0.00),
(13, 1, -4, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 9', '2026-02-01 06:59:03', '2026-02-07 01:36:48', 0.00),
(14, 1, -6, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 10', '2026-02-01 06:59:57', '2026-02-07 01:36:48', 0.00),
(15, 2, 455, NULL, 'شركة بترومين', NULL, '2026-02-04 03:21:34', '2026-02-07 01:36:48', 0.00),
(16, 1, 800, 3000.00, 'شركة بترومين', NULL, '2026-02-04 04:56:40', '2026-02-07 01:36:35', 3000.00),
(17, 1, -9, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 11', '2026-02-04 13:20:25', '2026-02-07 01:36:48', 0.00),
(18, 1, -9, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 12', '2026-02-09 11:11:27', '2026-02-09 11:11:27', 0.00),
(19, 1, -565, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 13', '2026-02-09 11:27:00', '2026-02-09 11:27:00', 0.00),
(20, 1, 250, 10000.00, 'شركة بترومين', NULL, '2026-02-09 11:36:00', '2026-02-09 11:36:00', 0.00);

-- --------------------------------------------------------

--
-- بنية الجدول `oil_types`
--

CREATE TABLE `oil_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `liter_per_barrel` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `oil_types`
--

INSERT INTO `oil_types` (`id`, `name`, `liter_per_barrel`, `created_at`, `updated_at`) VALUES
(1, 'زيت بترومين (ديزل )', 150, '2026-01-31 16:52:01', '2026-02-01 02:54:59'),
(2, 'زيت بترومين (بنزين )', 180, '2026-01-31 17:04:50', '2026-02-01 02:55:15'),
(3, 'زيت قير', 100, '2026-01-31 17:05:10', '2026-02-01 03:05:13'),
(4, 'زريت فرامل', 100, '2026-01-31 17:05:27', '2026-02-01 03:05:17'),
(6, 'زيت قير1', 50, '2026-02-09 11:35:27', '2026-02-09 11:35:27');

-- --------------------------------------------------------

--
-- بنية الجدول `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `personal_access_tokens`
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
-- بنية الجدول `spare_parts`
--

CREATE TABLE `spare_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `part_number` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `min_quantity` int(11) NOT NULL DEFAULT 0,
  `total_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `location` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `spare_parts`
--

INSERT INTO `spare_parts` (`id`, `name`, `quantity`, `unit_price`, `created_at`, `updated_at`, `part_number`, `category_id`, `min_quantity`, `total_value`, `location`) VALUES
(1, 'مكابح كوستر', 32, 25.00, NULL, '2026-02-09 10:59:47', '584', 4, 18, 900.00, 'ِِA08'),
(2, 'صدام امامي', 49, 40.00, NULL, '2026-02-09 10:27:12', '564', 7, 30, 2000.00, 'ِِA09'),
(3, 'زيت محرك', 50, 20.00, NULL, '2026-02-05 09:28:09', '645', 9, 25, 1000.00, 'ِِA07'),
(4, 'بواجي', 16, 60.00, NULL, '2026-02-05 09:27:07', '5456', 5, 17, 960.00, 'ِِA06'),
(5, 'اتنا', 6, 67.00, '2026-01-29 11:37:09', '2026-02-05 09:03:38', '456', 4, 10, 402.00, 'ِِA04'),
(6, 'ايطارات  مقاس24', 60, 150.00, '2026-02-02 07:48:26', '2026-02-05 09:25:12', '1254', 3, 4, 9000.00, 'ِِA05'),
(7, 'مسمار عجل', 60, 10.00, '2026-02-09 08:08:36', '2026-02-09 11:02:02', '587', 11, 8, 600.00, 'ِِA11'),
(8, 'عجل حديد', 80, 350.00, '2026-02-09 11:01:04', '2026-02-09 11:02:23', '24', 3, 8, 28000.00, 'ِِA10');

-- --------------------------------------------------------

--
-- بنية الجدول `spare_part_categories`
--

CREATE TABLE `spare_part_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `spare_part_categories`
--

INSERT INTO `spare_part_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'مصافي ديزل', '2026-02-01 11:17:58', '2026-02-05 09:26:05'),
(3, 'ايطارات مقاس 24', '2026-02-01 14:17:56', '2026-02-01 14:17:56'),
(4, 'مكابح', '2026-02-01 14:18:16', '2026-02-01 14:18:16'),
(5, 'بواجي', '2026-02-03 04:47:47', '2026-02-05 09:26:21'),
(7, 'صدامات', '2026-02-05 09:26:29', '2026-02-05 09:26:29'),
(8, 'مرايات', '2026-02-05 09:26:36', '2026-02-05 09:26:36'),
(9, 'زيوت', '2026-02-05 09:27:31', '2026-02-05 09:27:31'),
(10, 'فلاتر', '2026-02-06 16:07:35', '2026-02-06 16:07:35'),
(11, 'اكسوار صيانة الكفرات', '2026-02-09 08:07:52', '2026-02-09 08:07:52');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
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
  `role` varchar(255) NOT NULL DEFAULT 'employee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin@fleet.com', NULL, '$2y$12$JwkroMrkQGElp3s7Q3qZmuPyZvhJpWTsRxIv4CX88SffMRwKSxGw6', 'VPWs7yj9BmpwLm84YuOSx1fUPluL28lFMPc5Qs9BGjZnBrZuNzT3jZoMj4tm', NULL, '2026-02-09 15:14:44', 'admin'),
(2, 'Manager', 'manager@fleet.com', NULL, '$2y$12$Vsxzk0xOuThO3TpHI5NA1eJuF/MtJP9RcOY1C4hnjanSjN0j6X/rO', NULL, NULL, '2026-02-05 13:55:39', 'supervisor'),
(5, 'محمد سمير', 'biko@123', NULL, '$2y$12$VpEfo48QidlAVZn12tohaepFzBFU8KnzVkl44cKAxHM.HDnYGjoUi', 'RPEGPD9oqa5ilNfi5JP95Mfhqbl12jj6p6PWUNbypVp7NKpMfRUQblkT4Q5J', '2026-02-05 11:13:11', '2026-02-05 11:41:51', 'admin');

-- --------------------------------------------------------

--
-- بنية الجدول `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plate_number` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `year` year(4) DEFAULT NULL,
  `chassis_number` varchar(255) DEFAULT NULL,
  `license_number` varchar(255) DEFAULT NULL,
  `license_expiry_date` date DEFAULT NULL,
  `current_mileage` int(11) NOT NULL DEFAULT 0,
  `purchase_date` date DEFAULT NULL,
  `status` enum('active','inactive','sold') NOT NULL DEFAULT 'active',
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cost_center_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `operational_number` varchar(255) DEFAULT NULL,
  `periodic_inspection` date DEFAULT NULL,
  `insurance_expiry` date DEFAULT NULL,
  `operation_card_expiry` date DEFAULT NULL,
  `branch` varchar(255) DEFAULT NULL,
  `route_line` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `vehicles`
--

INSERT INTO `vehicles` (`id`, `plate_number`, `model`, `year`, `chassis_number`, `license_number`, `license_expiry_date`, `current_mileage`, `purchase_date`, `status`, `driver_id`, `cost_center_id`, `created_at`, `updated_at`, `operational_number`, `periodic_inspection`, `insurance_expiry`, `operation_card_expiry`, `branch`, `route_line`) VALUES
(1, 'ABC-1234', 'تايوتا كوستر', '2020', 'CHS001', 'LIC001', '2027-01-01', 150000, '2020-05-01', 'active', 1, 3, NULL, '2026-02-05 02:42:15', '20AB-20', '2026-05-04', '2026-02-04', '2026-04-10', 'النفل', 'حي  قرناطة'),
(2, 'XYZ-5678', 'Nissan Patrol', '2019', 'CHS002', 'LIC002', '2025-12-01', 180000, '2019-03-10', 'active', 2, 3, NULL, '2026-02-05 02:42:00', 'B-21', '2026-03-04', '2026-03-04', '2026-03-04', 'قرطبة', 'حي الخليج +النهضة'),
(3, 'KSA-9988', 'Hyundai Elantra', '2021', 'CHS003', 'LIC003', '2027-03-15', 90000, '2021-07-20', 'active', 3, 3, NULL, '2026-02-05 02:41:43', 'A-22', '2026-05-04', '2026-05-04', '2026-05-04', 'النفل', 'حي السلام'),
(4, 'ASW1234', 'Toyota Hilux', '2012', 'CHS001', 'LIC001', '2026-07-28', 150000, '2015-01-01', 'active', 5, 2, '2026-01-31 15:28:56', '2026-02-05 02:41:20', 'A-23', '2026-11-04', '2026-07-11', '2026-06-11', 'قرطبة', 'إشبيلة+الرمال'),
(6, 'DSA4545', 'تايوتا كوستر', '2020', 'CHGD464454545645', 'DF588854', '2026-04-05', 50000, '2024-01-05', 'active', 8, NULL, '2026-02-05 02:40:48', '2026-02-05 02:40:48', 'A-60', '2026-04-05', '2026-04-05', '2026-04-05', 'النفل', 'حي الملك فيصل');

-- --------------------------------------------------------

--
-- بنية الجدول `washings`
--

CREATE TABLE `washings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `car_washes`
--
ALTER TABLE `car_washes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_washes_vehicle_id_foreign` (`vehicle_id`);

--
-- Indexes for table `cost_centers`
--
ALTER TABLE `cost_centers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cost_centers_code_unique` (`code`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `maintenances`
--
ALTER TABLE `maintenances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenances_vehicle_id_foreign` (`vehicle_id`);

--
-- Indexes for table `maintenance_attachments`
--
ALTER TABLE `maintenance_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenance_attachments_maintenance_id_foreign` (`maintenance_id`);

--
-- Indexes for table `maintenance_spare_parts`
--
ALTER TABLE `maintenance_spare_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenance_spare_parts_maintenance_id_foreign` (`maintenance_id`),
  ADD KEY `maintenance_spare_parts_spare_part_id_foreign` (`spare_part_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oil_changes`
--
ALTER TABLE `oil_changes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oil_changes_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `oil_changes_oil_type_id_foreign` (`oil_type_id`);

--
-- Indexes for table `oil_stock`
--
ALTER TABLE `oil_stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oil_stock_oil_type_id_foreign` (`oil_type_id`);

--
-- Indexes for table `oil_types`
--
ALTER TABLE `oil_types`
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
-- Indexes for table `spare_parts`
--
ALTER TABLE `spare_parts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `spare_parts_part_number_unique` (`part_number`);

--
-- Indexes for table `spare_part_categories`
--
ALTER TABLE `spare_part_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`),
  ADD KEY `vehicles_driver_id_foreign` (`driver_id`),
  ADD KEY `vehicles_cost_center_id_foreign` (`cost_center_id`);

--
-- Indexes for table `washings`
--
ALTER TABLE `washings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `car_washes`
--
ALTER TABLE `car_washes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cost_centers`
--
ALTER TABLE `cost_centers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maintenances`
--
ALTER TABLE `maintenances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `maintenance_attachments`
--
ALTER TABLE `maintenance_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `maintenance_spare_parts`
--
ALTER TABLE `maintenance_spare_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `oil_changes`
--
ALTER TABLE `oil_changes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `oil_stock`
--
ALTER TABLE `oil_stock`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `oil_types`
--
ALTER TABLE `oil_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `spare_parts`
--
ALTER TABLE `spare_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `spare_part_categories`
--
ALTER TABLE `spare_part_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `washings`
--
ALTER TABLE `washings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `car_washes`
--
ALTER TABLE `car_washes`
  ADD CONSTRAINT `car_washes_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `maintenances`
--
ALTER TABLE `maintenances`
  ADD CONSTRAINT `maintenances_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `maintenance_attachments`
--
ALTER TABLE `maintenance_attachments`
  ADD CONSTRAINT `maintenance_attachments_maintenance_id_foreign` FOREIGN KEY (`maintenance_id`) REFERENCES `maintenances` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `maintenance_spare_parts`
--
ALTER TABLE `maintenance_spare_parts`
  ADD CONSTRAINT `maintenance_spare_parts_maintenance_id_foreign` FOREIGN KEY (`maintenance_id`) REFERENCES `maintenances` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `maintenance_spare_parts_spare_part_id_foreign` FOREIGN KEY (`spare_part_id`) REFERENCES `spare_parts` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `oil_changes`
--
ALTER TABLE `oil_changes`
  ADD CONSTRAINT `oil_changes_oil_type_id_foreign` FOREIGN KEY (`oil_type_id`) REFERENCES `oil_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oil_changes_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `oil_stock`
--
ALTER TABLE `oil_stock`
  ADD CONSTRAINT `oil_stock_oil_type_id_foreign` FOREIGN KEY (`oil_type_id`) REFERENCES `oil_types` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_cost_center_id_foreign` FOREIGN KEY (`cost_center_id`) REFERENCES `cost_centers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vehicles_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
