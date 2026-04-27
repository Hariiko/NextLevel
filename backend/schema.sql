-- NextLevel - Esquema mínimo para usuarios
-- Ejecuta esto en HeidiSQL (o phpMyAdmin).

CREATE DATABASE IF NOT EXISTS nextlevel
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nextlevel;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(254) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
