-- Create database (run once)
-- CREATE DATABASE population_analysis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE population_analysis;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS regions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  code VARCHAR(10) UNIQUE
);

CREATE TABLE IF NOT EXISTS populations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  region_id INT NOT NULL,
  year INT NOT NULL,
  total_population INT NOT NULL,
  male INT NOT NULL,
  female INT NOT NULL,
  age_0_14 INT NOT NULL,
  age_15_64 INT NOT NULL,
  age_65_plus INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pop_region FOREIGN KEY (region_id) REFERENCES regions(id) ON DELETE CASCADE,
  UNIQUE KEY uniq_region_year (region_id, year)
);
