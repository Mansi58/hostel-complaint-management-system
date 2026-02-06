-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 22, 2025 at 01:30 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(300) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updation_date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `reg_date`, `updation_date`) VALUES
(1, 'admin', 'xyz@gmail.com', 'testxyz', '2016-04-04 15:01:45', '2016-04-17');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

DROP TABLE IF EXISTS `admin_login`;
CREATE TABLE IF NOT EXISTS `admin_login` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `beds`
--

DROP TABLE IF EXISTS `beds`;
CREATE TABLE IF NOT EXISTS `beds` (
  `id` int NOT NULL AUTO_INCREMENT,
  `room_no` varchar(20) NOT NULL,
  `bed_no` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'available',
  `occupied_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_no` (`room_no`,`bed_no`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE IF NOT EXISTS `complaints` (
  `complaint_date` date NOT NULL,
  `Student_Id` varchar(15) NOT NULL,
  `phoneno` varchar(11) NOT NULL,
  `roomno` varchar(50) NOT NULL,
  `complaint_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `remark` varchar(255) DEFAULT 'No remark',
  `admin_remark` varchar(255) DEFAULT 'No remark',
  PRIMARY KEY (`Student_Id`,`complaint_type`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`complaint_date`, `Student_Id`, `phoneno`, `roomno`, `complaint_type`, `description`, `status`, `remark`, `admin_remark`) VALUES
('2025-11-20', '042', '9304046847', '307', 'Electricity issue', 'light is not comming correctly', 'Resolved', 'No remark', 'i will think'),
('2025-11-07', '042', '9304046847', '307', 'leakage issue', ' its leaking badlly', 'Resolved', 'No remark', 'i will think'),
('2025-11-07', '042', '9304046847', '307', 'Mess food issue', 'i don\'t like hostel food', 'Resolved', 'No remark', 'i will think'),
('2025-05-09', '12345', '3422123432', '321', 'Mess food issue', 'need more hygiene', 'Pending', 'No remark', 'No remark'),
('2000-09-09', '999', '9304046847', '121', 'leakage issue', '...', 'Resolved', 'No remark', 'No remarki will update you further'),
('2025-11-18', '999', '1234567893', '234', 'Mess food issue', 'need tp be cleaned properly(mess)', 'Resolved', 'No remark', 'No remarki will update you further'),
('2025-08-09', '9999', '6360966363', '312', 'leakage issue', 'room servies', 'Pending', 'No remark', 'No remark'),
('2020-04-20', 'AP17110010123', '1234567890', 'T1-209', 'Cleaning/housekeeping issue', 'my room hasnot been cleaned since 2 weeks', 'Pending', 'No remark', 'No remark'),
('2020-03-23', 'AP17110010123', '1234567890', 'T1-209', 'Electricity issue', 'there is power cut in my room from yesterday', 'Pending', 'No remark', 'No remark'),
('2019-06-25', 'AP17110010133', '9441684553', 'T1-509', 'Electricity issue', 'There is tubelight problem. Beside that socket at study table also doesnot work', 'Pending', 'No remark', 'No remark'),
('2020-11-23', 'AP17110010133', '9441684553', 'T1-509', 'Mess food issue', 'Food quality is degrading day by day', 'Pending', 'No remark', 'No remark');

-- --------------------------------------------------------

--
-- Table structure for table `fee_status`
--

DROP TABLE IF EXISTS `fee_status`;
CREATE TABLE IF NOT EXISTS `fee_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'Unpaid',
  `last_updated` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fee_status`
--

INSERT INTO `fee_status` (`id`, `student_id`, `amount`, `status`, `last_updated`) VALUES
(1, 999, 50000.00, 'Paid', '2025-11-19'),
(2, 42, 95000.00, 'Paid', '2025-11-20'),
(3, 12345, 95000.00, 'Paid', '2025-11-20');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

DROP TABLE IF EXISTS `leave_requests`;
CREATE TABLE IF NOT EXISTS `leave_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` varchar(50) DEFAULT NULL,
  `reason` text,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `request_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `student_id`, `reason`, `from_date`, `to_date`, `status`, `request_date`) VALUES
(1, '042', 'i have to shift to pg', '2025-11-21', '2025-12-06', 'Approved', '2025-11-21 09:51:42');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

DROP TABLE IF EXISTS `registration`;
CREATE TABLE IF NOT EXISTS `registration` (
  `Student_Id` varchar(15) NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `roomno` varchar(50) NOT NULL,
  PRIMARY KEY (`Student_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`Student_Id`, `username`, `email`, `password`, `roomno`) VALUES
('041', 'Niharika', 'niharikam.12@gmail.com', 'd47268e9db2e9aa3827bba3afb7ff94a', '209'),
('042', 'Nusrat', 'nusratjahan.mankandar@gmail.com', '8381872fa17f9dcb5fdb58802461c46e', '307'),
('052', 'Bindu', 'bindu.sk@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '107'),
('111', 'maahi', 'mansi.sinha@gmail.com', 'caf1a3dfb505ffed0d024130f58c5cfa', '121'),
('12345', 'mina', 'mina@gmail.com', '202cb962ac59075b964b07152d234b70', '321'),
('543', 'mansiVerse', 'mansi.sinha@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '101'),
('678', 'mahi', 'mansi82@gmail.com', 'd4a973e303ec37692cc8923e3148eef7', '111'),
('777', 'mansiV', 'maahi@gmail.com', '698d51a19d8a121ce581499d7b701668', '209'),
('9876', 'poorvika', 'sinha182@gmail.com', '289dff07669d7a23de0ef88d2f7129e7', '201'),
('999', 'mansiVerse', 'mansi82@gmail.com', '202cb962ac59075b964b07152d234b70', '209'),
('9999', 'maya', 'mansi2@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '312'),
('AP17110010123', 'Surya', 'surya24@gmail.com', 'surya24', 'T1-209'),
('AP17110010133', 'Bijay Adhikari', 'bj555@gmail.com', '39b9df3a0fb3356d11a63e22260e96ab', 'T1-509');

-- --------------------------------------------------------

--
-- Table structure for table `room_allotment`
--

DROP TABLE IF EXISTS `room_allotment`;
CREATE TABLE IF NOT EXISTS `room_allotment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Student_Id` int NOT NULL,
  `room_no` varchar(20) DEFAULT NULL,
  `bed_no` varchar(20) DEFAULT NULL,
  `allot_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Allotted',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `room_allotment`
--

INSERT INTO `room_allotment` (`id`, `Student_Id`, `room_no`, `bed_no`, `allot_date`, `status`) VALUES
(1, 999, '121', '2', '2025-11-18', 'Allotted'),
(2, 999, '121', 'B4', '2025-11-19', 'Allotted'),
(3, 42, '307', 'B4', '2025-11-20', 'Allotted'),
(4, 12345, '312', 'B2', '2025-11-20', 'Allotted');

-- --------------------------------------------------------

--
-- Table structure for table `room_requests`
--

DROP TABLE IF EXISTS `room_requests`;
CREATE TABLE IF NOT EXISTS `room_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `request_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) DEFAULT 'Pending',
  `preferred_room` varchar(20) DEFAULT NULL,
  `preferred_bed` varchar(20) DEFAULT NULL,
  `block` varchar(20) DEFAULT NULL,
  `floor` varchar(20) DEFAULT NULL,
  `occupancy_type` varchar(20) DEFAULT NULL,
  `reason` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `room_requests`
--

INSERT INTO `room_requests` (`id`, `student_id`, `request_date`, `status`, `preferred_room`, `preferred_bed`, `block`, `floor`, `occupancy_type`, `reason`) VALUES
(5, 42, '2025-11-20 22:54:42', 'Rejected', '402', 'B4', NULL, '4th', 'Triple', 'i dont like my roommates'),
(4, 999, '2025-11-19 21:35:51', 'Approved', '111', 'B1', NULL, '1st', 'Double', 'I am not comfortable'),
(6, 12345, '2025-11-20 23:11:34', 'Approved', '312', 'B2', NULL, '3rd', 'Single', 'i want comfort');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
CREATE TABLE IF NOT EXISTS `staff` (
  `Staff_id` int NOT NULL AUTO_INCREMENT,
  `staffname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone_no` varchar(11) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `department` varchar(50) NOT NULL,
  PRIMARY KEY (`Staff_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`Staff_id`, `staffname`, `email`, `phone_no`, `reg_date`, `department`) VALUES
(3, 'Maya Des', 'maya12@gmail.com', '9823765618', '2020-05-26 03:17:25', 'Carpentry issue'),
(4, 'Ramu Kumar', 'ramuk@gmail.com', '1285720900', '2020-05-26 03:18:40', 'Electricity issue'),
(5, 'Hari Lal', 'hari43@gmail.com', '9823147569', '2019-05-25 21:21:53', 'leakage issue'),
(6, 'Krishnan Iyer', 'krisnan101@gmail.com', '9842603310', '2020-08-13 03:23:07', 'Cleaning/housekeeping issue'),
(7, 'bijay Da', 'bj23@gmail.com', '9821348574', '2018-11-12 01:06:35', 'Mess food issue'),
(8, 'biken', 'biken_aw@gmail.com', '9762361646', '2020-07-04 06:17:25', 'Carpentry issue'),
(9, 'swati', 'mansi.sinha182@gmail.com', '1234567893', '2025-11-17 18:30:00', 'Carpentry'),
(10, 'swati', 'mansi.sinha182@gmail.com', '9304046847', '2025-11-17 18:30:00', 'Electricity issue'),
(11, 'mansi', 'mansi.sinha182@gmail.com', '9304046847', '2025-11-17 18:30:00', 'Carpentry issue'),
(12, 'prerana', 'dkprerana@gmail.com', '6360966363', '2025-11-19 18:30:00', 'Mess food issue'),
(13, 'poorvi', 'poorvika@gmail.com', '6360966321', '2025-11-19 18:30:00', 'Cleaning/housekeeping issue');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_foreign_key_name` FOREIGN KEY (`Student_Id`) REFERENCES `registration` (`Student_Id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
