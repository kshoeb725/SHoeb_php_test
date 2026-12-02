-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:32 AM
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
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `dish_name` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `food_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `available_date` varchar(50) DEFAULT NULL,
  `description` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `dish_name`, `category`, `food_type`, `price`, `available_date`, `description`) VALUES
(3, 'Samsoa', 'A', 'Veg', 60.00, '10-05-2004', 'take your Samsoa 2222'),
(4, 'Dosha', 'Red', 'veg', 1500.00, '15-05-2004', 'have your bit '),
(5, 'burger', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(6, 'burger2', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(7, 'burger3', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(8, 'burger4', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(9, 'burger5', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(10, 'burger6', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(11, 'burger7', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99'),
(12, 'burger8', 'B', 'Non Veg', 15000.00, '10-08-2004', 'Only for 99');


-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `Mobile` int(11) DEFAULT NULL,
  `birth` varchar(50) DEFAULT NULL,
  `food` enum('Vegetarian','Non-Vegetarian') DEFAULT NULL,
  `City` enum('Mumbai','Pune','Nashik') DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `Mobile`, `birth`, `food`, `City`, `Address`) VALUES
(1, 'shoeb', 'mastershoyab786@gmail.com', '$2y$10$2E3j/73dg/yfn2tWDkWw8eVIBAOB7.7qPw98Tt/3hxe1tJAuTXZ6C', 2147483647, '10-07-2004', 'Vegetarian', 'Mumbai', 'naigoan east');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
