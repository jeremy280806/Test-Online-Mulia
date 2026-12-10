-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 11:36 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pro_one`
--

-- --------------------------------------------------------

--
-- Table structure for table `tagihan`
--

CREATE TABLE `tagihan` (
  `id` int(11) NOT NULL,
  `nomor_tagihan` varchar(50) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `tanggal_tagihan` date NOT NULL,
  `total_tagihan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `file_lampiran` varchar(255) DEFAULT NULL,
  `nama_file_asli` varchar(255) DEFAULT NULL,
  `status` enum('draft','verified') NOT NULL DEFAULT 'draft',
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tagihan`
--

INSERT INTO `tagihan` (`id`, `nomor_tagihan`, `vendor_id`, `tanggal_tagihan`, `total_tagihan`, `file_lampiran`, `nama_file_asli`, `status`, `verified_at`, `created_at`) VALUES
(1, 'INV/2026/12/001', 1, '2026-12-01', 7500000.00, NULL, NULL, 'verified', '2026-12-01 10:30:00', '2026-12-10 10:34:27'),
(2, 'INV/2026/12/002', 2, '2026-12-03', 4200000.00, NULL, NULL, 'verified', '2026-12-03 14:15:00', '2026-12-10 10:34:27'),
(3, 'INV/2026/12/003', 1, '2026-12-05', 3000000.00, NULL, NULL, 'draft', NULL, '2026-12-10 10:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `tagihan_detail`
--

CREATE TABLE `tagihan_detail` (
  `id` int(11) NOT NULL,
  `tagihan_id` int(11) NOT NULL,
  `nama_item` varchar(150) NOT NULL,
  `besar_item` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tagihan_detail`
--

INSERT INTO `tagihan_detail` (`id`, `tagihan_id`, `nama_item`, `besar_item`) VALUES
(1, 1, 'Pengadaan Besi Beton 12mm', 5000000.00),
(2, 1, 'Pengadaan Semen Tiga Roda', 2500000.00),
(3, 2, 'Jasa Maintenance Mesin CNC', 3000000.00),
(4, 2, 'Penggantian Oli Hidrolik', 1200000.00),
(5, 3, 'Pengadaan Baut & Mur Baja', 3000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('mulia','vendor') NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `vendor_id`, `created_at`) VALUES
(1, 'admin_mulia', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Mulia Industry', 'mulia', NULL, '2026-12-10 10:31:03'),
(2, 'vendor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'PT Sumber Makmur Jaya', 'vendor', 1, '2026-12-10 10:31:03'),
(3, 'vendor2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CV Karya Teknik Mandiri', 'vendor', 2, '2026-12-10 10:31:03');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int(11) NOT NULL,
  `kode_vendor` varchar(20) NOT NULL,
  `nama_vendor` varchar(100) NOT NULL,
  `alamat_vendor` text NOT NULL,
  `tanggal_bergabung` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `kode_vendor`, `nama_vendor`, `alamat_vendor`, `tanggal_bergabung`, `created_at`) VALUES
(1, 'VND-001', 'PT Sumber Makmur Jaya', 'Jl. Pemuda No. 45, Semarang', '2025-01-15', '2026-12-10 10:29:01'),
(2, 'VND-002', 'CV Karya Teknik Mandiri', 'Jl. Gajah Mada No. 88, Semarang', '2025-06-10', '2026-12-10 10:29:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_tagihan` (`nomor_tagihan`),
  ADD KEY `fk_tagihan_vendor` (`vendor_id`);

--
-- Indexes for table `tagihan_detail`
--
ALTER TABLE `tagihan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_tagihan` (`tagihan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_user_vendor` (`vendor_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_vendor` (`kode_vendor`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tagihan_detail`
--
ALTER TABLE `tagihan_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `fk_tagihan_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tagihan_detail`
--
ALTER TABLE `tagihan_detail`
  ADD CONSTRAINT `fk_detail_tagihan` FOREIGN KEY (`tagihan_id`) REFERENCES `tagihan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
