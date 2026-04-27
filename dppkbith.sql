-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Agu 2025 pada 14.26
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
-- Database: `dppkbith`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `baduta`
--

CREATE TABLE `baduta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penduduk_nik` varchar(16) NOT NULL,
  `penduduk_ibu_nik` varchar(16) NOT NULL,
  `jumlah_anak_kandung` int(11) NOT NULL,
  `tanggal_lahir_anak_terakhir` date NOT NULL,
  `berat_badan` decimal(5,2) NOT NULL,
  `tinggi_badan` decimal(5,2) NOT NULL,
  `urutan_anak` int(11) NOT NULL,
  `umur_kehamilan_saat_lahir` int(11) NOT NULL,
  `menggunakan_alat_kontrasepsi` text DEFAULT NULL,
  `sumber_air_minum` text DEFAULT NULL,
  `fasilitas_BAB` text DEFAULT NULL,
  `asi_eksklusif` text DEFAULT NULL,
  `imunisasi_hepatitis_B` text DEFAULT NULL,
  `imunisasi_bcg` text DEFAULT NULL,
  `imunisasi_polio_tetes_1` text DEFAULT NULL,
  `imunisasi_dpt_hb_hib_1` text DEFAULT NULL,
  `imunisasi_polio_tetes_2` text DEFAULT NULL,
  `imunisasi_rota_virus_1` text DEFAULT NULL,
  `imunisasi_pcv_1` text DEFAULT NULL,
  `imunisasi_dpt_hb_hib_2` text DEFAULT NULL,
  `imunisasi_polio_tetes_3` text DEFAULT NULL,
  `imunisasi_rota_virus_2` text DEFAULT NULL,
  `imunisasi_pcv_2` text DEFAULT NULL,
  `imunisasi_dpt_hb_hib_3` text DEFAULT NULL,
  `imunisasi_polio_tetes_4` text DEFAULT NULL,
  `imunisasi_rota_virus_3` text DEFAULT NULL,
  `imunisasi_polio_suntik_ipv_1` text DEFAULT NULL,
  `imunisasi_campak_rubella_mr` text DEFAULT NULL,
  `imunisasi_polio_suntik_ipv_2` text DEFAULT NULL,
  `imunisasi_pcv_3` text DEFAULT NULL,
  `meerokok_terpapar` text DEFAULT NULL,
  `mengisi_KKA_status` varchar(255) DEFAULT NULL,
  `mengisi_KKA_detail` varchar(255) DEFAULT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `kehadiran_posyandu` text DEFAULT NULL,
  `penyuluhan_KIE` text DEFAULT NULL,
  `fasilitas_bantuan_sosial` text DEFAULT NULL,
  `stunting` text NOT NULL,
  `metode_kb` text NOT NULL,
  `niktpk` varchar(255) NOT NULL,
  `noasuh` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `baduta`
--

INSERT INTO `baduta` (`id`, `penduduk_nik`, `penduduk_ibu_nik`, `jumlah_anak_kandung`, `tanggal_lahir_anak_terakhir`, `berat_badan`, `tinggi_badan`, `urutan_anak`, `umur_kehamilan_saat_lahir`, `menggunakan_alat_kontrasepsi`, `sumber_air_minum`, `fasilitas_BAB`, `asi_eksklusif`, `imunisasi_hepatitis_B`, `imunisasi_bcg`, `imunisasi_polio_tetes_1`, `imunisasi_dpt_hb_hib_1`, `imunisasi_polio_tetes_2`, `imunisasi_rota_virus_1`, `imunisasi_pcv_1`, `imunisasi_dpt_hb_hib_2`, `imunisasi_polio_tetes_3`, `imunisasi_rota_virus_2`, `imunisasi_pcv_2`, `imunisasi_dpt_hb_hib_3`, `imunisasi_polio_tetes_4`, `imunisasi_rota_virus_3`, `imunisasi_polio_suntik_ipv_1`, `imunisasi_campak_rubella_mr`, `imunisasi_polio_suntik_ipv_2`, `imunisasi_pcv_3`, `meerokok_terpapar`, `mengisi_KKA_status`, `mengisi_KKA_detail`, `longitude`, `latitude`, `kehadiran_posyandu`, `penyuluhan_KIE`, `fasilitas_bantuan_sosial`, `stunting`, `metode_kb`, `niktpk`, `noasuh`, `created_at`, `updated_at`) VALUES
(1, '2882837777777777', '7373738888888888', 2, '2022-01-03', 20.00, 25.00, 2, 29, 'Ya', 'Ledeng/PAM', 'Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL', 'Tidak', 'Ya', 'Ya', 'Ya', 'Ya', 'Ya', 'Ya', 'Tidak', 'Ya', 'Ya', 'Tidak', 'Ya', 'Ya', 'Tidak', 'Ya', 'Ya', 'Ya', 'Ya', NULL, 'Tidak', 'Ya', 'tidak_sesuai', 119.6244050, -4.0420120, 'Ya', 'Ya, perorang', 'Ya, sedang di proses', 'Ya', 'Pil KB', '2233664778888888', '+6282345678999', '2025-08-28 04:25:42', '2025-08-28 04:25:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bantuan_requests`
--

CREATE TABLE `bantuan_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_nik` varchar(20) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `status` enum('pending','diproses','selesai') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bumil`
--

CREATE TABLE `bumil` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penduduk_nik` varchar(16) NOT NULL,
  `usia_kehamilan` int(11) NOT NULL,
  `TUF` int(11) DEFAULT NULL,
  `jumlah_anak_kandung` int(11) NOT NULL,
  `tgl_lahir_ank_terakhir` date NOT NULL,
  `tinggi_badan` int(11) NOT NULL,
  `berat_badan_sebelum_hamil` decimal(5,2) NOT NULL,
  `berat_badan_saat_ini` decimal(5,2) NOT NULL,
  `indeks_massa_tubuh` decimal(5,2) NOT NULL,
  `kadar_hemoglobin` decimal(5,2) NOT NULL,
  `LILA` decimal(5,2) NOT NULL,
  `riwayat_penyakit` text DEFAULT NULL,
  `sudah_dapat_info_kontrasepsi` varchar(255) DEFAULT NULL,
  `metode_kontrasepsi_dipilih` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metode_kontrasepsi_dipilih`)),
  `menggunakan_alat_kontrasepsi` varchar(255) DEFAULT NULL,
  `meerokok_terpapar` varchar(255) DEFAULT NULL,
  `sumber_air_minum` varchar(255) DEFAULT NULL,
  `fasilitas_BAB` varchar(255) DEFAULT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `mendapatkan_tablet_tambah_darah` varchar(255) DEFAULT NULL,
  `meminum_table_tambah_darah` varchar(255) DEFAULT NULL,
  `penyuluhan_KIE` varchar(255) DEFAULT NULL,
  `fasilitas_layanan_rujukan` varchar(255) DEFAULT NULL,
  `fasilitas_bantuan_sosial` varchar(255) DEFAULT NULL,
  `stunting` varchar(255) NOT NULL,
  `niktpk` varchar(16) NOT NULL,
  `taksiran_berat_janin` decimal(8,2) DEFAULT NULL,
  `taksiran_berat_janin_diukur` varchar(255) DEFAULT NULL,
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
-- Struktur dari tabel `catin`
--

CREATE TABLE `catin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik_catin1` varchar(16) NOT NULL,
  `nik_catin2` varchar(16) NOT NULL,
  `tanggal_kunjungan` date DEFAULT NULL,
  `tanggal_pernikahan` date NOT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `tempat_pemeriksaan` varchar(255) DEFAULT NULL,
  `tinggi_badan` int(11) NOT NULL,
  `berat_badan` int(11) NOT NULL,
  `indeks_massa_tubuh` decimal(5,2) NOT NULL,
  `pemeriksaan_hb` enum('Ya','Tidak') DEFAULT NULL,
  `kadar_hemoglobin` int(11) DEFAULT NULL,
  `LILA` int(11) NOT NULL,
  `menggunakan_alat_kontrasepsi` varchar(255) DEFAULT NULL,
  `catin_wanita_merokok_terpapar` varchar(255) DEFAULT NULL,
  `catin_pria_merokok_terpapar` varchar(255) DEFAULT NULL,
  `sumber_air_minum` varchar(255) DEFAULT NULL,
  `fasilitas_BAB` varchar(255) DEFAULT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `mendapatkan_tablet_tambah_darah` varchar(255) DEFAULT NULL,
  `meminum_tablet_tambah_darah` varchar(255) DEFAULT NULL,
  `suplemen_makanan` varchar(255) DEFAULT NULL,
  `penyuluhan_KIE` varchar(255) DEFAULT NULL,
  `fasilitas_layanan_rujukan` varchar(255) DEFAULT NULL,
  `fasilitas_bantuan_sosial` varchar(255) DEFAULT NULL,
  `niktpk` varchar(255) NOT NULL,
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
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penduduk_nik` varchar(16) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `berat_badan` double NOT NULL,
  `tinggi_badan` double NOT NULL,
  `menggunakan_alat_kontrasepsi` varchar(255) DEFAULT NULL,
  `sumber_air_minum` varchar(255) DEFAULT NULL,
  `asi_eksklusif` varchar(255) DEFAULT NULL,
  `imunisasi_hepatitis_B` varchar(255) DEFAULT NULL,
  `merokok_terpapar` varchar(255) DEFAULT NULL,
  `mengisi_KKA` varchar(255) DEFAULT NULL,
  `kehadiran_posyandu` varchar(255) DEFAULT NULL,
  `penyuluhan_KIE` varchar(255) DEFAULT NULL,
  `fasilitas_bantuan_sosial` varchar(255) DEFAULT NULL,
  `status_stunting` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjunganbumil`
--

CREATE TABLE `kunjunganbumil` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penduduk_nik` varchar(16) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `usia_kehamilan` int(11) NOT NULL,
  `TUF` int(11) NOT NULL,
  `tinggi_badan` int(11) NOT NULL,
  `berat_badan_sebelum_hamil` int(11) NOT NULL,
  `berat_badan_saat_ini` int(11) NOT NULL,
  `indeks_massa_tubuh` decimal(5,2) NOT NULL,
  `kadar_hemoglobin` decimal(5,2) NOT NULL,
  `LILA` decimal(5,2) NOT NULL,
  `menggunakan_alat_kontrasepsi` varchar(255) DEFAULT NULL,
  `sumber_air_minum` varchar(255) DEFAULT NULL,
  `fasilitas_BAB` varchar(255) DEFAULT NULL,
  `meerokok_terpapar` varchar(255) DEFAULT NULL,
  `mendapatkan_tablet_tambah_darah` varchar(255) DEFAULT NULL,
  `meminum_table_tambah_darah` varchar(255) DEFAULT NULL,
  `penyuluhan_KIE` varchar(255) DEFAULT NULL,
  `fasilitas_layanan_rujukan` varchar(255) DEFAULT NULL,
  `fasilitas_bantuan_sosial` varchar(255) DEFAULT NULL,
  `stunting` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan_k_b_s`
--

CREATE TABLE `layanan_k_b_s` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `metode_kb` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `penduduk_nik` varchar(16) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `login`
--

CREATE TABLE `login` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `manajemens`
--

CREATE TABLE `manajemens` (
  `NIK` varchar(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kecamatan` varchar(255) NOT NULL,
  `kelurahan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `manajemens`
--

INSERT INTO `manajemens` (`NIK`, `nama`, `kecamatan`, `kelurahan`, `created_at`, `updated_at`) VALUES
('2233664778888888', 'Mariani', 'Bacukiki', 'Lemoe', '2025-08-28 04:21:51', '2025-08-28 04:21:51'),
('2727272727272727', 'Super Admin', 'Kecamatan Super', 'Kelurahan Super', '2025-08-28 04:20:40', '2025-08-28 04:20:40'),
('9999999999999999', 'DPPKB Kota Parepare', 'Bacukiki Barat', 'Bumi Harapan', '2025-08-28 04:20:40', '2025-08-28 04:20:40');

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
(1, '0000_12_31_235959_create_manajemens_table', 1),
(2, '0001_01_01_000000_create_users_table', 1),
(3, '0001_01_01_000001_create_cache_table', 1),
(4, '0001_01_01_000002_create_jobs_table', 1),
(5, '2024_04_25_051340_create_penduduk_table', 1),
(6, '2025_04_22_094531_create_login_table', 1),
(7, '2025_04_23_235243_create_permission_tables', 1),
(8, '2025_04_25_050844_create_baduta_table', 1),
(9, '2025_04_25_051102_create_bumil_table', 1),
(10, '2025_04_25_051114_create_catin_table', 1),
(11, '2025_04_25_051252_create_pasca_persalinan_table', 1),
(12, '2025_04_29_101912_create__t_p_k_table', 1),
(13, '2025_04_29_102057_create_add_role_to_user_table', 1),
(14, '2025_05_01_173156_update_no_hp_nullable_in_penduduk', 1),
(15, '2025_05_07_145323_create_pandugenre_table', 1),
(16, '2025_05_08_070226_create_kunjungan_table', 1),
(17, '2025_05_08_085307_create_pandugenrekunjungans_table', 1),
(18, '2025_05_08_194256_create_kunjunganbumil_table', 1),
(19, '2025_05_14_164255_create_news_table', 1),
(20, '2025_05_15_003153_create_layanan_k_b_s_table', 1),
(21, '2025_05_25_095246_create_bantuan_requests_table', 1),
(22, '2025_05_26_211233_add_external_link_to_news_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `news`
--

CREATE TABLE `news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `videoUrl` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `external_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pandugenre_kunjungans`
--

CREATE TABLE `pandugenre_kunjungans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(16) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `berat_badan` double NOT NULL,
  `panjang_badan` double DEFAULT NULL,
  `lingkar_kepala` double DEFAULT NULL,
  `lingkar_lengan` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pandu_genres`
--

CREATE TABLE `pandu_genres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(16) NOT NULL,
  `tinggi_badan` decimal(5,2) DEFAULT NULL,
  `berat_badan` decimal(5,2) DEFAULT NULL,
  `panjang_badan` decimal(5,2) DEFAULT NULL,
  `lingkar_kepala` decimal(5,2) DEFAULT NULL,
  `lingkar_lengan` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasca_persalinan`
--

CREATE TABLE `pasca_persalinan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penduduk_nik` varchar(16) NOT NULL,
  `tanggal_persalinan` date NOT NULL,
  `tempat_persalinan` text NOT NULL,
  `penolong_persalinan` text NOT NULL,
  `cara_persalinan` text NOT NULL,
  `keadaan_bayi` text NOT NULL,
  `menggunakan_alat_kontrasepsi` text DEFAULT NULL,
  `metode_kb` text DEFAULT NULL,
  `alasan_ber_kb` text DEFAULT NULL,
  `alasan_tidak_kb` text DEFAULT NULL,
  `meerokok_terpapar` text DEFAULT NULL,
  `sumber_air_minum` text DEFAULT NULL,
  `fasilitas_BAB` text DEFAULT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `mendapatkan_tablet_tambah_darah` text DEFAULT NULL,
  `meminum_table_tambah_darah` text DEFAULT NULL,
  `penyuluhan_KIE` text DEFAULT NULL,
  `fasilitas_layanan_rujukan` text DEFAULT NULL,
  `niktpk` varchar(255) NOT NULL,
  `komplikasi_nifas` varchar(255) DEFAULT NULL,
  `komplikasi_detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`komplikasi_detail`)),
  `komplikasi_lainnya` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Struktur dari tabel `penduduk`
--

CREATE TABLE `penduduk` (
  `nik` varchar(16) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `kelurahan` varchar(255) NOT NULL,
  `kecamatan` enum('Ujung','Bacukiki','Bacukiki Barat','Soreang') NOT NULL,
  `RT` varchar(255) NOT NULL,
  `RW` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `kategori` enum('CATIN','BUMIL','BADUTA','Pasca Persalinan','Penduduk') NOT NULL,
  `niktpk` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penduduk`
--

INSERT INTO `penduduk` (`nik`, `nama`, `jenis_kelamin`, `agama`, `tanggal_lahir`, `kelurahan`, `kecamatan`, `RT`, `RW`, `alamat`, `no_hp`, `kategori`, `niktpk`, `created_at`, `updated_at`) VALUES
('2882837777777777', 'baduta stunting', 'Perempuan', 'Islam', '2024-11-11', 'Lompoe', 'Bacukiki', '2', '2', 'jl. kemerdekaan', '+6282345677889', 'BADUTA', '2233664778888888', '2025-08-28 04:24:05', '2025-08-28 04:24:05'),
('7373738888888888', 'IBU BADUTA', 'Perempuan', 'Islam', '1995-11-11', 'Labukkang', 'Ujung', '2', '2', 'JL. KEMERDEKAAN', '+6282345678999', 'Penduduk', '2233664778888888', '2025-08-28 04:24:36', '2025-08-28 04:24:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-08-28 04:20:39', '2025-08-28 04:20:39'),
(2, 'TPK', 'web', '2025-08-28 04:20:40', '2025-08-28 04:20:40'),
(3, 'superadmin', 'web', '2025-08-28 04:20:40', '2025-08-28 04:20:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('Uz9w72DUZwxKhfX3lj8rtfQ6dtOTBPBnaDHY1VLY', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36 Edg/139.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS3Y4UnV1VHR6MDRhek5MSVRuNFgxbW0yOEpBc3AxNWZPV3NpTjJ0WCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MztzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0NToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2JhZHV0YS8yODgyODM3Nzc3Nzc3Nzc3Ijt9fQ==', 1756383950);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `NIK` varchar(16) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `NIK`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '9999999999999999', 'DPPKB Kota Parepare', 'DPPKBKotaParepare@example.com', NULL, '$2y$12$hZTmtReboi63fbsbHTtGbO2kzOYntfolmUmX52/S/iWAaaqFeVcKK', NULL, '2025-08-28 04:20:40', '2025-08-28 04:20:40'),
(2, '2727272727272727', 'Super Admin', 'superadmin@example.com', NULL, '$2y$12$4FRWvwfSd/HJkQcGQPctDeAmpU4aSTKxukgo9/6b9lqd5W13XbPha', NULL, '2025-08-28 04:20:41', '2025-08-28 04:20:41'),
(3, '2233664778888888', 'Mariani', 'mariani@gmail.com', NULL, '$2y$12$0kJb3adkMXALrW7nGJGrcuRJ0apmtusAGQckoFNGyIC7yfm2I9H6C', NULL, '2025-08-28 04:21:52', '2025-08-28 04:21:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `_t_p_k`
--

CREATE TABLE `_t_p_k` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `NIK` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `kelurahan` varchar(255) NOT NULL,
  `kecamatan` enum('Ujung','Bacukiki','Bacukiki Barat','Soreang') NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `baduta`
--
ALTER TABLE `baduta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `baduta_penduduk_nik_foreign` (`penduduk_nik`),
  ADD KEY `baduta_penduduk_ibu_nik_foreign` (`penduduk_ibu_nik`);

--
-- Indeks untuk tabel `bantuan_requests`
--
ALTER TABLE `bantuan_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `bumil`
--
ALTER TABLE `bumil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bumil_penduduk_nik_foreign` (`penduduk_nik`);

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
-- Indeks untuk tabel `catin`
--
ALTER TABLE `catin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catin_nik_catin1_foreign` (`nik_catin1`),
  ADD KEY `catin_nik_catin2_foreign` (`nik_catin2`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indeks untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kunjungan_penduduk_nik_foreign` (`penduduk_nik`);

--
-- Indeks untuk tabel `kunjunganbumil`
--
ALTER TABLE `kunjunganbumil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kunjunganbumil_penduduk_nik_foreign` (`penduduk_nik`);

--
-- Indeks untuk tabel `layanan_k_b_s`
--
ALTER TABLE `layanan_k_b_s`
  ADD PRIMARY KEY (`id`),
  ADD KEY `layanan_k_b_s_penduduk_nik_foreign` (`penduduk_nik`);

--
-- Indeks untuk tabel `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `manajemens`
--
ALTER TABLE `manajemens`
  ADD PRIMARY KEY (`NIK`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pandugenre_kunjungans`
--
ALTER TABLE `pandugenre_kunjungans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pandugenre_kunjungans_nik_foreign` (`nik`);

--
-- Indeks untuk tabel `pandu_genres`
--
ALTER TABLE `pandu_genres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pandu_genres_nik_foreign` (`nik`);

--
-- Indeks untuk tabel `pasca_persalinan`
--
ALTER TABLE `pasca_persalinan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pasca_persalinan_penduduk_nik_foreign` (`penduduk_nik`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`nik`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_nik_foreign` (`NIK`);

--
-- Indeks untuk tabel `_t_p_k`
--
ALTER TABLE `_t_p_k`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `baduta`
--
ALTER TABLE `baduta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `bantuan_requests`
--
ALTER TABLE `bantuan_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bumil`
--
ALTER TABLE `bumil`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `catin`
--
ALTER TABLE `catin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kunjunganbumil`
--
ALTER TABLE `kunjunganbumil`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `layanan_k_b_s`
--
ALTER TABLE `layanan_k_b_s`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `login`
--
ALTER TABLE `login`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pandugenre_kunjungans`
--
ALTER TABLE `pandugenre_kunjungans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pandu_genres`
--
ALTER TABLE `pandu_genres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pasca_persalinan`
--
ALTER TABLE `pasca_persalinan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `_t_p_k`
--
ALTER TABLE `_t_p_k`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `baduta`
--
ALTER TABLE `baduta`
  ADD CONSTRAINT `baduta_penduduk_ibu_nik_foreign` FOREIGN KEY (`penduduk_ibu_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE,
  ADD CONSTRAINT `baduta_penduduk_nik_foreign` FOREIGN KEY (`penduduk_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bumil`
--
ALTER TABLE `bumil`
  ADD CONSTRAINT `bumil_penduduk_nik_foreign` FOREIGN KEY (`penduduk_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catin`
--
ALTER TABLE `catin`
  ADD CONSTRAINT `catin_nik_catin1_foreign` FOREIGN KEY (`nik_catin1`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE,
  ADD CONSTRAINT `catin_nik_catin2_foreign` FOREIGN KEY (`nik_catin2`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD CONSTRAINT `kunjungan_penduduk_nik_foreign` FOREIGN KEY (`penduduk_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kunjunganbumil`
--
ALTER TABLE `kunjunganbumil`
  ADD CONSTRAINT `kunjunganbumil_penduduk_nik_foreign` FOREIGN KEY (`penduduk_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `layanan_k_b_s`
--
ALTER TABLE `layanan_k_b_s`
  ADD CONSTRAINT `layanan_k_b_s_penduduk_nik_foreign` FOREIGN KEY (`penduduk_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pandugenre_kunjungans`
--
ALTER TABLE `pandugenre_kunjungans`
  ADD CONSTRAINT `pandugenre_kunjungans_nik_foreign` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pandu_genres`
--
ALTER TABLE `pandu_genres`
  ADD CONSTRAINT `pandu_genres_nik_foreign` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pasca_persalinan`
--
ALTER TABLE `pasca_persalinan`
  ADD CONSTRAINT `pasca_persalinan_penduduk_nik_foreign` FOREIGN KEY (`penduduk_nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_nik_foreign` FOREIGN KEY (`NIK`) REFERENCES `manajemens` (`NIK`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
