-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 10, 2025 at 08:39 AM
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
-- Database: `pet_care`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_booking`
--

CREATE TABLE `tb_booking` (
  `id` int(3) NOT NULL,
  `customer_name` varchar(25) NOT NULL,
  `pet_name` varchar(20) NOT NULL,
  `no_whatsapp` varchar(15) NOT NULL,
  `address` varchar(60) NOT NULL,
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`services`)),
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `grooming_type` enum('basic','full') DEFAULT NULL,
  `clinic_services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`clinic_services`)),
  `pickup_delivery` enum('yes','no') NOT NULL,
  `notes` varchar(50) DEFAULT NULL,
  `total_price` int(11) NOT NULL,
  `status` enum('menunggu','konfirmasi','batal','proses') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_booking`
--

INSERT INTO `tb_booking` (`id`, `customer_name`, `pet_name`, `no_whatsapp`, `address`, `services`, `start_date`, `end_date`, `grooming_type`, `clinic_services`, `pickup_delivery`, `notes`, `total_price`, `status`, `created_at`) VALUES
(1, 'asdas', 'asdas', '62813557788', 'sadas', '[\"penitipan\",\"grooming\",\"klinik\"]', '2025-05-10 13:25:00', '2025-05-11 13:25:00', 'basic', '[\"vaksin\"]', 'yes', '', 280000, 'menunggu', '2025-05-10 06:25:51');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaction`
--

CREATE TABLE `tb_transaction` (
  `id` int(3) NOT NULL,
  `id_booking` int(3) NOT NULL,
  `customer_name` varchar(25) NOT NULL,
  `no_whatsapp` varchar(14) NOT NULL,
  `address` varchar(50) DEFAULT NULL,
  `services` longtext NOT NULL,
  `metode_pembayaran` enum('cash','qris','transfer') NOT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `grooming_type` varchar(15) DEFAULT NULL,
  `clinic_services` longtext DEFAULT NULL,
  `pickup_delivery` varchar(5) NOT NULL,
  `total_price` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaction`
--

INSERT INTO `tb_transaction` (`id`, `id_booking`, `customer_name`, `no_whatsapp`, `address`, `services`, `metode_pembayaran`, `start_date`, `end_date`, `grooming_type`, `clinic_services`, `pickup_delivery`, `total_price`, `created_at`) VALUES
(1, 2, 'testing', '6281355667788', 'testting', '[\"penitipan\",\"klinik\"]', 'cash', '2025-05-10 13:31:00', '2025-05-12 13:32:00', '', '[\"vaksin\"]', 'no', 400000, '2025-05-10 06:34:00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `user_id` int(3) NOT NULL,
  `name` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','staff') NOT NULL,
  `user_telp` varchar(15) NOT NULL,
  `user_email` varchar(40) NOT NULL,
  `user_address` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`user_id`, `name`, `username`, `password`, `role`, `user_telp`, `user_email`, `user_address`) VALUES
(1, 'admin', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', '3232', 'admin@admin.com', 'admin'),
(2, 'Staff', 'staff', '1253208465b1efa876f982d8a9e73eef', 'staff', '4545', 'staff@staff.com', 'Test');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_booking`
--
ALTER TABLE `tb_booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaction`
--
ALTER TABLE `tb_transaction`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_booking`
--
ALTER TABLE `tb_booking`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_transaction`
--
ALTER TABLE `tb_transaction`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `user_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
