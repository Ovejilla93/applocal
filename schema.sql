CREATE DATABASE IF NOT EXISTS applocal_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE applocal_db;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'applocal_user'@'localhost'
  IDENTIFIED BY 'AppLocal2026!';

GRANT ALL PRIVILEGES ON applocal_db.* TO 'applocal_user'@'localhost';
FLUSH PRIVILEGES;
