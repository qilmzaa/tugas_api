-- ============================================================
-- Database : data_api
-- Tabel    : users
-- Untuk tugas praktik "Data Users dari JSON API"
-- Jalankan dengan:  mysql -u root < database.sql
--   atau import via phpMyAdmin di XAMPP
-- ============================================================

CREATE DATABASE IF NOT EXISTS `data_api`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `data_api`;

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id`       INT NOT NULL AUTO_INCREMENT,
  `name`     VARCHAR(100) NOT NULL,
  `username` VARCHAR(50)  NOT NULL,
  `email`    VARCHAR(100) NOT NULL,
  `address`  TEXT         NULL COMMENT 'JSON: street, suite, city, zipcode',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
