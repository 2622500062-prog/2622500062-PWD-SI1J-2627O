-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 05:08 AM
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
-- Database: `db_pwd_2622500062`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak_ 2622500062`
--

CREATE TABLE `tbl_kontak_ 2622500062` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_kontak_ 2622500062`
--

INSERT INTO `tbl_kontak_ 2622500062` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'hellen', '2622500062@mahasiswa.atmaluhur.ac.id', 1, '2026-11-17', 'mengingatkan', 'HTML', 'SI', 'jangan lupa istirahat'),
(2, 'hellen', '2622500062@mahasiswa.atmaluhur.ac.id', 1, '2025-11-17', 'perintah', 'script.js', 'SI', 'jangan lupa makan');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak_2622500062`
--

CREATE TABLE `tbl_kontak_2622500062` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis_pesan` varchar(50) DEFAULT NULL,
  `minat` varchar(255) DEFAULT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `pesan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_kontak_2622500062`
--

INSERT INTO `tbl_kontak_2622500062` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'Data Tes Edit 14', 'tes@gmail.com', '3', '2026-12-18', 'Pertanyaan', 'Web', 'Sistem Informasi', 'Ini data tes buat Edit 2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_kontak_2622500062`
--
ALTER TABLE `tbl_kontak_2622500062`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kontak_2622500062`
--
ALTER TABLE `tbl_kontak_2622500062`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
