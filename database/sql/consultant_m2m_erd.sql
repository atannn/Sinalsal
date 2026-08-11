-- Consultant ERD (Many-to-Many Simplified Version)
-- Dedicated schema: cv_sinalsal_consultant_erd
-- This script uses a standalone consultant schema for ERD purposes.
-- To keep the schema self-contained, the tables users, categories,
-- products, and product_variants are recreated inside this schema.
--
-- Important:
-- MySQL does NOT create pivot tables automatically for many-to-many.
-- Therefore, the pivot table `consultation_product_variant` is created explicitly here.
--
-- Note:
-- This script rebuilds the schema from scratch so the ERD stays clean.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS `cv_sinalsal_consultant_erd`;

CREATE DATABASE `cv_sinalsal_consultant_erd`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cv_sinalsal_consultant_erd`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  `phone_number` VARCHAR(255) NULL,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `image` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `status` ENUM('draft','active','inactive') NOT NULL DEFAULT 'draft',
  `product_type` ENUM('paket','non_paket') NOT NULL DEFAULT 'non_paket',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_status` (`status`),
  KEY `idx_products_type` (`product_type`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `sku` VARCHAR(255) NOT NULL,
  `voltage` VARCHAR(255) NOT NULL,
  `wattage` VARCHAR(255) NOT NULL,
  `installation_type` ENUM('on_grid','off_grid') NULL,
  `nominal_kwp` DECIMAL(10,3) NULL,
  `inverter_kw` DECIMAL(10,3) NULL,
  `battery_ah` DECIMAL(12,2) NULL,
  `roof_area_m2` DECIMAL(10,2) NULL,
  `is_consultant_ready` TINYINT(1) NOT NULL DEFAULT 0,
  `price` DECIMAL(15,2) NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `weight` INT UNSIGNED NOT NULL DEFAULT 0,
  `dimensions` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_product_variants_sku` (`sku`),
  KEY `idx_product_variants_product` (`product_id`),
  KEY `idx_product_variants_installation` (`installation_type`),
  KEY `idx_product_variants_consultant_ready` (`is_consultant_ready`),
  CONSTRAINT `fk_product_variants_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `consultations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `consultation_code` VARCHAR(40) NOT NULL,
  `installation_type` ENUM('on_grid','off_grid') NOT NULL,
  `status` ENUM('draft','calculated','recommended','completed','cancelled') NOT NULL DEFAULT 'draft',
  `placement_type` ENUM('atap','lahan') NULL,
  `available_area_m2` DECIMAL(10,2) NULL,
  `pln_power_va` INT UNSIGNED NULL,
  `monthly_bill_rp` DECIMAL(14,2) NULL,
  `target_savings_percent` DECIMAL(5,2) NULL,
  `total_daily_energy_wh` DECIMAL(14,2) NULL,
  `required_kwp` DECIMAL(10,3) NULL,
  `required_inverter_kw` DECIMAL(10,3) NULL,
  `required_battery_ah` DECIMAL(12,2) NULL,
  `required_area_m2` DECIMAL(10,2) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_consultations_code` (`consultation_code`),
  KEY `idx_consultations_user` (`user_id`),
  KEY `idx_consultations_type` (`installation_type`),
  KEY `idx_consultations_status` (`status`),
  CONSTRAINT `fk_consultations_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `consultation_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `consultation_id` BIGINT UNSIGNED NOT NULL,
  `device_name` VARCHAR(150) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `power_watt` INT UNSIGNED NOT NULL,
  `usage_hour_per_day` DECIMAL(5,2) NOT NULL,
  `daily_energy_wh` DECIMAL(14,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_consultation_items_consultation` (`consultation_id`),
  CONSTRAINT `fk_consultation_items_consultation`
    FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `consultation_product_variant` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `consultation_id` BIGINT UNSIGNED NOT NULL,
  `product_variant_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_consultation_product_variant_pair` (`consultation_id`, `product_variant_id`),
  KEY `idx_consultation_product_variant_variant` (`product_variant_id`),
  CONSTRAINT `fk_consultation_product_variant_consultation`
    FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consultation_product_variant_variant`
    FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `consultant_engine_params` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `value_decimal` DECIMAL(14,4) NOT NULL,
  `unit` VARCHAR(30) NULL,
  `applies_to` ENUM('all','on_grid','off_grid') NOT NULL DEFAULT 'all',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_consultant_engine_params_code` (`code`),
  KEY `idx_consultant_engine_params_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `consultant_engine_params` (`code`, `name`, `value_decimal`, `unit`, `applies_to`, `is_active`)
VALUES
  ('PSH', 'Peak Sun Hour', 4.2000, 'hour/day', 'all', 1),
  ('PLN_TARIFF', 'Tarif PLN', 1700.0000, 'Rp/kWh', 'on_grid', 1),
  ('REGULATION_FACTOR', 'Faktor Batas Regulasi', 1.0000, 'ratio', 'on_grid', 1),
  ('ROOF_AREA_PER_KWP', 'Kebutuhan Luas Atap per kWp', 9.1000, 'm2/kWp', 'all', 1),
  ('SYSTEM_EFFICIENCY', 'Efisiensi Sistem', 0.7000, 'ratio', 'off_grid', 1),
  ('DOD', 'Depth of Discharge', 0.6500, 'ratio', 'off_grid', 1),
  ('AUTONOMY_DAYS', 'Autonomy Days', 3.0000, 'day', 'off_grid', 1),
  ('SYSTEM_VOLTAGE', 'Tegangan Sistem', 12.0000, 'V', 'off_grid', 1)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `value_decimal` = VALUES(`value_decimal`),
  `unit` = VALUES(`unit`),
  `applies_to` = VALUES(`applies_to`),
  `is_active` = VALUES(`is_active`);

SET FOREIGN_KEY_CHECKS = 1;
