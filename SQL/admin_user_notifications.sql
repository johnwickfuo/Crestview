-- ============================================================================
-- Feature: Admin -> User Notifications
-- Database: admin_crestview
-- Generated: 2026-06-20
--
-- This feature sends in-app notifications from the admin panel to users.
-- It reuses the existing `notifications` table (no schema changes are
-- required if that table already exists). This script is idempotent: it
-- only creates the table if it is missing, so it is safe to run on any
-- environment to guarantee the feature works.
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Table structure for table `notifications`
-- (created only if it does not already exist)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `icon` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------
-- Indexes / AUTO_INCREMENT
-- Wrapped in a stored procedure so re-running does not error if the
-- key / auto_increment already exist.
-- --------------------------------------------------------

DELIMITER $$

DROP PROCEDURE IF EXISTS `__crestview_setup_notifications` $$
CREATE PROCEDURE `__crestview_setup_notifications`()
BEGIN
    -- PRIMARY KEY on id
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'notifications'
          AND INDEX_NAME = 'PRIMARY'
    ) THEN
        ALTER TABLE `notifications` ADD PRIMARY KEY (`id`);
    END IF;

    -- Index on user_id
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'notifications'
          AND INDEX_NAME = 'notifications_user_id_foreign'
    ) THEN
        ALTER TABLE `notifications` ADD KEY `notifications_user_id_foreign` (`user_id`);
    END IF;

    -- AUTO_INCREMENT on id
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'notifications'
          AND COLUMN_NAME = 'id'
          AND EXTRA LIKE '%auto_increment%'
    ) THEN
        ALTER TABLE `notifications` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
    END IF;
END $$

DELIMITER ;

CALL `__crestview_setup_notifications`();
DROP PROCEDURE IF EXISTS `__crestview_setup_notifications`;

COMMIT;
