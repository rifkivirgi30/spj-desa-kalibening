-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 03 Des 2026 pada 08.05
-- Versi server: 8.4.3
-- Versi PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `kp_spj_desa_kalibening`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bidang`
--

CREATE TABLE `bidang` (
  `bidang_id` bigint UNSIGNED NOT NULL,
  `nama_bidang` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bidang`
--

INSERT INTO `bidang` (`bidang_id`, `nama_bidang`) VALUES
(4, 'Bidang Pemberdayaan Masyarakat Desa'),
(2, 'Pelaksanaan Pembangunan'),
(3, 'Pembinaan Kemasyarakatan'),
(5, 'Penanggulangan Bencana, Keadaan Darurat, dan Mendesak'),
(1, 'Penyelenggaraan Pemerintah Desa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_jenis_belanja`
--

CREATE TABLE `dokumen_jenis_belanja` (
  `dokumen_jenis_belanja_id` bigint UNSIGNED NOT NULL,
  `tahapan_kegiatan_id` bigint UNSIGNED NOT NULL,
  `jenis_belanja_id` bigint UNSIGNED NOT NULL,
  `nominal_realisasi` decimal(15,0) NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_penyimpanan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran_file` bigint UNSIGNED DEFAULT NULL,
  `status_validasi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_verifikasi',
  `catatan_validasi` text COLLATE utf8mb4_unicode_ci,
  `divalidasi_pada` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dokumen_jenis_belanja`
--

INSERT INTO `dokumen_jenis_belanja` (`dokumen_jenis_belanja_id`, `tahapan_kegiatan_id`, `jenis_belanja_id`, `nominal_realisasi`, `nama_file`, `lokasi_penyimpanan`, `ukuran_file`, `status_validasi`, `catatan_validasi`, `divalidasi_pada`) VALUES
(44, 16, 32, 15000000, 'Lampiran_KHS_Sem_Terakhir.pdf', 'spj-tahapan/10/16/0e3a4143-2a4a-46ee-9727-7ce01345c258.pdf', 110363, 'lolos_verifikasi', NULL, '2026-11-27 19:56:39'),
(45, 17, 32, 30000000, 'CV_RIFKIVIRGIAWAN.pdf', 'spj-tahapan/11/17/5c7dd74c-275b-450d-b147-ed29f2340c6f.pdf', 61394, 'menunggu_verifikasi', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_umum`
--

CREATE TABLE `dokumen_umum` (
  `dokumen_umum_id` bigint UNSIGNED NOT NULL,
  `tahapan_kegiatan_id` bigint UNSIGNED NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_penyimpanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_file` bigint UNSIGNED NOT NULL,
  `status_validasi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_verifikasi',
  `catatan_validasi` text COLLATE utf8mb4_unicode_ci,
  `divalidasi_pada` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dokumen_umum`
--

INSERT INTO `dokumen_umum` (`dokumen_umum_id`, `tahapan_kegiatan_id`, `nama_file`, `lokasi_penyimpanan`, `ukuran_file`, `status_validasi`, `catatan_validasi`, `divalidasi_pada`) VALUES
(34, 16, 'laporan-kegiatan-pembangunan-jalan-dusun-kalibening-1.pdf', 'spj-tahapan/10/16/b3270bf2-7a25-4151-8fa6-8a6d1b354bd8.pdf', 2094, 'lolos_verifikasi', NULL, '2026-11-27 19:35:11'),
(36, 17, 'CV_RIFKIVIRGIAWAN.pdf', 'spj-tahapan/11/17/bb126baa-7043-45e7-b2c5-6b22a1b77422.pdf', 61394, 'menunggu_verifikasi', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `foto_kegiatan`
--

CREATE TABLE `foto_kegiatan` (
  `foto_kegiatan_id` bigint UNSIGNED NOT NULL,
  `tahapan_kegiatan_id` bigint UNSIGNED NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_penyimpanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_file` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `foto_kegiatan`
--

INSERT INTO `foto_kegiatan` (`foto_kegiatan_id`, `tahapan_kegiatan_id`, `nama_file`, `lokasi_penyimpanan`, `ukuran_file`) VALUES
(35, 16, 'Lampiran_Kwitansi_Registrasi.jpeg', 'foto-tahapan/10/16/df35de1b-b4e4-4c85-8a4d-4efd98c829ce.jpeg', 104213);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_belanja`
--

CREATE TABLE `jenis_belanja` (
  `jenis_belanja_id` bigint UNSIGNED NOT NULL,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jenis_belanja` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_belanja`
--

INSERT INTO `jenis_belanja` (`jenis_belanja_id`, `kode`, `nama_jenis_belanja`) VALUES
(1, '5.1', 'Belanja Pegawai'),
(2, '5.1.1', 'Penghasilan Tetap dan Tunjangan Kepala Desa'),
(3, '5.1.1.01', 'Penghasilan Tetap Kepala Desa'),
(4, '5.1.1.02', 'Tunjangan Kepala Desa'),
(5, '5.1.1.90', 'Tambahan Tunjangan Kepala Desa'),
(6, '5.1.1.91', 'Tunjangan Tambahan Penghasilan Kepala Desa'),
(7, '5.1.1.92', 'Tunjangan Jabatan Kepala Desa'),
(8, '5.1.1.99', 'Penerimaan Lain-lain Kepala Desa yang Sah'),
(9, '5.1.2', 'Penghasilan Tetap dan Tunjangan Perangkat Desa'),
(10, '5.1.2.01', 'Penghasilan Tetap Perangkat Desa'),
(11, '5.1.2.02', 'Tunjangan Perangkat Desa'),
(12, '5.1.2.90', 'Tambahan Tunjangan Perangkat Desa'),
(13, '5.1.2.91', 'Tunjangan Tambahan Penghasilan Perangkat Desa'),
(14, '5.1.2.92', 'Tunjangan Jabatan Perangkat Desa'),
(15, '5.1.2.99', 'Penerimaan Lain-lain Perangkat Desa yang Sah'),
(16, '5.1.3', 'Jaminan Sosial Kepala Desa dan Perangkat Desa'),
(17, '5.1.3.01', 'Jaminan Kesehatan Kepala Desa'),
(18, '5.1.3.02', 'Jaminan Kesehatan Perangkat Desa'),
(19, '5.1.3.03', 'Jaminan Ketenagakerjaan Kepala Desa'),
(20, '5.1.3.04', 'Jaminan Ketenagakerjaan Perangkat Desa'),
(21, '5.1.4', 'Tunjangan BPD'),
(22, '5.1.4.01', 'Tunjangan Kedudukan BPD'),
(23, '5.1.4.02', 'Tunjangan Kinerja BPD'),
(24, '5.2', 'Belanja Barang dan Jasa'),
(25, '5.2.1', 'Belanja Barang Perlengkapan'),
(26, '5.2.1.01', 'Belanja Alat Tulis Kantor dan Benda Pos'),
(27, '5.2.1.02', 'Belanja Perlengkapan Alat-alat Listrik'),
(28, '5.2.1.03', 'Belanja Perlengkapan Alat Rumah Tangga dan Bahan Kebersihan'),
(29, '5.2.1.04', 'Belanja Bahan Bakar Minyak/Gas/Isi Ulang Tabung Pemadam Kebakaran'),
(30, '5.2.1.05', 'Belanja Barang Cetak dan Penggandaan'),
(31, '5.2.1.06', 'Belanja Barang Konsumsi (Makan/Minum)'),
(32, '5.2.1.07', 'Belanja Bahan Material'),
(33, '5.2.1.08', 'Belanja Bendera/Umbul-umbul/Spanduk'),
(34, '5.2.1.09', 'Belanja Pakaian Dinas/Seragam/Atribut'),
(35, '5.2.1.10', 'Belanja Bahan Obat-obatan'),
(36, '5.2.1.11', 'Belanja Pakan Hewan, Obat-obatan Hewan'),
(37, '5.2.1.12', 'Belanja Pupuk/Obat-obatan Pertanian'),
(38, '5.2.1.99', 'Belanja Barang Perlengkapan Lainnya'),
(39, '5.2.2', 'Belanja Jasa Honorarium'),
(40, '5.2.2.01', 'Belanja Jasa Honorarium Tim Pelaksana Kegiatan'),
(41, '5.2.2.02', 'Belanja Jasa Honorarium Pembantu Tugas Umum Desa/Operator'),
(42, '5.2.2.03', 'Belanja Jasa Honorarium/Insentif Pelayanan Desa'),
(43, '5.2.2.04', 'Belanja Jasa Honorarium Tenaga Ahli/Profesi/Konsultan/Narasumber'),
(44, '5.2.2.05', 'Belanja Jasa Honorarium Petugas'),
(45, '5.2.2.06', 'Belanja Jasa Honorarium PKPKD dan PPKD'),
(46, '5.2.2.07', 'Belanja Jasa Honorarium Staf Administrasi BPD'),
(47, '5.2.2.08', 'Belanja Jasa Uang Saku Pelatihan/Seminar/Bimbingan Teknis'),
(48, '5.2.2.99', 'Belanja Jasa Honorarium Lainnya'),
(49, '5.2.3', 'Belanja Perjalanan Dinas'),
(50, '5.2.3.01', 'Belanja Perjalanan Dinas Dalam Kabupaten/Kota'),
(51, '5.2.3.02', 'Belanja Perjalanan Dinas Luar Kabupaten/Kota'),
(52, '5.2.3.03', 'Belanja Kursus Pelatihan'),
(53, '5.2.4', 'Belanja Jasa Sewa'),
(54, '5.2.4.01', 'Belanja Jasa Sewa Bangunan/Gedung/Ruang'),
(55, '5.2.4.02', 'Belanja Jasa Sewa Peralatan/Perlengkapan'),
(56, '5.2.4.03', 'Belanja Jasa Sewa Sarana Mobilitas'),
(57, '5.2.4.99', 'Belanja Jasa Sewa Lainnya'),
(58, '5.2.5', 'Belanja Operasional Perkantoran'),
(59, '5.2.5.01', 'Belanja Jasa Langganan Listrik'),
(60, '5.2.5.02', 'Belanja Jasa Langganan Air Bersih'),
(61, '5.2.5.03', 'Belanja Jasa Langganan Majalah/Surat Kabar'),
(62, '5.2.5.04', 'Belanja Jasa Langganan Telepon'),
(63, '5.2.5.05', 'Belanja Jasa Langganan Internet'),
(64, '5.2.5.06', 'Belanja Jasa Kurir/Pos/Giro'),
(65, '5.2.5.07', 'Belanja Jasa Perpanjangan Ijin/Pajak'),
(66, '5.2.5.08', 'Belanja Insentif/Operasional RT/RW'),
(67, '5.2.5.90', 'Belanja Jaminan Sosial Ketenagakerjaan Kelembagaan Desa'),
(68, '5.2.5.91', 'Belanja Jaminan Sosial Kesehatan Kelembagaan Desa'),
(69, '5.2.5.99', 'Belanja Operasional Perkantoran lainnya'),
(70, '5.2.6', 'Belanja Pemeliharaan'),
(71, '5.2.6.01', 'Belanja Pemeliharaan Mesin dan Peralatan Berat'),
(72, '5.2.6.02', 'Belanja Pemeliharaan Kendaraan Bermotor'),
(73, '5.2.6.03', 'Belanja Pemeliharaan Peralatan'),
(74, '5.2.6.04', 'Belanja Pemeliharaan Bangunan'),
(75, '5.2.6.05', 'Belanja Pemeliharaan Jalan'),
(76, '5.2.6.06', 'Belanja Pemeliharaan Jembatan'),
(77, '5.2.6.07', 'Belanja Pemeliharaan Irigasi/Saluran Sungai/Embung/Air Bersih'),
(78, '5.2.6.08', 'Belanja Pemeliharaan Jaringan dan Instalasi (Listrik, telepon, internet, komunikasi dll)'),
(79, '5.2.6.99', 'Belanja Pemeliharaan Lainnya'),
(80, '5.2.7', 'Belanja Barang dan Jasa yang Diserahkan kepada Masyarakat'),
(81, '5.2.7.01', 'Belanja Bahan Perlengkapan untuk Diserahkan kepada Masyarakat'),
(82, '5.2.7.02', 'Belanja Bantuan Mesin/Peralatan/Kendaraan untuk Diserahkan kepada Masyarakat'),
(83, '5.2.7.03', 'Belanja Bantuan Bangunan untuk Diserahkan kepada Masyarakat'),
(84, '5.2.7.04', 'Belanja Beasiswa Berprestasi/Masyarakat Miskin'),
(85, '5.2.7.05', 'Belanja Bantuan Bibit Tanaman/Hewan/Ikan'),
(86, '5.2.7.99', 'Belanja Barang untuk Diserahkan kepada Masyarakat Lainnya'),
(87, '5.3', 'Belanja Modal'),
(88, '5.3.1', 'Belanja Modal Pengadaan Tanah'),
(89, '5.3.1.01', 'Belanja Modal Pembebasan/Pembelian Tanah'),
(90, '5.3.1.02', 'Belanja Modal Pembayaran Honorarium Tim Tanah'),
(91, '5.3.1.03', 'Belanja Modal Pengukuran dan Pembuatan Sertifikat Tanah'),
(92, '5.3.1.04', 'Belanja Modal Pengurukan dan Pematangan Tanah'),
(93, '5.3.1.05', 'Belanja Modal Perjalanan Pengadaan Tanah'),
(94, '5.3.1.99', 'Belanja Modal Pengadaan Tanah Lainnya'),
(95, '5.3.2', 'Belanja Modal Pengadaan Peralatan, Mesin dan Alat Berat'),
(96, '5.3.2.01', 'Belanja Modal Pembayaran Honor Tim Pelaksana Kegiatan (PM)'),
(97, '5.3.2.02', 'Belanja Modal Peralatan Elektronik dan Alat Studio'),
(98, '5.3.2.03', 'Belanja Modal Peralatan Komputer'),
(99, '5.3.2.04', 'Belanja Modal Peralatan Mebelair dan Aksesoris Ruangan'),
(100, '5.3.2.05', 'Belanja Modal Peralatan Dapur'),
(101, '5.3.2.06', 'Belanja Modal Peralatan Alat Ukur'),
(102, '5.3.2.07', 'Belanja Modal Peralatan Rambu-rambu/Patok Tanah'),
(103, '5.3.2.08', 'Belanja Modal Peralatan Khusus Kesehatan'),
(104, '5.3.2.09', 'Belanja Modal Peralatan Khusus Pertanian/Peternakan/Perikanan'),
(105, '5.3.2.10', 'Belanja Modal Mesin'),
(106, '5.3.2.11', 'Belanja Modal Pengadaan Alat-alat Berat'),
(107, '5.3.2.99', 'Belanja Modal Peralatan, Mesin dan Alat Berat Lainnya'),
(108, '5.3.3', 'Belanja Modal Kendaraan'),
(109, '5.3.3.01', 'Belanja Modal Honor Tim Pengadaan (Kendaraan)'),
(110, '5.3.3.02', 'Belanja Modal Kendaraan Darat Bermotor'),
(111, '5.3.3.03', 'Belanja Modal Kendaaran Darat Tidak Bermotor'),
(112, '5.3.3.04', 'Belanja Modal Kendaraan Air Bermotor'),
(113, '5.3.3.05', 'Belanja Modal Kendaraan Air Tidak Bermotor'),
(114, '5.3.3.99', 'Belanja Modal Kendaraan Lainnya'),
(115, '5.3.4', 'Belanja Modal Gedung, Bangunan dan Taman'),
(116, '5.3.4.01', 'Belanja Modal Gedung, Bangunan, Taman - Honor Pelaksana Kegiatan'),
(117, '5.3.4.02', 'Belanja Modal Gedung, Bangunan, Taman - Upah Tenaga Kerja'),
(118, '5.3.4.03', 'Belanja Modal Gedung, Bangunan, Taman - Bahan Baku/Material'),
(119, '5.3.4.04', 'Belanja Modal Gedung, Bangunan, Taman - Sewa Peralatan'),
(120, '5.3.4.05', 'Belanja Modal Gedung, Bangunan, Taman - Administrasi Kegiatan'),
(121, '5.3.5', 'Belanja Modal Jalan/Prasarana Jalan'),
(122, '5.3.5.01', 'Belanja Modal Jalan - Honor Tim Pelaksana Kegiatan'),
(123, '5.3.5.02', 'Belanja Modal Jalan - Upah Tenaga Kerja'),
(124, '5.3.5.03', 'Belanja Modal Jalan - Bahan Baku/Material'),
(125, '5.3.5.04', 'Belanja Modal Jalan - Sewa Peralatan'),
(126, '5.3.5.05', 'Belanja Modal Jalan - Administrasi Kegiatan'),
(127, '5.3.6', 'Belanja Modal Jembatan'),
(128, '5.3.6.01', 'Belanja Modal Jembatan - Honor Pelaksana Kegiatan'),
(129, '5.3.6.02', 'Belanja Modal Jembatan - Upah Tenaga Kerja'),
(130, '5.3.6.03', 'Belanja Modal Jembatan - Bahan Baku/Material'),
(131, '5.3.6.04', 'Belanja Modal Jembatan - Sewa Peralatan'),
(132, '5.3.6.05', 'Belanja Modal Jembatan - Administrasi Kegiatan'),
(133, '5.3.7', 'Belanja Modal Irigasi/Embung/Drainase/Air Limbah/Persampahan'),
(134, '5.3.7.01', 'Belanja Modal Irigasi/Embung/Drainase/dll - Honor Tim Pelaksana Kegiatan'),
(135, '5.3.7.02', 'Belanja Modal Irigasi/Embung/Drainase/dll - Upah Tenaga Kerja'),
(136, '5.3.7.03', 'Belanja Modal Irigasi/Embung/Drainase/dll - Bahan Baku/Material'),
(137, '5.3.7.04', 'Belanja Modal Irigasi/Embung/Drainase/dll - Sewa Peralatan'),
(138, '5.3.7.05', 'Belanja Modal Irigasi/Embung/Drainase/dll - Administrasi Kegiatan'),
(139, '5.3.8', 'Belanja Modal Jaringan/Instalasi'),
(140, '5.3.8.01', 'Belanja Modal Jaringan/Instalasi - Honor Tim Pelaksana Kegiatan'),
(141, '5.3.8.02', 'Belanja Modal Jaringan/Instalasi - Upah Tenaga Kerja'),
(142, '5.3.8.03', 'Belanja Modal Jaringan/Instalasi - Bahan Baku/Material'),
(143, '5.3.8.04', 'Belanja Modal Jaringan/Instalasi - Sewa Peralatan'),
(144, '5.3.8.05', 'Belanja Modal Jaringan/Instalasi - Administrasi Kegiatan'),
(145, '5.3.9', 'Belanja Modal Lainnya'),
(146, '5.3.9.01', 'Belanja Khusus Pendidikan dan Perpustakaan'),
(147, '5.3.9.02', 'Belanja Khusus Olahraga'),
(148, '5.3.9.03', 'Belanja Modal Khusus Kesenian/Kebudayaan/Keagamaan'),
(149, '5.3.9.04', 'Belanja Modal Tumbuhan/Tanaman'),
(150, '5.3.9.05', 'Belanja Modal Hewan'),
(151, '5.3.9.99', 'Belanja Modal Lainnya'),
(152, '5.4', 'Belanja Tidak Terduga'),
(153, '5.4.1', 'Belanja Tidak Terduga'),
(154, '5.4.1.01', 'Belanja Tidak Terduga');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `kegiatan_id` bigint UNSIGNED NOT NULL,
  `bidang_id` bigint UNSIGNED NOT NULL,
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` year NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `pagu_anggaran` decimal(15,0) NOT NULL,
  `status_arsip` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`kegiatan_id`, `bidang_id`, `nama_kegiatan`, `tahun`, `tanggal_mulai`, `tanggal_selesai`, `deskripsi`, `pagu_anggaran`, `status_arsip`) VALUES
(10, 2, 'Pembangunan Jalan Dusun Karanggondang', '2026', '2026-11-19', '2026-11-27', 'Pembangunan Jalan Dusung Karanggondang', 200000000, 1),
(11, 2, 'Pembangunan Rumah Hijau Depok', '2026', '2026-11-02', '2026-11-28', 'v jsdbuigiwevibzcjkvbuiwehbfuiwe', 150000000, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_10_06_000001_create_users_table', 1),
(2, '2026_10_06_000002_create_bidangs_table', 1),
(3, '2026_10_06_000003_create_kegiatans_table', 1),
(4, '2026_10_06_000004_create_jenis_belanjas_table', 1),
(5, '2026_10_06_000005_create_kegiatan_jenis_belanja_table', 1),
(6, '2026_10_06_000006_create_checklist_kegiatans_table', 1),
(7, '2026_10_06_000007_create_dokumens_table', 1),
(8, '2026_10_06_000008_create_dokumentasi_kegiatans_table', 1),
(9, '2026_10_06_000009_create_foto_dokumentasis_table', 1),
(10, '2026_11_05_000001_add_unique_documentation_photo_per_stage', 2),
(11, '2026_11_09_000001_enforce_one_document_per_checklist', 3),
(12, '2026_11_11_000001_add_stage_spj_workflow', 4),
(13, '2026_11_12_000001_simplify_stage_based_spj_schema', 5),
(14, '2026_11_12_000002_remove_unused_stage_timestamps', 6),
(15, '2026_11_12_000003_rename_application_tables_to_singular', 7),
(16, '2026_11_12_000004_drop_review_history_table', 8),
(17, '2026_11_12_000005_expand_user_name_column', 9),
(18, '2026_11_13_000001_simplify_review_and_enforce_stage_rules', 10),
(19, '2026_11_13_000002_remove_legacy_jenis_belanja_id_from_dokumen_spj_tahapan', 11),
(20, '2026_11_14_000001_add_kades_approval_to_tahap_kegiatan', 12),
(21, '2026_11_14_000002_add_spj_selesai_to_kegiatan', 13),
(22, '2026_11_15_000001_rename_spj_schema_for_clarity', 14),
(23, '2026_11_15_000002_restore_user_and_simplify_file_columns', 15),
(24, '2026_11_23_000001_add_password_change_flag_to_user', 16),
(25, '2026_11_23_000002_add_account_manager_flag_to_user', 17),
(26, '2026_11_23_000003_add_recovery_code_to_user', 18),
(27, '2026_11_24_000001_remove_password_change_flag_from_user', 19),
(28, '2026_11_24_000002_add_kades_decision_marker_to_tahap_kegiatan', 20),
(29, '2026_11_24_000003_add_unique_name_year_to_kegiatan', 21),
(30, '2026_11_27_000001_add_jenis_belanja_tahap_to_dokumen_spj', 22),
(31, '2026_11_27_000002_create_notifications_table', 23),
(32, '2026_11_27_000003_drop_notifications_table', 24),
(33, '2026_11_27_000004_merge_expense_pdf_into_realisasi_belanja', 25),
(34, '2026_11_27_000005_remove_migrated_expense_document_duplicates', 26),
(35, '2026_11_27_000006_rename_stage_tables_and_columns', 27),
(36, '2026_11_28_000001_rename_budget_and_physical_progress_columns', 28),
(37, '2026_11_28_000002_remove_document_category_from_general_spj', 29),
(38, '2026_11_28_000003_rename_spj_document_tables', 30),
(39, '2026_11_28_000004_drop_kades_decision_marker_from_tahapan_kegiatan', 31),
(40, '2026_11_28_000005_rename_document_verification_fields_to_validation', 32),
(41, '2026_12_02_000001_remove_parent_id_from_jenis_belanja', 33),
(42, '2026_12_02_000002_rename_operational_primary_keys', 34),
(43, '2026_12_02_000003_rename_document_validation_timestamp', 35);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tahapan_kegiatan`
--

CREATE TABLE `tahapan_kegiatan` (
  `tahapan_kegiatan_id` bigint UNSIGNED NOT NULL,
  `kegiatan_id` bigint UNSIGNED NOT NULL,
  `nomor_tahapan` tinyint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `progres_fisik` tinyint UNSIGNED DEFAULT NULL,
  `status_persetujuan_kades` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_diajukan',
  `catatan_kades` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tahapan_kegiatan`
--

INSERT INTO `tahapan_kegiatan` (`tahapan_kegiatan_id`, `kegiatan_id`, `nomor_tahapan`, `tanggal`, `progres_fisik`, `status_persetujuan_kades`, `catatan_kades`) VALUES
(16, 10, 1, '2026-11-19', 0, 'disetujui', NULL),
(17, 11, 1, '2026-11-02', NULL, 'belum_diajukan', NULL),
(18, 11, 2, '2026-12-24', NULL, 'belum_diajukan', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` bigint UNSIGNED NOT NULL,
  `username` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'perangkat_desa',
  `pengelola_akun` tinyint(1) NOT NULL DEFAULT '0',
  `kode_pemulihan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `username`, `name`, `password`, `remember_token`, `role`, `pengelola_akun`, `kode_pemulihan`) VALUES
(4, 'kiting', 'Rifki Virgiawan Surya Bakry', '$2y$12$sHgx/FOEGwFWKrdes7hbse5HyYlvwEgw51COtBEDWZMhf4klmBoCK', '0MIb7TiDHDyLrVHtBvbCe2v5hZlwYTiKGUN5MfV2IZSSQY3V3KaLynbG0D0z', 'perangkat_desa', 1, '$2y$12$dxOiKHfB2utqKN5j0BCOs.85KD58Sm0yVT0onV0jMr2XEb0UKeUyO'),
(7, 'Asipqolbi', 'Asip Qolbihi', '$2y$12$VnkMOiR0RDIZo40iA2v7TecBg7kvQnIyoqkzYqMiK9GfBwv/SFFH.', 'bNslmTwjGzPoyNwDBo0CoP4Vhr9MoywukDYkZt2DqzI99WQAxWSka04q12hi', 'perangkat_desa', 0, '$2y$12$qtY3Mx4rvEFm0Udw592KkeIjTWSaffjfjLuc7mHzpeGLyF7XOopp6'),
(8, 'hhidayanto', 'Hidayanto', '$2y$12$FuQ8BLr5sPCIRg0.eowNvuZpa81HH4NB26OGLK5dEZgBm/fWabXkS', 'f7D1KjMAKVW7vfPGtn3BUnK4A5XESOxdqAzgEH9E1GPse7uWk6ZVfWcX5TaE', 'kepala_desa', 0, '$2y$12$3dtxbFCDTsDuwb4K9vnibu1Yin2eHfbtJs2UXOkBr4H/RZ6yVRJUW'),
(9, 'sekdes', 'Agung Hercules', '$2y$12$GplokhbcMOcDbHFLrK3ZnefqP4FYicXz42ZzI30naPn9OJmLAN5g.', '5pCmNnTXngejaPBA3hoyWUP9DfZuteemR1P4DtWZJ4S0ybZFcrGunE4Y8Lgf', 'sekretaris_desa', 0, '$2y$12$3KogpOilElI3syE65rgq9.LmBpoyor4BLCzRt1TQ5Zyd7m6ozCp/6'),
(11, 'qq', 'wahyukalibening', '$2y$12$4IkTGfXRSaV3JozoZmU2se8prGaI6k69cZAlMh4.1umBJGfJf2tga', 'LlzoG9MHurRnXSjphl3SKdeM7fnXuXX6Yd9oKF57QSXBjDlPmG1yORcn3Oa9', 'perangkat_desa', 0, '$2y$12$Jjli8QB/kksWLy625kOi8ulj6frZmus9gjjcvHXiLYKeqeR6Upjw.');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `bidang`
--
ALTER TABLE `bidang`
  ADD PRIMARY KEY (`bidang_id`),
  ADD UNIQUE KEY `bidangs_nama_bidang_unique` (`nama_bidang`);

--
-- Indeks untuk tabel `dokumen_jenis_belanja`
--
ALTER TABLE `dokumen_jenis_belanja`
  ADD PRIMARY KEY (`dokumen_jenis_belanja_id`),
  ADD UNIQUE KEY `realisasi_belanja_tahap_jenis_unique` (`tahapan_kegiatan_id`,`jenis_belanja_id`),
  ADD UNIQUE KEY `realisasi_belanja_lokasi_penyimpanan_unique` (`lokasi_penyimpanan`),
  ADD KEY `realisasi_belanja_status_tahap_index` (`status_validasi`,`tahapan_kegiatan_id`),
  ADD KEY `realisasi_belanja_jenis_belanja_id_foreign` (`jenis_belanja_id`);

--
-- Indeks untuk tabel `dokumen_umum`
--
ALTER TABLE `dokumen_umum`
  ADD PRIMARY KEY (`dokumen_umum_id`),
  ADD UNIQUE KEY `dokumen_spj_tahapans_storage_path_unique` (`lokasi_penyimpanan`),
  ADD UNIQUE KEY `dokumen_spj_umum_tahapan_kegiatan_id_unique` (`tahapan_kegiatan_id`),
  ADD KEY `dokumen_spj_tahapans_status_verifikasi_tahap_kegiatan_id_index` (`status_validasi`,`tahapan_kegiatan_id`);

--
-- Indeks untuk tabel `foto_kegiatan`
--
ALTER TABLE `foto_kegiatan`
  ADD PRIMARY KEY (`foto_kegiatan_id`),
  ADD UNIQUE KEY `foto_tahap_kegiatans_storage_path_unique` (`lokasi_penyimpanan`),
  ADD KEY `foto_kegiatan_tahapan_kegiatan_id_foreign` (`tahapan_kegiatan_id`);

--
-- Indeks untuk tabel `jenis_belanja`
--
ALTER TABLE `jenis_belanja`
  ADD PRIMARY KEY (`jenis_belanja_id`),
  ADD UNIQUE KEY `jenis_belanjas_kode_unique` (`kode`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`kegiatan_id`),
  ADD UNIQUE KEY `kegiatan_nama_tahun_unique` (`nama_kegiatan`,`tahun`),
  ADD KEY `kegiatans_bidang_id_foreign` (`bidang_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tahapan_kegiatan`
--
ALTER TABLE `tahapan_kegiatan`
  ADD PRIMARY KEY (`tahapan_kegiatan_id`),
  ADD UNIQUE KEY `tahap_kegiatans_kegiatan_id_nomor_tahap_unique` (`kegiatan_id`,`nomor_tahapan`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bidang`
--
ALTER TABLE `bidang`
  MODIFY `bidang_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `dokumen_jenis_belanja`
--
ALTER TABLE `dokumen_jenis_belanja`
  MODIFY `dokumen_jenis_belanja_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `dokumen_umum`
--
ALTER TABLE `dokumen_umum`
  MODIFY `dokumen_umum_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `foto_kegiatan`
--
ALTER TABLE `foto_kegiatan`
  MODIFY `foto_kegiatan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `jenis_belanja`
--
ALTER TABLE `jenis_belanja`
  MODIFY `jenis_belanja_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `kegiatan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT untuk tabel `tahapan_kegiatan`
--
ALTER TABLE `tahapan_kegiatan`
  MODIFY `tahapan_kegiatan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `user_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `dokumen_jenis_belanja`
--
ALTER TABLE `dokumen_jenis_belanja`
  ADD CONSTRAINT `realisasi_belanja_jenis_belanja_id_foreign` FOREIGN KEY (`jenis_belanja_id`) REFERENCES `jenis_belanja` (`jenis_belanja_id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `spj_jenis_belanja_tahapan_kegiatan_id_foreign` FOREIGN KEY (`tahapan_kegiatan_id`) REFERENCES `tahapan_kegiatan` (`tahapan_kegiatan_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `dokumen_umum`
--
ALTER TABLE `dokumen_umum`
  ADD CONSTRAINT `dokumen_spj_umum_tahapan_kegiatan_id_foreign` FOREIGN KEY (`tahapan_kegiatan_id`) REFERENCES `tahapan_kegiatan` (`tahapan_kegiatan_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `foto_kegiatan`
--
ALTER TABLE `foto_kegiatan`
  ADD CONSTRAINT `foto_kegiatan_tahapan_kegiatan_id_foreign` FOREIGN KEY (`tahapan_kegiatan_id`) REFERENCES `tahapan_kegiatan` (`tahapan_kegiatan_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `kegiatans_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`bidang_id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `tahapan_kegiatan`
--
ALTER TABLE `tahapan_kegiatan`
  ADD CONSTRAINT `tahap_kegiatans_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`kegiatan_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
