-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2026 at 04:34 AM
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
-- Database: `db_preorder_kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id` int(11) NOT NULL,
  `nama_bahan` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id`, `nama_bahan`, `stok`, `satuan`, `harga_satuan`) VALUES
(3, 'Bebek', 10, 'kg', 35000),
(4, 'Beras', 50, 'kg', 0),
(5, 'Minyak Goreng', 20, 'liter', 0),
(6, 'Ayam Potong', 15, 'kg', 0),
(7, 'Telur Ayam', 100, 'butir', 0),
(8, 'Gula Pasir', 10, 'kg', 0),
(9, 'Garam', 5, 'pcs', 0),
(10, 'Bawang Merah', 3, 'kg', 0),
(11, 'Bawang Putih', 2, 'kg', 0),
(12, 'Cabai Rawit', 5, 'kg', 0),
(13, 'Kecap Manis', 12, 'botol', 0),
(14, 'Saus Sambal', 10, 'botol', 0),
(15, 'Tepung Terigu', 25, 'kg', 0),
(16, 'Mentega', 8, 'pack', 0),
(17, 'Susu Kental Manis', 15, 'kaleng', 0),
(18, 'Teh Celup', 20, 'kotak', 0),
(19, 'Kopi Bubuk', 10, 'bungkus', 0),
(20, 'Mie Instan', 5, 'dus', 0),
(21, 'Tempe', 30, 'papan', 0),
(22, 'Tahu', 50, 'potong', 0),
(23, 'Sayur Bayam', 20, 'ikat', 0);

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama_makanan` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok_bahan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `nama_bahan` varchar(100) DEFAULT NULL,
  `tanggal_pesan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `username`, `nama_bahan`, `tanggal_pesan`) VALUES
(1, 'Sofi', 'Gula Pasir', '2026-01-08 07:48:33'),
(2, 'Sofi', 'Beras', '2026-01-08 07:49:03'),
(3, 'Sofi', 'Bebek', '2026-01-08 07:49:54'),
(4, 'rara', 'Beras', '2026-01-09 02:39:25'),
(5, 'rifki', 'Minyak Goreng', '2026-01-09 02:39:25'),
(6, 'aisyah', 'Telur Ayam', '2026-01-09 02:39:25'),
(7, 'sofi', 'Ayam Potong', '2026-01-09 02:39:25'),
(8, 'rara', 'Garam', '2026-01-09 03:10:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin_kantin', '$2y$10$.rapRcyGdpPd7yNG3OR.ROqW48KccJMTgnYoIy3AAl1HGKv3kpLPS', 'admin'),
(2, 'Sofi', '$2y$10$GmsSWDoM3fzahKEUzgfQ.eW0AWrAw1ai0lz/qbvwgJw/nLK2an.lq', 'mahasiswa'),
(3, 'rara', '123', 'mahasiswa'),
(4, 'rifki', '123', 'mahasiswa'),
(5, 'aisyah', '123', 'mahasiswa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
