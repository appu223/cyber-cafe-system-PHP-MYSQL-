-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 12:03 PM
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
-- Database: `ccmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Password` varchar(120) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Admin', 'admin', 9092038096, 'admin@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2024-03-30 08:53:46');

-- --------------------------------------------------------

--
-- Table structure for table `tblcomputers`
--

CREATE TABLE `tblcomputers` (
  `ID` int(10) NOT NULL,
  `ComputerName` varchar(120) DEFAULT NULL,
  `ComputerLocation` varchar(120) DEFAULT NULL,
  `IPAdd` varchar(120) DEFAULT NULL,
  `EntryDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblcomputers`
--

INSERT INTO `tblcomputers` (`ID`, `ComputerName`, `ComputerLocation`, `IPAdd`, `EntryDate`) VALUES
(1, 'Acer', 'Cabin101', '127.0.0.1', '2024-03-31 09:25:58'),
(2, 'ASUS', 'Cabin102', '127.0.0.2', '2024-03-31 09:25:58'),
(3, 'DELL', 'Cabin103', '127.0.0.2', '2024-03-31 09:25:58'),
(4, 'DELL', 'Cabin104', '127.0.0.3', '2024-03-31 09:25:58'),
(5, 'Asus Gaming Laptop', 'Cabin 10', '127.0.0.01', '2024-03-31 09:25:58'),
(8, 'kevin', 'Cabin108', '127.0.0.1', '2025-09-28 09:00:34'),
(9, 'vivolite', 'cabin109', '127.0.0.02', '2025-09-29 01:27:10');

-- --------------------------------------------------------

--
-- Table structure for table `tblfeedback`
--

CREATE TABLE `tblfeedback` (
  `ID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Feedback` text NOT NULL,
  `SubmitDate` datetime NOT NULL DEFAULT current_timestamp(),
  `Status` enum('Pending','Reviewed') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblfeedback`
--

INSERT INTO `tblfeedback` (`ID`, `UserID`, `Feedback`, `SubmitDate`, `Status`) VALUES
(1, 14, 'hi', '2025-09-28 19:50:06', 'Reviewed'),
(2, 15, 'hi good', '2025-09-28 19:54:38', 'Reviewed'),
(4, 11, 'hi', '2025-10-01 17:35:11', 'Pending'),
(5, 11, 'hi', '2025-10-01 17:36:55', 'Pending'),
(6, 11, 'hi', '2025-10-01 17:38:01', 'Pending'),
(7, 11, 'hi', '2025-10-01 17:38:21', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `tblfilerequests`
--

CREATE TABLE `tblfilerequests` (
  `ID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `FileName` varchar(255) NOT NULL,
  `RequestDate` datetime NOT NULL,
  `Status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblfilerequests`
--

INSERT INTO `tblfilerequests` (`ID`, `UserID`, `FileName`, `RequestDate`, `Status`) VALUES
(1, 14, 'OS coding.docx', '2025-09-28 19:38:05', 'Pending'),
(2, 15, 'Project Title 1.docx', '2025-09-28 19:53:50', 'Pending'),
(3, 15, 'aim procedure.docx', '2025-09-28 21:40:28', 'Pending'),
(4, 18, 'OS coding (3).docx', '2025-09-28 22:03:50', 'Pending'),
(5, 10, 'Cute anime couple profile pic ideas   #anime #dp.webp.jpg', '2025-09-28 23:36:36', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `ID` int(10) NOT NULL,
  `EntryID` varchar(20) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `UserAddress` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Address` varchar(255) NOT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `ComputerName` varchar(120) DEFAULT NULL,
  `IDProof` varchar(120) DEFAULT NULL,
  `InTime` timestamp NULL DEFAULT current_timestamp(),
  `OutTime` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `Fees` varchar(120) DEFAULT NULL,
  `Remark` varchar(120) DEFAULT NULL,
  `Status` varchar(20) NOT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`ID`, `EntryID`, `UserName`, `UserAddress`, `MobileNumber`, `Email`, `Address`, `Password`, `ComputerName`, `IDProof`, `InTime`, `OutTime`, `Fees`, `Remark`, `Status`, `UpdationDate`) VALUES
(4, '634737642', 'Test user', 'New Delhi India', 1234567890, 'test@test.com', '', NULL, '1', '184716461', '2024-04-20 07:55:41', '2024-04-23 15:07:13', '30', 'Check out', 'Out', '2024-04-23 15:07:13'),
(5, '777476809', 'Test Sample', 'K-890, ABC', 9798798789, 'test@gmail.com', '', NULL, '1', 'hj4567', '2024-04-24 04:49:35', NULL, NULL, NULL, '', NULL),
(6, '$entryID', '$userName', '$userAddress', 0, '$email', '', '$password', NULL, NULL, '2025-09-26 06:51:57', NULL, NULL, NULL, 'Active', NULL),
(7, '5aadda8649', 'appu', 'krishnagiri', 9944332257, 'appu@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '5', NULL, '2025-09-29 09:18:55', '2025-09-29 09:19:44', '34.83', '', 'Active', '2025-09-29 09:19:44'),
(8, 'acdda4b54d', 'appu', 'krishnagiri', 9944332257, 'appu@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', NULL, NULL, '2025-09-26 07:03:32', NULL, NULL, NULL, 'Active', NULL),
(9, '9eeb9f6555', 'suman', 'krishnagiri', 2211554477, 'suman@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '1', NULL, '2025-09-28 09:51:19', '2025-09-28 09:51:27', '34.83', '', 'Active', '2025-09-28 09:51:27'),
(10, '8b2907634c', 'alphonse', 'thiruvalluvar nager krishnagiri tamilnadu', 9092038096, 'alphonseniccori123@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '3', NULL, '2025-09-28 12:51:22', '2025-09-28 18:08:21', '176.67', '', 'Active', '2025-09-28 18:08:21'),
(11, '5ba69f9fa6', 'arun', 'krishnagiri', 9944332257, 'arun@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '2', NULL, '2025-09-28 12:50:04', NULL, NULL, NULL, 'In', '2025-09-28 12:50:04'),
(12, '10825ddcec', 'hi', 'krishnagiri', 9944332257, 'h@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '1', NULL, '2025-09-28 10:54:18', '2025-09-28 10:54:21', '34.83', '', 'Active', '2025-09-28 10:54:21'),
(14, '9b66df04f4', 'nishanth', 'pakoda city ', 2244458774, 'nishanth@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '5', NULL, '2025-09-28 13:27:08', '2025-09-29 01:35:39', '86.33', '', 'Active', '2025-09-29 01:35:39'),
(15, '28cb514ddd', 'sylv', 'viriyur', 1122114455, 'sylv@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '2', NULL, '2025-09-30 09:56:18', '2025-10-01 11:04:16', '216.17', '', 'Active', '2025-10-01 11:04:16'),
(16, '3ca7fb7b0f', 'hello', 'thirupattur', 8056591412, 'hello@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '3', NULL, '2025-09-28 16:06:16', '2025-09-28 16:07:15', '3.48', '', 'Active', '2025-09-28 16:07:15'),
(17, '00b6e92e20', 'h1', 'thiruvalluvar nager krishnagiri tamilnadu', 9092038096, 'h@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', NULL, NULL, '2025-09-28 16:16:56', NULL, NULL, NULL, 'Pending', NULL),
(18, '12a0ee4c61', 'dani', 'thirupattur', 1122554477, 'dani@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', '2', NULL, '2025-09-29 01:29:35', '2025-09-29 01:32:54', '34.33', '', 'Active', '2025-09-29 01:32:54'),
(19, '846665791', 'mary', 'thiruvalluvar nager krishnagiri tamilnadu', 9943211151, 'mary@gmail.com', '', NULL, '9', '1001', '2025-09-29 01:28:05', NULL, NULL, NULL, '', NULL),
(20, '46c65b0a36', 'alice', 'kannur', 8056591411, 'alice@gmail.com', '', 'c4ca4238a0b923820dcc509a6f75849b', NULL, NULL, '2025-09-29 04:33:35', NULL, NULL, NULL, 'Pending', NULL),
(21, '68dba39856052', 'sample2', NULL, 5522887799, 'sam@gmail.com', 'thiruvalluvar nager krishnagiri tamilnadu', '$2y$10$RWHjIjp/nyf/mS4R1MDqz.u.LYMghE9/Sa0P.bc6u381xNrQfAoLu', NULL, NULL, '2025-09-30 09:32:08', NULL, NULL, NULL, 'Pending', NULL),
(22, '68dba3bcadff9', 'tharun', NULL, 1155887744, 'tharun@gmail.com', 'thiruvalluvar nager krishnagiri tamilnadu', '$2y$10$d0EBUOqAXS7xsCopB1UFbu5iQdfADGlnZwXipS01Ft005bomwV74S', NULL, NULL, '2025-09-30 09:32:44', '2025-09-30 09:33:22', NULL, NULL, 'Active', '2025-09-30 09:33:22'),
(23, '68dba40dc88f2', 'hai', NULL, 4455669988, 'hai@gmail.com', 'krishnagiri', '$2y$10$FDh0OTfyOUHPs.5OJX4MoOQkVhCEy6PjCv0/Z4OLZUupoLK9xfvvy', NULL, NULL, '2025-09-30 09:34:05', '2025-09-30 09:34:37', NULL, NULL, 'Active', '2025-09-30 09:34:37'),
(25, 'UID202509306759', 'giri', NULL, 225577884, 'giri@gmail.com', 'enagamhostel', 'c4ca4238a0b923820dcc509a6f75849b', '5', NULL, '2025-09-30 10:05:01', '2025-09-30 10:16:44', '33.00', '', 'Active', '2025-09-30 10:16:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblcomputers`
--
ALTER TABLE `tblcomputers`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblfeedback`
--
ALTER TABLE `tblfeedback`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `tblfilerequests`
--
ALTER TABLE `tblfilerequests`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblcomputers`
--
ALTER TABLE `tblcomputers`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblfeedback`
--
ALTER TABLE `tblfeedback`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblfilerequests`
--
ALTER TABLE `tblfilerequests`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblfeedback`
--
ALTER TABLE `tblfeedback`
  ADD CONSTRAINT `tblfeedback_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `tblusers` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblfilerequests`
--
ALTER TABLE `tblfilerequests`
  ADD CONSTRAINT `tblfilerequests_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `tblusers` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
