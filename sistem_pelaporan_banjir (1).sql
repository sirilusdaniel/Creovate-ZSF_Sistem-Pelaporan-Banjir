-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 09:54 AM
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
-- Database: `sistem_pelaporan_banjir`
--

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id_faq` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `jawaban` text NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id_faq`, `pertanyaan`, `jawaban`, `dibuat_pada`) VALUES
(1, 'Bagaimana cara melapor banjir?', 'Klik menu Lapor, isi detail, unggah foto jika ada, lalu kirim.', '2025-06-01 05:00:00'),
(2, 'Siapa yang dapat melihat laporan saya?', 'Laporan dapat dilihat oleh admin dan pemerintah setempat.', '2025-06-01 05:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `informasi`
--

CREATE TABLE `informasi` (
  `id_informasi` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `path_foto` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `informasi`
--

INSERT INTO `informasi` (`id_informasi`, `id_pengguna`, `judul`, `konten`, `path_foto`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 10, 'Cara Cegah Banjir Ringan', 'Bersihkan saluran dan lakukan reboisasi ringan di lingkungan.', NULL, '2025-06-05 01:00:00', '2025-11-08 15:14:39'),
(2, 10, 'Peringatan Hujan Lebat Bandung Timur', 'BMKG memprediksi hujan lebat dalam 48 jam ke depan. Mohon warga waspada terhadap potensi banjir di daerah rendah.', NULL, '2025-06-09 01:10:00', '2025-11-08 15:14:39');

--
-- Triggers `informasi`
--
DELIMITER $$
CREATE TRIGGER `informasi_before_insert` BEFORE INSERT ON `informasi` FOR EACH ROW BEGIN
  DECLARE v_peran VARCHAR(20);
  SELECT peran INTO v_peran FROM pengguna WHERE id_pengguna = NEW.id_pengguna;
  IF v_peran IS NULL OR v_peran != 'pemerintah' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hanya pengguna dengan peran pemerintah yang boleh membuat informasi';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id_komentar` int(11) NOT NULL,
  `id_informasi` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `konten` text NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`id_komentar`, `id_informasi`, `id_pengguna`, `konten`, `dibuat_pada`) VALUES
(1, 1, 20, 'Terima kasih informasinya, sangat membantu.', '2025-06-05 02:00:00'),
(2, 2, 21, 'Kapan operasi dimulai? Saya ingin bergabung.', '2025-06-06 03:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `deskripsi` text NOT NULL,
  `path_foto` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','ditanggapi','fiktif','valid') DEFAULT 'menunggu',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `id_pengguna`, `judul`, `latitude`, `longitude`, `deskripsi`, `path_foto`, `status`, `dibuat_pada`, `diperbarui_pada`) VALUES
(100, 20, 'Banjir di Jl. Pendidikan Cibiru', -6.88500000, 107.73200000, 'Air meluap sampai selutut di depan SD.', NULL, 'menunggu', '2025-06-06 23:30:00', '2025-11-08 15:14:39'),
(101, 21, 'Saluran Tersumbat di Kiaracondong', -6.91400000, 107.60700000, 'Saluran tersumbat akibat sampah plastik.', 'report_21_1620000000.jpg', 'ditanggapi', '2025-06-07 00:45:00', '2025-11-08 15:14:39'),
(102, 20, 'Genangan di Perum Bumi Asri', -6.94842790, 107.71321230, 'Genangan menutup jalan, tinggi mata kaki.', NULL, 'fiktif', '2025-06-07 01:15:00', '2025-11-08 15:14:39'),
(103, 21, 'Jalan Tergenang Dekat Stasiun', -6.90000000, 107.61600000, 'Jalan tergenang setelah hujan lebat.', NULL, 'valid', '2025-06-08 02:00:00', '2025-11-08 15:14:39'),
(104, 20, 'Banjir di Jl. Sukahaji', -6.89012000, 107.59823000, 'Air naik sampai betis setelah hujan deras.', NULL, 'menunggu', '2025-06-09 07:20:00', '2025-11-08 15:14:39'),
(105, 21, 'Selokan Penuh Sampah di Buah Batu', -6.95002300, 107.62810000, 'Selokan dipenuhi sampah dan air tidak mengalir.', NULL, 'ditanggapi', '2025-06-09 09:45:00', '2025-11-08 15:14:39'),
(106, 20, 'Air Menggenang di Antapani', -6.91223000, 107.66223000, 'Genangan cukup tinggi dan mengganggu arus lalu lintas.', NULL, 'valid', '2025-06-10 01:20:00', '2025-11-08 15:14:39'),
(107, 21, 'Diduga Laporan Fiktif di Ledeng', -6.85123000, 107.60488000, 'Tidak ada banjir di lokasi setelah dilakukan pengecekan.', NULL, 'fiktif', '2025-06-10 05:05:00', '2025-11-08 15:14:39');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(50) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `peran` enum('admin','masyarakat','pemerintah') NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `kata_sandi`, `email`, `nama_lengkap`, `peran`, `foto_profil`, `nomor_telepon`, `alamat`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'admin_bandung1', '$2y$12$uMoFvEN9lZSa5VdzEX7Tj.AaO5xb26a.ps5MeGokXJVgmPaGm2oae', 'admin1@laporceair.test', 'Admin Bandung 1', 'admin', NULL, '+628111111111', 'Bandung', '2025-06-01 01:00:00', '2025-11-08 15:14:39'),
(2, 'admin_bandung2', '$2y$12$nYJZQ37gVDnRXqwIS7uL9eJW3/xnqpH7vrb86fNJAGaqf6o8C5/a6', 'admin2@laporceair.test', 'Admin Bandung 2', 'admin', NULL, '+628122222222', 'Bandung', '2025-06-02 02:00:00', '2025-11-08 15:14:39'),
(10, 'pemerintah_bandung', '$2y$10$exampleplaceholderhash00000000000000000000000000000', 'pemerintah@bandung.test', 'Pejabat Bandung', 'pemerintah', NULL, NULL, 'Kantor Pemda Bandung', '2025-06-03 02:30:00', '2025-11-08 15:14:39'),
(20, 'masyarakat1', '$2y$10$anotherplaceholderhash11111111111111111111111111111', 'user1@laporceair.test', 'Warga Bandung 1', 'masyarakat', NULL, '+628199900001', 'Kiaracondong, Bandung', '2025-06-04 03:00:00', '2025-11-08 15:14:39'),
(21, 'masyarakat2', '$2y$10$anotherplaceholderhash22222222222222222222222222222', 'user2@laporceair.test', 'Warga Bandung 2', 'masyarakat', NULL, '+628199900002', 'Cibiru Wetan, Bandung', '2025-06-05 04:00:00', '2025-11-08 15:14:39'),
(22, 'kabupatenbandung', '$2y$10$PxQqM8oXCjeFqIxDH/0Q/u/uzFltDgGQ.nkJkGeP1ZitnXSu28kCO', 'kabupatenbandung@gmail.com', 'kabupatenbandung', 'pemerintah', NULL, '080000000000', 'jl.....', '2025-11-08 15:18:00', '2025-11-08 15:18:00'),
(23, 'testmasyarakat1', '$2y$10$hcWhrKiXJ.W4IcXlEaFizu0fgU/iLdZWVfJNo89zelw0qwG6bNMiS', 'testmasyarakat1@gmail.com', 'testmasyarakat1', 'masyarakat', NULL, NULL, NULL, '2025-11-08 15:54:02', '2025-11-08 15:54:02'),
(24, 'masyarakatini', '$2y$10$YvllA4WkLaKVtBem3Sx47e6X04yRUM4mhD0QYYHTUdu.sqvGdaWma', 'masyarakatini@gmail.com', 'masyarakatini', 'masyarakat', NULL, NULL, NULL, '2025-11-23 08:06:16', '2025-11-23 08:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id_tanggapan` int(11) NOT NULL,
  `id_laporan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `status` enum('ditanggapi','fiktif','valid') NOT NULL,
  `deskripsi` text NOT NULL,
  `path_foto` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan`
--

INSERT INTO `tanggapan` (`id_tanggapan`, `id_laporan`, `id_pengguna`, `status`, `deskripsi`, `path_foto`, `dibuat_pada`) VALUES
(1, 101, 10, 'ditanggapi', 'Sudah dikirim tim kebersihan untuk membersihkan saluran.', NULL, '2025-06-07 02:00:00'),
(2, 102, 1, 'fiktif', 'Laporan dinyatakan tidak valid setelah verifikasi.', NULL, '2025-06-07 03:00:00'),
(3, 103, 2, 'valid', 'Dilakukan pemompaan pada lokasi tersebut.', NULL, '2025-06-08 04:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id_faq`);

--
-- Indexes for table `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id_informasi`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id_komentar`),
  ADD KEY `id_informasi` (`id_informasi`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `nama_pengguna` (`nama_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id_tanggapan`),
  ADD KEY `id_laporan` (`id_laporan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id_faq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id_informasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id_tanggapan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `informasi`
--
ALTER TABLE `informasi`
  ADD CONSTRAINT `informasi_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`id_informasi`) REFERENCES `informasi` (`id_informasi`) ON DELETE CASCADE,
  ADD CONSTRAINT `komentar_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD CONSTRAINT `tanggapan_ibfk_1` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id_laporan`) ON DELETE CASCADE,
  ADD CONSTRAINT `tanggapan_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
