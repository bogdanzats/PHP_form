-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2025 at 04:32 PM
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
-- Database: `firma`
--

-- --------------------------------------------------------

--
-- Table structure for table `zakaznici`
--

CREATE TABLE `zakaznici` (
  `ID` int(11) NOT NULL,
  `Jmeno` varchar(40) NOT NULL,
  `Prijmeni` varchar(40) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `Telefon` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zakaznici`
--

INSERT INTO `zakaznici` (`ID`, `Jmeno`, `Prijmeni`, `Email`, `Telefon`) VALUES
(1, 'Bohdan ', 'Zats', 'bogdanzats@gmail.com', '772444111'),
(2, 'Some', 'One', 'sm.One@gmail.com', '332111144'),
(3, 'Second', 'One', 'second_o@gmail.com', '332221333');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `zakaznici`
--
ALTER TABLE `zakaznici`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `zakaznici`
--
ALTER TABLE `zakaznici`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
