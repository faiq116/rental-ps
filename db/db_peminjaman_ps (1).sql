-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 03, 2026 at 11:49 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_peminjaman_ps`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `harga_per_jam` int DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `deskripsi`, `harga_per_jam`, `stok`, `foto`, `video`, `created_at`) VALUES
(23, 'PS 1', 'PlayStation 1 klasik', 3000, 24, '1772501992_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(24, 'PS 2', 'PlayStation 2 populer', 4000, 24, '1772502004_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(25, 'PS 3', 'PlayStation 3 HD', 5000, 24, '1772502015_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(26, 'PS 4', 'PlayStation 4 gaming modern', 7000, 25, '1772502032_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(27, 'PS 5', 'PlayStation 5 terbaru', 10000, 25, '1772502113_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(28, 'Joystick PS 1', 'Controller PS1 original', 2000, 25, '1772502104_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(29, 'Joystick PS 2', 'Controller PS2 original', 2500, 24, '1772502092_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(30, 'Joystick PS 3', 'Controller PS3 wireless', 3000, 24, '1772502082_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(31, 'Joystick PS 4', 'DualShock PS4', 4000, 25, '1772502072_ps_1.jpg', NULL, '2026-03-02 07:00:38'),
(32, 'Joystick PS 5', 'DualSense PS5', 5000, 25, '1772502046_ps_1.jpg', NULL, '2026-03-02 07:00:38');

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id_detail` int NOT NULL,
  `id_peminjaman` int DEFAULT NULL,
  `id_barang` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `harga_per_jam` int DEFAULT NULL,
  `subtotal` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_barang` int DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `jam_pinjam` time DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `jam_kembali` time DEFAULT NULL,
  `durasi_jam` int DEFAULT NULL,
  `total_harga` int DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','batal') DEFAULT 'dipinjam',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `id_barang`, `tanggal_pinjam`, `jam_pinjam`, `tanggal_kembali`, `jam_kembali`, `durasi_jam`, `total_harga`, `status`, `created_at`) VALUES
(1, 3, NULL, '2026-02-11', '08:00:00', NULL, NULL, 2, 8000, 'dikembalikan', '2026-02-11 02:53:21'),
(2, 7, NULL, '2026-02-11', '02:00:00', '2026-02-11', '06:00:00', 4, 4000, 'dikembalikan', '2026-02-11 03:00:46'),
(3, 7, NULL, '2026-02-11', '05:50:14', NULL, NULL, 8, 64000, 'dikembalikan', '2026-02-11 05:50:14'),
(64, 7, NULL, '2026-02-10', '08:00:00', '2026-02-10', '12:00:00', 4, 16000, 'dipinjam', '2026-02-12 01:34:18'),
(65, 8, NULL, '2026-02-10', '09:00:00', '2026-02-10', '11:00:00', 2, 16000, 'dikembalikan', '2026-02-12 01:34:18'),
(66, 9, NULL, '2026-02-11', '10:00:00', '2026-02-11', '13:00:00', 3, 3000, 'dipinjam', '2026-02-12 01:34:18'),
(67, 11, NULL, '2026-02-11', '11:00:00', '2026-02-11', '14:00:00', 3, 6000, 'dipinjam', '2026-02-12 01:34:18'),
(68, 12, NULL, '2026-02-12', '12:00:00', '2026-02-12', '15:00:00', 3, 15000, 'dikembalikan', '2026-02-12 01:34:18'),
(69, 7, NULL, '2026-01-05', '08:00:00', '2026-01-05', '12:00:00', 4, 16000, 'dikembalikan', '2026-02-12 01:44:34'),
(70, 8, NULL, '2026-01-10', '10:00:00', '2026-01-10', '13:00:00', 3, 24000, 'dikembalikan', '2026-02-12 01:44:34'),
(71, 9, NULL, '2026-01-15', '09:00:00', '2026-01-15', '11:00:00', 2, 2000, 'dikembalikan', '2026-02-12 01:44:34'),
(72, 11, NULL, '2026-03-02', '13:00:00', '2026-03-02', '16:00:00', 3, 6000, 'dikembalikan', '2026-02-12 01:44:34'),
(73, 12, NULL, '2026-03-05', '14:00:00', '2026-03-05', '18:00:00', 4, 20000, 'dipinjam', '2026-02-12 01:44:34'),
(74, 13, NULL, '2026-03-08', '08:00:00', '2026-03-08', '12:00:00', 4, 24000, 'dikembalikan', '2026-02-12 01:44:34'),
(75, 14, NULL, '2026-04-01', '09:00:00', '2026-04-01', '11:00:00', 2, 16000, 'dikembalikan', '2026-02-12 01:44:34'),
(76, 15, NULL, '2026-04-10', '10:00:00', '2026-04-10', '15:00:00', 5, 45000, 'dipinjam', '2026-02-12 01:44:34'),
(77, 16, NULL, '2026-04-15', '12:00:00', '2026-04-15', '14:00:00', 2, 4000, 'dikembalikan', '2026-02-12 01:44:34'),
(78, 17, NULL, '2026-05-03', '08:00:00', '2026-05-03', '12:00:00', 4, 12000, 'dikembalikan', '2026-02-12 01:44:34'),
(79, 18, NULL, '2026-05-06', '09:00:00', '2026-05-06', '11:00:00', 2, 14000, 'dikembalikan', '2026-02-12 01:44:34'),
(80, 19, NULL, '2026-05-12', '10:00:00', '2026-05-12', '13:00:00', 3, 27000, 'dipinjam', '2026-02-12 01:44:34'),
(81, 20, NULL, '2026-05-20', '13:00:00', '2026-05-20', '15:00:00', 2, 2000, 'dikembalikan', '2026-02-12 01:44:34'),
(82, 21, NULL, '2026-05-25', '15:00:00', '2026-05-25', '18:00:00', 3, 4500, 'dikembalikan', '2026-02-12 01:44:34'),
(83, 33, NULL, '2026-02-12', '02:03:09', NULL, NULL, 3, 21000, 'dipinjam', '2026-02-12 02:03:09'),
(84, 28, 23, '2026-03-03', '01:39:38', NULL, NULL, 1, 3000, 'dipinjam', '2026-03-03 01:39:38'),
(85, 16, 24, '2026-03-03', '01:42:22', NULL, NULL, 7, 28000, 'dipinjam', '2026-03-03 01:42:22'),
(86, 12, 25, '2026-03-03', '01:42:55', NULL, NULL, 4, 20000, 'dipinjam', '2026-03-03 01:42:55'),
(87, 34, 29, '2026-03-03', '01:43:18', NULL, NULL, 2, 5000, 'dipinjam', '2026-03-03 01:43:18'),
(88, 11, 30, '2026-03-03', '01:43:50', NULL, NULL, 4, 12000, 'dipinjam', '2026-03-03 01:43:50');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id_role` int NOT NULL,
  `nama_role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id_role`, `nama_role`) VALUES
(1, 'admin'),
(2, 'petugas'),
(3, 'peminjam');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `id_role` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `id_role`, `created_at`) VALUES
(1, 'Admin Utama', 'admin1', 'admin123', 1, '2026-02-06 02:47:49'),
(2, 'Petugas Satu', 'petugas1', 'petugas123', 2, '2026-02-06 02:48:05'),
(3, 'Petugas Dua', 'petugas2', 'petugas123', 2, '2026-02-06 02:48:05'),
(4, 'Petugas Tiga', 'petugas3', 'petugas123', 2, '2026-02-06 02:48:05'),
(5, 'Petugas Empat', 'petugas4', 'petugas123', 2, '2026-02-06 02:48:05'),
(6, 'Petugas Lima', 'petugas5', 'petugas123', 2, '2026-02-06 02:48:05'),
(7, 'Peminjam Satu', 'peminjam1', 'peminjam123', 3, '2026-02-06 02:48:15'),
(8, 'Peminjam Dua', 'peminjam2', 'peminjam123', 3, '2026-02-06 02:48:15'),
(9, 'Peminjam Tiga', 'peminjam3', 'peminjam123', 3, '2026-02-06 02:48:15'),
(11, 'Andi Wijaya', 'andi', '123456', 3, '2026-02-12 01:21:28'),
(12, 'Budi Santoso', 'budi', '123456', 3, '2026-02-12 01:21:28'),
(13, 'Rizky Pratama', 'rizky', '123456', 3, '2026-02-12 01:21:28'),
(14, 'Dimas Saputra', 'dimas', '123456', 3, '2026-02-12 01:21:28'),
(15, 'Agus Setiawan', 'agus', '123456', 3, '2026-02-12 01:21:28'),
(16, 'Fajar Hidayat', 'fajar', '123456', 3, '2026-02-12 01:21:28'),
(17, 'Ilham Ramadhan', 'ilham', '123456', 3, '2026-02-12 01:21:28'),
(18, 'Kevin Tan', 'kevin', '123456', 3, '2026-02-12 01:21:28'),
(19, 'Michael Lim', 'michael', '123456', 3, '2026-02-12 01:21:28'),
(20, 'Jonathan Lee', 'jonathan', '123456', 3, '2026-02-12 01:21:28'),
(21, 'Ahmad Fauzi', 'ahmad', '123456', 3, '2026-02-12 01:21:28'),
(22, 'Farhan Maulana', 'farhan', '123456', 3, '2026-02-12 01:21:28'),
(23, 'Reza Kurniawan', 'reza', '123456', 3, '2026-02-12 01:21:28'),
(24, 'Naufal Akbar', 'naufal', '123456', 3, '2026-02-12 01:21:28'),
(25, 'Putra Aditya', 'putra', '123456', 3, '2026-02-12 01:21:28'),
(26, 'Bagas Prakoso', 'bagas', '123456', 3, '2026-02-12 01:21:28'),
(27, 'Hendra Gunawan', 'hendra', '123456', 3, '2026-02-12 01:21:28'),
(28, 'Taufik Hidayat', 'taufik', '123456', 3, '2026-02-12 01:21:28'),
(29, 'Rendi Saputra', 'rendi', '123456', 3, '2026-02-12 01:21:28'),
(30, 'Yoga Pratama', 'yoga', '123456', 3, '2026-02-12 01:21:28'),
(31, 'Wahyu Setiawan', 'wahyu', '123456', 3, '2026-02-12 01:21:28'),
(32, 'Eko Nugroho', 'eko', '123456', 3, '2026-02-12 01:21:28'),
(33, 'Bayu Aji', 'bayu', '123456', 3, '2026-02-12 01:21:28'),
(34, 'Surya Mahendra', 'surya', '123456', 3, '2026-02-12 01:21:28'),
(35, 'Arif Rahman', 'arif', '123456', 3, '2026-02-12 01:21:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_peminjaman` (`id_peminjaman`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `fk_peminjaman_barang` (`id_barang`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`),
  ADD CONSTRAINT `detail_peminjaman_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `fk_peminjaman_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
