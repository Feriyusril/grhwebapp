-- =============================================
-- GRH Apparel Database Schema & Sample Data
-- Laravel 11 E-commerce Application
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;

-- Drop tables if exist
DROP TABLE IF EXISTS `banners`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `coupon_user`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `designs`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `pricing_rules`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `profiles`;
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `variants`;

-- Create tables
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text,
  `description` longtext,
  `base_price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_customizable` tinyint(1) NOT NULL DEFAULT '0',
  `tags` json DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `sku` varchar(255) NOT NULL,
  `color` varchar(100) NOT NULL,
  `size` varchar(50) NOT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `variants_sku_unique` (`sku`),
  KEY `variants_product_id_foreign` (`product_id`),
  CONSTRAINT `variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `designs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `canvas_data` longtext NOT NULL,
  `preview_path` varchar(255) DEFAULT NULL,
  `side` enum('front','back') NOT NULL DEFAULT 'front',
  `width_mm` decimal(8,2) NOT NULL,
  `height_mm` decimal(8,2) NOT NULL,
  `area_cm2` decimal(8,2) NOT NULL,
  `dpi_min` int NOT NULL DEFAULT '150',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `designs_user_id_foreign` (`user_id`),
  KEY `designs_variant_id_foreign` (`variant_id`),
  CONSTRAINT `designs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `designs_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pricing_rules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `tarif_cm2` decimal(8,2) NOT NULL DEFAULT '0.25',
  `process_fee` decimal(10,2) NOT NULL DEFAULT '8000.00',
  `xl_surcharge` decimal(10,2) NOT NULL DEFAULT '5000.00',
  `rush_fee` decimal(10,2) NOT NULL DEFAULT '15000.00',
  `metallic_fee` decimal(10,2) NOT NULL DEFAULT '10000.00',
  `glow_fee` decimal(10,2) NOT NULL DEFAULT '12000.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `type` enum('fixed','percent') NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `minimum_amount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int DEFAULT NULL,
  `used_count` int NOT NULL DEFAULT '0',
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `image_path` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `location` varchar(100) NOT NULL DEFAULT 'home_hero',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Kaos Polos', 'kaos-polos', 'Kaos polos berkualitas tinggi untuk custom printing', 1, 1, NOW(), NOW()),
(2, 'Kaos Premium', 'kaos-premium', 'Kaos premium dengan bahan terbaik', 1, 2, NOW(), NOW()),
(3, 'Kaos Anak', 'kaos-anak', 'Kaos khusus untuk anak-anak', 1, 3, NOW(), NOW());

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin GRH', 'admin@grhapparel.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(2, 'Customer Test', 'customer@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `is_active`, `is_featured`, `is_customizable`, `tags`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kaos Cotton Combed 30s', 'kaos-cotton-combed-30s', 'Kaos cotton combed 30s berkualitas tinggi', 'Kaos cotton combed 30s dengan bahan yang nyaman dan berkualitas tinggi. Cocok untuk custom printing dengan teknologi DTF.', 45000.00, 1, 1, 1, '["DTF Ready", "Cotton", "Combed"]', 1, NOW(), NOW()),
(2, 1, 'Kaos Cotton Combed 24s', 'kaos-cotton-combed-24s', 'Kaos cotton combed 24s premium', 'Kaos cotton combed 24s dengan kualitas premium. Bahan lebih tebal dan nyaman digunakan.', 55000.00, 1, 1, 1, '["DTF Ready", "Cotton", "Premium"]', 2, NOW(), NOW()),
(3, 2, 'Kaos Bamboo Fiber', 'kaos-bamboo-fiber', 'Kaos serat bambu eco-friendly', 'Kaos dari serat bambu yang ramah lingkungan dan sangat nyaman. Anti-bakteri dan menyerap keringat.', 75000.00, 1, 1, 1, '["DTF Ready", "Bamboo", "Eco-Friendly"]', 3, NOW(), NOW());

INSERT INTO `variants` (`id`, `product_id`, `sku`, `color`, `size`, `base_price`, `stock`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'CC30S-WHT-S', 'Putih', 'S', 45000.00, 100, 1, NOW(), NOW()),
(2, 1, 'CC30S-WHT-M', 'Putih', 'M', 45000.00, 100, 1, NOW(), NOW()),
(3, 1, 'CC30S-WHT-L', 'Putih', 'L', 45000.00, 100, 1, NOW(), NOW()),
(4, 1, 'CC30S-WHT-XL', 'Putih', 'XL', 50000.00, 100, 1, NOW(), NOW()),
(5, 1, 'CC30S-BLK-S', 'Hitam', 'S', 45000.00, 100, 1, NOW(), NOW()),
(6, 1, 'CC30S-BLK-M', 'Hitam', 'M', 45000.00, 100, 1, NOW(), NOW()),
(7, 1, 'CC30S-BLK-L', 'Hitam', 'L', 45000.00, 100, 1, NOW(), NOW()),
(8, 1, 'CC30S-BLK-XL', 'Hitam', 'XL', 50000.00, 100, 1, NOW(), NOW()),
(9, 2, 'CC24S-WHT-S', 'Putih', 'S', 55000.00, 50, 1, NOW(), NOW()),
(10, 2, 'CC24S-WHT-M', 'Putih', 'M', 55000.00, 50, 1, NOW(), NOW()),
(11, 3, 'BMB-GRN-S', 'Hijau', 'S', 75000.00, 30, 1, NOW(), NOW()),
(12, 3, 'BMB-GRN-M', 'Hijau', 'M', 75000.00, 30, 1, NOW(), NOW());

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'https://via.placeholder.com/400x400/ffffff/000000?text=Cotton+Combed+30s', 'Kaos Cotton Combed 30s', 1, NOW(), NOW()),
(2, 2, 'https://via.placeholder.com/400x400/f0f0f0/333333?text=Cotton+Combed+24s', 'Kaos Cotton Combed 24s', 1, NOW(), NOW()),
(3, 3, 'https://via.placeholder.com/400x400/e8f5e8/2d5a2d?text=Bamboo+Fiber', 'Kaos Bamboo Fiber', 1, NOW(), NOW());

INSERT INTO `pricing_rules` (`id`, `name`, `tarif_cm2`, `process_fee`, `xl_surcharge`, `rush_fee`, `metallic_fee`, `glow_fee`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Default DTF Pricing', 0.25, 8000.00, 5000.00, 15000.00, 10000.00, 12000.00, 1, NOW(), NOW());

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `minimum_amount`, `usage_limit`, `used_count`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WELCOME10', 'percent', 10.00, 100000.00, 100, 0, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 1, NOW(), NOW()),
(2, 'NEWCUSTOMER', 'fixed', 25000.00, 150000.00, 50, 0, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY), 1, NOW(), NOW()),
(3, 'BULK50', 'percent', 15.00, 500000.00, 20, 0, NOW(), DATE_ADD(NOW(), INTERVAL 90 DAY), 1, NOW(), NOW());

INSERT INTO `banners` (`id`, `title`, `subtitle`, `description`, `link_url`, `button_text`, `location`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Design Your Dream Tee', 'Teknologi DTF Printing Terdepan', 'Wujudkan kreativitas Anda dengan tools desain profesional dan hasil cetak berkualitas tinggi', '/designer', 'Mulai Desain', 'home_hero', 1, 1, NOW(), NOW());

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', NOW(), NOW()),
(2, 'customer', 'web', NOW(), NOW());

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'manage products', 'web', NOW(), NOW()),
(2, 'manage orders', 'web', NOW(), NOW()),
(3, 'manage users', 'web', NOW(), NOW()),
(4, 'view admin dashboard', 'web', NOW(), NOW());

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2);

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000001_create_categories_table', 1),
(5, '2024_01_01_000002_create_products_table', 1),
(6, '2024_01_01_000003_create_variants_table', 1),
(7, '2024_01_01_000004_create_product_images_table', 1),
(8, '2024_01_01_000005_create_designs_table', 1),
(9, '2024_01_01_000006_create_pricing_rules_table', 1),
(10, '2024_01_01_000007_create_coupons_table', 1),
(11, '2024_01_01_000008_create_banners_table', 1),
(12, '2024_01_01_000009_create_permission_tables', 1);

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================
-- Sample Data Summary:
-- - 3 Categories (Kaos Polos, Premium, Anak)
-- - 3 Products with variants and images
-- - 12 Product variants (different colors/sizes)
-- - 1 Pricing rule for DTF calculation
-- - 3 Sample coupons
-- - 1 Homepage banner
-- - 2 Users (1 admin, 1 customer)
-- - Roles and permissions setup
-- =============================================

