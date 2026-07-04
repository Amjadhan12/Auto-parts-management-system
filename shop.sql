-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 29, 2024 at 01:03 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop`
--
CREATE DATABASE IF NOT EXISTS `shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `shop`;

-- --------------------------------------------------------

--
-- Table structure for table `jan`
--
-- Creation: Jul 02, 2024 at 02:46 AM
-- Last update: Aug 29, 2024 at 10:32 AM
--

CREATE TABLE `jan` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `trackname` varchar(50) NOT NULL,
  `size` varchar(50) NOT NULL,
  `comiin` int(20) NOT NULL,
  `outt` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- RELATIONSHIPS FOR TABLE `jan`:
--

--
-- Dumping data for table `jan`
--

INSERT INTO `jan` (`id`, `name`, `trackname`, `size`, `comiin`, `outt`) VALUES
(68, 'shinwariking', 'hino', '', 120, 250),
(70, 'santerbot', 'hino', '19', 450, 1350),
(71, 'santerbot', 'mazda', '19', 120, 1350),
(72, 'santerbote', 'ERD', '19', 450, 1350),
(73, 'shinwariking', 'hino', '', 1250, 1650),
(74, 'wilepana', 'hino', '48', 450, 650),
(75, 'new item', 'new', 'lajfdlkla', 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jan`
--
ALTER TABLE `jan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jan`
--
ALTER TABLE `jan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;


--
-- Metadata
--
USE `phpmyadmin`;

--
-- Metadata for table jan
--

--
-- Metadata for database shop
--
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
