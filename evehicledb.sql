-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 11, 2023 at 01:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evehicledb`
--

-- --------------------------------------------------------

--
-- Table structure for table `addcharge`
--

CREATE TABLE `addcharge` (
  `id` int(11) NOT NULL,
  `chargeid` int(11) NOT NULL,
  `billedon` int(11) NOT NULL,
  `passid` int(11) NOT NULL,
  `stationintime` int(11) NOT NULL,
  `stationouttime` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `cashreceivedby` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addcharge`
--

INSERT INTO `addcharge` (`id`, `chargeid`, `billedon`, `passid`, `stationintime`, `stationouttime`, `amount`, `cashreceivedby`) VALUES
(9, 888, 0, 1254124, 0, 0, 1330, 0),
(10, 12345, 2023, 11, 10, 10, 500, 0),
(11, 12345, 2023, 11, 10, 10, 500, 0);

-- --------------------------------------------------------

--
-- Table structure for table `addpassbooking`
--

CREATE TABLE `addpassbooking` (
  `id` int(11) NOT NULL,
  `passid` int(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `mobilenumber` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `vehiclenumber` varchar(20) NOT NULL,
  `vehicletype` varchar(20) NOT NULL,
  `state` varchar(20) NOT NULL,
  `city` varchar(20) NOT NULL,
  `stationid` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addpassbooking`
--

INSERT INTO `addpassbooking` (`id`, `passid`, `username`, `mobilenumber`, `email`, `vehiclenumber`, `vehicletype`, `state`, `city`, `stationid`) VALUES
(5, 567, 'ragul', 987898790, 'hagghfah@gmail.com', '56478', 'hjghjg', 'hgjhghj', 'hghgh', '67');

-- --------------------------------------------------------

--
-- Table structure for table `addstate`
--

CREATE TABLE `addstate` (
  `id` int(11) NOT NULL,
  `stateid` int(100) NOT NULL,
  `statename` varchar(100) NOT NULL,
  `cityid` int(100) NOT NULL,
  `cityname` varchar(100) NOT NULL,
  `place` varchar(50) NOT NULL,
  `numberofstation` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addstate`
--

INSERT INTO `addstate` (`id`, `stateid`, `statename`, `cityid`, `cityname`, `place`, `numberofstation`) VALUES
(5, 655, 'tamilnadu', 1131, 'coimbatore', 'thudiyalur', 34),
(6, 665, 'tamilnadu', 1000, 'nilgiris', 'ooty', 34),
(7, 65, 'tamiladu', 5656, 'gudalur', 'kambam', 67);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(50) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `firstname`, `lastname`, `username`, `email`, `password`) VALUES
(2, 'Ragul', 'Cheenu', 'Cheenu', 'ragulcheenu98@gmail.com', '12345'),
(3, 'aaa', 'sss', 'ggg', 'aaa@gmail.com', 'aaaaa'),
(4, 'aaa', 'sss', 'ggg', 'aaa@gmail.com', 'aaaaa'),
(5, 'aaa', 'sss', 'ggg', 'aaa@gmail.com', 'aaaaa'),
(6, 'aaa', 'aaaa', 'aaaa', 'aaa@gmail.com', 'aaaaa'),
(7, 'Ragul', 'Cheenu', 'Cheenu', 'ragulcheenu98@gmail.com', 'ragul'),
(8, 'Ragul', 'Cheenu', 'Cheenu', 'ragulcheenu98@gmail.com', 'ragul'),
(9, 'nandha', 'kumar', 'nandha', 'nandha@gmail.com', 'nandha123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addcharge`
--
ALTER TABLE `addcharge`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `addpassbooking`
--
ALTER TABLE `addpassbooking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `addstate`
--
ALTER TABLE `addstate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addcharge`
--
ALTER TABLE `addcharge`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `addpassbooking`
--
ALTER TABLE `addpassbooking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `addstate`
--
ALTER TABLE `addstate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
