-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 10, 2026 at 08:47 AM
-- Server version: 5.7.33
-- PHP Version: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_simlak`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(15) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `level` enum('admin','karyawan') DEFAULT 'karyawan'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama`, `foto`, `level`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator', 'user_programmer_tangguh.png', 'admin'),
(41, 'teknisi1', '491b4c7ab9757487389b0fbea6a1d2ea', 'Teknisi 01', 'avatar.jpg', 'karyawan'),
(42, 'teknisi2', '3a4bd8b8554827fe98db41e5ac1950b6', 'Teknisi 02', NULL, 'karyawan'),
(43, 'teknisi3', '4dc2645f60bd19ac6a922581439740db', 'Teknisi 03', NULL, 'karyawan'),
(44, 'teknisi4', 'dbbb87bc0a9addd7a474f624f5b0eae8', 'Teknisi 04', NULL, 'karyawan'),
(45, 'teknisi5', '8d211fba7e5c0155601639c7774d84be', 'Teknisi 05', NULL, 'karyawan'),
(46, 'teknisi6', 'efe45eccab9e209930f27e2b5e316f29', 'Teknisi 06', NULL, 'karyawan'),
(47, 'teknisi7', '92da30755205bd4ab9e51e8d2d4fcbae', 'Teknisi 07', NULL, 'karyawan'),
(48, 'teknisi8', 'bc82468f0f00a32cf3cce252ad031c17', 'Teknisi 08', NULL, 'karyawan'),
(49, 'dimas1', '35a94fa08b88992885257e40526d83ff', 'Dimas', NULL, 'karyawan');

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas`
--

CREATE TABLE `aktivitas` (
  `id` int(11) NOT NULL,
  `teknisi` varchar(255) NOT NULL,
  `bidang` varchar(255) NOT NULL,
  `tugas` varchar(255) NOT NULL,
  `pelanggan` varchar(255) NOT NULL,
  `no_kontak` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `tim_teknisi` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas_teknisi`
--

CREATE TABLE `aktivitas_teknisi` (
  `id` int(11) NOT NULL,
  `id_penugasan` int(11) NOT NULL,
  `id_teknisi` int(11) NOT NULL,
  `kegiatan` text,
  `tanggal_pengerjaan` date DEFAULT NULL,
  `dokumentasi` text,
  `status` enum('belum diproses','sedang diproses','ditangguhkan','selesai') NOT NULL,
  `catatan` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `aktivitas_teknisi`
--

INSERT INTO `aktivitas_teknisi` (`id`, `id_penugasan`, `id_teknisi`, `kegiatan`, `tanggal_pengerjaan`, `dokumentasi`, `status`, `catatan`) VALUES
(3, 1, 1, 'kegiatan 01', '2025-09-03', 'dokumentasi_68b7c4446961b0.57330555.jpg', 'ditangguhkan', 'catatan'),
(4, 9, 8, 'Kegiatan galian', '2025-09-04', 'dokumentasi_68b937601bb1a2.74925724.jpg', 'selesai', 'catatan ok'),
(5, 1, 1, 'Kegiatan galian', '2025-09-06', '', 'belum diproses', 'catatan 2'),
(6, 1, 1, 'Test kegiatan', '2025-09-11', '', 'belum diproses', 'test catatan'),
(7, 1, 1, 'penugasan baru disnis', '2025-09-11', '', 'belum diproses', 'catatan baru'),
(8, 10, 1, 'penugasan baru disnis', '2025-09-11', '', 'belum diproses', 'catatan ok 2');

-- --------------------------------------------------------

--
-- Table structure for table `instalasi`
--

CREATE TABLE `instalasi` (
  `id` int(11) NOT NULL,
  `jadwal_instalasi` date NOT NULL,
  `persiapan_area` text NOT NULL,
  `pondasi` tinyint(4) NOT NULL,
  `perakitan` tinyint(4) NOT NULL,
  `pemasangan_tali` tinyint(4) NOT NULL,
  `pengecekan_ketahanan` tinyint(4) NOT NULL,
  `finishing` text NOT NULL,
  `kendala` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `kota`
--

CREATE TABLE `kota` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kota`
--

INSERT INTO `kota` (`id`, `nama`) VALUES
(1, 'Medan'),
(2, 'Aceh');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(255) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `telp` varchar(255) DEFAULT NULL,
  `id_kota` int(11) DEFAULT NULL,
  `id_kelamin` int(1) DEFAULT NULL,
  `id_posisi` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `no_kontak` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `no_kontak`, `alamat`, `tanggal`, `deskripsi`) VALUES
(1, 'Pelanggan 01', '0821000000', 'Jl. Gatot Subroto', '2025-08-22', 'Deskripsi : \r\nProyek Tower 01'),
(2, 'Pelanggan 02', '0821000000', 'Jl. Gatot Subroto', '2025-08-28', 'Proyek Tower 2'),
(3, 'Pelanggan 03', '0821000000', 'Jl. Gatot Subroto', '2025-08-30', 'Proyek Tower 3'),
(4, 'pt a', '081', 'jl.medan', '2025-09-26', 'kerja'),
(5, 'ptb', '1412', 'fdv', '2025-09-02', 'sss');

-- --------------------------------------------------------

--
-- Table structure for table `posisi`
--

CREATE TABLE `posisi` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `posisi`
--

INSERT INTO `posisi` (`id`, `nama`) VALUES
(1, 'IT'),
(2, 'HRD');

-- --------------------------------------------------------

--
-- Table structure for table `teknisi`
--

CREATE TABLE `teknisi` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(20) NOT NULL,
  `bidang` varchar(255) NOT NULL,
  `tugas` varchar(255) NOT NULL,
  `id_tim` int(20) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `agama` varchar(20) NOT NULL,
  `jenis_kelamin` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teknisi`
--

INSERT INTO `teknisi` (`id`, `nama`, `username`, `password`, `bidang`, `tugas`, `id_tim`, `no_hp`, `alamat`, `agama`, `jenis_kelamin`) VALUES
(1, 'Teknisi 01', 'teknisi1', 'teknisi1', 'Bidang 01', 'Tugas 001', 0, '082165666667', 'jl.ABCD', 'Islam', 'Laki-laki'),
(2, 'Teknisi 02', 'teknisi2', 'teknisi2', 'Bidang 01', 'Tugas 002', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(3, 'Teknisi 03', 'teknisi3', 'teknisi3', 'Bidang 01', 'Tugas 003', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(4, 'Teknisi 04', 'teknisi4', 'teknisi4', 'Bidang 01', 'Tugas 004', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(5, 'Teknisi 05', 'teknisi5', 'teknisi5', 'Bidang 01', 'Tugas 005', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(6, 'Teknisi 06', 'teknisi6', 'teknisi6', 'Bidang 01', 'Tugas 006', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(7, 'Teknisi 07', 'teknisi7', 'teknisi7', 'Bidang 01', 'Tugas 007', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(8, 'Teknisi 08', 'teknisi8', 'teknisi8', 'Bidang 01', 'Tugas 008', 0, '082165666667', 'Jl.Gatoto Subroto', 'Islam', 'Laki-laki'),
(9, 'Dimas', 'dimas1', 'dimas12', 'perbaikan', 'sambung kabel', 0, '082165666667', 'Jl. Gatot Subroto', 'Islam', 'Laki-laki');

-- --------------------------------------------------------

--
-- Table structure for table `tim_pelanggan`
--

CREATE TABLE `tim_pelanggan` (
  `id` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_tim` int(11) NOT NULL,
  `deskripsi_penugasan` text NOT NULL,
  `status` enum('belum diproses','sedang diproses','ditangguhkan','selesai') NOT NULL DEFAULT 'belum diproses',
  `id_teknisi` int(11) NOT NULL,
  `aktivitas` text,
  `dokumentasi` text,
  `tanggal_penugasan` date DEFAULT NULL,
  `tanggal_pengerjaan` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tim_pelanggan`
--

INSERT INTO `tim_pelanggan` (`id`, `id_pelanggan`, `id_tim`, `deskripsi_penugasan`, `status`, `id_teknisi`, `aktivitas`, `dokumentasi`, `tanggal_penugasan`, `tanggal_pengerjaan`, `tanggal_selesai`) VALUES
(1, 1, 1, 'Pekerjaan Pondasi Di Tower 01', 'selesai', 1, NULL, NULL, '2025-08-30', NULL, NULL),
(2, 2, 1, 'Pekerjaan Pondasi Di Tower 02', 'belum diproses', 1, NULL, NULL, '2025-08-30', NULL, NULL),
(7, 5, 9, 'onn', 'belum diproses', 1, NULL, NULL, '2025-09-03', NULL, NULL),
(8, 5, 9, '-k', 'belum diproses', 9, NULL, NULL, '2025-09-03', NULL, NULL),
(9, 1, 2, 'Persiapkan semua material', 'sedang diproses', 8, NULL, NULL, '2025-09-04', NULL, NULL),
(10, 1, 1, 'Penugasan baru', 'ditangguhkan', 1, NULL, NULL, '2025-09-11', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tim_teknisi`
--

CREATE TABLE `tim_teknisi` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tim_teknisi`
--

INSERT INTO `tim_teknisi` (`id`, `nama`, `id_pelanggan`, `created_at`, `updated_at`) VALUES
(1, 'Tim Pekerjaan Sipil', NULL, '2025-08-20 15:08:11', '2025-08-20 17:18:23'),
(2, 'Tim Pekerjaan Galian Pondasi', NULL, '2025-08-20 15:08:11', '2025-08-20 17:22:57'),
(3, 'Tim Pekerjaan Instalasi Tower', NULL, '2025-08-20 15:08:11', '2025-08-20 17:23:17'),
(4, 'Tim Pekerjaan Penarikan Kabel', NULL, '2025-08-20 15:08:11', '2025-08-20 17:23:44'),
(5, 'Tim Keamanan dan Sosial', NULL, '2025-08-20 15:08:11', '2025-08-20 17:24:17'),
(6, 'Tim Transporasi & Pengangkutan', NULL, '2025-08-20 15:08:11', '2025-08-20 17:24:44'),
(7, 'Tim Administrasi Lapangan', NULL, '2025-08-20 15:08:11', '2025-08-20 17:25:01'),
(8, 'Tim Cadangan', NULL, '2025-08-20 16:37:39', '2025-08-20 17:25:17'),
(9, 'TIM A', NULL, '2025-09-02 12:47:10', '2025-09-02 12:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `tim_teknisi_anggota`
--

CREATE TABLE `tim_teknisi_anggota` (
  `id` int(11) NOT NULL,
  `tim_id` int(11) NOT NULL,
  `teknisi_id` int(11) NOT NULL,
  `urutan` int(11) DEFAULT NULL,
  `is_ketua` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tim_teknisi_anggota`
--

INSERT INTO `tim_teknisi_anggota` (`id`, `tim_id`, `teknisi_id`, `urutan`, `is_ketua`, `created_at`) VALUES
(84, 1, 1, 0, 0, '2025-08-20 17:18:23'),
(85, 1, 2, 1, 1, '2025-08-20 17:18:23'),
(86, 1, 3, 2, 0, '2025-08-20 17:18:23'),
(87, 1, 4, 3, 0, '2025-08-20 17:18:23'),
(88, 1, 5, 4, 0, '2025-08-20 17:18:23'),
(89, 2, 1, 0, 0, '2025-08-20 17:22:57'),
(90, 2, 2, 1, 1, '2025-08-20 17:22:57'),
(91, 2, 3, 2, 0, '2025-08-20 17:22:57'),
(92, 2, 4, 3, 0, '2025-08-20 17:22:57'),
(93, 2, 5, 4, 0, '2025-08-20 17:22:57'),
(94, 2, 6, 5, 0, '2025-08-20 17:22:57'),
(95, 2, 8, 6, 0, '2025-08-20 17:22:57'),
(96, 3, 1, 0, 0, '2025-08-20 17:23:17'),
(97, 3, 2, 1, 1, '2025-08-20 17:23:17'),
(98, 3, 3, 2, 0, '2025-08-20 17:23:17'),
(99, 3, 4, 3, 0, '2025-08-20 17:23:17'),
(100, 3, 5, 4, 0, '2025-08-20 17:23:17'),
(101, 3, 6, 5, 0, '2025-08-20 17:23:17'),
(102, 3, 7, 6, 0, '2025-08-20 17:23:17'),
(103, 3, 8, 7, 0, '2025-08-20 17:23:17'),
(104, 4, 1, 0, 0, '2025-08-20 17:23:44'),
(105, 4, 2, 1, 1, '2025-08-20 17:23:44'),
(106, 4, 3, 2, 0, '2025-08-20 17:23:44'),
(107, 4, 4, 3, 0, '2025-08-20 17:23:44'),
(108, 4, 5, 4, 0, '2025-08-20 17:23:44'),
(109, 4, 6, 5, 0, '2025-08-20 17:23:44'),
(110, 4, 7, 6, 0, '2025-08-20 17:23:44'),
(111, 4, 8, 7, 0, '2025-08-20 17:23:44'),
(112, 5, 1, 0, 0, '2025-08-20 17:24:17'),
(113, 5, 2, 1, 1, '2025-08-20 17:24:17'),
(114, 5, 3, 2, 0, '2025-08-20 17:24:17'),
(115, 6, 2, 0, 0, '2025-08-20 17:24:44'),
(117, 8, 1, 0, 0, '2025-08-20 17:25:17'),
(118, 8, 2, 1, 1, '2025-08-20 17:25:17'),
(119, 7, 1, 0, 0, '2025-08-29 09:33:13'),
(120, 7, 2, 1, 1, '2025-08-29 09:33:13'),
(122, 9, 1, 0, 0, '2025-09-03 04:15:22'),
(123, 9, 9, 1, 1, '2025-09-03 04:15:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aktivitas`
--
ALTER TABLE `aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aktivitas_teknisi`
--
ALTER TABLE `aktivitas_teknisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `instalasi`
--
ALTER TABLE `instalasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kota`
--
ALTER TABLE `kota`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posisi`
--
ALTER TABLE `posisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teknisi`
--
ALTER TABLE `teknisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tim_pelanggan`
--
ALTER TABLE `tim_pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tim_teknisi`
--
ALTER TABLE `tim_teknisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tim_teknisi_anggota`
--
ALTER TABLE `tim_teknisi_anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_tim_teknisi` (`tim_id`,`teknisi_id`),
  ADD KEY `teknisi_id` (`teknisi_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `aktivitas`
--
ALTER TABLE `aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `aktivitas_teknisi`
--
ALTER TABLE `aktivitas_teknisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `instalasi`
--
ALTER TABLE `instalasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kota`
--
ALTER TABLE `kota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `posisi`
--
ALTER TABLE `posisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teknisi`
--
ALTER TABLE `teknisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tim_pelanggan`
--
ALTER TABLE `tim_pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tim_teknisi`
--
ALTER TABLE `tim_teknisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tim_teknisi_anggota`
--
ALTER TABLE `tim_teknisi_anggota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tim_teknisi_anggota`
--
ALTER TABLE `tim_teknisi_anggota`
  ADD CONSTRAINT `tim_teknisi_anggota_ibfk_1` FOREIGN KEY (`tim_id`) REFERENCES `tim_teknisi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tim_teknisi_anggota_ibfk_2` FOREIGN KEY (`teknisi_id`) REFERENCES `teknisi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
