-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 09 Des 2026 pada 19.52
-- Versi server: 10.11.20-MariaDB-cll-lve
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `pent6488_pendisconnect`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `id_submission` int(11) NOT NULL,
  `activity` varchar(255) NOT NULL,
  `status_tujuan` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `userid` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `history`
--

INSERT INTO `history` (`id`, `id_submission`, `activity`, `status_tujuan`, `catatan`, `userid`, `created_at`, `updated_at`) VALUES
(1, 1, 'Membuat pengajuan baru dengan kode: SUB-00001', '1', '', '1', '2026-09-26 20:42:10', '2026-09-26 20:42:10'),
(2, 1, 'Pengajuan selesai diverifikasi OKH dan dilanjutkan untuk di reviu substansi.', '2', NULL, '1', '2026-09-26 21:20:01', '2026-09-26 21:20:01'),
(3, 1, 'Pengajuan selesai direviu substansi dan dilanjutkan untuk proses di Approval Pimpinan.', '3', NULL, '1', '2026-09-26 21:20:39', '2026-09-26 21:20:39'),
(4, 1, 'Pengajuan selesai approval pimpinan dan dilanjutkan untuk diterbitkan dalam repository.', '4', NULL, '1', '2026-09-26 21:20:56', '2026-09-26 21:20:56'),
(5, 2, 'Membuat pengajuan baru dengan kode: SUB-00002', '1', '', '1', '2026-09-27 17:00:23', '2026-09-27 17:00:23'),
(6, 2, 'Pengajuan selesai diverifikasi OKH dan dilanjutkan untuk di reviu substansi.', '2', NULL, '1', '2026-09-27 17:00:39', '2026-09-27 17:00:39'),
(7, 3, 'Membuat pengajuan baru dengan kode: SUB-00003', '1', '', '2', '2026-12-08 09:53:03', '2026-12-08 09:53:03'),
(8, 3, 'Pengajuan selesai diverifikasi OKH dan dilanjutkan untuk di reviu substansi.', '2', 'Sudah sesuai', '2', '2026-12-08 09:53:41', '2026-12-08 09:53:41'),
(9, 3, 'Pengajuan selesai direviu substansi dan dilanjutkan untuk proses di Approval Pimpinan.', '3', NULL, '2', '2026-12-08 09:54:05', '2026-12-08 09:54:05'),
(10, 3, 'Pengajuan selesai approval pimpinan dan dilanjutkan untuk diterbitkan dalam repository.', '4', NULL, '2', '2026-12-08 09:54:25', '2026-12-08 09:54:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_jenis_dokumen`
--

CREATE TABLE `master_jenis_dokumen` (
  `id` int(11) NOT NULL,
  `id_master_layanan` int(11) NOT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `contoh_dokumen` varchar(255) DEFAULT NULL,
  `is_deleted` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `master_jenis_dokumen`
--

INSERT INTO `master_jenis_dokumen` (`id`, `id_master_layanan`, `nama_dokumen`, `keterangan`, `contoh_dokumen`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nota Kesepahaman/NK', NULL, NULL, 0, '2026-09-11 18:47:39', NULL),
(2, 1, 'Perjanjian Kerja Sama/PKS', NULL, NULL, 0, '2026-09-11 18:47:39', NULL),
(3, 1, 'Hibah', NULL, NULL, 0, '2026-09-13 13:31:11', NULL),
(4, 1, 'Bantuan', NULL, NULL, 0, '2026-09-13 13:31:11', NULL),
(5, 2, 'Rekomendasi Studi', NULL, NULL, 0, '2026-09-13 13:32:47', NULL),
(6, 2, 'Penyetaraan Ijazah', NULL, NULL, 0, '2026-09-13 13:32:47', NULL),
(7, 2, 'Verifikasi', NULL, NULL, 0, '2026-09-13 13:32:47', NULL),
(8, 2, 'ITAS', NULL, NULL, 0, '2026-09-13 13:32:47', NULL),
(9, 2, 'Visa', NULL, NULL, 0, '2026-09-13 13:32:47', NULL),
(10, 2, 'RPTKA', NULL, NULL, 0, '2026-09-13 13:32:47', NULL),
(11, 5, 'Proposal', 'Proposal Pengajuan atau Pengusulan', NULL, 0, '2026-09-25 07:50:26', '2026-09-25 07:50:26'),
(12, 5, 'Rancangan Surat Keputusan', 'Rancangan Surat Keputusan', NULL, 0, '2026-09-25 07:54:20', '2026-09-25 07:54:20'),
(13, 5, 'Dokumen Usulan', NULL, NULL, 1, '2026-09-25 07:54:49', '2026-09-25 20:25:42'),
(14, 1, 'Dokumen Usulan', NULL, NULL, 0, '2026-09-25 07:54:56', '2026-09-25 07:54:56'),
(15, 2, 'Dokumen Usulan', NULL, NULL, 1, '2026-09-25 07:55:03', '2026-09-25 20:25:50'),
(16, 2, 'Surat Pengantar Izin Produk', 'Surat Pengantar Izin Produk', NULL, 0, '2026-09-25 07:55:41', '2026-09-25 07:55:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_jenis_pengajuan`
--

CREATE TABLE `master_jenis_pengajuan` (
  `id` int(11) NOT NULL,
  `nama_pengajuan` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `master_jenis_pengajuan`
--

INSERT INTO `master_jenis_pengajuan` (`id`, `nama_pengajuan`, `catatan`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Telaah dan Penyusunan', NULL, 0, '2026-09-11 19:17:01', NULL),
(2, 'Permohonan Surat Pengantar', NULL, 0, '2026-09-11 19:17:01', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_layanan`
--

CREATE TABLE `master_layanan` (
  `id` int(11) NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `deskripsi` int(11) DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `master_layanan`
--

INSERT INTO `master_layanan` (`id`, `nama_layanan`, `deskripsi`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Layanan Kerja Sama', NULL, 1, '2026-09-13 13:17:52', '2026-09-25 20:26:25'),
(2, 'Layanan Luar Negeri', NULL, 0, '2026-09-13 13:17:52', '2026-09-13 13:17:35'),
(5, 'Layanan Sekretariat Pustakawan dan Penerjemah', NULL, 0, '2026-09-16 18:02:08', '2026-09-16 18:03:22'),
(6, 'Layanan Perubahan Ortaket PTKIN', NULL, 0, '2026-09-25 16:42:11', '2026-09-25 16:42:11'),
(7, 'Layanan Penyusunan/Telaah Surat Keputusan', NULL, 0, '2026-09-25 16:44:52', '2026-09-25 16:44:52'),
(8, 'Layanan Kerja Sama Pelayanan Hukum Ortala', NULL, 0, '2026-09-25 16:47:03', '2026-09-25 16:47:03'),
(9, 'Layanan Kerja Sama', NULL, 0, '2026-09-25 16:48:08', '2026-09-25 16:48:08'),
(10, 'Layanan Hukum pada Katalog Layanan', NULL, 0, '2026-09-25 16:48:34', '2026-09-25 16:48:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_smtp_configs`
--

CREATE TABLE `master_smtp_configs` (
  `id` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `mail_host` varchar(255) NOT NULL,
  `mail_port` int(10) UNSIGNED NOT NULL DEFAULT 587,
  `mail_encryption` enum('tls','ssl','none') NOT NULL DEFAULT 'tls',
  `mail_username` varchar(255) NOT NULL,
  `mail_password` text NOT NULL,
  `mail_from_address` varchar(255) NOT NULL,
  `mail_from_name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `master_smtp_configs`
--

INSERT INTO `master_smtp_configs` (`id`, `mail_host`, `mail_port`, `mail_encryption`, `mail_username`, `mail_password`, `mail_from_address`, `mail_from_name`, `status`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'mail.pendisconnect.id', 587, 'tls', 'no-reply@pendisconnect.id', 'eyJpdiI6IlhNdkoyOHhXT1huUitGTytaY3RZU3c9PSIsInZhbHVlIjoid04zaVFxcWoyTTJEVkFpU01DamxFZz09IiwibWFjIjoiM2ExYWNkZTIxYWZhNDkwNjYyYzQ1ZTBjOWNhYzg4OTg2ODVhZWVkYzdhZmFhMjhmZWJhZjRlMGI5ZjAzOWMxOCJ9', 'no-reply@pendisconnect.id', 'Pendis Connect System', 1, NULL, '2026-09-25 08:38:26', '2026-09-25 08:44:26', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_status`
--

CREATE TABLE `master_status` (
  `id` int(11) NOT NULL,
  `nama_status` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `color` varchar(25) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `master_status`
--

INSERT INTO `master_status` (`id`, `nama_status`, `deskripsi`, `color`, `created_at`, `updated_at`) VALUES
(0, 'Draft', 'Pengajuan baru dibuat, masih bisa diedit', '#6B7280', '2026-09-13 10:05:49', NULL),
(1, 'Pengajuan Baru', 'Pengajuan dibuat, sudah tidak bisa diedit', '#2563EB', '2026-09-11 20:23:41', NULL),
(2, 'Verifikasi OKH', '', '#D97706', '2026-09-11 20:24:14', NULL),
(3, 'Reviu', 'Review oleh unit teknis', '#0891B2', '2026-09-11 20:24:14', NULL),
(4, 'Disetujui', 'Approve oleh pimpinan', '#268c28', '2026-09-11 20:25:12', NULL),
(5, 'Repository', 'Arsip final + monitoring masa berlaku', '#6F42C1', '2026-09-11 20:25:12', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_unit_kerja`
--

CREATE TABLE `master_unit_kerja` (
  `id` int(11) NOT NULL,
  `nama_unit_kerja` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `master_unit_kerja`
--

INSERT INTO `master_unit_kerja` (`id`, `nama_unit_kerja`, `catatan`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'Sekretariat', NULL, 0, '2026-09-11 11:07:04', '2026-09-11 11:07:04'),
(2, 'Direktorat KSKK Madrasah', NULL, 0, '2026-09-11 11:07:14', '2026-09-11 11:07:14'),
(3, 'Direktorat GTK Madrasah', NULL, 0, '2026-09-11 11:07:23', '2026-09-11 11:07:23'),
(4, 'Direktorat PTKI', NULL, 0, '2026-09-11 11:07:34', '2026-09-11 11:07:34'),
(5, 'Direktorat PAI', NULL, 0, '2026-09-11 11:07:45', '2026-09-11 11:07:45'),
(6, 'Direktorat Pesantren', NULL, 0, '2026-09-11 11:07:57', '2026-09-11 11:07:57'),
(7, 'Kanwil Kemenag', NULL, 0, '2026-09-25 19:13:38', '2026-09-25 19:13:38'),
(8, 'PTKIN', NULL, 0, '2026-09-25 19:13:44', '2026-09-25 19:13:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_akses`
--

CREATE TABLE `menu_akses` (
  `id` int(11) NOT NULL,
  `userid` varchar(50) DEFAULT NULL,
  `menu_group_id` int(11) DEFAULT NULL,
  `allowed_ip` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_ip`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `menu_akses`
--

INSERT INTO `menu_akses` (`id`, `userid`, `menu_group_id`, `allowed_ip`, `created_at`, `updated_at`) VALUES
(1, 'arham', 1, '[\"*\"]', '2023-01-28 14:05:50', '2023-01-28 14:10:35'),
(2, 'ariefhs', 1, '[\"*\"]', '2026-09-10 20:22:33', NULL),
(3, 'nadhifa', 1, '[\"*\"]', '2026-12-07 10:23:05', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_group`
--

CREATE TABLE `menu_group` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `menu_group`
--

INSERT INTO `menu_group` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Superadmin', '2023-01-28 14:05:22', '2023-01-28 14:05:24'),
(2, 'Operator Unit', '2026-09-26 18:35:24', '2026-09-26 18:35:26'),
(3, 'Verifikator', '2026-09-26 18:35:30', '2026-09-26 18:35:30'),
(4, 'Reviewer', '2026-09-26 18:35:34', '2026-09-26 18:35:34'),
(5, 'Pimpinan', '2026-09-26 18:35:39', '2026-09-26 18:35:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_group_akses`
--

CREATE TABLE `menu_group_akses` (
  `id` int(11) NOT NULL,
  `group_id` varchar(50) DEFAULT NULL,
  `menu_id` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `menu_group_akses`
--

INSERT INTO `menu_group_akses` (`id`, `group_id`, `menu_id`, `created_at`, `updated_at`) VALUES
(1, '1', '1', '2023-01-28 14:05:35', '2023-01-28 14:05:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_master`
--

CREATE TABLE `menu_master` (
  `id` int(11) NOT NULL,
  `no_urut` int(11) DEFAULT NULL,
  `id_header` varchar(255) DEFAULT NULL,
  `modul` varchar(255) DEFAULT NULL,
  `nama_menu` varchar(255) DEFAULT NULL,
  `type_menu` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `route_name` varchar(255) DEFAULT NULL,
  `class` varchar(255) DEFAULT NULL,
  `controller` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `menu_master`
--

INSERT INTO `menu_master` (`id`, `no_urut`, `id_header`, `modul`, `nama_menu`, `type_menu`, `icon`, `route_name`, `class`, `controller`, `url`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Dashboard', 'Dashboard', 'header', 'fas fa-tachometer-alt', 'dashboard', 'nav-item', 'HomeController@index', '/home', '2023-01-28 07:04:48', '2026-09-10 12:17:14'),
(2, 13, NULL, NULL, 'SYSTEM', 'header', NULL, NULL, 'nav-header', NULL, NULL, '2023-01-29 02:14:31', '2026-09-25 08:27:28'),
(3, 12, NULL, 'Users', 'Users', 'header', 'fas fa-users', 'system.users', 'nav-item', 'SystemController@viewUsers', 'users', '2023-01-29 02:21:17', '2026-09-25 08:27:33'),
(4, 14, NULL, 'Menu', 'Master Menu', 'header', 'fas fa-bars', NULL, 'nav-item', NULL, NULL, '2023-02-02 02:39:31', '2026-09-25 08:28:34'),
(5, 1, '4', 'Menu', 'Data Menu', 'child', 'fas fa-circle', 'system.menu', 'nav-item', 'SystemController@viewMenu', 'menu', '2023-02-02 02:49:45', '2023-02-02 03:59:46'),
(7, 2, '4', 'Menu', 'User Akses', 'child', 'fas fa-cirlce', 'menu.akses-user', 'nav-item', 'SystemController@viewMenu', 'system/akses-user', '2023-02-05 18:31:33', '2026-09-25 08:30:16'),
(8, 8, NULL, NULL, 'MASTER', 'header', NULL, NULL, 'nav-header', NULL, NULL, '2023-02-05 18:42:14', '2026-09-25 08:26:06'),
(10, 9, NULL, 'Unit Kerja', 'Unit Kerja', 'header', 'fas fa-network-wired', 'master-unit', 'nav-item', 'UnitController@viewMaster', 'master/unit-kerja', '2026-09-10 13:38:25', '2026-09-25 08:26:38'),
(11, 2, NULL, NULL, 'WORKFLOW', 'header', NULL, NULL, 'nav-header', NULL, NULL, '2026-09-11 11:09:01', NULL),
(12, 3, NULL, 'Workflow', 'Pengajuan', 'header', 'fas fa-paper-plane', 'workflow.pengajuan', 'nav-item', 'WorkflowController@viewPengajuan', 'workflow/pengajuan', '2026-09-11 11:17:33', '2026-09-13 04:31:01'),
(13, 4, NULL, 'Workflow', 'Verifikasi OKH', 'header', 'fas fa-user-check', 'workflow.verifikasi-okh', 'nav-item', 'WorkflowController@viewVerifikasi', 'workflow/verifikasi-okh', '2026-09-11 11:17:33', '2026-09-12 12:59:29'),
(14, 6, NULL, 'Workflow', 'Reviu', 'header', 'fas fa-search', 'workflow.reviu-substansi', 'nav-item', 'WorkflowController@viewReviewSubstansi', 'workflow/reviu-substansi', '0000-00-00 00:00:00', '2026-09-25 08:29:03'),
(16, 7, NULL, 'Workflow', 'Approval Pimpinan', 'header', 'fas fa-check-double', 'workflow.approval-pimpinan', 'nav-item', 'WorkflowController@viewApprovalPimpinan', 'workflow/approval-pimpinan', '2026-09-13 04:34:12', '2026-09-25 08:28:58'),
(17, 10, NULL, 'Jenis Layanan', 'Jenis Layanan', 'header', 'fas fa-concierge-bell', 'master-layanan', 'nav-item', 'ServiceController@viewMaster', 'master/jenis-layanan', '2026-09-10 13:38:25', '2026-09-25 08:26:42'),
(18, 11, NULL, 'Jenis Dokumen', 'Jenis Dokumen', 'header', 'fas fa-copy', 'master-dokumen', 'nav-item', 'DokumenController@viewMaster', 'master/jenis-dokumen', '2026-09-10 13:38:25', '2026-09-25 08:26:46'),
(19, 15, NULL, 'SMTP', 'SMTP Config', 'header', 'fas fa-cogs', 'admin.smtp.index', 'nav-item', 'SmtpConfigController@index', 'smtp', '2023-02-02 02:39:31', '2026-09-25 08:28:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `submission_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `url` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `submission_id`, `type`, `title`, `message`, `url`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00001 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/1/detail-pengajuan', 1, '2026-09-26 15:02:48', '2026-09-26 13:42:11', '2026-09-26 15:02:48'),
(2, 2, 1, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00001 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/1/detail-pengajuan', 1, '2026-09-26 14:56:19', '2026-09-26 13:42:11', '2026-09-26 14:56:19'),
(3, 1, 1, 'Reviu', 'Reviu', 'Pengajuan SUB-00001 memerlukan Reviu.', 'https://pendisconnect.id/workflow/1/detail-pengajuan', 1, '2026-09-26 15:02:48', '2026-09-26 14:20:02', '2026-09-26 15:02:48'),
(4, 2, 1, 'Reviu', 'Reviu', 'Pengajuan SUB-00001 memerlukan Reviu.', 'https://pendisconnect.id/workflow/1/detail-pengajuan', 0, NULL, '2026-09-26 14:20:02', '2026-09-26 14:20:02'),
(5, 1, 1, 'Approval', 'Approval Pimpinan', 'Pengajuan SUB-00001 memerlukan approval pimpinan.', 'https://pendisconnect.id/workflow/1/detail-pengajuan', 1, '2026-09-26 15:02:48', '2026-09-26 14:20:39', '2026-09-26 15:02:48'),
(6, 2, 1, 'Approval', 'Approval Pimpinan', 'Pengajuan SUB-00001 memerlukan approval pimpinan.', 'https://pendisconnect.id/workflow/1/detail-pengajuan', 0, NULL, '2026-09-26 14:20:39', '2026-09-26 14:20:39'),
(7, 1, 2, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00002 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/2/detail-pengajuan', 0, NULL, '2026-09-27 10:00:23', '2026-09-27 10:00:23'),
(8, 2, 2, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00002 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/2/detail-pengajuan', 0, NULL, '2026-09-27 10:00:23', '2026-09-27 10:00:23'),
(9, 1, 2, 'Reviu', 'Reviu', 'Pengajuan SUB-00002 memerlukan Reviu.', 'https://pendisconnect.id/workflow/2/detail-pengajuan', 0, NULL, '2026-09-27 10:00:39', '2026-09-27 10:00:39'),
(10, 2, 2, 'Reviu', 'Reviu', 'Pengajuan SUB-00002 memerlukan Reviu.', 'https://pendisconnect.id/workflow/2/detail-pengajuan', 0, NULL, '2026-09-27 10:00:39', '2026-09-27 10:00:39'),
(11, 1, 3, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00003 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:04', '2026-12-08 02:53:04'),
(12, 2, 3, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00003 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:04', '2026-12-08 02:53:04'),
(13, 3, 3, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00003 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:04', '2026-12-08 02:53:04'),
(14, 4, 3, 'PENGAJUAN_BARU', 'Pengajuan Baru', 'Pengajuan SUB-00003 memerlukan verifikasi OKH.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:04', '2026-12-08 02:53:04'),
(15, 1, 3, 'Reviu', 'Reviu', 'Pengajuan SUB-00003 memerlukan Reviu.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:41', '2026-12-08 02:53:41'),
(16, 2, 3, 'Reviu', 'Reviu', 'Pengajuan SUB-00003 memerlukan Reviu.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:41', '2026-12-08 02:53:41'),
(17, 3, 3, 'Reviu', 'Reviu', 'Pengajuan SUB-00003 memerlukan Reviu.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:41', '2026-12-08 02:53:41'),
(18, 4, 3, 'Reviu', 'Reviu', 'Pengajuan SUB-00003 memerlukan Reviu.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:53:41', '2026-12-08 02:53:41'),
(19, 1, 3, 'Approval', 'Approval Pimpinan', 'Pengajuan SUB-00003 memerlukan approval pimpinan.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:54:05', '2026-12-08 02:54:05'),
(20, 2, 3, 'Approval', 'Approval Pimpinan', 'Pengajuan SUB-00003 memerlukan approval pimpinan.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:54:05', '2026-12-08 02:54:05'),
(21, 3, 3, 'Approval', 'Approval Pimpinan', 'Pengajuan SUB-00003 memerlukan approval pimpinan.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:54:05', '2026-12-08 02:54:05'),
(22, 4, 3, 'Approval', 'Approval Pimpinan', 'Pengajuan SUB-00003 memerlukan approval pimpinan.', 'https://pendisconnect.id/workflow/3/detail-pengajuan', 0, NULL, '2026-12-08 02:54:05', '2026-12-08 02:54:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `submissions`
--

CREATE TABLE `submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_master_layanan` int(11) NOT NULL,
  `code` varchar(100) NOT NULL,
  `jenis_dokumen` varchar(50) NOT NULL,
  `tipe_pengajuan` varchar(50) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `nama_mitra` varchar(255) DEFAULT NULL,
  `email_mitra` varchar(255) NOT NULL,
  `unit_pemohon` varchar(50) DEFAULT NULL,
  `ruang_lingkup` text DEFAULT NULL,
  `dokumen_awal` varchar(500) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT '1',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `submissions`
--

INSERT INTO `submissions` (`id`, `id_master_layanan`, `code`, `jenis_dokumen`, `tipe_pengajuan`, `judul`, `nama_mitra`, `email_mitra`, `unit_pemohon`, `ruang_lingkup`, `dokumen_awal`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 9, 'SUB-00001', '3', '2', 'MoU dengan PT. Lancar Jaya Abadi', 'Arief Trisula', 'arieftrisula@gmail.com', '1', NULL, NULL, '4', 1, '2026-09-26 13:42:10', '2026-09-26 14:20:56'),
(2, 8, 'SUB-00002', '11', '2', 'Permohonan pembuatan surat pengantar kerja sama (MOU)', 'MAN 1 Semarang', 'farri.arham@gmail.com', '7', 'Lorem ipsum dolor sit amet', NULL, '2', 1, '2026-09-27 10:00:23', '2026-09-27 10:01:15'),
(3, 5, 'SUB-00003', '14', '2', 'Surat Permohonan Pengangkatan Penerjemag', 'ADIT', 'kepegawaian.djpendis@gmail.com', '8', 'Surat Permohonan Pengangkatan Penerjemag', NULL, '4', 2, '2026-12-08 02:53:03', '2026-12-08 02:54:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `submissions_verifikasi`
--

CREATE TABLE `submissions_verifikasi` (
  `id` int(11) NOT NULL,
  `id_submission` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `lampiran` varchar(500) DEFAULT NULL,
  `created_by` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `submissions_verifikasi`
--

INSERT INTO `submissions_verifikasi` (`id`, `id_submission`, `status`, `catatan`, `lampiran`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, '1', NULL, NULL, '1', '2026-09-26 21:20:02', '2026-09-26 21:20:02'),
(2, 2, '1', NULL, NULL, '1', '2026-09-27 17:00:39', '2026-09-27 17:00:39'),
(3, 3, '1', 'Sudah sesuai', NULL, '2', '2026-12-08 09:53:41', '2026-12-08 09:53:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `submission_approval`
--

CREATE TABLE `submission_approval` (
  `id` int(11) NOT NULL,
  `id_submission` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `lampiran` varchar(500) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `submission_approval`
--

INSERT INTO `submission_approval` (`id`, `id_submission`, `status`, `catatan`, `lampiran`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, '1', NULL, NULL, 1, '2026-09-26 21:20:56', '2026-09-26 21:20:56'),
(2, 3, '1', NULL, NULL, 2, '2026-12-08 09:54:25', '2026-12-08 09:54:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `submission_legal`
--

CREATE TABLE `submission_legal` (
  `id` int(11) NOT NULL,
  `id_submission` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `catatan` text NOT NULL,
  `lampiran` varchar(500) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `submission_review`
--

CREATE TABLE `submission_review` (
  `id` int(11) NOT NULL,
  `id_submission` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `lampiran` varchar(500) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `submission_review`
--

INSERT INTO `submission_review` (`id`, `id_submission`, `status`, `catatan`, `lampiran`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, '1', NULL, NULL, 1, '2026-09-26 21:20:39', '2026-09-26 21:20:39'),
(2, 3, '1', NULL, NULL, 2, '2026-12-08 09:54:05', '2026-12-08 09:54:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `role_id` int(11) DEFAULT 1 COMMENT '// Role ID\r\n// 1 = Admin\r\n// 2 = Operator Unit\r\n// 3 = Verifikator OKH\r\n// 4 = Reviewer Unit Teknis\r\n// 5 = Legal Drafting\r\n// 6 = Pimpinan',
  `user` varchar(45) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `is_active`, `role_id`, `user`, `nama`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'arham', 'Mufarrihin Arham', 'farri.arham@gmail.com', '$2y$10$SkIxvRc5gQi250zb2FpuzOJ99L2E0yDfXc/KVHSxTPnYH.NtxrvAm', NULL, '2023-01-30 08:09:24', '2023-01-30 08:10:28'),
(2, 1, 1, 'ariefhs', 'Arief Hendratno Sukapto', 'ariefhs@gmail.com', '$2y$10$QhWW6S2NRAw4TeXp9mC73efYnsPc.UgSvxBqx/8QzphGbhxes1oH2', NULL, '2026-09-10 06:21:54', '2026-09-10 13:21:54'),
(3, 1, 1, 'nadhifa', 'Nadhifa Nada Nisrina', 'nadhifannsrn@gmail.com', '$2y$10$xvSDg6IegI.qqHA94yTLlOhoXpd1LYFosePv.9ZN.bmuBAvDBv7iO', NULL, '2026-12-07 03:03:48', '2026-12-07 10:03:48'),
(4, 1, 1, 'tes', 'tes', 'tes@gmail.com', '$2y$10$Hj0YZ8dvtSl9E6FVO2LJXe5QBk9/2HLjHQsLFqEggcGXZWQau0Sca', NULL, '2026-12-07 03:21:45', '2026-12-07 10:21:45');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_jenis_dokumen`
--
ALTER TABLE `master_jenis_dokumen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_jenis_pengajuan`
--
ALTER TABLE `master_jenis_pengajuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_layanan`
--
ALTER TABLE `master_layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_smtp_configs`
--
ALTER TABLE `master_smtp_configs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_status`
--
ALTER TABLE `master_status`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_unit_kerja`
--
ALTER TABLE `master_unit_kerja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_akses`
--
ALTER TABLE `menu_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_group`
--
ALTER TABLE `menu_group`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_group_akses`
--
ALTER TABLE `menu_group_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_master`
--
ALTER TABLE `menu_master`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_id` (`user_id`),
  ADD KEY `idx_notifications_submission_id` (`submission_id`),
  ADD KEY `idx_notifications_is_read` (`is_read`),
  ADD KEY `idx_notifications_created_at` (`created_at`);

--
-- Indeks untuk tabel `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `submissions_verifikasi`
--
ALTER TABLE `submissions_verifikasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `submission_approval`
--
ALTER TABLE `submission_approval`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `submission_legal`
--
ALTER TABLE `submission_legal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `submission_review`
--
ALTER TABLE `submission_review`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_UNIQUE` (`user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `master_jenis_dokumen`
--
ALTER TABLE `master_jenis_dokumen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `master_jenis_pengajuan`
--
ALTER TABLE `master_jenis_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `master_layanan`
--
ALTER TABLE `master_layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `master_status`
--
ALTER TABLE `master_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `master_unit_kerja`
--
ALTER TABLE `master_unit_kerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `menu_akses`
--
ALTER TABLE `menu_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `menu_group`
--
ALTER TABLE `menu_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `menu_group_akses`
--
ALTER TABLE `menu_group_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `menu_master`
--
ALTER TABLE `menu_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `submissions_verifikasi`
--
ALTER TABLE `submissions_verifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `submission_approval`
--
ALTER TABLE `submission_approval`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `submission_legal`
--
ALTER TABLE `submission_legal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `submission_review`
--
ALTER TABLE `submission_review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;