-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 28, 2025 at 02:06 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pajak_disperdagin`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `keterangan`) VALUES
(1, 'Barang', 'Ini merupakan barang\r\n'),
(2, 'Hasil Impor Excel', 'tes\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`setting_key`, `setting_value`) VALUES
('nama_sistem', 'PAJAK'),
('path_logo', 'assets/images/logo_1756125365.png'),
('tarif_ppn', '11');

-- --------------------------------------------------------

--
-- Table structure for table `rekanan`
--

CREATE TABLE `rekanan` (
  `id` int NOT NULL,
  `nama_perusahaan` varchar(150) NOT NULL,
  `npwp` varchar(25) NOT NULL,
  `status_pkp` enum('PKP','Non-PKP') NOT NULL,
  `kontak` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `rekanan`
--

INSERT INTO `rekanan` (`id`, `nama_perusahaan`, `npwp`, `status_pkp`, `kontak`) VALUES
(1, 'WILMAR', '0391031', 'PKP', 'wilmal@gmail.com'),
(2, 'RIKALIZA', '00.000.000.0-000.000', 'PKP', 'Diimpor'),
(3, 'Rekanan Umum (Impor)', '00.000.000.0-000.000', 'PKP', 'Diimpor'),
(4, 'RAFFI UNGGUL CV', '00.000.000.0-000.000', 'PKP', 'Diimpor'),
(5, 'MELDI RENALDO', '00.000.000.0-000.000', 'PKP', 'Diimpor'),
(6, 'MEDIATAMA BINAKREASI', '00.000.000.0-000.000', 'PKP', 'Diimpor'),
(7, 'Enung Nuraeni Santika Catering Sub kegiatan Pemasaran dan Peningkatan Penggunaan Produk Dalam Nengeri di Tingkat kabupaten/Kota', '00.000.000.0-000.000', 'PKP', 'Diimpor');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `rekanan_id` int NOT NULL,
  `kategori_id` int NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `uraian` text NOT NULL,
  `nilai_transaksi` decimal(15,2) NOT NULL,
  `bukti_transaksi` varchar(255) DEFAULT NULL,
  `klasifikasi_pajak` varchar(100) DEFAULT 'Menunggu Klasifikasi',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `rekanan_id`, `kategori_id`, `tanggal_transaksi`, `uraian`, `nilai_transaksi`, `bukti_transaksi`, `klasifikasi_pajak`, `created_at`) VALUES
(69, 2, 2, 2, '2024-01-30', 'PAJAK DAERAH BELANJA MAMIN RAPAT PAMERAN NASIONA; INACRAFT 2024 KEPADA RIKALIZA', 20000.00, NULL, 'Pajak Daerah', '2025-08-25 14:05:51'),
(70, 2, 2, 2, '2024-01-30', 'PPH 23 BELANJA MAMIN RAPAT PAMERAN NASIONA; INACRAFT 2024 KEPADA RIKALIZA', 3600.00, NULL, 'Pajak Daerah', '2025-08-25 14:05:51'),
(71, 2, 3, 2, '2024-02-12', 'PPH 21 BELANJA JASA TENAGA AHLI BULAN JANUARI 2024 AN FAKHRI AMINUDIN S.Stat', 107000.00, NULL, 'PPh 21', '2025-08-25 14:05:51'),
(72, 2, 3, 2, '2024-02-22', 'PPH 23 BELANJA PENYELENGGARAAN ACARA (PENATAAN DAN DEKORASI PAMERAN INCRAFT 2024) KEPADA CV MULTI ANUGRAH', 243243.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(73, 2, 3, 2, '2024-02-22', 'PPN BELANJA PENYELENGGARAAN ACARA (PENATAAN DAN DEKORASI PAMERAN INCRAFT 2024) KEPADA CV MULTI ANUGRAH', 1337838.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(74, 2, 4, 2, '2024-02-22', 'PPH 23 BELANJA CETAK LEAFLET  INCRAFT 2024 KEPADA RAFFI UNGGUL CV', 10450.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(75, 2, 4, 2, '2024-02-22', 'PPN BELANJA CETAK LEAFLET  INCRAFT 2024 KEPADA RAFFI UNGGUL CV', 57477.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(76, 2, 5, 2, '2024-02-22', 'PPH 23 BELANJA SEWA KENDARAAN INACRAFT TAHUN 2024 KEPADA MELDI RENALDO', 37280.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(77, 2, 6, 2, '2024-02-27', 'PPN BELANJA PENYELENGGARAAN ACARA STAND INACRAFT TAHUN 2024 KEPADA MEDIATAMA BINAKREASI', 3815315.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(78, 2, 6, 2, '2024-02-27', 'PPH 23 BELANJA PENYELENGGARAAN ACARA STAND INACRAFT TAHUN 2024 KEPADA MEDIATAMA BINAKREASI', 693694.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(79, 2, 3, 2, '2024-02-29', 'PPN BELANJA SEWA KENDARAAN BULAN JANUARI 2024 KEPADA PT MITRA PINASTHIKA MUSTIKA RENT', 506000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(80, 2, 3, 2, '2024-02-29', 'PPH 23 BELANJA SEWA KENDARAAN BULAN JANUARI 2024 KEPADA PT MITRA PINASTHIKA MUSTIKA RENT', 92000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(81, 2, 3, 2, '2024-03-08', 'PPH 21 Blnja TA Februari 2024 Fakhri Sub Kegiatan   : Koordinasi dan Sinkronisasi Peningkatan Aksesibilitas Barang Kebutuhan Pokok dan Barang Penting di Tingkat Agen dan Pasar Rakyat Berdampak dalam 1 (satu) Kabupaten / Kota', 107000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(82, 2, 7, 2, '2024-03-21', 'PAY MPN 028651350304111 PPH 23 Belanja Makanan dan Minuman Rapat Biasa Kepada Enung Nuraeni Santika Catering Sub kegiatan Pemasaran dan Peningkatan Penggunaan Produk Dalam Nengeri di Tingkat kabupaten/Kota', 8100.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(83, 2, 7, 2, '2024-03-21', 'PAY PEMKAB BANDUNG - PBJT RST  119022403486007 PAJAK DAERAH Belanja Makanan dan Minuman Rapat Biasa Kepada Enung Nuraeni Santika Catering Sub kegiatan Pemasaran dan Peningkatan Penggunaan Produk Dalam Nengeri di Tingkat kabupaten/Kota', 45000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(84, 2, 3, 2, '2024-04-05', '3.30.04.2.01.0002.5.1.02.02.01.0029 PAY MPN 028754558542099 PPH 21 Blnja TA Maret 2024 Fakhri Sub Kegiatan   : Koordinasi dan Sinkronisasi Peningkatan Aksesibilitas Barang Kebutuhan Pokok dan Barang Penting di Tingkat Agen dan Pasar Rakyat Berdampak dalam 1 (satu) Kabupaten / Kota                                              NTPN : E92CB1PL4GTCOO8J                           E-BILLING :  028754558542099', 107000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(85, 2, 3, 2, '2024-04-05', '3.30.04.2.01.0002.5.1.02.02.04.0036 BAYAR PPN MITRA PINASTHIKA MUSTIKA RENTAL Belanja Sewa Kendaraan Bermotor Penumpang  Belanja Sewa Kendaraan Bermotor Penumpang Bulan Januari Tahun 2024 Sub Kegiatan   : Koordinasi dan Sinkronisasi Peningkatan Aksesibilitas Barang Kebutuhan Pokok dan Barang Penting di Tingkat Agen dan Pasar Rakyat Berdampak dalam 1 (satu) Kabupaten / Kota                                               NTPN :  F6B420T7KMBIKL3C                          E-BILLING :  028754577708140', 1012000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(86, 2, 3, 2, '2024-04-05', '3.30.04.2.01.0002.5.1.02.02.04.0036 BAYAR PPh 23 MITRA PINASTHIKA MUSTIKA RENTAL Belanja Sewa Kendaraan Bermotor Penumpang  Belanja Sewa Kendaraan Bermotor Penumpang Bulan Januari Tahun 2024 Sub Kegiatan   : Koordinasi dan Sinkronisasi Peningkatan Aksesibilitas Barang Kebutuhan Pokok dan Barang Penting di Tingkat Agen dan Pasar Rakyat Berdampak dalam 1 (satu) Kabupaten / Kota                                               NTPN :   240E77463GCA8EVN                          E-BILLING :   028754578521079', 184000.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(87, 2, 3, 2, '2024-04-19', '3.30.05.2.01.0003.5.1.02.02.01.0047  BAYAR PPN Beban Belanja Jasa Penyelenggaraan Acara Penataan dan Dekorasi Pameran   TRF KE SUMBER REJEKI C NOREK  0085830317001 DEKORBNDGEXPO24\n PMRNLOKAL DAGLU Belanja Jasa Penyelenggaraan Acara Penataan dan Dekorasi Pameran Sub Kegiatan Pameran Dagang Lokal                                                                                         NTPN :  046862M2KCCK8O8A                                                                       E-BILLING :  028755526476042', 1337838.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(88, 2, 3, 2, '2024-04-19', '3.30.05.2.01.0003.5.1.02.02.01.0047  BAYAR PPN Beban Belanja Jasa Penyelenggaraan Acara Penataan dan Dekorasi Pameran   TRF KE SUMBER REJEKI C NOREK  0085830317001 DEKORBNDGEXPO24\n PMRNLOKAL DAGLU Belanja Jasa Penyelenggaraan Acara Penataan dan Dekorasi Pameran Sub Kegiatan Pameran Dagang Lokal                                                                                         NTPN : 59D471PL4HQ82IVH                                                                       E-BILLING :  028755526700017', 243243.00, NULL, 'Butuh Pengecekan Manual', '2025-08-25 14:05:51'),
(89, 2, 3, 2, '2024-04-19', '3.30.07.2.01.01.5.1.02.02.01.0047  BAYAR PAJAK DAERAH ENUNG NURAENI NOREK 1300010283300 Belanja Mamin Rapat (Pameran INACRAFT 2024) Sub Kegiatan Pelaksanaan Promosi Penggunaan Produk Dalam Negeri di Tingkat Kabupaten/Kota                                                                                                   NT :  119032403486007                                                                    NTP :  9814065200891283', 65000.00, NULL, 'Pajak Daerah', '2025-08-25 14:05:51'),
(90, 2, 3, 2, '2024-04-19', '3.30.07.2.01.01.5.1.02.02.01.0047  BAYAR PPH 23 ENUNG NURAENI NOREK 1300010283300 Belanja Mamin Rapat (Pameran INACRAFT 2024) Sub Kegiatan Pelaksanaan Promosi Penggunaan Produk Dalam Negeri di Tingkat Kabupaten/Kota                                                                                                   NTPN :  E4E6E5BB3S3QD7NB                                                                     E-BILLING : 028755527442155', 11700.00, NULL, 'Pajak Daerah', '2025-08-25 14:05:51'),
(91, 2, 1, 1, '2025-08-26', 'Belanja ATK', 5000000.00, NULL, 'Gagal Terhubung ke AI', '2025-08-25 17:04:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `created_at`) VALUES
(2, 'Administrator', 'admin', '$2y$10$leSbKw55pyBI9rynKJ/jYewlRs7zXAwzICg3artTbUldxABzSx/HW', '2025-08-25 12:11:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `rekanan`
--
ALTER TABLE `rekanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `rekanan_id` (`rekanan_id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rekanan`
--
ALTER TABLE `rekanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`rekanan_id`) REFERENCES `rekanan` (`id`),
  ADD CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
