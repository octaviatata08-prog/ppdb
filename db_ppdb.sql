-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 02:37 AM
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
-- Database: `db_ppdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nisn` varchar(10) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `jurusan` varchar(10) NOT NULL,
  `tanggal_daftar` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `nama_lengkap`, `nisn`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `asal_sekolah`, `no_hp`, `jurusan`, `tanggal_daftar`) VALUES
(1, 'GITA OCTAVIA DWI RAHMAWATI', '1234567890', 'Ponorogo', '2005-10-10', 'Perempuan', 'bandung', 'Mts Al-Islam Joresan', '085815408992', 'RPL', '2026-12-05 00:09:39'),
(2, 'Juan Fandy', '1234567899', 'Ponorogo', '2004-10-10', 'Laki-laki', 'MAGUWAN PLOSOKKKK...', 'SmpN 1 Mlarak', '085412635982', 'RPL', '2026-12-05 00:12:35'),
(3, 'Muhammad Ilham', '0213654789', 'Ponorogo', '2005-12-21', 'Laki-laki', 'SAMBIT PLOSOK', 'SmpN 1 Mlarak', '021584511254', 'TKJ', '2026-12-05 00:14:21'),
(4, 'Hayulita', '0231569875', 'PLOSOK', '2025-05-04', 'Perempuan', 'PLOSOK', 'Mts se jadinya', '012563259856', 'TKJ', '2026-12-05 00:31:34'),
(5, 'JUJUUUUU', '0215985478', 'PLOSOK MAGUWAN', '1528-02-15', 'Laki-laki', 'PLOSOKKKKK', 'SmpN 1 Mlarak', '0215632587', 'RPL', '2026-12-05 00:42:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
