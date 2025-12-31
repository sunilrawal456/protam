-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2025 at 05:23 AM
-- Server version: 10.11.15-MariaDB-cll-lve
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aknoknqq_protam_quoter`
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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Vidrios', NULL, NULL),
(2, 'Espaciador', '2025-09-09 07:38:53', '2025-09-09 07:38:53'),
(3, 'Terminaciones', '2025-09-09 07:39:05', '2025-09-09 07:39:05'),
(4, 'Perforado', '2025-09-09 07:39:15', '2025-09-09 07:39:15');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `colors`
--

INSERT INTO `colors` (`id`, `name`, `created_at`, `updated_at`) VALUES
(11, 'Red', '2025-08-28 23:59:17', '2025-08-28 23:59:17'),
(12, 'Black', '2025-08-28 23:59:25', '2025-08-28 23:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `commune` varchar(255) DEFAULT NULL,
  `price_factor` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuts`
--

CREATE TABLE `cuts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cuts`
--

INSERT INTO `cuts` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Perforado normal', '2025-08-28 07:43:35', '2025-08-28 07:43:35'),
(2, 'Perforado avellanado', '2025-08-28 07:43:35', '2025-08-28 07:43:35'),
(3, 'Destajado normal', '2025-08-28 07:43:35', '2025-08-28 07:43:35'),
(4, 'Destajado central', '2025-08-28 07:43:35', '2025-08-28 07:43:35'),
(5, 'Perforado', '2025-08-28 08:09:36', '2025-08-28 08:09:36');

-- --------------------------------------------------------

--
-- Table structure for table `cuts_details`
--

CREATE TABLE `cuts_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuts_id` int(11) DEFAULT NULL,
  `thickness` varchar(255) DEFAULT NULL,
  `protam_price` varchar(255) DEFAULT NULL,
  `provider_price` varchar(255) DEFAULT NULL,
  `no_of_cuts` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cuts_details`
--

INSERT INTO `cuts_details` (`id`, `cuts_id`, `thickness`, `protam_price`, `provider_price`, `no_of_cuts`, `created_at`, `updated_at`) VALUES
(1, 1, '4', NULL, NULL, NULL, '2025-08-28 07:43:35', '2025-10-16 00:25:26'),
(2, 1, '5', NULL, NULL, NULL, '2025-08-28 07:43:35', '2025-10-16 00:25:26'),
(3, 1, '6', NULL, NULL, NULL, '2025-08-28 07:43:35', '2025-10-16 00:25:26'),
(4, 1, '8', NULL, NULL, NULL, '2025-08-28 07:43:35', '2025-10-16 00:25:26'),
(5, 1, '10', NULL, NULL, NULL, '2025-08-28 07:43:35', '2025-10-16 00:25:26'),
(6, 1, '12', NULL, NULL, NULL, '2025-08-28 07:43:35', '2025-10-16 00:25:26'),
(21, 5, '4', '10059', '1000', NULL, '2025-08-28 08:09:36', '2025-09-09 03:34:00'),
(22, 5, '5', '10059', '1000', NULL, '2025-08-28 08:09:36', '2025-09-09 03:34:00'),
(23, 5, '6', '10059', '1000', NULL, '2025-08-28 08:09:36', '2025-09-09 03:34:00'),
(24, 5, '8', '10059', '1000', NULL, '2025-08-28 08:09:36', '2025-09-09 03:34:00'),
(25, 5, '10', '15559', '12000', NULL, '2025-08-28 08:09:36', '2025-09-09 03:34:00'),
(26, 5, '12', '15559', '12000', NULL, '2025-08-28 08:09:36', '2025-09-09 03:34:00'),
(27, 3, '5', NULL, NULL, NULL, '2025-09-01 00:32:30', '2025-10-16 00:25:26'),
(28, 3, '6', NULL, NULL, NULL, '2025-09-01 00:32:30', '2025-10-16 00:25:27'),
(29, 3, '8', NULL, NULL, NULL, '2025-09-01 00:32:30', '2025-10-16 00:25:27'),
(30, 3, '10', NULL, NULL, NULL, '2025-09-01 00:32:30', '2025-10-16 00:25:27'),
(31, 3, '12', NULL, NULL, NULL, '2025-09-01 00:32:30', '2025-10-16 00:25:27'),
(32, 2, '8', NULL, NULL, NULL, '2025-09-01 00:36:12', '2025-10-16 00:25:26'),
(33, 2, '10', NULL, NULL, NULL, '2025-09-01 00:36:12', '2025-10-16 00:25:26'),
(34, 2, '12', NULL, NULL, NULL, '2025-09-01 00:36:12', '2025-10-16 00:25:26'),
(35, 4, '4', NULL, NULL, NULL, '2025-09-01 00:44:26', '2025-10-16 00:25:27'),
(36, 4, '5', NULL, NULL, NULL, '2025-09-01 00:44:26', '2025-10-16 00:25:27'),
(37, 4, '6', NULL, NULL, NULL, '2025-09-01 00:44:26', '2025-10-16 00:25:27'),
(38, 4, '8', NULL, NULL, NULL, '2025-09-01 00:44:26', '2025-10-16 00:25:27'),
(39, 4, '10', NULL, NULL, NULL, '2025-09-01 00:44:26', '2025-10-16 00:25:27'),
(40, 4, '12', NULL, NULL, NULL, '2025-09-01 00:44:26', '2025-10-16 00:25:27');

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
-- Table structure for table `glass_types`
--

CREATE TABLE `glass_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `glass_types`
--

INSERT INTO `glass_types` (`id`, `name`, `category_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(151, 'Incoloro', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(152, 'Espejo', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(153, 'Semilla', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(154, 'Bronce', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(155, 'Mateluz', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(156, 'Templado', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(157, 'Laminado_templado', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(158, 'LowE_Eco', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(159, 'LowE_Plus', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(160, 'LowE_Plus_Templado', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(161, 'Laminado_33_1', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(162, 'Laminado_33_1_Blanco', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(163, 'Laminado_33_1_Negro', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(164, 'Laminado_44_1', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(165, 'Laminado_44_1_Blanco', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(166, 'Laminado_44_1_Negro', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(167, 'Laminado_55_1', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(168, 'Laminado_55_1_Blanco', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(169, 'Laminado_55_1_Negro', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(170, 'Laminado_66_1', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(171, 'Laminado_66_1_Blanco', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(172, 'Laminado_66_1_Negro', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(173, 'Laminado_33_2', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(174, 'Laminado_44_2', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(175, 'Laminado_55_2', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(176, 'Laminado_66_2', 'Vidrios', NULL, '2025-08-28 23:41:15', '2025-08-28 23:41:15'),
(177, 'Separador polisulfuro', 'Espaciador', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(178, 'Separador silicona estructural negra', 'Espaciador', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(179, 'Pulido brillante', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(180, 'Pulido brillante laminado_33_1', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(181, 'Pulido brillante laminado_44_1', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(182, 'Pulido brillante laminado_55_1', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(183, 'Pulido brillante laminado_66_1', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(184, 'Botado_Arista', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(185, 'Botado_Arista_x_TP', 'Terminaciones', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(186, 'Perforado normal', 'Perforado', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(187, 'Perforado avellanado', 'Perforado', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(188, 'Destajado normal', 'Perforado', NULL, '2025-10-16 00:25:26', '2025-10-16 00:25:26'),
(189, 'Destajado central', 'Perforado', NULL, '2025-10-16 00:25:27', '2025-10-16 00:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `glass_type_details`
--

CREATE TABLE `glass_type_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `glass_type_id` bigint(20) UNSIGNED NOT NULL,
  `thickness` varchar(255) NOT NULL,
  `provider_price` varchar(255) DEFAULT NULL,
  `protam_price` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `glass_type_details`
--

INSERT INTO `glass_type_details` (`id`, `glass_type_id`, `thickness`, `provider_price`, `protam_price`, `created_at`, `updated_at`) VALUES
(9, 153, '3.4', '14500', '18125', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(10, 154, '4', '16300', '20375', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(11, 154, '5', '20200', '25250', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(33, 161, '6', '21170', '23859', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(34, 162, '6', '49400', '61750', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(35, 163, '6', '49400', '61750', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(36, 164, '8', '26889', '29314', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(37, 165, '8', '50600', '63250', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(38, 166, '8', '50600', '63250', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(39, 167, '10', '33333', '35177', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(40, 168, '10', '53400', '66750', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(41, 169, '10', '53400', '66750', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(42, 170, '12', '45442', '45542', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(43, 171, '12', '45442', '56803', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(44, 172, '12', '45442', '56803', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(45, 173, '6', '0', '0', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(46, 174, '8', '0', '0', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(47, 175, '10', '0', '0', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(48, 176, '12', '0', '0', '2025-08-28 23:41:15', '2025-10-16 00:37:47'),
(55, 155, '4', '16623', '18936', '2025-09-01 00:36:55', '2025-10-16 00:37:47'),
(56, 155, '5', '24769', '25023', '2025-09-01 00:36:55', '2025-10-16 00:37:47'),
(57, 155, '6', '27597', '29065', '2025-09-01 00:36:55', '2025-10-16 00:37:47'),
(58, 158, '5', '19100', '20588', '2025-09-01 00:37:34', '2025-10-16 00:37:47'),
(59, 158, '6', '23000', '23093', '2025-09-01 00:37:34', '2025-10-16 00:37:47'),
(68, 156, '4', '15930', '16517', '2025-09-03 03:47:34', '2025-09-09 01:33:35'),
(69, 156, '5', '18845', '20391', '2025-09-03 03:47:34', '2025-10-16 00:37:47'),
(70, 156, '6', '22373', '24716', '2025-09-03 03:47:34', '2025-10-16 00:37:47'),
(71, 156, '8', '29810', '31626', '2025-09-03 03:47:34', '2025-10-16 00:37:47'),
(72, 156, '10', '36608', '38969', '2025-09-03 03:47:34', '2025-10-16 00:37:47'),
(73, 156, '12', '50400', '51547', '2025-09-03 03:47:34', '2025-10-16 00:37:47'),
(76, 152, '4', '22300', '27875', '2025-09-03 03:47:49', '2025-10-16 00:37:47'),
(77, 152, '5', '25300', '31625', '2025-09-03 03:47:49', '2025-10-16 00:37:47'),
(78, 160, '5', '26737', '33421', '2025-09-09 01:33:53', '2025-10-16 00:37:47'),
(79, 160, '6', '30795', '38494', '2025-09-09 01:33:53', '2025-10-16 00:37:47'),
(80, 157, '8', '47860', '59825', '2025-09-09 01:34:33', '2025-10-16 00:37:47'),
(81, 157, '10', '53690', '67113', '2025-09-09 01:34:33', '2025-10-16 00:37:47'),
(82, 157, '13.52', '64746', '80933', '2025-09-09 01:34:33', '2025-10-16 00:37:47'),
(83, 157, '17.52', '79620', '99525', '2025-09-09 01:34:33', '2025-10-16 00:37:47'),
(84, 157, '21.52', '93216', '116520', '2025-09-09 01:34:33', '2025-10-16 00:37:47'),
(85, 159, '4', '25532', '28085', '2025-09-09 01:34:38', '2025-10-16 00:37:47'),
(86, 159, '5', '30366', '33403', '2025-09-09 01:34:38', '2025-10-16 00:37:47'),
(87, 159, '6', '34050', '37455', '2025-09-09 01:34:38', '2025-10-16 00:37:47'),
(88, 156, '446,2', '15930', '16517', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(89, 177, '6', '2182', '2266', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(90, 177, '8', '2182', '2266', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(91, 177, '10', '2182', '2266', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(92, 177, '12', '2182', '2266', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(93, 177, '13', '0', '0', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(94, 177, '15', '2250', '3146', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(95, 178, '6', '2545', '3388', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(96, 178, '8', '2545', '3388', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(97, 178, '10', '2545', '3388', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(98, 178, '12', '2545', '3388', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(99, 178, '13', '0', '0', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(100, 178, '15', '3636', '4638', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(101, 178, '19', '0', '0', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(102, 178, '20', '0', '0', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(103, 179, '4', '0', '821', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(104, 179, '5', '0', '821', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(105, 179, '6', '0', '821', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(106, 179, '8', '0', '1137', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(107, 179, '10', '0', '1137', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(108, 179, '12', '0', '1137', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(109, 179, '15', '0', '2558', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(110, 179, '16', '0', '2558', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(111, 179, '17', '0', '2558', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(112, 179, '18', '0', '2558', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(113, 179, '19', '0', '2558', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(114, 180, '6', '0', '1295', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(115, 181, '8', '0', '1484', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(116, 182, '10', '0', '1674', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(117, 183, '12', '0', '1863', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(118, 184, '4', '0', '169', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(119, 184, '5', '0', '169', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(120, 184, '6', '0', '169', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(121, 184, '8', '0', '564', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(122, 184, '10', '0', '564', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(123, 184, '12', '0', '564', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(124, 185, '4', '0', '338', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(125, 185, '5', '0', '338', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(126, 185, '6', '0', '338', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(127, 186, '4', '0', '884', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(128, 186, '5', '0', '884', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(129, 186, '6', '0', '884', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(130, 186, '8', '0', '884', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(131, 186, '10', '0', '884', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(132, 186, '12', '0', '884', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(133, 187, '8', '500', '1945', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(134, 187, '10', '500', '1945', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(135, 187, '12', '500', '1945', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(136, 188, '5', '1000', '1416', '2025-10-16 00:25:26', '2025-10-16 00:37:47'),
(137, 188, '6', '1000', '1416', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(138, 188, '8', '1000', '1416', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(139, 188, '10', '1000', '1416', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(140, 188, '12', '1000', '1416', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(141, 189, '4', '1000', '10059', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(142, 189, '5', '1000', '10059', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(143, 189, '6', '1000', '10059', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(144, 189, '8', '1000', '10059', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(145, 189, '10', '12000', '15559', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(146, 189, '12', '12000', '15559', '2025-10-16 00:25:27', '2025-10-16 00:37:47'),
(154, 151, '4', '6900', '7111', '2025-10-16 01:01:25', '2025-10-16 01:01:25'),
(155, 151, '5', '8800', '9359', '2025-10-16 01:01:25', '2025-10-16 01:01:25'),
(156, 151, '6', '11221', '11894', '2025-10-16 01:01:25', '2025-10-16 01:01:25'),
(157, 151, '8', '14867', '17445', '2025-10-16 01:01:25', '2025-10-16 01:01:25'),
(158, 151, '10', '17935', '22203', '2025-10-16 01:01:25', '2025-10-16 01:01:25'),
(159, 151, '12', '24481', '29781', '2025-10-16 01:01:25', '2025-10-16 01:01:25');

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
(4, '2025_07_15_070500_add_user_type_to_users_table', 1),
(5, '2025_07_15_123628_create_customers_table', 1),
(6, '2025_07_16_112304_create_categories_table', 1),
(7, '2025_07_16_121732_create_second_subcategories_table', 1),
(8, '2025_07_18_045311_create_products_table', 1),
(9, '2025_07_18_051400_add_last_name_to_users_table', 2),
(10, '2025_07_18_051538_add_user_name_to_users_table', 3),
(11, '2025_07_18_051712_add_company_name_to_users_table', 4),
(12, '2025_07_18_051932_add_tax_id_to_users_table', 5),
(13, '2025_07_18_052057_add_address_to_users_table', 6),
(14, '2025_07_18_052248_add_commune_to_users_table', 7),
(15, '2025_07_18_052349_add_prime_factor_to_users_table', 8),
(16, '2025_07_18_065652_create_thicknesses_table', 9),
(17, '2025_07_18_093741_create_quotes_table', 10),
(18, '2025_07_18_100904_add_element_to_quotes_table', 11),
(19, '2025_07_18_101905_add_height_to_quotes_table', 11),
(20, '2025_07_18_101923_add_width_to_quotes_table', 11),
(21, '2025_07_18_115505_add_price_to_quotes_table', 12),
(22, '2025_07_18_131139_add_delivery_to_quotes_table', 13),
(23, '2025_07_22_133153_create_glass_types_table', 13),
(24, '2025_07_22_133342_create_glass_type_details_table', 14),
(25, '2025_07_23_061541_create_spacers_table', 15),
(26, '2025_07_23_062654_create_spacer_categories_table', 16),
(27, '2025_07_23_104712_create_terminations_table', 17),
(28, '2025_07_23_104738_create_termination_details_table', 17),
(29, '2025_07_23_115624_create_cuts_table', 18),
(30, '2025_07_23_115650_create_cuts_details_table', 18),
(31, '2025_07_23_120855_add_no_of_cuts_to_cuts_details_table', 18),
(32, '2025_07_23_130144_create_colors_table', 19),
(33, '2025_07_24_091647_create_pieceds_table', 20),
(34, '2025_07_24_091703_create_pieced_type_details_table', 20),
(35, '2025_07_25_045836_create_quote_amounts_table', 21),
(36, '2025_07_25_045851_create_quotes_table', 22),
(37, '2025_07_28_053657_create_quotation_customer_details_table', 23),
(38, '2025_07_28_060911_add__customerquotedetail_id_to_quote_amounts_table', 24),
(39, '2025_07_28_061525_add_customerquotedetail_id_to_quotes_table', 25),
(40, '2025_07_28_075037_add_customer_id_to_quotes_table', 26),
(41, '2025_07_28_085437_add_customer_id_to_quote_amounts_table', 27),
(42, '2025_07_29_090344_add_category_id_to_glass_type_details_table', 28),
(43, '2025_07_29_091343_add_category_id_to_glass_type_details_table', 29),
(44, '2025_07_29_101607_add_no_of_cuts_to_pieced_type_details_table', 30),
(45, '2025_07_29_125526_add_piecedthickness_to_quotes_table', 31),
(46, '2025_07_29_125839_add_circularcut_to_quotes_table', 32),
(47, '2025_07_29_130116_add_circularthickness_to_quotes_table', 33),
(48, '2025_07_30_122649_add_decrypt_passward_to_users_table', 34),
(49, '2025_08_22_053243_add_duplicate_status_to_quotes_table', 34);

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
-- Table structure for table `pieceds`
--

CREATE TABLE `pieceds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pieceds`
--

INSERT INTO `pieceds` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Perforado normal', '2025-08-28 06:45:05', '2025-08-28 06:45:05'),
(2, 'Perforado avellanado', '2025-08-28 06:45:05', '2025-08-28 06:45:05'),
(3, 'Destajado normal', '2025-08-28 06:45:05', '2025-08-28 06:45:05'),
(4, 'Destajado central', '2025-08-28 06:45:05', '2025-08-28 06:45:05'),
(5, 'Perforado', '2025-08-28 08:09:36', '2025-08-28 08:09:36');

-- --------------------------------------------------------

--
-- Table structure for table `pieced_type_details`
--

CREATE TABLE `pieced_type_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pieced_id` int(11) DEFAULT NULL COMMENT 'pieced_id  ',
  `thickness` varchar(255) DEFAULT NULL,
  `protam_price` varchar(255) DEFAULT NULL,
  `provider_price` varchar(255) DEFAULT NULL,
  `no_of_cuts` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pieced_type_details`
--

INSERT INTO `pieced_type_details` (`id`, `pieced_id`, `thickness`, `protam_price`, `provider_price`, `no_of_cuts`, `created_at`, `updated_at`) VALUES
(27, 1, '4', NULL, NULL, NULL, '2025-09-01 00:12:48', '2025-10-16 00:25:26'),
(28, 1, '5', NULL, NULL, NULL, '2025-09-01 00:12:48', '2025-10-16 00:25:26'),
(29, 1, '6', NULL, NULL, NULL, '2025-09-01 00:12:48', '2025-10-16 00:25:26'),
(30, 1, '8', NULL, NULL, NULL, '2025-09-01 00:12:48', '2025-10-16 00:25:26'),
(31, 1, '10', NULL, NULL, NULL, '2025-09-01 00:12:48', '2025-10-16 00:25:26'),
(32, 1, '12', NULL, NULL, NULL, '2025-09-01 00:12:48', '2025-10-16 00:25:26'),
(33, 5, '4', '10059', '1000', NULL, '2025-09-01 00:32:20', '2025-09-09 03:34:00'),
(34, 5, '5', '10059', '1000', NULL, '2025-09-01 00:32:20', '2025-09-09 03:34:00'),
(35, 5, '6', '10059', '1000', NULL, '2025-09-01 00:32:20', '2025-09-09 03:34:00'),
(36, 5, '8', '10059', '1000', NULL, '2025-09-01 00:32:20', '2025-09-09 03:34:00'),
(37, 5, '10', '15559', '12000', NULL, '2025-09-01 00:32:20', '2025-09-09 03:34:00'),
(38, 5, '12', '15559', '12000', NULL, '2025-09-01 00:32:20', '2025-09-09 03:34:00'),
(66, 2, '8', NULL, NULL, NULL, '2025-09-03 02:04:34', '2025-10-16 00:25:26'),
(67, 2, '10', NULL, NULL, NULL, '2025-09-03 02:04:34', '2025-10-16 00:25:26'),
(68, 2, '12', NULL, NULL, NULL, '2025-09-03 02:04:34', '2025-10-16 00:25:26'),
(69, 3, '5', NULL, NULL, NULL, '2025-09-03 03:32:42', '2025-10-16 00:25:26'),
(70, 3, '6', NULL, NULL, NULL, '2025-09-03 03:32:42', '2025-10-16 00:25:27'),
(71, 3, '8', NULL, NULL, NULL, '2025-09-03 03:32:42', '2025-10-16 00:25:27'),
(72, 3, '10', NULL, NULL, NULL, '2025-09-03 03:32:42', '2025-10-16 00:25:27'),
(73, 3, '12', NULL, NULL, NULL, '2025-09-03 03:32:42', '2025-10-16 00:25:27'),
(74, 4, '4', NULL, NULL, NULL, '2025-09-09 02:18:20', '2025-10-16 00:25:27'),
(75, 4, '5', NULL, NULL, NULL, '2025-09-09 02:18:20', '2025-10-16 00:25:27'),
(76, 4, '6', NULL, NULL, NULL, '2025-09-09 02:18:20', '2025-10-16 00:25:27'),
(77, 4, '8', NULL, NULL, NULL, '2025-09-09 02:18:20', '2025-10-16 00:25:27'),
(78, 4, '10', NULL, NULL, NULL, '2025-09-09 02:18:20', '2025-10-16 00:25:27'),
(79, 4, '12', NULL, NULL, NULL, '2025-09-09 02:18:20', '2025-10-16 00:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `glass_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `glass_type`, `created_at`, `updated_at`) VALUES
(5, 1, 'Incoloro', 'A', '2025-07-18 01:06:08', '2025-07-18 01:06:08'),
(6, 1, 'Mateluz', 'A', '2025-07-18 01:07:40', '2025-07-18 01:07:40'),
(7, 1, 'Templado', 'A', '2025-07-18 01:07:55', '2025-07-18 01:07:55'),
(8, 1, 'Laminado_templado', 'A', '2025-07-18 01:08:52', '2025-07-18 01:08:52'),
(9, 1, 'LowE_Eco', 'A', '2025-07-18 01:10:01', '2025-07-18 01:10:01'),
(10, 1, 'Laminado_33_1', 'A', '2025-07-18 01:10:19', '2025-07-18 01:10:19'),
(11, 1, 'Laminado_44_1', 'A', '2025-07-18 01:10:46', '2025-07-18 01:10:46'),
(12, 1, 'Laminado_55_1', 'A', '2025-07-18 01:11:10', '2025-07-18 01:11:10'),
(13, 1, 'Laminado_66_1', 'A', '2025-07-18 01:11:25', '2025-07-18 01:11:25'),
(14, 1, 'Laminado_33_2', 'A', '2025-07-18 01:12:08', '2025-07-18 01:12:08'),
(15, 1, 'Laminado_44_2', 'A', '2025-07-18 01:12:32', '2025-07-18 01:12:32'),
(16, 1, 'Laminado_55_2', 'A', '2025-07-18 01:12:45', '2025-07-18 01:12:45'),
(17, 1, 'Laminado_66_2', 'A', '2025-07-18 01:13:01', '2025-07-18 01:13:01'),
(18, 1, 'LowE_Plus', 'A', '2025-07-18 01:13:46', '2025-07-18 01:48:10'),
(19, 2, 'Incoloro', 'A', '2025-07-21 01:19:10', '2025-07-21 01:19:10'),
(21, NULL, 'colorless', NULL, '2025-07-22 08:20:14', '2025-07-22 08:20:14');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_customer_details`
--

CREATE TABLE `quotation_customer_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `construction_site` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `budget` varchar(255) DEFAULT NULL,
  `version` varchar(255) DEFAULT NULL,
  `quote_date` varchar(255) DEFAULT NULL,
  `folio` varchar(255) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotes`
--

CREATE TABLE `quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quotation_id` int(11) DEFAULT NULL COMMENT 'QUTATION ID ',
  `customer_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `company` varchar(255) NOT NULL,
  `construction_site` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `budget` varchar(255) NOT NULL,
  `version` varchar(255) NOT NULL,
  `quote_date` date NOT NULL,
  `folio` varchar(255) NOT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `height` int(11) DEFAULT NULL,
  `width` int(11) DEFAULT NULL,
  `delivery` varchar(255) DEFAULT NULL,
  `termination` varchar(255) DEFAULT NULL,
  `element` varchar(255) DEFAULT NULL COMMENT '1=glass,2=thermopannel',
  `glass_A` varchar(255) DEFAULT NULL,
  `glass_A_thickness` varchar(255) DEFAULT NULL,
  `glass_B` varchar(255) DEFAULT NULL,
  `glass_B_thickness` varchar(255) DEFAULT NULL,
  `separator` varchar(255) DEFAULT NULL,
  `thickness_separator` varchar(255) DEFAULT NULL,
  `color_separator` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `drilling` varchar(255) DEFAULT NULL,
  `no_of_drilling` varchar(255) DEFAULT NULL,
  `pieced` varchar(255) DEFAULT NULL,
  `piecedthickness` varchar(255) DEFAULT NULL,
  `no_of_pieced` varchar(255) DEFAULT NULL,
  `circularcut` varchar(255) DEFAULT NULL,
  `circularthickness` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotes`
--

INSERT INTO `quotes` (`id`, `quotation_id`, `customer_id`, `name`, `company`, `construction_site`, `address`, `budget`, `version`, `quote_date`, `folio`, `supervisor`, `amount`, `height`, `width`, `delivery`, `termination`, `element`, `glass_A`, `glass_A_thickness`, `glass_B`, `glass_B_thickness`, `separator`, `thickness_separator`, `color_separator`, `price`, `drilling`, `no_of_drilling`, `pieced`, `piecedthickness`, `no_of_pieced`, `circularcut`, `circularthickness`, `created_at`, `updated_at`) VALUES
(1, 1001, 11, 'test', 'ABC PVT.LTD', 'MHOW', 'MHOW', '10000', 'v1', '2025-08-29', 'folio', 'test supervisor', '8900', 1000, 1000, 'Construction Site', '4', '1', '155', '5', NULL, NULL, NULL, NULL, NULL, '28110.00', NULL, NULL, '1', '5', NULL, '3', '5', '2025-08-29 00:44:38', '2025-08-29 00:44:38'),
(2, 1002, 11, 'ABCD', 'sunil test', 'test contruction site', 'test contruction site', '10000', 'v1', '2025-09-01', 'folio', 'test supervisor', '1010', 1000, 1000, 'Factory', '6', '1', '161', '6', NULL, NULL, NULL, NULL, NULL, '24028.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-01 02:07:31', '2025-09-01 02:07:31'),
(3, 1003, 11, 'ABC', 'test company', 'test site', 'test site', '10000', 'v1', '2025-10-16', 'Folio', 'wd', '2000', 1000, 1000, 'Construction Site', '4', '1', '164', '8', NULL, NULL, NULL, NULL, NULL, '49432.00', NULL, NULL, '5', '8', NULL, '5', '8', '2025-10-16 01:02:46', '2025-10-16 01:02:46'),
(4, 1002, 11, 'ABCD', 'sunil test', 'test contruction site', 'test contruction site', '10000', 'v1', '2025-09-01', 'folio', 'test supervisor', '1010', 1000, 1000, 'Factory', '1', '1', '168', '10', NULL, NULL, NULL, NULL, 'Black', '82309.00', NULL, NULL, '5', '10', NULL, NULL, NULL, '2025-10-16 01:23:29', '2025-10-16 01:23:29'),
(5, 1003, 11, 'ABC', 'test company', 'test site', 'test site', '10000', 'v1', '2025-10-16', 'Folio', 'wd', '2000', 1000, 1000, 'Construction Site', '3', '1', '169', '10', NULL, NULL, NULL, NULL, 'Black', '97868.00', NULL, NULL, '5', '10', NULL, '5', '10', '2025-10-16 01:24:32', '2025-10-16 01:24:32'),
(9, 1002, 11, 'ABCD', 'sunil test', 'test contruction site', 'test contruction site', '10000', 'v1', '2025-09-01', 'folio', 'test supervisor', '1010', 1000, 1000, 'Factory', '1', '1', '154', '5', NULL, NULL, NULL, NULL, 'Black', '35309.00', NULL, NULL, '5', '5', NULL, NULL, NULL, '2025-10-16 02:23:11', '2025-10-16 02:23:11');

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
('5jJ7NgdOoGLgXdMHkWuikcdZr6lxpZEjEGuopumK', NULL, '182.70.255.17', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic3NNdDFxZWhUcFJ5N3dhSUc0YW5ETVpqNkljSEFBQXp3WVJSS0s4diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Njk6Imh0dHBzOi8vd29yay5tb2JpZHVkZXMuaW4vT00vUHJvdGFtL2Fzc2V0cy9qcy9ib290c3RyYXAuYnVuZGxlLm1pbi5qcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765188028);

-- --------------------------------------------------------

--
-- Table structure for table `spacers`
--

CREATE TABLE `spacers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `spacer_category_id` int(11) DEFAULT NULL,
  `thickness` varchar(255) DEFAULT NULL,
  `protam_price` varchar(255) DEFAULT NULL,
  `provider_price` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spacers`
--

INSERT INTO `spacers` (`id`, `spacer_category_id`, `thickness`, `protam_price`, `provider_price`, `created_at`, `updated_at`) VALUES
(47, 2, '6', '3387', '2545', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(48, 2, '8', '3387', '2545', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(49, 2, '10', '3387', '2545', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(50, 2, '12', '3387', '2545', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(51, 2, '15', '4638', '3636', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(52, 2, '19', 'A PEDIDO', 'A PEDIDO', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(53, 2, '20', 'A PEDIDO', 'A PEDIDO', '2025-09-02 06:52:35', '2025-09-02 06:52:35'),
(54, 1, '6', '2265', '2181', '2025-09-02 06:53:24', '2025-09-02 06:53:24'),
(55, 1, '8', '2265', '2181', '2025-09-02 06:53:24', '2025-09-02 06:53:24'),
(56, 1, '10', '2265', '2181', '2025-09-02 06:53:24', '2025-09-02 06:53:24'),
(57, 1, '12', '2265', '2181', '2025-09-02 06:53:24', '2025-09-02 06:53:24'),
(58, 1, '15', '3146', '2250', '2025-09-02 06:53:24', '2025-09-02 06:53:24'),
(75, 6, '6', '3387', '2545', '2025-09-09 01:29:20', '2025-09-09 03:27:23'),
(76, 6, '8', '3387', '2545', '2025-09-09 01:29:20', '2025-09-09 03:27:23'),
(77, 6, '10', '3387', '2545', '2025-09-09 01:29:20', '2025-09-09 03:27:23'),
(78, 6, '12', '3387', '2545', '2025-09-09 01:29:20', '2025-09-09 03:27:23'),
(79, 6, '13', NULL, NULL, '2025-09-09 01:29:20', '2025-09-09 01:29:20'),
(80, 6, '15', '4638', '3636', '2025-09-09 01:29:20', '2025-09-09 03:27:23'),
(81, 6, '19', NULL, NULL, '2025-09-09 01:29:20', '2025-09-09 01:29:20'),
(82, 6, '20', NULL, NULL, '2025-09-09 01:29:20', '2025-09-09 01:29:20'),
(83, 7, '6', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(84, 7, '8', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(85, 7, '10', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(86, 7, '12', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(87, 7, '13', NULL, NULL, '2025-09-09 03:32:20', '2025-09-09 03:32:20'),
(88, 7, '15', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(89, 8, '6', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(90, 8, '8', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(91, 8, '10', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(92, 8, '12', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(93, 8, '13', NULL, NULL, '2025-09-09 03:32:20', '2025-09-09 03:32:20'),
(94, 8, '15', NULL, NULL, '2025-09-09 03:32:20', '2025-10-16 00:25:26'),
(95, 8, '19', NULL, NULL, '2025-09-09 03:32:20', '2025-09-09 03:32:20'),
(96, 8, '20', NULL, NULL, '2025-09-09 03:32:20', '2025-09-09 03:32:20');

-- --------------------------------------------------------

--
-- Table structure for table `spacer_categories`
--

CREATE TABLE `spacer_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spacer_categories`
--

INSERT INTO `spacer_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Alum (Sep.PSF)', '2025-08-28 08:01:41', '2025-09-02 06:53:24'),
(2, 'Sep SEN (Silicona)', '2025-08-28 08:01:42', '2025-09-02 06:52:35'),
(6, 'Espaciador', '2025-09-09 01:29:20', '2025-09-09 01:29:20'),
(7, 'Separador polisulfuro', '2025-09-09 03:32:20', '2025-09-09 03:32:20'),
(8, 'Separador silicona estructural negra', '2025-09-09 03:32:20', '2025-09-09 03:32:20');

-- --------------------------------------------------------

--
-- Table structure for table `terminations`
--

CREATE TABLE `terminations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terminations`
--

INSERT INTO `terminations` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Pulido brillante', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(2, 'Pulido brillante laminado_33_1', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(3, 'Pulido brillante laminado_44_1', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(4, 'Pulido brillante laminado_55_1', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(5, 'Pulido brillante laminado_66_1', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(6, 'Botado_Arista', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(7, 'Botado_Arista_x_TP', '2025-08-28 06:26:03', '2025-08-28 06:26:03'),
(11, 'Terminaciones', '2025-09-09 01:29:20', '2025-09-09 01:29:20');

-- --------------------------------------------------------

--
-- Table structure for table `termination_details`
--

CREATE TABLE `termination_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `termination_id` int(11) DEFAULT NULL,
  `thickness` varchar(255) DEFAULT NULL,
  `protam_price` varchar(255) DEFAULT NULL,
  `provider_price` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `termination_details`
--

INSERT INTO `termination_details` (`id`, `termination_id`, `thickness`, `protam_price`, `provider_price`, `created_at`, `updated_at`) VALUES
(1, 1, '4', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(2, 1, '5', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(3, 1, '6', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(4, 1, '8', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(5, 1, '10', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(6, 1, '12', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(7, 1, '15', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(8, 1, '16', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(9, 1, '17', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(10, 1, '18', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(11, 1, '19', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(14, 4, '10', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(16, 6, '4', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(17, 6, '5', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(18, 6, '6', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(19, 6, '8', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(20, 6, '10', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(21, 6, '12', NULL, NULL, '2025-08-28 06:26:03', '2025-10-16 00:25:26'),
(36, 2, '6', NULL, NULL, '2025-09-01 00:06:34', '2025-10-16 00:25:26'),
(37, 7, '4', NULL, NULL, '2025-09-01 00:13:26', '2025-10-16 00:25:26'),
(38, 7, '5', NULL, NULL, '2025-09-01 00:13:26', '2025-10-16 00:25:26'),
(39, 7, '6', NULL, NULL, '2025-09-01 00:13:26', '2025-10-16 00:25:26'),
(40, 3, '8', NULL, NULL, '2025-09-01 00:34:05', '2025-10-16 00:25:26'),
(41, 5, '12', NULL, NULL, '2025-09-01 00:35:53', '2025-10-16 00:25:26'),
(64, 11, '4', '338', '0', '2025-09-09 01:29:20', '2025-09-09 03:32:20'),
(65, 11, '5', '338', '0', '2025-09-09 01:29:20', '2025-09-09 03:32:20'),
(66, 11, '6', '338', '0', '2025-09-09 01:29:20', '2025-09-09 03:32:20'),
(67, 11, '8', '564', '0', '2025-09-09 01:29:20', '2025-09-09 03:32:20'),
(68, 11, '10', '564', '0', '2025-09-09 01:29:20', '2025-09-09 03:32:20'),
(69, 11, '12', '564', '0', '2025-09-09 01:29:20', '2025-09-09 03:32:20'),
(70, 11, '15', '2558', '0', '2025-09-09 01:29:20', '2025-09-09 01:33:35'),
(71, 11, '16', '2558', '0', '2025-09-09 01:29:20', '2025-09-09 01:33:35'),
(72, 11, '17', '2558', '0', '2025-09-09 01:29:20', '2025-09-09 01:33:35'),
(73, 11, '18', '2558', '0', '2025-09-09 01:29:20', '2025-09-09 01:33:35'),
(74, 11, '19', '2558', '0', '2025-09-09 01:29:20', '2025-09-09 01:33:35');

-- --------------------------------------------------------

--
-- Table structure for table `thicknesses`
--

CREATE TABLE `thicknesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) DEFAULT NULL,
  `thickness` varchar(255) DEFAULT NULL,
  `protam_price` varchar(255) DEFAULT NULL,
  `provider_price` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thicknesses`
--

INSERT INTO `thicknesses` (`id`, `product_id`, `thickness`, `protam_price`, `provider_price`, `created_at`, `updated_at`) VALUES
(1, 5, '4', '7,111', '6,900', '2025-07-18 02:27:18', '2025-07-18 02:27:18'),
(2, 5, '5', '9,359', '8,800', '2025-07-18 03:28:46', '2025-07-18 03:28:46'),
(3, 5, '6', '11,894', '11,221', '2025-07-18 03:29:58', '2025-07-18 03:29:58'),
(4, 5, '8', '17,445', '14,867', '2025-07-18 03:30:52', '2025-07-18 03:30:52'),
(5, 5, '10', '22,203', '17,935', '2025-07-18 03:31:38', '2025-07-18 03:31:38'),
(6, 5, '12', '29,781', '24,481', '2025-07-18 03:32:16', '2025-07-18 03:38:53'),
(7, 10, '6', '23,859', '21,170', '2025-07-18 03:40:31', '2025-07-18 03:40:31'),
(8, 14, '6', NULL, NULL, '2025-07-18 03:44:51', '2025-07-18 03:44:51'),
(9, 11, '8', '29,314', '26,889', '2025-07-18 04:00:42', '2025-07-18 04:00:42'),
(10, 18, '4', '28,085', '25,532', '2025-07-18 05:36:47', '2025-07-18 05:36:47'),
(11, 18, '5', '33,403', '30,336', '2025-07-18 06:21:34', '2025-07-18 06:21:34'),
(12, 18, '6', '37,455', '34,050', '2025-07-18 06:22:33', '2025-07-18 06:22:33'),
(13, 19, '4', '7,111', '6,900', '2025-07-21 01:20:13', '2025-07-21 01:20:13'),
(14, 19, '5', '9,359', '8,800', '2025-07-21 01:25:19', '2025-07-21 01:25:19'),
(15, 19, '6', '11,894', '11,221', '2025-07-21 01:25:59', '2025-07-21 01:25:59'),
(16, 19, '8', '17,445', '14,867', '2025-07-21 01:27:48', '2025-07-21 01:27:48'),
(17, 19, '10', '22,203', '17,935', '2025-07-21 01:30:05', '2025-07-21 01:30:05'),
(18, 19, '12', '29,781', '24,481', '2025-07-21 01:30:38', '2025-07-21 01:30:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT '0' COMMENT '2:customer,1:admin',
  `user_name` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `prime_factor` varchar(255) DEFAULT NULL,
  `commune` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `decrypt_password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `user_type`, `user_name`, `company_name`, `tax_id`, `prime_factor`, `commune`, `address`, `email`, `email_verified_at`, `password`, `decrypt_password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', NULL, '1', 'admin', NULL, NULL, NULL, NULL, NULL, 'admin@gmail.com', '2025-07-17 23:37:59', '$2y$12$lHv5OkSzb3cT2qovLvmlBOuLoNG7ktWRyhCYUjQdGeE8ZwaFXXcYO', NULL, '8tFmKBZBWnwqWnTONn3C2C3KTL9UR0PEALE3LRb9cKc2C9xbYxzKbQbJ0spY', '2025-07-17 23:37:59', '2025-07-17 23:37:59'),
(11, 'sunil', 'rawal', '2', 'sunil', 'sunil', '9856325876', '1', 'test', 'Indore', 'sunil@mail.com', NULL, '$2y$12$SH0708zDWkSnZv91nsVbzueItekSfQjAVJbeR5QaSxJtoggsqCzKW', NULL, NULL, '2025-08-29 00:23:02', '2025-09-01 00:46:04'),
(12, 'Matias', 'Strube', '2', 'mstrubee', 'Inversiones y Rentas Protam Uno Ltda.', '1383266381', '1', 'LO BARNECHEA', 'Camino Gran Vista 4436, Lo Barnechea', 'mstrubee@msn.com', NULL, '$2y$12$AFtPbwxB4T0N4Ks8x6Ga0.ILVRpGnXlxvvzqKyGDPmIGleJ95nA4q', NULL, NULL, '2025-09-02 06:56:54', '2025-09-02 06:56:54');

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cuts`
--
ALTER TABLE `cuts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cuts_details`
--
ALTER TABLE `cuts_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `glass_types`
--
ALTER TABLE `glass_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `glass_type_details`
--
ALTER TABLE `glass_type_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `glass_type_details_glass_type_id_foreign` (`glass_type_id`);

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
-- Indexes for table `pieceds`
--
ALTER TABLE `pieceds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pieced_type_details`
--
ALTER TABLE `pieced_type_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotation_customer_details`
--
ALTER TABLE `quotation_customer_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `spacers`
--
ALTER TABLE `spacers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `spacer_categories`
--
ALTER TABLE `spacer_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `terminations`
--
ALTER TABLE `terminations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `termination_details`
--
ALTER TABLE `termination_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `thicknesses`
--
ALTER TABLE `thicknesses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cuts`
--
ALTER TABLE `cuts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cuts_details`
--
ALTER TABLE `cuts_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `glass_types`
--
ALTER TABLE `glass_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT for table `glass_type_details`
--
ALTER TABLE `glass_type_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `pieceds`
--
ALTER TABLE `pieceds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pieced_type_details`
--
ALTER TABLE `pieced_type_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `quotation_customer_details`
--
ALTER TABLE `quotation_customer_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `spacers`
--
ALTER TABLE `spacers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `spacer_categories`
--
ALTER TABLE `spacer_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `terminations`
--
ALTER TABLE `terminations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `termination_details`
--
ALTER TABLE `termination_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `thicknesses`
--
ALTER TABLE `thicknesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `glass_type_details`
--
ALTER TABLE `glass_type_details`
  ADD CONSTRAINT `glass_type_details_glass_type_id_foreign` FOREIGN KEY (`glass_type_id`) REFERENCES `glass_types` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
