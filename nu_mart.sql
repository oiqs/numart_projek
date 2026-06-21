-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Bulan Mei 2023 pada 07.17
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 8.0.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nu_mart`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga_barang` int(11) DEFAULT NULL,
  `deskripsi_barang` mediumtext DEFAULT NULL,
  `gambar_barang` text DEFAULT NULL,
  `berat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_barang`
--

INSERT INTO `tbl_barang` (`id_barang`, `nama_barang`, `id_kategori`, `harga_barang`, `deskripsi_barang`, `gambar_barang`, `berat`) VALUES
(1, 'HP Realme c12', 3, 1400000, 'coba', 'Realme c12.jpg', 200),
(2, 'IPhone 11 Pro Max', 3, 12000000, 'coba2', 'IPhone 11 Pro Max.jpg', 300),
(4, 'Cass Watch', 4, 75000, 'Jam Tangan Murah Anti Air', 'shop02.jpg', 120),
(6, 'Sepatu Air Jordan', 5, 750000, 'Sepatu yang Nyaman Dipakai Dimana Saja dan Kapan Saja', 'sepatu.jpeg', 1400),
(7, 'Koko Anak-Anak', 1, 189000, 'Nyaman dipakai saat beribadah maupun saat bersilaturrahmi', 'shop03.jpeg', 270),
(8, 'Laptop Acer Aspire A5', 9, 6897000, 'Laptop murah, bisa dibawa ke mana saja dan bisa dipakai untuk bekerja di mana saja dan kapan saja', 'product03.png', 1000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_gambar`
--

CREATE TABLE `tbl_gambar` (
  `id_gambar` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `ket` varchar(255) DEFAULT NULL,
  `gambar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_gambar`
--

INSERT INTO `tbl_gambar` (`id_gambar`, `id_barang`, `ket`, `gambar`) VALUES
(15, 4, 'jam2', 'jam_tangan_26.jpg'),
(16, 5, 'kentang', 'Realme_c122.jpg'),
(17, 6, 'coba', 'IPhone_11_Pro_Max1.jpg'),
(18, 2, 'coba', 'Realme_c123.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Pakaian Laki-laki'),
(3, 'SmartPhone'),
(4, 'Aksesoris'),
(5, 'Sepatu Laki-Laki'),
(9, 'Elektronik');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pelanggan`
--

CREATE TABLE `tbl_pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `foto` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`id_pelanggan`, `nama_pelanggan`, `email`, `password`, `foto`) VALUES
(341, 'Gilang Maulana', 'giltodz0920@gmail.com', '1234', 'foto.jpg'),
(342, 'Gilang Maulana', 'gmaulana979@gmail.com', '123', NULL),
(343, 'Iffat', 'ifatzuhdan@gmail.com', '123', NULL),
(344, 'Gilang Maulana', 'coba1@gmail.com', '123', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_rekening`
--

CREATE TABLE `tbl_rekening` (
  `id_rekening` int(11) NOT NULL,
  `nama_bank` varchar(25) DEFAULT NULL,
  `no_rek` varchar(25) DEFAULT NULL,
  `atas_nama` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_rekening`
--

INSERT INTO `tbl_rekening` (`id_rekening`, `nama_bank`, `no_rek`, `atas_nama`) VALUES
(1, 'BRI', '275-093-913', 'Gilang Maulana'),
(2, 'MANDIRI', '483-9210-3367', 'Iffat Zuhdan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_rinci_transaksi`
--

CREATE TABLE `tbl_rinci_transaksi` (
  `id_rinci` int(11) NOT NULL,
  `no_order` varchar(25) DEFAULT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_rinci_transaksi`
--

INSERT INTO `tbl_rinci_transaksi` (`id_rinci`, `no_order`, `id_barang`, `qty`) VALUES
(8, '202303163RQLAFPG', 4, 2),
(9, '202303163RQLAFPG', 2, 3),
(10, '202303163RQLAFPG', 1, 1),
(11, '20230320UYOSED7I', 4, 1),
(12, '20230320UYOSED7I', 2, 1),
(13, '20230320WSPNG8CA', 4, 1),
(14, '20230320WSPNG8CA', 2, 11),
(15, '20230325LCKDT30Q', 5, 1),
(16, '20230327IZOZRQCB', 7, 2),
(17, '20230327IZOZRQCB', 6, 1),
(18, '20230327MEQPQSZH', 8, 2),
(19, '20230327QDCQLGU1', 7, 1),
(20, '20230509LP6DUNVD', 6, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id` int(1) NOT NULL,
  `nama_toko` varchar(255) DEFAULT NULL,
  `lokasi` int(11) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telpon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_setting`
--

INSERT INTO `tbl_setting` (`id`, `nama_toko`, `lokasi`, `alamat`, `no_telpon`) VALUES
(1, 'NU mart', 39, 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '087836170424');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_transaksi`
--

CREATE TABLE `tbl_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `no_order` varchar(25) NOT NULL,
  `tgl_order` date DEFAULT NULL,
  `nama_penerima` varchar(255) DEFAULT NULL,
  `hp_penerima` varchar(15) DEFAULT NULL,
  `provinsi` varchar(25) DEFAULT NULL,
  `kota` varchar(25) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kode_pos` varchar(8) DEFAULT NULL,
  `expedisi` varchar(255) DEFAULT NULL,
  `paket` varchar(255) DEFAULT NULL,
  `estimasi` varchar(255) DEFAULT NULL,
  `ongkir` int(11) DEFAULT NULL,
  `berat` int(11) DEFAULT NULL,
  `grand_total` int(11) DEFAULT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `status_bayar` int(1) DEFAULT NULL,
  `bukti_bayar` text DEFAULT NULL,
  `atas_nama` varchar(25) DEFAULT NULL,
  `nama_bank` varchar(25) DEFAULT NULL,
  `no_rek` varchar(25) DEFAULT NULL,
  `status_order` int(1) DEFAULT NULL,
  `no_resi` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_transaksi`
--

INSERT INTO `tbl_transaksi` (`id_transaksi`, `id_pelanggan`, `no_order`, `tgl_order`, `nama_penerima`, `hp_penerima`, `provinsi`, `kota`, `alamat`, `kode_pos`, `expedisi`, `paket`, `estimasi`, `ongkir`, `berat`, `grand_total`, `total_bayar`, `status_bayar`, `bukti_bayar`, `atas_nama`, `nama_bank`, `no_rek`, `status_order`, `no_resi`) VALUES
(8, 341, '202303163RQLAFPG', '2023-03-16', 'Iffat Zuhdan', '081329764451', 'DI Yogyakarta', 'Sleman', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '243573', 'tiki', 'ECO', '4 Hari', 14000, 1340, 37550000, 37564000, 1, 'Bukti-pembayaran-semnas-rahayu3.jpeg', 'Gilang Maulana', 'BRI', '275-093-913', 3, 'YGY108372910'),
(9, 341, '20230320UYOSED7I', '2023-03-20', 'Iffat Zuhdan', '081329764451', 'DI Yogyakarta', 'Sleman', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '243573', 'jne', 'CTCYES', '1-1 Hari', 11000, 420, 12075000, 12086000, 1, 'Bukti-pembayaran-semnas-rahayu4.jpeg', 'Iffat Zuhdan', 'Mandiri', '09238-3567-1193', 3, 'YGY133561875'),
(10, 343, '20230320WSPNG8CA', '2023-03-20', 'Iffat Zuhdan', '087836170424', 'DI Yogyakarta', 'Sleman', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '243573', 'tiki', 'REG', '2 Hari', 44000, 3420, 132075000, 132119000, 1, 'Bukti-pembayaran-semnas-rahayu5.jpeg', 'Iffat Zuhdan', 'Mandiri', '09238-3567-1193', 3, 'YGY2771684920'),
(11, 343, '20230325LCKDT30Q', '2023-03-25', 'Iffat Zuhdan', '081329764451', 'DI Yogyakarta', 'Sleman', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '200906', 'jne', 'CTC', '1-2 Hari', 7000, 200, 10000000, 10007000, 1, 'Bukti-pembayaran-semnas-rahayu6.jpeg', 'Iffat Zuhdan', 'Mandiri', '09238-3567-1193', 3, 'YGY108372910'),
(12, 341, '20230327IZOZRQCB', '2023-03-27', 'Gilang Maulana', '087836170424', 'DI Yogyakarta', 'Bantul', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '243573', 'jne', 'OKE', '2-3 Hari', 10000, 1940, 1128000, 1138000, 1, 'Bukti-pembayaran-semnas-rahayu7.jpeg', 'Gilang Maulana', 'BRI', '09238-3567-1193', 3, 'YGY108372910'),
(13, 341, '20230327MEQPQSZH', '2023-03-27', 'Iffat Zuhdan', '087836170424', 'DI Yogyakarta', 'Sleman', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '243573', 'jne', 'CTC', '1-2 Hari', 14000, 2000, 13794000, 13808000, 1, 'Bukti-pembayaran-semnas-rahayu21.jpeg', 'Iffat Zuhdan', 'BRI', '09238-3567-1193', 3, 'YGY108372910'),
(14, 341, '20230327QDCQLGU1', '2023-03-27', 'Iffat Zuhdan', '081329764451', 'DI Yogyakarta', 'Sleman', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '200906', 'jne', 'CTC', '1-2 Hari', 7000, 270, 189000, 196000, 1, 'Bukti-pembayaran-semnas-rahayu8.jpeg', 'Iffat Zuhdan', 'Mandiri', '09238-3567-1193', 3, 'YGY2771684920'),
(15, 341, '20230509LP6DUNVD', '2023-05-09', 'Gilang Maulana', '087836170424', 'DI Yogyakarta', 'Bantul', 'jl. kyai masduqi Mlangi Sleman Daerah Istimewa Yogyakarta', '200906', 'jne', 'YES', '1-1 Hari', 22000, 1400, 750000, 772000, 1, 'Bukti-pembayaran-semnas-rahayu11.jpeg', 'Gilang Maulana', 'BRI', '09238-3567-1193', 3, 'YGY108372910');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(25) DEFAULT NULL,
  `username` varchar(25) DEFAULT NULL,
  `password` varchar(25) DEFAULT NULL,
  `level_user` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `nama_user`, `username`, `password`, `level_user`) VALUES
(1, 'Gilang Maulana', 'GilTodz', '123', 1),
(2, 'Iffat Zuhdan', 'ipett', '123', 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indeks untuk tabel `tbl_gambar`
--
ALTER TABLE `tbl_gambar`
  ADD PRIMARY KEY (`id_gambar`);

--
-- Indeks untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `tbl_rekening`
--
ALTER TABLE `tbl_rekening`
  ADD PRIMARY KEY (`id_rekening`);

--
-- Indeks untuk tabel `tbl_rinci_transaksi`
--
ALTER TABLE `tbl_rinci_transaksi`
  ADD PRIMARY KEY (`id_rinci`);

--
-- Indeks untuk tabel `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `tbl_gambar`
--
ALTER TABLE `tbl_gambar`
  MODIFY `id_gambar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=345;

--
-- AUTO_INCREMENT untuk tabel `tbl_rekening`
--
ALTER TABLE `tbl_rekening`
  MODIFY `id_rekening` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tbl_rinci_transaksi`
--
ALTER TABLE `tbl_rinci_transaksi`
  MODIFY `id_rinci` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
