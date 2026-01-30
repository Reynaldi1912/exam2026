-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 30, 2026 at 03:02 AM
-- Server version: 8.0.30
-- PHP Version: 8.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `exam2026`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint UNSIGNED NOT NULL,
  `exam_attempt_id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci,
  `score_obtained` decimal(8,2) NOT NULL DEFAULT '0.00',
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `exam_attempt_id`, `question_id`, `answer`, `score_obtained`, `is_correct`, `created_at`, `updated_at`) VALUES
(1, 4, 12, '{\"31\":\"<p>kepulauan<\\/p>\",\"32\":\"<p>pasir<\\/p>\",\"33\":\"<p>candi<\\/p>\",\"34\":\"<p>kota modern<\\/p>\"}', 5.00, 1, '2026-01-29 09:13:12', '2026-01-29 09:47:51'),
(2, 4, 8, '18', 5.00, 1, '2026-01-29 09:13:47', '2026-01-29 09:47:51'),
(3, 4, 6, '11', 0.00, 0, '2026-01-29 09:17:25', '2026-01-29 09:47:51'),
(4, 4, 9, '20', 5.00, 1, '2026-01-29 09:17:33', '2026-01-29 09:47:51'),
(5, 4, 7, '13', 0.00, 0, '2026-01-29 09:17:36', '2026-01-29 09:47:51'),
(7, 4, 10, '[\"22\",\"26\"]', 5.00, 1, '2026-01-29 09:21:38', '2026-01-29 09:47:51'),
(8, 5, 13, '38', 5.00, 1, '2026-01-29 15:56:13', '2026-01-29 15:59:42'),
(9, 5, 14, '40', 5.00, 1, '2026-01-29 15:56:45', '2026-01-29 15:59:42'),
(10, 5, 15, '44', 0.00, 0, '2026-01-29 15:56:48', '2026-01-29 15:59:42'),
(11, 5, 32, '113', 5.00, 1, '2026-01-29 15:59:18', '2026-01-29 15:59:42');

-- --------------------------------------------------------

--
-- Table structure for table `bank_options`
--

CREATE TABLE `bank_options` (
  `id` bigint UNSIGNED NOT NULL,
  `bank_question_id` bigint UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `matching_pair` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_options`
--

INSERT INTO `bank_options` (`id`, `bank_question_id`, `content`, `is_correct`, `matching_pair`, `created_at`, `updated_at`) VALUES
(1, 1, 'Meja', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(2, 1, 'Kursi', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(3, 1, 'Lemari', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(4, 1, 'Buku', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(5, 2, '24', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(6, 2, '32', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(7, 2, '30', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(8, 2, '18', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(9, 3, 'Semua A adalah C', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(10, 3, 'Semua C adalah A', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(11, 3, 'Sebagian A mungkin C', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(12, 3, 'Tidak ada hubungan antara A dan C', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(13, 4, 'Efisien', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(14, 4, 'Manjur', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(15, 4, 'Hemat', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(16, 4, 'Cepat', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(17, 5, 'Kekal', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(18, 5, 'Sementara', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(19, 5, 'Lama', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(20, 5, 'Tetap', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(21, 6, 'Sangat Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(22, 6, 'Setuju', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(23, 6, 'Tidak Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(24, 6, 'Sangat Tidak Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(25, 7, 'Menghindarinya', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(26, 7, 'Mencari bantuan orang lain segera', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(27, 7, 'Menganalisis dan mencari solusi sendiri dahulu', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(28, 7, 'Marah', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(29, 8, 'KAMU', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(30, 8, 'DIA', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(31, 8, 'KALIAN', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(32, 8, 'KAMI', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(33, 9, 'Melihat', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(34, 9, 'Memandang', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(35, 9, 'Menatap', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(36, 9, 'Mendengar', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(37, 10, '1 menit', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(38, 10, '5 menit', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(39, 10, '25 menit', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(40, 10, '0.5 menit', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(41, 11, 'Sangat Setuju', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(42, 11, 'Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(43, 11, 'Tidak Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(44, 11, 'Sangat Tidak Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(45, 12, 'T', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(46, 12, 'U', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(47, 12, 'S', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(48, 12, 'V', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(49, 13, 'Jalan', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(50, 13, 'Makanan', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(51, 13, 'Rumah', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(52, 13, 'Kerja', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(53, 14, 'Persegi', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(54, 14, 'Segitiga', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(55, 14, 'Pentagon', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(56, 14, 'Hexagon', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(57, 15, 'Sangat Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(58, 15, 'Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(59, 15, 'Tidak Setuju', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(60, 15, 'Sangat Tidak Setuju', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(61, 16, '10%', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(62, 16, '20%', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(63, 16, '25%', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(64, 16, '40%', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(65, 17, 'Nono', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(66, 17, 'Mary', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(67, 17, 'Nina', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(68, 17, 'Nona', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(69, 18, 'Es Batu', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(70, 18, 'Uap Air', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(71, 18, 'Raksa', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(72, 18, 'Batu Kapur', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(73, 19, 'Selalu', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(74, 19, 'Sering', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(75, 19, 'Jarang', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(76, 19, 'Tidak Pernah', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(77, 20, 'Negara', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(78, 20, 'Kota', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(79, 20, 'Hewan', 1, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(80, 20, 'Buah', 0, NULL, '2026-01-29 15:19:35', '2026-01-29 15:19:35');

-- --------------------------------------------------------

--
-- Table structure for table `bank_questions`
--

CREATE TABLE `bank_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `question_bank_id` bigint UNSIGNED NOT NULL,
  `type` enum('multiple_choice','essay','true_false','matching','short_essay','complex_multiple_choice') COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` double(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_questions`
--

INSERT INTO `bank_questions` (`id`, `question_bank_id`, `type`, `content`, `score`, `created_at`, `updated_at`) VALUES
(1, 1, 'multiple_choice', 'Manakah yang tidak termasuk dalam kelompoknya?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(2, 1, 'multiple_choice', 'Lanjutkan deret angka berikut: 2, 4, 8, 16, ...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(3, 1, 'multiple_choice', 'Jika \"SEMUA A adalah B\" dan \"SEBAGIAN B adalah C\", maka...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(4, 1, 'multiple_choice', 'Sinonim dari kata \"EFEKTIF\" adalah...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(5, 1, 'multiple_choice', 'Antonim dari kata \"ABADI\" adalah...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(6, 1, 'multiple_choice', 'Saya merasa lebih nyaman ketika bekerja dalam kelompok besar.', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(7, 1, 'multiple_choice', 'Ketika menghadapi masalah sulit, saya cenderung...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(8, 1, 'multiple_choice', 'Hubungan KITA : SAYA setara dengan hubungan MEREKA : ...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(9, 1, 'multiple_choice', 'Manakah dari kata berikut yang paling berbeda artinya?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(10, 1, 'multiple_choice', 'Jika 5 kucing menangkap 5 tikus dalam 5 menit, berapa menit yang dibutuhkan 1 kucing untuk menangkap 1 tikus?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(11, 1, 'multiple_choice', 'Saya lebih suka merencanakan segala sesuatu jauh-jauh hari daripada bertindak spontan.', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(12, 1, 'multiple_choice', 'Apa huruf selanjutnya dalam seri ini: A, C, F, J, O, ...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(13, 1, 'multiple_choice', 'Mobil : Bensin = Manusia : ...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(14, 1, 'multiple_choice', 'Mana bentuk yang memiliki sisi paling sedikit?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(15, 1, 'multiple_choice', 'Saya sering merasa cemas tanpa alasan yang jelas.', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(16, 1, 'multiple_choice', 'Berapa persen dari 40 adalah 10?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(17, 1, 'multiple_choice', 'Ayah Mary punya 5 anak perempuan: 1. Nana, 2. Nini, 3. Nunu, 4. Nene. Siapa nama anak kelima?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(18, 1, 'multiple_choice', 'Manakah yang merupakan benda cair?', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(19, 1, 'multiple_choice', 'Saya mudah memaafkan orang yang bersalah kepada saya.', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35'),
(20, 1, 'multiple_choice', 'Jika huruf \"A I S N G\" disusun ulang, akan membentuk nama seekor...', 5.00, '2026-01-29 15:19:35', '2026-01-29 15:19:35');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `grading_weights` json DEFAULT NULL,
  `duration_minutes` int NOT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `randomize_questions` tinyint(1) NOT NULL DEFAULT '0',
  `show_score` tinyint(1) NOT NULL DEFAULT '1',
  `show_rank` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `title`, `description`, `grading_weights`, `duration_minutes`, `start_time`, `end_time`, `is_active`, `randomize_questions`, `show_score`, `show_rank`, `created_at`, `updated_at`) VALUES
(1, 'Ujian Akhir Semester', 'Teknologi Web Modern • Kls 12 RPL', '{\"essay\": \"10\", \"matching\": \"5\", \"true_false\": \"1\", \"short_essay\": \"5\", \"multiple_choice\": \"5\", \"complex_multiple_choice\": \"5\"}', 1440, '2026-01-29 12:00:00', '2026-01-30 12:00:00', 1, 0, 0, 0, '2026-01-27 22:52:03', '2026-01-29 16:00:02'),
(2, 'Ujian PNS', 'ujian pns2026', '{\"essay\": \"10\", \"matching\": \"5\", \"true_false\": \"5\", \"short_essay\": \"5\", \"multiple_choice\": \"10\", \"complex_multiple_choice\": \"5\"}', 80, '2026-01-28 12:00:00', '2026-01-30 12:00:00', 1, 1, 0, 0, '2026-01-27 23:16:33', '2026-01-29 15:46:16');

-- --------------------------------------------------------

--
-- Table structure for table `exam_attempts`
--

CREATE TABLE `exam_attempts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `exam_id` bigint UNSIGNED NOT NULL,
  `question_order` json DEFAULT NULL,
  `doubt_questions` json DEFAULT NULL,
  `start_time` timestamp NOT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `score` decimal(8,2) DEFAULT NULL,
  `violation_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_attempts`
--

INSERT INTO `exam_attempts` (`id`, `user_id`, `exam_id`, `question_order`, `doubt_questions`, `start_time`, `end_time`, `score`, `violation_count`, `created_at`, `updated_at`) VALUES
(4, 3, 2, '[12, 8, 6, 9, 7, 11, 10]', '[1, 4]', '2026-01-29 08:56:14', '2026-01-29 09:47:51', 20.00, 0, '2026-01-29 08:56:14', '2026-01-29 09:47:51'),
(5, 3, 1, NULL, NULL, '2026-01-29 15:56:03', '2026-01-29 15:59:42', 15.00, 6, '2026-01-29 15:56:03', '2026-01-29 15:59:42');

-- --------------------------------------------------------

--
-- Table structure for table `exam_user`
--

CREATE TABLE `exam_user` (
  `id` bigint UNSIGNED NOT NULL,
  `exam_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_user`
--

INSERT INTO `exam_user` (`id`, `exam_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, 3, NULL, NULL),
(2, 1, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_28_054923_create_exams_table', 1),
(6, '2026_01_28_054923_create_questions_table', 1),
(7, '2026_01_28_054924_create_exam_attempts_table', 1),
(8, '2026_01_28_054924_create_options_table', 1),
(9, '2026_01_28_054925_create_answers_table', 1),
(10, '2026_01_28_061810_add_scheduling_to_exams_table', 2),
(11, '2026_01_28_073601_update_questions_and_options_content_to_longtext', 3),
(12, '2026_01_28_074306_add_grading_weights_to_exams_table', 4),
(13, '2026_01_28_074745_add_matching_pair_to_options_and_update_types', 5),
(14, '2026_01_28_074746_update_questions_type_enum', 5),
(15, '2026_01_28_091909_add_randomize_questions_to_exams_table', 6),
(16, '2026_01_28_163121_create_exam_user_table', 7),
(17, '2026_01_28_223000_add_question_order_to_exam_attempts_table', 8),
(18, '2026_01_29_163809_add_doubt_questions_to_exam_attempts_table', 9),
(19, '2026_01_29_220600_create_question_banks_table', 10),
(20, '2026_01_29_220601_create_bank_questions_table', 10),
(21, '2026_01_29_220820_create_question_bank_tables', 11),
(22, '2026_01_29_223441_add_visibility_settings_to_exams_table', 12),
(23, '2026_01_29_224749_add_violation_count_to_exam_attempts_table', 13),
(24, '2026_01_29_225122_add_origin_to_users_table', 14);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `matching_pair` longtext COLLATE utf8mb4_unicode_ci,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `question_id`, `content`, `matching_pair`, `is_correct`, `created_at`, `updated_at`) VALUES
(10, 6, '<p>1</p>', NULL, 1, '2026-01-28 02:14:00', '2026-01-28 02:14:00'),
(11, 6, '<p>2</p>', NULL, 0, '2026-01-28 02:14:00', '2026-01-28 02:14:00'),
(12, 7, '<p>Jakarta</p>', NULL, 1, '2026-01-28 14:36:16', '2026-01-28 14:36:16'),
(13, 7, '<p>Bali</p>', NULL, 0, '2026-01-28 14:36:16', '2026-01-28 14:36:16'),
(14, 7, '<p>Jogjakarta</p>', NULL, 0, '2026-01-28 14:36:16', '2026-01-28 14:36:16'),
(15, 7, '<p>Surabaya</p>', NULL, 0, '2026-01-28 14:36:17', '2026-01-28 14:36:17'),
(18, 8, 'Benar', NULL, 1, '2026-01-28 14:36:47', '2026-01-28 14:36:47'),
(19, 8, 'Salah', NULL, 0, '2026-01-28 14:36:47', '2026-01-28 14:36:47'),
(20, 9, 'Benar', NULL, 1, '2026-01-28 14:42:35', '2026-01-28 14:42:35'),
(21, 9, 'Salah', NULL, 0, '2026-01-28 14:42:35', '2026-01-28 14:42:35'),
(22, 10, '<p>Indonesia</p>', NULL, 1, '2026-01-28 14:43:33', '2026-01-28 14:43:33'),
(23, 10, '<p>Amerika</p>', NULL, 0, '2026-01-28 14:43:33', '2026-01-28 14:43:33'),
(24, 10, '<p>Brasil</p>', NULL, 0, '2026-01-28 14:43:33', '2026-01-28 14:43:33'),
(25, 10, '<p>Inggris</p>', NULL, 0, '2026-01-28 14:43:33', '2026-01-28 14:43:33'),
(26, 10, '<p>Jepang</p>', NULL, 1, '2026-01-28 14:43:33', '2026-01-28 14:43:33'),
(31, 12, '<p>Indonesia</p>', '<p>kepulauan</p>', 1, '2026-01-28 14:47:48', '2026-01-28 14:47:48'),
(32, 12, '<p>Mesir</p>', '<p>pasir</p>', 1, '2026-01-28 14:47:48', '2026-01-28 14:47:48'),
(33, 12, '<p>Thailand</p>', '<p>candi</p>', 1, '2026-01-28 14:47:48', '2026-01-28 14:47:48'),
(34, 12, '<p>Jepang</p>', '<p>kota modern</p>', 1, '2026-01-28 14:47:48', '2026-01-28 14:47:48'),
(35, 13, 'Meja', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(36, 13, 'Kursi', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(37, 13, 'Lemari', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(38, 13, 'Buku', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(39, 14, '24', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(40, 14, '32', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(41, 14, '30', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(42, 14, '18', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(43, 15, 'Semua A adalah C', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(44, 15, 'Semua C adalah A', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(45, 15, 'Sebagian A mungkin C', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(46, 15, 'Tidak ada hubungan antara A dan C', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(47, 16, 'Efisien', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(48, 16, 'Manjur', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(49, 16, 'Hemat', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(50, 16, 'Cepat', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(51, 17, 'Kekal', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(52, 17, 'Sementara', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(53, 17, 'Lama', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(54, 17, 'Tetap', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(55, 18, 'Sangat Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(56, 18, 'Setuju', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(57, 18, 'Tidak Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(58, 18, 'Sangat Tidak Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(59, 19, 'Menghindarinya', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(60, 19, 'Mencari bantuan orang lain segera', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(61, 19, 'Menganalisis dan mencari solusi sendiri dahulu', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(62, 19, 'Marah', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(63, 20, 'KAMU', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(64, 20, 'DIA', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(65, 20, 'KALIAN', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(66, 20, 'KAMI', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(67, 21, 'Melihat', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(68, 21, 'Memandang', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(69, 21, 'Menatap', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(70, 21, 'Mendengar', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(71, 22, '1 menit', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(72, 22, '5 menit', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(73, 22, '25 menit', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(74, 22, '0.5 menit', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(75, 23, 'Sangat Setuju', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(76, 23, 'Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(77, 23, 'Tidak Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(78, 23, 'Sangat Tidak Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(79, 24, 'T', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(80, 24, 'U', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(81, 24, 'S', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(82, 24, 'V', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(83, 25, 'Jalan', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(84, 25, 'Makanan', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(85, 25, 'Rumah', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(86, 25, 'Kerja', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(87, 26, 'Persegi', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(88, 26, 'Segitiga', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(89, 26, 'Pentagon', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(90, 26, 'Hexagon', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(91, 27, 'Sangat Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(92, 27, 'Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(93, 27, 'Tidak Setuju', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(94, 27, 'Sangat Tidak Setuju', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(95, 28, '10%', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(96, 28, '20%', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(97, 28, '25%', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(98, 28, '40%', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(99, 29, 'Nono', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(100, 29, 'Mary', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(101, 29, 'Nina', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(102, 29, 'Nona', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(103, 30, 'Es Batu', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(104, 30, 'Uap Air', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(105, 30, 'Raksa', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(106, 30, 'Batu Kapur', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(107, 31, 'Selalu', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(108, 31, 'Sering', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(109, 31, 'Jarang', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(110, 31, 'Tidak Pernah', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(111, 32, 'Negara', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(112, 32, 'Kota', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(113, 32, 'Hewan', NULL, 1, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(114, 32, 'Buah', NULL, 0, '2026-01-29 15:27:03', '2026-01-29 15:27:03');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint UNSIGNED NOT NULL,
  `exam_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `exam_id`, `type`, `content`, `score`, `created_at`, `updated_at`) VALUES
(6, 2, 'multiple_choice', '<p>1+1 ?</p>', 10, '2026-01-28 02:14:00', '2026-01-28 02:14:00'),
(7, 2, 'multiple_choice', '<p>Ibu Kota Indonesia</p>', 10, '2026-01-28 14:36:16', '2026-01-28 14:36:16'),
(8, 2, 'true_false', '<p>Apakah Ayam berkokok ?</p>', 5, '2026-01-28 14:36:37', '2026-01-28 14:36:37'),
(9, 2, 'true_false', '<p>Air itu basah ?</p>', 5, '2026-01-28 14:42:35', '2026-01-28 14:42:35'),
(10, 2, 'complex_multiple_choice', '<p>Nama Negara Asia ?</p>', 5, '2026-01-28 14:43:33', '2026-01-28 14:43:33'),
(11, 2, 'short_essay', '<p>Apa itu MSCI ?</p>', 5, '2026-01-28 14:43:54', '2026-01-28 14:43:54'),
(12, 2, 'matching', '<p>jodohkan ini ?</p>', 5, '2026-01-28 14:44:48', '2026-01-28 14:44:48'),
(13, 1, 'multiple_choice', 'Manakah yang tidak termasuk dalam kelompoknya?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(14, 1, 'multiple_choice', 'Lanjutkan deret angka berikut: 2, 4, 8, 16, ...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(15, 1, 'multiple_choice', 'Jika \"SEMUA A adalah B\" dan \"SEBAGIAN B adalah C\", maka...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(16, 1, 'multiple_choice', 'Sinonim dari kata \"EFEKTIF\" adalah...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(17, 1, 'multiple_choice', 'Antonim dari kata \"ABADI\" adalah...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(18, 1, 'multiple_choice', 'Saya merasa lebih nyaman ketika bekerja dalam kelompok besar.', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(19, 1, 'multiple_choice', 'Ketika menghadapi masalah sulit, saya cenderung...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(20, 1, 'multiple_choice', 'Hubungan KITA : SAYA setara dengan hubungan MEREKA : ...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(21, 1, 'multiple_choice', 'Manakah dari kata berikut yang paling berbeda artinya?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(22, 1, 'multiple_choice', 'Jika 5 kucing menangkap 5 tikus dalam 5 menit, berapa menit yang dibutuhkan 1 kucing untuk menangkap 1 tikus?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(23, 1, 'multiple_choice', 'Saya lebih suka merencanakan segala sesuatu jauh-jauh hari daripada bertindak spontan.', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(24, 1, 'multiple_choice', 'Apa huruf selanjutnya dalam seri ini: A, C, F, J, O, ...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(25, 1, 'multiple_choice', 'Mobil : Bensin = Manusia : ...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(26, 1, 'multiple_choice', 'Mana bentuk yang memiliki sisi paling sedikit?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(27, 1, 'multiple_choice', 'Saya sering merasa cemas tanpa alasan yang jelas.', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(28, 1, 'multiple_choice', 'Berapa persen dari 40 adalah 10?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(29, 1, 'multiple_choice', 'Ayah Mary punya 5 anak perempuan: 1. Nana, 2. Nini, 3. Nunu, 4. Nene. Siapa nama anak kelima?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(30, 1, 'multiple_choice', 'Manakah yang merupakan benda cair?', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(31, 1, 'multiple_choice', 'Saya mudah memaafkan orang yang bersalah kepada saya.', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03'),
(32, 1, 'multiple_choice', 'Jika huruf \"A I S N G\" disusun ulang, akan membentuk nama seekor...', 5, '2026-01-29 15:27:03', '2026-01-29 15:27:03');

-- --------------------------------------------------------

--
-- Table structure for table `question_banks`
--

CREATE TABLE `question_banks` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_banks`
--

INSERT INTO `question_banks` (`id`, `user_id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tes Psikologi Umum', 'Bank soal untuk tes potensi akademik dan kepribadian (20 Soal).', '2026-01-29 15:19:35', '2026-01-29 15:19:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `origin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','participant') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'participant',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `origin`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@school.com', NULL, 'admin', NULL, '21232f297a57a5a743894a0e4a801fc3', NULL, '2026-01-27 22:52:03', '2026-01-27 22:52:03'),
(2, 'siswa', 'siswa', 'siswa@school.com', NULL, 'participant', NULL, 'bcd724d15cde8c47650fda962968f102', NULL, '2026-01-27 22:52:03', '2026-01-28 09:27:24'),
(3, 'reynaldi', 'reynaldi', NULL, 'SMA 1 PGRI', 'participant', NULL, 'ae0b2b2d9c8c4662d42042dd3ae376b2', NULL, '2026-01-28 09:25:17', '2026-01-29 15:54:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `answers_exam_attempt_id_foreign` (`exam_attempt_id`),
  ADD KEY `answers_question_id_foreign` (`question_id`);

--
-- Indexes for table `bank_options`
--
ALTER TABLE `bank_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bank_options_bank_question_id_foreign` (`bank_question_id`);

--
-- Indexes for table `bank_questions`
--
ALTER TABLE `bank_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bank_questions_question_bank_id_foreign` (`question_bank_id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_attempts_user_id_foreign` (`user_id`),
  ADD KEY `exam_attempts_exam_id_foreign` (`exam_id`);

--
-- Indexes for table `exam_user`
--
ALTER TABLE `exam_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_user_exam_id_foreign` (`exam_id`),
  ADD KEY `exam_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `options_question_id_foreign` (`question_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_exam_id_foreign` (`exam_id`);

--
-- Indexes for table `question_banks`
--
ALTER TABLE `question_banks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_banks_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `bank_options`
--
ALTER TABLE `bank_options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `bank_questions`
--
ALTER TABLE `bank_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_user`
--
ALTER TABLE `exam_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `question_banks`
--
ALTER TABLE `question_banks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_exam_attempt_id_foreign` FOREIGN KEY (`exam_attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bank_options`
--
ALTER TABLE `bank_options`
  ADD CONSTRAINT `bank_options_bank_question_id_foreign` FOREIGN KEY (`bank_question_id`) REFERENCES `bank_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bank_questions`
--
ALTER TABLE `bank_questions`
  ADD CONSTRAINT `bank_questions_question_bank_id_foreign` FOREIGN KEY (`question_bank_id`) REFERENCES `question_banks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD CONSTRAINT `exam_attempts_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_user`
--
ALTER TABLE `exam_user`
  ADD CONSTRAINT `exam_user_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `question_banks`
--
ALTER TABLE `question_banks`
  ADD CONSTRAINT `question_banks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
