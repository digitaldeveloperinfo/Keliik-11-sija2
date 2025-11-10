    -- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Okt 2025 pada 05.04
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
  `no_hp` varchar(15) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `foto` varchar(255) NOT NULL,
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
-- Struktur dari tabel `detail_service_schedules`
--

CREATE TABLE `detail_service_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_service_schedules` bigint(20) UNSIGNED NOT NULL,
  `nama_hari` enum('senin','selasa','rabu','kamis','jumat') NOT NULL,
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
(18, 2, 'rabu', '08:54:00', '14:02:00', '2025-10-19 19:04:44', '2025-10-19 19:04:44'),
(19, 2, 'selasa', '15:42:00', '16:42:00', '2025-10-19 19:04:44', '2025-10-19 19:04:44'),
(20, 2, 'jumat', '09:05:00', '09:06:00', '2025-10-19 19:04:44', '2025-10-19 19:04:44'),
(21, 3, 'rabu', '07:38:00', '13:19:00', '2025-10-19 19:41:32', '2025-10-19 19:41:32'),
(24, 12, 'senin', '10:51:00', '13:53:00', '2025-10-19 20:02:22', '2025-10-19 20:02:22'),
(25, 14, 'selasa', '09:46:00', '09:48:00', '2025-10-19 20:02:56', '2025-10-19 20:02:56'),
(26, 14, 'selasa', '10:03:00', '12:06:00', '2025-10-19 20:02:56', '2025-10-19 20:02:56');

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
(49, 'udin bengkel', 'jawa', 'jawa', 'jawa', 'L', 'jawa', '0090', 'L', 'dokter/0gakm85lRuClPAxzSiu5A4kiiNuH6ZtN6HMl3kGT.png', 1, '2025-09-15 00:54:10', '2025-09-15 00:54:10');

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
(14, '2025_05_07_080039_create_swiper_slide_table', 4);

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
(15, 3, 17, 'layana', 'service_schedules/NSnsm9lTC1HRGD7PPN9aCeKOkG504ZeTDl9UvIGV.jpg', 'service_schedules/aeBpiDs1mFhBNd4cb8OiAXSuGijxH7Q60tqsPWzi.jpg', NULL, NULL, NULL, 9000, '2025-10-19 20:03:26', '2025-10-19 20:03:26');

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
('y1VYk73Bw9YvsdwHrVH9eNJ4mkjwmGE083BvG987', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjE4UlMwRnphdk1sVHpZTkRNTEF0REt1RFNLY3BPalBYcUhISFpVcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zY2hlZHVsZXMvY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1760929407);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `abouts`
--
ALTER TABLE `abouts`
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
-- Indeks untuk tabel `detail_service_schedules`
--
ALTER TABLE `detail_service_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_service_schedules_id_service_schedules_foreign` (`id_service_schedules`);

--
-- Indeks untuk tabel `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT untuk tabel `detail_service_schedules`
--
ALTER TABLE `detail_service_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
-- Ketidakleluasaan untuk tabel `detail_service_schedules`
--
ALTER TABLE `detail_service_schedules`
  ADD CONSTRAINT `detail_service_schedules_id_service_schedules_foreign` FOREIGN KEY (`id_service_schedules`) REFERENCES `service_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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
