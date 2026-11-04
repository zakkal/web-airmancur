-- Fix missing tables for projectwater database
-- Run this in phpMyAdmin or MySQL CLI

USE projectwater;

-- Create show_keyframes table
CREATE TABLE IF NOT EXISTS `show_keyframes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `show_id` bigint unsigned NOT NULL,
  `timestamp` int NOT NULL,
  `type` enum('led', 'pump', 'effect') NOT NULL DEFAULT 'led',
  `data` json NOT NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  INDEX `show_keyframes_show_id_index` (`show_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create shows table if not exists
CREATE TABLE IF NOT EXISTS `shows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `description` text NULL,
  `audio_file` varchar(255) NULL,
  `thumbnail` varchar(255) NULL,
  `duration` int NOT NULL DEFAULT 0,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create show_schedules table if not exists
CREATE TABLE IF NOT EXISTS `show_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `show_id` bigint unsigned NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `status` enum('pending', 'playing', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `started_at` datetime NULL,
  `completed_at` datetime NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  INDEX `show_schedules_show_id_index` (`show_id`),
  INDEX `show_schedules_scheduled_at_index` (`scheduled_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create activity_logs table if not exists
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `action` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `user` varchar(255) NOT NULL DEFAULT 'System',
  `ip_address` varchar(255) NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  INDEX `activity_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create pump_states table if not exists
CREATE TABLE IF NOT EXISTS `pump_states` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `pump_number` int NOT NULL,
  `speed` int NOT NULL DEFAULT 0,
  `is_on` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  UNIQUE INDEX `pump_states_pump_number_unique` (`pump_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create power_logs table if not exists
CREATE TABLE IF NOT EXISTS `power_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `voltage` float NULL DEFAULT 12,
  `current` float NULL DEFAULT 0,
  `power_watts` float NOT NULL DEFAULT 0,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create color_presets table if not exists
CREATE TABLE IF NOT EXISTS `color_presets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `red` int NOT NULL,
  `green` int NOT NULL,
  `blue` int NOT NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create dmx_lights table if not exists
CREATE TABLE IF NOT EXISTS `dmx_lights` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `dmx_start_address` int NOT NULL,
  `led_type` enum('RGB', 'RGBW', 'SINGLE') NOT NULL DEFAULT 'RGB',
  `channel_count` int NOT NULL DEFAULT 3,
  `position` int NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `saved_color` varchar(7) NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  UNIQUE INDEX `dmx_lights_dmx_start_address_unique` (`dmx_start_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SELECT 'All tables created successfully!' AS status;
