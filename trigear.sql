-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 03:00 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trigear`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Running', 'running', '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(2, 'Cycling', 'cycling', '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(3, 'Swimming', 'swimming', '2026-12-20 19:42:06', '2026-12-20 19:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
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
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
(4, '2026_12_18_000001_create_categories_table', 1),
(5, '2026_12_18_000002_create_products_table', 1),
(6, '2026_12_18_000003_create_cart_items_table', 1),
(7, '2026_12_18_000004_create_orders_table', 1),
(8, '2026_12_18_000005_create_contact_messages_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `total` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `code`, `total`, `status`, `payment_method`, `payment_reference`, `recipient_name`, `phone`, `address`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'TG-261221-BDPEP', 21040000, 'paid', 'ewallet', 'QR-S7TI7QMSWZ', 'Pamungkas', '0812345678', 'Yogyakarta', '2026-12-21 00:02:33', '2026-12-21 00:02:15', '2026-12-21 00:02:33'),
(2, 1, 'TG-261221-BRU7X', 4299000, 'cancelled', 'bank_transfer', '887655639116', 'Demo User', '082278689410', 'SMKENENEINIVNNWINVINSVIE', NULL, '2026-12-21 01:52:51', '2026-12-21 01:53:39'),
(3, 1, 'TG-261221-QYUWK', 18790000, 'pending', 'bank_transfer', '885898336925', 'Demo User', '0875568', 'JBBUHIO', NULL, '2026-12-21 01:57:10', '2026-12-21 01:57:10'),
(4, 1, 'TG-261221-MYOJX', 37580000, 'paid', 'ewallet', 'QR-L6UZFGWBWB', 'Demo User', '89707077', 'BBBUUBUB', '2026-12-21 01:59:19', '2026-12-21 01:58:30', '2026-12-21 01:59:19'),
(5, 1, 'TG-261221-ASXZA', 8000000, 'paid', 'ewallet', 'QR-7LAKY9HZ1F', 'DHENI', '08224738494', 'Yogyakarta, Sleman, Babarsari', '2026-12-21 02:08:00', '2026-12-21 02:07:18', '2026-12-21 02:08:00'),
(6, 1, 'TG-261221-KONI9', 2250000, 'paid', 'bank_transfer', '886641197118', 'Pamungkas', '0812345678', 'Yogyakarta', '2026-12-21 05:34:54', '2026-12-21 05:34:38', '2026-12-21 05:34:54');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `image`, `price`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Adizero Evo SL', 'img/adizero.jpg', 2250000, 1, '2026-12-21 00:02:15', '2026-12-21 00:02:15'),
(2, 1, 2, 'fēnix 9', 'img/garmin.jpg', 18790000, 1, '2026-12-21 00:02:15', '2026-12-21 00:02:15'),
(3, 2, 3, 'ASICS Metaspeed Sky Tokyo', 'img/metaspeed.jpeg', 4299000, 1, '2026-12-21 01:52:51', '2026-12-21 01:52:51'),
(4, 3, 2, 'fēnix 9', 'img/garmin.jpg', 18790000, 1, '2026-12-21 01:57:10', '2026-12-21 01:57:10'),
(5, 4, 2, 'fēnix 9', 'img/garmin.jpg', 18790000, 2, '2026-12-21 01:58:30', '2026-12-21 01:58:30'),
(6, 5, 6, 'Black Road Bike', 'img/road-bike.jpg', 8000000, 1, '2026-12-21 02:07:18', '2026-12-21 02:07:18'),
(7, 6, 1, 'Adizero Evo SL', 'img/adizero.jpg', 2250000, 1, '2026-12-21 05:34:38', '2026-12-21 05:34:38');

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` bigint(20) UNSIGNED NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 100,
  `image` varchar(255) NOT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `image_class` varchar(255) DEFAULT NULL,
  `image_remote` text DEFAULT NULL,
  `lazy_load` tinyint(1) NOT NULL DEFAULT 0,
  `featured_order` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `image_alt`, `image_class`, `image_remote`, `lazy_load`, `featured_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Adizero Evo SL', 'Lightweight running shoes designed for speed, comfort, and everyday training. Experience a smooth and responsive ride with every step.', 2250000, 98, 'img/adizero.jpg', 'Carbon Running Shoes', NULL, NULL, 0, 1, '2026-12-20 19:42:06', '2026-12-21 05:34:38'),
(2, 1, 'fēnix 9', 'A premium multisport smartwatch designed to track your activities and support your fitness journey. Stay connected with your performance wherever you go.', 18790000, 96, 'img/garmin.jpg', 'Running Smartwatch', NULL, NULL, 0, 4, '2026-12-20 19:42:06', '2026-12-21 01:58:30'),
(3, 1, 'ASICS Metaspeed Sky Tokyo', 'Designed for energetic runs, these lightweight shoes deliver responsive cushioning and a bouncy ride. Perfect for daily training and runners seeking extra comfort.', 4299000, 100, 'img/metaspeed.jpeg', 'Running Smartwatch', NULL, NULL, 0, 7, '2026-12-20 19:42:06', '2026-12-21 01:53:39'),
(4, 1, 'Puma Deviate Nitro Elite 4', 'Engineered for race-day performance, these lightweight running shoes combine responsive cushioning and advanced running technology to help you chase faster times.', 3009000, 100, 'img/puma.jpg', 'Running Smartwatch', NULL, NULL, 0, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(5, 1, 'ASICS Novablast 5', 'Designed for energetic runs, these lightweight shoes deliver responsive cushioning and a bouncy ride. Perfect for daily training and runners seeking extra comfort.', 5200000, 100, 'img/asicsnova.jpg', 'ASICS Novablast 5', 'img-low', NULL, 0, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(6, 2, 'Black Road Bike', 'A sleek road bike designed for smooth rides and efficient performance. Perfect for daily cycling, fitness training, and long-distance adventures.', 8000000, 99, 'img/road-bike.jpg', 'Black Road Bike', NULL, NULL, 1, 2, '2026-12-20 19:42:06', '2026-12-21 02:07:18'),
(7, 2, 'Triathlon Time Trial Bike', 'Built for speed and aerodynamic efficiency, this time trial bike helps athletes push their limits and perform at their best during triathlon competitions.', 50000000, 100, 'img/tri-bike.jpg', 'Triathlon Time Trial Bike', NULL, NULL, 1, 5, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(8, 2, 'White Cycling Helmet', 'A lightweight cycling helmet designed to provide comfort and protection on every ride. Its sleek design and ventilation make it a great companion for everyday cycling.', 2000000, 100, 'img/helmet-white.jpg', 'White Cycling Helmet', NULL, NULL, 1, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(9, 2, 'Black Road Cycling Helmet', 'Stay protected and comfortable with this sleek road cycling helmet. Designed with ventilation openings to help keep you cool during long rides and intense training sessions.', 3000000, 100, 'img/helmet-black-bike.jpg', 'Black Road Cycling Helmet', NULL, NULL, 1, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(10, 2, 'Pink Cycling Jersey', 'Designed for comfort and performance, this cycling jersey offers a lightweight feel and a comfortable fit. Ideal for daily rides, training sessions, and weekend adventures.', 5000000, 100, 'img/jersey-pink.jpg', 'Pink Cycling Jersey', NULL, NULL, 1, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(11, 3, 'Arena Cobra Core Swipe Goggles', 'High-performance swimming goggles featuring anti-fog technology and a comfortable fit. Built to provide clear vision during intense swimming sessions.', 1195000, 100, 'img/products/arena-cobra-core-swipe.jpg', 'Arena Cobra Core Swipe Goggles', NULL, 'https://www.swimoutlet.com/cdn/shop/files/8640715915432-aquasageblack.jpg?v=1785258243', 1, 3, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(12, 3, 'Arena Air-Bold Swipe Goggles', 'Comfortable triathlon goggles featuring Air Seals honeycomb technology and Swipe anti-fog lenses. Designed to deliver a secure fit and clear vision throughout your swim.', 805000, 100, 'img/products/arena-air-bold-swipe.png', 'Arena Air-Bold Swipe Goggles', NULL, 'https://cdn11.bigcommerce.com/s-xw5rh7060c/products/59424/images/450095/6035490_SSB62_TRANSPARENT__78712.1781639122.1280.1280.png?c=1', 1, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(13, 3, 'Speedo Elastomeric Silicone Swim Cap', 'Soft, durable silicone swim cap with a textured interior that helps keep hair in place.', 330000, 100, 'img/products/speedo-silicone-swim-cap.jpg', 'Speedo Elastomeric Silicone Swim Cap', NULL, 'https://www.swimoutlet.com/cdn/shop/files/8638895554728-indigoglow.jpg?v=1796126340', 1, 6, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(14, 3, 'Speedo Biofuse 2.0 Goggles', 'Fitness goggles with a soft unibody frame, cushioned seals and push-button fit adjustment.', 699000, 100, 'img/products/speedo-biofuse-2-goggles.jpg', 'Speedo Biofuse 2.0 Goggles', NULL, 'https://www.swimoutlet.com/cdn/shop/files/8653100351656-paleclovercobalt.jpg?v=1787243625', 1, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06'),
(15, 3, 'Speedo Anti-Fog Spray', 'Colorless, odorless spray that restores the anti-fog coating on swim goggles.', 258000, 100, 'img/products/speedo-anti-fog-spray.jpg', 'Speedo Anti-Fog Spray', NULL, 'https://www.swimoutlet.com/cdn/shop/files/8653903331496-2t.jpg?v=1762406926', 1, NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06');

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
('0WJo8MfpSxZSFGCJXRcFnQ6hTO6yxkUYOmIL7vhS', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJVUjlmSVpwZVc5Q1hWa0JueEkycVRVMGllWDlONVBnamhXekROSW5HIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9vcmRlcnNcLzYiLCJyb3V0ZSI6Im9yZGVycy5zaG93In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNjI5YmEwMzNhZjgzNThiMGFkNmEyYzAyZjgzOTk4MGU4ZjFiZWFiNGU2YWFkYTM0MzRiYzdhZTk3ZWUyYTVlNiJ9', 1797856611),
('82H2GFncACk633pZvtG6xseTmHKLXI5fnPU05VOl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ4RU1yOVlvVUdGQW5GdVR2S1JMMm1aS2hscjRSekNVOHpWZlRjN2w1IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL29yZGVycyIsInJvdXRlIjoib3JkZXJzLmluZGV4In0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjYyOWJhMDMzYWY4MzU4YjBhZDZhMmMwMmY4Mzk5ODBlOGYxYmVhYjRlNmFhZGEzNDM0YmM3YWU5N2VlMmE1ZTYifQ==', 1797844184);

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Demo User', 'demo@trigear.com', NULL, '$2y$12$0NDlIuZ1Ywvd9xTjqsPrfef9gGA5WGDk.9K9bsqeMCD1F3jGiKcra', NULL, '2026-12-20 19:42:06', '2026-12-20 19:42:06');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_items_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_code_unique` (`code`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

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
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
