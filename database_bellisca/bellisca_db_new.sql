-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 05, 2026 at 02:05 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bellisca_db_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`username`, `password`, `nama_lengkap`, `email`, `remember_token`, `created_at`, `updated_at`) VALUES
('admin', '$2y$12$m9Sj3bXAEygxdz3dHxzo1.D3G/x/C9g4Vy/lsg5AQpxpoYDHbPfAC', 'Administrator', 'admin@belliscaflorist.com', NULL, '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('dimasadhin', '$2y$12$PHCvfaJJJMYhrgMw/iScjOzIs.jR9kDIYPRYlvVIJHyU1OJavdx42', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', NULL, '2026-02-01 07:01:37', '2026-02-01 07:01:37');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('belliscaflorist-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1769929302),
('belliscaflorist-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1769929302;', 1769929302);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`nama_kategori`, `created_at`, `updated_at`) VALUES
('Artificial Flowers', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Bloom/Gift Box', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Fresh Flowers', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Fruit Bouquets', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Money Bouquets', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Snack Bouquets', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Soap Flowers', '2026-02-01 06:41:51', '2026-02-01 06:41:51'),
('Vas', '2026-02-01 06:41:51', '2026-02-01 06:41:51');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', 'Bagus Banget Bunganya keren', 1, '2026-02-01 07:00:42', '2026-02-01 07:00:53'),
(2, 'dhea', 'dimasadhin@gmail.com', 'Keren banget vas bunga nya', 1, '2026-02-01 08:50:07', '2026-02-01 08:50:36');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_30_160731_create_kategori_table', 1),
(5, '2026_01_30_160732_create_admins_table', 1),
(6, '2026_01_30_160732_create_produk_table', 1),
(7, '2026_01_30_172115_create_orders_table', 1),
(8, '2026_01_30_174816_add_order_status_to_orders_table', 1),
(9, '2026_01_30_182137_create_messages_table', 1),
(10, '2026_01_30_184926_add_tracking_to_orders_table', 1),
(11, '2026_01_31_061945_add_delivered_at_to_orders_table', 1),
(12, '2026_02_01_074355_change_primary_keys_to_unique_fields', 1),
(13, '2026_02_01_091058_change_order_status_to_enum_in_orders_table', 1),
(14, '2026_02_01_111931_add_tracking_token_to_orders_table', 1),
(15, '2026_02_02_103523_add_shipping_cost_and_payment_fields_to_orders_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tracking_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT NULL,
  `transaction_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_status` enum('pending','processing','packed','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `transaction_time` timestamp NOT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `payment_link_sent_at` timestamp NULL DEFAULT NULL,
  `buyer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `items` json NOT NULL,
  `order_notes` text COLLATE utf8mb4_unicode_ci,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `courier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `tracking_token`, `payment_token`, `transaction_id`, `payment_type`, `gross_amount`, `shipping_cost`, `transaction_status`, `order_status`, `transaction_time`, `confirmed_at`, `payment_link_sent_at`, `buyer_name`, `buyer_email`, `buyer_phone`, `recipient_name`, `recipient_phone`, `recipient_address`, `items`, `order_notes`, `admin_notes`, `courier`, `tracking_number`, `shipped_at`, `delivered_at`, `created_at`, `updated_at`) VALUES
('ORDER-1769934928-BTZT4UDMF1QL', 'iSHSyteTQVWnIUwFiH1nqxrSdU6VxTxs', NULL, 'c9a34fa3-c52c-4660-99f6-5d389deebdec', 'bank_transfer', 150000.00, NULL, 'settlement', 'delivered', '2026-02-01 08:35:41', NULL, NULL, 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia Gang C No 16, Kel. JELAMBAR, Kec. GROGOL PETAMBURAN, KOTA JAKARTA BARAT, DKI JAKARTA 11460', '[{\"id\": \"Golden Ferrero Bouquet\", \"name\": \"Golden Ferrero Bouquet\", \"price\": 150000, \"quantity\": 1}]', 'Tambahin Kata kata manis', NULL, 'JNE', '345678754', '2026-02-01 08:45:25', '2026-02-01 08:46:13', '2026-02-01 08:35:29', '2026-02-01 08:46:13'),
('ORDER-1770003638-AYTRFWSCWQB0', 'DNmoRVUvBEUgvXLWaOAl0KlO2v0WPIzi', 'ZUkvZAdXcDcEvCrAyNLl4oBYJO813XCc', NULL, NULL, 170000.00, 20000.00, 'pending', 'pending', '2026-02-02 03:40:38', '2026-02-02 09:25:46', '2026-02-02 12:03:19', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia Gang C, Kel. JELAMBAR, Kec. GROGOL PETAMBURAN, KOTA JAKARTA BARAT, DKI JAKARTA 11460', '[{\"id\": \"Mint Garden Fresh\", \"name\": \"Mint Garden Fresh\", \"price\": 150000, \"quantity\": 1}]', NULL, 'Tolong di bayar ya', NULL, NULL, NULL, NULL, '2026-02-02 03:40:38', '2026-02-02 12:03:35'),
('ORDER-1770003642-ZDXRYRCY7K9I', 'd8oRe64UAVfM0nCXFYGIhLuNz1E8eG6r', 'QO8q9ETBrMulGfUePjoXHCdgmdQc1glK', 'ab5a4434-5504-4d44-8afa-57f1a19abb2f', 'bank_transfer', 170000.00, 20000.00, 'settlement', 'pending', '2026-02-02 03:40:42', '2026-02-02 09:12:42', '2026-02-02 09:12:42', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia Gang C, Kel. JELAMBAR, Kec. GROGOL PETAMBURAN, KOTA JAKARTA BARAT, DKI JAKARTA 11460', '[{\"id\": \"Mint Garden Fresh\", \"name\": \"Mint Garden Fresh\", \"price\": 150000, \"quantity\": 1}]', NULL, 'Ini Harga Aslinya', NULL, NULL, NULL, NULL, '2026-02-02 03:40:42', '2026-02-02 09:16:21'),
('ORDER-1770003975-RHERZ4P2UPF1', 'SI29akAx3RJSOY761vDvoC8uN72v9vh8', 'X8k2gP8DKZoBco6C6qqHPdBISBxrw4eK', NULL, NULL, 170000.00, 20000.00, 'pending', 'pending', '2026-02-02 03:46:15', '2026-02-02 09:02:55', '2026-02-02 09:02:55', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia Gang C No 13 RT06/RW06, Kel. JELAMBAR, Kec. GROGOL PETAMBURAN, KOTA JAKARTA BARAT, DKI JAKARTA 11460', '[{\"id\": \"Mint Garden Fresh\", \"name\": \"Mint Garden Fresh\", \"price\": 150000, \"quantity\": 1}]', NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-02 03:46:15', '2026-02-02 09:03:18'),
('ORDER-1770005567-NVVLPR6LFJBU', 'YThPUpnx3opujSdkWFpHMNK8gBFgie4J', 'da5CjrLIPPpl9FRKe6CrAJap8NJ2RWUA', NULL, NULL, 165000.00, 15000.00, 'pending', 'pending', '2026-02-02 04:12:47', '2026-02-02 06:58:04', '2026-02-02 06:58:04', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia Gang C No 13 RT06/RW06, Kel. JELAMBAR, Kec. GROGOL PETAMBURAN, KOTA JAKARTA BARAT, DKI JAKARTA 11460', '[{\"id\": \"Mint Garden Fresh\", \"name\": \"Mint Garden Fresh\", \"price\": 150000, \"quantity\": 1}]', NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-02 04:12:47', '2026-02-02 06:58:34'),
('ORDER-1770033700-Y4ZVW99NJDCS', 'DS2QTzbMfM4E72OY7ctw9769gqxiTjSu', '1ZrbMGrWIrt133cjrb0U7F8CK7193qBH', '2903a088-ce22-4609-941b-cc8ecf799cc7', NULL, 1195000.00, 20000.00, 'pending', 'pending', '2026-02-02 12:01:40', '2026-02-02 12:02:18', '2026-02-02 12:02:18', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia Gang C No 13', '[{\"id\": \"Sunlit Harvest Bouquet\", \"name\": \"Sunlit Harvest Bouquet\", \"price\": 235000, \"quantity\": 5}]', NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-02 12:01:40', '2026-02-02 12:02:48'),
('ORDER-1770034434-VXB9CNDV0QYK', 'XSAvK9dmsOrOibBNLDUWatijPRMlbFoB', 'qnWKvfgqxRZuHn1tvTI7R8rPSr4cUqJT', '9f12f28f-aa70-4a9f-a815-e33e81ab59cd', 'bank_transfer', 158797.00, 8797.00, 'settlement', 'delivered', '2026-02-02 12:13:54', '2026-02-02 12:14:05', '2026-02-02 12:14:05', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'oihihhoi', '[{\"id\": \"Golden Ferrero Bouquet\", \"name\": \"Golden Ferrero Bouquet\", \"price\": 150000, \"quantity\": 1}]', NULL, NULL, NULL, NULL, NULL, '2026-02-03 10:53:48', '2026-02-02 12:13:54', '2026-02-03 10:53:48'),
('ORDER-1770053631-WE7TTHYBGXSA', 'UTHW2g7TUU8cur9BdZI2xLinPW8mn3TZ', 'IiwBVvhRL1mRbD1zA57YstC93MZ7cpdJ', 'a456bf47-dfa0-455c-bf30-a8d2de4c63f0', 'bank_transfer', 410000.00, 60000.00, 'settlement', 'delivered', '2026-02-02 17:33:51', '2026-02-02 17:34:41', '2026-02-02 17:34:41', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'Jalan Empang Bahagia', '[{\"id\": \"Mint Garden Fresh\", \"name\": \"Mint Garden Fresh\", \"price\": 150000, \"quantity\": 1}, {\"id\": \"Rouge Radiance Box\", \"name\": \"Rouge Radiance Box\", \"price\": 200000, \"quantity\": 1}]', NULL, 'Ini saya pake gosend ya mas', NULL, NULL, NULL, '2026-02-02 17:36:04', '2026-02-02 17:33:51', '2026-02-02 17:36:04'),
('ORDER-1770115812-EZUIVCMFFKSL', '0dFjq5PvvLbFPQmgUVpqpGdRcgpl5MfM', 'gAollr0vbzPgN7qvmVcBwCImPi1HDqwu', '55b36b83-4117-418c-84ea-d97d7791d001', NULL, 262000.00, 62000.00, 'pending', 'pending', '2026-02-03 10:50:12', '2026-02-03 10:51:52', '2026-02-03 10:51:52', 'Dimas Adhi Nugraha', 'dimasadhin@gmail.com', '081296516912', 'Dimas Adhi Nugraha', '081296516912', 'iuiuuibybyubyub', '[{\"id\": \"Pink Luxe Bouquet\", \"name\": \"Pink Luxe Bouquet\", \"price\": 200000, \"quantity\": 1}]', NULL, 'Ini tambahan dari gojeknya ya mas', NULL, NULL, NULL, NULL, '2026-02-03 10:50:12', '2026-02-03 10:52:43');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('dimasadhin@gmail.com', '$2y$12$gsFOWkHR8tLFBm3a/ys6JOqGdbX36OaOtUQ8jh7i0WkIOHuwgbgja', '2026-02-02 03:12:45');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`nama_produk`, `kategori_nama`, `harga`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
('Blooming Meadow Bouquet', 'Fresh Flowers', 750000.00, 'A wide floral arrangement filled with greenery and vibrant blooms for a fresh garden feel.', 'uploads/1763895158_41.png', '2025-11-04 09:25:53', '2025-11-23 03:52:38'),
('Blue Frost Roses', 'Soap Flowers', 210000.00, 'Cool-toned blue roses arranged in soft icy wrapping for a unique, calming aesthetic.', 'uploads/1769929144_Blue Frost Roses.webp', '2025-11-23 04:35:13', '2026-02-01 06:59:04'),
('Blue Ocean Majesty', 'Bloom/Gift Box', 250000.00, 'A striking blue-themed bouquet symbolizing depth, serenity, and uniqueness.', 'uploads/1769928387_Blue Ocean Majesty.webp', '2025-11-23 05:58:36', '2026-02-01 06:46:27'),
('Blue Serenity Roses', 'Bloom/Gift Box', 200000.00, 'Pastel blue roses wrapped in navy tones, perfect for a calm and graceful impression.', 'uploads/1769928803_Blue Serenity Roses.webp', '2025-11-23 04:13:44', '2026-02-01 06:53:23'),
('Blush Lily & Rose', 'Fresh Flowers', 450000.00, 'A graceful mix of soft colour and gentle blooms arranged for a refined, romantic look.', 'uploads/1769928469_Blush Lily & Rose.webp', '2025-11-23 05:54:42', '2026-02-01 06:47:49'),
('Blush Roses Dream', 'Fresh Flowers', 250000.00, 'A beautiful cluster of bold red roses symbolizing tenderness and sweet affection.', 'uploads/1769928639_Blush Roses Dream.webp', '2025-11-23 05:25:40', '2026-02-01 06:50:39'),
('Blush Rosette Dome', 'Fresh Flowers', 850000.00, 'A perfectly rounded dome of light pink roses for a timeless, luxurious look.\r\n60 stems', 'uploads/1763897185_15.png', '2025-11-23 04:26:25', '2026-01-27 06:20:21'),
('Blush Strawberry Bouquet', 'Fruit Bouquets', 250000.00, 'A soft blend of pink florals and strawberry\'s, creating a sweet and elegant expression of affection.', 'uploads/1769929076_Blush Strawberry Bouquet.webp', '2025-11-23 04:01:36', '2026-02-01 06:57:56'),
('Celestial Lilyburst', 'Bloom/Gift Box', 650000.00, 'A luxurious arrangement featuring vibrant stargazer lilies paired with bold pink roses, softened with baby’s breath and fresh eucalyptus. The mix of artificial flowers and soap flowers.', 'uploads/1770045728_Celetial Lilyburst.webp', '2025-11-23 23:16:26', '2026-02-02 15:22:08'),
('Champagne Bloom Harmony', 'Fresh Flowers', 1500000.00, 'A soft palette of champagne and blush florals arranged in a delicate, airy style.', 'uploads/1769928951_Champagne Bloom Harmony.webp', '2025-11-23 05:20:15', '2026-02-01 06:55:51'),
('Champagne Peonies Bouquet', 'Fresh Flowers', 1200000.00, 'A sophisticated arrangement featuring beautiful imported peony flowers for an elegant look.', 'uploads/1769928603_Champagne Peonies Bouquet.webp', '2025-11-23 05:38:33', '2026-02-01 06:50:03'),
('Cotton Candy Dream', 'Bloom/Gift Box', 200000.00, 'Soft pink and lilac blooms wrapped in sheer pastel layers, giving a dreamy and airy aesthetic.', 'uploads/1769928785_Cotton Candy Dream.webp', '2025-11-23 04:14:29', '2026-02-01 06:53:06'),
('Crimson Romance Bouquet', 'Fresh Flowers', 130000.00, 'A bold red floral arrangement with lush wrapping, symbolizing deep love and passion.', 'uploads/1769929041_Crimson Romance Bouquet.webp', '2025-11-23 04:46:07', '2026-02-01 06:57:21'),
('Crystal Colourful Bouquet', 'Fresh Flowers', 135000.00, 'Striking colourful flowers wrapped in glossy shimmering tones for a bold and unique aesthetic.', 'uploads/1769928584_Crystal Colourful Bouquet.webp', '2025-11-23 05:43:56', '2026-02-01 06:49:44'),
('Ferrero Baby’s Bundle', 'Snack Bouquets', 300000.00, 'A dreamy bouquet filled with ferrero chocolate and baby\'s breath for a tender, airy feel.', 'uploads/1769929121_Ferrero Baby’s Bundle.webp', '2025-11-23 05:01:36', '2026-02-01 06:58:41'),
('Fuchsia Gerbera Glow', 'Fresh Flowers', 150000.00, 'Bright fuchsia gerberas bringing cheerful energy and bold vibrance.', 'uploads/1763896944_10.png', '2025-11-23 04:22:24', '2026-02-01 06:41:51'),
('Garden Harmony Mix', 'Fresh Flowers', 325000.00, 'Colorful mixed blooms symbolizing joy, celebration, and natural beauty.', 'uploads/1763896711_8.png', '2025-11-23 04:18:31', '2026-02-01 06:41:51'),
('Gerbera Petal Wrap', 'Fresh Flowers', 130000.00, 'A minimalist bouquet of red Gerber wrapped in soft kraft tones for understated elegance.', 'uploads/1769929020_Gerbera Petal Wrap.webp', '2025-11-23 04:49:37', '2026-02-01 06:57:00'),
('Golden Ferrero Bouquet', 'Snack Bouquets', 150000.00, 'A chocolate bouquet featuring elegant white and black accents for a modern luxury impression.', 'uploads/1769928327_Golden Ferrero Bouquet.webp', '2025-11-23 06:07:10', '2026-02-01 06:45:28'),
('Golden Garden Delight', 'Artificial Flowers', 300000.00, 'A lush bouquet filled with yellow blossoms representing happiness and celebration.', 'uploads/1769928664_Golden Garden Delight.webp', '2025-11-23 04:37:32', '2026-02-01 06:51:04'),
('Golden Sunrise Burst', 'Bloom/Gift Box', 400000.00, 'A cheerful explosion of bright orange and yellow blooms representing joy, energy, and celebration.', 'uploads/1769928695_Golden Sunrise Burst.webp', '2025-11-23 05:03:31', '2026-02-01 06:51:35'),
('Ivory Roses Charm', 'Fresh Flowers', 250000.00, 'A soft bouquet featuring ivory blooms wrapped in blue tones for understated elegance.', 'uploads/1769928940_Ivory Roses Charm.webp', '2025-11-23 05:21:41', '2026-02-01 06:55:40'),
('Lily Cascade Elegance', 'Fresh Flowers', 350000.00, 'Pink lilies flowing softly through red blood roses and pale wrappings, symbolizing beauty and admiration.', 'uploads/1769928594_Lily Cascade Elegance.webp', '2025-11-23 05:41:52', '2026-02-01 06:49:54'),
('Lily Whisper Bouquet', 'Fresh Flowers', 350000.00, 'Elegant lilies paired with soft greenery for a fresh, serene, and refined look.', 'uploads/1763896369_4.png', '2025-11-23 04:12:49', '2026-01-28 03:07:04'),
('Little Sun Bloom', 'Soap Flowers', 70000.00, 'Single radiant sunflower-inspired bouquet symbolizing hope, joy, and positivity.', 'uploads/1769929162_Little Sun Bloom.webp', '2025-11-23 04:32:24', '2026-02-01 06:59:22'),
('Midnight Blue Bouquet', 'Bloom/Gift Box', 125000.00, 'A striking combination of deep blue florals with gold accents for a bold, luxurious vibe.', 'uploads/1769928548_Midnight Blue Bouquet.webp', '2025-11-23 05:48:31', '2026-02-01 06:49:09'),
('Mint Garden Fresh', 'Bloom/Gift Box', 150000.00, 'A refreshing green-and-white bouquet capturing a clean, bright, and uplifting look.', 'uploads/1769928339_Mint Garden Fresh.webp', '2025-11-23 06:05:39', '2026-02-01 06:45:39'),
('Pastel Carnival Bloom', 'Soap Flowers', 110000.00, 'A playful mix of lilac and pastel florals, giving a joyful and festive impression.', 'uploads/1769929135_Pastel Carnival Bloom.webp', '2025-11-23 04:35:45', '2026-02-01 06:58:55'),
('Pastel Garden Breeze', 'Fresh Flowers', 300000.00, 'A soft and refreshing bouquet featuring pastel blooms and airy greenery.', 'uploads/1763897100_14.png', '2025-11-23 04:25:00', '2026-02-01 06:41:51'),
('Pastel Garden Vase', 'Vas', 600000.00, 'A refreshing vase arrangement featuring pink and green florals for a natural, lively display.', 'uploads/1769929183_Pastel Garden Vase.webp', '2025-11-23 04:53:15', '2026-02-01 06:59:43'),
('Pastel Soft Blooms', 'Bloom/Gift Box', 125000.00, 'A soft mix of pastel blossoms wrapped with warm peach tones for a romantic, gentle expression.', 'uploads/1769928570_Pastel Soft Blooms.webp', '2025-11-23 05:46:39', '2026-02-01 06:49:30'),
('Pastel Spring Gerbera', 'Fresh Flowers', 150000.00, 'A simple bouquet arrangement with soft pink and red tones, perfect as a gift.', 'uploads/1769928616_Pastel Spring Gerbera.webp', '2025-11-23 05:35:22', '2026-02-01 06:50:16'),
('Peach Orchid Grace', 'Vas', 900000.00, 'Elegant peach-toned orchids that symbolize luxury, beauty, and delicate charm.', 'uploads/1769929190_Peach Orchid Grace.webp', '2025-11-23 04:28:34', '2026-02-01 06:59:51'),
('Pink Aster Accent', 'Fresh Flowers', 135000.00, 'A joyful arrangement featuring pink asters to bring warmth and love.', 'uploads/1769928625_Pink Aster Accent.webp', '2025-11-23 05:29:54', '2026-02-01 06:50:25'),
('Pink Cascade Garden', 'Vas', 700000.00, 'A flowing bouquet of pink florals arranged with soft greenery for a romantic, refreshing look.', 'uploads/1769929175_Pink Cascade Garden.webp', '2025-11-23 05:09:07', '2026-02-01 06:59:35'),
('Pink Lily Aurora', 'Fresh Flowers', 350000.00, 'A gentle blend of lilies and soft pink blossoms symbolizing purity and admiration.', 'uploads/1769929011_Pink Lily Aurora.webp', '2025-11-23 05:16:49', '2026-02-01 06:56:51'),
('Pink Luxe Bouquet', 'Money Bouquets', 200000.00, 'A glamorous fan-shaped arrangement featuring soft pink tones and elegant packaging.', 'uploads/1769929107_Pink Luxe Bouquet.webp', '2025-11-23 04:20:18', '2026-02-01 06:58:27'),
('Pink Roses Dream', 'Fresh Flowers', 950000.00, 'A stunning blend of 100 soft pink roses creating an elegant and graceful aesthetic.', 'uploads/1769928401_Pink Roses Dream.webp', '2025-11-23 05:57:18', '2026-02-01 06:46:41'),
('Pink Whisper Bloom', 'Fresh Flowers', 135000.00, 'A gentle mix of pink buds and green fillers, perfect for expressing sweet affection.', 'uploads/1769929031_Pink Whisper Bloom.webp', '2025-11-23 04:47:51', '2026-02-01 06:57:11'),
('Purple Rapunzel Bloom', 'Soap Flowers', 220000.00, 'A delicate blend of soft blooms wrapped in pulper tones for a magical aura.', 'uploads/1769928374_Purple Rapunzel Bloom.webp', '2025-11-23 06:00:22', '2026-02-01 06:46:14'),
('Red Blossom Ribbon', 'Bloom/Gift Box', 150000.00, 'A sweet combination of red and blush flowers tied beautifully with a bold ribbon.', 'uploads/1769928706_Red Blossom Ribbon.webp', '2025-11-23 04:15:36', '2026-02-01 06:51:46'),
('Red Luxe Bloom', 'Money Bouquets', 250000.00, 'Vibrant red money arranged in an elegant bouquet, showcasing natural beauty and grace.', 'uploads/1769929089_Red Luxe Bloom.webp', '2025-11-23 05:24:14', '2026-02-01 06:58:09'),
('Rosy Delight Bloom', 'Fresh Flowers', 400000.00, 'A mix of vivid red roses and blush lilies that radiate warmth and heartfelt admiration.', 'uploads/1763896275_3.png', '2025-11-23 04:11:15', '2026-02-01 06:41:51'),
('Rosy Heart Bloom', 'Fresh Flowers', 200000.00, 'A sweet, round-shaped arrangement of pink roses expressing love, warmth, and gratitude.', 'uploads/1769928415_Rosy Heart Bloom.webp', '2025-11-23 05:55:54', '2026-02-01 06:46:55'),
('Rosy Petal Symphony', 'Fresh Flowers', 500000.00, 'A graceful composition of pink roses and lilac tones symbolizing gentle affection.', 'uploads/1763895447_13.png', '2025-11-04 09:25:53', '2025-11-23 03:57:27'),
('Rouge Elegance Roses', 'Soap Flowers', 135000.00, 'A romantic bundle of deep red roses perfectly wrapped with flowing ribbons.', 'uploads/1769929154_Rouge Elegance Roses.webp', '2025-11-23 04:34:39', '2026-02-01 06:59:14'),
('Rouge Radiance Box', 'Artificial Flowers', 200000.00, 'A bold box-style floral arrangement featuring rich red florals that symbolize passion and admiration.', 'uploads/1769928488_Rouge Radiance Box.webp', '2025-11-23 05:52:53', '2026-02-01 06:48:08'),
('Ruby Pearl Shine', 'Fresh Flowers', 800000.00, 'A vibrant arrangement of red tulip and pink blooms highlighted with glossy accents for a bold yet elegant look.', 'uploads/1763894155_16.png', '2025-11-04 09:25:53', '2026-01-28 03:08:06'),
('Rustic Pink Meadow', 'Fresh Flowers', 350000.00, 'A soft, garden-style bouquet with pastel florals wrapped in rustic brown kraft for a natural feel.', 'uploads/1763897365_18.png', '2025-11-23 04:29:25', '2026-02-01 06:41:51'),
('Scarlet Pink Charm', 'Fresh Flowers', 600000.00, 'A round arrangement of bold pink blooms wrapped neatly for a vibrant, romantic statement.', 'uploads/1763895999_2.png', '2025-11-23 04:06:39', '2026-02-01 06:41:51'),
('Scarlet Velvet Roses', 'Fresh Flowers', 200000.00, 'Dark pink roses wrapped in white for a clean, luxurious, and heartfelt statement.', 'uploads/1769929001_Scarlet Velvet Roses.webp', '2025-11-23 05:12:20', '2026-02-01 06:56:42'),
('Single Rosette', 'Soap Flowers', 50000.00, 'A simple bouquet of rich red roses arranged in a perfect, elegant formation.', 'uploads/1769928354_Single Rosette.webp', '2025-11-23 06:03:47', '2026-02-01 06:45:54'),
('Snow White Elegance', 'Fresh Flowers', 250000.00, 'A pure white bouquet wrapped in icy tones for a serene and graceful aesthetic.', 'uploads/1769928978_Snow White Elegance.webp', '2025-11-23 05:18:23', '2026-02-01 06:56:18'),
('Soft Whisper Bloom', 'Bloom/Gift Box', 200000.00, 'A soothing arrangement of soft pink-toned flowers symbolizing calmness, elegance, and sincerity.', 'uploads/1769928558_Soft Whisper Bloom.webp', '2025-11-23 05:47:43', '2026-02-01 06:49:18'),
('Spring Pink Meadow', 'Fresh Flowers', 550000.00, 'A cheerful bundle of mixed pink flowers, capturing the feeling of springtime freshness.', 'uploads/1763897013_12.png', '2025-11-23 04:23:33', '2026-02-01 06:41:51'),
('Sunlit Harvest Bouquet', 'Fresh Flowers', 235000.00, 'A bright arrangement of sunflowers and baby\'s breath radiating cheerfulness and optimism.', 'uploads/1769928501_Sunlit Harvest Bouquet.webp', '2025-11-23 05:51:40', '2026-02-01 06:48:21'),
('Sunrise Daisy Charm', 'Fresh Flowers', 175000.00, 'A cheerful mix of bright yellow and soft pink blooms, bringing warmth and freshness.', 'uploads/1769929058_Sunrise Daisy Charm.webp', '2025-11-23 04:30:45', '2026-02-01 06:57:38'),
('Sunset Orchard Floral', 'Fresh Flowers', 400000.00, 'Colourful-toned blooms arranged in a natural style, evoking sunset colors and gentle beauty.', 'uploads/1769929049_Sunset Orchard Floral.webp', '2025-11-23 04:39:06', '2026-02-01 06:57:30'),
('Sweet Petal Serenity', 'Snack Bouquets', 250000.00, 'A delicate combination of pink blooms and sweet chocolate arranged to evoke softness and peaceful charm.', 'uploads/1769928513_Sweet Petal Serenity.webp', '2025-11-23 05:49:50', '2026-02-01 06:48:33'),
('Velvet Roses Cloud', 'Fresh Flowers', 750000.00, 'A dense arrangement of deep red roses wrapped in soft, cloud-like paper for a lush touch.\r\n60 stems', 'uploads/1763894031_11.png', '2025-11-10 06:27:28', '2026-01-27 06:21:48');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('XH5qopRbFIrrVpKJzUoA9VvYR4ukh4WZUUcuoorJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoia2RDRXhoN2pDdU85QkxCM3J2clZTc0NUM1haU2FHSk9VdWVBYWxsMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMS9hZG1pbi9vcmRlcnMiO3M6NToicm91dGUiO3M6MTI6ImFkbWluLm9yZGVycyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO3M6NToiYWRtaW4iO30=', 1770116032);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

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
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`nama_kategori`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `orders_tracking_token_unique` (`tracking_token`),
  ADD UNIQUE KEY `orders_payment_token_unique` (`payment_token`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`nama_produk`),
  ADD KEY `produk_kategori_nama_foreign` (`kategori_nama`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_kategori_nama_foreign` FOREIGN KEY (`kategori_nama`) REFERENCES `kategori` (`nama_kategori`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
