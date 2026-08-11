-- PLTS Expert Feature Schema
-- Compatible with MySQL 8+
-- Import this file in MySQL Workbench, then use:
-- Database > Reverse Engineer
-- This script creates a dedicated schema so it does not modify the main app schema.
-- Dedicated schema name: cv_sinalsal_expert

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `cv_sinalsal_expert`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cv_sinalsal_expert`;

CREATE TABLE IF NOT EXISTS `plts_engine_params` (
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
  UNIQUE KEY `uq_plts_engine_params_code` (`code`),
  KEY `idx_plts_engine_params_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plts_consultations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to app users.id (logical reference, no FK)',
  `consultation_code` VARCHAR(40) NOT NULL,
  `installation_type` ENUM('on_grid','off_grid') NOT NULL,
  `pln_power_va` INT UNSIGNED NULL,
  `monthly_bill_rp` DECIMAL(14,2) NULL,
  `daily_energy_kwh` DECIMAL(10,3) NULL,
  `required_kwp` DECIMAL(10,3) NOT NULL,
  `required_inverter_kw` DECIMAL(10,3) NULL,
  `required_battery_ah` DECIMAL(12,2) NULL,
  `required_roof_area_m2` DECIMAL(10,2) NULL,
  `selected_product_id` BIGINT UNSIGNED NULL COMMENT 'Reference to app products.id (logical reference, no FK)',
  `selected_variant_id` BIGINT UNSIGNED NULL COMMENT 'Reference to app product_variants.id (logical reference, no FK)',
  `result_json` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_plts_consultations_code` (`consultation_code`),
  KEY `idx_plts_consultations_user` (`user_id`),
  KEY `idx_plts_consultations_type` (`installation_type`),
  KEY `idx_plts_consultations_product` (`selected_product_id`),
  KEY `idx_plts_consultations_variant` (`selected_variant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plts_consultation_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `consultation_id` BIGINT UNSIGNED NOT NULL,
  `device_name` VARCHAR(120) NOT NULL,
  `power_watt` INT UNSIGNED NOT NULL,
  `usage_hour_per_day` DECIMAL(5,2) NOT NULL,
  `energy_wh_day` DECIMAL(12,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_plts_items_consultation` (`consultation_id`),
  CONSTRAINT `fk_plts_items_consultation`
    FOREIGN KEY (`consultation_id`) REFERENCES `plts_consultations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plts_package_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to app products.id (logical reference, no FK)',
  `product_variant_id` BIGINT UNSIGNED NULL COMMENT 'Reference to app product_variants.id (logical reference, no FK)',
  `installation_type` ENUM('on_grid','off_grid') NOT NULL,
  `nominal_kwp` DECIMAL(10,3) NOT NULL,
  `inverter_kw` DECIMAL(10,3) NULL,
  `battery_ah` DECIMAL(12,2) NULL,
  `roof_area_m2` DECIMAL(10,2) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_plts_package_profiles_product` (`product_id`),
  KEY `idx_plts_package_profiles_variant` (`product_variant_id`),
  KEY `idx_plts_package_profiles_type_active` (`installation_type`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plts_recommendation_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `consultation_id` BIGINT UNSIGNED NOT NULL,
  `package_profile_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to app products.id (logical reference, no FK)',
  `product_variant_id` BIGINT UNSIGNED NULL COMMENT 'Reference to app product_variants.id (logical reference, no FK)',
  `score` DECIMAL(10,4) NOT NULL,
  `kwp_gap` DECIMAL(10,4) NULL,
  `battery_gap` DECIMAL(12,2) NULL,
  `rank_order` INT UNSIGNED NOT NULL,
  `is_selected` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_plts_reco_consultation` (`consultation_id`),
  KEY `idx_plts_reco_package_profile` (`package_profile_id`),
  KEY `idx_plts_reco_product` (`product_id`),
  KEY `idx_plts_reco_variant` (`product_variant_id`),
  CONSTRAINT `fk_plts_reco_consultation`
    FOREIGN KEY (`consultation_id`) REFERENCES `plts_consultations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_plts_reco_package_profile`
    FOREIGN KEY (`package_profile_id`) REFERENCES `plts_package_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default engine parameters
INSERT INTO `plts_engine_params` (`code`, `name`, `value_decimal`, `unit`, `applies_to`, `is_active`)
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
