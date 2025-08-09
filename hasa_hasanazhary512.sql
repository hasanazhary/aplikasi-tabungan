-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 09, 2025 at 04:01 AM
-- Server version: 10.3.39-MariaDB-0ubuntu0.20.04.2
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hasa_hasanazhary512`
--

-- --------------------------------------------------------

--
-- Table structure for table `list_produk`
--

CREATE TABLE `list_produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `list_produk`
--

INSERT INTO `list_produk` (`id`, `nama_produk`, `keterangan`) VALUES
(1, 'Aplikasi Toko Online', 'Platform untuk menjual produk secara digital.'),
(2, 'Aplikasi Kasir', 'Sistem untuk memudahkan proses transaksi di toko atau warung.'),
(3, 'Aplikasi Absensi Digital', 'Mempermudah pencatatan kehadiran karyawan atau siswa.'),
(4, 'Sistem Booking', 'Aplikasi untuk reservasi layanan, seperti salon, restoran, atau penginapan.'),
(5, 'Katalog Produk', 'Aplikasi untuk menampilkan daftar produk dengan detail dan gambar.'),
(6, 'Aplikasi Edukasi', 'Platform untuk menawarkan kursus atau materi pembelajaran.'),
(7, 'Aplikasi Kesehatan', 'Untuk manajemen data kesehatan dan booking konsultasi.'),
(8, 'Aplikasi Event', 'Memfasilitasi pendaftaran dan informasi acara.');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `program_studi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`, `kelas`, `email`, `program_studi`) VALUES
('010101010111', 'HASAN', '23TI B1', 'zoziaoi123@gmail.com', 'Teknik Informatika'),
('01010101111112', 'AZHARY', '23TI B1', 'hasanazhary5758@gmail.com', 'Teknik Informatika'),
('19282929', 'hasannnnn', '23b', 'hasan@gmail', 'teknik'),
('230103225', 'HASAN AZHARY', '23TI B1', 'hasanazhary512@gmail.com', 'Teknik Informatika');

-- --------------------------------------------------------

--
-- Table structure for table `otp`
--

CREATE TABLE `otp` (
  `id` int(11) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `code` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `otp`
--

INSERT INTO `otp` (`id`, `phone`, `code`, `created_at`) VALUES
(1, '6285746010423', '669509', '2025-07-18 14:38:22'),
(2, '6285746010423', '743688', '2025-07-18 14:48:18'),
(3, '6285746010423', '975835', '2025-07-18 14:51:57'),
(4, '6285746010423', '807301', '2025-07-18 14:52:30'),
(5, '6285746010423', '398538', '2025-07-18 14:54:25'),
(6, '6285746010423', '176646', '2025-07-18 14:56:42'),
(7, '6285746010423', '219493', '2025-07-18 14:58:31'),
(8, '6285746010423', '103961', '2025-07-18 15:04:39'),
(9, '6285746010423', '521356', '2025-07-18 15:12:25'),
(10, '6285746010423', '537523', '2025-07-19 09:48:47'),
(11, '6285746010423', '766697', '2025-07-19 09:49:08'),
(12, '6285746010423', '152044', '2025-07-19 13:20:49'),
(13, '6285746010423', '888588', '2025-07-19 13:25:26'),
(14, '6285746010423', '368937', '2025-07-19 13:28:43'),
(15, '6285746010423', '177409', '2025-07-19 13:28:47'),
(16, '6285746010423', '549683', '2025-07-19 13:31:40'),
(17, '6285746010423', '371256', '2025-07-19 13:33:43'),
(18, '6285746010423', '830272', '2025-07-19 13:33:58'),
(20, '6285746010423', '497031', '2025-07-22 11:11:49'),
(21, '85337138822', '274595', '2025-07-24 12:12:54'),
(22, '85337138822', '477552', '2025-07-24 12:13:47'),
(23, '085337138822', '583289', '2025-07-24 12:13:58'),
(24, '6285746010423', '137797', '2025-07-24 15:37:06'),
(25, '6285746010423', '488953', '2025-07-24 15:40:50'),
(26, '6285746010423', '208652', '2025-07-24 15:49:29'),
(27, '085337138822', '147379', '2025-07-24 16:28:50');

-- --------------------------------------------------------

--
-- Table structure for table `tabungan`
--

CREATE TABLE `tabungan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jumlah` double NOT NULL,
  `keterangan` text DEFAULT NULL,
  `kategori` enum('Tabungan','Bonus') NOT NULL DEFAULT 'Tabungan',
  `status` enum('Lunas','Belum Lunas') DEFAULT 'Lunas',
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tabungan`
--

INSERT INTO `tabungan` (`id`, `nama`, `jumlah`, `keterangan`, `kategori`, `status`, `tanggal`) VALUES
(1, 'hasan', 100000, 'nabung', 'Tabungan', 'Lunas', '2025-07-06'),
(2, 'coba', 10000, 'nabung', 'Tabungan', 'Lunas', '2025-07-06'),
(3, 'azhary', 100000, 'nabung', 'Tabungan', 'Lunas', '2025-07-06'),
(9, 'test', 1000, 'nabung 1', 'Tabungan', 'Lunas', '2025-07-19'),
(10, 'cina', 1000, 'tabungan akhir zaman', 'Tabungan', 'Lunas', '2025-07-22');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nohp` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `nohp`, `password`) VALUES
(1, 'admin', '6285746010423', '$2y$10$l35V9EkH3oGL9XSyt.FYpuhR1r0hxNg/9nS8Igg3LdlaQ7t4KxOmu'),
(2, 'hasan', '6285746010423', 'hasan'),
(3, 'cina', '62182818123', '$2y$10$/LcJBssMHLbZOAy87EUiDO.JhVEJ7bUD5mBdHE9z2mGMoGi4zCkN6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `list_produk`
--
ALTER TABLE `list_produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `otp`
--
ALTER TABLE `otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tabungan`
--
ALTER TABLE `tabungan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `list_produk`
--
ALTER TABLE `list_produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `otp`
--
ALTER TABLE `otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tabungan`
--
ALTER TABLE `tabungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
