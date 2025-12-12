-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 11:25 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hbwebsite`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_cred`
--

CREATE TABLE `admin_cred` (
  `sr_no` int(11) NOT NULL,
  `admin_name` varchar(150) NOT NULL,
  `admin_pass` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_cred`
--

INSERT INTO `admin_cred` (`sr_no`, `admin_name`, `admin_pass`) VALUES
(1, 'vgwebdev', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `booking_details`
--

CREATE TABLE `booking_details` (
  `sr_no` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `total_pay` int(11) NOT NULL,
  `room_no` varchar(100) DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `phonenum` varchar(100) NOT NULL,
  `address` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_details`
--

INSERT INTO `booking_details` (`sr_no`, `booking_id`, `room_name`, `price`, `total_pay`, `room_no`, `user_name`, `phonenum`, `address`) VALUES
(1, 4, 'Simple room', 300, 600, '', 'vibha', '9880996799', ''),
(2, 5, 'Deluxe room', 500, 3000, '', 'vibha', '9880996799', ''),
(3, 6, 'Simple room', 300, 1200, '', 'vibha', '9880996799', 'Rai village uttan bhayander west'),
(5, 8, 'Deluxe room', 500, 7500, '', 'vibha', '9880996799', 'Rai village uttan bhayander west'),
(6, 9, 'Luxury room', 800, 7200, 'C3', 'vibha', '9880996799', 'Rai village uttan bhayander west'),
(7, 10, 'Simple room', 300, 3000, '', 'vibha', '9880996799', 'Rai village uttan bhayander west'),
(8, 11, 'Simple room', 300, 1500, 'a2', 'vibha', '9880996799', 'Rai village uttan bhayander west'),
(9, 12, 'Simple room', 300, 2100, '', 'vibha', '9880996799', 'Rai village uttan bhayander west'),
(10, 13, 'Simple room', 300, 1800, 'C104', 'Vibha', '9326933293', 'Bhayander'),
(11, 14, 'Simple room', 300, 600, '', 'Vibha', '9326933293', 'Bhayander'),
(12, 15, 'Simple room', 300, 1800, '', 'Vibha', '9326933293', 'Bhayander'),
(13, 16, 'Simple room', 300, 1800, '', 'Vibha', '9326933293', 'Bhayander'),
(14, 17, 'Luxury room', 800, 4800, '', 'Vibha', '9326933293', 'Bhayander'),
(15, 18, 'Simple room', 300, 300, 'C 306', 'Vibha', '9326933293', 'Bhayander'),
(16, 19, 'Simple room', 300, 600, '', 'Vibha', '9326933293', 'Bhayander'),
(17, 20, 'Deluxe room', 500, 500, 'B 105', 'Vibha', '9326933293', 'Bhayander'),
(18, 21, 'Deluxe room', 500, 1500, 'H1', 'Vibha', '9326933293', 'Bhayander'),
(19, 22, 'Luxury room', 800, 1600, '', 'Vibha', '9326933293', 'Bhayander'),
(20, 23, 'Deluxe room', 500, 4000, '', 'Vibha', '9326933293', 'Bhayander'),
(21, 24, 'Luxury room', 800, 1600, '', 'Vibha', '9326933293', 'Bhayander'),
(22, 25, 'Simple room', 300, 2700, '', 'Vibha', '9326933293', 'Bhayander'),
(23, 26, 'Luxury room', 800, 1600, 'C3', 'Vibhu', '9326933293', 'Bhayander West'),
(24, 27, 'Simple room', 300, 300, 'C 306', 'Vibhu', '9326933293', 'Bhayander West'),
(25, 28, 'Deluxe room', 500, 1000, '78', 'Vibhu', '9326933293', 'Bhayander West'),
(26, 29, 'Luxury room', 800, 6400, '25', 'Vibhu', '9326933293', 'Bhayander West'),
(27, 30, 'Simple room', 300, 600, '', 'Vibhu', '9326933293', 'Bhayander West'),
(28, 31, 'Simple room', 300, 600, '', 'Vibhu', '9326933293', 'Bhayander West'),
(29, 32, 'Simple room', 300, 600, 'H1', 'Vibhu', '9326933293', 'Bhayander West'),
(30, 34, 'Deluxe room', 500, 500, '', 'Vibhu', '9326933293', 'Bhayander West'),
(31, 35, 'Simple room', 300, 2100, '', 'Vibhu', '9326933293', 'Bhayander West'),
(32, 36, 'Simple room', 300, 300, '350', 'Vibhu', '9326933293', 'Bhayander West'),
(33, 37, 'Simple room', 300, 1800, '', 'Vibhu', '9326933293', 'Bhayander West'),
(34, 38, 'Deluxe room', 500, 4000, '', 'Vibhu', '9326933293', 'Bhayander West'),
(35, 39, 'Simple room', 300, 1200, '', 'Vibhu', '9326933293', 'Bhayander West'),
(36, 40, 'Deluxe room', 500, 2000, 'C306', 'Shital Gosavi', '8907687978', 'Uttan road, Bhayander west'),
(37, 41, 'Simple room', 300, 900, '', 'Shital Gosavi', '8907687978', 'Uttan road, Bhayander west'),
(38, 42, 'Deluxe room', 500, 500, 'C405', 'Latikaa', '9326933334', 'Bhayander'),
(39, 43, 'Luxury room', 800, 1600, '', 'Latikaa', '9326933334', 'Bhayander'),
(40, 44, 'Simple room', 300, 600, '', 'Latikaa', '9326933334', 'Bhayander'),
(41, 45, 'Simple room', 300, 900, 'a2', 'Latikaa', '9326933334', 'Bhayander'),
(42, 46, 'Luxury room', 800, 1600, '', 'Latikaa', '9326933334', 'Bhayander');

-- --------------------------------------------------------

--
-- Table structure for table `booking_order`
--

CREATE TABLE `booking_order` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `arrival` int(11) NOT NULL DEFAULT 0,
  `refund` int(11) DEFAULT NULL,
  `booking_status` varchar(100) NOT NULL DEFAULT 'pending',
  `order_id` varchar(150) NOT NULL,
  `trans_id` varchar(200) DEFAULT NULL,
  `trans_amt` int(11) NOT NULL,
  `trans_status` varchar(100) NOT NULL DEFAULT 'pending',
  `trans_resp_msg` varchar(200) DEFAULT NULL,
  `rate_review` int(11) DEFAULT NULL,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_order`
--

INSERT INTO `booking_order` (`booking_id`, `user_id`, `room_id`, `check_in`, `check_out`, `arrival`, `refund`, `booking_status`, `order_id`, `trans_id`, `trans_amt`, `trans_status`, `trans_resp_msg`, `rate_review`, `datentime`) VALUES
(4, 11, 1, '2026-01-01', '2026-01-03', 1, NULL, 'booked', 'order_RnCTvlLPGrE1Mj', 'pay_RnCU3Td26RCoVP', 0, 'Success', NULL, NULL, '2025-12-03 21:43:03'),
(5, 11, 22, '2025-12-19', '2025-12-25', 1, NULL, 'booked', 'order_RnDr4iXR7fW9pN', 'pay_RnDrBKAya7m8Qz', 0, 'Success', NULL, NULL, '2025-12-03 23:03:39'),
(6, 11, 1, '2025-12-26', '2025-12-30', 0, 1, 'cancelled', 'order_RnEC0xJ14jWUxo', 'pay_RnEC6ki9ry4I9r', 0, 'Success', NULL, NULL, '2025-12-03 23:23:28'),
(8, 11, 22, '2025-12-10', '2025-12-25', 0, 1, 'cancelled', 'order_RnEr8bLrSlbeus', 'pay_RnErGrtN2TgUIr', 0, 'Success', NULL, NULL, '2025-12-04 00:02:26'),
(9, 11, 31, '2025-12-18', '2025-12-27', 1, NULL, 'booked', 'order_RnEzxMgUmvyNJv', 'pay_RnF0BibcB2gQra', 0, 'Success', NULL, NULL, '2025-12-04 00:10:52'),
(10, 11, 1, '2025-12-16', '2025-12-26', 0, 1, 'cancelled', 'order_RnFF8dzrr1n8EC', 'pay_RnFFGqXc8Wv8IR', 0, 'Success', NULL, NULL, '2025-12-04 00:25:11'),
(11, 11, 1, '2025-12-25', '2025-12-30', 1, NULL, 'booked', 'order_RnFmrIfwToqkkz', 'pay_RnFmxj04azfFqi', 0, 'Success', NULL, NULL, '2025-12-04 00:57:04'),
(12, 11, 1, '2025-12-19', '2025-12-26', 0, 1, 'cancelled', 'order_RnG9kO9zzuzEwR', 'pay_RnGC5DzrFCeX85', 0, 'Success', NULL, NULL, '2025-12-04 01:20:52'),
(13, 12, 1, '2025-12-25', '2025-12-31', 1, NULL, 'booked', 'order_RnQKuvUUHaKXWA', 'pay_RnQL2rZgRI3HBm', 0, 'Success', NULL, 1, '2025-12-04 11:16:16'),
(14, 12, 1, '2026-01-01', '2026-01-03', 0, 1, 'cancelled', 'order_RnQMCOO8Do8MPb', 'pay_RnQMQ2n5ZviKyA', 0, 'Success', NULL, NULL, '2025-12-04 11:17:37'),
(15, 12, 1, '2025-12-05', '2025-12-11', 0, 1, 'cancelled', 'order_RnQoh2ymqmfIqr', 'pay_RnQon49ZtykcX2', 180000, 'Success', NULL, NULL, '2025-12-04 11:44:23'),
(16, 12, 1, '2025-12-18', '2025-12-24', 0, 1, 'cancelled', 'order_RnR1xaNewJid7g', 'pay_RnR2Pmz1C3w5yX', 180000, 'Success', NULL, NULL, '2025-12-04 11:57:17'),
(17, 12, 31, '2025-12-18', '2025-12-24', 0, 1, 'cancelled', 'order_RnRF0nxhudtQrM', 'pay_RnRF6Uz8hWhREJ', 480000, 'Success', NULL, NULL, '2025-12-04 12:09:20'),
(18, 12, 1, '2025-12-17', '2025-12-18', 1, NULL, 'booked', 'order_RnRGKOA7fCLKZp', 'pay_RnRGRVCAPRK7EW', 30000, 'Success', NULL, NULL, '2025-12-04 12:10:44'),
(19, 12, 1, '2025-12-26', '2025-12-28', 0, 1, 'cancelled', 'order_RnVEIbIDqxFC98', 'pay_RnVESGtjH2UdMH', 60000, 'Success', NULL, NULL, '2025-12-04 16:03:29'),
(20, 12, 22, '2025-12-16', '2025-12-17', 1, NULL, 'booked', 'order_RnVNEk6TYpBwGg', 'pay_RnVNMUwxqo8nrc', 50000, 'Success', NULL, 1, '2025-12-04 16:12:00'),
(21, 12, 22, '2025-12-24', '2025-12-27', 1, NULL, 'booked', 'order_RnqUR8X2B4WG5j', 'pay_RnqUZciEEF0QzA', 150000, 'Success', NULL, NULL, '2025-12-05 12:51:17'),
(22, 12, 31, '2025-12-19', '2025-12-21', 0, 1, 'cancelled', 'order_RnqsS0BUome51B', 'pay_RnqsYKe8XvpdZz', 160000, 'Success', NULL, NULL, '2025-12-05 13:13:59'),
(23, 12, 22, '2025-12-11', '2025-12-19', 0, 1, 'cancelled', 'order_Rnt5gOrcpIz2X7', 'pay_Rnt5piyQ1nMRwT', 400000, 'Success', NULL, NULL, '2025-12-05 15:23:59'),
(24, 12, 31, '2025-12-16', '2025-12-18', 0, 0, 'cancelled', 'order_RntfrrVwmTa69C', 'pay_Rntg3qa5bBfg1a', 160000, 'Success', NULL, NULL, '2025-12-05 15:58:16'),
(25, 12, 1, '2025-12-17', '2025-12-26', 0, 1, 'cancelled', 'order_RntvwHHBCh9hIc', 'pay_Rntw3qIGYP1Spk', 270000, 'Success', NULL, 1, '2025-12-05 16:13:25'),
(26, 12, 31, '2025-12-17', '2025-12-19', 1, NULL, 'booked', 'order_RnyLkaXaBwAY9c', 'pay_RnyLxqn3FWj6xx', 160000, 'Success', NULL, 1, '2025-12-05 20:32:44'),
(27, 12, 1, '2025-12-19', '2025-12-20', 1, NULL, 'booked', 'order_Ro1LfJgjnjZaHH', 'pay_Ro1LoUWBPDKPta', 30000, 'Success', NULL, 1, '2025-12-05 23:28:39'),
(28, 12, 22, '2025-12-25', '2025-12-27', 1, NULL, 'booked', 'order_Ro1Wftg6Y8SuSg', 'pay_Ro1WmXwIthJyGV', 100000, 'Success', NULL, 1, '2025-12-05 23:39:01'),
(29, 12, 31, '2025-12-18', '2025-12-26', 1, NULL, 'booked', 'order_Ro1XIXOxaUjdy4', 'pay_Ro1XR5fRTzB4K4', 640000, 'Success', NULL, 1, '2025-12-05 23:39:38'),
(30, 12, 1, '2025-12-31', '2026-01-02', 0, NULL, 'booked', 'order_RoEEWwTupzqehu', 'pay_RoEEeXOXdkFkY3', 60000, 'Success', NULL, NULL, '2025-12-06 12:04:51'),
(31, 12, 1, '2026-01-01', '2026-01-03', 0, NULL, 'booked', 'order_RoEH3VFTPZGuZF', 'pay_RoEH8oXYG68Oak', 60000, 'Success', NULL, NULL, '2025-12-06 12:07:13'),
(32, 12, 1, '2026-01-02', '2026-01-04', 1, NULL, 'booked', 'order_RoEImxFMSAyYUW', 'pay_RoEIu40L87flfC', 60000, 'Success', 'Payment Successful', 1, '2025-12-06 12:08:53'),
(33, 12, 22, '2026-01-02', '2026-01-03', 0, NULL, 'booked', 'order_RoEPEYYrkA0Kzi', 'pay_RoEPORRR30zcSH', 50000, 'Success', 'Payment Successful', NULL, '2025-12-06 12:15:01'),
(34, 12, 22, '2026-01-07', '2026-01-08', 0, NULL, 'booked', 'order_RoERiaQpcG6th6', 'pay_RoERoMmD0zeMZk', 50000, 'Success', 'Payment Successful', NULL, '2025-12-06 12:17:19'),
(35, 12, 1, '2025-12-25', '2026-01-01', 0, NULL, 'booked', 'order_RoErSFXPnf8TMh', 'pay_RoEremSWAGIu01', 210000, 'Success', 'Payment Successful', NULL, '2025-12-06 12:41:48'),
(36, 12, 1, '2026-01-02', '2026-01-03', 1, NULL, 'booked', 'order_RoEtKGA09Itaxi', 'pay_RoEtRlsS07tX8z', 30000, 'Success', 'Payment Successful', 1, '2025-12-06 12:43:31'),
(37, 12, 1, '2025-12-25', '2025-12-31', 0, 0, 'cancelled', 'order_RoLxX6RWjVwd8f', 'pay_RoLxdtSIxghvqK', 180000, 'Success', 'Payment Successful', NULL, '2025-12-06 19:38:19'),
(38, 12, 22, '2025-12-18', '2025-12-26', 0, 1, 'cancelled', 'order_RoM7kP6vn9lzs2', 'pay_RoM7syhEYmQmAN', 400000, 'Success', 'Payment Successful', NULL, '2025-12-06 19:47:59'),
(39, 12, 1, '2026-01-01', '2026-01-05', 0, 0, 'cancelled', 'order_RoMFqBcmB8nhMI', 'pay_RoMFuRkoom9LOW', 120000, 'Success', 'Payment Successful', NULL, '2025-12-06 19:55:35'),
(40, 17, 22, '2026-01-02', '2026-01-06', 1, NULL, 'Booked', 'order_Rp2WPT4yyAct8v', 'pay_Rp2WX1noiYL8mm', 200000, 'Success', 'Payment Successful', 1, '2025-12-08 13:16:29'),
(41, 17, 1, '2025-12-17', '2025-12-20', 0, 1, 'cancelled', 'order_Rp2aFfzP3YQ6m5', 'pay_Rp2ai8dxNG2sxX', 90000, 'Success', 'Payment Successful', NULL, '2025-12-08 13:20:26'),
(42, 24, 22, '2026-01-14', '2026-01-15', 1, NULL, 'Booked', 'order_RpPiodxGBr5WQP', 'pay_RpPixpwd5P3epj', 50000, 'Success', 'Payment Successful', 1, '2025-12-09 11:58:12'),
(43, 24, 31, '2026-01-17', '2026-01-19', 0, 1, 'cancelled', 'order_RpPmT6jCeJgDmP', 'pay_RpPmd8zNvfreqK', 160000, 'Success', 'Payment Successful', NULL, '2025-12-09 12:01:40'),
(44, 24, 1, '2026-01-22', '2026-01-24', 0, NULL, 'cancelled', 'order_RpPoEbUKYgGr1I', 'pay_RpPoJta0ZdFqO2', 60000, 'Success', 'Payment Successful', NULL, '2025-12-09 12:03:15'),
(45, 24, 1, '2026-01-20', '2026-01-23', 1, NULL, 'Booked', 'order_RpUMbTC6mw4u4M', 'pay_RpUMjAvmSeH5xO', 90000, 'Success', 'Payment Successful', 1, '2025-12-09 16:30:37'),
(46, 24, 31, '2026-01-08', '2026-01-10', 0, 1, 'cancelled', 'order_RppFJgylEDFlp6', 'pay_RppFWHVt6yKPlH', 160000, 'Success', 'Payment Successful', NULL, '2025-12-10 12:56:23');

-- --------------------------------------------------------

--
-- Table structure for table `carousel`
--

CREATE TABLE `carousel` (
  `sr_no` int(11) NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carousel`
--

INSERT INTO `carousel` (`sr_no`, `image`) VALUES
(5, 'IMG_31723.png'),
(6, 'IMG_89321.png'),
(7, 'IMG_14958.png'),
(8, 'IMG_79667.png'),
(9, 'IMG_56662.png'),
(13, 'IMG_14137.png');

-- --------------------------------------------------------

--
-- Table structure for table `contact_details`
--

CREATE TABLE `contact_details` (
  `sr_no` int(11) NOT NULL,
  `address` varchar(50) NOT NULL,
  `gmap` varchar(100) NOT NULL,
  `pn1` bigint(20) NOT NULL,
  `pn2` bigint(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fb` varchar(100) NOT NULL,
  `insta` varchar(100) NOT NULL,
  `tw` varchar(100) NOT NULL,
  `iframe` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_details`
--

INSERT INTO `contact_details` (`sr_no`, `address`, `gmap`, `pn1`, `pn2`, `email`, `fb`, `insta`, `tw`, `iframe`) VALUES
(1, 'XYZ, Prayagraj, Uttar Pradesh', 'https://maps.app.goo.gl/2wtuaHvX54nvVMv16', 917778889991, 917778889992, 'ask.vgwebdev@gmail.com', 'https://www.facebook.com/', 'https://www.instagram.com/', 'https://x.com/', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d461321.73752665165!2d81.801585!3d25.402264!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398534c9b20bd49f%3A0xa2237856ad4041a!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1764157308923!5m2!1sen!2sin');

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `icon`, `name`, `description`) VALUES
(10, 'IMG_81897.svg', 'wifi', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Id accusamus blanditiis corrupti expedita eius perferendis?'),
(11, 'IMG_36945.svg', 'Television', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita fuga repudiandae facilis, voluptatem esse cum!'),
(12, 'IMG_37953.svg', 'Room Heater', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita fuga repudiandae facilis, voluptatem esse cum!'),
(13, 'IMG_44212.svg', 'Geyser', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita fuga repudiandae facilis, voluptatem esse cum!'),
(14, 'IMG_95058.svg', 'Air Conditioner', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita fuga repudiandae facilis, voluptatem esse cum!'),
(22, 'IMG_25133.svg', 'Spa', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita fuga repudiandae facilis, voluptatem esse cum!');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `name`) VALUES
(6, 'Bedroom'),
(7, 'Balcony'),
(9, 'kitchen');

-- --------------------------------------------------------

--
-- Table structure for table `rating_review`
--

CREATE TABLE `rating_review` (
  `sr_no` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` varchar(200) NOT NULL,
  `seen` int(11) NOT NULL DEFAULT 0,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rating_review`
--

INSERT INTO `rating_review` (`sr_no`, `booking_id`, `room_id`, `user_id`, `rating`, `review`, `seen`, `datentime`) VALUES
(7, 28, 22, 12, 5, '4Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet.', 0, '2025-12-05 23:40:23'),
(8, 32, 1, 12, 5, 'asdfghui', 0, '2025-12-06 12:21:39'),
(9, 36, 1, 12, 3, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet.', 1, '2025-12-06 20:20:23'),
(10, 20, 22, 12, 5, 'fghsjdk', 0, '2025-12-07 20:41:47'),
(11, 40, 22, 17, 3, 'good facilities and service', 0, '2025-12-08 13:17:42'),
(13, 45, 1, 24, 4, 'good service', 1, '2025-12-10 12:58:49');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `area` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `adult` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `description` varchar(350) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `removed` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `area`, `price`, `quantity`, `adult`, `children`, `description`, `status`, `removed`) VALUES
(1, 'Simple room', 250, 300, 10, 5, 3, 'This is simple room..\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit am', 1, 0),
(11, 'pqr', 567, 890, 12, 4, 3, '0', 1, 1),
(15, 'pqr', 678, 899, 13, 7, 3, '0', 1, 1),
(16, 'aaw', 789, 789, 9, 4, 4, '0', 1, 1),
(17, 'wer', 456, 678, 18, 3, 4, '0', 1, 1),
(18, 'ert', 678, 890, 5, 3, 2, '0', 1, 1),
(19, 'mn,', 567, 678, 12, 5, 5, '0', 1, 1),
(21, 'ert', 456, 789, 12, 5, 5, '0', 1, 1),
(22, 'Deluxe room', 300, 500, 10, 3, 2, 'This is delux room.\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet', 1, 0),
(23, 'room', 569, 678, 4, 2, 2, 'm,nk', 1, 1),
(24, 'smdls', 345, 234, 13, 6, 6, 'mnm', 1, 1),
(25, 'm,sla', 678, 567, 12, 6, 4, 'k;jl;', 1, 1),
(26, 'rty', 345, 567, 8, 3, 4, 'hfgjhkl', 1, 1),
(27, 'normal room', 678, 456, 7, 4, 3, 'wertyu', 1, 1),
(28, 'jhshdkl', 567, 789, 10, 5, 5, 'vibha', 1, 1),
(29, 'vibha\'s room', 456, 567, 11, 5, 2, 'vibhaaaaaaaaaaaaaaaadsq', 1, 1),
(30, 'dvfddv', 345, 566, 5, 3, 2, 'ASDFGHJASDSDFG', 1, 1),
(31, 'Luxury room', 600, 800, 2, 8, 6, 'This are luxury rooms\r\nLorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit am', 1, 0),
(32, 'ghj', 768, 789, 7, 2, 2, '2qew', 1, 1),
(33, 'Ultra delux room', 890, 1200, 2, 6, 5, 'asdfgh', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `rooms_facilities`
--

CREATE TABLE `rooms_facilities` (
  `sr_no` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `facilities_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_facilities`
--

INSERT INTO `rooms_facilities` (`sr_no`, `room_id`, `facilities_id`) VALUES
(243, 31, 10),
(244, 31, 11),
(245, 31, 12),
(246, 31, 13),
(247, 31, 14),
(254, 22, 12),
(255, 22, 13),
(256, 22, 14),
(266, 1, 11),
(267, 1, 12);

-- --------------------------------------------------------

--
-- Table structure for table `rooms_features`
--

CREATE TABLE `rooms_features` (
  `sr_no` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `features_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_features`
--

INSERT INTO `rooms_features` (`sr_no`, `room_id`, `features_id`) VALUES
(152, 31, 6),
(153, 31, 7),
(156, 22, 6),
(157, 22, 7),
(158, 22, 9),
(172, 1, 6),
(173, 1, 7),
(174, 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `rooms_images`
--

CREATE TABLE `rooms_images` (
  `sr_no` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `image` varchar(150) NOT NULL,
  `thumb` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_images`
--

INSERT INTO `rooms_images` (`sr_no`, `room_id`, `image`, `thumb`) VALUES
(33, 1, 'IMG_24934.png', 1),
(34, 1, 'IMG_76557.png', 0),
(35, 22, 'IMG_36004.png', 1),
(36, 22, 'IMG_79542.png', 0),
(37, 22, 'IMG_19559.png', 0),
(38, 31, 'IMG_74258.png', 1),
(39, 31, 'IMG_87104.png', 0);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `sr_no` int(11) NOT NULL,
  `site_title` varchar(50) NOT NULL,
  `site_about` varchar(250) NOT NULL,
  `shutdown` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`sr_no`, `site_title`, `site_about`, `shutdown`) VALUES
(1, 'StayZy', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam ipsa eius ullam iure numquam quaerat aliquam maxime dolore cum tenetur?Lorem ipsum dolor sit amet.1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `team_details`
--

CREATE TABLE `team_details` (
  `sr_no` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `picture` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team_details`
--

INSERT INTO `team_details` (`sr_no`, `name`, `picture`) VALUES
(8, 'rpf', 'IMG_54658.jpg'),
(9, 'abc', 'IMG_11398.jpg'),
(10, 'xyz', 'IMG_66781.jpg'),
(11, 'mns', 'IMG_40642.jpg'),
(17, 'Chingi', 'IMG_85316.jpg'),
(19, 'Golu', 'IMG_34111.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_cred`
--

CREATE TABLE `user_cred` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(120) NOT NULL,
  `phonenum` varchar(100) NOT NULL,
  `pincode` int(11) NOT NULL,
  `dob` date NOT NULL,
  `profile` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `is_verified` int(11) NOT NULL DEFAULT 0,
  `token` varchar(200) DEFAULT NULL,
  `t_expire` date DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_cred`
--

INSERT INTO `user_cred` (`id`, `name`, `email`, `address`, `phonenum`, `pincode`, `dob`, `profile`, `password`, `is_verified`, `token`, `t_expire`, `status`, `datentime`) VALUES
(11, 'vibha', 'gosavivibha723@gmail.com', 'Rai village uttan bhayander west', '9880996799', 401101, '2025-12-03', 'IMG_38089.jpeg', '$2y$10$N68fUsOmbiy28TP8l7PEPufFNeKxeDYLA5GO0G81carLYz637Ruea', 1, '43f9798a27c51434af81b8c8eb872a91', NULL, 1, '2025-12-02 12:33:07'),
(12, 'Vibhu', 'vibhagosavi2809@gmail.com', 'Bhayander West', '9326933293', 401101, '2002-09-28', 'IMG_52677.jpeg', '$2y$10$dqg/HjLW.IKgT.z6mi/TZO3J29hK0TFL.jrKOYMU03lWAA6.5OVHa', 1, NULL, NULL, 1, '2025-11-02 12:36:20'),
(17, 'Shital Gosavi', 'gosavis045@gmail.com', 'Uttan road, Bhayander west.', '8907687978', 401101, '1991-05-04', 'IMG_83138.jpeg', '$2y$10$JBWT1h7PIGL5Wniy..lGXub4NPDK.woUsflBYby53LcaOEKECTLs2', 1, 'f9bdae0393fcc344b4b89c35de800932', '2025-12-08', 0, '2025-12-08 13:01:17'),
(24, 'Latika', 'latikagosavi730@gmail.com', 'Bhayander', '9326933335', 401103, '2025-12-11', 'IMG_95854.jpeg', '$2y$10$sUXpxmAsnCRbzQMgmFzw3ucVV.n7yFC/5bgCEwDzHl5ljmxH82EEm', 1, '541e533360d5643eccd7bf0ec6168300', NULL, 1, '2025-12-09 11:54:11'),
(25, 'Sachin', 'gosavi24031998@gmail.com', 'Bhay', '8907687968', 415622, '1998-03-24', 'IMG_54841.jpeg', '$2y$10$oVpChDy1Y5Ppda7BTRetieS0uWfau6vEd4je3yLKtWkIPsUl7YYHq', 0, 'ab79c42e459d4e0dba799aba4944bd38', NULL, 1, '2025-12-10 12:52:54');

-- --------------------------------------------------------

--
-- Table structure for table `user_queries_contact_us`
--

CREATE TABLE `user_queries_contact_us` (
  `sr_no` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` varchar(500) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `seen` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_queries_contact_us`
--

INSERT INTO `user_queries_contact_us` (`sr_no`, `name`, `email`, `subject`, `message`, `date`, `seen`) VALUES
(158, 'VISHWAS RANCHANDRA JADHAV', 'kaali@gmail.com', 'bnndk', 'ASDFGHJKL;', '2025-12-10', 1),
(159, 'FLAG SECURITY', 'kaali@gmail.com', 'zXCVB', 'sdzXFCVBNM,', '2025-12-10', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_cred`
--
ALTER TABLE `admin_cred`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `booking_order`
--
ALTER TABLE `booking_order`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `carousel`
--
ALTER TABLE `carousel`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `contact_details`
--
ALTER TABLE `contact_details`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rating_review`
--
ALTER TABLE `rating_review`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms_facilities`
--
ALTER TABLE `rooms_facilities`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `facilities id` (`facilities_id`),
  ADD KEY `room id` (`room_id`);

--
-- Indexes for table `rooms_features`
--
ALTER TABLE `rooms_features`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `features id` (`features_id`),
  ADD KEY `rm id` (`room_id`);

--
-- Indexes for table `rooms_images`
--
ALTER TABLE `rooms_images`
  ADD PRIMARY KEY (`sr_no`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `team_details`
--
ALTER TABLE `team_details`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `user_cred`
--
ALTER TABLE `user_cred`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_queries_contact_us`
--
ALTER TABLE `user_queries_contact_us`
  ADD PRIMARY KEY (`sr_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_cred`
--
ALTER TABLE `admin_cred`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_details`
--
ALTER TABLE `booking_details`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `booking_order`
--
ALTER TABLE `booking_order`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `carousel`
--
ALTER TABLE `carousel`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_details`
--
ALTER TABLE `contact_details`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `rating_review`
--
ALTER TABLE `rating_review`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `rooms_facilities`
--
ALTER TABLE `rooms_facilities`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=268;

--
-- AUTO_INCREMENT for table `rooms_features`
--
ALTER TABLE `rooms_features`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `rooms_images`
--
ALTER TABLE `rooms_images`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `team_details`
--
ALTER TABLE `team_details`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user_cred`
--
ALTER TABLE `user_cred`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user_queries_contact_us`
--
ALTER TABLE `user_queries_contact_us`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD CONSTRAINT `booking_details_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_order` (`booking_id`);

--
-- Constraints for table `booking_order`
--
ALTER TABLE `booking_order`
  ADD CONSTRAINT `booking_order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_cred` (`id`),
  ADD CONSTRAINT `booking_order_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `rating_review`
--
ALTER TABLE `rating_review`
  ADD CONSTRAINT `rating_review_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_order` (`booking_id`),
  ADD CONSTRAINT `rating_review_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `rating_review_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `user_cred` (`id`);

--
-- Constraints for table `rooms_facilities`
--
ALTER TABLE `rooms_facilities`
  ADD CONSTRAINT `facilities id` FOREIGN KEY (`facilities_id`) REFERENCES `facilities` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `room id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE NO ACTION;

--
-- Constraints for table `rooms_features`
--
ALTER TABLE `rooms_features`
  ADD CONSTRAINT `features id` FOREIGN KEY (`features_id`) REFERENCES `features` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `rm id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE NO ACTION;

--
-- Constraints for table `rooms_images`
--
ALTER TABLE `rooms_images`
  ADD CONSTRAINT `rooms_images_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
