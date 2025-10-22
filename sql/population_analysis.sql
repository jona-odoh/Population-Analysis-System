-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 21, 2025 at 02:12 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `population_analysis`
--

-- --------------------------------------------------------

--
-- Table structure for table `populations`
--

CREATE TABLE `populations` (
  `id` int(11) NOT NULL,
  `region_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `total_population` int(11) NOT NULL,
  `male` int(11) NOT NULL,
  `female` int(11) NOT NULL,
  `age_0_14` int(11) NOT NULL,
  `age_15_64` int(11) NOT NULL,
  `age_65_plus` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `populations`
--

INSERT INTO `populations` (`id`, `region_id`, `year`, `total_population`, `male`, `female`, `age_0_14`, `age_15_64`, `age_65_plus`, `created_at`) VALUES
(1, 1, 2020, 500000, 250000, 250000, 150000, 300000, 50000, '2025-08-20 20:34:50'),
(2, 1, 2021, 510000, 255000, 255000, 151000, 305000, 54000, '2025-08-20 20:34:50'),
(3, 1, 2022, 530000, 265000, 265000, 160000, 310000, 60000, '2025-08-20 20:34:50'),
(4, 1, 2023, 540000, 270000, 270000, 162000, 315000, 63000, '2025-08-20 20:34:50'),
(5, 1, 2024, 550000, 275000, 275000, 165000, 318000, 67000, '2025-08-20 20:34:50'),
(6, 2, 2020, 400000, 200000, 200000, 120000, 240000, 40000, '2025-08-20 20:34:50'),
(7, 2, 2021, 420000, 210000, 210000, 125000, 255000, 40000, '2025-08-20 20:34:50'),
(8, 2, 2022, 430000, 215000, 215000, 127000, 260000, 43000, '2025-08-20 20:34:50'),
(9, 2, 2023, 445000, 222000, 223000, 130000, 270000, 45000, '2025-08-20 20:34:50'),
(10, 2, 2024, 460000, 230000, 230000, 135000, 275000, 50000, '2025-08-20 20:34:50'),
(11, 3, 2020, 300000, 150000, 150000, 90000, 180000, 30000, '2025-08-20 20:34:50'),
(12, 3, 2021, 310000, 155000, 155000, 93000, 185000, 32000, '2025-08-20 20:34:50'),
(13, 3, 2022, 320000, 160000, 160000, 96000, 190000, 34000, '2025-08-20 20:34:50'),
(14, 3, 2023, 335000, 167000, 168000, 100000, 200000, 35000, '2025-08-20 20:34:50'),
(15, 3, 2024, 345000, 173000, 172000, 103000, 205000, 37000, '2025-08-20 20:34:50'),
(16, 4, 2020, 450000, 225000, 225000, 130000, 270000, 50000, '2025-08-20 20:34:50'),
(17, 4, 2021, 460000, 230000, 230000, 132000, 275000, 53000, '2025-08-20 20:34:50'),
(18, 4, 2022, 470000, 235000, 235000, 135000, 280000, 55000, '2025-08-20 20:34:50'),
(19, 4, 2023, 485000, 242000, 243000, 138000, 290000, 57000, '2025-08-20 20:34:50'),
(20, 4, 2024, 495000, 247000, 248000, 140000, 295000, 60000, '2025-08-20 20:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `regions`
--

CREATE TABLE `regions` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `regions`
--

INSERT INTO `regions` (`id`, `name`, `code`) VALUES
(1, 'North', 'N'),
(2, 'South', 'S'),
(3, 'East', 'E'),
(4, 'West', 'W');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `is_admin`, `created_at`) VALUES
(1, 'Admin', 'admin@example.com', '$2y$10$Q8e7mQG2yMQpCYxHf3pFxeX9qZfH3CkqD6Kq6G1q7nVQzY9rIUeOS', 1, '2025-08-20 20:34:49'),
(2, 'admin', 'admin@admin.com', '$2y$10$RFPvG2ev6cdJer4XY2wyXOTFMg3OmLCh/PsonzX8pzgbh3/sox4ce', 1, '2025-08-20 20:37:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `populations`
--
ALTER TABLE `populations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_region_year` (`region_id`,`year`);

--
-- Indexes for table `regions`
--
ALTER TABLE `regions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `populations`
--
ALTER TABLE `populations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `regions`
--
ALTER TABLE `regions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `populations`
--
ALTER TABLE `populations`
  ADD CONSTRAINT `fk_pop_region` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
