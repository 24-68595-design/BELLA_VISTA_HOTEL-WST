-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 12:49 PM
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
-- Database: `bellavista`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `full_name` varchar(160) NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `full_name`, `email`, `phone`, `password_hash`, `is_active`, `created_at`) VALUES
(1, 'admin', 'Wren Trish', '24-68595@g.batstate-u.edu.ph', '1923673872', '$2y$10$Sa7c5nXAJdwFddhBPWgiSeVbpqsKoVvbVcm4TdlEtBYHctAcvdgKe', 1, '2026-12-08 10:44:28'),
(2, '24-68595@g.batstate-u.edu.ph', 'TRISHA TIQUIZ', NULL, NULL, '$2y$10$hX8haYubwHBdn8..TfKFde6HevRwBRrakyO1EUqthfJN/1pAKYWJO', 1, '2026-12-09 13:02:56');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `reference` varchar(20) NOT NULL,
  `guest_id` int(11) DEFAULT NULL,
  `room_id` int(11) NOT NULL,
  `guest_name` varchar(160) NOT NULL,
  `contact` varchar(40) NOT NULL,
  `email` varchar(190) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) NOT NULL,
  `base_amount` int(11) NOT NULL,
  `extra_amount` int(11) NOT NULL DEFAULT 0,
  `discount_amount` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL,
  `downpayment` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `refundable` tinyint(1) DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `payment_option` varchar(20) NOT NULL DEFAULT 'downpayment',
  `payment_method` varchar(20) DEFAULT NULL,
  `payment_ref` varchar(60) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `payment_paid_as` varchar(20) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `reference`, `guest_id`, `room_id`, `guest_name`, `contact`, `email`, `check_in`, `check_out`, `guests`, `base_amount`, `extra_amount`, `discount_amount`, `total`, `downpayment`, `status`, `refundable`, `cancel_reason`, `payment_option`, `payment_method`, `payment_ref`, `payment_proof`, `payment_paid_as`, `payment_date`, `created_at`) VALUES
(1, 'BV-7408DD', 1, 1, 'TRISHA TIQUIZ', '09683773416', 'tiquiztrisha8@gmail.com', '2026-12-06', '2026-12-07', 3, 3500, 1000, 0, 4500, 1350, 'Cancelled', 0, 'Cancelled by the guest less than 3 days before check-in, so it is non-refundable.', 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-05 10:45:08'),
(2, 'BV-A75ECB', 1, 2, 'TRISHA TIQUIZ', '09683773416', 'tiquiztrisha8@gmail.com', '2026-12-06', '2026-12-07', 1, 3500, 0, 350, 3150, 945, 'Approved', NULL, NULL, 'full', 'cash', NULL, NULL, 'full', '2026-12-08', '2026-12-05 11:00:14'),
(3, 'BV-60131C', 1, 2, 'TRISHA TIQUIZ', '09683773416', 'tiquiztrisha8@gmail.com', '2026-12-15', '2026-12-23', 1, 28000, 0, 0, 28000, 8400, 'Approved', NULL, NULL, 'full', 'cash', NULL, NULL, 'full', '2026-12-08', '2026-12-07 15:01:46'),
(4, 'BV-010262', 2, 5, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-16', '2026-12-24', 1, 48000, 0, 0, 48000, 14400, 'Pending', NULL, NULL, 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-08 10:53:46'),
(5, 'BV-F88550', 2, 1, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-09', '2026-12-23', 1, 49000, 0, 0, 49000, 14700, 'Pending', NULL, NULL, 'full', 'cash', NULL, NULL, NULL, NULL, '2026-12-08 10:54:59'),
(6, 'BV-E64012', 2, 4, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-16', '2026-12-24', 3, 48000, 0, 0, 48000, 14400, 'Pending', NULL, NULL, 'full', 'cash', NULL, NULL, NULL, NULL, '2026-12-08 23:12:09'),
(7, 'BV-8E12DD', 2, 6, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-10', '2026-12-11', 1, 6000, 0, 0, 6000, 1800, 'Pending', NULL, NULL, 'full', 'cash', NULL, NULL, NULL, NULL, '2026-12-09 01:46:02'),
(8, 'BV-315B39', 2, 2, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-10', '2026-12-11', 1, 3500, 0, 0, 3500, 1050, 'Approved', NULL, NULL, 'full', 'gcash', '092222333556', 'BV-315B39.png', 'full', '2026-12-09', '2026-12-09 01:47:24'),
(9, 'BV-175763', 2, 4, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-12', '2026-12-13', 1, 6000, 0, 0, 6000, 1800, 'Approved', NULL, NULL, 'full', 'gcash', '092222333556', 'BV-175763.png', 'full', '2026-12-09', '2026-12-09 01:54:54'),
(10, 'BV-028D7E', 2, 2, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-14', '2026-12-15', 1, 3500, 0, 0, 3500, 1050, 'Pending', NULL, NULL, 'downpayment', 'gcash', '092222333556', 'BV-028D7E.png', NULL, NULL, '2026-12-09 01:57:33'),
(11, 'BV-4133D2', 2, 2, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-11', '2026-12-12', 1, 3500, 0, 0, 3500, 1050, 'Pending', NULL, NULL, 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-09 02:11:03'),
(12, 'BV-2E150B', 2, 6, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-17', '2026-12-18', 1, 6000, 0, 0, 6000, 1800, 'Pending', NULL, NULL, 'downpayment', 'gcash', '092222333556', 'BV-2E150B.png', NULL, NULL, '2026-12-09 02:12:57'),
(13, 'BV-7BB15C', 2, 1, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2027-01-16', '2027-01-24', 3, 28000, 8000, 0, 36000, 10800, 'Pending', NULL, NULL, 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-09 04:11:32'),
(14, 'BV-19FE8A', 3, 1, 'Ashley Salcedo', '092222333556', 'ash@gmail.com', '2027-01-14', '2027-01-16', 1, 7000, 0, 700, 6300, 1890, 'Cancelled', 1, 'Cancelled by the guest.', 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-09 05:11:36'),
(15, 'BV-E9E52A', 2, 7, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2026-12-17', '2026-12-31', 1, 140000, 0, 0, 140000, 42000, 'Pending', NULL, NULL, 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-10 04:52:23'),
(16, 'BV-9023D1', 2, 2, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2027-01-22', '2027-01-23', 1, 3500, 0, 0, 3500, 1050, 'Approved', NULL, NULL, 'full', 'gcash', '092222333556', 'BV-9023D1.png', 'full', '2026-12-10', '2026-12-10 04:55:00'),
(17, 'BV-C5F71D', 5, 1, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2027-02-01', '2027-02-19', 1, 63000, 0, 0, 63000, 18900, 'Pending', NULL, NULL, 'downpayment', 'cash', NULL, NULL, NULL, NULL, '2026-12-10 05:17:34'),
(18, 'BV-23D803', 5, 2, 'Trisha Tiquiz', '092222333556', 'tiquiztrisha4@gmail.com', '2027-02-04', '2027-02-11', 1, 24500, 0, 0, 24500, 7350, 'Approved', NULL, NULL, 'full', 'gcash', '092222333556', 'BV-23D803.jpg', 'full', '2026-12-10', '2026-12-10 05:23:06');

-- --------------------------------------------------------

--
-- Table structure for table `guests`
--

CREATE TABLE `guests` (
  `id` int(11) NOT NULL,
  `email` varchar(190) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `middle_name` varchar(60) DEFAULT NULL,
  `last_name` varchar(60) NOT NULL,
  `contact` varchar(40) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_vip` tinyint(1) NOT NULL DEFAULT 0,
  `vip_plan` varchar(10) DEFAULT NULL,
  `vip_expires` date DEFAULT NULL,
  `vip_discount_used` int(11) NOT NULL DEFAULT 0,
  `vip_contact` varchar(40) DEFAULT NULL,
  `vip_payment_ref` varchar(60) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guests`
--

INSERT INTO `guests` (`id`, `email`, `first_name`, `middle_name`, `last_name`, `contact`, `password_hash`, `is_vip`, `vip_plan`, `vip_expires`, `vip_discount_used`, `vip_contact`, `vip_payment_ref`, `created_at`) VALUES
(5, 'tiquiztrisha4@gmail.com', 'Trisha', NULL, 'Tiquiz', '092222333556', '$2y$10$xDdYGQ6Lo0kCGrft2apvreNSgBhJHEhaqN6n3Wzn0GsJIasFZzAy6', 1, 'yearly', '2027-12-10', 0, '093456234567', '3,000', '2026-12-10 05:15:41');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `guest_id` int(11) NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `scores` varchar(100) NOT NULL,
  `total_score` int(11) NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `comment` text DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `nickname` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `booking_id`, `guest_id`, `room_code`, `scores`, `total_score`, `percentage`, `comment`, `is_anonymous`, `created_at`, `nickname`) VALUES
(1, 9, 2, 'FR1', '1,1,1,1,1,1,1,1,1,1,1,1', 12, 20.00, 'Ang panget ng service, don\'t you know who I\'m? my father is a police man, I will like to talk to the owner.', 1, '2026-12-09 04:15:28', 'Kups(kupal)'),
(2, 3, 1, 'Room B', '4,4,4,4,4,4,4,4,4,4,4,4', 48, 80.00, '', 1, '2026-12-09 12:29:56', NULL),
(3, 18, 5, 'Room B', '5,5,5,5,5,5,5,5,5,5,5,5', 60, 100.00, 'Its the best hotel i got in', 1, '2026-12-10 05:24:52', 'trish');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `type` varchar(10) NOT NULL,
  `base_capacity` int(11) NOT NULL,
  `max_capacity` int(11) NOT NULL,
  `rate` int(11) NOT NULL,
  `vip_only` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `code`, `type`, `base_capacity`, `max_capacity`, `rate`, `vip_only`, `status`) VALUES
(1, 'Room A', 'std', 2, 3, 3500, 0, 'Available'),
(2, 'Room B', 'std', 2, 3, 3500, 0, 'Available'),
(3, 'Room C', 'std', 2, 3, 3500, 0, 'Available'),
(4, 'FR1', 'fam', 4, 5, 6000, 0, 'Available'),
(5, 'FR2', 'fam', 4, 5, 6000, 0, 'Available'),
(6, 'FR3', 'fam', 4, 5, 6000, 0, 'Available'),
(7, 'Deluxe Room', 'dlx', 2, 4, 10000, 0, 'Available'),
(8, 'King Suite', 'king', 2, 2, 15000, 1, 'Available'),
(9, 'Event Hall', 'hall', 30, 40, 15000, 0, 'Available'),
(10, 'Queen Suite', 'queen', 2, 2, 20000, 1, 'Available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `idx_room_dates` (`room_id`,`check_in`,`check_out`);

--
-- Indexes for table `guests`
--
ALTER TABLE `guests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `guests`
--
ALTER TABLE `guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
