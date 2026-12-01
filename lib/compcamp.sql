-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 04:47 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `compcamp`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `st_id` int(11) NOT NULL COMMENT 'รันเลขอัตโนมัติ',
  `title` varchar(20) NOT NULL COMMENT 'คำนำหน้า',
  `first_name` varchar(100) NOT NULL COMMENT 'ชื่อ',
  `last_name` varchar(100) NOT NULL COMMENT 'นามสกุล',
  `email` varchar(50) NOT NULL COMMENT 'เมล',
  `phone` varchar(10) NOT NULL COMMENT 'เบอร์',
  `birth` date NOT NULL COMMENT 'วันเกิด',
  `month` date NOT NULL COMMENT 'เดือนที่สะดวกเข้าร่วมกิจกรรม',
  `time` time NOT NULL COMMENT 'เวลาที่สะดวกให้เจ้าหน้าที่ติดต่อกลับ',
  `complanions` int(11) NOT NULL COMMENT 'จำนวนผู้ติดตาม/ผู้ปกครอง',
  `grade` varchar(10) NOT NULL COMMENT 'ระดับชั้นปัจจุบัน',
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'ทักษะพื้นฐานที่มี' CHECK (json_valid(`skills`)),
  `course` varchar(50) NOT NULL COMMENT 'เลือกสายการอบรมหลัก',
  `remark` text NOT NULL COMMENT 'แนะนำตัวเองและเหตุผลที่อยากเข้าค่าย',
  `terms` tinyint(1) NOT NULL COMMENT 'ยอมรับเงื่อนไขการสมัคร'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
