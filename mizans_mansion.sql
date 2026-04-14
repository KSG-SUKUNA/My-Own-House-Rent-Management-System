-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 14, 2026 at 08:36 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mizans_mansion`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`) VALUES
(1, 'admin', '1234', 'System Admin');

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL,
  `bill_month` tinyint(4) NOT NULL,
  `bill_year` smallint(6) NOT NULL,
  `prev_reading` decimal(10,2) NOT NULL DEFAULT 0.00,
  `curr_reading` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_used` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_rate` decimal(10,2) NOT NULL DEFAULT 8.50,
  `electricity_base` decimal(10,2) NOT NULL DEFAULT 0.00,
  `electricity_vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `electricity_service` decimal(10,2) NOT NULL DEFAULT 110.00,
  `electricity_bill` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rent_bill` decimal(10,2) NOT NULL DEFAULT 0.00,
  `water_bill` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gas_bill` decimal(10,2) NOT NULL DEFAULT 0.00,
  `garbage_bill` decimal(10,2) NOT NULL DEFAULT 0.00,
  `previous_due` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_bill` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('paid','partial','due') NOT NULL DEFAULT 'due',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `damage_fee` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `tenant_id`, `bill_month`, `bill_year`, `prev_reading`, `curr_reading`, `unit_used`, `unit_rate`, `electricity_base`, `electricity_vat`, `electricity_service`, `electricity_bill`, `rent_bill`, `water_bill`, `gas_bill`, `garbage_bill`, `previous_due`, `total_bill`, `amount_paid`, `due_amount`, `payment_status`, `note`, `created_at`, `damage_fee`) VALUES
(1, 1, 3, 2026, 8738.00, 8808.00, 70.00, 8.50, 595.00, 29.75, 110.00, 734.75, 6000.00, 500.00, 0.00, 150.00, 2000.00, 9384.75, 0.00, 9384.75, 'due', '', '2026-03-31 11:00:16', 0.00),
(2, 2, 3, 2026, 8412.00, 8454.00, 42.00, 8.50, 357.00, 17.85, 110.00, 484.85, 4000.00, 0.00, 0.00, 0.00, 0.00, 4484.85, 0.00, 4484.85, 'due', '', '2026-03-31 11:00:44', 0.00),
(3, 3, 3, 2026, 14224.00, 14295.00, 71.00, 8.50, 603.50, 30.18, 110.00, 743.68, 5500.00, 500.00, 0.00, 150.00, 0.00, 6893.68, 6893.68, 0.00, 'paid', '', '2026-03-31 11:02:20', 0.00),
(4, 4, 3, 2026, 8732.00, 8764.00, 32.00, 8.50, 272.00, 13.60, 110.00, 395.60, 6000.00, 0.00, 0.00, 150.00, 0.00, 6545.60, 6545.60, 0.00, 'paid', '', '2026-03-31 11:02:55', 0.00),
(5, 5, 3, 2026, 11788.00, 11810.00, 22.00, 8.50, 187.00, 9.35, 110.00, 306.35, 6000.00, 500.00, 1080.00, 150.00, 866.00, 8902.35, 0.00, 8902.35, 'due', '', '2026-03-31 11:12:06', 0.00),
(6, 6, 3, 2026, 14204.00, 14289.00, 85.00, 8.50, 722.50, 36.13, 110.00, 868.63, 6000.00, 500.00, 1080.00, 150.00, 0.00, 8598.63, 6000.00, 2598.63, 'partial', '', '2026-03-31 11:13:37', 0.00),
(7, 7, 3, 2026, 15429.00, 15515.00, 86.00, 8.50, 731.00, 36.55, 110.00, 877.55, 6000.00, 500.00, 1080.00, 150.00, 0.00, 8607.55, 8607.55, 0.00, 'paid', '', '2026-03-31 12:15:16', 0.00),
(8, 8, 3, 2026, 14975.00, 15059.00, 84.00, 8.50, 714.00, 35.70, 110.00, 859.70, 5500.00, 500.00, 1080.00, 150.00, 0.00, 8089.70, 8089.70, 0.00, 'paid', '', '2026-03-31 12:15:46', 0.00),
(9, 9, 3, 2026, 12971.00, 13051.00, 80.00, 8.50, 680.00, 34.00, 110.00, 824.00, 5000.00, 500.00, 1080.00, 150.00, 0.00, 7554.00, 7554.00, 0.00, 'paid', '', '2026-03-31 12:16:11', 0.00),
(10, 10, 3, 2026, 14466.00, 14602.00, 136.00, 8.50, 1156.00, 57.80, 110.00, 1323.80, 6000.00, 500.00, 1080.00, 150.00, 0.00, 9053.80, 0.00, 9053.80, 'due', '', '2026-03-31 12:16:51', 0.00),
(11, 11, 3, 2026, 15107.00, 15195.00, 88.00, 8.50, 748.00, 37.40, 110.00, 895.40, 6000.00, 500.00, 1080.00, 150.00, 0.00, 8625.40, 0.00, 8625.40, 'due', '', '2026-03-31 12:17:24', 0.00),
(12, 12, 3, 2026, 13310.00, 13431.00, 121.00, 8.50, 1028.50, 51.43, 110.00, 1189.93, 5500.00, 500.00, 1080.00, 150.00, 650.00, 9569.93, 0.00, 9569.93, 'due', '', '2026-03-31 12:18:12', 500.00),
(13, 13, 3, 2026, 13287.00, 13352.00, 65.00, 8.50, 552.50, 27.63, 110.00, 690.13, 5000.00, 500.00, 1080.00, 150.00, 0.00, 7420.13, 7420.13, 0.00, 'paid', '', '2026-03-31 12:18:49', 0.00),
(14, 14, 3, 2026, 9107.00, 9195.00, 88.00, 8.50, 748.00, 37.40, 110.00, 895.40, 6000.00, 550.00, 1080.00, 150.00, 2300.00, 10975.40, 0.00, 10975.40, 'due', '', '2026-03-31 12:20:30', 0.00),
(15, 15, 3, 2026, 8204.00, 8291.00, 87.00, 8.50, 739.50, 36.98, 110.00, 886.48, 6000.00, 550.00, 1080.00, 150.00, 0.00, 8666.48, 8666.48, 0.00, 'paid', '', '2026-03-31 12:21:03', 0.00),
(16, 16, 3, 2026, 10437.00, 10501.00, 64.00, 8.50, 544.00, 27.20, 110.00, 681.20, 7000.00, 0.00, 0.00, 0.00, 0.00, 7681.20, 0.00, 7681.20, 'due', '', '2026-03-31 12:23:08', 0.00),
(17, 17, 3, 2026, 6310.00, 6359.00, 49.00, 8.50, 416.50, 20.83, 110.00, 547.33, 5000.00, 500.00, 1080.00, 150.00, 0.00, 7277.33, 5000.00, 2277.33, 'partial', '', '2026-03-31 12:23:38', 0.00),
(18, 18, 3, 2026, 7991.00, 8068.00, 77.00, 8.50, 654.50, 32.73, 110.00, 797.23, 6000.00, 500.00, 1080.00, 150.00, 2768.00, 11295.23, 0.00, 11295.23, 'due', '', '2026-03-31 12:26:38', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `bill_id` int(11) NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` int(11) NOT NULL,
  `tenant_name` varchar(100) NOT NULL,
  `flat_no` varchar(20) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `nid` varchar(50) DEFAULT NULL,
  `meter_no` varchar(50) DEFAULT NULL,
  `rent_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `entry_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `water_default` decimal(10,2) DEFAULT 0.00,
  `gas_default` decimal(10,2) DEFAULT 0.00,
  `garbage_default` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `tenant_name`, `flat_no`, `phone`, `nid`, `meter_no`, `rent_amount`, `entry_date`, `status`, `created_at`, `water_default`, `gas_default`, `garbage_default`) VALUES
(1, 'Mr Jahir', '101', '11111111111111', '1111111111111', '101', 6000.00, '2026-01-01', 'active', '2026-03-31 10:17:21', 500.00, 0.00, 150.00),
(2, 'Mr Helal', '102', '11111111111111', '1111111111111', '102', 4000.00, '2026-01-01', 'active', '2026-03-31 10:18:18', 0.00, 0.00, 0.00),
(3, 'Mrs Rasida', '103', '11111111111111', '1111111111111', '103', 5500.00, '2026-01-01', 'active', '2026-03-31 10:18:55', 500.00, 0.00, 150.00),
(4, 'Mr Basirun', '104', '11111111111111', '1111111111111', '104', 6000.00, '2026-01-01', 'active', '2026-03-31 10:19:31', 0.00, 0.00, 150.00),
(5, 'Ms Sanjida', '201', '11111111111111', '1111111111111', '201', 6000.00, '2026-01-01', 'active', '2026-03-31 10:20:04', 500.00, 1080.00, 150.00),
(6, 'Mr Ansar', '301', '11111111111111', '1111111111111', '301', 6000.00, '2026-01-01', 'active', '2026-03-31 10:20:51', 500.00, 1080.00, 150.00),
(7, 'Mr Masum', '302', '11111111111111', '1111111111111', '302', 6000.00, '2026-01-01', 'active', '2026-03-31 10:21:27', 500.00, 1080.00, 150.00),
(8, 'Mr Farid', '303', '11111111111111', '1111111111111', '303', 5500.00, '2026-01-01', 'active', '2026-03-31 10:22:08', 500.00, 1080.00, 150.00),
(9, 'Mrs Rojina', '304', '11111111111111', '1111111111111', '304', 5000.00, '2026-01-01', 'active', '2026-03-31 10:22:55', 500.00, 1080.00, 150.00),
(10, 'Mr Shimul ', '401', '11111111111111', '1111111111111', '401', 6000.00, '2026-01-01', 'active', '2026-03-31 10:32:02', 500.00, 1080.00, 150.00),
(11, 'Mr Rafiq', '402', '11111111111111', '1111111111111', '402', 6000.00, '2026-01-01', 'active', '2026-03-31 10:32:39', 500.00, 1080.00, 150.00),
(12, 'Mrs Jim', '403', '11111111111111', '1111111111111', '403', 5500.00, '2026-01-01', 'active', '2026-03-31 10:33:16', 500.00, 1080.00, 150.00),
(13, 'Mrs Lucky', '404', '11111111111111', '1111111111111', '404', 5000.00, '2026-01-01', 'active', '2026-03-31 10:33:52', 500.00, 1080.00, 150.00),
(14, 'Mr Miskin', '501', '11111111111111', '1111111111111', '501', 6000.00, '2026-01-01', 'active', '2026-03-31 10:34:29', 550.00, 1080.00, 150.00),
(15, 'Mr Azad', '502', '11111111111111', '1111111111111', '502', 6000.00, '2026-01-01', 'active', '2026-03-31 10:35:03', 550.00, 1080.00, 150.00),
(16, 'Mr Akash', '503', '11111111111111', '1111111111111', '503', 7000.00, '2026-01-01', 'active', '2026-03-31 10:36:18', 0.00, 0.00, 0.00),
(17, 'Mrs Sonia', '504', '11111111111111', '1111111111111', '504', 5000.00, '2026-01-01', 'active', '2026-03-31 10:36:47', 500.00, 1080.00, 150.00),
(18, 'Mr Jakaria', '601', '11111111111111', '1111111111111', '601', 6000.00, '2026-01-01', 'active', '2026-03-31 10:37:20', 500.00, 1080.00, 150.00);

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
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_bill` (`tenant_id`,`bill_month`,`bill_year`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payment_bill` (`bill_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `fk_bill_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_bill` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
