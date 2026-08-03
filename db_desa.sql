-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2026 at 08:50 AM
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
-- Database: `db_desa`
--

-- --------------------------------------------------------

--
-- Table structure for table `desa`
--

CREATE TABLE `desa` (
  `id` int(11) NOT NULL,
  `nama_desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `domain` varchar(100) DEFAULT NULL,
  `tanggal_aktif` date DEFAULT NULL,
  `tanggal_kedaluwarsa` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `desa`
--

INSERT INTO `desa` (`id`, `nama_desa`, `kecamatan`, `domain`, `tanggal_aktif`, `tanggal_kedaluwarsa`) VALUES
(2, 'Tugumukti', 'Cisarua', 'tugumukti-cisarua.desa.id', '2025-11-28', '2026-11-28'),
(3, 'Tagog Apu', 'Padalarang', 'tagogapu.desa.id', '2026-07-13', '2026-07-24'),
(4, 'Sadangmekar', 'Cisarua', 'sadangmekar-cisarua,desa.id', '2025-12-08', '2027-04-27'),
(5, 'Rancaseggang', 'Sindangkerta', 'rancaseggang-sindangkerta.desa.id', '2023-09-26', '2026-09-26'),
(6, 'Pasirlangu', 'Cisarua', 'pasirlangu-cisarua.desa.id', '2025-11-27', '2026-11-27'),
(7, 'Pakuhaji', 'Ngamprah', 'pakuhaji-kbb.desa.id', '2022-09-22', '2023-09-22'),
(8, 'Ngamprah', 'Ngamprah', 'ngamprah-bandungbarat.desa.id', '2022-10-13', '2023-10-13'),
(9, 'Mekarsari', 'Ngamprah', 'mekarsari-ngamprah.desa.id', '2025-11-11', '2025-11-11'),
(10, 'Kertawangi', 'Cisarua', 'kertawangi-cisarua.desa.id', '2023-09-27', '2025-09-27'),
(11, 'Karangsari', 'Cipongkor', 'karangsari-cipongkor.desa.id', '2023-09-16', '2025-11-08'),
(12, 'Gadobangkong', 'Ngamprah', 'gadobangkong-ngamprah.desa.id', '2025-12-11', '2026-12-11'),
(13, 'Cipada', 'Cisarua', 'cipada-cisarua.desa.id', '2025-11-27', '2025-11-27'),
(14, 'Cijambu', 'Cipongkor', 'cijambu-cipongkor.desa.id', '2025-11-17', '2026-11-17'),
(15, 'Cibedug', 'Rongga', 'cibedug.desa.id', '2021-10-18', '2022-10-18'),
(16, 'Buninagara', 'Sindangkerta', 'buninagara-sindangkerta.desa.id', '2026-07-13', '2026-07-24'),
(321706, 'desada', 'ddesa', 'desa.desa.id', '2026-07-14', '2026-09-24'),
(23841982, 'tes2', 'tes2', 'tes2.desa.id', '2026-08-03', '2027-08-03'),
(32174918, 'Wangunsari', 'Sindangkerta', 'wangunsari-sindangkerta.desa.id', '2025-11-17', '2026-11-17'),
(32174991, 'tes1', 'tes1', 'tes1.desa.id', '2026-08-03', '2027-08-03');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_desa`
--

CREATE TABLE `pengajuan_desa` (
  `id` varchar(50) NOT NULL,
  `nama_desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `domain` varchar(100) DEFAULT NULL,
  `surat_permohonan` varchar(255) DEFAULT NULL,
  `surat_keputusan` varchar(255) DEFAULT NULL,
  `surat_kuasa` varchar(255) DEFAULT NULL,
  `surat_penunjukan` varchar(255) DEFAULT NULL,
  `tanggal_pengajuan` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','disetujui','ditolak') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_desa`
--

INSERT INTO `pengajuan_desa` (`id`, `nama_desa`, `kecamatan`, `domain`, `surat_permohonan`, `surat_keputusan`, `surat_kuasa`, `surat_penunjukan`, `tanggal_pengajuan`, `status`) VALUES
('23841982', 'tes2', 'tes2', 'tes2.desa.id', '1785737922_Screenshot (12).png', '1785737922_Screenshot (14).png', '1785737922_Screenshot (13).png', '1785737922_Screenshot (15).png', '2026-08-03 06:18:42', 'disetujui'),
('32174991', 'tes1', 'tes1', 'tes1.desa.id', '1785737581_Screenshot (8).png', '1785737581_Screenshot (9).png', '1785737581_Screenshot (9).png', '1785737581_Screenshot (10).png', '2026-08-03 06:13:01', 'disetujui'),
('32174999', 'tes', 'tes', 'testestes', '1785736837_Screenshot (1).png', '1785736837_Screenshot (3).png', '1785736837_Screenshot (2).png', '1785736837_Screenshot (4).png', '2026-08-03 06:00:37', 'disetujui');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat`
--

CREATE TABLE `riwayat` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `aksi` varchar(20) NOT NULL,
  `detail` text NOT NULL,
  `waktu` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `riwayat`
--

INSERT INTO `riwayat` (`id`, `username`, `aksi`, `detail`, `waktu`) VALUES
(1, 'admin', 'EDIT', 'Mengubah data desa: Buninagara', '2026-07-13 12:06:30'),
(2, 'admin', 'TAMBAH', 'Menambahkan desa baru: tes', '2026-07-13 12:30:29'),
(3, 'admin', 'EDIT', 'Mengubah data desa: Sadangmekar', '2026-07-13 12:31:55'),
(4, 'admin', 'EDIT', 'Mengubah data desa: Sadangmekar', '2026-07-13 12:32:18'),
(5, 'admin', 'HAPUS', 'Menghapus data desa: tes', '2026-07-13 12:32:48'),
(6, 'admin', 'TAMBAH', 'Menambahkan desa baru: tes2', '2026-07-13 15:28:27'),
(7, 'admin', 'HAPUS', 'Menghapus data desa: tes2', '2026-07-13 15:28:37'),
(8, 'admin', 'EDIT', 'Mengubah data desa ID lama 1 menjadi ID baru 32174918: Wangunsari', '2026-07-13 15:38:01'),
(9, 'admin', 'TAMBAH', 'Menambahkan desa baru ID 321706: desada', '2026-07-13 22:08:20'),
(10, 'admin', 'HAPUS', 'Menghapus data desa: tes (ID: 32174999)', '2026-08-03 06:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin123', 'admin123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `desa`
--
ALTER TABLE `desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan_desa`
--
ALTER TABLE `pengajuan_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat`
--
ALTER TABLE `riwayat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `desa`
--
ALTER TABLE `desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32175000;

--
-- AUTO_INCREMENT for table `riwayat`
--
ALTER TABLE `riwayat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
