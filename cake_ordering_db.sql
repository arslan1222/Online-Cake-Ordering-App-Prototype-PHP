-- Downloaded from phpMyAdmin

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 08, 2025 at 05:51 PM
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
-- Database: `cake_ordering_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Id` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Emailid` varchar(50) NOT NULL,
  `Contact` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Id`, `Name`, `Password`, `Emailid`, `Contact`) VALUES
(1, 'Arslan Haider', '$2y$10$mySQ8NNVnWNwj34lXayCBO4pMFQzRlxBApIxFPSlaZEpsP4M3Egh2', 'admin@gmail.com', '1234567890'),
(2, 'Admin Name', '$2y$10$TJmzgMPeQgsyoJ4NW/L5Qettz0AwTzG5caBgpG7bJeVFPYSTv5HBa', 'admin2@gmail.com', '1234567890');

-- --------------------------------------------------------

--
-- Table structure for table `cakes`
--

CREATE TABLE `cakes` (
  `cakeId` int(11) NOT NULL,
  `cakeName` varchar(100) NOT NULL,
  `cakePrice` decimal(10,2) NOT NULL,
  `cakePicture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cakes`
--

INSERT INTO `cakes` (`cakeId`, `cakeName`, `cakePrice`, `cakePicture`) VALUES
(1, 'Test Cake', 10.00, 'food_18.png'),
(2, 'Cup Cake', 14.00, 'food_17.png'),
(3, 'Vegan Cake', 12.00, 'food_19.png'),
(4, 'Sliced Cake', 15.00, 'food_20.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_id` int(11) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Contact` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_id`, `UserName`, `Password`, `Email`, `Contact`) VALUES
(1, 'Arslan Rauf', '$2y$10$iRp8VHNYx6SAYMyclysZ6.KShKQZaWWFmvRuCWQpG3S6ddwasi/za', 'arslan@gmail.com', '03217077229'),
(3, 'Faizan Khalid', '$2y$10$LKyaSiOBTet7upJIvmTDveJkG1YFakgGVvrDHO7qzSQHDzFg0GnVG', 'abdullah@gmail.com', '03472382877'),
(20, 'Mustafa Haider', '$2y$10$60rKycqwilNgyQGdjo5Rb.f9iPGTGSPcyhohZz8ms3MGDBOnUMFSy', 'mustafa@gmail.com', '03472382877');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `cakes`
--
ALTER TABLE `cakes`
  ADD PRIMARY KEY (`cakeId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
