-- ============================================
--  CookEase — MySQL Database Export
--  Database: cookease_db
--  Generated for: ICT 2204 Web Technologies
--  Student: W. P. S. P. Weerasinghe | ICT/2023/018
-- ============================================

CREATE DATABASE IF NOT EXISTS `cookease_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cookease_db`;

-- ── Table: users ──────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL UNIQUE,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Table: recipes ────────────────────────────
CREATE TABLE IF NOT EXISTS `recipes` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(150) NOT NULL,
  `category`     VARCHAR(50)  NOT NULL,
  `cook_time`    VARCHAR(50)  NOT NULL,
  `servings`     VARCHAR(50)  NOT NULL,
  `description`  TEXT         NOT NULL,
  `ingredients`  TEXT         NOT NULL,
  `steps`        TEXT         NOT NULL,
  `author_name`  VARCHAR(100) NOT NULL,
  `author_email` VARCHAR(100) NOT NULL,
  `user_id`      INT(11)      DEFAULT NULL,
  `created_at`   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Table: messages (contact form) ────────────
CREATE TABLE IF NOT EXISTS `messages` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL,
  `subject`    VARCHAR(200) DEFAULT NULL,
  `message`    TEXT         NOT NULL,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
