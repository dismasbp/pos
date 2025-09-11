-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2025 at 03:23 PM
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
-- Database: `pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `master_barang`
--

CREATE TABLE `master_barang` (
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_barang`
--

INSERT INTO `master_barang` (`kode_barang`, `nama_barang`, `harga`) VALUES
('001', 'Skin Care', 5000),
('002', 'Body Care', 4000),
('003', 'Facial Care', 3000),
('004', 'Hair Care', 2000);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(13, '2025-09-10-070127', 'App\\Database\\Migrations\\CreatePromoTable', 'default', 'App', 1757561292, 1),
(14, '2025-09-10-070137', 'App\\Database\\Migrations\\CreateMasterBarangTable', 'default', 'App', 1757561292, 1),
(15, '2025-09-10-070143', 'App\\Database\\Migrations\\CreatePenjualanHeaderTable', 'default', 'App', 1757561292, 1),
(16, '2025-09-10-070147', 'App\\Database\\Migrations\\CreatePenjualanHeaderDetailTable', 'default', 'App', 1757561293, 1);

-- --------------------------------------------------------

--
-- Table structure for table `penjualan_header`
--

CREATE TABLE `penjualan_header` (
  `no_transaksi` varchar(255) NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `customer` varchar(255) DEFAULT NULL,
  `kode_promo` varchar(255) DEFAULT NULL,
  `total_bayar` int(11) NOT NULL,
  `ppn` int(11) NOT NULL,
  `grand_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan_header`
--

INSERT INTO `penjualan_header` (`no_transaksi`, `tgl_transaksi`, `customer`, `kode_promo`, `total_bayar`, `ppn`, `grand_total`) VALUES
('202509-001', '2025-09-11', 'Michael', 'promo-001', 10000, 1100, 11100);

-- --------------------------------------------------------

--
-- Table structure for table `penjualan_header_detail`
--

CREATE TABLE `penjualan_header_detail` (
  `id` int(10) UNSIGNED NOT NULL,
  `no_transaksi` varchar(255) NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `discount` int(11) NOT NULL DEFAULT 0,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan_header_detail`
--

INSERT INTO `penjualan_header_detail` (`id`, `no_transaksi`, `kode_barang`, `qty`, `harga`, `discount`, `subtotal`) VALUES
(1, '202509-001', '001', 1, 5000, 0, 5000),
(2, '202509-001', '003', 2, 3000, 3000, 3000),
(3, '202509-001', '004', 1, 2000, 0, 2000);

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `kode_promo` varchar(255) NOT NULL,
  `nama_promo` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`kode_promo`, `nama_promo`, `keterangan`) VALUES
('promo-001', 'promo facial care', 'setiap pembelian Facial Care sejumlah 2 pcs akan mendapat potongan harga 3000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `master_barang`
--
ALTER TABLE `master_barang`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualan_header`
--
ALTER TABLE `penjualan_header`
  ADD PRIMARY KEY (`no_transaksi`),
  ADD KEY `penjualan_header_kode_promo_foreign` (`kode_promo`);

--
-- Indexes for table `penjualan_header_detail`
--
ALTER TABLE `penjualan_header_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualan_header_detail_no_transaksi_foreign` (`no_transaksi`),
  ADD KEY `penjualan_header_detail_kode_barang_foreign` (`kode_barang`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`kode_promo`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `penjualan_header_detail`
--
ALTER TABLE `penjualan_header_detail`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penjualan_header`
--
ALTER TABLE `penjualan_header`
  ADD CONSTRAINT `penjualan_header_kode_promo_foreign` FOREIGN KEY (`kode_promo`) REFERENCES `promo` (`kode_promo`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `penjualan_header_detail`
--
ALTER TABLE `penjualan_header_detail`
  ADD CONSTRAINT `penjualan_header_detail_kode_barang_foreign` FOREIGN KEY (`kode_barang`) REFERENCES `master_barang` (`kode_barang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `penjualan_header_detail_no_transaksi_foreign` FOREIGN KEY (`no_transaksi`) REFERENCES `penjualan_header` (`no_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
