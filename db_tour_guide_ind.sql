-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2026 at 10:54 AM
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
-- Database: `db_tour_guide_ind`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'admin naufal', 'muhammad.naufal6403@gmail.com', '$2y$10$/UVPOWDgNESBPLrtcbpNpOs2Q.8RLFSGSuvcboeg8DYb/GC6LwPyu', '2026-01-22 13:50:54'),
(2, 'admin fadly', 'fmomo85@gmail.com', '$2y$10$GQf32M4AJ1J1fvA5PsmNCOABJ8kyDae28VCpMwYYaVZdf9THeVfna', '2026-01-29 03:02:10');

-- --------------------------------------------------------

--
-- Table structure for table `admin_2fa_codes`
--

CREATE TABLE `admin_2fa_codes` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `code` varchar(6) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_2fa_sessions`
--

CREATE TABLE `admin_2fa_sessions` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `verified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_logs`
--

CREATE TABLE `admin_login_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `email_attempted` varchar(255) DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_login_logs`
--

INSERT INTO `admin_login_logs` (`id`, `admin_id`, `ip_address`, `status`, `email_attempted`, `timestamp`) VALUES
(1, 1, '::1', 'success', NULL, '2026-01-30 01:20:08'),
(2, 1, '::1', 'failed_password', NULL, '2026-01-30 01:20:15'),
(3, 1, '::1', 'success', NULL, '2026-01-30 01:20:30'),
(4, 1, '::1', 'success', NULL, '2026-01-30 01:31:13'),
(5, 1, '::1', 'success', NULL, '2026-01-30 01:39:32'),
(6, 1, '::1', 'success', NULL, '2026-01-31 09:22:00'),
(7, 1, '::1', 'success', NULL, '2026-01-31 09:35:01'),
(8, 1, '::1', 'success', NULL, '2026-01-31 14:39:11');

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `konten` longtext NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `status` varchar(50) DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `kategori`, `konten`, `penulis`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sejarah Rendang: Kuliner Terlezat Dunia', 'Kuliner Lokal', 'Rendang adalah masakan tradisional dari Minangkabau yang telah mendunia. Makanan ini dibuat dari daging (biasanya daging sapi) yang dimasak dengan santan dan rempah-rempah pilihan...', 'Admin', 'publish', '2026-01-22 14:22:03', '2026-01-28 06:26:56'),
(2, '7 Tempat Wajib Dikunjungi di Bukittinggi', 'Panduan Wisata', 'Bukittinggi adalah salah satu destinasi wisata utama di Sumatra Barat. Berikut adalah 7 tempat wajib dikunjungi saat berlibur ke Bukittinggi...', 'Admin', 'publish', '2026-01-22 14:22:03', '2026-01-28 06:26:11'),
(3, 'Tips Solo Traveling ke Sumatera Barat', 'Tips Travel', 'Sumatera Barat adalah destinasi yang sempurna untuk solo travelers. Dengan keamanan yang baik dan wisata yang menarik, berikut tips untuk perjalanan solo Anda...', 'Admin', 'publish', '2026-01-22 14:22:03', '2026-01-28 06:27:45'),
(4, 'Pantai Air Manis - Keindahan tersembunyi di padang', 'Budaya', 'Pantai Air Manis merupakan salah satu destinasi wisata pantai yang paling indah dan mempesona di Padang, Sumatera Barat. Terletak sekitar 25 kilometer dari pusat kota Padang, pantai ini menawarkan pemandangan laut yang menakjubkan dengan pasir putih yang lembut dan air yang jernih.\r\n\r\nKeunikan Pantai Air Manis:\r\n- Pasir pantai yang putih dan halus, sangat cocok untuk berjalan santai atau berbaring\r\n- Pemandangan matahari terbenam yang spektakuler di sore hari\r\n- Air laut yang hangat dan tenang, cocok untuk berenang keluarga\r\n- Terdapat batu-batu besar di sekitar pantai yang menambah keindahan alam\r\n- Vegetasi cemara yang rindang memberikan tempat berteduh alami\r\n\r\nFasilitas dan Amenitas:\r\nPantai Air Manis telah dilengkapi dengan berbagai fasilitas untuk kenyamanan pengunjung, termasuk:\r\n- Rumah makan dan warung kopi di tepi pantai\r\n- Tempat parkir yang luas\r\n- Kamar mandi dan fasilitas cuci kaki\r\n- Area bermain anak-anak\r\n- Pendopo untuk acara keluarga atau kelompok\r\n\r\nAktivitas yang Dapat Dilakukan:\r\n- Berenang dan bermain air\r\n- Berfoto dengan latar belakang pemandangan laut\r\n- Piknik keluarga di tepi pantai\r\n- Olahraga pantai seperti voli pantai\r\n- Menikmati hidangan seafood segar dari warung lokal\r\n\r\nWaktu Terbaik Berkunjung:\r\nWaktu terbaik mengunjungi Pantai Air Manis adalah pada musim kemarau (bulan Juni hingga September) ketika cuaca cerah dan ombak tidak terlalu besar. Namun, pantai ini indah dikunjungi sepanjang tahun.\r\n\r\nTips Berkunjung:\r\n- Datang pada pagi hari untuk menghindari keramaian\r\n- Bawa perlengkapan renang dan tabir surya\r\n- Jangan lupa membawa air minum yang cukup\r\n- Patuhi peraturan yang berlaku di pantai\r\n- Jaga kebersihan pantai dengan tidak meninggalkan sampah\r\n\r\nPantai Air Manis adalah destinasi yang sempurna untuk liburan bersama keluarga atau teman-teman. Nikmati keindahan alam Sumatera Barat yang menakjubkan di pantai ini!', 'Admin Guide Tour', 'publish', '2026-01-22 14:29:00', '2026-01-28 06:24:31');

-- --------------------------------------------------------

--
-- Table structure for table `bandara`
--

CREATE TABLE `bandara` (
  `id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `kota_id` int(11) NOT NULL,
  `nama_bandara` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kode_iata` varchar(10) DEFAULT NULL,
  `kode_icao` varchar(10) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bandara`
--

INSERT INTO `bandara` (`id`, `provinsi_id`, `kota_id`, `nama_bandara`, `deskripsi`, `kode_iata`, `kode_icao`, `alamat`, `latitude`, `longitude`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 57, 'International Minang Kabau', 'Bandara Internasional Minangkabau (BIM) berlokasi di Jalan Bandara Minangkabau, Desa Katapiang, Kecamatan Batang Anai, Kabupaten Padang Pariaman, Sumatera Barat, 25586. Bandara ini terletak sekitar 23 kilometer barat laut dari pusat kota Padang. \r\nBerikut adalah detail informasi alamat:\r\nAlamat Lengkap: Ketaping, Kec. Batang Anai, Kabupaten Padang Pariaman, Sumatera Barat.\r\nJalan: Jl. Raya Bandara Internasional Minangkabau / Jl. Mr. Sutan M. Rasyid.\r\nKode Pos: 25586. \r\nAkses menuju bandara dapat ditempuh menggunakan kendaraan pribadi, taksi, atau kereta api bandara dari pusat Kota Padang. ', 'PDG', 'WIEE', 'Jalan Bandara Minangkabau, Desa Katapiang, Kecamatan Batang Anai, Kabupaten Padang Pariaman, Sumatera Barat, 25586', -0.7890673, 100.2806414, 'aktif', '2026-01-31 05:15:56', '2026-01-31 05:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `bioskop`
--

CREATE TABLE `bioskop` (
  `id` int(11) NOT NULL,
  `id_perbelanjaan` int(11) NOT NULL,
  `nama_bioskop` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kota`
--

CREATE TABLE `kota` (
  `id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tipe` enum('Kota','Kabupaten') DEFAULT 'Kota',
  `slug` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `latitude` decimal(10,6) DEFAULT NULL,
  `longitude` decimal(10,6) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kota`
--

INSERT INTO `kota` (`id`, `provinsi_id`, `nama`, `tipe`, `slug`, `created_at`, `latitude`, `longitude`, `is_featured`) VALUES
(1, 2, 'Banda Aceh', 'Kota', 'banda-aceh', '2025-12-31 03:17:45', NULL, NULL, 0),
(2, 2, 'Sabang', 'Kota', 'sabang', '2025-12-31 03:17:45', NULL, NULL, 0),
(3, 2, 'Langsa', 'Kota', 'langsa', '2025-12-31 03:17:45', NULL, NULL, 0),
(4, 2, 'Lhokseumawe', 'Kota', 'lhokseumawe', '2025-12-31 03:17:45', NULL, NULL, 0),
(5, 2, 'Subulussalam', 'Kota', 'subulussalam', '2025-12-31 03:17:45', NULL, NULL, 0),
(6, 2, 'Aceh Selatan', 'Kabupaten', 'aceh-selatan', '2025-12-31 03:17:45', NULL, NULL, 0),
(7, 2, 'Aceh Tenggara', 'Kabupaten', 'aceh-tenggara', '2025-12-31 03:17:45', NULL, NULL, 0),
(8, 2, 'Aceh Timur', 'Kabupaten', 'aceh-timur', '2025-12-31 03:17:45', NULL, NULL, 0),
(9, 2, 'Aceh Tengah', 'Kabupaten', 'aceh-tengah', '2025-12-31 03:17:45', NULL, NULL, 0),
(10, 2, 'Aceh Barat', 'Kabupaten', 'aceh-barat', '2025-12-31 03:17:45', NULL, NULL, 0),
(11, 2, 'Aceh Besar', 'Kabupaten', 'aceh-besar', '2025-12-31 03:17:45', NULL, NULL, 0),
(12, 2, 'Pidie', 'Kabupaten', 'pidie', '2025-12-31 03:17:45', NULL, NULL, 0),
(13, 2, 'Aceh Utara', 'Kabupaten', 'aceh-utara', '2025-12-31 03:17:45', NULL, NULL, 0),
(14, 2, 'Simeulue', 'Kabupaten', 'simeule', '2025-12-31 03:17:45', NULL, NULL, 0),
(15, 2, 'Aceh Singkil', 'Kabupaten', 'aceh-singkil', '2025-12-31 03:17:45', NULL, NULL, 0),
(16, 2, 'Bireuen', 'Kabupaten', 'bireuen', '2025-12-31 03:17:45', NULL, NULL, 0),
(17, 2, 'Aceh Barat Daya', 'Kabupaten', 'aceh-barat-daya', '2025-12-31 03:17:45', NULL, NULL, 0),
(18, 2, 'Gayo Lues', 'Kabupaten', 'gayo-lues', '2025-12-31 03:17:45', NULL, NULL, 0),
(19, 2, 'Aceh Jaya', 'Kabupaten', 'aceh-jaya', '2025-12-31 03:17:45', NULL, NULL, 0),
(20, 2, 'Nagan Raya', 'Kabupaten', 'aceh-jaya', '2025-12-31 03:17:45', NULL, NULL, 0),
(21, 2, 'Aceh Tamiang', 'Kabupaten', 'aceh-tamiang', '2025-12-31 03:17:45', NULL, NULL, 0),
(22, 2, 'Bener Meriah', 'Kabupaten', 'bener-meriah', '2025-12-31 03:17:45', NULL, NULL, 0),
(23, 2, 'Pidie Jaya', 'Kabupaten', 'pidie-jaya', '2025-12-31 03:17:45', NULL, NULL, 0),
(24, 3, 'Medan', 'Kota', 'medan', '2025-12-31 03:55:12', NULL, NULL, 0),
(25, 3, 'Binjai', 'Kota', 'binjai', '2025-12-31 03:55:12', NULL, NULL, 0),
(26, 3, 'Pematangsiantar', 'Kota', 'pematangsiantar', '2025-12-31 03:55:12', NULL, NULL, 0),
(27, 3, 'Tebing Tinggi', 'Kota', 'tebing-tinggi', '2025-12-31 03:55:12', NULL, NULL, 0),
(28, 3, 'Sibolga', 'Kota', 'sibolga', '2025-12-31 03:55:12', NULL, NULL, 0),
(29, 3, 'Tanjung Balai', 'Kota', 'tanjung-balai', '2025-12-31 03:55:12', NULL, NULL, 0),
(30, 3, 'Padangsidempuan', 'Kota', 'padangsidempuan', '2025-12-31 03:55:12', NULL, NULL, 0),
(31, 3, 'Gunungsitoli', 'Kota', 'gunungsitoli', '2025-12-31 03:55:12', NULL, NULL, 0),
(32, 3, 'Asahan', 'Kabupaten', 'asahan', '2025-12-31 03:55:12', NULL, NULL, 0),
(33, 3, 'Batubara', 'Kabupaten', 'batubara', '2025-12-31 03:55:12', NULL, NULL, 0),
(34, 3, 'Dairi', 'Kabupaten', 'dairi', '2025-12-31 03:55:12', NULL, NULL, 0),
(35, 3, 'Deli Serdang', 'Kabupaten', 'deli-serdang', '2025-12-31 03:55:12', NULL, NULL, 0),
(36, 3, 'Humbang Hasundutan', 'Kabupaten', 'humbang-hasundutan', '2025-12-31 03:55:12', NULL, NULL, 0),
(37, 3, 'Karo', 'Kabupaten', 'karo', '2025-12-31 03:55:12', NULL, NULL, 0),
(38, 3, 'Labuhanbatu', 'Kabupaten', 'labuhanbatu', '2025-12-31 03:55:12', NULL, NULL, 0),
(39, 3, 'Labuhanbatu Selatan', 'Kabupaten', 'labuhanbatu-selatan', '2025-12-31 03:55:12', NULL, NULL, 0),
(40, 3, 'Labuhanbatu Utara', 'Kabupaten', 'labuhanbatu-utara', '2025-12-31 03:55:12', NULL, NULL, 0),
(41, 3, 'Langkat', 'Kabupaten', 'langkat', '2025-12-31 03:55:12', NULL, NULL, 0),
(42, 3, 'Mandailing Natal', 'Kabupaten', 'mandailing-natal', '2025-12-31 03:55:12', NULL, NULL, 0),
(43, 3, 'Nias', 'Kabupaten', 'nias', '2025-12-31 03:55:12', NULL, NULL, 0),
(44, 3, 'Nias Barat', 'Kabupaten', 'nias-barat', '2025-12-31 03:55:12', NULL, NULL, 0),
(45, 3, 'Nias Selatan', 'Kabupaten', 'nias-selatan', '2025-12-31 03:55:12', NULL, NULL, 0),
(46, 3, 'Nias Utara', 'Kabupaten', 'nias-utara', '2025-12-31 03:55:12', NULL, NULL, 0),
(47, 3, 'Padang Lawas', 'Kabupaten', 'padang-lawas', '2025-12-31 03:55:12', NULL, NULL, 0),
(48, 3, 'Padang Lawas Utara', 'Kabupaten', 'padang-lawas-utara', '2025-12-31 03:55:12', NULL, NULL, 0),
(49, 3, 'Pakpak Bharat', 'Kabupaten', 'pakpak-bharat', '2025-12-31 03:55:12', NULL, NULL, 0),
(50, 3, 'Samosir', 'Kabupaten', 'samosir', '2025-12-31 03:55:12', NULL, NULL, 0),
(51, 3, 'Serdang Bedagai', 'Kabupaten', 'serdang-bedagai', '2025-12-31 03:55:12', NULL, NULL, 0),
(52, 3, 'Simalungun', 'Kabupaten', 'simalungun', '2025-12-31 03:55:12', NULL, NULL, 0),
(53, 3, 'Tapanuli Selatan', 'Kabupaten', 'tapanuli-selatan', '2025-12-31 03:55:12', NULL, NULL, 0),
(54, 3, 'Tapanuli Tengah', 'Kabupaten', 'tapanuli-tengah', '2025-12-31 03:55:12', NULL, NULL, 0),
(55, 3, 'Tapanuli Utara', 'Kabupaten', 'tapanuli-utara', '2025-12-31 03:55:12', NULL, NULL, 0),
(56, 3, 'Toba', 'Kabupaten', 'toba', '2025-12-31 03:55:12', NULL, NULL, 0),
(57, 4, 'Padang', 'Kota', 'padang', '2025-12-31 07:27:11', NULL, NULL, 1),
(58, 4, 'Bukittinggi', 'Kota', 'bukittinggi', '2025-12-31 07:27:11', NULL, NULL, 1),
(59, 4, 'Payakumbuh', 'Kota', 'payakumbuh', '2025-12-31 07:27:11', NULL, NULL, 1),
(60, 4, 'Padang Panjang', 'Kota', 'padang-panjang', '2025-12-31 07:27:11', NULL, NULL, 0),
(61, 4, 'Pariaman', 'Kota', 'pariaman', '2025-12-31 07:27:11', NULL, NULL, 0),
(62, 4, 'Solok', 'Kota', 'solok', '2025-12-31 07:27:11', NULL, NULL, 0),
(63, 4, 'Sawahlunto', 'Kota', 'sawahlunto', '2025-12-31 07:27:11', NULL, NULL, 0),
(64, 4, 'Agam', 'Kabupaten', 'agam', '2025-12-31 07:27:11', NULL, NULL, 1),
(65, 4, 'Dharmasraya', 'Kabupaten', 'dharmasraya', '2025-12-31 07:27:11', NULL, NULL, 0),
(66, 4, 'Kepuluan Mentawai', 'Kabupaten', 'kepulauan-mentawai', '2025-12-31 07:27:11', NULL, NULL, 0),
(67, 4, 'Lima Puluh Kota', 'Kabupaten', 'lima-puluh-kota', '2025-12-31 07:27:11', NULL, NULL, 0),
(68, 4, 'Padang Pariaman', 'Kabupaten', 'padang-pariaman', '2025-12-31 07:27:11', NULL, NULL, 0),
(69, 4, 'Pasaman', 'Kabupaten', 'pasaman', '2025-12-31 07:27:11', NULL, NULL, 0),
(70, 4, 'Pesisir Selatan', 'Kabupaten', 'pasaman-selatan', '2025-12-31 07:27:11', NULL, NULL, 0),
(71, 4, 'Pesisir Barat', 'Kabupaten', 'pesisir-barat', '2025-12-31 07:27:11', NULL, NULL, 0),
(72, 4, 'Sijunjung', 'Kabupaten', 'sijunjung', '2025-12-31 07:27:11', NULL, NULL, 0),
(73, 4, 'Solok', 'Kabupaten', 'solok', '2025-12-31 07:27:11', NULL, NULL, 0),
(74, 4, 'Solok Selatan', 'Kabupaten', 'Solok Selatan', '2025-12-31 07:27:11', NULL, NULL, 0),
(75, 4, 'Tanah Datar', 'Kabupaten', 'tanah-datar', '2025-12-31 07:27:11', NULL, NULL, 0),
(76, 5, 'Pekanbaru', 'Kota', 'pekanbaru', '2026-01-01 07:32:21', NULL, NULL, 0),
(77, 5, 'Dumai', 'Kota', 'dumai', '2026-01-01 07:32:21', NULL, NULL, 0),
(78, 5, 'Bengkalis', 'Kota', 'bengkalis', '2026-01-01 07:32:21', NULL, NULL, 0),
(79, 5, 'Indragiri Hulu', 'Kabupaten', 'indragiri-hulu', '2026-01-01 07:32:21', NULL, NULL, 0),
(80, 5, 'Indragiri Hilir', 'Kabupaten', 'indragiri-hilir', '2026-01-01 07:32:21', NULL, NULL, 0),
(81, 5, 'Kampar', 'Kabupaten', 'kampar', '2026-01-01 07:32:21', NULL, NULL, 0),
(82, 5, 'Kepulauan Meranti', 'Kabupaten', 'kepulauan-meranti', '2026-01-01 07:32:21', NULL, NULL, 0),
(83, 5, 'Kuantan Singingi', 'Kabupaten', 'kuantan-singingi', '2026-01-01 07:32:21', NULL, NULL, 0),
(84, 5, 'Pelalawan', 'Kabupaten', 'pelalawan', '2026-01-01 07:32:21', NULL, NULL, 0),
(85, 5, 'Rokan Hilir', 'Kabupaten', 'rokan-hilir', '2026-01-01 07:32:21', NULL, NULL, 0),
(86, 5, 'Rokan Hulu', 'Kabupaten', 'rokan-hulu', '2026-01-01 07:32:21', NULL, NULL, 0),
(87, 5, 'Siak', 'Kabupaten', 'siak', '2026-01-01 07:32:21', NULL, NULL, 0),
(88, 6, 'Batam', 'Kota', 'batam', '2026-01-01 07:40:22', NULL, NULL, 0),
(89, 6, 'Tanjungpinang', 'Kota', 'tanjungpinang', '2026-01-01 07:40:22', NULL, NULL, 0),
(90, 6, 'Bintan', 'Kabupaten', 'bintan', '2026-01-01 07:40:22', NULL, NULL, 0),
(91, 6, 'Karimun', 'Kabupaten', 'karimun', '2026-01-01 07:40:22', NULL, NULL, 0),
(92, 6, 'Kepulauan Anambas', 'Kabupaten', 'kepulauan-anambas', '2026-01-01 07:40:22', NULL, NULL, 0),
(93, 6, 'Lingga', 'Kabupaten', 'lingga', '2026-01-01 07:40:22', NULL, NULL, 0),
(94, 6, 'Natuna', 'Kabupaten', 'natuna', '2026-01-01 07:40:22', NULL, NULL, 0),
(95, 7, 'Kota Jambi', 'Kota', 'kota-jambi', '2026-01-01 07:50:33', NULL, NULL, 0),
(96, 7, 'Sungai Penuh', 'Kota', 'sungai-penuh', '2026-01-01 07:50:33', NULL, NULL, 0),
(97, 7, 'Batanghari', 'Kabupaten', 'batanghari', '2026-01-01 07:50:33', NULL, NULL, 0),
(98, 7, 'Bungo', 'Kabupaten', 'bungo', '2026-01-01 07:50:33', NULL, NULL, 0),
(99, 7, 'Kerinci', 'Kabupaten', 'kerinci', '2026-01-01 07:50:33', NULL, NULL, 0),
(100, 7, 'Merangin', 'Kabupaten', 'merangin', '2026-01-01 07:50:33', NULL, NULL, 0),
(101, 7, 'Muaro Jambi', 'Kabupaten', 'muaro-jambi', '2026-01-01 07:50:33', NULL, NULL, 0),
(102, 7, 'Serolangun', 'Kabupaten', 'serolangun', '2026-01-01 07:50:33', NULL, NULL, 0),
(103, 7, 'Tanjung Jabung Barat', 'Kabupaten', 'tanjung-jabung-barat', '2026-01-01 07:50:33', NULL, NULL, 0),
(104, 7, 'Tanjung Jabung Timur', 'Kabupaten', 'tanjung-jabung-timur', '2026-01-01 07:50:33', NULL, NULL, 0),
(105, 7, 'Tebo', 'Kabupaten', 'tebo', '2026-01-01 07:50:33', NULL, NULL, 0),
(106, 8, 'Palembang', 'Kota', 'palembang', '2026-01-01 19:10:21', NULL, NULL, 0),
(107, 8, 'Pagar Alam', 'Kota', 'pagar-alam', '2026-01-01 19:10:21', NULL, NULL, 0),
(108, 8, 'Lubuk Linggau', 'Kota', 'lubuk-linggau', '2026-01-01 19:10:21', NULL, NULL, 0),
(109, 8, 'Prabumulih', 'Kota', 'prabumulih', '2026-01-01 19:10:21', NULL, NULL, 0),
(110, 8, 'Banyuasin', 'Kabupaten', 'banyuasin', '2026-01-01 19:10:21', NULL, NULL, 0),
(111, 8, 'Empat Lawang', 'Kabupaten', 'empat-lawang', '2026-01-01 19:10:21', NULL, NULL, 0),
(112, 8, 'Lahat', 'Kabupaten', 'lahat', '2026-01-01 19:10:21', NULL, NULL, 0),
(113, 8, 'Muara Enim', 'Kabupaten', 'muara-enim', '2026-01-01 19:10:21', NULL, NULL, 0),
(114, 8, 'Musi Banyuasin', 'Kabupaten', 'musi-banyuasin', '2026-01-01 19:10:21', NULL, NULL, 0),
(115, 8, 'Musi Rawas', 'Kabupaten', 'musi-rawas', '2026-01-01 19:10:21', NULL, NULL, 0),
(116, 8, 'Musi Rawas Utara', 'Kabupaten', 'musi-rawas-utara', '2026-01-01 19:10:21', NULL, NULL, 0),
(117, 8, 'Ogan Ilir', 'Kabupaten', 'ogan-ilir', '2026-01-01 19:10:21', NULL, NULL, 0),
(118, 8, 'Ogan Komering Ilir', 'Kabupaten', 'ogan-komering-ilir', '2026-01-01 19:10:21', NULL, NULL, 0),
(119, 8, 'Ogan Komering Ulu', 'Kabupaten', 'ogan-komering-ulu', '2026-01-01 19:10:21', NULL, NULL, 0),
(120, 8, 'Ogan Komering Ulu Selatan', 'Kabupaten', 'ogan-komering-ulu-selatan', '2026-01-01 19:10:21', NULL, NULL, 0),
(121, 8, 'Ogan Komering Ulu Timur', 'Kabupaten', 'ogan-komering-ulu-timur', '2026-01-01 19:10:21', NULL, NULL, 0),
(122, 8, 'Penukal Abab Lematang Ilir', 'Kabupaten', 'penukal-abab-lematang-ilir', '2026-01-01 19:10:21', NULL, NULL, 0),
(123, 9, 'Pangkalpinang', 'Kota', 'pangkalpinang', '2026-01-02 19:00:57', NULL, NULL, 0),
(124, 9, 'Bangka', 'Kabupaten', 'bangka', '2026-01-02 19:00:57', NULL, NULL, 0),
(125, 9, 'Bangka Barat', 'Kabupaten', 'bangka-barat', '2026-01-02 19:00:57', NULL, NULL, 0),
(126, 9, 'Bangka Tengah', 'Kabupaten', 'bangka-tengah', '2026-01-02 19:00:57', NULL, NULL, 0),
(127, 9, 'Bangka Selatan', 'Kabupaten', 'bangka-selatan', '2026-01-02 19:00:57', NULL, NULL, 0),
(128, 9, 'Belitung', 'Kabupaten', 'belitung', '2026-01-02 19:00:57', NULL, NULL, 0),
(129, 9, 'Belitung Timur', 'Kabupaten', 'belitung-timur', '2026-01-02 19:00:57', NULL, NULL, 0),
(130, 10, 'Bengkulu', 'Kota', 'kota-bengkulu', '2026-01-02 19:05:57', NULL, NULL, 0),
(131, 10, 'Bengkulu Selatan', 'Kabupaten', 'bengkulu-selatan', '2026-01-02 19:05:57', NULL, NULL, 0),
(132, 10, 'Bengkulu Tengah', 'Kabupaten', 'bengkulu-tengah', '2026-01-02 19:05:57', NULL, NULL, 0),
(133, 10, 'Bengkulu Utara', 'Kabupaten', 'bengkulu-utara', '2026-01-02 19:05:57', NULL, NULL, 0),
(134, 10, 'Kaur', 'Kabupaten', 'kaur', '2026-01-02 19:05:57', NULL, NULL, 0),
(135, 10, 'Kepahiang', 'Kabupaten', 'kepahing', '2026-01-02 19:05:57', NULL, NULL, 0),
(136, 10, 'Lebong', 'Kabupaten', 'lebong', '2026-01-02 19:05:57', NULL, NULL, 0),
(137, 10, 'Mukomuko', 'Kabupaten', 'mukomuko', '2026-01-02 19:05:57', NULL, NULL, 0),
(138, 10, 'Rejang Lebong', 'Kabupaten', 'rajang-lebong', '2026-01-02 19:05:57', NULL, NULL, 0),
(139, 10, 'Seluma', 'Kabupaten', 'seluma', '2026-01-02 19:05:57', NULL, NULL, 0),
(140, 11, 'Bandar Lampung', 'Kota', 'bandar-lampung', '2026-01-02 19:13:14', NULL, NULL, 0),
(141, 11, 'Metro', 'Kota', 'metro', '2026-01-02 19:13:14', NULL, NULL, 0),
(142, 11, 'Lampung Barat', 'Kabupaten', 'lampung-barat', '2026-01-02 19:13:14', NULL, NULL, 0),
(143, 11, 'Lampung Selatan', 'Kabupaten', 'lampung-selatan', '2026-01-02 19:13:14', NULL, NULL, 0),
(144, 11, 'Lampung Tengah', 'Kabupaten', 'lampung-tengah', '2026-01-02 19:13:14', NULL, NULL, 0),
(145, 11, 'Lampung Timur', 'Kabupaten', 'lampung-timur', '2026-01-02 19:13:14', NULL, NULL, 0),
(146, 11, 'Lampung Utara', 'Kabupaten', 'lampung-utara', '2026-01-02 19:13:14', NULL, NULL, 0),
(147, 11, 'Mesuji', 'Kabupaten', 'mesuji', '2026-01-02 19:13:14', NULL, NULL, 0),
(148, 11, 'Pesawaran', 'Kabupaten', 'pesawaran', '2026-01-02 19:13:14', NULL, NULL, 0),
(149, 11, 'Pesisir Barat', 'Kabupaten', 'pesisir-barat', '2026-01-02 19:13:14', NULL, NULL, 0),
(150, 11, 'Pringsewu', 'Kabupaten', 'pringsewu', '2026-01-02 19:13:14', NULL, NULL, 0),
(151, 11, 'Tanggamus', 'Kabupaten', 'tanggamus', '2026-01-02 19:13:14', NULL, NULL, 0),
(152, 11, 'Tulang Bawang', 'Kabupaten', 'tulang-bawang', '2026-01-02 19:13:14', NULL, NULL, 0),
(153, 11, 'Tulang Bawang Barat', 'Kabupaten', 'tulang-bawang-barat', '2026-01-02 19:13:14', NULL, NULL, 0),
(154, 11, 'Way Kanan', 'Kabupaten', 'way-kanan', '2026-01-02 19:13:14', NULL, NULL, 0),
(155, 12, 'Jakarta Pusat', 'Kota', 'jakarta-pusat', '2026-01-02 19:45:55', NULL, NULL, 0),
(156, 12, 'Jakarta Barat', 'Kota', 'jakarta-barat', '2026-01-02 19:45:55', NULL, NULL, 0),
(157, 12, 'Jakarta Selatan', 'Kota', 'jakarta-selatan', '2026-01-02 19:45:55', NULL, NULL, 0),
(158, 12, 'Jakarta Timur', 'Kota', 'jakarta-timur', '2026-01-02 19:45:55', NULL, NULL, 0),
(159, 12, 'Jakarta Utara', 'Kota', 'jakarta-utara', '2026-01-02 19:45:55', NULL, NULL, 0),
(160, 12, 'Kepulauan Seribu', 'Kabupaten', 'kepulauan-seribu', '2026-01-02 19:45:55', NULL, NULL, 0),
(161, 13, 'Bandung', 'Kota', 'bandung', '2026-01-02 19:56:03', NULL, NULL, 0),
(162, 13, 'Bekasi', 'Kota', 'bekasi', '2026-01-02 19:56:03', NULL, NULL, 0),
(163, 13, 'Bogor', 'Kota', 'bogor', '2026-01-02 19:56:03', NULL, NULL, 0),
(164, 13, 'Cimahi', 'Kota', 'cimahi', '2026-01-02 19:56:03', NULL, NULL, 0),
(165, 13, 'Cirebon', 'Kota', 'cirebon', '2026-01-02 19:56:03', NULL, NULL, 0),
(166, 13, 'Depok', 'Kota', 'depok', '2026-01-02 19:56:03', NULL, NULL, 0),
(167, 13, 'Sukabumi', 'Kota', 'sukabumi', '2026-01-02 19:56:03', NULL, NULL, 0),
(168, 13, 'Tasikmalaya', 'Kota', 'tasikmalaya', '2026-01-02 19:56:03', NULL, NULL, 0),
(169, 13, 'Banjar', 'Kota', 'banjar', '2026-01-02 19:56:03', NULL, NULL, 0),
(170, 13, 'Bandung', 'Kabupaten', 'bandung-kabupaten', '2026-01-02 19:56:03', NULL, NULL, 0),
(171, 13, 'Bandung Barat', 'Kabupaten', 'bandung-barat', '2026-01-02 19:56:03', NULL, NULL, 0),
(172, 13, 'Bekasi', 'Kabupaten', 'bekasi-kabupaten', '2026-01-02 19:56:03', NULL, NULL, 0),
(173, 13, 'Bogor', 'Kabupaten', 'bogor-kabupaten', '2026-01-02 19:56:03', NULL, NULL, 0),
(174, 13, 'Ciamis', 'Kabupaten', 'ciamis', '2026-01-02 19:56:03', NULL, NULL, 0),
(175, 13, 'Cianjur', 'Kabupaten', 'cianjur', '2026-01-02 19:56:03', NULL, NULL, 0),
(176, 13, 'Cirebon', 'Kabupaten', 'cirebon-kabupaten', '2026-01-02 19:56:03', NULL, NULL, 0),
(177, 13, 'Garut', 'Kabupaten', 'garut', '2026-01-02 19:56:03', NULL, NULL, 0),
(178, 13, 'Indramayu', 'Kabupaten', 'indramayu', '2026-01-02 19:56:03', NULL, NULL, 0),
(179, 13, 'Karawang', 'Kabupaten', 'karawang', '2026-01-02 19:56:03', NULL, NULL, 0),
(180, 13, 'Kuningan', 'Kabupaten', 'kuningan', '2026-01-02 19:56:03', NULL, NULL, 0),
(181, 13, 'Majalengka', 'Kabupaten', 'majalengka', '2026-01-02 19:56:03', NULL, NULL, 0),
(182, 13, 'Penganderan', 'Kabupaten', 'pengaderan', '2026-01-02 19:56:03', NULL, NULL, 0),
(183, 13, 'Purwakarta', 'Kabupaten', 'purwakarta', '2026-01-02 19:56:03', NULL, NULL, 0),
(184, 13, 'Subang', 'Kabupaten', 'subang', '2026-01-02 19:56:03', NULL, NULL, 0),
(185, 13, 'Sukabumi', 'Kabupaten', 'sukabumi-kabupaten', '2026-01-02 19:56:03', NULL, NULL, 0),
(186, 13, 'Sumedang', 'Kabupaten', 'sumedang', '2026-01-02 19:56:03', NULL, NULL, 0),
(187, 13, 'Tasikmalaya', 'Kabupaten', 'tasikmalaya-kabupaten', '2026-01-02 19:56:03', NULL, NULL, 0),
(188, 14, 'Magelang', 'Kota', 'magelang', '2026-01-02 19:59:01', NULL, NULL, 0),
(189, 14, 'Pekalongan', 'Kota', 'pekalongan', '2026-01-02 19:59:01', NULL, NULL, 0),
(190, 14, 'Salatiga', 'Kota', 'salatiga', '2026-01-02 19:59:01', NULL, NULL, 0),
(191, 14, 'Semarang', 'Kota', 'semarang', '2026-01-02 19:59:01', NULL, NULL, 0),
(192, 14, 'Surakarta', 'Kota', 'surakarta', '2026-01-02 19:59:01', NULL, NULL, 0),
(193, 14, 'Tegal', 'Kota', 'tegal', '2026-01-02 19:59:01', NULL, NULL, 0),
(194, 14, 'Banjarnegara', 'Kabupaten', 'banjarnegara', '2026-01-02 19:59:01', NULL, NULL, 0),
(195, 14, 'Banyumas', 'Kabupaten', 'banyumas', '2026-01-02 19:59:01', NULL, NULL, 0),
(196, 14, 'Batang', 'Kabupaten', 'batang', '2026-01-02 19:59:01', NULL, NULL, 0),
(197, 14, 'Blora', 'Kabupaten', 'blora', '2026-01-02 19:59:01', NULL, NULL, 0),
(198, 14, 'Boyolali', 'Kabupaten', 'boyolali', '2026-01-02 19:59:01', NULL, NULL, 0),
(199, 14, 'Brebes', 'Kabupaten', 'brebes', '2026-01-02 19:59:01', NULL, NULL, 0),
(200, 14, 'Cilacap', 'Kabupaten', 'cilacap', '2026-01-02 19:59:01', NULL, NULL, 0),
(201, 14, 'Demak', 'Kabupaten', 'demak', '2026-01-02 19:59:01', NULL, NULL, 0),
(202, 14, 'Grobogan', 'Kabupaten', 'grobogan', '2026-01-02 19:59:01', NULL, NULL, 0),
(203, 14, 'Jepara', 'Kabupaten', 'jepara', '2026-01-02 19:59:01', NULL, NULL, 0),
(204, 14, 'Karanganyar', 'Kabupaten', 'karanganyar', '2026-01-02 19:59:01', NULL, NULL, 0),
(205, 14, 'Kebumen', 'Kabupaten', 'kebumen', '2026-01-02 19:59:01', NULL, NULL, 0),
(206, 14, 'Kendal', 'Kabupaten', 'kendal', '2026-01-02 19:59:01', NULL, NULL, 0),
(207, 14, 'Klaten', 'Kabupaten', 'klaten', '2026-01-02 19:59:01', NULL, NULL, 0),
(208, 14, 'Kudus', 'Kabupaten', 'kudus', '2026-01-02 19:59:01', NULL, NULL, 0),
(209, 14, 'Magelang', 'Kabupaten', 'magelang-kabupaten', '2026-01-02 19:59:01', NULL, NULL, 0),
(210, 14, 'Pati', 'Kabupaten', 'pati', '2026-01-02 19:59:01', NULL, NULL, 0),
(211, 14, 'Pekalongan', 'Kabupaten', 'pekalongan-kabupaten', '2026-01-02 19:59:01', NULL, NULL, 0),
(212, 14, 'Pemalang', 'Kabupaten', 'pemalang', '2026-01-02 19:59:01', NULL, NULL, 0),
(213, 14, 'Purbalingga', 'Kabupaten', 'purbalingga', '2026-01-02 19:59:01', NULL, NULL, 0),
(214, 14, 'Purworejo', 'Kabupaten', 'purworejo', '2026-01-02 19:59:01', NULL, NULL, 0),
(215, 14, 'Rembang', 'Kabupaten', 'rembang', '2026-01-02 19:59:01', NULL, NULL, 0),
(216, 14, 'Semarang', 'Kabupaten', 'semarang-kabupaten', '2026-01-02 19:59:01', NULL, NULL, 0),
(217, 14, 'Sragen', 'Kabupaten', 'sragen', '2026-01-02 19:59:01', NULL, NULL, 0),
(218, 14, 'Sukoharjo', 'Kabupaten', 'sukoharjo', '2026-01-02 19:59:01', NULL, NULL, 0),
(219, 14, 'Tegal', 'Kabupaten', 'tegal-kabupaten', '2026-01-02 19:59:01', NULL, NULL, 0),
(220, 14, 'Temanggung', 'Kabupaten', 'temanggung', '2026-01-02 19:59:01', NULL, NULL, 0),
(221, 14, 'Wonogiri', 'Kabupaten', 'wonogiri', '2026-01-02 19:59:01', NULL, NULL, 0),
(222, 14, 'Wonosobo', 'Kabupaten', 'wonosobo', '2026-01-02 19:59:01', NULL, NULL, 0),
(223, 15, 'Yogyakarta', 'Kota', 'yogyakarta', '2026-01-02 20:00:15', NULL, NULL, 0),
(224, 15, 'Bantul', 'Kabupaten', 'bantul', '2026-01-02 20:00:15', NULL, NULL, 0),
(225, 15, 'Gunungkidul', 'Kabupaten', 'gunungkidul', '2026-01-02 20:00:15', NULL, NULL, 0),
(226, 15, 'Kulon Progo', 'Kabupaten', 'kulon-progo', '2026-01-02 20:00:15', NULL, NULL, 0),
(227, 15, 'Sleman', 'Kabupaten', 'sleman', '2026-01-02 20:00:15', NULL, NULL, 0),
(228, 16, 'Batu', 'Kota', 'batu', '2026-01-02 20:03:46', NULL, NULL, 0),
(229, 16, 'Blitar', 'Kota', 'blitar', '2026-01-02 20:03:46', NULL, NULL, 0),
(230, 16, 'Kediri', 'Kota', 'kediri', '2026-01-02 20:03:46', NULL, NULL, 0),
(231, 16, 'Madiun', 'Kota', 'madiun', '2026-01-02 20:03:46', NULL, NULL, 0),
(232, 16, 'Malang', 'Kota', 'malang', '2026-01-02 20:03:46', NULL, NULL, 0),
(233, 16, 'Mojokerto', 'Kota', 'mojokerto', '2026-01-02 20:03:46', NULL, NULL, 0),
(234, 16, 'Pasuruan', 'Kota', 'pasuruan', '2026-01-02 20:03:46', NULL, NULL, 0),
(235, 16, 'Probolinggo', 'Kota', 'probolinggo', '2026-01-02 20:03:46', NULL, NULL, 0),
(236, 16, 'Surabaya', 'Kota', 'surabaya', '2026-01-02 20:03:46', NULL, NULL, 0),
(237, 16, 'Bangkalan', 'Kabupaten', 'bangkalan', '2026-01-02 20:03:46', NULL, NULL, 0),
(238, 16, 'Banyuwangi', 'Kabupaten', 'banyuwangi', '2026-01-02 20:03:46', NULL, NULL, 0),
(239, 16, 'Blitar', 'Kabupaten', 'blitar-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(240, 16, 'Bojonegoro', 'Kabupaten', 'bojonegoro', '2026-01-02 20:03:46', NULL, NULL, 0),
(241, 16, 'Bondowoso', 'Kabupaten', 'bondowoso', '2026-01-02 20:03:46', NULL, NULL, 0),
(242, 16, 'Gresik', 'Kabupaten', 'gresik', '2026-01-02 20:03:46', NULL, NULL, 0),
(243, 16, 'Jember', 'Kabupaten', 'jember', '2026-01-02 20:03:46', NULL, NULL, 0),
(244, 16, 'Jombang', 'Kabupaten', 'jombang', '2026-01-02 20:03:46', NULL, NULL, 0),
(245, 16, 'Kediri', 'Kabupaten', 'kediri-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(246, 16, 'Lamongan', 'Kabupaten', 'lamongan', '2026-01-02 20:03:46', NULL, NULL, 0),
(247, 16, 'Lumajang', 'Kabupaten', 'lumajang', '2026-01-02 20:03:46', NULL, NULL, 0),
(248, 16, 'Madiun', 'Kabupaten', 'madiun-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(249, 16, 'Magetan', 'Kabupaten', 'magetan', '2026-01-02 20:03:46', NULL, NULL, 0),
(250, 16, 'Malang', 'Kabupaten', 'malang-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(251, 16, 'Mojokerto', 'Kabupaten', 'mojokerto-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(252, 16, 'Nganjuk', 'Kabupaten', 'nganjuk', '2026-01-02 20:03:46', NULL, NULL, 0),
(253, 16, 'Ngawi', 'Kabupaten', 'ngawi', '2026-01-02 20:03:46', NULL, NULL, 0),
(254, 16, 'Pacitan', 'Kabupaten', 'pacitan', '2026-01-02 20:03:46', NULL, NULL, 0),
(255, 16, 'Pamekasan', 'Kabupaten', 'pamekasan', '2026-01-02 20:03:46', NULL, NULL, 0),
(256, 16, 'Pasuruan', 'Kabupaten', 'pasuruan-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(257, 16, 'Ponorogo', 'Kabupaten', 'ponorogo', '2026-01-02 20:03:46', NULL, NULL, 0),
(258, 16, 'Probolinggo', 'Kabupaten', 'probolinggo-kabupaten', '2026-01-02 20:03:46', NULL, NULL, 0),
(259, 16, 'Sampang', 'Kabupaten', 'sampang', '2026-01-02 20:03:46', NULL, NULL, 0),
(260, 16, 'Sidoarjo', 'Kabupaten', 'sidoarjo', '2026-01-02 20:03:46', NULL, NULL, 0),
(261, 16, 'Situbondo', 'Kabupaten', 'situbondo', '2026-01-02 20:03:46', NULL, NULL, 0),
(262, 16, 'Sumenep', 'Kabupaten', 'sumenep', '2026-01-02 20:03:46', NULL, NULL, 0),
(263, 16, 'Trenggalek', 'Kabupaten', 'trenggalek', '2026-01-02 20:03:46', NULL, NULL, 0),
(264, 16, 'Tuban', 'Kabupaten', 'tuban', '2026-01-02 20:03:46', NULL, NULL, 0),
(265, 16, 'Tulungagung', 'Kabupaten', 'tulungagung', '2026-01-02 20:03:46', NULL, NULL, 0),
(266, 17, 'Cilegon', 'Kota', 'cilegon', '2026-01-02 20:09:39', NULL, NULL, 0),
(267, 17, 'Serang', 'Kota', 'serang', '2026-01-02 20:09:39', NULL, NULL, 0),
(268, 17, 'Tengerang', 'Kota', 'tengerang', '2026-01-02 20:09:39', NULL, NULL, 0),
(269, 17, 'Tengerang Selatan', 'Kota', 'tangerang-selatan', '2026-01-02 20:09:39', NULL, NULL, 0),
(270, 17, 'Lebak', 'Kabupaten', 'lebak', '2026-01-02 20:09:39', NULL, NULL, 0),
(271, 17, 'Pandeglang', 'Kabupaten', 'pandeglang', '2026-01-02 20:09:39', NULL, NULL, 0),
(272, 17, 'Serang', 'Kabupaten', 'serang-kabupaten', '2026-01-02 20:09:39', NULL, NULL, 0),
(273, 17, 'Tangerang', 'Kabupaten', 'tangerang-kabupaten', '2026-01-02 20:09:39', NULL, NULL, 0),
(274, 18, 'Denpasar', 'Kota', 'denpasar', '2026-01-02 20:14:02', NULL, NULL, 0),
(275, 18, 'Badung', 'Kabupaten', 'badung', '2026-01-02 20:14:02', NULL, NULL, 0),
(276, 18, 'Bangli', 'Kabupaten', 'bangli', '2026-01-02 20:14:02', NULL, NULL, 0),
(277, 18, 'Buleleng', 'Kabupaten', 'buleleng', '2026-01-02 20:14:02', NULL, NULL, 0),
(278, 18, 'Gianyar', 'Kabupaten', 'gianyar', '2026-01-02 20:14:02', NULL, NULL, 0),
(279, 18, 'Jembrana', 'Kabupaten', 'jembrana', '2026-01-02 20:14:02', NULL, NULL, 0),
(280, 18, 'Karangasem', 'Kabupaten', 'karangasem', '2026-01-02 20:14:02', NULL, NULL, 0),
(281, 18, 'Klungkung', 'Kabupaten', 'klungkung', '2026-01-02 20:14:02', NULL, NULL, 0),
(282, 18, 'Tabahan', 'Kabupaten', 'tabahan', '2026-01-02 20:14:02', NULL, NULL, 0),
(283, 19, 'Bima', 'Kota', 'bima', '2026-01-02 20:22:24', NULL, NULL, 0),
(284, 19, 'Mataram', 'Kota', 'mataram', '2026-01-02 20:22:24', NULL, NULL, 0),
(285, 19, 'Bima', 'Kabupaten', 'bima-kabupaten', '2026-01-02 20:22:24', NULL, NULL, 0),
(286, 19, 'Dompu', 'Kabupaten', 'dompu', '2026-01-02 20:22:24', NULL, NULL, 0),
(287, 19, 'Lombok Barat', 'Kabupaten', 'lombok-barat', '2026-01-02 20:22:24', NULL, NULL, 0),
(288, 19, 'Lombok Tengah', 'Kabupaten', 'lombok-tengah', '2026-01-02 20:22:24', NULL, NULL, 0),
(289, 19, 'Lombok Timur', 'Kabupaten', 'lombok-timur', '2026-01-02 20:22:24', NULL, NULL, 0),
(290, 19, 'Lombok Utara', 'Kabupaten', 'lombok-utara', '2026-01-02 20:22:24', NULL, NULL, 0),
(291, 19, 'Sumbawa', 'Kabupaten', 'sumbawa', '2026-01-02 20:22:24', NULL, NULL, 0),
(292, 19, 'Sumbawa Barat', 'Kabupaten', 'sumbawa-barat', '2026-01-02 20:22:24', NULL, NULL, 0),
(293, 20, 'Kupang', 'Kota', 'kupang', '2026-01-02 20:50:29', NULL, NULL, 0),
(294, 20, 'Alor', 'Kabupaten', 'alor', '2026-01-02 20:50:29', NULL, NULL, 0),
(295, 20, 'Belu', 'Kabupaten', 'belum', '2026-01-02 20:50:29', NULL, NULL, 0),
(296, 20, 'Ende', 'Kabupaten', 'ende', '2026-01-02 20:50:29', NULL, NULL, 0),
(297, 20, 'Flores Timur', 'Kabupaten', 'flores-timur', '2026-01-02 20:50:29', NULL, NULL, 0),
(298, 20, 'Kupang', 'Kabupaten', 'kupang', '2026-01-02 20:50:29', NULL, NULL, 0),
(299, 20, 'Lembata', 'Kabupaten', 'lembata', '2026-01-02 20:50:29', NULL, NULL, 0),
(300, 20, 'Malaka', 'Kabupaten', 'malaka', '2026-01-02 20:50:29', NULL, NULL, 0),
(301, 20, 'Manggarai', 'Kabupaten', 'manggarai', '2026-01-02 20:50:29', NULL, NULL, 0),
(302, 20, 'Manggarai Barat', 'Kabupaten', 'manggarai-barat', '2026-01-02 20:50:29', NULL, NULL, 0),
(303, 20, 'Manggarai Timur', 'Kabupaten', 'manggarai-timur', '2026-01-02 20:50:29', NULL, NULL, 0),
(304, 20, 'Nagekeo', 'Kabupaten', 'nagekeo', '2026-01-02 20:50:29', NULL, NULL, 0),
(305, 20, 'Ngada', 'Kabupaten', 'ngada', '2026-01-02 20:50:29', NULL, NULL, 0),
(306, 20, 'Rote Ndao', 'Kabupaten', 'rote-ndao', '2026-01-02 20:50:29', NULL, NULL, 0),
(307, 20, 'Sabu Raijua', 'Kabupaten', 'sabu-raijua', '2026-01-02 20:50:29', NULL, NULL, 0),
(308, 20, 'Sikka', 'Kabupaten', 'sikka', '2026-01-02 20:50:29', NULL, NULL, 0),
(309, 20, 'Sumba Barat', 'Kabupaten', 'sumba-barat', '2026-01-02 20:50:29', NULL, NULL, 0),
(310, 20, 'Sumba Barat Daya', 'Kabupaten', 'sumba-barat-daya', '2026-01-02 20:50:29', NULL, NULL, 0),
(311, 20, 'Sumba Tengah', 'Kabupaten', 'sumba-tengah', '2026-01-02 20:50:29', NULL, NULL, 0),
(312, 20, 'Sumba Timur', 'Kabupaten', 'sumba-timur', '2026-01-02 20:50:29', NULL, NULL, 0),
(313, 20, 'Timor Tengah Selatan', 'Kabupaten', 'timor-tengah-selatan', '2026-01-02 20:50:29', NULL, NULL, 0),
(314, 20, 'Timor Tengah Utara', 'Kabupaten', 'timor-tengah-utara', '2026-01-02 20:50:29', NULL, NULL, 0),
(315, 21, 'Pontianak', 'Kota', 'pontianak', '2026-01-02 21:00:02', NULL, NULL, 0),
(316, 21, 'Singkawang', 'Kota', 'singkawang', '2026-01-02 21:00:02', NULL, NULL, 0),
(317, 21, 'Bengakayang', 'Kabupaten', 'bengkayang', '2026-01-02 21:00:02', NULL, NULL, 0),
(318, 21, 'Kapuas Hulu', 'Kabupaten', 'kapuas-hulu', '2026-01-02 21:00:02', NULL, NULL, 0),
(319, 21, 'Kayong Utara', 'Kabupaten', 'kayong-utara', '2026-01-02 21:00:02', NULL, NULL, 0),
(320, 21, 'Ketapang', 'Kabupaten', 'ketapang', '2026-01-02 21:00:02', NULL, NULL, 0),
(321, 21, 'Kubu Raya', 'Kabupaten', 'kubu-raya', '2026-01-02 21:00:02', NULL, NULL, 0),
(322, 21, 'Landak', 'Kabupaten', 'landak', '2026-01-02 21:00:02', NULL, NULL, 0),
(323, 21, 'Malawi', 'Kabupaten', 'malawi', '2026-01-02 21:00:02', NULL, NULL, 0),
(324, 21, 'Mempawah', 'Kabupaten', 'mempawah', '2026-01-02 21:00:02', NULL, NULL, 0),
(325, 21, 'Sambas', 'Kabupaten', 'sambas', '2026-01-02 21:00:02', NULL, NULL, 0),
(326, 21, 'Sanggau', 'Kabupaten', 'sanggau', '2026-01-02 21:00:02', NULL, NULL, 0),
(327, 21, 'Sekadau', 'Kabupaten', 'sekadau', '2026-01-02 21:00:02', NULL, NULL, 0),
(328, 21, 'Sintang', 'Kabupaten', 'sintang', '2026-01-02 21:00:02', NULL, NULL, 0),
(329, 22, 'Palangka Raya', 'Kota', 'palangka-raya', '2026-01-02 21:08:46', NULL, NULL, 0),
(330, 22, 'Barito Selatan', 'Kabupaten', 'barito-selatan', '2026-01-02 21:08:46', NULL, NULL, 0),
(331, 22, 'Barito Timur', 'Kabupaten', 'barito-timur', '2026-01-02 21:08:46', NULL, NULL, 0),
(332, 22, 'Barito Utara', 'Kabupaten', 'barito-timur', '2026-01-02 21:08:46', NULL, NULL, 0),
(333, 22, 'Gunung Mas', 'Kabupaten', 'gunung-mas', '2026-01-02 21:08:46', NULL, NULL, 0),
(334, 22, 'Kupuas', 'Kabupaten', 'kupuas', '2026-01-02 21:08:46', NULL, NULL, 0),
(335, 22, 'Katingan', 'Kabupaten', 'katingan', '2026-01-02 21:08:46', NULL, NULL, 0),
(336, 22, 'Kotawaringin', 'Kabupaten', 'kotawaringin', '2026-01-02 21:08:46', NULL, NULL, 0),
(337, 22, 'Kotawaringin Barat', 'Kabupaten', 'kotawaringin-barat', '2026-01-02 21:08:46', NULL, NULL, 0),
(338, 22, 'Kotawaringin Timur', 'Kabupaten', 'kotawaringin-timur', '2026-01-02 21:08:46', NULL, NULL, 0),
(339, 22, 'Lamandau', 'Kabupaten', 'lamndau', '2026-01-02 21:08:46', NULL, NULL, 0),
(340, 22, 'Murung Raya', 'Kabupaten', 'murung-raya', '2026-01-02 21:08:46', NULL, NULL, 0),
(341, 22, 'Pulau Pisau', 'Kabupaten', 'pulau-pisau', '2026-01-02 21:08:46', NULL, NULL, 0),
(342, 22, 'Seruyan', 'Kabupaten', 'serunya', '2026-01-02 21:08:46', NULL, NULL, 0),
(343, 22, 'Sukamara', 'Kabupaten', 'sukamara', '2026-01-02 21:08:46', NULL, NULL, 0),
(344, 23, 'Banjarmasin', 'Kota', 'banjarmasin', '2026-01-05 01:53:52', NULL, NULL, 0),
(345, 23, 'Banjarbaru', 'Kota', 'banjarbatu', '2026-01-05 01:53:52', NULL, NULL, 0),
(346, 23, 'Balangan', 'Kabupaten', 'balangan', '2026-01-05 01:53:52', NULL, NULL, 0),
(347, 23, 'Banjar', 'Kabupaten', 'banjar', '2026-01-05 01:53:52', NULL, NULL, 0),
(348, 23, 'Barito Kuala', 'Kabupaten', 'barito-kuala', '2026-01-05 01:53:52', NULL, NULL, 0),
(349, 23, 'Hulu Sungai Selatan', 'Kabupaten', 'hulu-sungai-selatan', '2026-01-05 01:53:52', NULL, NULL, 0),
(350, 23, 'Hulu Sungai Tengah', 'Kabupaten', 'hulu-sungai-tengah', '2026-01-05 01:53:52', NULL, NULL, 0),
(351, 23, 'Hulu Sungai Utara', 'Kabupaten', 'hulu-sungai-utara', '2026-01-05 01:53:52', NULL, NULL, 0),
(352, 23, 'Kotabaru', 'Kabupaten', 'kotabaru', '2026-01-05 01:53:52', NULL, NULL, 0),
(353, 23, 'Tabalong', 'Kabupaten', 'tabalong', '2026-01-05 01:53:52', NULL, NULL, 0),
(354, 23, 'Tanah Bumbu', 'Kabupaten', 'tanah-bumbu', '2026-01-05 01:53:52', NULL, NULL, 0),
(355, 23, 'Tanah Laut', 'Kabupaten', 'tanah-laut', '2026-01-05 01:53:52', NULL, NULL, 0),
(356, 23, 'Tapin', 'Kabupaten', 'tapin', '2026-01-05 01:53:52', NULL, NULL, 0),
(357, 24, 'Balikpapan', 'Kota', 'balikpapan', '2026-01-05 01:58:39', NULL, NULL, 0),
(358, 24, 'Bontang', 'Kota', 'bontang', '2026-01-05 01:58:39', NULL, NULL, 0),
(359, 24, 'Samarinda', 'Kota', 'samarinda', '2026-01-05 01:58:39', NULL, NULL, 0),
(360, 24, 'Berau', 'Kabupaten', 'berau', '2026-01-05 01:58:39', NULL, NULL, 0),
(361, 24, 'Kutai Barat', 'Kabupaten', 'kutai-barat', '2026-01-05 01:58:39', NULL, NULL, 0),
(362, 24, 'Kutai Kartanegara', 'Kabupaten', 'kutai-kertanegara', '2026-01-05 01:58:39', NULL, NULL, 0),
(363, 24, 'Kutai Timur', 'Kabupaten', 'kutai-timur', '2026-01-05 01:58:39', NULL, NULL, 0),
(364, 24, 'Paser', 'Kabupaten', 'paser', '2026-01-05 01:58:39', NULL, NULL, 0),
(365, 24, 'Penajam Paser Utara', 'Kabupaten', 'penajam-paser-utara', '2026-01-05 01:58:39', NULL, NULL, 0),
(366, 24, 'Mahakam Ulu', 'Kabupaten', 'mahakam-ulu', '2026-01-05 01:58:39', NULL, NULL, 0),
(367, 25, 'Tarakan', 'Kota', 'tarakam', '2026-01-05 02:01:16', NULL, NULL, 0),
(368, 25, 'Bulungan', 'Kabupaten', 'bulungan', '2026-01-05 02:01:16', NULL, NULL, 0),
(369, 25, 'Malinau', 'Kabupaten', 'malinau', '2026-01-05 02:01:16', NULL, NULL, 0),
(370, 25, 'Nunukan', 'Kabupaten', 'nunukan', '2026-01-05 02:01:16', NULL, NULL, 0),
(371, 25, 'Tana Tidung', 'Kabupaten', 'tana-tidung', '2026-01-05 02:01:16', NULL, NULL, 0),
(372, 26, 'Bitung', 'Kota', 'bitung', '2026-01-05 02:10:18', NULL, NULL, 0),
(373, 26, 'Kotamobagu', 'Kota', 'kotamobagu', '2026-01-05 02:10:18', NULL, NULL, 0),
(374, 26, 'Manado', 'Kota', 'manado', '2026-01-05 02:10:18', NULL, NULL, 0),
(375, 26, 'Tomoho', 'Kota', 'tomoho', '2026-01-05 02:10:18', NULL, NULL, 0),
(376, 26, 'Bolaang Mongondow', 'Kabupaten', 'bolaang-mongondow', '2026-01-05 02:10:18', NULL, NULL, 0),
(377, 26, 'Bolaang Mongondow Selatan', 'Kabupaten', 'bolaang-mongondow-selatan', '2026-01-05 02:10:18', NULL, NULL, 0),
(378, 26, 'Bolaang Mongondow Timur', 'Kabupaten', 'bolaang-mongondow-timur', '2026-01-05 02:10:18', NULL, NULL, 0),
(379, 26, 'Bolaang Mongondow Utara', 'Kabupaten', 'bolaang-mongondow-utara', '2026-01-05 02:10:18', NULL, NULL, 0),
(380, 26, 'Kepulauan Sangihe', 'Kabupaten', 'kepulauan-sangihe', '2026-01-05 02:10:18', NULL, NULL, 0),
(381, 26, 'Kepulauan Siau Tagulandang Biaro', 'Kabupaten', 'kepulauan-siau-tagulandang-biaro', '2026-01-05 02:10:18', NULL, NULL, 0),
(382, 26, 'Kepulauan Talaud', 'Kabupaten', 'kepulauan-talaud', '2026-01-05 02:10:18', NULL, NULL, 0),
(383, 26, 'Minahasa', 'Kabupaten', 'minahasa', '2026-01-05 02:10:18', NULL, NULL, 0),
(384, 26, 'Minahasa Selatan', 'Kabupaten', 'minahasa-selatan', '2026-01-05 02:10:18', NULL, NULL, 0),
(385, 26, 'Minahasa Tenggara', 'Kabupaten', 'minahasa-tenggara', '2026-01-05 02:10:18', NULL, NULL, 0),
(386, 26, 'Minahasa Utara', 'Kabupaten', 'minahasa-utara', '2026-01-05 02:10:18', NULL, NULL, 0),
(387, 27, 'Palu', 'Kota', 'palu', '2026-01-05 02:55:07', NULL, NULL, 0),
(388, 27, 'Banggai', 'Kabupaten', 'banggai', '2026-01-05 02:55:07', NULL, NULL, 0),
(389, 27, 'Banggai Kepulauan', 'Kabupaten', 'banggai-kepulauan', '2026-01-05 02:55:07', NULL, NULL, 0),
(390, 27, 'Banggai Laut', 'Kabupaten', 'banggai-laut', '2026-01-05 02:55:07', NULL, NULL, 0),
(391, 27, 'Buol', 'Kabupaten', 'buol', '2026-01-05 02:55:07', NULL, NULL, 0),
(392, 27, 'Donggala', 'Kabupaten', 'donggala', '2026-01-05 02:55:07', NULL, NULL, 0),
(393, 27, 'Morowali', 'Kabupaten', 'morowali', '2026-01-05 02:55:07', NULL, NULL, 0),
(394, 27, 'Morowali Utara', 'Kabupaten', 'morowali-utara', '2026-01-05 02:55:07', NULL, NULL, 0),
(395, 27, 'Parigi Moutong', 'Kabupaten', 'parigi-moutong', '2026-01-05 02:55:07', NULL, NULL, 0),
(396, 27, 'Poso', 'Kabupaten', 'poso', '2026-01-05 02:55:07', NULL, NULL, 0),
(397, 27, 'Sigi', 'Kabupaten', 'sigi', '2026-01-05 02:55:07', NULL, NULL, 0),
(398, 27, 'Tojo Una-Una', 'Kabupaten', 'tojo-una-una', '2026-01-05 02:55:07', NULL, NULL, 0),
(399, 27, 'Tolitoli', 'Kabupaten', 'tolitoli', '2026-01-05 02:55:07', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kuliner`
--

CREATE TABLE `kuliner` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `id_wisata` int(11) DEFAULT NULL,
  `id_bandara` int(11) DEFAULT NULL,
  `nama_kuliner` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `jenis` enum('makanan','minuman','jajanan','restoran','cafe') DEFAULT 'makanan',
  `harga_mulai` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_menu` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `ref_table` varchar(50) NOT NULL,
  `ref_id` int(11) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `tipe` enum('foto','video') NOT NULL DEFAULT 'foto',
  `is_cover` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `ref_table`, `ref_id`, `file_name`, `file_path`, `tipe`, `is_cover`, `created_at`) VALUES
(2, 'kota', 58, 'bukitting.jpg', 'uploads/foto/bukittinggi.jpg', 'foto', 1, '2026-01-22 02:07:43'),
(3, 'kota', 64, 'agam.jpg', 'uploads/foto/agam.jpg', 'foto', 1, '2026-01-22 02:07:54'),
(4, 'kota', 65, 'dharmasraya.jpeg', 'uploads/foto/dharmasraya.jpeg', 'foto', 1, '2026-01-22 02:08:06'),
(5, 'wisata', 17, 'jam_gadang.jpg', 'uploads/foto/jam_gadang.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(6, 'wisata', 18, 'Pantai Air Manis.jpg', 'uploads/foto/Pantai Air Manis.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(7, 'wisata', 19, 'pantai padang.jpg', 'uploads/foto/pantai padang.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(8, 'wisata', 20, 'gunung padang.jpg', 'uploads/foto/gunung padang.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(9, 'wisata', 21, 'ngarai sianok.jpg', 'uploads/foto/ngarai sianok.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(10, 'wisata', 22, 'Lubang Jepang.jpg', 'uploads/foto/Lubang Jepang.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(11, 'wisata', 23, 'ngalu indah.jpg', 'uploads/foto/ngalu indah.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(12, 'wisata', 24, 'Pusat Dokumentasi Budaya Minangkabau.jpg', 'uploads/foto/Pusat Dokumentasi Budaya Minangkabau.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(13, 'wisata', 25, 'pantai gandoriah.jpg', 'uploads/foto/pantai gandoriah.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(14, 'wisata', 26, 'Lubang Tambang Mbah Suro.jpg', 'uploads/foto/Lubang Tambang Mbah Suro.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(15, 'wisata', 27, 'Danau Maninjau.jpg', 'uploads/foto/Danau Maninjau.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(16, 'wisata', 28, 'puncak lawang.jpg', 'uploads/foto/puncak lawang.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(17, 'wisata', 29, 'lembah harau.jpg', 'uploads/foto/lembah harau.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(18, 'wisata', 30, 'pantai carocok painan.jpg', 'uploads/foto/pantai carocok painan.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(19, 'wisata', 31, 'kawasan wisata mandeh.jpg', 'uploads/foto/kawasan wisata mandeh.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(20, 'wisata', 32, 'Istano Basa Pagaruyung.jpg', 'uploads/foto/Istano Basa Pagaruyung.jpg', 'foto', 1, '2026-01-22 04:04:59'),
(32, 'wisata', 36, '1769098481_69724cf13c199.jpg', 'uploads/foto/1769098481_69724cf13c199.jpg', 'foto', 1, '2026-01-22 16:14:41'),
(33, 'kota', 57, '1769219273_697424c980f53.webp', 'uploads/foto/1769219273_697424c980f53.webp', 'foto', 1, '2026-01-24 01:47:53'),
(34, 'kota', 59, '1769219367_69742527894eb.webp', 'uploads/foto/1769219367_69742527894eb.webp', 'foto', 1, '2026-01-24 01:49:27'),
(35, 'provinsi', 4, '1769248200_697495c8c1e2b.jpg', 'uploads/foto/1769248200_697495c8c1e2b.jpg', 'foto', 1, '2026-01-24 09:50:00'),
(42, 'provinsi', 2, '1769396946_6976dad299eb3.jpg', 'uploads/foto/1769396946_6976dad299eb3.jpg', 'foto', 1, '2026-01-26 03:09:06'),
(43, 'provinsi', 18, '1769402381_6976f00db706d.png', 'uploads/foto/1769402381_6976f00db706d.png', 'foto', 1, '2026-01-26 04:39:41'),
(44, 'provinsi', 9, '1769402400_6976f020533ff.jpg', 'uploads/foto/1769402400_6976f020533ff.jpg', 'foto', 1, '2026-01-26 04:40:00'),
(45, 'provinsi', 17, '1769402431_6976f03f26ed7.jpg', 'uploads/foto/1769402431_6976f03f26ed7.jpg', 'foto', 1, '2026-01-26 04:40:31'),
(46, 'provinsi', 10, '1769402466_6976f06223861.jpg', 'uploads/foto/1769402466_6976f06223861.jpg', 'foto', 1, '2026-01-26 04:41:06'),
(47, 'provinsi', 15, '1769402486_6976f076a1fc4.jpg', 'uploads/foto/1769402486_6976f076a1fc4.jpg', 'foto', 1, '2026-01-26 04:41:26'),
(48, 'provinsi', 30, '1769402502_6976f0862164b.jpg', 'uploads/foto/1769402502_6976f0862164b.jpg', 'foto', 1, '2026-01-26 04:41:42'),
(49, 'provinsi', 7, '1769402520_6976f0982ffb4.jpg', 'uploads/foto/1769402520_6976f0982ffb4.jpg', 'foto', 1, '2026-01-26 04:42:00'),
(50, 'provinsi', 13, '1769402538_6976f0aac4684.jpg', 'uploads/foto/1769402538_6976f0aac4684.jpg', 'foto', 1, '2026-01-26 04:42:18'),
(51, 'provinsi', 14, '1769402826_6976f1ca162de.png', 'uploads/foto/1769402826_6976f1ca162de.png', 'foto', 1, '2026-01-26 04:47:06'),
(52, 'provinsi', 16, '1769402846_6976f1deee740.jpg', 'uploads/foto/1769402846_6976f1deee740.jpg', 'foto', 1, '2026-01-26 04:47:26'),
(53, 'provinsi', 21, '1769402875_6976f1fb7c3a5.jpg', 'uploads/foto/1769402875_6976f1fb7c3a5.jpg', 'foto', 1, '2026-01-26 04:47:55'),
(54, 'provinsi', 23, '1769402898_6976f2120510f.jpg', 'uploads/foto/1769402898_6976f2120510f.jpg', 'foto', 1, '2026-01-26 04:48:18'),
(55, 'provinsi', 22, '1769402919_6976f227a5149.webp', 'uploads/foto/1769402919_6976f227a5149.webp', 'foto', 1, '2026-01-26 04:48:39'),
(56, 'provinsi', 24, '1769402955_6976f24bc1c02.jpg', 'uploads/foto/1769402955_6976f24bc1c02.jpg', 'foto', 1, '2026-01-26 04:49:15'),
(57, 'provinsi', 25, '1769402992_6976f2704344f.jpg', 'uploads/foto/1769402992_6976f2704344f.jpg', 'foto', 1, '2026-01-26 04:49:52'),
(58, 'provinsi', 6, '1769403818_6976f5aa38a98.jpg', 'uploads/foto/1769403818_6976f5aa38a98.jpg', 'foto', 1, '2026-01-26 05:03:38'),
(59, 'provinsi', 11, '1769403848_6976f5c8378b5.jpeg', 'uploads/foto/1769403848_6976f5c8378b5.jpeg', 'foto', 1, '2026-01-26 05:04:08'),
(60, 'provinsi', 32, '1769403870_6976f5deb4601.png', 'uploads/foto/1769403870_6976f5deb4601.png', 'foto', 1, '2026-01-26 05:04:30'),
(61, 'provinsi', 33, '1769403887_6976f5ef7cecf.jpg', 'uploads/foto/1769403887_6976f5ef7cecf.jpg', 'foto', 1, '2026-01-26 05:04:47'),
(62, 'provinsi', 19, '1769404093_6976f6bde9ba8.jpg', 'uploads/foto/1769404093_6976f6bde9ba8.jpg', 'foto', 1, '2026-01-26 05:08:13'),
(63, 'provinsi', 20, '1769404121_6976f6d920d2f.jpeg', 'uploads/foto/1769404121_6976f6d920d2f.jpeg', 'foto', 1, '2026-01-26 05:08:41'),
(64, 'provinsi', 34, '1769404145_6976f6f1f3257.webp', 'uploads/foto/1769404145_6976f6f1f3257.webp', 'foto', 1, '2026-01-26 05:09:06'),
(65, 'provinsi', 35, '1769404172_6976f70c7bc99.webp', 'uploads/foto/1769404172_6976f70c7bc99.webp', 'foto', 1, '2026-01-26 05:09:32'),
(66, 'provinsi', 39, '1769405999_6976fe2f0d22f.webp', 'uploads/foto/1769405999_6976fe2f0d22f.webp', 'foto', 1, '2026-01-26 05:39:59'),
(67, 'provinsi', 38, '1769406014_6976fe3ed151d.jpg', 'uploads/foto/1769406014_6976fe3ed151d.jpg', 'foto', 1, '2026-01-26 05:40:14'),
(68, 'provinsi', 36, '1769406045_6976fe5d13973.png', 'uploads/foto/1769406045_6976fe5d13973.png', 'foto', 1, '2026-01-26 05:40:45'),
(69, 'provinsi', 37, '1769406062_6976fe6e18918.jpg', 'uploads/foto/1769406062_6976fe6e18918.jpg', 'foto', 1, '2026-01-26 05:41:02'),
(70, 'provinsi', 5, '1769406081_6976fe8125dea.jpg', 'uploads/foto/1769406081_6976fe8125dea.jpg', 'foto', 1, '2026-01-26 05:41:21'),
(71, 'provinsi', 31, '1769406121_6976fea97fafb.jpg', 'uploads/foto/1769406121_6976fea97fafb.jpg', 'foto', 1, '2026-01-26 05:42:01'),
(72, 'provinsi', 28, '1769406135_6976feb7f1524.jpg', 'uploads/foto/1769406135_6976feb7f1524.jpg', 'foto', 1, '2026-01-26 05:42:15'),
(73, 'provinsi', 27, '1769406157_6976fecd332dc.webp', 'uploads/foto/1769406157_6976fecd332dc.webp', 'foto', 1, '2026-01-26 05:42:37'),
(74, 'provinsi', 29, '1769406186_6976feeacc5d2.png', 'uploads/foto/1769406186_6976feeacc5d2.png', 'foto', 1, '2026-01-26 05:43:06'),
(75, 'provinsi', 26, '1769406352_6976ff905c40d.webp', 'uploads/foto/1769406352_6976ff905c40d.webp', 'foto', 1, '2026-01-26 05:45:52'),
(76, 'provinsi', 8, '1769406494_6977001e4c802.jpg', 'uploads/foto/1769406494_6977001e4c802.jpg', 'foto', 1, '2026-01-26 05:48:14'),
(77, 'provinsi', 3, '1769406514_69770032e4320.jpg', 'uploads/foto/1769406514_69770032e4320.jpg', 'foto', 1, '2026-01-26 05:48:34'),
(78, 'artikel', 4, '6979ab9f5ac59_1769581471.jpg', 'uploads/foto/6979ab9f5ac59_1769581471.jpg', 'foto', 1, '2026-01-28 06:24:31'),
(79, 'artikel', 2, '6979ac03930c7_1769581571.jpg', 'uploads/foto/6979ac03930c7_1769581571.jpg', 'foto', 1, '2026-01-28 06:26:11'),
(80, 'artikel', 2, '6979ac0394dc9_1769581571.jpg', 'uploads/foto/6979ac0394dc9_1769581571.jpg', 'foto', 0, '2026-01-28 06:26:11'),
(81, 'artikel', 1, '6979ac3078710_1769581616.jpg', 'uploads/foto/6979ac3078710_1769581616.jpg', 'foto', 1, '2026-01-28 06:26:56'),
(82, 'artikel', 3, '6979ac61c46be_1769581665.png', 'uploads/foto/6979ac61c46be_1769581665.png', 'foto', 1, '2026-01-28 06:27:45'),
(83, 'bandara', 1, '1769845880_697db47879dd8.webp', 'uploads/foto/1769845880_697db47879dd8.webp', 'foto', 1, '2026-01-31 07:51:20');

-- --------------------------------------------------------

--
-- Table structure for table `menu_kuliner`
--

CREATE TABLE `menu_kuliner` (
  `id` int(11) NOT NULL,
  `id_kuliner` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `nama_menu` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelabuhan`
--

CREATE TABLE `pelabuhan` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `nama_pelabuhan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelabuhan`
--

INSERT INTO `pelabuhan` (`id`, `id_provinsi`, `id_kota`, `nama_pelabuhan`, `deskripsi`) VALUES
(1, 4, 57, 'Pelabuhan  Bungus', 'Sejarah PPS Bungus diawali dari Proyek Pembangunan dan Pengembangan Perikanan Sumatera atau lebih dikenal dengan nama “Sumatera Fisheries Development Project” (SFDP) yang dimulai sejak tahun 1981 dan selesai tahun 1989 dengan sumber dana berasal dari pinjaman Bank Pembangunan Asia (ADB Loan 474-INO) sebesar US$ 9,3 Juta dan dana pendamping setiap Tahun Anggaran dari APBN. Pada periode ini SFDP telah berhasil membebaskan tanah seluas 14 Ha dan membangun beberapa fasilitas pokok, fasilitas fungsional dan fasilitas penunjang.\r\nPeriode berikutnya, kegiatan SFDP berakhir dan dilanjutkan oleh UPT Direktorat Jenderal Perikanan yang disebut dengan Pelabuhan Perikanan Nusantara Bungus berdasarkan SK. Mentan Nomor : 558/Kpts/OT.210/8/90 tanggal 4 Agustus 1990 (Vide Persetujuan Menteri Pendayagunaan Aparatur negara Nomor : B.590/I/90 tanggal 2 Juli 1990) dengan status eselon III/b.\r\nPerkembangan selanjutnya terhitung mulai tanggal 1 Mei 2001 Pelabuhan Perikanan Nusantara Bungus ditingkatkan statusnya menjadi eselon II/b dengan klasifikasi Pelabuhan Perikanan Samudera Bungus (PPSB) berdasarkan SK. Menteri Kelautan dan Perikanan Nomor : 26.I/MEN/ TAHUN 2001 (Vide Persetujuan Menteri Negara Pendayagunaan Aparatur Negara Nomor : 86/M.PAN/4/2001 tanggal 4 April 2001).');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('baru','diproses','selesai') DEFAULT 'baru',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penginapan`
--

CREATE TABLE `penginapan` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `id_wisata` int(11) DEFAULT NULL,
  `id_bandara` int(11) DEFAULT NULL,
  `nama_penginapan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `harga_mulai` int(11) DEFAULT NULL,
  `tipe` enum('hotel','homestay','villa','guesthouse','resort') DEFAULT 'hotel',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perbelanjaan`
--

CREATE TABLE `perbelanjaan` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `nama_perbelanjaan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `provinsi`
--

CREATE TABLE `provinsi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `color` varchar(20) DEFAULT '#3498db',
  `is_featured` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `provinsi`
--

INSERT INTO `provinsi` (`id`, `nama`, `slug`, `created_at`, `color`, `is_featured`) VALUES
(2, 'Aceh', 'aceh', '2025-12-30 21:34:40', '#e74c3c', 0),
(3, 'Sumatera Utara', 'sumatera-utara', '2025-12-30 21:34:40', '#3498db', 0),
(4, 'Sumatera Barat', 'sumatera-barat', '2025-12-30 21:34:40', '#9b59b6', 1),
(5, 'Riau', 'riau', '2025-12-30 21:34:40', '#1abc9c', 0),
(6, 'Kepulauan Riau', 'kepulauan-riau', '2025-12-30 21:34:40', '#f1c40f', 0),
(7, 'Jambi', 'jambi', '2025-12-30 21:34:40', '#e67e22', 0),
(8, 'Sumatera Selatan', 'sumatera-selatan', '2025-12-30 21:34:40', '#2ecc71', 0),
(9, 'Bangka Belitung', 'bangka-belitung', '2025-12-30 21:34:40', '#16a085', 0),
(10, 'Bengkulu', 'bengkulu', '2025-12-30 21:34:40', '#c0392b', 0),
(11, 'Lampung', 'lampung', '2025-12-30 21:34:40', '#2980b9', 0),
(12, 'DKI Jakarta', 'dki-jakarta', '2025-12-30 21:34:40', '#8e44ad', 0),
(13, 'Jawa Barat', 'jawa-barat', '2025-12-30 21:34:40', '#27ae60', 0),
(14, 'Jawa Tengah', 'jawa-tengah', '2025-12-30 21:34:40', '#d35400', 0),
(15, 'DI Yogyakarta', 'di-yogyakarta', '2025-12-30 21:34:40', '#f39c12', 1),
(16, 'Jawa Timur', 'jawa-timur', '2025-12-30 21:34:40', '#c0392b', 0),
(17, 'Banten', 'banten', '2025-12-30 21:34:40', '#7f8c8d', 0),
(18, 'Bali', 'bali', '2025-12-30 21:34:40', '#1abc9c', 1),
(19, 'Nusa Tenggara Barat', 'nusa-tenggara-barat', '2025-12-30 21:34:40', '#3498db', 0),
(20, 'Nusa Tenggara Timur', 'nusa-tenggara-timur', '2025-12-30 21:34:40', '#9b59b6', 0),
(21, 'Kalimantan Barat', 'kalimantan-barat', '2025-12-30 21:34:40', '#16a085', 0),
(22, 'Kalimantan Tengah', 'kalimantan-tengah', '2025-12-30 21:34:40', '#f1c40f', 0),
(23, 'Kalimantan Selatan', 'kalimantan-selatan', '2025-12-30 21:34:40', '#e67e22', 0),
(24, 'Kalimantan Timur', 'kalimantan-timur', '2025-12-30 21:34:40', '#2980b9', 0),
(25, 'Kalimantan Utara', 'kalimantan-utara', '2025-12-30 21:34:40', '#27ae60', 0),
(26, 'Sulawesi Utara', 'sulawesi-utara', '2025-12-30 21:34:40', '#c0392b', 0),
(27, 'Sulawesi Tengah', 'sulawesi-tengah', '2025-12-30 21:34:40', '#8e44ad', 0),
(28, 'Sulawesi Selatan', 'sulawesi-selatan', '2025-12-30 21:34:40', '#f39c12', 0),
(29, 'Sulawesi Tenggara', 'sulawesi-tenggara', '2025-12-30 21:34:40', '#16a085', 0),
(30, 'Gorontalo', 'gorontalo', '2025-12-30 21:34:40', '#3498db', 0),
(31, 'Sulawesi Barat', 'sulawesi-barat', '2025-12-30 21:34:40', '#7f8c8d', 0),
(32, 'Maluku', 'maluku', '2025-12-30 21:34:40', '#e74c3c', 0),
(33, 'Maluku Utara', 'maluku-utara', '2025-12-30 21:34:40', '#9b59b6', 0),
(34, 'Papua', 'papua', '2025-12-30 21:34:40', '#2980b9', 0),
(35, 'Papua Barat', 'papua-barat', '2025-12-30 21:34:40', '#27ae60', 0),
(36, 'Papua Selatan', 'papua-selatan', '2025-12-30 21:34:40', '#f1c40f', 0),
(37, 'Papua Tengah', 'papua-tengah', '2025-12-30 21:34:40', '#e67e22', 0),
(38, 'Papua Pegunungan', 'papua-pegunungan', '2025-12-30 21:34:40', '#8e44ad', 0),
(39, 'Papua Barat Daya', 'papua-barat-daya', '2025-12-30 21:34:40', '#16a085', 0);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'hero_title', 'Pesona Indonesia', '2026-01-24 07:05:12', '2026-01-24 07:05:12'),
(2, 'hero_subtitle', 'Jelajahi keindahan alam dan kekayaan budaya nusantara mulai dari sini.', '2026-01-24 07:05:12', '2026-01-24 07:05:12'),
(3, 'show_featured', '1', '2026-01-24 07:05:12', '2026-01-24 07:05:12'),
(4, 'featured_count', '3', '2026-01-24 07:05:12', '2026-01-24 07:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `transportation`
--

CREATE TABLE `transportation` (
  `id` int(11) NOT NULL,
  `kota_id` int(11) DEFAULT NULL,
  `nama` varchar(150) DEFAULT NULL,
  `tipe` enum('Pesawat','Kereta','Bus','Mobil','Motor','Kapal') DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wisata`
--

CREATE TABLE `wisata` (
  `id` int(11) NOT NULL,
  `kota_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_featured` int(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wisata`
--

INSERT INTO `wisata` (`id`, `kota_id`, `provinsi_id`, `nama`, `kategori`, `deskripsi`, `alamat`, `latitude`, `longitude`, `status`, `created_at`, `is_featured`) VALUES
(17, 58, 4, 'Jam Gadang', 'Wisata Sejarah & Ikon Kota', 'Menara jam bersejarah peninggalan Belanda yang dibangun pada tahun 1926 dan menjadi ikon utama Kota Bukittinggi serta pusat aktivitas wisata dan budaya masyarakat.', 'Benteng Ps. Atas, Kec. Guguk Panjang, Kota Bukittinggi, Sumatera Barat 26136', -0.30555600, 100.36916700, 'aktif', '2026-01-17 00:18:54', 1),
(18, 57, 4, 'Pantai Air Manis', 'Pantai', 'Pantai legendaris dengan Batu Malin Kundang dan panorama sunset.', 'Kelurahan Air Manis, Kecamatan Padang Selatan, Kota Padang', -1.00583300, 100.36194400, 'aktif', '2026-01-22 01:11:56', 0),
(19, 57, 4, 'Pantai Padang', 'Pantai', 'Pantai populer di pusat kota dengan wisata kuliner khas Minang.', 'Jl. Samudera, Kecamatan Padang Barat, Kota Padang', -0.94194400, 100.35138900, 'aktif', '2026-01-22 01:11:56', 1),
(20, 57, 4, 'Gunung Padang', 'Sejarah', 'Bukit bersejarah dengan pemandangan laut dan Kota Padang.', 'Kecamatan Padang Selatan, Kota Padang', -0.99888900, 100.36083300, 'aktif', '2026-01-22 01:11:56', 0),
(21, 58, 4, 'Ngarai Sianok', 'Alam', 'Lembah hijau dengan tebing curam dan aliran sungai.', 'Kecamatan Guguk Panjang, Kota Bukittinggi', -0.30472200, 100.36944400, 'aktif', '2026-01-22 01:11:56', 0),
(22, 58, 4, 'Lubang Jepang', 'Sejarah', 'Terowongan peninggalan Jepang pada masa Perang Dunia II.', 'Kota Bukittinggi, Sumatra Barat', -0.30583300, 100.36916700, 'aktif', '2026-01-22 01:11:56', 0),
(23, 59, 4, 'Ngalau Indah', 'Alam', 'Gua alam dengan stalaktit dan stalagmit yang eksotis.', 'Kota Payakumbuh, Sumatra Barat', -0.22166700, 100.63305600, 'aktif', '2026-01-22 01:11:56', 0),
(24, 60, 4, 'Pusat Dokumentasi Budaya Minangkabau', 'Budaya', 'Pusat informasi dan dokumentasi budaya Minangkabau.', 'Kota Padang Panjang, Sumatra Barat', -0.46694400, 100.39944400, 'aktif', '2026-01-22 01:11:56', 0),
(25, 61, 4, 'Pantai Gandoriah', 'Pantai', 'Pantai ikonik Kota Pariaman dengan akses ke pulau-pulau kecil.', 'Kecamatan Pariaman Tengah, Kota Pariaman', -0.61805600, 100.11944400, 'aktif', '2026-01-22 01:11:56', 0),
(26, 63, 4, 'Lubang Tambang Mbah Suro', 'Sejarah', 'Wisata tambang batu bara peninggalan Belanda.', 'Kota Sawahlunto, Sumatra Barat', -0.67750000, 100.78055600, 'aktif', '2026-01-22 01:11:56', 0),
(27, 64, 4, 'Danau Maninjau', 'Danau', 'Danau vulkanik besar dengan panorama alam sejuk.', 'Kecamatan Tanjung Raya, Kabupaten Agam', -0.30388900, 100.17472200, 'aktif', '2026-01-22 01:11:56', 0),
(28, 64, 4, 'Puncak Lawang', 'Alam', 'Spot paralayang dengan pemandangan Danau Maninjau.', 'Kecamatan Matur, Kabupaten Agam', -0.28333300, 100.21666700, 'aktif', '2026-01-22 01:11:56', 0),
(29, 67, 4, 'Lembah Harau', 'Alam', 'Lembah indah dengan tebing granit dan air terjun.', 'Kabupaten Lima Puluh Kota, Sumatra Barat', -0.11138900, 100.67694400, 'aktif', '2026-01-22 01:11:56', 0),
(30, 70, 4, 'Pantai Carocok Painan', 'Pantai', 'Pantai dengan jembatan menuju pulau kecil dan air laut jernih.', 'Painan, Kabupaten Pesisir Selatan', -1.35166700, 100.57333300, 'aktif', '2026-01-22 01:11:56', 0),
(31, 70, 4, 'Kawasan Wisata Mandeh', 'Bahari', 'Surga wisata bahari dengan gugusan pulau eksotis.', 'Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan', -1.16777800, 100.38111100, 'aktif', '2026-01-22 01:11:56', 0),
(32, 75, 4, 'Istano Basa Pagaruyung', 'Budaya', 'Istana adat Minangkabau yang megah dan bersejarah.', 'Batusangkar, Kabupaten Tanah Datar', -0.46916700, 100.61805600, 'aktif', '2026-01-22 01:11:56', 1),
(36, 56, 3, 'Danau Toba', NULL, 'Danau Toba adalah danau vulkanik terbesar di Indonesia sekaligus salah satu yang terbesar di dunia, terletak di Provinsi Sumatra Utara. Danau ini terbentuk dari letusan supervulkan sekitar 74.000 tahun yang lalu, yang menciptakan sebuah kaldera raksasa dengan keindahan alam yang luar biasa.\r\n\r\nDi tengah Danau Toba terdapat Pulau Samosir, sebuah pulau vulkanik yang kaya akan budaya dan tradisi masyarakat Batak. Pulau ini menjadi daya tarik utama dengan pemandangan perbukitan hijau, desa adat, serta rumah tradisional Batak yang unik dan bersejarah.\r\n\r\nAir Danau Toba yang jernih berpadu dengan udara sejuk pegunungan menciptakan suasana yang tenang dan menenangkan, menjadikannya destinasi ideal untuk berlibur, bersantai, maupun menikmati keindahan alam. Wisatawan dapat menikmati berbagai aktivitas seperti berkeliling danau, berenang, menikmati kuliner khas Batak, hingga menyaksikan pertunjukan budaya lokal.\r\n\r\nSebagai salah satu Destinasi Pariwisata Super Prioritas Indonesia, Danau Toba terus dikembangkan dengan fasilitas modern tanpa menghilangkan nilai budaya dan kelestarian alamnya. Keindahan alam, kekayaan budaya, dan sejarah geologinya menjadikan Danau Toba sebagai destinasi wisata yang wajib dikunjungi di Indonesia.', NULL, NULL, NULL, 'aktif', '2026-01-22 15:28:01', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_2fa_codes`
--
ALTER TABLE `admin_2fa_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_expires_at` (`expires_at`);

--
-- Indexes for table `admin_2fa_sessions`
--
ALTER TABLE `admin_2fa_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_token` (`session_token`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_expires_at` (`expires_at`);

--
-- Indexes for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_timestamp` (`timestamp`);

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bandara`
--
ALTER TABLE `bandara`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bandara_provinsi` (`provinsi_id`),
  ADD KEY `fk_bandara_kota` (`kota_id`);

--
-- Indexes for table `bioskop`
--
ALTER TABLE `bioskop`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bioskop_perbelanjaan` (`id_perbelanjaan`);

--
-- Indexes for table `kota`
--
ALTER TABLE `kota`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provinsi_id` (`provinsi_id`);

--
-- Indexes for table `kuliner`
--
ALTER TABLE `kuliner`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kuliner_provinsi` (`id_provinsi`),
  ADD KEY `fk_kuliner_kota` (`id_kota`),
  ADD KEY `fk_kuliner_wisata` (`id_wisata`),
  ADD KEY `fk_kuliner_bandara` (`id_bandara`),
  ADD KEY `fk_kuliner_menu` (`id_menu`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ref` (`ref_table`,`ref_id`),
  ADD KEY `idx_cover` (`ref_table`,`ref_id`,`is_cover`);

--
-- Indexes for table `menu_kuliner`
--
ALTER TABLE `menu_kuliner`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menu_kuliner_kuliner` (`id_kuliner`),
  ADD KEY `fk_menu_kuliner_kota` (`id_kota`),
  ADD KEY `fk_menu_kuliner_provinsi` (`id_provinsi`);

--
-- Indexes for table `pelabuhan`
--
ALTER TABLE `pelabuhan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pelabuhan_provinsi` (`id_provinsi`),
  ADD KEY `fk_pelabuhan_kota` (`id_kota`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penginapan`
--
ALTER TABLE `penginapan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_penginapan_provinsi` (`id_provinsi`),
  ADD KEY `fk_penginapan_kota` (`id_kota`),
  ADD KEY `fk_penginapan_wisata` (`id_wisata`),
  ADD KEY `fk_penginapan_bandara` (`id_bandara`);

--
-- Indexes for table `perbelanjaan`
--
ALTER TABLE `perbelanjaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_perbelanjaan_provinsi` (`id_provinsi`),
  ADD KEY `fk_perbelanjaan_kota` (`id_kota`);

--
-- Indexes for table `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `transportation`
--
ALTER TABLE `transportation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kota_id` (`kota_id`);

--
-- Indexes for table `wisata`
--
ALTER TABLE `wisata`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kota_id` (`kota_id`),
  ADD KEY `fk_wisata_provinsi` (`provinsi_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_2fa_codes`
--
ALTER TABLE `admin_2fa_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_2fa_sessions`
--
ALTER TABLE `admin_2fa_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bandara`
--
ALTER TABLE `bandara`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bioskop`
--
ALTER TABLE `bioskop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kota`
--
ALTER TABLE `kota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=400;

--
-- AUTO_INCREMENT for table `kuliner`
--
ALTER TABLE `kuliner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `menu_kuliner`
--
ALTER TABLE `menu_kuliner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pelabuhan`
--
ALTER TABLE `pelabuhan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penginapan`
--
ALTER TABLE `penginapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `perbelanjaan`
--
ALTER TABLE `perbelanjaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `provinsi`
--
ALTER TABLE `provinsi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transportation`
--
ALTER TABLE `transportation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wisata`
--
ALTER TABLE `wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_2fa_codes`
--
ALTER TABLE `admin_2fa_codes`
  ADD CONSTRAINT `admin_2fa_codes_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin_2fa_sessions`
--
ALTER TABLE `admin_2fa_sessions`
  ADD CONSTRAINT `admin_2fa_sessions_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  ADD CONSTRAINT `admin_login_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `bandara`
--
ALTER TABLE `bandara`
  ADD CONSTRAINT `fk_bandara_kota` FOREIGN KEY (`kota_id`) REFERENCES `kota` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bandara_provinsi` FOREIGN KEY (`provinsi_id`) REFERENCES `provinsi` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `bioskop`
--
ALTER TABLE `bioskop`
  ADD CONSTRAINT `fk_bioskop_perbelanjaan` FOREIGN KEY (`id_perbelanjaan`) REFERENCES `perbelanjaan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kota`
--
ALTER TABLE `kota`
  ADD CONSTRAINT `kota_ibfk_1` FOREIGN KEY (`provinsi_id`) REFERENCES `provinsi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kuliner`
--
ALTER TABLE `kuliner`
  ADD CONSTRAINT `fk_kuliner_bandara` FOREIGN KEY (`id_bandara`) REFERENCES `bandara` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuliner_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuliner_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu_kuliner` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_kuliner_provinsi` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuliner_wisata` FOREIGN KEY (`id_wisata`) REFERENCES `wisata` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `menu_kuliner`
--
ALTER TABLE `menu_kuliner`
  ADD CONSTRAINT `fk_menu_kuliner_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_menu_kuliner_kuliner` FOREIGN KEY (`id_kuliner`) REFERENCES `kuliner` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_menu_kuliner_provinsi` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pelabuhan`
--
ALTER TABLE `pelabuhan`
  ADD CONSTRAINT `fk_pelabuhan_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pelabuhan_provinsi` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penginapan`
--
ALTER TABLE `penginapan`
  ADD CONSTRAINT `fk_penginapan_bandara` FOREIGN KEY (`id_bandara`) REFERENCES `bandara` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penginapan_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penginapan_provinsi` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penginapan_wisata` FOREIGN KEY (`id_wisata`) REFERENCES `wisata` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `perbelanjaan`
--
ALTER TABLE `perbelanjaan`
  ADD CONSTRAINT `fk_perbelanjaan_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_perbelanjaan_provinsi` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transportation`
--
ALTER TABLE `transportation`
  ADD CONSTRAINT `transportation_ibfk_1` FOREIGN KEY (`kota_id`) REFERENCES `kota` (`id`);

--
-- Constraints for table `wisata`
--
ALTER TABLE `wisata`
  ADD CONSTRAINT `fk_wisata_provinsi` FOREIGN KEY (`provinsi_id`) REFERENCES `provinsi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `wisata_ibfk_1` FOREIGN KEY (`kota_id`) REFERENCES `kota` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
