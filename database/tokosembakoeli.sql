-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 10, 2026 at 09:57 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tokosembakoeli`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

DROP TABLE IF EXISTS `galeri`;
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keygaleri` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"219ab861-9acf-45fe-9b6f-df83de3823f2\",\"displayName\":\"App\\\\Jobs\\\\TrainModelJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":600,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\TrainModelJob\",\"command\":\"O:22:\\\"App\\\\Jobs\\\\TrainModelJob\\\":0:{}\"},\"createdAt\":1784632918,\"delay\":null}', 0, NULL, 1784632918, 1784632918),
(2, 'default', '{\"uuid\":\"ddd4c86a-db25-41ed-a95e-96687faeb6d7\",\"displayName\":\"App\\\\Jobs\\\\TrainModelJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":600,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\TrainModelJob\",\"command\":\"O:22:\\\"App\\\\Jobs\\\\TrainModelJob\\\":0:{}\"},\"createdAt\":1784632972,\"delay\":null}', 0, NULL, 1784632972, 1784632972);

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Beras & Gandum', NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(2, 'Minyak & Mentega', NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(3, 'Gula & Garam', NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(4, 'Bumbu Dapur', NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(5, 'Minuman & Susu', NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(6, 'Mie & Makanan Instan', NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_20_214317_create_website_table', 1),
(5, '2026_07_20_214329_create_kategori_table', 1),
(6, '2026_07_20_214337_create_produk_table', 1),
(7, '2026_07_20_214836_create_transaksi_table', 1),
(8, '2026_07_20_220557_create_transaksi_detail_table', 1),
(9, '2026_07_20_220619_create_prediksi_penjualan_table', 1),
(10, '2026_07_20_220656_create_galeri_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prediksi_penjualan`
--

DROP TABLE IF EXISTS `prediksi_penjualan`;
CREATE TABLE IF NOT EXISTS `prediksi_penjualan` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `produk_id` bigint UNSIGNED DEFAULT NULL,
  `tanggal_prediksi` date DEFAULT NULL,
  `prediksi_rf` decimal(12,2) NOT NULL DEFAULT '0.00',
  `prediksi_xgb` decimal(12,2) NOT NULL DEFAULT '0.00',
  `mae_rf` decimal(12,2) DEFAULT NULL,
  `mae_xgb` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `prediksi_penjualan_produk_id_foreign` (`produk_id`)
) ENGINE=InnoDB AUTO_INCREMENT=148 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prediksi_penjualan`
--

INSERT INTO `prediksi_penjualan` (`id`, `produk_id`, `tanggal_prediksi`, `prediksi_rf`, `prediksi_xgb`, `mae_rf`, `mae_xgb`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-07-22', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:10', '2026-07-21 11:50:10'),
(2, 1, '2026-07-23', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:10', '2026-07-21 11:50:10'),
(3, 1, '2026-07-24', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(4, 1, '2026-07-25', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(5, 1, '2026-07-26', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(6, 1, '2026-07-27', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(7, 1, '2026-07-28', 0.94, 0.51, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(8, 2, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(9, 2, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(10, 2, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(11, 2, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:11', '2026-07-21 11:50:11'),
(12, 2, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(13, 2, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(14, 2, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(15, 3, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(16, 3, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(17, 3, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(18, 3, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(19, 3, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(20, 3, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(21, 3, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(22, 4, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(23, 4, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(24, 4, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:12', '2026-07-21 11:50:12'),
(25, 4, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(26, 4, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(27, 4, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(28, 4, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(29, 5, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(30, 5, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(31, 5, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(32, 5, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(33, 5, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(34, 5, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(35, 5, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:13', '2026-07-21 11:50:13'),
(36, 6, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(37, 6, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(38, 6, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(39, 6, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(40, 6, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(41, 6, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(42, 6, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(43, 7, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(44, 7, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(45, 7, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:14', '2026-07-21 11:50:14'),
(46, 7, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(47, 7, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(48, 7, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(49, 7, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(50, 8, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(51, 8, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(52, 8, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(53, 8, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(54, 8, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(55, 8, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(56, 8, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(57, 9, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:15', '2026-07-21 11:50:15'),
(58, 9, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(59, 9, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(60, 9, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(61, 9, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(62, 9, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(63, 9, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(64, 10, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(65, 10, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(66, 10, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(67, 10, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(68, 10, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:16', '2026-07-21 11:50:16'),
(69, 10, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(70, 10, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(71, 11, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(72, 11, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(73, 11, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(74, 11, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(75, 11, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(76, 11, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(77, 11, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(78, 12, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:17', '2026-07-21 11:50:17'),
(79, 12, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(80, 12, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(81, 12, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(82, 12, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(83, 12, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(84, 12, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(85, 13, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(86, 13, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(87, 13, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(88, 13, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(89, 13, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:18', '2026-07-21 11:50:18'),
(90, 13, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(91, 13, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(92, 14, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(93, 14, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(94, 14, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(95, 14, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(96, 14, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(97, 14, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(98, 14, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(99, 15, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(100, 15, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:19', '2026-07-21 11:50:19'),
(101, 15, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(102, 15, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(103, 15, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(104, 15, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(105, 15, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(106, 16, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(107, 16, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(108, 16, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(109, 16, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(110, 16, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:20', '2026-07-21 11:50:20'),
(111, 16, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(112, 16, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(113, 17, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(114, 17, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(115, 17, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(116, 17, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(117, 17, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(118, 17, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(119, 17, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(120, 18, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(121, 18, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:21', '2026-07-21 11:50:21'),
(122, 18, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(123, 18, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(124, 18, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(125, 18, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(126, 18, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(127, 19, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(128, 19, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(129, 19, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(130, 19, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(131, 19, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(132, 19, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(133, 19, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:22', '2026-07-21 11:50:22'),
(134, 20, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(135, 20, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(136, 20, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(137, 20, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(138, 20, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(139, 20, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(140, 20, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(141, 21, '2026-07-22', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(142, 21, '2026-07-23', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(143, 21, '2026-07-24', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:23', '2026-07-21 11:50:23'),
(144, 21, '2026-07-25', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:24', '2026-07-21 11:50:24'),
(145, 21, '2026-07-26', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:24', '2026-07-21 11:50:24'),
(146, 21, '2026-07-27', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:24', '2026-07-21 11:50:24'),
(147, 21, '2026-07-28', 1.98, 2.49, NULL, NULL, '2026-07-21 11:50:24', '2026-07-21 11:50:24');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
CREATE TABLE IF NOT EXISTS `produk` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id` bigint UNSIGNED DEFAULT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `hargamodal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `hargajual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stok` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stok_minimal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `foto` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produk_kategori_id_foreign` (`kategori_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `nama`, `deskripsi`, `hargamodal`, `hargajual`, `stok`, `stok_minimal`, `foto`, `created_at`, `updated_at`) VALUES
(1, 1, 'Beras Pandan Wangi 5kg', 'Beras Pandan Wangi super pulen berkualitas tinggi asli Cianjur.', 65000.00, 75000.00, 23.50, 5.00, NULL, '2026-07-20 15:11:03', '2026-07-21 07:40:12'),
(2, 1, 'Tepung Terigu Segitiga Biru 1kg', 'Tepung terigu protein sedang serbaguna untuk aneka kue dan gorengan.', 11000.00, 13000.00, 37.50, 8.00, NULL, '2026-07-20 15:11:03', '2026-07-21 07:40:12'),
(3, 1, 'Beras Merah Organik 1kg', 'Beras merah organik sehat kaya serat dan vitamin.', 22000.00, 26000.00, 15.00, 3.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(4, 1, 'Tepung Tapioka Rose Brand 500g', 'Tepung tapioka Rose Brand terbuat dari singkong pilihan berkualitas.', 6000.00, 7500.00, 30.00, 5.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(5, 2, 'Minyak Goreng Bimoli 2L', 'Minyak goreng kelapa sawit murni berkualitas tinggi.', 32000.00, 36500.00, 35.00, 6.00, NULL, '2026-07-20 15:11:03', '2026-07-21 09:14:15'),
(6, 2, 'Margarin Blue Band 200g', 'Mentega margarin serbaguna diperkaya vitamin untuk olesan dan memasak.', 8000.00, 9500.00, 49.50, 10.00, NULL, '2026-07-20 15:11:03', '2026-07-20 16:11:19'),
(7, 2, 'Minyak Goreng Filma 1L', 'Minyak goreng non-kolesterol diproses higienis.', 16500.00, 18500.00, 20.00, 5.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(8, 2, 'Mentega Wijsman 200g', 'Mentega kaleng mentega tawar premium rasa gurih aromatik.', 68000.00, 74000.00, 10.00, 2.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(9, 3, 'Gula Pasir Gulaku 1kg', 'Gula pasir kristal putih bersih alami produksi Gulaku.', 14000.00, 16000.00, 60.00, 12.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(10, 3, 'Garam Dapur Cap Kapal 250g', 'Garam dapur beryodium Cap Kapal penambah cita rasa masakan.', 2000.00, 3000.00, 100.00, 15.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(11, 3, 'Gula Merah Batok 1kg', 'Gula merah asli nira kelapa, manis gurih alami tanpa pengawet.', 18000.00, 21000.00, 18.00, 4.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(12, 4, 'Kecap Manis Bango 520ml', 'Kecap manis kental dari kedelai hitam pilihan.', 20000.00, 23500.00, 24.00, 5.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(13, 4, 'Saus Sambal ABC 335ml', 'Saus sambal pedas nikmat terbuat dari cabai segar pilihan.', 13000.00, 15000.00, 20.00, 5.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(14, 4, 'Penyedap Masako Rasa Ayam 250g', 'Bumbu ekstrak daging ayam berkualitas untuk masakan lezat.', 9000.00, 10500.00, 30.00, 6.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(15, 4, 'Merica Bubuk Ladaku Renceng', 'Merica bubuk murni Ladaku sasetan renceng isi 12.', 10000.00, 12000.00, 15.00, 3.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(16, 5, 'Teh Celup Sosro Isi 30', 'Teh celup Sosro dengan keharuman melati yang khas.', 5500.00, 6800.00, 35.00, 8.00, NULL, '2026-07-20 15:11:03', '2026-07-20 15:11:03'),
(17, 5, 'Kopi Kapal Api Spesial 165g', 'Kopi bubuk murni hitam Kapal Api dengan rasa mantap.', 12500.00, 14500.00, 28.00, 6.00, NULL, '2026-07-20 15:11:04', '2026-07-20 15:11:04'),
(18, 5, 'Frisian Flag Cokelat Kaleng 370g', 'Susu kental manis cokelat Frisian Flag kalengan.', 11000.00, 13000.00, 22.00, 4.00, NULL, '2026-07-20 15:11:04', '2026-07-20 15:11:04'),
(19, 6, 'Indomie Goreng Spesial', 'Mie instan goreng rasa spesial legendaris terfavorit.', 2700.00, 3200.00, 150.00, 20.00, NULL, '2026-07-20 15:11:04', '2026-07-20 15:11:04'),
(20, 6, 'Indomie Soto Mie', 'Mie instan kuah dengan rasa kuah soto khas Indonesia.', 2700.00, 3200.00, 120.00, 20.00, NULL, '2026-07-20 15:11:04', '2026-07-20 15:11:04'),
(21, 6, 'Sarden ABC Saus Cabai 155g', 'Ikan sarden kalengan saus cabai pedas kaya nutrisi.', 8500.00, 10500.00, 28.00, 4.00, NULL, '2026-07-20 15:11:04', '2026-07-21 12:21:39');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_stok`
--

DROP TABLE IF EXISTS `riwayat_stok`;
CREATE TABLE IF NOT EXISTS `riwayat_stok` (
  `id` int NOT NULL AUTO_INCREMENT,
  `produk_id` bigint UNSIGNED DEFAULT NULL,
  `stok_sebelum` decimal(10,0) NOT NULL,
  `jumlah_penambahan` decimal(10,0) NOT NULL DEFAULT '0',
  `stok_sesudah` decimal(10,0) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `produk_id` (`produk_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_stok`
--

INSERT INTO `riwayat_stok` (`id`, `produk_id`, `stok_sebelum`, `jumlah_penambahan`, `stok_sesudah`, `created_at`, `updated_at`) VALUES
(1, 21, 18, 10, 28, '2026-07-21 19:21:39', '2026-07-21 19:21:39');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `keuntungan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `bayar` decimal(10,0) DEFAULT NULL,
  `kembalian` decimal(10,0) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `hari` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bulan` int NOT NULL,
  `tahun` int NOT NULL,
  `is_weekend` tinyint(1) NOT NULL DEFAULT '0',
  `is_libur_nasional` tinyint(1) NOT NULL DEFAULT '0',
  `is_ramadhan` tinyint(1) NOT NULL DEFAULT '0',
  `is_idul_fitri` tinyint(1) NOT NULL DEFAULT '0',
  `is_idul_adha` tinyint(1) NOT NULL DEFAULT '0',
  `is_tahun_baru` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `total`, `keuntungan`, `bayar`, `kembalian`, `tanggal`, `hari`, `bulan`, `tahun`, `is_weekend`, `is_libur_nasional`, `is_ramadhan`, `is_idul_fitri`, `is_idul_adha`, `is_tahun_baru`, `created_at`, `updated_at`) VALUES
(2, 'TRX-20260721-0001', 70000.00, 10000.00, 100000, 30000, '2026-07-21', 'Selasa', 7, 2026, 0, 0, 0, 0, 0, 0, '2026-07-21 07:34:39', '2026-07-21 07:40:12');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_detail`
--

DROP TABLE IF EXISTS `transaksi_detail`;
CREATE TABLE IF NOT EXISTS `transaksi_detail` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaksi_id` bigint UNSIGNED NOT NULL,
  `produk_id` bigint UNSIGNED DEFAULT NULL,
  `hargamodal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `hargajual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `jumlah` decimal(12,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaksi_detail_transaksi_id_foreign` (`transaksi_id`),
  KEY `transaksi_detail_produk_id_foreign` (`produk_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`id`, `transaksi_id`, `produk_id`, `hargamodal`, `hargajual`, `jumlah`, `subtotal`, `created_at`, `updated_at`) VALUES
(5, 2, 1, 65000.00, 75000.00, 0.50, 37500.00, '2026-07-21 07:40:12', '2026-07-21 07:40:12'),
(6, 2, 2, 11000.00, 13000.00, 2.50, 32500.00, '2026-07-21 07:40:12', '2026-07-21 07:40:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'zetsu680@gmail.com', '2026-07-20 15:12:49', '$2y$12$aZD3/9cIHoOrxLm7B02b9uFMb5xmpqLm9mXeDNuUmKwYnxO1RetGq', 'admin', 'oHPwvESNny5lJ2Frkz3YOsIlOsQaLiZFkDaH3WkZSofaWuJfwx0eDZRNnUDB', '2026-07-20 15:11:03', '2026-07-21 09:21:33');

-- --------------------------------------------------------

--
-- Table structure for table `website`
--

DROP TABLE IF EXISTS `website`;
CREATE TABLE IF NOT EXISTS `website` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keyword` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `api` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website`
--

INSERT INTO `website` (`id`, `nama`, `deskripsi`, `keyword`, `alamat`, `icon`, `logo`, `api`) VALUES
(1, 'Toko Sembako Eli', 'Sembako Lengkap Berkualitas Terpercaya', 'toko sembako eli, agen sembako, sembako murah', 'Hamparan Perak', 'icon.png', 'logo.png', 'http://127.0.0.1:8001');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prediksi_penjualan`
--
ALTER TABLE `prediksi_penjualan`
  ADD CONSTRAINT `prediksi_penjualan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `riwayat_stok`
--
ALTER TABLE `riwayat_stok`
  ADD CONSTRAINT `riwayat_stok_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT;

--
-- Constraints for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD CONSTRAINT `transaksi_detail_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transaksi_detail_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
