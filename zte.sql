-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 19 Sep 2025 pada 21.33
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zte`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_tipe`
--

CREATE TABLE `catatan_tipe` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `tipe` enum('HUAWEI','ZTE') NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `catatan_tipe`
--

INSERT INTO `catatan_tipe` (`id`, `tanggal`, `tipe`, `jumlah`) VALUES
(1, '2025-06-28', 'ZTE', 50),
(2, '2025-06-28', 'HUAWEI', 150),
(3, '2025-07-03', 'ZTE', 36),
(4, '2025-07-03', 'HUAWEI', 16),
(5, '2025-07-06', 'ZTE', 43),
(6, '2025-07-07', 'HUAWEI', 28),
(7, '2025-07-08', 'ZTE', 25),
(8, '2025-07-08', 'HUAWEI', 49);

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_zte`
--

CREATE TABLE `data_zte` (
  `id` int(11) NOT NULL,
  `product` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `en` varchar(50) DEFAULT NULL,
  `sn` varchar(50) DEFAULT NULL,
  `mac` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `data_zte`
--

INSERT INTO `data_zte` (`id`, `product`, `model`, `en`, `sn`, `mac`) VALUES
(3259, 'GPON OLT', 'ZTE F670L', 'LQJNN4Q21283', 'ZTEGD358C436', 'C0-51-5C-39-58-A6'),
(3260, 'GPON OLT', 'ZTE F670L', 'LQJNN4Q21283', 'ZTEGD6D3AA11', '44-A3-C7-3F-D1-A6'),
(3261, 'GPON OLT', 'ZTE F670L', 'EQJNPA923639', 'ZTEGD36D181E', 'E0-A1-CE-A0-0C-8A'),
(3262, 'GPON OLT', 'ZTE F670L', 'JQJNPC400634', 'ZTEGD4AA1F19', 'F4-2D-06-D1-3C-20'),
(3263, 'GPON OLT', 'ZTE F670L', 'LQJNP5K02386', 'ZTEGD35D92A0', 'C0-51-5C-4F-F2-A2'),
(3264, 'GPON OLT', 'ZTE F670L', 'EQJNQ3X49861', 'ZTEGD32151F1', 'D8-E8-44-22-2F-0B');

-- --------------------------------------------------------

--
-- Struktur dari tabel `huawei`
--

CREATE TABLE `huawei` (
  `id` int(11) NOT NULL,
  `pn` varchar(100) NOT NULL,
  `sn` varchar(100) NOT NULL,
  `mac` varchar(100) NOT NULL,
  `pon` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `huawei`
--

INSERT INTO `huawei` (`id`, `pn`, `sn`, `mac`, `pon`) VALUES
(167, '44471', '2150084756EGQC009632', 'A0-40-6F-85-DF-2A', '48575443212F6FB2'),
(168, '44472', '2150084756EGQ9013803', '1C-E6-39-CD-69-E0', '48575443FE39D1B0'),
(169, '44473', '2150084756AGQB037247', '78-DD-33-10-AF-A9', '485754439FFCF8B1'),
(170, '44474', '2150084756LDR1009043', 'B0-C7-87-03-A0-D3', '4857544397C332B2'),
(171, '44475', '2150084756LDR1017826', '1C-73-E2-66-53-E9', '48575443C0FB2EB2'),
(172, '44476', '2150084756LDR4000626', '2C-27-68-AC-AF-C6', '48575443E414DAB3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `note` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil`
--

CREATE TABLE `profil` (
  `id` int(11) NOT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `profil`
--

INSERT INTO `profil` (`id`, `logo`, `label`) VALUES
(1, 'logo_zte.png', 'label_zte.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `nama_user` varchar(50) DEFAULT NULL,
  `level` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama_user`, `level`) VALUES
(2, 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'Admin', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `catatan_tipe`
--
ALTER TABLE `catatan_tipe`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `data_zte`
--
ALTER TABLE `data_zte`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `huawei`
--
ALTER TABLE `huawei`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `catatan_tipe`
--
ALTER TABLE `catatan_tipe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `data_zte`
--
ALTER TABLE `data_zte`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3265;

--
-- AUTO_INCREMENT untuk tabel `huawei`
--
ALTER TABLE `huawei`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT untuk tabel `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `profil`
--
ALTER TABLE `profil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
