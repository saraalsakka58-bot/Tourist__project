-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 08:29 PM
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
-- Database: `log-in`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `email`, `password`, `role`) VALUES
(9, 'sara', 'sara@gmail.com', '$2y$10$IRa6m.9B96yc0SpExQK5yu8/g40te8cIjjM6OS5tIKKFYOYrMineW', 'admin'),
(10, 'lana', 'lana@gmail.com', '$2y$10$qpKhR27X.Nm6JPRYqdba1uIQVjayr.SR5FTBSlkMOMm/RrUGYyF4e', 'user'),
(13, 'aya', 'aya@gmail.com', '$2y$10$NWaxFDqANAcES2y84rAnd.0MdyQgvxyJ/L/kZb3VFwgU40SW9xGay', 'user'),
(14, 'leen', 'leen@gmail.com', '$2y$10$cmdYQO0icb5OI3ALFPHGR.LCndZGqXkkXC3ATyuRno63LZe8eaKUq', 'user'),
(15, 'mohammad', 'mohammad@gmail.com', '$2y$10$SZmOIefXLe72RupMO.pKoOu08zMEGr4XxOhmvcL6lioY3U/YqnWLm', 'user'),
(16, 'ahmad', 'ahmad@gmail.com', '$2y$10$TwiqTgJkXDx3GXkMNMz5deo2MH4IexswEHqyZdmkLLKcv09Pp3EuO', 'user'),
(27, 'maria', 'maria@gmail.com', '$2y$10$iG6UIPvwIYx5HQXmVfJEFet2BaIH0rWunc.dOqo/1JRbnU73cehYC', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
