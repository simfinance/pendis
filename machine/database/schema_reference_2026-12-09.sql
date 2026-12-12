-- HISTORICAL SCHEMA SNAPSHOT: 2026-12-09.
-- Bukan struktur target deployment terkini.
-- Terapkan rangkaian SQL pada machine/database/sql dan docs/sql
-- sesuai urutan pada 2026-12-12_workflow_steps_runtime.sql.

-- PENDIS schema reference (DDL only)
-- Source: project-provided pent6488_pendisconnect.sql
-- Source dump date: 09 December 2026
-- This is NOT a live database export and does not verify the current production schema.
-- All INSERT rows, account data, password hashes, SMTP credential values and
-- auto-increment counters are excluded. Review and back up before any import.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE `history` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `id_submission` int(11) NOT NULL,
    `activity` varchar(255) NOT NULL,
    `status_tujuan` varchar(50) NOT NULL,
    `catatan` text DEFAULT NULL,
    `userid` varchar(50) NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `master_jenis_dokumen` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `id_master_layanan` int(11) NOT NULL,
    `nama_dokumen` varchar(255) NOT NULL,
    `keterangan` varchar(255) DEFAULT NULL,
    `contoh_dokumen` varchar(255) DEFAULT NULL,
    `is_deleted` int(11) NOT NULL DEFAULT 0,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `master_jenis_pengajuan` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nama_pengajuan` varchar(255) NOT NULL,
    `catatan` text DEFAULT NULL,
    `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `master_layanan` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nama_layanan` varchar(255) NOT NULL,
    `deskripsi` int(11) DEFAULT NULL,
    `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
    `deleted_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `master_status` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nama_status` varchar(255) NOT NULL,
    `deskripsi` varchar(255) NOT NULL,
    `color` varchar(25) NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `master_unit_kerja` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nama_unit_kerja` varchar(255) NOT NULL,
    `catatan` text DEFAULT NULL,
    `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `menu_akses` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `userid` varchar(50) DEFAULT NULL,
    `menu_group_id` int(11) DEFAULT NULL,
    `allowed_ip` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_ip`)),
    `created_at` datetime DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `menu_group` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nama` varchar(255) DEFAULT NULL,
    `created_at` datetime DEFAULT NULL,
    `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `menu_group_akses` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `group_id` varchar(50) DEFAULT NULL,
    `menu_id` varchar(50) DEFAULT NULL,
    `created_at` datetime DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `menu_master` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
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
    `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `notifications` (
    `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` bigint(20) UNSIGNED NOT NULL,
    `submission_id` bigint(20) UNSIGNED DEFAULT NULL,
    `type` varchar(100) DEFAULT NULL,
    `title` varchar(255) NOT NULL,
    `message` text NOT NULL,
    `url` varchar(500) DEFAULT NULL,
    `is_read` tinyint(1) NOT NULL DEFAULT 0,
    `read_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `idx_notifications_user_id` (`user_id`),
    KEY `idx_notifications_submission_id` (`submission_id`),
    KEY `idx_notifications_is_read` (`is_read`),
    KEY `idx_notifications_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `submissions` (
    `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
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
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `submissions_verifikasi` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `id_submission` int(11) NOT NULL,
    `status` varchar(50) NOT NULL,
    `catatan` text DEFAULT NULL,
    `lampiran` varchar(500) DEFAULT NULL,
    `created_by` varchar(50) NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `submission_approval` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `id_submission` int(11) NOT NULL,
    `status` varchar(50) NOT NULL,
    `catatan` text DEFAULT NULL,
    `lampiran` varchar(500) DEFAULT NULL,
    `created_by` int(11) NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `submission_legal` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `id_submission` int(11) NOT NULL,
    `status` varchar(50) NOT NULL,
    `catatan` text NOT NULL,
    `lampiran` varchar(500) NOT NULL,
    `created_by` int(11) NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `submission_review` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `id_submission` int(11) NOT NULL,
    `status` varchar(50) NOT NULL,
    `catatan` text DEFAULT NULL,
    `lampiran` varchar(500) DEFAULT NULL,
    `created_by` int(11) NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `is_active` tinyint(1) NOT NULL DEFAULT 1,
    `role_id` int(11) DEFAULT 1,
    `user` varchar(45) DEFAULT NULL,
    `nama` varchar(255) DEFAULT NULL,
    `email` varchar(255) DEFAULT NULL,
    `password` varchar(100) DEFAULT NULL,
    `remember_token` varchar(100) DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_UNIQUE` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
