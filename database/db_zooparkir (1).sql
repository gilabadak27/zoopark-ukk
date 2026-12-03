-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 02:41 AM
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
-- Database: `db_zooparkir`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(50) DEFAULT NULL,
  `kapasitas` int(5) DEFAULT NULL,
  `terisi` int(5) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`, `keterangan`) VALUES
(1, 'Area Parkir Motor', 100, 0, 'Parkir khusus sepeda motor'),
(2, 'Area Parkir Mobil', 80, 0, 'Parkir khusus mobil pribadi'),
(3, 'Area Parkir Bus', 30, 1, 'Parkir khusus bus wisata dan rombongan.');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `plat_nomor` varchar(15) DEFAULT NULL,
  `jenis_kendaraan` varchar(20) DEFAULT NULL,
  `warna` varchar(20) DEFAULT NULL,
  `pemilik` varchar(100) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `plat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`) VALUES
(1, 'AB1234CD', 'motor', 'Hitam', 'Andi', 2),
(2, 'AB5678EF', 'mobil', 'Putih', 'Budi', 2),
(3, 'AB9012GH', 'lainnya', 'Biru', 'Citra', 2),
(4, 'AB3456IJ', 'motor', 'Merah', 'Doni', 2),
(5, 'AB7890KL', 'mobil', 'Silver', 'Eko', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` varchar(100) DEFAULT NULL,
  `waktu_aktivitas` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(1, 1, 'Admin login ke aplikasi', '2026-11-19 07:00:00'),
(2, 1, 'Menambahkan data tarif parkir', '2026-11-19 07:10:00'),
(3, 1, 'Menambahkan area parkir motor', '2026-11-19 07:20:00'),
(4, 2, 'Petugas login ke aplikasi', '2026-11-19 08:00:00'),
(5, 2, 'Mencatat kendaraan motor masuk', '2026-11-19 08:05:00'),
(6, 2, 'Mencatat transaksi parkir mobil', '2026-11-19 08:30:00'),
(7, 2, 'Mencetak struk parkir', '2026-11-19 11:30:00'),
(8, 3, 'Owner login ke aplikasi', '2026-11-19 12:00:00'),
(9, 3, 'Melihat laporan transaksi parkir', '2026-11-19 12:10:00'),
(10, 3, 'Melihat laporan pendapatan parkir', '2026-11-19 12:20:00'),
(11, 1, 'Login', '2026-12-02 07:07:36'),
(12, 1, 'Reset Lisensi Perangkat', '2026-12-02 07:07:44'),
(13, 1, 'Reset Lisensi Perangkat', '2026-12-02 07:07:51'),
(14, 1, 'Logout', '2026-12-02 07:09:12'),
(15, 1, 'Login', '2026-12-02 07:09:20'),
(16, 1, 'Logout', '2026-12-02 07:19:08'),
(17, 1, 'Login', '2026-12-02 07:20:12'),
(18, 1, 'Logout', '2026-12-02 07:20:21'),
(19, 1, 'Login', '2026-12-02 07:48:16'),
(20, 1, 'Logout', '2026-12-02 09:41:52'),
(21, 1, 'Login', '2026-12-02 09:42:08'),
(22, 1, 'Tambah User', '2026-12-02 09:42:32'),
(23, 1, 'Hapus User', '2026-12-02 09:42:39'),
(24, 1, 'Logout', '2026-12-02 09:45:17'),
(25, 2, 'Login', '2026-12-02 09:45:28'),
(26, 2, 'Pembayaran', '2026-12-02 09:48:28'),
(27, 2, 'Logout', '2026-12-02 10:39:25'),
(28, 1, 'Login', '2026-12-02 11:02:03'),
(29, 1, 'Logout', '2026-12-02 11:02:15'),
(30, 2, 'Login', '2026-12-02 11:02:36'),
(31, 2, 'Logout', '2026-12-02 11:03:07'),
(32, 1, 'Login', '2026-12-02 11:03:13'),
(33, 1, 'Logout', '2026-12-02 11:04:29'),
(34, 1, 'Login', '2026-12-02 11:05:49'),
(35, 1, 'Logout', '2026-12-02 11:05:59'),
(36, 2, 'Login', '2026-12-02 11:06:14'),
(37, 2, 'Logout', '2026-12-02 11:06:24'),
(38, 1, 'Login', '2026-12-02 11:45:00'),
(39, 1, 'Logout', '2026-12-02 11:53:40'),
(40, 1, 'Login', '2026-12-02 13:04:45'),
(41, 1, 'Logout', '2026-12-02 13:08:25'),
(42, 1, 'Login', '2026-12-02 13:10:56'),
(43, 1, 'Logout', '2026-12-02 13:13:32'),
(44, 2, 'Login', '2026-12-02 13:13:45'),
(45, 2, 'Tambah Transaksi', '2026-12-02 13:14:11'),
(46, 2, 'Logout', '2026-12-02 13:14:59'),
(47, 1, 'Login', '2026-12-02 13:15:11'),
(48, 1, 'Edit Pelanggan', '2026-12-02 13:17:00'),
(49, 1, 'Logout', '2026-12-02 13:43:02'),
(50, 3, 'Login', '2026-12-02 14:51:33'),
(51, 3, 'Logout', '2026-12-02 14:53:23'),
(52, 2, 'Login', '2026-12-02 14:53:33'),
(53, 2, 'Mencatat kendaraan masuk', '2026-12-02 14:54:04'),
(54, 2, 'Tambah Transaksi', '2026-12-02 14:54:04'),
(55, 2, 'Mencatat kendaraan keluar', '2026-12-02 14:54:15'),
(56, 2, 'Pembayaran', '2026-12-02 14:54:15'),
(57, 2, 'Logout', '2026-12-02 14:54:53'),
(58, 1, 'Login', '2026-12-02 14:55:04'),
(59, 1, 'Logout', '2026-12-02 15:49:21'),
(60, 2, 'Login', '2026-12-02 15:49:33'),
(61, 2, 'Logout', '2026-12-02 15:49:41'),
(62, 1, 'Login', '2026-12-02 16:07:50'),
(63, 1, 'Edit Area', '2026-12-02 16:08:40'),
(64, 1, 'Edit Area', '2026-12-02 16:08:55'),
(65, 1, 'Edit Area', '2026-12-02 16:09:52');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengaturan`
--

CREATE TABLE `tb_pengaturan` (
  `nama` varchar(50) NOT NULL,
  `nilai` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_pengaturan`
--

INSERT INTO `tb_pengaturan` (`nama`, `nilai`) VALUES
('grace_menit', '180'),
('hwid', '5f4af2062974d6c667f79ad5a91e4608e9b1e207dd75cbae2f5b112a58de2d11');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') DEFAULT NULL,
  `tarif_per_jam` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`) VALUES
(1, 'motor', 3000),
(2, 'mobil', 5000),
(3, 'lainnya', 10000),
(4, '', 5000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) DEFAULT NULL,
  `waktu_masuk` datetime DEFAULT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `id_tarif` int(11) DEFAULT NULL,
  `durasi_jam` int(5) DEFAULT NULL,
  `biaya_total` decimal(10,0) DEFAULT NULL,
  `status` enum('masuk','keluar') DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_parkir`, `id_kendaraan`, `waktu_masuk`, `waktu_keluar`, `id_tarif`, `durasi_jam`, `biaya_total`, `status`, `id_user`, `id_area`) VALUES
(1, 1, '2026-11-19 08:00:00', '2026-11-19 10:00:00', 1, 2, 6000, 'keluar', 2, 1),
(2, 2, '2026-11-19 08:30:00', '2026-11-19 11:30:00', 2, 3, 15000, 'keluar', 2, 2),
(3, 3, '2026-11-19 09:00:00', '2026-11-19 13:00:00', 3, 4, 40000, 'keluar', 2, 3),
(4, 4, '2026-11-19 10:00:00', '2026-11-30 03:54:35', 1, 258, 774000, 'keluar', 2, 1),
(5, 5, '2026-11-19 10:30:00', '2026-12-02 03:48:28', 2, 303, 1515000, 'keluar', 2, 2),
(6, 1, '2026-12-02 07:14:00', NULL, 1, NULL, NULL, 'masuk', 2, 3),
(7, 2, '2026-12-02 08:53:00', '2026-12-02 08:54:15', 2, 1, 5000, 'keluar', 2, 3);

--
-- Triggers `tb_transaksi`
--
DELIMITER $$
CREATE TRIGGER `trg_cek_kapasitas` BEFORE INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    DECLARE v_kapasitas INT;
    DECLARE v_terisi INT;

    IF NEW.status = 'masuk' THEN

        SELECT kapasitas, terisi
        INTO v_kapasitas, v_terisi
        FROM tb_area_parkir
        WHERE id_area = NEW.id_area;

        IF v_terisi >= v_kapasitas THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Area parkir sudah penuh!';
        END IF;

    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_hitung_biaya` BEFORE UPDATE ON `tb_transaksi` FOR EACH ROW BEGIN
    DECLARE v_tarif DECIMAL(10,0);

    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN

        IF NEW.waktu_keluar IS NULL THEN
            SET NEW.waktu_keluar = NOW();
        END IF;

        SET NEW.durasi_jam = GREATEST(
            1,
            CEIL(
                TIMESTAMPDIFF(
                    MINUTE,
                    NEW.waktu_masuk,
                    NEW.waktu_keluar
                ) / 60
            )
        );

        SELECT tarif_per_jam INTO v_tarif
        FROM tb_tarif
        WHERE id_tarif = NEW.id_tarif;

        SET NEW.biaya_total = NEW.durasi_jam * v_tarif;

    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_kendaraan_keluar` AFTER UPDATE ON `tb_transaksi` FOR EACH ROW BEGIN
    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN
        UPDATE tb_area_parkir
        SET terisi = terisi - 1
        WHERE id_area = OLD.id_area
        AND terisi > 0;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_kendaraan_masuk` AFTER INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    IF NEW.status = 'masuk' THEN
        UPDATE tb_area_parkir
        SET terisi = terisi + 1
        WHERE id_area = NEW.id_area;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_kendaraan_keluar` AFTER UPDATE ON `tb_transaksi` FOR EACH ROW BEGIN
    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN
        INSERT INTO tb_log_aktivitas
        (id_user, aktivitas, waktu_aktivitas)
        VALUES
        (NEW.id_user, 'Mencatat kendaraan keluar', NOW());
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_kendaraan_masuk` AFTER INSERT ON `tb_transaksi` FOR EACH ROW BEGIN
    IF NEW.status = 'masuk' THEN
        INSERT INTO tb_log_aktivitas
        (id_user, aktivitas, waktu_aktivitas)
        VALUES
        (NEW.id_user, 'Mencatat kendaraan masuk', NOW());
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` enum('admin','petugas','owner') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES
(1, 'supri', 'pri', '1111', 'admin'),
(2, 'tono suprianto', 'tono', '4321', 'petugas'),
(3, 'Aleksander Dhafa', 'Dhafa', '1234', 'owner');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indexes for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_pengaturan`
--
ALTER TABLE `tb_pengaturan`
  ADD PRIMARY KEY (`nama`);

--
-- Indexes for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_parkir`),
  ADD KEY `id_kendaraan` (`id_kendaraan`),
  ADD KEY `id_tarif` (`id_tarif`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_area` (`id_area`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD CONSTRAINT `tb_kendaraan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`);

--
-- Constraints for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `tb_log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`);

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`),
  ADD CONSTRAINT `tb_transaksi_ibfk_2` FOREIGN KEY (`id_tarif`) REFERENCES `tb_tarif` (`id_tarif`),
  ADD CONSTRAINT `tb_transaksi_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`),
  ADD CONSTRAINT `tb_transaksi_ibfk_4` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
