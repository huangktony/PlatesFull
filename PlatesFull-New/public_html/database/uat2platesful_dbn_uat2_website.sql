-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 30, 2025 at 11:14 PM
-- Server version: 11.4.7-MariaDB
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uat2platesful_dbn_uat2_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `track_copy_booking`
--

CREATE TABLE `track_copy_booking` (
  `copybookingID` int(11) NOT NULL,
  `reqID` int(11) NOT NULL,
  `reqUniqueID` varchar(15) NOT NULL,
  `copybookingCreatedBy` varchar(10) NOT NULL,
  `copybookingCreatedByID` int(11) NOT NULL,
  `copybookingNewReqID` int(11) NOT NULL,
  `copybookingNewReqUniqueID` varchar(15) NOT NULL,
  `copybookingModifiedDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `copybookingStatus` tinyint(1) NOT NULL,
  `copybookingFlag` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `track_customer_hijack`
--

CREATE TABLE `track_customer_hijack` (
  `trackCustHijackID` int(11) NOT NULL,
  `trackCustHijackCustomerID` int(11) NOT NULL,
  `trackCustHijackCreatedDate` datetime NOT NULL,
  `trackCustHijackAction` varchar(20) NOT NULL,
  `trackCustHijackFlag` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `track_payment`
--

CREATE TABLE `track_payment` (
  `trackpayID` int(11) NOT NULL,
  `trackpayBy` varchar(10) NOT NULL,
  `trackpayFor` varchar(10) NOT NULL,
  `trackpayBKORUniqueID` varchar(20) NOT NULL,
  `trackpayStripeID` varchar(15) NOT NULL,
  `trackpayAmount` decimal(10,2) NOT NULL,
  `trackpayAction` varchar(15) NOT NULL,
  `trackpayAddedBy` int(11) NOT NULL,
  `trackpayCreatedDate` datetime NOT NULL,
  `trackpayFlag` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `track_copy_booking`
--
ALTER TABLE `track_copy_booking`
  ADD PRIMARY KEY (`copybookingID`);

--
-- Indexes for table `track_customer_hijack`
--
ALTER TABLE `track_customer_hijack`
  ADD PRIMARY KEY (`trackCustHijackID`);

--
-- Indexes for table `track_payment`
--
ALTER TABLE `track_payment`
  ADD PRIMARY KEY (`trackpayID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `track_copy_booking`
--
ALTER TABLE `track_copy_booking`
  MODIFY `copybookingID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `track_customer_hijack`
--
ALTER TABLE `track_customer_hijack`
  MODIFY `trackCustHijackID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `track_payment`
--
ALTER TABLE `track_payment`
  MODIFY `trackpayID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
