-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2026 at 12:58 PM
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
-- Database: `fleetsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `classroom_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','excused') NOT NULL DEFAULT 'present',
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `classroom_id`, `date`, `status`, `branch_id`, `notes`, `created_at`, `updated_at`) VALUES
(26, 92, NULL, '2026-05-13', 'excused', 1, NULL, '2026-05-13 11:14:11', '2026-05-13 11:14:11'),
(27, 98, NULL, '2026-05-13', 'present', 1, NULL, '2026-05-13 11:14:11', '2026-05-13 11:14:11'),
(28, 96, NULL, '2026-05-13', 'present', 1, NULL, '2026-05-13 11:14:11', '2026-05-13 11:14:11'),
(29, 89, NULL, '2026-05-13', 'excused', 1, NULL, '2026-05-13 11:14:11', '2026-05-13 11:14:20'),
(30, 94, NULL, '2026-05-13', 'present', 1, NULL, '2026-05-13 11:14:11', '2026-05-13 11:14:11'),
(31, 100, NULL, '2026-05-13', 'present', 2, NULL, '2026-05-13 11:47:28', '2026-05-13 11:47:28'),
(32, 99, NULL, '2026-05-13', 'present', 2, NULL, '2026-05-13 11:47:28', '2026-05-13 11:47:28'),
(33, 101, NULL, '2026-05-13', 'present', 2, NULL, '2026-05-13 11:47:28', '2026-05-13 11:47:28');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'قرطبة', NULL, NULL),
(2, 'النفل', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_washes`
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
-- Dumping data for table `car_washes`
--

INSERT INTO `car_washes` (`id`, `vehicle_id`, `date`, `type`, `cost`, `notes`, `created_at`, `updated_at`) VALUES
(14, 14, '2026-04-28', 'manual', 20.00, NULL, '2026-04-28 07:06:44', '2026-04-28 07:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `stage` varchar(255) NOT NULL,
  `grade` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classrooms`
--

INSERT INTO `classrooms` (`id`, `branch_id`, `name`, `stage`, `grade`, `created_at`, `updated_at`) VALUES
(1, 1, 'الروضة', 'KG', 'KG1', '2026-02-21 11:39:01', '2026-02-22 17:22:53'),
(2, 2, 'العلاء', 'ابتدائي', 'الأول', '2026-02-21 11:42:45', '2026-02-22 17:25:53'),
(3, 2, 'الهدي', 'ابتدائي', 'الثاني', '2026-02-21 11:42:57', '2026-02-22 17:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `cost_centers`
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
-- Dumping data for table `cost_centers`
--

INSERT INTO `cost_centers` (`id`, `name`, `code`, `description`, `created_at`, `updated_at`) VALUES
(1, 'الإدارة العامة', 'CC001', 'General Management', NULL, NULL),
(2, 'الصيانة', 'CC002', 'Maintenance Dept', NULL, NULL),
(3, 'التشغيل', 'CC003', 'Operations Dept', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL,
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `related_type` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `memo_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `title`, `type`, `related_id`, `related_type`, `file_path`, `notes`, `created_by`, `created_at`, `updated_at`, `memo_date`) VALUES
(1, 'Gemini_Generated_Image_e20bvke20bvke20b.png', 'vehicle', 1, NULL, 'documents/CcEFvB5r5dywGHXd0TTdgnY3N1AQJbQhYUagTKhu.png', NULL, 1, '2026-04-01 09:26:59', '2026-04-01 09:26:59', NULL),
(2, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.docx', 'vehicle', 1, NULL, 'documents/acHpRIMuKmssQ3eHgbgt1IuInJxE4VrvRCGMar2a.docx', NULL, 1, '2026-04-01 09:26:59', '2026-04-01 09:26:59', NULL),
(3, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 1, NULL, 'documents/bW050OiJR1Wp27Y5F6NJf2yVHXHZrfFkAD2XXhRB.pdf', NULL, 1, '2026-04-01 09:26:59', '2026-04-01 09:26:59', NULL),
(5, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 2, NULL, 'documents/xriP3TRcdjMvc6AdjZyI1ecpQ6roRnDIX9uZp4cJ.pdf', NULL, 1, '2026-04-01 09:35:14', '2026-04-01 09:35:14', NULL),
(6, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 3, NULL, 'documents/tTfkgn1lUNQeicwFKtEeM6DMNwKptaeFoKLFQHYS.pdf', NULL, 1, '2026-04-01 09:40:14', '2026-04-01 09:40:14', NULL),
(7, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 4, NULL, 'documents/DGoLRcGJIqms1Y7ZhD5nwGk2a0bYmmxbv0l3TNTM.pdf', NULL, 1, '2026-04-01 09:40:43', '2026-04-01 09:40:43', NULL),
(8, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 6, NULL, 'documents/SrszeVNtA5xbM8WcLBJmppiJ3s2xCe6IOO6t3Eg8.pdf', NULL, 1, '2026-04-01 09:44:02', '2026-04-01 09:44:02', NULL),
(9, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 9, NULL, 'documents/q9q044bjKfPDmD6cSbGGDC6HJ8SGC53sxUb2bl4b.pdf', NULL, 1, '2026-04-01 10:16:22', '2026-04-01 10:16:22', NULL),
(10, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 8, NULL, 'documents/7fmhFK0Dto4HgLTEQYg9yITg94mZYTlWnljyrdHU.pdf', NULL, 1, '2026-04-01 10:19:23', '2026-04-01 10:19:23', NULL),
(11, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 11, NULL, 'documents/D7L9oLjm7Hgb7wvwiH1kZ8TMEFNsn7EvJJow7HjH.pdf', NULL, 1, '2026-04-01 10:20:34', '2026-04-01 10:20:34', NULL),
(13, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 15, NULL, 'documents/yDDgJ9UaTNFCVYhKGWf5CtYb7wWAk8oli7QO7jR6.pdf', NULL, 1, '2026-04-01 10:48:00', '2026-04-01 10:48:00', NULL),
(15, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'driver', 6, NULL, 'documents/62xKMLZgvwYeGoyhLwQTpbMHZ0yFt9kgij14d9Lg.pdf', NULL, 1, '2026-04-01 11:08:48', '2026-04-01 11:08:48', NULL),
(21, 'تسلم سيارة', 'memo', 1, 'driver', 'documents/bkZ5KmUfPvAkY3z90JcThUTtjASp7sYp3ZRZ7Ag0.docx', NULL, 1, '2026-04-02 07:07:34', '2026-04-02 08:07:10', '2026-04-02'),
(22, 'تسليم عهدة لمشرف باص', 'memo', 4, 'supervisor', 'documents/Qvkvo5j0KTtOu2hkSuNTBGX1MIqfUo7P9yYaYZ6o.jpg', NULL, 1, '2026-04-02 08:07:48', '2026-04-02 08:07:48', '2026-04-02'),
(23, 'تسلم سيارة', 'memo', 3, 'driver', 'documents/uIDI1ZLkYvJz56UN2pCNEUotF1m3LzWYNa4VCDnP.jpg', NULL, 1, '2026-04-02 08:08:27', '2026-04-02 08:08:27', '2026-04-02'),
(24, 'ضياع عهدة', 'memo', 4, 'supervisor', 'documents/JiLbq6WMkjG1atuhlRBRbhnA88NoaKJttALcKj89.jpg', 'لقد فقد المشرف العهدة وهذا المحضر بمثابة اقرار منه بذلك', 1, '2026-04-02 08:14:13', '2026-04-02 08:14:13', '2026-04-02'),
(30, 'مرفق مشرف', 'supervisor_attachment', 5, 'supervisor', 'documents/gan9n1SsMrICl7tBJqwudcI9bgvt82P1VScMkO1Q.jpg', NULL, 1, '2026-04-04 08:16:54', '2026-04-04 08:16:54', NULL),
(31, 'مرفق مشرف', 'supervisor_attachment', 6, 'supervisor', 'documents/1PlvzEuTPLX0q52JiGYrs1P943X8EIYfKyq6cN92.jpg', NULL, 1, '2026-04-04 10:32:24', '2026-04-04 10:32:24', NULL),
(32, 'مرفق مشرف', 'supervisor_attachment', 5, 'supervisor', 'documents/MFGLq3xdlwKZNXV1pm0tcHxeEvRxszrz24w3Xiqn.pdf', NULL, 1, '2026-04-04 10:38:42', '2026-04-04 10:38:42', NULL),
(33, 'مرفق مشرف', 'supervisor_attachment', 5, 'supervisor', 'documents/J3fpCkrzBStRKag2cZYuRrMhu8ZQvvsFWrPAyFGN.pdf', NULL, 1, '2026-04-04 10:38:43', '2026-04-04 10:38:43', NULL),
(34, 'WhatsApp Image 2026-04-02 at 12.09.15 PM.jpeg', 'vehicle', 10, NULL, 'documents/D4oy5geOTM5ncUYFp2OCcxStBL7EpedW0Z5SMt7S.jpg', NULL, 1, '2026-04-05 03:36:52', '2026-04-05 03:36:52', NULL),
(41, 'WhatsApp Image 2026-04-02 at 12.09.15 PM (1).jpeg', 'driver', 1, NULL, 'documents/p3LA1oWEWc6bPLx8xPxa9pLNWgM26vaWx9O9oCnu.jpg', NULL, 1, '2026-04-05 04:31:37', '2026-04-05 04:31:37', NULL),
(42, 'WhatsApp Image 2026-04-02 at 12.09.15 PM (1).jpeg', 'driver', 1, NULL, 'documents/GyBtJBdiiQZ4lrH4MJN1IgG3Rc4i6GXCdXIlqd0O.jpg', NULL, 1, '2026-04-05 04:32:04', '2026-04-05 04:32:04', NULL),
(43, 'ناتناتا', 'memo', 3, 'supervisor', 'documents/2IoKWcaTd9y4pwwsTEZLLhLJAYjBdS5G6eaZf2Fr.pdf', NULL, 1, '2026-04-05 05:18:18', '2026-04-05 05:18:18', '2026-04-05'),
(44, 'جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', 'vehicle', 10, NULL, 'documents/8u7R4yky7VGrwWhnGMNTscvbDOCYRxnS0VptGSmS.pdf', NULL, 1, '2026-04-06 08:36:02', '2026-04-06 08:36:02', NULL),
(45, 'FF1-2.png', 'driver', 31, NULL, 'documents/hnYyncVdeyD8U4hCmAyYsIrLhHSH3nZiUzAR5RPp.png', NULL, 1, '2026-05-13 02:50:08', '2026-05-13 02:50:08', NULL),
(46, 'FF1.png', 'driver', 30, NULL, 'documents/0qIen0SkAfwZEO9fJivyjnfwLVOXedEWw86o21PK.png', NULL, 1, '2026-05-13 02:50:26', '2026-05-13 02:50:26', NULL),
(47, 'FF1-2.png', 'driver', 76, NULL, 'documents/rGJZxq1cDp7aPQnaxYgInAO2fZDJ89jvyyFur9Bi.png', NULL, 1, '2026-05-13 02:51:09', '2026-05-13 02:51:09', NULL),
(48, 'مرفق مشرف', 'supervisor_attachment', 7, 'supervisor', 'documents/zJCSzoXFPe5sCco6BySaV6j0wcOI1xDx1HM6GXDO.xlsx', NULL, 1, '2026-05-13 05:09:45', '2026-05-13 05:09:45', NULL),
(49, 'مرفق مشرف', 'supervisor_attachment', 7, 'supervisor', 'documents/VYbbfHF15ZcPpG5a8aXU8RCBfMBXXZYMvcbR5Y9V.xlsx', NULL, 1, '2026-05-13 05:09:45', '2026-05-13 05:09:45', NULL),
(50, 'مرفق مشرف', 'supervisor_attachment', 1, 'supervisor', 'documents/56d9M4xEP4lbpmsbdElo2pVuFadKyC50an9SMHrJ.xlsx', NULL, 1, '2026-05-13 05:10:14', '2026-05-13 05:10:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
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
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `branch_id`, `name`, `driver_image`, `phone`, `nationality`, `birth_date`, `join_date`, `status`, `notes`, `id_number`, `id_expiry_date`, `license_number`, `license_expiry_date`, `operation_card_expiry`, `created_at`, `updated_at`) VALUES
(1, NULL, 'محمد علي بدوي', '1770102559.png', '0500000001', 'مصري', '1987-01-10', '2025-01-01', 'active', NULL, '46498987', '2027-01-01', 'DR005684', '2026-05-01', '2026-05-04', NULL, '2026-02-05 04:14:56'),
(2, NULL, 'شابير احمد هاماي', '1770102698.png', '0500000002', 'اندونيسي', '1993-01-13', '2020-01-01', 'active', NULL, '78798778777', '2027-01-01', 'DR002986', '2027-01-01', '2026-02-12', NULL, '2026-02-05 04:15:19'),
(3, NULL, 'سعيد سالم جعفر', '1770102813.png', '0500000003', 'سوداني', NULL, '2025-01-01', 'active', NULL, '44545756435', '2026-03-11', 'DR003125', '2026-03-01', '2026-02-04', NULL, '2026-02-05 04:15:32'),
(4, NULL, 'خالد يوسف', '1770103141.png', '0500000004', 'ارتري', '1985-01-03', NULL, 'active', NULL, '46787587875', '2026-03-03', 'DR004265', '2026-02-28', '2026-03-05', NULL, '2026-02-05 04:15:44'),
(5, NULL, 'محمد سمير', '1770103199.png', '0558559723', 'مصري', '1993-01-03', '2024-01-01', 'active', NULL, '4545645654', '2026-05-03', 'HG009874', '2031-01-28', '2025-10-05', '2026-01-29 11:38:17', '2026-02-05 04:15:59'),
(6, NULL, 'خالد احمد طه', '1770102354.png', '0558559723', 'هندي', '1995-01-03', '2024-01-01', 'active', NULL, '465456455', '2026-07-10', 'DF0055454', '2025-12-28', '2025-10-05', '2026-02-03 04:05:54', '2026-02-05 04:16:25'),
(8, NULL, 'عصام جمال', '1777345912.jpg', '0500000001', 'مصري', '1987-01-10', '2025-01-01', 'active', NULL, '464564545', '2027-01-01', 'DR045555', '2026-05-01', '2026-05-04', '2026-02-04 12:30:37', '2026-04-28 00:11:52'),
(29, NULL, 'محمد أحمد', '1778653722.png', '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '12345678901', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-23 10:26:32', '2026-05-13 03:28:42'),
(30, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '23456789015', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-23 10:26:32', '2026-05-13 02:50:26'),
(31, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '34567890125', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-23 10:26:32', '2026-05-13 02:50:08'),
(32, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-23 10:26:32', '2026-04-23 10:26:32'),
(39, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-27 04:51:18', '2026-04-27 04:51:18'),
(40, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-27 04:51:18', '2026-04-27 04:51:18'),
(41, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-27 04:51:18', '2026-04-27 04:51:18'),
(42, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-27 04:51:18', '2026-04-27 04:51:18'),
(43, NULL, 'محمود يوسف', NULL, '555555555', 'باكستاني', '1991-09-09', '2022-09-01', 'active', 'لا يوجد', '5678901234', '2026-03-22', '543210', '2025-11-11', '2026-07-07', '2026-04-27 04:51:18', '2026-04-27 04:51:18'),
(44, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-27 23:32:10', '2026-04-27 23:32:10'),
(45, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-27 23:32:10', '2026-04-27 23:32:10'),
(46, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-27 23:32:10', '2026-04-27 23:32:10'),
(47, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-27 23:32:10', '2026-04-27 23:32:10'),
(48, NULL, 'محمود يوسف', NULL, '555555555', 'باكستاني', '1991-09-09', '2022-09-01', 'active', 'لا يوجد', '5678901234', '2026-03-22', '543210', '2025-11-11', '2026-07-07', '2026-04-27 23:32:10', '2026-04-27 23:32:10'),
(49, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-27 23:32:25', '2026-04-27 23:32:25'),
(50, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-27 23:32:25', '2026-04-27 23:32:25'),
(51, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-27 23:32:25', '2026-04-27 23:32:25'),
(52, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-27 23:32:25', '2026-04-27 23:32:25'),
(53, NULL, 'محمود يوسف', NULL, '555555555', 'باكستاني', '1991-09-09', '2022-09-01', 'active', 'لا يوجد', '5678901234', '2026-03-22', '543210', '2025-11-11', '2026-07-07', '2026-04-27 23:32:25', '2026-04-27 23:32:25'),
(54, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-27 23:32:26', '2026-04-27 23:32:26'),
(55, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-27 23:32:26', '2026-04-27 23:32:26'),
(56, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-27 23:32:26', '2026-04-27 23:32:26'),
(57, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-27 23:32:26', '2026-04-27 23:32:26'),
(58, NULL, 'محمود يوسف', NULL, '555555555', 'باكستاني', '1991-09-09', '2022-09-01', 'active', 'لا يوجد', '5678901234', '2026-03-22', '543210', '2025-11-11', '2026-07-07', '2026-04-27 23:32:26', '2026-04-27 23:32:26'),
(59, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-27 23:33:29', '2026-04-27 23:33:29'),
(60, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-27 23:33:29', '2026-04-27 23:33:29'),
(61, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-27 23:33:29', '2026-04-27 23:33:29'),
(62, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-27 23:33:29', '2026-04-27 23:33:29'),
(63, NULL, 'محمود يوسف', NULL, '555555555', 'باكستاني', '1991-09-09', '2022-09-01', 'active', 'لا يوجد', '5678901234', '2026-03-22', '543210', '2025-11-11', '2026-07-07', '2026-04-27 23:33:29', '2026-04-27 23:33:29'),
(64, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-27 23:33:29', '2026-04-27 23:33:29'),
(65, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-27 23:33:30', '2026-04-27 23:33:30'),
(66, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-27 23:33:30', '2026-04-27 23:33:30'),
(67, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-27 23:33:30', '2026-04-27 23:33:30'),
(68, NULL, 'محمود يوسف', NULL, '555555555', 'باكستاني', '1991-09-09', '2022-09-01', 'active', 'لا يوجد', '5678901234', '2026-03-22', '543210', '2025-11-11', '2026-07-07', '2026-04-27 23:33:30', '2026-04-27 23:33:30'),
(69, NULL, 'محمد سميربببب   اااااا', '1777345614.jpg', '0558559723', 'هندي', '2026-04-28', '2026-04-28', 'active', NULL, '464989872', '2026-04-28', 'DR0012', '2026-04-28', '2026-04-23', '2026-04-28 00:06:54', '2026-04-28 00:10:46'),
(70, NULL, 'محمد أحمد', NULL, '551111111', 'سوداني', '1990-01-01', '2020-06-01', 'active', 'سائق ممتاز', '1234567890', '2026-05-20', '987654', '2025-12-01', '2026-03-15', '2026-04-28 00:07:22', '2026-04-28 00:07:22'),
(71, NULL, 'أحمد علي', NULL, '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '2345678901', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-04-28 00:07:22', '2026-04-28 00:07:22'),
(72, NULL, 'سالم محمد', NULL, '553333333', 'يمني', '1992-07-20', '2021-01-15', 'active', 'جديد', '3456789012', '2027-01-01', '765432', '2026-08-15', '2027-05-10', '2026-04-28 00:07:22', '2026-04-28 00:07:22'),
(73, NULL, 'عبدالله حسن', NULL, '554444444', 'سوداني', '1985-12-05', '2018-03-01', 'active', 'إجازة طويلة', '4567890123', '2024-12-30', '654321', '2024-10-10', '2025-01-01', '2026-04-28 00:07:22', '2026-04-28 00:07:22'),
(77, NULL, 'أحمد علي', '1778661647.png', '552222222', 'مصري', '1988-03-15', '2019-04-10', 'active', 'لا يوجد', '546845656', '2025-11-10', '876543', '2025-09-20', '2026-02-01', '2026-05-13 05:40:28', '2026-05-13 05:40:47');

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
-- Table structure for table `maintenances`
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
-- Dumping data for table `maintenances`
--

INSERT INTO `maintenances` (`id`, `vehicle_id`, `status`, `type`, `problem_description`, `diagnosis`, `work_done`, `labor_cost`, `external_cost`, `spare_parts_cost`, `total_cost`, `requested_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(30, 10, 'closed', 'internal', 'لالال', NULL, NULL, NULL, 0.00, 0.00, 0.00, '2026-04-04 17:15:00', '2026-04-04 14:16:11', '2026-04-04 11:15:42', '2026-04-04 11:16:11'),
(31, 14, 'closed', 'external', '\'k;\'kl;k', NULL, NULL, 250.00, 0.00, 30.00, 280.00, '2026-04-28 12:50:00', '2026-04-28 09:54:44', '2026-04-28 06:50:26', '2026-04-28 06:55:19');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_attachments`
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
-- Dumping data for table `maintenance_attachments`
--

INSERT INTO `maintenance_attachments` (`id`, `maintenance_id`, `file_path`, `file_name`, `file_type`, `created_at`, `updated_at`) VALUES
(16, 30, 'uploads/1775312142_جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', '1775312142_جهاز التحكم في الوصول الموجودة بالمشرع من شركة هيكفيجين.pdf', NULL, '2026-04-04 11:15:42', '2026-04-04 11:15:42'),
(17, 31, 'uploads/1777370084_New Microsoft Word Document (5).docx', '1777370084_New Microsoft Word Document (5).docx', NULL, '2026-04-28 06:54:44', '2026-04-28 06:54:44');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_spare_parts`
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
-- Dumping data for table `maintenance_spare_parts`
--

INSERT INTO `maintenance_spare_parts` (`id`, `maintenance_id`, `spare_part_id`, `external_name`, `quantity_used`, `unit_price`, `total_price`, `source_type`, `created_at`, `updated_at`) VALUES
(98, 31, NULL, 'بلي عجل', 1, 10.00, 10.00, 'external', '2026-04-28 06:55:19', '2026-04-28 06:55:19'),
(99, 31, NULL, 'fgh', 2, 10.00, 20.00, 'external', '2026-04-28 06:55:19', '2026-04-28 06:55:19');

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
(36, '2026_02_05_184821_add_total_cost_to_oil_stock_table', 18),
(37, '2026_02_20_210830_create_students_table', 19),
(38, '2026_02_20_210834_create_classrooms_table', 20),
(39, '2026_02_20_210901_create_attendances_table', 21),
(40, '2026_02_20_210912_create_trips_table', 22),
(41, '2026_02_20_211426_create_trip_buses_table', 23),
(42, '2026_02_20_211426_create_trip_classrooms_table', 24),
(43, '2026_02_20_211426_create_trip_students_table', 25),
(44, '2026_02_20_211426_create_trip_supervisors_table', 26),
(45, '2026_02_20_213122_add_foreign_keys_to_all_tables', 27),
(46, '2026_02_21_154046_create_supervisors_table', 28),
(47, '2026_02_21_161850_add_missing_supervisor_relations', 29),
(48, '2026_02_21_185327_add_classroom_id_to_attendances_table', 30),
(49, '2026_02_22_110915_create_branches_table', 31),
(50, '2026_02_22_111415_add_branch_relations_to_all_tables', 32),
(51, '2026_02_22_200708_add_branch_id_to_classrooms_table', 33),
(52, '2026_02_23_192700_update_students_table_for_new_transport_system', 34),
(53, '2026_02_23_205038_add_branch_and_vehicle_to_attendances_table', 35),
(54, '2026_03_26_071300_add_vehicle_id_to_supervisors_table', 36),
(55, '2026_03_26_095739_create_trips_table', 37),
(56, '2026_03_26_095741_create_trip_vehicles_table', 38),
(57, '2026_03_26_095741_create_trip_supervisors_table', 39),
(58, '2026_03_26_095741_create_trip_students_table', 40),
(59, '2026_03_26_095741_add_all_trip_foreign_keys', 41),
(60, '2026_03_26_104332_add_gender_to_trips_table', 42),
(61, '2026_03_31_103737_add_capacity_to_vehicles_table', 43),
(62, '2026_04_01_063402_create_documents_table', 44),
(63, '2026_04_02_084556_add_memo_date_to_documents_table', 45),
(64, '2026_04_02_100557_add_related_type_to_documents_table', 46),
(65, '2026_04_02_120104_update_type_length_in_documents_table', 47),
(66, '2026_04_06_100701_add_employee_permissions_to_users_table', 48),
(67, '2026_04_07_070634_add_branch_id_to_users_table', 49),
(68, '2026_04_07_075830_add_gender_scope_to_users_table', 50),
(69, '2026_04_26_044057_create_student_vehicle_table', 51),
(70, '2026_04_28_040510_add_id_number_to_students_table', 52),
(71, '2026_05_13_134841_update_attendances_remove_vehicle_id_and_fix_status', 53);

-- --------------------------------------------------------

--
-- Table structure for table `oil_changes`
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
-- Dumping data for table `oil_changes`
--

INSERT INTO `oil_changes` (`id`, `vehicle_id`, `date`, `expected_change_date`, `mileage_at_change`, `oil_type_id`, `filter_changed`, `oil_quantity_used`, `unit`, `oil_quantity_liters`, `cost`, `notes`, `created_at`, `updated_at`) VALUES
(14, 14, '2026-04-28', '2026-05-28', 5000000, 1, 1, 6.00, 'liter', 6.00, 400.00, NULL, '2026-04-28 07:05:31', '2026-04-28 07:05:31');

-- --------------------------------------------------------

--
-- Table structure for table `oil_stock`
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
-- Dumping data for table `oil_stock`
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
(20, 1, 250, 10000.00, 'شركة بترومين', NULL, '2026-02-09 11:36:00', '2026-02-09 11:36:00', 0.00),
(21, 1, -6, NULL, 'Oil Change', 'خصم تلقائي بسبب عملية غيار زيت رقم 14', '2026-04-28 07:05:31', '2026-04-28 07:05:31', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `oil_types`
--

CREATE TABLE `oil_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `liter_per_barrel` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oil_types`
--

INSERT INTO `oil_types` (`id`, `name`, `liter_per_barrel`, `created_at`, `updated_at`) VALUES
(1, 'زيت بترومين (ديزل )', 150, '2026-01-31 16:52:01', '2026-02-01 02:54:59'),
(2, 'زيت بترومين (بنزين )', 180, '2026-01-31 17:04:50', '2026-02-01 02:55:15'),
(3, 'زيت قير', 100, '2026-01-31 17:05:10', '2026-02-01 03:05:13'),
(4, 'زريت فرامل', 100, '2026-01-31 17:05:27', '2026-02-01 03:05:17'),
(6, 'زيت قير1', 50, '2026-02-09 11:35:27', '2026-02-09 11:35:27');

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
-- Table structure for table `spare_parts`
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
-- Dumping data for table `spare_parts`
--

INSERT INTO `spare_parts` (`id`, `name`, `quantity`, `unit_price`, `created_at`, `updated_at`, `part_number`, `category_id`, `min_quantity`, `total_value`, `location`) VALUES
(1, 'مكابح كوستر', 32, 25.00, NULL, '2026-02-09 10:59:47', '584', 4, 18, 900.00, 'ِِA08'),
(2, 'صدام امامي', 49, 40.00, NULL, '2026-02-09 10:27:12', '564', 7, 30, 2000.00, 'ِِA09'),
(3, 'زيت محرك', 50, 20.00, NULL, '2026-02-05 09:28:09', '645', 9, 25, 1000.00, 'ِِA07'),
(4, 'بواجي', 16, 60.00, NULL, '2026-02-05 09:27:07', '5456', 5, 17, 960.00, 'ِِA06'),
(5, 'اتنا', 6, 67.00, '2026-01-29 11:37:09', '2026-02-05 09:03:38', '456', 4, 10, 402.00, 'ِِA04'),
(6, 'ايطارات  مقاس24', 60, 150.00, '2026-02-02 07:48:26', '2026-02-05 09:25:12', '1254', 3, 4, 9000.00, 'ِِA05'),
(7, 'مسمار عجل', 60, 10.00, '2026-02-09 08:08:36', '2026-02-09 11:02:02', '587', 11, 8, 600.00, 'ِِA11'),
(8, 'عجل حديد', 80, 350.00, '2026-02-09 11:01:04', '2026-02-09 11:02:23', '24', 3, 8, 28000.00, 'ِِA10'),
(9, 'hjh', 50, 20.00, '2026-04-28 06:58:40', '2026-04-28 06:58:40', '4545', 10, 20, 1000.00, 'ِِA10');

-- --------------------------------------------------------

--
-- Table structure for table `spare_part_categories`
--

CREATE TABLE `spare_part_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spare_part_categories`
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
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `stage` varchar(255) DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `status` enum('active','withdrawn') NOT NULL DEFAULT 'active',
  `location_url` varchar(255) DEFAULT NULL,
  `vehicle_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subscription_type` varchar(255) NOT NULL DEFAULT 'go_return',
  `guardian_name` varchar(255) DEFAULT NULL,
  `relation` varchar(255) DEFAULT NULL,
  `father_phone` varchar(255) DEFAULT NULL,
  `mother_phone` varchar(255) DEFAULT NULL,
  `extra_phone` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_number` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `branch_id`, `name`, `gender`, `stage`, `grade`, `district`, `join_date`, `status`, `location_url`, `vehicle_id`, `subscription_type`, `guardian_name`, `relation`, `father_phone`, `mother_phone`, `extra_phone`, `notes`, `created_at`, `updated_at`, `id_number`) VALUES
(89, 1, 'سلمان محمد الدوسري', 'male', 'ابتدائي', 'ثالث', 'اليرموك', '2024-09-01', 'active', 'https://maps.app.goo.gl/a1b2 (maps.app.goo.gl in Bing)', NULL, 'ذهاب وعودة', 'محمد الدوسري', 'أب', '501111111', '502222222', '—', '—', '2026-05-13 03:01:50', '2026-05-13 05:04:14', '7012345678'),
(90, 2, 'نورة خالد العتيبي', 'female', 'متوسط', 'أول متوسط', 'النفل', '2024-09-01', 'active', 'https://maps.app.goo.gl/a1b3 (maps.app.goo.gl in Bing)', NULL, 'ذهاب فقط', 'خالد العتيبي', 'أب', '503333333', '504444444', '—', '—', '2026-05-13 03:01:50', '2026-05-13 05:41:33', '8012345678'),
(91, 2, 'يزيد فهد الحربي', 'male', 'ثانوي', 'أول', 'التعاون', '2024-09-01', 'active', 'https://maps.app.goo.gl/a1b4 (maps.app.goo.gl in Bing)', NULL, 'عودة فقط', 'فهد الحربي', 'أب', '505555555', '—', '—', '—', '2026-05-13 03:01:50', '2026-05-13 03:01:50', '9012345678'),
(92, 1, 'جنى عبدالله السبيعي', 'female', 'ابتدائي', 'رابع', 'الازدهار', '2024-09-01', 'active', 'https://maps.app.goo.gl/a1b5 (maps.app.goo.gl in Bing)', NULL, 'ذهاب وعودة', 'عبدالله السبيعي', 'أب', '506666666', '507777777', '—', '—', '2026-05-13 03:01:50', '2026-05-13 03:01:50', '6112345678'),
(93, 2, 'رهف ناصر المطيري', 'female', 'ابتدائي-دبلومة', 'دبلومة مستوى أول', 'الربيع', '2024-09-01', 'active', 'https://maps.app.goo.gl/a1b6 (maps.app.goo.gl in Bing)', NULL, 'ذهاب فقط', 'ناصر المطيري', 'أب', '508888888', '509999999', '—', NULL, '2026-05-13 03:01:50', '2026-05-13 03:01:50', '6212345678'),
(94, 1, 'محمد عبدالله السويلم', 'male', 'KG', 'أول تمهيدي', 'اليرموك', '2024-09-01', 'active', 'https://maps.app.goo.gl/abc1 (maps.app.goo.gl in Bing)', NULL, 'عبدالله السويلم', 'أب', '500000001', '500000002', '500000003', '—', NULL, '2026-05-13 03:01:50', '2026-05-13 03:01:50', '7011111111'),
(95, 2, 'ناصر خالد العتيبي', 'male', 'ابتدائي', 'ثالث ابتدائي', 'النفل', '2024-09-01', 'active', 'https://maps.app.goo.gl/abc2 (maps.app.goo.gl in Bing)', NULL, 'خالد العتيبي', 'أب', '500000004', '500000005', '—', '—', NULL, '2026-05-13 03:01:50', '2026-05-13 03:01:50', '7011111112'),
(96, 1, 'جود فهد الحربي', 'female', 'متوسط', 'ثاني متوسط', 'التعاون', '2024-09-01', 'active', 'https://maps.app.goo.gl/abc3 (maps.app.goo.gl in Bing)', NULL, 'فهد الحربي', 'أب', '500000006', '500000007', '—', '—', NULL, '2026-05-13 03:01:50', '2026-05-13 03:01:50', '7011111113'),
(97, 2, 'راكان ناصر المطيري', 'male', 'ثانوي', 'أول ثانوي', 'الربيع', '2024-09-01', 'active', 'https://maps.app.goo.gl/abc4 (maps.app.goo.gl in Bing)', NULL, 'ناصر المطيري', 'أب', '500000008', '500000009', '—', '—', NULL, '2026-05-13 03:01:50', '2026-05-13 03:01:50', '7011111114'),
(98, 1, 'جنى محمد السبيعي', 'female', 'ابتدائي-دبلومة', 'دبلومة مستوى أول', 'الازدهار', '2024-09-01', 'active', 'https://maps.app.goo.gl/abc5 (maps.app.goo.gl in Bing)', NULL, 'محمد السبيعي', 'أب', '500000010', '500000011', '—', NULL, NULL, '2026-05-13 03:01:50', '2026-05-13 03:01:50', '7011111115'),
(99, 2, 'محمد علي بدوي', 'female', 'KG', 'أول تمهيدي', 'الملقا', '2026-05-22', 'active', 'https://maps.google.com/maps?q=24.7617633%2C46.8080967&z=17&hl=ar', NULL, 'go_return', 'أب', 'أب', '0558559723', NULL, NULL, NULL, '2026-05-13 05:21:05', '2026-05-13 05:21:05', '4649898722'),
(100, 2, 'محمد سمير', 'female', 'KG', 'أول تمهيدي', 'النفل', '2026-05-13', 'active', 'https://maps.app.goo.gl/x1a2', NULL, 'go_return', 'أب', 'أب', '0558559723', NULL, NULL, NULL, '2026-05-13 05:22:27', '2026-05-13 05:22:27', '4649898755'),
(101, 2, 'محمد علي بدوي', 'female', 'KG', 'أول تمهيدي', 'النفل', '2026-05-13', 'active', 'https://maps.google.com/maps?q=24.7617633%2C46.8080967&z=17&hl=ar', NULL, 'go_return', 'أب', 'أب', '0558559723', NULL, NULL, NULL, '2026-05-13 05:23:17', '2026-05-13 05:23:17', '4649898765');

-- --------------------------------------------------------

--
-- Table structure for table `student_vehicle`
--

CREATE TABLE `student_vehicle` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('go','return','both') NOT NULL DEFAULT 'go',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_vehicle`
--

INSERT INTO `student_vehicle` (`id`, `student_id`, `vehicle_id`, `type`, `created_at`, `updated_at`) VALUES
(17, 89, 10, 'go', '2026-05-13 03:02:23', '2026-05-13 03:02:23'),
(18, 89, 14, 'return', '2026-05-13 03:02:23', '2026-05-13 03:02:23'),
(19, 98, 42, 'go', '2026-05-13 05:03:53', '2026-05-13 05:03:53'),
(20, 98, 41, 'return', '2026-05-13 05:03:53', '2026-05-13 05:03:53'),
(21, 99, 41, 'both', '2026-05-13 05:21:05', '2026-05-13 05:21:05'),
(22, 100, 12, 'both', '2026-05-13 05:22:28', '2026-05-13 05:22:28'),
(23, 101, 14, 'both', '2026-05-13 05:23:17', '2026-05-13 05:23:17'),
(24, 90, 42, 'both', '2026-05-13 05:41:33', '2026-05-13 05:41:33'),
(29, 94, 45, 'both', '2026-05-13 05:43:49', '2026-05-13 05:43:49');

-- --------------------------------------------------------

--
-- Table structure for table `supervisors`
--

CREATE TABLE `supervisors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `vehicle_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `identity_number` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supervisors`
--

INSERT INTO `supervisors` (`id`, `branch_id`, `vehicle_id`, `name`, `identity_number`, `phone`, `created_at`, `updated_at`) VALUES
(1, 2, 12, 'محمد علي بدوي', '156565565', '0558559723', '2026-02-21 13:39:20', '2026-05-13 05:10:42'),
(2, 1, NULL, 'محمد سمير', '2456565', '0500000001', '2026-02-22 16:46:05', '2026-02-22 16:46:05'),
(3, 2, NULL, 'أحمد السبيعي', '1234567890', '0500000001', '2026-02-22 17:04:09', '2026-02-22 17:04:09'),
(4, 1, NULL, 'سلمان العتيبي', '2234567890', '0500000002', '2026-02-22 17:04:09', '2026-02-22 17:04:09'),
(5, 1, 15, 'hjmhgj', '46456g', '0500000001', '2026-03-07 13:22:16', '2026-04-04 10:38:42'),
(6, 2, 12, 'محمد سمير ىتنننننننننن', '24565652', '0558559723', '2026-04-04 10:32:24', '2026-04-04 10:32:24'),
(7, 1, 12, 'محمد علي بدوي', '0500000001', '0500000001', '2026-05-13 05:09:44', '2026-05-13 05:09:44');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('mission','school') NOT NULL,
  `gender` enum('boys','girls') DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `status` enum('scheduled','ongoing','completed') NOT NULL DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `branch_id`, `type`, `gender`, `title`, `destination`, `start_time`, `end_time`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'school', NULL, NULL, NULL, NULL, NULL, 'scheduled', NULL, '2026-03-26 07:20:12', '2026-03-26 07:20:12'),
(2, 1, 'mission', NULL, 'توصيل ابو انس', 'بين ابو عبد الملك', '2026-03-26 13:20:00', '2026-03-26 13:23:00', 'scheduled', NULL, '2026-03-26 07:21:11', '2026-03-26 07:21:11'),
(3, 1, 'school', 'boys', 'سياحية', 'المتحف', '2026-03-26 13:49:00', '2026-03-26 11:03:29', 'completed', NULL, '2026-03-26 07:49:48', '2026-03-26 08:03:29'),
(4, 2, 'mission', 'girls', 'مشوار محلي', 'منزل ابو عبد الملك', '2026-03-26 02:09:00', '2026-03-26 17:09:00', 'scheduled', 'توصل الاستاذ هاشم هنداوي', '2026-03-26 08:09:28', '2026-03-26 11:10:40'),
(5, 2, 'mission', 'girls', 'توصيل ابو انس', 'منزل ابو عبد الملك', '2026-03-26 14:16:00', '2026-03-26 14:16:00', 'scheduled', NULL, '2026-03-26 08:16:34', '2026-03-26 08:16:34'),
(7, 1, 'school', 'boys', NULL, 'المتحف', '2026-03-26 14:46:00', '2026-03-26 15:46:00', 'scheduled', NULL, '2026-03-26 08:46:25', '2026-03-26 08:46:25'),
(8, 2, 'school', 'girls', 'ترفيهية', 'المتزهات', '2026-03-26 15:08:00', '2026-03-26 16:08:00', 'scheduled', NULL, '2026-03-26 09:09:15', '2026-03-26 09:09:15'),
(9, 2, 'mission', 'girls', 'تسوق', 'السوق', '2026-03-26 14:23:00', '2026-03-26 17:23:00', 'scheduled', NULL, '2026-03-26 11:24:00', '2026-03-26 11:24:00'),
(10, 2, 'mission', 'girls', 'تسوق', 'السوق', '2026-03-25 14:43:00', '2026-03-26 17:03:00', 'scheduled', NULL, '2026-03-26 11:43:49', '2026-03-26 11:43:49'),
(11, 1, 'mission', NULL, 'hghg', 'hghgh', '2026-03-29 14:23:00', '2026-03-29 11:29:13', 'completed', NULL, '2026-03-29 08:29:04', '2026-03-29 08:29:13'),
(12, 2, 'school', 'girls', 'jvtdi', 'المتزهات', NULL, '2026-03-29 11:32:24', 'completed', NULL, '2026-03-29 08:31:23', '2026-03-29 08:32:24'),
(13, 1, 'mission', NULL, 'غفاف', 'المتحف', '2026-03-31 12:04:00', '2026-03-31 14:04:00', 'scheduled', NULL, '2026-03-31 06:04:12', '2026-03-31 06:04:12'),
(14, 1, 'mission', NULL, 'توصيل ديلور', 'المكتب الاداري', '2026-04-05 10:52:00', '2026-04-05 07:57:28', 'completed', NULL, '2026-04-05 04:56:53', '2026-04-05 04:57:28'),
(15, 2, 'school', 'girls', 'كرنفال', 'المتحف', '2026-04-05 10:58:00', '2026-04-05 08:09:04', 'completed', NULL, '2026-04-05 05:09:00', '2026-04-05 05:09:04'),
(16, 1, 'mission', NULL, 'الال', 'المكتب الاداري', '2026-04-05 11:12:00', '2026-04-05 08:13:02', 'completed', NULL, '2026-04-05 05:12:58', '2026-04-05 05:13:02'),
(17, 1, 'mission', NULL, 'تاتات', 'تاتات', '2026-04-05 11:15:00', '2026-04-05 08:16:07', 'completed', NULL, '2026-04-05 05:16:04', '2026-04-05 05:16:07'),
(18, 1, 'school', 'boys', 'jgjhj', 'المتحف', NULL, '2026-04-26 12:29:02', 'completed', NULL, '2026-04-26 09:28:57', '2026-04-26 09:29:02');

-- --------------------------------------------------------

--
-- Table structure for table `trip_students`
--

CREATE TABLE `trip_students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trip_supervisors`
--

CREATE TABLE `trip_supervisors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `supervisor_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trip_vehicles`
--

CREATE TABLE `trip_vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `supervisor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `students_count` int(11) DEFAULT NULL,
  `stage` varchar(255) DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trip_vehicles`
--

INSERT INTO `trip_vehicles` (`id`, `trip_id`, `vehicle_id`, `driver_id`, `supervisor_id`, `students_count`, `stage`, `grade`, `notes`, `created_at`, `updated_at`) VALUES
(16, 14, 12, 8, NULL, NULL, NULL, NULL, NULL, '2026-04-05 04:56:53', '2026-04-05 04:56:53'),
(17, 15, 10, 1, 1, 23, 'ابتدائي', '1', NULL, '2026-04-05 05:09:00', '2026-04-05 05:09:00'),
(18, 15, 14, NULL, 1, 25, 'ابتدائي', '5', NULL, '2026-04-05 05:09:00', '2026-04-05 05:09:00'),
(19, 16, 10, 1, NULL, NULL, NULL, NULL, NULL, '2026-04-05 05:12:58', '2026-04-05 05:12:58'),
(20, 17, 10, 8, NULL, NULL, NULL, NULL, NULL, '2026-04-05 05:16:04', '2026-04-05 05:16:04'),
(21, 18, 10, 29, 4, 23, 'ابتدائي', '5', NULL, '2026-04-26 09:28:57', '2026-04-26 09:28:57'),
(22, 18, 10, 30, 2, 22, 'متوسط', '5', NULL, '2026-04-26 09:28:57', '2026-04-26 09:28:57');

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
  `role` varchar(255) NOT NULL DEFAULT 'employee',
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_stages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`assigned_stages`)),
  `assigned_grades` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`assigned_grades`)),
  `gender_scope` varchar(255) NOT NULL DEFAULT 'both'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `branch_id`, `assigned_stages`, `assigned_grades`, `gender_scope`) VALUES
(1, 'Admin', 'admin@fleet.com', NULL, '$2y$12$E5.LgQRB0a5Bj4U5IOwcW.kDn/X4QFORfrQrGfp3JX0jrgxWCEeBy', 'rcJWRwdltLJjL6PsnLTID99VTwYKw95T4a30vd2G0ULzhucykCTvhCDQ8Uax', NULL, '2026-03-26 03:22:09', 'admin', NULL, NULL, NULL, 'both'),
(2, 'Manager', 'manager@fleet.com', NULL, '$2y$12$XtGC7CSo.S3YLkiRtPiyi.eRzdDf5.MMuyqPEM1K9BSPikJmzDLjO', 'GNeMUXdFwpllHCt2Ey9G47gI2de2EH3p45tQ0JljiAYiIfO7yzMFUrbRsoT7', NULL, '2026-04-05 05:24:45', 'supervisor', NULL, NULL, NULL, 'both'),
(5, 'محمد سمير', 'biko@123', NULL, '$2y$12$ovobikED0N2Y3NABJgHAHOF1ZZggtS91bSreYJe6qFcawDTsTpZ2i', 'sjEV5dVM3LxTJqOc2XhmKa4BU15a3ac2uHcM18e9QYCSIhcsADXeRDZ3otBE', '2026-02-05 11:13:11', '2026-03-26 03:22:19', 'admin', NULL, NULL, NULL, 'both'),
(6, 'Admin', 'admin@admin.com', NULL, '$2y$12$lisIJKNRY3u8cLnWc4NGvejOifKrTHe7YkZ0VNO5uSHhk/QoOkHa2', NULL, '2026-02-16 12:00:40', '2026-03-26 03:22:38', 'employee', NULL, NULL, NULL, 'both'),
(7, 'علوية محمد', 'zxc@zxc', NULL, '$2y$12$PT5DEaPa89Hd3ahlgv1a2.jxx5uUzK/FCu/9xpm46tn9dDdwAAcmu', NULL, '2026-04-06 07:17:03', '2026-04-09 05:17:53', 'employee', 2, '[\"KG\"]', '[\"\\u0623\\u0648\\u0644 \\u062a\\u0645\\u0647\\u064a\\u062f\\u064a\",\"\\u062b\\u0627\\u0646\\u064a \\u062a\\u0645\\u0647\\u064a\\u062f\\u064a\",\"\\u062b\\u0627\\u0644\\u062b \\u062a\\u0645\\u0647\\u064a\\u062f\\u064a\"]', 'female'),
(8, 'خالدة عمر', 'asd@asd', NULL, '$2y$12$k18tV7FC8133cOosucf5puTdcphe6L6DaTPD13Pb/Kq7zWXhkLjdm', NULL, '2026-04-06 07:23:43', '2026-05-13 05:31:43', 'employee', 1, '[\"KG\"]', '[\"\\u0623\\u0648\\u0644 \\u062a\\u0645\\u0647\\u064a\\u062f\\u064a\"]', 'male'),
(9, 'محمد عامر خالد', 'biko@1234', NULL, '$2y$12$29vgMGhSbfMY8olyvL/RHOyWLaJ4nxQIe8jqlfo3Kusk.SI8YOdK.', NULL, '2026-04-06 10:34:46', '2026-04-09 02:59:35', 'employee', 1, '[\"\\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a-\\u062f\\u0628\\u0644\\u0648\\u0645\\u0629\"]', '[\"\\u062f\\u0628\\u0644\\u0648\\u0645\\u0629 \\u0645\\u0633\\u062a\\u0648\\u0649 \\u0623\\u0648\\u0644\"]', 'both'),
(10, 'محمد حاتم', 'CXZ@CXZ', NULL, '$2y$12$dhwmwPztpTkwdzGpGM1Cx.I56AgdADxG73zNtS7x.uykDlraM/2NS', NULL, '2026-04-07 05:00:49', '2026-04-07 05:00:49', 'employee', NULL, '[\"\\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\"]', '[\"\\u0623\\u0648\\u0644 \\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\"]', 'both'),
(11, 'محمد علي بدوي', 'biko@321', NULL, '$2y$12$w17i4rQ1B73m67o7MhELpOIxr2dzqb5w1M.YOX5qbBkDerFJCPs1m', NULL, '2026-04-07 07:15:12', '2026-04-08 10:42:41', 'employee', 1, '[\"\\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\"]', '[\"\\u0623\\u0648\\u0644 \\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\",\"\\u062b\\u0627\\u0646\\u064a \\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\",\"\\u062e\\u0627\\u0645\\u0633 \\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\",\"\\u0633\\u0627\\u062f\\u0633 \\u0627\\u0628\\u062a\\u062f\\u0627\\u0626\\u064a\"]', 'male');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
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
  `supervisor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cost_center_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `operational_number` varchar(255) DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT 14,
  `periodic_inspection` date DEFAULT NULL,
  `insurance_expiry` date DEFAULT NULL,
  `operation_card_expiry` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `branch_id`, `plate_number`, `model`, `year`, `chassis_number`, `license_number`, `license_expiry_date`, `current_mileage`, `purchase_date`, `status`, `driver_id`, `supervisor_id`, `cost_center_id`, `created_at`, `updated_at`, `operational_number`, `capacity`, `periodic_inspection`, `insurance_expiry`, `operation_card_expiry`) VALUES
(10, 1, 'KSA-9988', 'Toyota Hilux', '1987', 'CHS002', 'LIC001', '2026-04-01', 65789, '2026-04-01', 'active', 40, NULL, NULL, '2026-04-01 10:19:12', '2026-04-29 08:55:39', '20AB-25', 14, '2026-04-01', '2027-01-01', '2026-04-06'),
(12, 1, 'ABC-1234', 'Toyota Hilux', '1987', 'CHS003', 'LIC001', '2026-04-01', 654656, '2026-04-30', 'active', 5, NULL, NULL, '2026-04-01 10:21:33', '2026-04-01 10:21:33', 'A28', 14, '2026-04-22', '2026-04-22', '2026-04-16'),
(14, 2, 'ASW1239', 'Toyota Hilux', '1987', 'CHS001', 'DR001', '2026-04-01', 5656, '2026-04-01', 'active', 2, NULL, NULL, '2026-04-01 10:34:44', '2026-04-01 10:34:44', '20AB-20', 14, '2026-06-01', '2026-07-01', '2026-04-01'),
(15, 1, 'KSA-99844', 'Toyota Hilux', '1987', 'CHS001', 'DR001', '2026-04-01', 5656, '2026-04-01', 'active', 3, NULL, NULL, '2026-04-01 10:48:00', '2026-04-01 10:48:00', '20AB-20', 14, '2026-06-01', '2026-07-01', '2026-04-01'),
(39, 2, 'د ر س 5678', 'Hyundai County', '2019', 'HY987XYZ654LMN', '887766', '2026-06-07', 98000, '2022-08-27', 'active', 59, NULL, NULL, '2026-04-28 00:37:40', '2026-04-28 00:56:57', '5502', 26, '2026-06-22', '2026-08-06', '2026-09-25'),
(40, 2, 'ك س أ 11221', 'Toyota Coaster', '2020', 'CHS778899', '552211', '2026-05-30', 120000, '2021-05-12', 'active', 42, NULL, NULL, '2026-04-28 00:37:40', '2026-05-13 02:51:51', '4411', 30, '2026-06-10', '2026-07-15', '2026-08-20'),
(41, 1, 'م ن ص 9988', 'Nissan Civilian', '2018', 'NCV445566', '991122', '2026-04-18', 150500, '2020-11-03', 'active', 40, NULL, NULL, '2026-04-28 00:37:40', '2026-05-13 03:29:01', '3305', 28, '2026-05-05', '2026-06-01', '2026-07-10'),
(42, 1, 'أ ب ج 3456', 'Toyota Hilux', '2021', 'THX123987', '774455', '2026-09-01', 45500, '2023-02-14', 'active', 6, NULL, NULL, '2026-04-28 00:37:40', '2026-05-13 05:38:01', '2209', 5, '2026-10-10', '2026-11-05', '2026-12-01'),
(45, 1, 'ك س أ 1122', 'Toyota Coaster', '2020', 'CHS778899', '552211', '2026-05-30', 120000, '2021-05-12', 'active', 42, NULL, NULL, '2026-05-13 05:38:26', '2026-05-13 05:38:47', '4411', 30, '2026-06-10', '2026-07-15', '2026-08-20'),
(46, NULL, 'س ل م 7777', 'Hyundai H1', '2017', 'HH112233', '665544', '2026-03-22', 210000, '2019-09-09', 'active', NULL, NULL, NULL, '2026-05-13 05:38:26', '2026-05-13 05:38:26', '1188', 12, '2026-04-30', '2026-05-20', '2026-06-25');

-- --------------------------------------------------------

--
-- Table structure for table `washings`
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
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_student_id_foreign` (`student_id`),
  ADD KEY `attendances_classroom_id_foreign` (`classroom_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branches_name_unique` (`name`);

--
-- Indexes for table `car_washes`
--
ALTER TABLE `car_washes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_washes_vehicle_id_foreign` (`vehicle_id`);

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classrooms_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `cost_centers`
--
ALTER TABLE `cost_centers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cost_centers_code_unique` (`code`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `drivers_branch_id_foreign` (`branch_id`);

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
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_id_number_unique` (`id_number`),
  ADD KEY `students_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `students_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `student_vehicle`
--
ALTER TABLE `student_vehicle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_vehicle_student_id_foreign` (`student_id`),
  ADD KEY `student_vehicle_vehicle_id_foreign` (`vehicle_id`);

--
-- Indexes for table `supervisors`
--
ALTER TABLE `supervisors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supervisors_identity_number_unique` (`identity_number`),
  ADD KEY `supervisors_branch_id_foreign` (`branch_id`),
  ADD KEY `supervisors_vehicle_id_foreign` (`vehicle_id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trips_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `trip_students`
--
ALTER TABLE `trip_students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_students_trip_id_foreign` (`trip_id`),
  ADD KEY `trip_students_student_id_foreign` (`student_id`);

--
-- Indexes for table `trip_supervisors`
--
ALTER TABLE `trip_supervisors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_supervisors_trip_id_foreign` (`trip_id`),
  ADD KEY `trip_supervisors_supervisor_id_foreign` (`supervisor_id`);

--
-- Indexes for table `trip_vehicles`
--
ALTER TABLE `trip_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_vehicles_trip_id_foreign` (`trip_id`),
  ADD KEY `trip_vehicles_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `trip_vehicles_driver_id_foreign` (`driver_id`),
  ADD KEY `trip_vehicles_supervisor_id_foreign` (`supervisor_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`),
  ADD KEY `vehicles_driver_id_foreign` (`driver_id`),
  ADD KEY `vehicles_cost_center_id_foreign` (`cost_center_id`),
  ADD KEY `vehicles_supervisor_id_foreign` (`supervisor_id`),
  ADD KEY `vehicles_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `washings`
--
ALTER TABLE `washings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `car_washes`
--
ALTER TABLE `car_washes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cost_centers`
--
ALTER TABLE `cost_centers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maintenances`
--
ALTER TABLE `maintenances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `maintenance_attachments`
--
ALTER TABLE `maintenance_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `maintenance_spare_parts`
--
ALTER TABLE `maintenance_spare_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `oil_changes`
--
ALTER TABLE `oil_changes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `oil_stock`
--
ALTER TABLE `oil_stock`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `spare_part_categories`
--
ALTER TABLE `spare_part_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `student_vehicle`
--
ALTER TABLE `student_vehicle`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `supervisors`
--
ALTER TABLE `supervisors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `trip_students`
--
ALTER TABLE `trip_students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_supervisors`
--
ALTER TABLE `trip_supervisors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_vehicles`
--
ALTER TABLE `trip_vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `washings`
--
ALTER TABLE `washings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendances_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `car_washes`
--
ALTER TABLE `car_washes`
  ADD CONSTRAINT `car_washes_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD CONSTRAINT `classrooms_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `drivers_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `maintenances`
--
ALTER TABLE `maintenances`
  ADD CONSTRAINT `maintenances_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `maintenance_attachments`
--
ALTER TABLE `maintenance_attachments`
  ADD CONSTRAINT `maintenance_attachments_maintenance_id_foreign` FOREIGN KEY (`maintenance_id`) REFERENCES `maintenances` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `maintenance_spare_parts`
--
ALTER TABLE `maintenance_spare_parts`
  ADD CONSTRAINT `maintenance_spare_parts_maintenance_id_foreign` FOREIGN KEY (`maintenance_id`) REFERENCES `maintenances` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `maintenance_spare_parts_spare_part_id_foreign` FOREIGN KEY (`spare_part_id`) REFERENCES `spare_parts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `oil_changes`
--
ALTER TABLE `oil_changes`
  ADD CONSTRAINT `oil_changes_oil_type_id_foreign` FOREIGN KEY (`oil_type_id`) REFERENCES `oil_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oil_changes_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `oil_stock`
--
ALTER TABLE `oil_stock`
  ADD CONSTRAINT `oil_stock_oil_type_id_foreign` FOREIGN KEY (`oil_type_id`) REFERENCES `oil_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_vehicle`
--
ALTER TABLE `student_vehicle`
  ADD CONSTRAINT `student_vehicle_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_vehicle_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supervisors`
--
ALTER TABLE `supervisors`
  ADD CONSTRAINT `supervisors_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `supervisors_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trip_students`
--
ALTER TABLE `trip_students`
  ADD CONSTRAINT `trip_students_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trip_students_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trip_supervisors`
--
ALTER TABLE `trip_supervisors`
  ADD CONSTRAINT `trip_supervisors_supervisor_id_foreign` FOREIGN KEY (`supervisor_id`) REFERENCES `supervisors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trip_supervisors_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trip_vehicles`
--
ALTER TABLE `trip_vehicles`
  ADD CONSTRAINT `trip_vehicles_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `trip_vehicles_supervisor_id_foreign` FOREIGN KEY (`supervisor_id`) REFERENCES `supervisors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `trip_vehicles_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trip_vehicles_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vehicles_cost_center_id_foreign` FOREIGN KEY (`cost_center_id`) REFERENCES `cost_centers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vehicles_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vehicles_supervisor_id_foreign` FOREIGN KEY (`supervisor_id`) REFERENCES `supervisors` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
