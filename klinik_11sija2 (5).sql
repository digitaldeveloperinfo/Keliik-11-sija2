-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Mar 2026 pada 05.28
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik_11sija2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `deksripsi` text NOT NULL,
  `foto_jumbotron` varchar(255) NOT NULL,
  `foto1` varchar(255) DEFAULT NULL,
  `foto2` varchar(255) DEFAULT NULL,
  `foto3` varchar(255) DEFAULT NULL,
  `foto4` varchar(255) DEFAULT NULL,
  `foto5` varchar(255) DEFAULT NULL,
  `foto6` varchar(255) DEFAULT NULL,
  `foto7` varchar(255) DEFAULT NULL,
  `foto8` varchar(255) DEFAULT NULL,
  `foto9` varchar(255) DEFAULT NULL,
  `foto10` varchar(255) DEFAULT NULL,
  `kota_kantor` varchar(255) DEFAULT NULL,
  `alamat_kantor` varchar(255) DEFAULT NULL,
  `telp_kantor` varchar(15) DEFAULT NULL,
  `email_kantor` varchar(255) DEFAULT NULL,
  `kota_poliklinik1` varchar(255) DEFAULT NULL,
  `telp_poliklinik1` varchar(15) DEFAULT NULL,
  `email_poliklinik1` varchar(255) DEFAULT NULL,
  `alamat_poliklinik1` varchar(255) DEFAULT NULL,
  `kota_poliklinik2` varchar(255) DEFAULT NULL,
  `telp_poliklinik2` varchar(15) DEFAULT NULL,
  `email_poliklinik2` varchar(255) DEFAULT NULL,
  `alamat_poliklinik2` varchar(255) DEFAULT NULL,
  `kota_poliklinik3` varchar(255) DEFAULT NULL,
  `telp_poliklinik3` varchar(15) DEFAULT NULL,
  `email_poliklinik3` varchar(255) DEFAULT NULL,
  `alamat_poliklinik3` varchar(255) DEFAULT NULL,
  `kota_poliklinik4` varchar(255) DEFAULT NULL,
  `telp_poliklinik4` varchar(15) DEFAULT NULL,
  `email_poliklinik4` varchar(255) DEFAULT NULL,
  `alamat_poliklinik4` varchar(255) DEFAULT NULL,
  `kota_poliklinik5` varchar(255) DEFAULT NULL,
  `telp_poliklinik5` varchar(15) DEFAULT NULL,
  `email_poliklinik5` varchar(255) DEFAULT NULL,
  `alamat_poliklinik5` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `beli_obat`
--

CREATE TABLE `beli_obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tgl_beli` date DEFAULT NULL,
  `no_invoice` varchar(30) DEFAULT NULL,
  `id_distributor` bigint(20) UNSIGNED DEFAULT NULL,
  `total_bayar` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `beli_obat`
--

INSERT INTO `beli_obat` (`id`, `tgl_beli`, `no_invoice`, `id_distributor`, `total_bayar`, `created_at`, `updated_at`) VALUES
(1, '2026-01-26', 'INV-001', 1, 30000, NULL, '2026-01-25 22:07:59'),
(2, '2026-01-26', 'INV-002', 1, 180000, NULL, '2026-01-25 22:09:44'),
(5, '2026-02-22', 'INV-006', 1, 140000, '2026-02-22 06:04:28', '2026-02-22 06:04:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bentuk_obat`
--

CREATE TABLE `bentuk_obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bentuk_obat` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bentuk_obat`
--

INSERT INTO `bentuk_obat` (`id`, `bentuk_obat`, `created_at`, `updated_at`) VALUES
(1, 'cari', '2025-06-10 01:01:43', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `jk` enum('L','P') DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `clients`
--

INSERT INTO `clients` (`id`, `nama_lengkap`, `no_hp`, `alamat`, `jk`, `tgl_lahir`, `foto`, `email`, `password`, `created_at`, `updated_at`) VALUES
(11, 'fsdaf', 'fds232', 'fsfdsafd', 'P', '2025-08-22', 'client_img/E3U82xrQE3n0w12aAAmUuEMIb9ku01HBLi5O2DKo.png', 'wfefe22@gmail.com', '$2y$12$I1LNpbDYf.n8pdauTdc4.uVhMwSChEqGv/rX4gunyQcvl3Ni7I7Ci', '2025-08-21 17:16:19', '2025-08-21 17:16:19'),
(12, 'dsfffff', '234567', 'sdfhj', 'L', '2025-08-22', 'client_img/EACYgucflftAGoXxYTbjst79zsO5akYy11owWIoQ.png', 'dfsdhfjtrertytfrtr@fdhf.com', '$2y$12$2BHA5GN4HfRfVeI5UutR5.k2/xActbh3ErUWkk2d/mwugu56UomAi', '2025-08-21 17:24:30', '2025-08-21 17:24:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_beli_obat`
--

CREATE TABLE `detail_beli_obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_beli` bigint(20) UNSIGNED DEFAULT NULL,
  `id_obat` bigint(20) UNSIGNED DEFAULT NULL,
  `harga_beli` int(11) DEFAULT NULL,
  `margin_jual` smallint(6) DEFAULT NULL,
  `jumlah_beli` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_beli_obat`
--

INSERT INTO `detail_beli_obat` (`id`, `id_beli`, `id_obat`, `harga_beli`, `margin_jual`, `jumlah_beli`, `subtotal`, `created_at`, `updated_at`) VALUES
(17, 1, 3, 3000, 1000, 5, 15000, '2026-01-25 22:07:59', '2026-01-25 22:07:59'),
(18, 2, 3, 3000, 1000, 10, 30000, '2026-01-25 22:09:44', '2026-01-25 22:09:44'),
(19, 2, 3, 3000, 1000, 10, 30000, '2026-01-25 22:09:44', '2026-01-25 22:09:44'),
(20, 2, 3, 3000, 1000, 10, 30000, '2026-01-25 22:09:44', '2026-01-25 22:09:44'),
(25, 5, 3, 3500, 1000, 20, 70000, '2026-02-22 06:04:28', '2026-02-22 06:04:28');

--
-- Trigger `detail_beli_obat`
--
DELIMITER $$
CREATE TRIGGER `delete_detail_beli_obat` AFTER DELETE ON `detail_beli_obat` FOR EACH ROW BEGIN
    UPDATE beli_obat
    SET total_bayar = total_bayar - OLD.subtotal
    WHERE id = OLD.id_beli;

    UPDATE obat
    SET stok = stok - OLD.jumlah_beli
    WHERE id = OLD.id_obat;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `edit_detail_beli_obat` AFTER UPDATE ON `detail_beli_obat` FOR EACH ROW BEGIN
    UPDATE beli_obat
    SET total_bayar = total_bayar - OLD.subtotal + NEW.subtotal
    WHERE id = NEW.id_beli;

    UPDATE obat
    SET stok = stok - OLD.jumlah_beli + NEW.jumlah_beli
    WHERE id = NEW.id_obat;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `insert_detail_beli_obat` AFTER INSERT ON `detail_beli_obat` FOR EACH ROW BEGIN
    UPDATE beli_obat
    SET total_bayar = total_bayar + NEW.subtotal
    WHERE id = NEW.id_beli;

    UPDATE obat
    SET stok = stok + NEW.jumlah_beli
    WHERE id = NEW.id_obat;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_service_schedules`
--

CREATE TABLE `detail_service_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_service_schedules` bigint(20) UNSIGNED NOT NULL,
  `nama_hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_service_schedules`
--

INSERT INTO `detail_service_schedules` (`id`, `id_service_schedules`, `nama_hari`, `waktu_mulai`, `waktu_selesai`, `created_at`, `updated_at`) VALUES
(3, 4, 'senin', '09:36:00', '15:32:00', '2025-09-14 19:38:20', '2025-09-14 19:38:20'),
(4, 5, 'senin', '09:43:00', '14:39:00', '2025-09-14 19:39:45', '2025-09-14 19:39:45'),
(5, 6, 'rabu', '14:52:00', '16:51:00', '2025-09-14 19:46:25', '2025-09-14 19:46:25'),
(6, 7, 'selasa', '14:11:00', '18:17:00', '2025-09-15 00:11:21', '2025-09-15 00:11:21'),
(10, 10, 'selasa', '12:43:00', '15:45:00', '2025-10-12 19:39:48', '2025-10-12 19:39:48'),
(12, 13, 'selasa', '19:08:00', '14:05:00', '2025-10-13 00:01:57', '2025-10-13 00:01:57'),
(21, 3, 'rabu', '07:38:00', '13:19:00', '2025-10-19 19:41:32', '2025-10-19 19:41:32'),
(24, 12, 'senin', '10:51:00', '13:53:00', '2025-10-19 20:02:22', '2025-10-19 20:02:22'),
(25, 14, 'selasa', '09:46:00', '09:48:00', '2025-10-19 20:02:56', '2025-10-19 20:02:56'),
(26, 14, 'selasa', '10:03:00', '12:06:00', '2025-10-19 20:02:56', '2025-10-19 20:02:56'),
(31, 2, 'rabu', '08:54:00', '14:02:00', '2025-10-19 20:13:00', '2025-10-19 20:13:00'),
(32, 2, 'selasa', '15:42:00', '16:42:00', '2025-10-19 20:13:00', '2025-10-19 20:13:00'),
(33, 2, 'jumat', '09:05:00', '09:06:00', '2025-10-19 20:13:00', '2025-10-19 20:13:00'),
(34, 2, 'minggu', '10:12:00', '12:13:00', '2025-10-19 20:13:00', '2025-10-19 20:13:00'),
(38, 2, 'jumat', '16:24:00', '17:25:00', '2025-10-19 23:20:32', '2025-10-19 23:20:32'),
(39, 16, 'rabu', '13:30:00', '18:32:00', '2025-10-19 23:28:52', '2025-10-19 23:28:52'),
(40, 15, 'selasa', '14:30:00', '17:33:00', '2025-10-19 23:29:11', '2025-10-19 23:29:11'),
(44, 19, 'rabu', '17:32:00', '19:35:00', '2025-11-16 21:00:52', '2025-11-16 21:00:52'),
(45, 19, 'rabu', '11:03:00', '17:08:00', '2025-11-16 21:01:15', '2025-11-16 21:01:15'),
(46, 19, 'selasa', '11:03:00', '13:06:00', '2025-11-16 21:02:35', '2025-11-16 21:02:35'),
(47, 19, 'rabu', '11:04:00', '14:06:00', '2025-11-16 21:02:39', '2025-11-16 21:02:39'),
(48, 12, 'selasa', '11:39:00', '15:42:00', '2025-11-16 21:37:16', '2025-11-16 21:37:16'),
(49, 4, 'selasa', '11:39:00', '14:40:00', '2025-11-16 21:37:32', '2025-11-16 21:37:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `distributor`
--

CREATE TABLE `distributor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_distributor` varchar(255) DEFAULT NULL,
  `no_telpon` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `distributor`
--

INSERT INTO `distributor` (`id`, `nama_distributor`, `no_telpon`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'coba', '09992092', 'jawa barat kiri dikit', '2026-01-25 18:23:07', '2026-01-25 18:55:51'),
(2, 'PT JAVA MATRIX', '0999209232', 'Jl Haji Jamal Seopudin', '2026-01-26 00:17:27', '2026-01-26 00:17:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_dokter` varchar(50) DEFAULT NULL,
  `gelar_depan` varchar(20) DEFAULT NULL,
  `gelar_belakang` varchar(20) DEFAULT NULL,
  `spesialis` varchar(20) DEFAULT NULL,
  `jk` enum('L','P') NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `agama` enum('I','H','B','P','K','L') NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `doctors`
--

INSERT INTO `doctors` (`id`, `nama_dokter`, `gelar_depan`, `gelar_belakang`, `spesialis`, `jk`, `alamat`, `telepon`, `agama`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(17, 'jama', 'jama', 'jama', 'jama', 'P', 'jama', 'jama', 'H', 'dokter/RBjMTXhN3Ch2ybkk4bEtzjYIlvAzzNAu0CrRjILp.jpg', 1, '2025-08-21 18:43:18', '2025-08-21 18:43:18'),
(18, 'dokter jamal reacing', NULL, NULL, 'mx king', 'L', NULL, NULL, 'I', NULL, 1, '2025-09-14 19:37:40', '2025-09-14 19:37:40'),
(19, 'dokter jamal reacing', NULL, NULL, 'mx king', 'L', NULL, NULL, 'I', NULL, 1, '2025-09-14 19:38:20', '2025-09-14 19:38:20'),
(20, 'mamat bengkel', NULL, NULL, 'spesial buat kamu', 'L', NULL, NULL, 'I', NULL, 1, '2025-09-14 19:39:45', '2025-09-14 19:39:45'),
(22, 'dfasd', 'fdsa', 'fdsaf', 'fdsaf', 'L', 'fdsafd', '234332', 'I', 'dokter/hVQwp1zX7BuYTLouDeyY6IOHEy1thGXu6w8NWXer.jpg', 1, '2025-09-15 00:15:23', '2025-09-15 00:15:23'),
(47, 'fdsafdsfdsfd', 'sfdsafdsfdsafds', 'afdsfdsfsdfds', 'fsdfdsfsdfd', 'P', 'dsfsdfdsafsd', '334324343', 'L', 'dokter/YOI7HsaFnlZ2jMrs7rK13fcMVEeLld6qWc0muoJY.jpg', 1, '2025-09-15 00:37:17', '2025-09-15 00:37:17'),
(48, 'mamat racing mancing', 'kuda nil', 'nihil', 'mancing', 'P', 'jl akhirat', '0090909090909', 'L', 'dokter/MuoLdAwaECxtbRam00LOEeM8PIarLI7gY7z4l3on.jpg', 1, '2025-09-15 00:38:18', '2025-09-15 00:38:18'),
(49, 'udin bengkel', 'jawa', 'jawa', 'jawa', 'L', 'jawa', '0090', 'L', 'dokter/0gakm85lRuClPAxzSiu5A4kiiNuH6ZtN6HMl3kGT.png', 1, '2025-09-15 00:54:10', '2025-09-15 00:54:10'),
(50, 'cina', 'rt', 'rw', 'is', 'L', 'm', '345', 'I', 'dokter/RAEyR3FE7TxiXgdY4ALeNbQkZiWFpgU2MqPjkIRb.jpg', 1, '2025-11-10 00:29:07', '2025-11-10 00:29:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `examinations`
--

CREATE TABLE `examinations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_registration` bigint(20) UNSIGNED NOT NULL,
  `tekanan_darah` varchar(255) DEFAULT NULL,
  `suhu` varchar(255) DEFAULT NULL,
  `berat_badan` varchar(255) DEFAULT NULL,
  `diagnosa` varchar(255) DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `golongan_obat`
--

CREATE TABLE `golongan_obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `golongan_obat` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `golongan_obat`
--

INSERT INTO `golongan_obat` (`id`, `golongan_obat`, `created_at`, `updated_at`) VALUES
(1, 'obat bebas', '2025-06-10 01:01:43', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hero`
--

CREATE TABLE `hero` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul1` varchar(255) NOT NULL,
  `judul2` varchar(255) NOT NULL,
  `judul3` varchar(255) NOT NULL,
  `url_img` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hero`
--

INSERT INTO `hero` (`id`, `judul1`, `judul2`, `judul3`, `url_img`, `aktif`, `created_at`, `updated_at`) VALUES
(9, 'fsdfjs', 'dsffjsdlk', 'dskjfksdl', 'gambar/0iYP6u1DxKobM136oVSTbGiW7r96vetPds9FNUsB.jpg', 1, '2025-09-21 19:57:02', '2025-09-21 19:57:02'),
(10, 'ksfdskj', 'jfksj', 'fdksjf', 'gambar/STeg3NEZPvS2j0kkr5U8DFTLbYJHe3TRzSL2oBy0.jpg', 1, '2025-09-21 19:59:04', '2025-09-21 19:59:04'),
(11, 'jamal', 'sepudin', 'nugroho', 'gambar/0LMXUTAp0bNtJnAslb28v4iNHak34uCkf6rVPZLa.jpg', 1, '2025-09-21 19:59:52', '2025-09-21 19:59:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_02_12_080638_create_doctors_table', 1),
(5, '2025_02_14_013509_create_services_table', 1),
(6, '2025_02_14_013532_create_clients_table', 1),
(7, '2025_02_14_013637_create_abouts_table', 1),
(8, '2025_02_14_013645_create_contacts_table', 1),
(9, '2025_02_14_015628_create_service_schedules_table', 1),
(10, '2025_02_14_020919_create_detail_service_schedules_table', 1),
(11, '2025_02_14_023553_create_testimonials_table', 1),
(12, '2025_02_14_013446_create_service_table', 2),
(13, '2025_05_07_074348_create_hero_table', 3),
(14, '2025_05_07_080039_create_swiper_slide_table', 4),
(15, '2026_02_02_031506_create_registraons_table', 5),
(16, '2026_02_02_031506_create_registrations_table', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `obat`
--

CREATE TABLE `obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_obat` varchar(150) DEFAULT NULL,
  `komposisi` text DEFAULT NULL,
  `id_bentuk_obat` bigint(20) UNSIGNED DEFAULT NULL,
  `id_satuan_obat` bigint(20) UNSIGNED DEFAULT NULL,
  `id_golongan_obat` bigint(20) UNSIGNED DEFAULT NULL,
  `id_produsen` bigint(20) UNSIGNED DEFAULT NULL,
  `tgl_kadaluwarsa` date DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `stok` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `obat`
--

INSERT INTO `obat` (`id`, `nama_obat`, `komposisi`, `id_bentuk_obat`, `id_satuan_obat`, `id_golongan_obat`, `id_produsen`, `tgl_kadaluwarsa`, `harga_jual`, `stok`, `created_at`, `updated_at`) VALUES
(3, 'Tolak Aning', 'Rempah Rempah', 1, 1, 1, 1, '2026-01-26', 3000, 100, '2026-01-25 19:53:32', '2026-02-22 06:04:28'),
(4, 'Bandrek Bajigur', 'Air Berkah Mamang Gufron', 1, 1, 1, 1, '2030-06-26', 15000, 10, '2026-01-26 00:21:07', '2026-02-22 06:05:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produsen`
--

CREATE TABLE `produsen` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produsen` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produsen`
--

INSERT INTO `produsen` (`id`, `produsen`, `created_at`, `updated_at`) VALUES
(1, 'PT SIDO MUNCUL', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `recipes`
--

CREATE TABLE `recipes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_examination` bigint(20) UNSIGNED NOT NULL,
  `id_obat` bigint(20) UNSIGNED NOT NULL,
  `dosis` varchar(255) NOT NULL,
  `aturan_pakai` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_pendaftaran` varchar(255) NOT NULL,
  `id_client` bigint(20) UNSIGNED NOT NULL,
  `id_doctor` bigint(20) UNSIGNED NOT NULL,
  `tgl_pendaftaran` datetime NOT NULL,
  `nama_poli` varchar(255) NOT NULL,
  `waktu_pelayanan` varchar(11) NOT NULL,
  `jenis_pembiayaan` enum('Umum','BPJS','Asuransi') NOT NULL,
  `biaya_pendaftaran` int(11) NOT NULL DEFAULT 0,
  `biaya_layanan` int(11) NOT NULL DEFAULT 0,
  `keluhan` text DEFAULT NULL,
  `status_pendaftaran` enum('Selesai','Batal') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `satuan_obat`
--

CREATE TABLE `satuan_obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `satuan_obat` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `satuan_obat`
--

INSERT INTO `satuan_obat` (`id`, `satuan_obat`, `created_at`, `updated_at`) VALUES
(1, 'liter', '2025-06-10 01:01:43', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `service`
--

CREATE TABLE `service` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `poli` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `poli` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `poli`, `deskripsi`, `created_at`, `updated_at`) VALUES
(3, 'poli kesehatan jamal jmk', 'jamal anggota jmk48 cihuyyy', '2025-08-21 21:05:35', '2025-08-21 21:06:03'),
(8, 'sdkdskjfsdkjfskljdfsafdsfsd', 'fljk', '2025-08-21 21:13:02', '2025-08-21 21:18:05'),
(9, 'jamal poli', '-', '2025-09-14 19:37:40', '2025-09-14 19:37:40'),
(11, 'jamal kotak amal', '-', '2025-09-14 19:38:20', '2025-09-14 19:38:20'),
(12, 'poli gamai', '-', '2025-09-14 19:39:45', '2025-09-14 19:39:45'),
(13, 'jawa', 'iuy7t6re4tdryuguhkj', '2025-09-14 21:33:16', '2025-09-14 21:33:16'),
(14, 'poli gami gemini', 'dskjflaksjfkljs', '2025-09-15 00:09:35', '2025-09-15 00:09:35'),
(15, 'dsfasd', 'dfsdafsdfd', '2025-09-15 00:11:45', '2025-09-15 00:11:45'),
(16, 'koto', 'fdsafdsfdsafdsafdsfdsa', '2025-09-15 00:16:47', '2025-09-15 00:16:47'),
(17, 'pali polil', 'fkjsdklfajdskjfslkdj', '2025-09-15 00:19:18', '2025-09-15 00:19:18'),
(18, 'janji jiwa', 'jfdskjfkalsdjfklsjflkjs', '2025-09-15 00:20:50', '2025-09-15 00:20:50'),
(19, 'pali 1', 'jdkfjksdfjsdlkjf', '2025-09-15 00:23:22', '2025-09-15 00:23:22'),
(20, 'fdksafjsdlkj', 'fjskjfksdjfkl', '2025-09-15 00:27:43', '2025-09-15 00:27:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_schedules`
--

CREATE TABLE `service_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_layanan` bigint(20) UNSIGNED NOT NULL,
  `id_dokter` bigint(20) UNSIGNED NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `foto1` varchar(255) DEFAULT NULL,
  `foto2` varchar(255) DEFAULT NULL,
  `foto3` varchar(255) DEFAULT NULL,
  `foto4` varchar(255) DEFAULT NULL,
  `foto5` varchar(255) DEFAULT NULL,
  `biaya_layanan` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_schedules`
--

INSERT INTO `service_schedules` (`id`, `id_layanan`, `id_dokter`, `nama_layanan`, `foto1`, `foto2`, `foto3`, `foto4`, `foto5`, `biaya_layanan`, `created_at`, `updated_at`) VALUES
(2, 3, 17, 'layana', 'service_schedules/lUcKgcXsjaeG3EXLlQBRJxyIeudwUAypkgmKhvw1.jpg', 'service_schedules/KqH8ovdDzW4Z3N9xmb5fYVAeVHyFlHcfcu3w69oK.jpg', 'service_schedules/ywkOMFt04wkiW6JOjAf8ojBH74Y7WZ8FEPp91m3f.jpg', 'service_schedules/sM0kSzrAC0ZjhVGUNHgcdE2qpDWoiVgfsFfN8lsE.jpg', 'service_schedules/mDgs72jw9N8IjIAJkwc3nH93uuFJQszUTjXdfcaf.jpg', 1000000, '2025-09-14 19:07:38', '2025-10-19 19:04:44'),
(3, 8, 17, 'jfdkldskjfklsd', 'service_schedules/Pkk7WQfJS4WVbF9WoGp0l3gbCOa7CYXbVQmfisLY.png', 'service_schedules/7HJ4i4bC7C4mTr5GA0kfBunEO0DsEUfewI1fbsAk.jpg', NULL, NULL, NULL, 10000, '2025-09-14 19:17:09', '2025-10-19 19:41:32'),
(4, 11, 19, 'kjfksjafksdj', 'service_schedules/aOOQGhik2OiiU1EyIX4fhiyOYr5HmluwdNyIUfW8.png', NULL, NULL, NULL, NULL, 90000000, '2025-09-14 19:38:20', '2025-09-14 19:38:20'),
(5, 12, 20, 'ayam', 'service_schedules/fRUW1s27QSmLBoZKjT09n4Rgn5HlCIiV8q4Fs65p.png', NULL, NULL, NULL, NULL, 90000, '2025-09-14 19:39:45', '2025-09-14 19:39:45'),
(6, 12, 20, 'fjsdlkdslkjflaksfj', 'service_schedules/rGRxwEwshljtH754gOsLVAanE0KpmmZipd9eGoqr.jpg', 'service_schedules/IYHFUie0pYR8vxVVFkwYOSqNeNphjWF7ielYCLFl.jpg', 'service_schedules/fkcEKaCyf07Y6fliDNGkv9oL7mLLEXDrzY1jXOTj.jpg', 'service_schedules/WCTeylCs0SmL99WEpg5KmdGAsGH77WJMp6IlZvlc.jpg', 'service_schedules/ilpsuYPp386mAaRbnv8lTysXUVTLYyb5AWdI05mX.jpg', 1000, '2025-09-14 19:46:25', '2025-09-14 19:46:25'),
(7, 3, 17, 'dsafds', 'service_schedules/Xv6vS1A7wY5tPi5znojOqHByX5iIR3IPvzfYLuTk.jpg', NULL, NULL, NULL, NULL, 2465, '2025-09-15 00:11:21', '2025-09-15 00:11:21'),
(10, 3, 17, 'layana', 'service_schedules/GBkGIU80CY8xQQrl8sVUBNUXIBuA5DXsE3KPblaL.jpg', 'service_schedules/GmGvxW7MzYGDbRW7ACrtOmXSrvk9Dl9mFSp8P42d.jpg', 'service_schedules/fHDOR3w2qsIep20157jvE6VZGZZFNgXJf54C8mGr.jpg', NULL, NULL, 90000, '2025-10-12 19:39:48', '2025-10-12 19:39:48'),
(12, 16, 20, 'jjkk', 'service_schedules/eSemOdpdkdxRqL2HH0WoePe8wGjJQGGn5O5EFJ96.jpg', 'service_schedules/MAzZAH1YmgKFCJCTlJQDUHcbP2utEKSIMC19YaAd.jpg', NULL, NULL, NULL, 90000, '2025-10-12 20:48:18', '2025-10-19 20:02:22'),
(13, 3, 17, 'lana', 'service_schedules/1izXcVUfQt1Dt6sBMi0SUZa5EcgjGCChtFnPhYGU.jpg', 'service_schedules/iWHFlIQeVdo0tJ36p3p6jXqEf7gFobadIz6jHcA8.jpg', NULL, NULL, NULL, 10000, '2025-10-13 00:01:57', '2025-10-13 00:01:57'),
(14, 3, 17, 'layana', 'service_schedules/vg7g5ScwYQ1fPEu8MydhSU0s3OQ1ZI6kSrZdI141.png', 'service_schedules/ap4Rr4ayG6WKYUOWSXZOiui0xITPtLuzW6mcbKxH.jpg', 'service_schedules/jtsGTLwNWqBoVpWu6o9QCFsfUy3XswN0UF84qXAt.jpg', NULL, NULL, 9000, '2025-10-19 19:42:44', '2025-10-19 20:02:56'),
(15, 3, 17, 'layana', 'service_schedules/NSnsm9lTC1HRGD7PPN9aCeKOkG504ZeTDl9UvIGV.jpg', 'service_schedules/aeBpiDs1mFhBNd4cb8OiAXSuGijxH7Q60tqsPWzi.jpg', NULL, NULL, NULL, 9000, '2025-10-19 20:03:26', '2025-10-19 20:03:26'),
(16, 3, 17, 'layana', 'service_schedules/lOShzTbLwIoxNtFknyOP9ILtVFNZhJXUk6DkQCuC.jpg', 'service_schedules/LZICm7K9hM5yrMD2UpBnItpBzbIuxVV1mbRcOoec.jpg', NULL, NULL, NULL, 9000, '2025-10-19 20:08:58', '2025-10-19 20:08:58'),
(19, 19, 50, 'layana 1', 'service_schedules/2z566lAzaga9pbBjj3CioYXm7M1lvsIBneNZuuNC.jpg', 'service_schedules/3z56tej7yEkmch93wTVeSTaRJYi4bex748I4PTj1.png', 'service_schedules/SG1dkyDnOXl2aaFK9awaHselARZ6ixmeg9oYnapp.png', 'service_schedules/CSq7DNxy2vFLz7qbrAMtv8PqNrO4G2iHCrYzMHkr.jpg', NULL, 1000, '2025-11-10 00:29:38', '2025-11-16 21:00:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('vJfbxsIPGUJYm1dwlp5EmqPdTlzpAQqfTuWZe6fN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZTZleTRiRnBacGpwS05ueUJoTk15Y2FNcEhpQlh3ZDduWkVPYjFRYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jbGllbnQvcmVnaXN0ZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1772425522);

-- --------------------------------------------------------

--
-- Struktur dari tabel `swiper_slide`
--

CREATE TABLE `swiper_slide` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_client` bigint(20) UNSIGNED NOT NULL,
  `id_service_schedules` bigint(20) UNSIGNED NOT NULL,
  `testimoni` varchar(255) NOT NULL,
  `tgl` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','apoteker','dokter','kasir','owner','resepsionis') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `beli_obat`
--
ALTER TABLE `beli_obat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_distributor` (`id_distributor`);

--
-- Indeks untuk tabel `bentuk_obat`
--
ALTER TABLE `bentuk_obat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_no_hp_unique` (`no_hp`),
  ADD UNIQUE KEY `clients_email_unique` (`email`);

--
-- Indeks untuk tabel `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contacts_email_unique` (`email`);

--
-- Indeks untuk tabel `detail_beli_obat`
--
ALTER TABLE `detail_beli_obat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_beli` (`id_beli`),
  ADD KEY `id_obat` (`id_obat`);

--
-- Indeks untuk tabel `detail_service_schedules`
--
ALTER TABLE `detail_service_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_service_schedules_id_service_schedules_foreign` (`id_service_schedules`);

--
-- Indeks untuk tabel `distributor`
--
ALTER TABLE `distributor`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `examinations`
--
ALTER TABLE `examinations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `examinations_id_registration_foreign` (`id_registration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `golongan_obat`
--
ALTER TABLE `golongan_obat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hero`
--
ALTER TABLE `hero`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_bentuk_obat` (`id_bentuk_obat`),
  ADD KEY `id_satuan_obat` (`id_satuan_obat`),
  ADD KEY `id_golongan_obat` (`id_golongan_obat`),
  ADD KEY `id_produsen` (`id_produsen`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `produsen`
--
ALTER TABLE `produsen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipes_id_examination_foreign` (`id_examination`),
  ADD KEY `recipes_id_obat_foreign` (`id_obat`);

--
-- Indeks untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registrations_nama_poli_unique` (`nama_poli`),
  ADD KEY `registrations_id_client_foreign` (`id_client`),
  ADD KEY `registrations_id_doctor_foreign` (`id_doctor`);

--
-- Indeks untuk tabel `satuan_obat`
--
ALTER TABLE `satuan_obat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_poli_unique` (`poli`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_poli_unique` (`poli`);

--
-- Indeks untuk tabel `service_schedules`
--
ALTER TABLE `service_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_schedules_id_layanan_foreign` (`id_layanan`),
  ADD KEY `service_schedules_id_dokter_foreign` (`id_dokter`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `swiper_slide`
--
ALTER TABLE `swiper_slide`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_id_client_foreign` (`id_client`),
  ADD KEY `testimonials_id_service_schedules_foreign` (`id_service_schedules`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `beli_obat`
--
ALTER TABLE `beli_obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `bentuk_obat`
--
ALTER TABLE `bentuk_obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_beli_obat`
--
ALTER TABLE `detail_beli_obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `detail_service_schedules`
--
ALTER TABLE `detail_service_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT untuk tabel `distributor`
--
ALTER TABLE `distributor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `examinations`
--
ALTER TABLE `examinations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `golongan_obat`
--
ALTER TABLE `golongan_obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `hero`
--
ALTER TABLE `hero`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `obat`
--
ALTER TABLE `obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `produsen`
--
ALTER TABLE `produsen`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `satuan_obat`
--
ALTER TABLE `satuan_obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `service`
--
ALTER TABLE `service`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `service_schedules`
--
ALTER TABLE `service_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `swiper_slide`
--
ALTER TABLE `swiper_slide`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `beli_obat`
--
ALTER TABLE `beli_obat`
  ADD CONSTRAINT `beli_obat_ibfk_1` FOREIGN KEY (`id_distributor`) REFERENCES `distributor` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_beli_obat`
--
ALTER TABLE `detail_beli_obat`
  ADD CONSTRAINT `detail_beli_obat_ibfk_1` FOREIGN KEY (`id_beli`) REFERENCES `beli_obat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_beli_obat_ibfk_2` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_service_schedules`
--
ALTER TABLE `detail_service_schedules`
  ADD CONSTRAINT `detail_service_schedules_id_service_schedules_foreign` FOREIGN KEY (`id_service_schedules`) REFERENCES `service_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `examinations`
--
ALTER TABLE `examinations`
  ADD CONSTRAINT `examinations_id_registration_foreign` FOREIGN KEY (`id_registration`) REFERENCES `registrations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `obat`
--
ALTER TABLE `obat`
  ADD CONSTRAINT `obat_ibfk_1` FOREIGN KEY (`id_bentuk_obat`) REFERENCES `bentuk_obat` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `obat_ibfk_2` FOREIGN KEY (`id_satuan_obat`) REFERENCES `satuan_obat` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `obat_ibfk_3` FOREIGN KEY (`id_golongan_obat`) REFERENCES `golongan_obat` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `obat_ibfk_4` FOREIGN KEY (`id_produsen`) REFERENCES `produsen` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_id_examination_foreign` FOREIGN KEY (`id_examination`) REFERENCES `examinations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `recipes_id_obat_foreign` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `registrations_id_doctor_foreign` FOREIGN KEY (`id_doctor`) REFERENCES `doctors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `service_schedules`
--
ALTER TABLE `service_schedules`
  ADD CONSTRAINT `service_schedules_id_dokter_foreign` FOREIGN KEY (`id_dokter`) REFERENCES `doctors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `service_schedules_id_layanan_foreign` FOREIGN KEY (`id_layanan`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_id_client_foreign` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `testimonials_id_service_schedules_foreign` FOREIGN KEY (`id_service_schedules`) REFERENCES `service_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
