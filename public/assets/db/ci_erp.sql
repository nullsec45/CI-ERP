-- Adminer 5.3.0 MySQL 9.2.0 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `product_categories`;
CREATE TABLE `product_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `product_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1,	'Smartphone',	'2026-02-20 03:16:33',	'2026-02-20 03:16:33'),
(2,	'Notebook',	'2026-02-20 03:16:47',	'2026-02-20 03:16:47'),
(3,	'Keyboard',	'2026-02-20 03:17:10',	'2026-02-20 03:17:10'),
(4,	'Mouse',	'2026-02-20 03:17:31',	'2026-02-20 03:17:31'),
(5,	'Harddisk',	'2026-02-20 03:17:45',	'2026-02-20 03:17:45');

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categories_id` bigint unsigned NOT NULL,
  `price` bigint NOT NULL,
  `buying_date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_categories_id_foreign` (`categories_id`),
  CONSTRAINT `products_categories_id_foreign` FOREIGN KEY (`categories_id`) REFERENCES `product_categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `name`, `categories_id`, `price`, `buying_date`, `created_at`, `updated_at`) VALUES
(1,	'iPhone 15 Pro',	1,	18500000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(2,	'Samsung Galaxy S24 Ultra',	1,	20000000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(3,	'Xiaomi 14',	1,	12000000,	'2026-02-20 04:20:35',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(4,	'Google Pixel 8',	1,	11500000,	'2026-01-01 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 04:24:38'),
(7,	'Lenovo ThinkPad X1 Carbon',	2,	22000000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(8,	'HP Spectre x360',	2,	19000000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(9,	'Keychron K2 Mechanical Keyboard',	3,	1200000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(10,	'Logitech MX Keys',	3,	1500000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(11,	'Razer BlackWidow V4',	3,	2300000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(12,	'SteelSeries Apex Pro',	3,	2800000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(13,	'Logitech G Pro X Superlight',	4,	1800000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(14,	'Razer DeathAdder V3 Pro',	4,	1650000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(17,	'Seagate Barracuda 2TB',	5,	950000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(18,	'WD Blue 1TB SATA SSD',	5,	1200000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(19,	'Samsung 990 Pro NVMe 1TB',	5,	2100000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(20,	'Sandisk Extreme Portable 1TB',	5,	1850000,	'0000-00-00 00:00:00',	'2026-02-20 03:20:39',	'2026-02-20 03:20:39'),
(21,	'Laptop HP',	2,	200000,	'2026-02-20 04:20:46',	'2026-02-20 04:07:41',	'2026-02-20 04:07:41'),
(24,	'Corsair Dark Core RGB',	4,	1200000,	'2026-02-01 00:00:00',	'2026-02-20 04:23:04',	'2026-02-20 04:23:04');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` tinytext NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (`id`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1,	'admin',	'30761500fc3a0012343f42c97048fd16fe30b9bf8366ee4a5216cabe18655979ead8582ae04533f035af8c3b1e808ed162a83ea6c8999cc13653dcd08d93d7df/WJHYD8UJDp1jC81p68AsQPX7IDsFEpHVoHixnczoHQ=',	'2026-02-19 10:11:38',	'2026-02-19 10:11:38');

-- 2026-02-20 06:24:56 UTC
