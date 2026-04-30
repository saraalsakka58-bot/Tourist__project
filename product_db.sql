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
-- Database: `product_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`) VALUES
(4, 'Dubai', 800.00, 'dubia.jpeg', 'Discover luxury in Dubai! Visit Burj Khalifa, enjoy a desert safari, and shop in the world’s largest and most famous malls.'),
(5, 'Tokyo', 900.00, 'tokyo.jpeg', 'A perfect blend of technology and tradition. Explore ancient temples alongside futuristic technology districts.'),
(6, 'Barcelona', 480.00, 'barrclona.jpeg', 'Enjoy beautiful beaches, visit the famous Camp Nou stadium, and admire Gaudi’s unique architectural masterpieces.'),
(7, 'New York', 800.00, 'new yourk.jpeg', 'The city that never sleeps! Explore Times Square, Central Park, and the iconic Statue of Liberty.'),
(8, 'Sydney', 1000.00, 'sydney.jpeg', 'Visit the stunning Sydney Opera House, enjoy beautiful beaches, and experience the breathtaking nature of Australia.'),
(9, 'Cairo', 400.00, 'Cairo.jpeg', 'Discover the Great Pyramids, the Egyptian Museum, and enjoy a peaceful Nile cruise in the heart of Cairo.'),
(10, 'Istanbul', 550.00, 'istanbul.jpeg', 'Explore Hagia Sophia, take a Bosphorus cruise, and experience the vibrant culture and historic Grand Bazaar.'),
(11, 'Germany', 650.00, 'Germany.jpeg', 'Tour through modern cities, legendary historic castles, and the stunning natural beauty of the Black Forest.'),
(12, 'Moscow', 500.00, 'moscow.jpeg', 'Visit the Red Square and the Kremlin, and learn about the unique Russian culture and its magnificent architecture.'),
(19, 'Paris', 3000.00, 'paris.jpeg', 'The City of Light. Famous for its romantic atmosphere, iconic Eiffel Tower'),
(22, 'Syria', 2000.00, 'Syria.jpg', 'Experience the magic of the world’s oldest cities.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
