-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 08:01 AM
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
-- Database: `db_rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `spesialisasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama`, `spesialisasi`) VALUES
(1, 'dr. Andi Pratama, Sp.A', 'Anak'),
(2, 'dr. Siti Rahma, Sp.OG', 'Kandungan'),
(3, 'dr. Budi Santoso, Sp.B', 'Bedah'),
(4, 'dr. Dian Wijaya, Sp.M', 'Mata'),
(5, 'dr. Eko Nugroho, Sp.PD', 'Penyakit Dalam'),
(6, 'dr. Farida Lestari, Sp.THT', 'THT'),
(7, 'dr. Jatmiko, Sp.JP', 'Jantung'),
(8, 'dr. Hany Handayani', 'Umum');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `no_rm` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text,
  `nohp` varchar(15) DEFAULT NULL,
  `jeniskel` enum('L','P') NOT NULL,
  `jenis_layanan` varchar(50) DEFAULT NULL,
  `tgl_lahir` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`no_rm`, `nama`, `alamat`, `nohp`, `jeniskel`, `jenis_layanan`, `tgl_lahir`) VALUES
('RM-1347', 'Kartika Putri', 'Jl. Flamboyan No. 9', '081900112212', 'P', 'Asuransi', '2011-06-01'),
('RM-2274', 'Rian Hidayat', 'Jl. Garuda No. 32', '087855667705', 'L', 'Umum', '2010-04-07'),
('RM-2900', 'Lukman Hakim', 'Jl. Mangga No. 44', '081255667713', 'L', 'Umum', '2016-09-26'),
('RM-2997', 'Lani Wijaya', 'Jl. Melati No. 15', '081922334404', 'P', 'BPJS', '2019-07-10'),
('RM-3623', 'Hendra Wijaya', 'Jl. Pemuda No. 10', '087799001109', 'L', 'BPJS', '2007-01-31'),
('RM-4827', 'Siti Aminah', 'Jl. Mawar No. 4', '085612345602', 'P', 'Umum', '2005-02-04'),
('RM-4876', 'Fitriani', 'Jl. Anggrek No. 21', '081344556608', 'P', 'Umum', '2018-04-18'),
('RM-6954', 'Indah Permata', 'Jl. Dahlia No. 3', '081223344510', 'P', 'Umum', '2009-04-02'),
('RM-6986', 'Mega Utami', 'Jl. Tanjung No. 25', '085733445514', 'P', 'BPJS', '2008-02-28'),
('RM-7229', 'Dewi Lestari', 'Jl. Kenanga No. 7', '081288990006', 'P', 'BPJS', '2003-11-23'),
('RM-7632', 'Nugroho', 'Jl. Durian No. 11', '081322334415', 'L', 'Umum', '2016-05-06'),
('RM-8182', 'Budi Santoso', 'Jl. Elang No. 12', '081234567801', 'L', 'BPJS', '2025-01-23'),
('RM-8891', 'Eko Prasetyo', 'Jl. Jati No. 50', '085211223307', 'L', 'Asuransi', '2020-11-28'),
('RM-9075', 'Ahmad Fauzi', 'Jl. Merdeka No. 89', '081398765403', 'L', 'Asuransi', '2020-02-08'),
('RM-9522', 'Joko Susilo', 'Jl. Bambu No. 18', '085677889911', 'L', 'BPJS', '2014-06-10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`no_rm`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
