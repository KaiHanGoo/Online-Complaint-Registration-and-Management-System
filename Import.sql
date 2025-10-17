-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2024 at 08:20 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tse`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_ID` int(10) NOT NULL,
  `Admin_Username` varchar(50) NOT NULL,
  `Admin_Password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_ID`, `Admin_Username`, `Admin_Password`) VALUES
(12345667, 'Chong Min Ngee', 'admin123@');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `Complaint_ID` int(10) NOT NULL,
  `Complaint_Category` varchar(30) NOT NULL,
  `Complaint_Description` blob NOT NULL,
  `Complaint_RegDate` date NOT NULL,
  `Student_ID` int(10) DEFAULT NULL,
  `Admin_ID` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `complaint`
--

INSERT INTO `complaint` (`Complaint_ID`, `Complaint_Category`, `Complaint_Description`, `Complaint_RegDate`, `Student_ID`, `Admin_ID`) VALUES
(22558, 'facility', 0x41697220636f6e646974696f6e6572206973206e6f7420636f6f6c20656e6f756768212121, '2024-06-22', 1211101788, NULL),
(26914, 'safety', 0x6b6c616c61, '2024-06-20', 1211101422, NULL),
(74167, 'food', 0x6c616c61, '2024-06-19', 1211101422, NULL),
(79197, 'facility', 0x546f696c65742076657279206469727479212121, '2024-06-21', 1211101433, NULL),
(92973, 'academic', 0x6c616c61, '2024-06-19', 1211101422, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_detail`
--

CREATE TABLE `complaint_detail` (
  `Complaint_Detail_ID` int(10) NOT NULL,
  `Complaint_Status` varchar(20) DEFAULT NULL,
  `Complaint_ID` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `complaint_detail`
--

INSERT INTO `complaint_detail` (`Complaint_Detail_ID`, `Complaint_Status`, `Complaint_ID`) VALUES
(1, 'Delivered', 92973),
(2, 'Processing', 74167),
(3, NULL, 26914),
(4, NULL, 79197),
(5, 'Delivered', 22558);

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `Student_ID` int(10) NOT NULL,
  `Student_Username` varchar(50) NOT NULL,
  `Student_Password` varchar(50) NOT NULL,
  `Student_Email` varchar(100) NOT NULL,
  `Student_RegDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`Student_ID`, `Student_Username`, `Student_Password`, `Student_Email`, `Student_RegDate`) VALUES
(1211101228, 'Kai Han', '12345667', 'kai123@gmail.com', '2024-06-19'),
(1211101235, 'Tan June Yuan', 'tjy1234', 'tjy@gmal.com', '2024-06-22'),
(1211101422, 'Tan', 'dqwdqw', 'edd', '2024-06-19'),
(1211101433, 'Amat Lee', 'amatlee1234', 'amatlee@gmail.com', '2024-06-21'),
(1211101788, 'Goo Kai Sheng', 'gks4321', 'gks1234@gmail.com', '2024-06-22'),
(1234554321, 'Tan', 'allanallan', 'lalala@gmail.com', '2024-06-22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_ID`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`Complaint_ID`),
  ADD KEY `Student_ID` (`Student_ID`),
  ADD KEY `Admin_ID` (`Admin_ID`);

--
-- Indexes for table `complaint_detail`
--
ALTER TABLE `complaint_detail`
  ADD PRIMARY KEY (`Complaint_Detail_ID`),
  ADD KEY `Complaint_ID` (`Complaint_ID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`Student_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `complaint_detail`
--
ALTER TABLE `complaint_detail`
  MODIFY `Complaint_Detail_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaint`
--
ALTER TABLE `complaint`
  ADD CONSTRAINT `complaint_ibfk_1` FOREIGN KEY (`Student_ID`) REFERENCES `student` (`Student_ID`),
  ADD CONSTRAINT `complaint_ibfk_2` FOREIGN KEY (`Admin_ID`) REFERENCES `admin` (`Admin_ID`);

--
-- Constraints for table `complaint_detail`
--
ALTER TABLE `complaint_detail`
  ADD CONSTRAINT `complaint_detail_ibfk_1` FOREIGN KEY (`Complaint_ID`) REFERENCES `complaint` (`Complaint_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
