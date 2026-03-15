-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 03, 2026 at 08:47 AM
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
-- Database: `absensi_ybs`
--

-- --------------------------------------------------------

--
-- Table structure for table `log_absensi`
--

CREATE TABLE `log_absensi` (
  `id_log` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_sekolah` int(11) NOT NULL,
  `id_sesi` int(11) DEFAULT NULL,
  `jenis` enum('ci','co') NOT NULL,
  `waktu` datetime NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `jarak_meter` float NOT NULL,
  `di_dalam_radius` tinyint(1) NOT NULL,
  `validasi_lokasi` enum('otomatis','pending','disetujui','ditolak') NOT NULL DEFAULT 'otomatis',
  `validasi_oleh` int(11) DEFAULT NULL,
  `validasi_pada` datetime DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_absensi`
--

INSERT INTO `log_absensi` (`id_log`, `id_pengguna`, `id_sekolah`, `id_sesi`, `jenis`, `waktu`, `latitude`, `longitude`, `jarak_meter`, `di_dalam_radius`, `validasi_lokasi`, `validasi_oleh`, `validasi_pada`, `user_agent`, `ip_address`, `created_at`) VALUES
(1, 6, 2, NULL, 'ci', '2026-01-22 08:35:34', -6.98545054, 107.75293066, 23.7566, 1, 'otomatis', NULL, NULL, NULL, NULL, '2026-01-22 01:35:34'),
(2, 6, 2, 4, 'co', '2026-01-22 08:38:35', -6.98546397, 107.75293074, 24.7339, 1, 'otomatis', NULL, NULL, NULL, NULL, '2026-01-22 01:38:35'),
(3, 6, 2, 8, 'ci', '2026-02-03 10:55:20', -6.98527000, 107.75276445, 0.000442494, 1, 'otomatis', NULL, NULL, NULL, NULL, '2026-02-03 03:55:20');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_izin`
--

CREATE TABLE `pengajuan_izin` (
  `id_izin` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_sekolah` int(11) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `jenis` enum('izin','sakit') NOT NULL,
  `alasan` text NOT NULL,
  `lampiran_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak') DEFAULT 'pending',
  `ditinjau_oleh` int(11) DEFAULT NULL,
  `ditinjau_pada` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_izin`
--

INSERT INTO `pengajuan_izin` (`id_izin`, `id_pengguna`, `id_sekolah`, `tgl_mulai`, `tgl_selesai`, `jenis`, `alasan`, `lampiran_path`, `status`, `ditinjau_oleh`, `ditinjau_pada`, `created_at`) VALUES
(1, 6, 2, '2026-02-21', '0000-00-00', 'izin', 'badmood', NULL, 'ditolak', 7, '2026-01-22 08:38:16', '2026-01-22 01:36:32');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `id_sekolah` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `peran` enum('super_admin','admin_sekolah','pegawai') NOT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `id_sekolah`, `nama`, `username`, `password_hash`, `peran`, `status_aktif`, `created_at`) VALUES
(1, NULL, 'Super Administrator', 'superadmin', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'super_admin', 1, '2026-01-21 20:41:03'),
(2, 1, 'Admin SMK YBS', 'adminybs', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'admin_sekolah', 1, '2026-01-21 20:41:03'),
(3, 3, 'Dechellya Assyya', 'pegawai1', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'pegawai', 1, '2026-01-21 20:41:03'),
(4, 1, 'Siti Aminah', 'pegawai2', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'pegawai', 1, '2026-01-21 20:41:03'),
(5, 4, 'Rudi Hermawan', 'pegawai3', '$2y$10$IO0RsBwv2eaJk9grWiEsM.sE7hrJdYIapp4kCkTR6tsH72eqZHl.2', 'pegawai', 1, '2026-01-21 20:41:03'),
(6, 2, 'user contoh', 'usercontoh', '$2y$10$GT3.hhVsmEUruALjb764RuuKwRp/ty2.CEt/Yq8Exvs4AEiihZA4C', 'pegawai', 1, '2026-01-22 01:28:59'),
(7, 2, 'admin contoh', 'admincontoh', '$2y$10$tb6RHQK2ZwApuQG6wcZhD.GEcaO8Wz5VYMs.zz4piP1YuoO3LkSOm', 'admin_sekolah', 1, '2026-01-22 01:29:31');

-- --------------------------------------------------------

--
-- Table structure for table `sekolah`
--

CREATE TABLE `sekolah` (
  `id_sekolah` int(11) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `radius_meter` int(11) DEFAULT 100,
  `status_aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sekolah`
--

INSERT INTO `sekolah` (`id_sekolah`, `nama_sekolah`, `alamat`, `latitude`, `longitude`, `radius_meter`, `status_aktif`, `created_at`) VALUES
(1, 'Kober At-Taufik', 'Jl. Panyadap Majalaya, Panyadap, Kec. Solokanjeruk, Kabupaten Bandung, Jawa Barat', -6.98531256, 107.75278667, 200, 1, '2026-01-21 20:41:03'),
(2, 'TK At-Taufik', 'Jl. Panyadap Majalaya, Panyadap, Kec. Solokanjeruk, Kabupaten Bandung, Jawa Barat', -6.98527000, 107.75276445, 100, 1, '2026-01-22 01:25:32'),
(3, 'SD IT AT-Taufik', 'Jl. Panyadap Majalaya, Panyadap, Kec. Solokanjeruk, Kabupaten Bandung, Jawa Barat', -6.98527000, 107.75276445, 100, 1, '2026-02-03 03:34:43'),
(4, 'SMP IT AT-Taufik', 'Jl. Panyadap Majalaya, Panyadap, Kec. Solokanjeruk, Kabupaten Bandung, Jawa Barat', -6.98527000, 107.75276445, 200, 1, '2026-02-03 03:45:53');

-- --------------------------------------------------------

--
-- Table structure for table `sesi_absensi`
--

CREATE TABLE `sesi_absensi` (
  `id_sesi` int(11) NOT NULL,
  `id_sekolah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai_ci` time NOT NULL,
  `jam_selesai_ci` time NOT NULL,
  `jam_mulai_co` time NOT NULL,
  `jam_selesai_co` time NOT NULL,
  `dibuat_oleh` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sesi_absensi`
--

INSERT INTO `sesi_absensi` (`id_sesi`, `id_sekolah`, `tanggal`, `jam_mulai_ci`, `jam_selesai_ci`, `jam_mulai_co`, `jam_selesai_co`, `dibuat_oleh`, `created_at`) VALUES
(1, 1, '2026-01-22', '06:00:00', '10:00:00', '16:00:00', '23:59:00', 2, '2026-01-21 20:41:03'),
(2, 1, '2026-01-22', '08:15:00', '09:15:00', '20:20:00', '21:20:00', 2, '2026-01-22 01:27:18'),
(4, 2, '2026-01-22', '08:30:00', '09:00:00', '08:30:00', '09:00:00', 7, '2026-01-22 01:38:08'),
(5, 2, '2026-02-01', '23:00:00', '23:59:00', '23:15:00', '23:59:00', 7, '2026-02-01 16:17:09'),
(7, 2, '2026-02-02', '09:00:00', '10:00:00', '13:00:00', '14:00:00', 7, '2026-02-02 02:25:36'),
(8, 2, '2026-02-03', '10:00:00', '22:00:00', '13:00:00', '22:00:00', 7, '2026-02-03 03:01:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `log_absensi`
--
ALTER TABLE `log_absensi`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_sekolah` (`id_sekolah`),
  ADD KEY `id_sesi` (`id_sesi`);

--
-- Indexes for table `pengajuan_izin`
--
ALTER TABLE `pengajuan_izin`
  ADD PRIMARY KEY (`id_izin`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_sekolah` (`id_sekolah`),
  ADD KEY `ditinjau_oleh` (`ditinjau_oleh`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_sekolah` (`id_sekolah`);

--
-- Indexes for table `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id_sekolah`);

--
-- Indexes for table `sesi_absensi`
--
ALTER TABLE `sesi_absensi`
  ADD PRIMARY KEY (`id_sesi`),
  ADD KEY `id_sekolah` (`id_sekolah`),
  ADD KEY `dibuat_oleh` (`dibuat_oleh`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `log_absensi`
--
ALTER TABLE `log_absensi`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengajuan_izin`
--
ALTER TABLE `pengajuan_izin`
  MODIFY `id_izin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id_sekolah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sesi_absensi`
--
ALTER TABLE `sesi_absensi`
  MODIFY `id_sesi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `log_absensi`
--
ALTER TABLE `log_absensi`
  ADD CONSTRAINT `log_absensi_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `log_absensi_ibfk_2` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah` (`id_sekolah`) ON DELETE CASCADE,
  ADD CONSTRAINT `log_absensi_ibfk_3` FOREIGN KEY (`id_sesi`) REFERENCES `sesi_absensi` (`id_sesi`) ON DELETE SET NULL;

--
-- Constraints for table `pengajuan_izin`
--
ALTER TABLE `pengajuan_izin`
  ADD CONSTRAINT `pengajuan_izin_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_izin_ibfk_2` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah` (`id_sekolah`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_izin_ibfk_3` FOREIGN KEY (`ditinjau_oleh`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `pengguna_ibfk_1` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah` (`id_sekolah`) ON DELETE CASCADE;

--
-- Constraints for table `sesi_absensi`
--
ALTER TABLE `sesi_absensi`
  ADD CONSTRAINT `sesi_absensi_ibfk_1` FOREIGN KEY (`id_sekolah`) REFERENCES `sekolah` (`id_sekolah`) ON DELETE CASCADE,
  ADD CONSTRAINT `sesi_absensi_ibfk_2` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
