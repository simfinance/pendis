-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.27-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table kaffah.brand_produk
CREATE TABLE IF NOT EXISTS `brand_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `brand` varchar(255) NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.brand_produk: ~10 rows (approximately)
DELETE FROM `brand_produk`;
INSERT INTO `brand_produk` (`id`, `brand`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Sharpen', '2025-09-10 19:59:06', '2025-09-10 19:57:29', '2025-09-10 19:59:06'),
	(2, 'LG', '2025-09-10 20:16:07', '2025-09-10 19:59:16', '2025-09-10 20:16:07'),
	(3, 'Sharp', NULL, '2025-09-10 20:12:26', '2025-09-25 13:01:21'),
	(4, 'Samsung', NULL, '2025-09-10 20:15:36', '2025-09-10 20:15:36'),
	(5, 'Sony', '2025-09-10 20:16:13', '2025-09-10 20:16:00', '2025-09-10 20:16:13'),
	(6, 'Dimana', '2025-09-10 20:19:07', '2025-09-10 20:18:52', '2025-09-10 20:19:07'),
	(7, 'Shimizu', '2025-09-25 12:59:38', '2025-09-25 12:55:42', '2025-09-25 12:59:38'),
	(8, 'ASUS', NULL, '2025-09-25 12:58:10', '2025-09-25 13:00:03'),
	(9, 'TCL', NULL, '2025-09-25 12:59:19', '2025-09-25 13:10:05'),
	(10, 'TCL', '2025-09-25 13:09:56', '2025-09-25 12:59:25', '2025-09-25 13:09:56');

-- Dumping structure for table kaffah.data_order
CREATE TABLE IF NOT EXISTS `data_order` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `jenis_toko` varchar(255) DEFAULT 'kaffah hijab',
  `kode` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_customer` varchar(255) DEFAULT NULL,
  `no_hp` varchar(25) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `status_bayar` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_order` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(15,2) DEFAULT 0.00,
  `ongkir` decimal(15,2) DEFAULT 0.00,
  `ekspedisi` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table kaffah.data_order: 0 rows
DELETE FROM `data_order`;
/*!40000 ALTER TABLE `data_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `data_order` ENABLE KEYS */;

-- Dumping structure for table kaffah.data_order_detail
CREATE TABLE IF NOT EXISTS `data_order_detail` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_order` varchar(15) NOT NULL,
  `product` varchar(255) NOT NULL,
  `material` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `qty` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table kaffah.data_order_detail: 0 rows
DELETE FROM `data_order_detail`;
/*!40000 ALTER TABLE `data_order_detail` DISABLE KEYS */;
/*!40000 ALTER TABLE `data_order_detail` ENABLE KEYS */;

-- Dumping structure for table kaffah.data_order_detail_old
CREATE TABLE IF NOT EXISTS `data_order_detail_old` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `no_order` varchar(15) NOT NULL,
  `product` varchar(255) NOT NULL,
  `material` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `qty` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=201 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table kaffah.data_order_detail_old: 170 rows
DELETE FROM `data_order_detail_old`;
/*!40000 ALTER TABLE `data_order_detail_old` DISABLE KEYS */;
INSERT INTO `data_order_detail_old` (`id`, `no_order`, `product`, `material`, `description`, `price`, `qty`, `total`, `created_at`, `updated_at`) VALUES
	(4, 'KFH-000000002', 'Gamis tanpa lengan & Floor khimar', 'Maliky', 'Warna formal black kombinasi tile glitter silver. (LD 110 PB 131-132 PD JILBAB 123 PB 144). Jilbab Non Pet Cadar Bandana', 780000.00, 1.00, 0.00, '2021-02-06 16:50:37', '2021-02-06 16:50:37'),
	(5, 'KFH-000000003', 'Gamis tanpa lengan & Floor khimar', 'Maliky', 'Warna formal black kombinasi tile glitter silver. (LD 110 PB 131-132 PD JILBAB 123 PB 144). Jilbab Non Pet Cadar Bandana', 780000.00, 1.00, 0.00, '2021-02-06 16:52:23', '2021-02-06 16:52:23'),
	(6, 'KFH-000000004', 'gamis akhwat dewasa', 'soft lexus', 'warna vampire red kombinasi hitam manset sisik ikan kerah shanghai (ld 100 pb 129 pd jilbab 105 pb 130). jilbab non pet cadar bandana', 545000.00, 1.00, 545000.00, '2021-02-07 03:33:17', '2021-02-07 03:39:45'),
	(7, 'KFH-000000004', 'baju ikhwan dewasa', 'toyobo fodu', 'wrna maroon kombi hitam (ld 117 pb 78)', 170000.00, 1.00, 170000.00, '2021-02-07 03:34:17', '2021-02-07 03:40:28'),
	(8, 'KFH-000000004', 'baju anak 1', 'toyobo fodu', 'ld 88 pb 67', 150000.00, 1.00, 150000.00, '2021-02-07 03:35:04', '2021-02-07 03:40:08'),
	(9, 'KFH-000000004', 'baju anak 2', 'toyobo fodu', 'ld 62 pb 42', 110000.00, 1.00, 110000.00, '2021-02-07 03:35:34', '2021-02-07 03:40:22'),
	(10, 'KFH-000000005', 'multifunctional building block table & chair', NULL, NULL, 285000.00, 1.00, 285000.00, '2021-02-07 08:13:36', '2021-02-07 08:13:36'),
	(11, 'KFH-000000006', 'set gamis akhwat dewasa', 'soft lexus', 'FORMAL JETBLACK Emboss feather ld 100 pb 137. jilbab softped pd 115 pb 135', 595000.00, 1.00, 595000.00, '2021-02-09 06:35:37', '2021-02-19 06:25:08'),
	(12, 'KFH-000000006', 'jilbab nonpet', 'soft lexus', 'nonpet pelapis sampai dagu. pd 115 ppb 135. warna dark denim', 230000.00, 1.00, 230000.00, '2021-02-09 06:37:24', '2021-02-09 06:37:24'),
	(13, 'KFH-000000007', 'set gamis', 'soft lexus', 'Gamis Ld 120 pb 147\nJilbab pd 140 pb 147\nModel abaya\nKerah rebah biasa\nManset sisik\nJilbab nonpet\nBahan soft lexus', 660000.00, 1.00, 660000.00, '2021-02-15 19:10:36', '2021-02-15 19:10:36'),
	(14, 'KFH-000000008', 'set gamis akhwat dewasa', 'soft lexus', 'Gamis tanpa lengan (hiasan renda disambungan gamis)\nLd 112/138\nSoft lexus formal black emboss indian art.  Jilbab pet basic + cadar tali\nLengan karet rample dobel renda.\nPd Â±120/ pb 140\nSoft lexus formal black', 685000.00, 1.00, 685000.00, '2021-02-16 19:28:42', '2021-02-16 19:28:42'),
	(15, 'KFH-000000009', 'Jilbab soft pet', 'Soft lexus formal black', NULL, 230000.00, 1.00, 230000.00, '2021-02-19 06:35:27', '2021-02-19 06:35:27'),
	(16, 'KFH-000000012', 'Jilbab nonpet semi pinguin', 'Soft lexus formal black', NULL, 205000.00, 1.00, 205000.00, '2021-02-23 07:31:22', '2021-02-23 07:31:22'),
	(19, 'KFH-000000014', 'Set abaya', 'MINA', 'Warna dark grey ld 120 / pb 136-138\nManset jaguard glitter rose silver', 655000.00, 1.00, 655000.00, '2021-03-03 19:40:12', '2021-03-29 21:06:14'),
	(18, 'KFH-000000013', 'Abaya', 'Fursan silk', 'FURSAN SILK WARNA MOCCA manset sisik ikan kombinasi hitam DAN ROSE TAUPE lengan karet aplikasi renda bawah \nLD100 PB 140', 365000.00, 2.00, 730000.00, '2021-03-03 18:27:51', '2021-03-03 18:27:51'),
	(25, 'KFH-000000014', 'Kain', 'Soft lexus', 'Formal black', 58000.00, 2.00, 116000.00, '2021-03-30 15:13:24', '2021-03-30 15:13:24'),
	(26, 'KFH-000000017', 'kain polos', 'soft lexus cocoa', NULL, 55000.00, 2.00, 110000.00, '2021-04-19 08:24:25', '2021-04-19 08:24:25'),
	(23, 'KFH-000000016', 'Set gamis', 'Mina', 'Set gamis size s + jilbab softpet antem (free masker 3d)', 600000.00, 1.00, 600000.00, '2021-03-29 20:59:58', '2021-03-29 20:59:58'),
	(24, 'KFH-000000014', 'Kain', 'Mina', 'Dark grey', 70000.00, 2.00, 140000.00, '2021-03-29 21:04:40', '2021-03-30 15:13:40'),
	(27, 'KFH-000000017', 'cadar poni lebar', 'soft lexus formal black', NULL, 66000.00, 1.00, 66000.00, '2021-04-19 08:25:46', '2021-04-19 08:25:46'),
	(28, 'KFH-000000018', 'Set gamis umbrella', 'Soft LEXUS EMBOSS KOMBINASI POLOS', 'LD 104\nPB 135\nPj lengan 60\nLingkar pergelangan tangan 23\n\nJilbab non pet\nLebar muka 23\nPanjang depan 110\nPanjang  belakang 137\n\nCadar bandana', 630000.00, 1.00, 630000.00, '2021-07-07 07:35:27', '2021-07-07 08:12:48'),
	(29, 'KFH-000000018', 'Set tunik + jilbab segiempat', 'Mina (anti uv)', 'Ld 100 / patokan pb 130\nTunik cactus\nRok hitam\nJilbab segiempat HITAM\nCadar tali 2 layer (sambung)', 665000.00, 1.00, 665000.00, '2021-07-07 07:38:16', '2021-07-07 08:13:30'),
	(30, 'KFH-000000019', 'Set gamis', 'Soft lexus milo', 'Ld 100 / pb 130\nKerah sanghai\nManset opnaisel\nJilbab nonpet + cadar bandana\nPd 110 / pb 140', 545000.00, 1.00, 545000.00, '2021-07-11 07:26:52', '2021-08-24 07:48:16'),
	(31, 'KFH-000000019', 'Koko bapak', 'Toyobo FODU (warna mushroom)', 'Ld 117 / 78\nKantong SAMPING\nKancing sampai bawah', 170000.00, 1.00, 170000.00, '2021-07-11 07:28:19', '2021-07-11 07:30:12'),
	(32, 'KFH-000000019', 'Koko anak 1', 'Toyobo fodu', 'Ld 88 / pb 67', 150000.00, 1.00, 150000.00, '2021-07-11 07:29:13', '2021-08-24 07:47:58'),
	(33, 'KFH-000000019', 'Koko anak 2', 'Toyobo fodu', 'LD 64 / PB 42', 110000.00, 1.00, 110000.00, '2021-07-11 07:29:43', '2021-08-24 07:47:33'),
	(34, 'KFH-000000020', 'Gamis semi umbrella', 'Ogura folkstone grey', 'Ld 88 / pb 125 * P. Pundak 10 * p. Lengan 54 * p. Manset 10 * lebar manset 15-17 | jilbab biasa pd 100 / pb 115 * model runcing depan * lebar pet dari dalam 9 x 38', 540000.00, 1.00, 540000.00, '2021-07-13 19:09:38', '2021-07-13 19:17:43'),
	(41, 'KFH-000000022', 'Cadar poni', 'ARABESCHI', '3 layer', 95000.00, 1.00, 95000.00, '2021-08-30 06:22:40', '2021-08-30 06:22:40'),
	(42, 'KFH-000000024', 'FRENCH KHIMAR LUBANG LENGAN', 'MARZAN DARK OLIVE', 'PD 120 / PB 140\nPLUS CADAR BANDANA PONI', 325000.00, 1.00, 325000.00, '2021-08-31 00:11:08', '2021-08-31 00:11:08'),
	(39, 'KFH-000000022', 'MUKENA', 'KATUN JEPANG ORI TOKAI SENKO', 'PD Â±125CM / PB MENYESUAIKAN (BENTUK BULAT).\nMUKA TANPA KARET.\nDENGAN RENDA DIBAWAH DAN MUKA.', 350000.00, 1.00, 350000.00, '2021-08-23 02:55:19', '2021-08-30 06:21:53'),
	(40, 'KFH-000000023', 'GAMIS KOMBINASI', 'MINA WINTERCREME & MINA JETBLACK', '(LD 100 / PB 134), 2 LIST DITENGAH ROK DEPAN, MANSET RENDA SEPERTI FOTO, DADA DAN MANSET PAKAI RITS YKK.', 375000.00, 1.00, 375000.00, '2021-08-23 07:09:21', '2021-08-23 17:27:02'),
	(43, 'KFH-000000024', 'Cadar bandana poni', 'ARABESCHI', 'Oval 3 layer', 90000.00, 1.00, 90000.00, '2021-08-31 00:11:52', '2021-08-31 00:11:52'),
	(44, 'KFH-000000025', 'French khimar', 'Marzan jb', 'Panjang depan 115. Bawah depan belakang lancip.', 310000.00, 1.00, 310000.00, '2021-09-13 04:52:05', '2021-09-13 04:52:05'),
	(45, 'KFH-000000026', 'Gamis semi umbrella', 'Rubi embos SHuRIKEN', 'Tambahan konbinasi polos untuk manset', 285000.00, 1.00, 285000.00, '2021-09-15 04:43:15', '2021-09-15 04:43:15'),
	(46, 'KFH-000000027', 'Jilbab nonpet + cadar bandana', 'Soft lexus formal black', 'Pd 115', 235000.00, 1.00, 235000.00, '2021-11-02 06:21:36', '2021-11-02 06:22:15'),
	(47, 'KFH-000000028', 'Cadar poni 3 layer', 'Arabeschi', NULL, 100000.00, 4.00, 400000.00, '2021-11-06 07:48:15', '2021-11-06 07:48:15'),
	(48, 'KFH-000000029', 'Mukena RENDA rajut', 'Marzan emboss', 'Pd Â±116 / PB menyesuaikan.\nRok pj Â±120', 450000.00, 1.00, 450000.00, '2021-11-11 06:39:41', '2021-11-11 06:39:41'),
	(49, 'KFH-000000029', 'Cadar yaman poni', 'Arabeschi', 'Layer wajah 3 lapis', 150000.00, 1.00, 150000.00, '2021-11-11 06:40:23', '2021-11-11 06:40:23'),
	(50, 'KFH-000000030', 'Cadar poni 3 layer', 'Arabeschi', NULL, 95000.00, 2.00, 190000.00, '2021-12-27 19:26:28', '2021-12-27 19:26:28'),
	(52, 'KFH-000000030', 'Jilbab nonpet jumbo', 'Soft lexus formal black', NULL, 245000.00, 1.00, 245000.00, '2021-12-27 19:29:26', '2021-12-27 19:29:26'),
	(53, 'KFH-000000031', 'Set gamis umbrella', 'Soft lexus formal black polos kombinasi embos', 'Gamis umbrella embos kombinasi polos. Ld 100 / pb 138. Manset daun opnaisel, kerah kupu. Jilbab bulat nonpet pd 115 dengan renda+ Cadar poni.', 650000.00, 1.00, 650000.00, '2022-01-12 03:39:54', '2022-01-12 03:44:45'),
	(54, 'KFH-000000032', 'Jilbab pet niqabis', 'Mina jetblack', 'Lancip depan belakang, naik sampai pergelangan. Pd 115 / pb 130', 280000.00, 1.00, 280000.00, '2022-01-13 15:16:40', '2022-01-13 15:16:40'),
	(55, 'KFH-000000033', 'Gamis semi umbrella', 'Mina emboss merak', 'Ld 100/ pb 40/ pg 132. Manset opnaisel 3 lapis + rample + rits.', 395000.00, 1.00, 395000.00, '2022-01-19 17:49:51', '2022-01-19 19:46:04'),
	(56, 'KFH-000000034', 'Set french khimar', 'Mina jetblack', 'GAMIS ld 98 / pb 135, model kerut atas perut, lingkar tangan karet renda 17cm. Fk depan Â±sebetis, belakang Â±sekaki (seperti jatuhnya rok)', 660000.00, 1.00, 660000.00, '2022-02-04 05:30:27', '2022-02-04 05:30:27'),
	(57, 'KFH-000000034', 'Jilbab soft pet antem jumbo rits', 'Soft lexus formal black', 'Pd Â±135cm/ pb Â±145', 295000.00, 1.00, 295000.00, '2022-02-04 05:31:44', '2022-02-04 05:31:44'),
	(58, 'KFH-000000035', 'Set gamis', 'Mina jetblack kombinasi cocoa', 'Gamis semi umbrella ld 100/ pb 140 manset sisik ikan, kerah kupu, saku samping. Jilbab pd Â±110/ pb 135, pet basic busa, kombinasi list bawah jilbab.', 695000.00, 1.00, 695000.00, '2022-02-04 23:26:42', '2022-02-04 23:26:42'),
	(59, 'KFH-000000036', 'PO Cadar bandana poni warna', 'Sifon burj', 'Warna burj no 14 & 24', 87000.00, 2.00, 174000.00, '2022-02-06 20:56:24', '2022-02-06 20:56:24'),
	(60, 'KFH-000000037', 'JILBAB pet 2 layer oval', 'Sifon burj arab jetblack', 'Pd 115 / Pb 145', 295000.00, 1.00, 295000.00, '2022-02-16 14:58:36', '2022-02-16 14:58:36'),
	(61, 'KFH-000000038', 'Jilbab pet niqabis + cadar bandana', 'Marzan jetblack', 'PD 120 / PB 130', 270000.00, 1.00, 270000.00, '2022-02-17 17:28:26', '2022-02-17 17:28:26'),
	(62, 'KFH-000000039', 'Gamis', 'Marzan jetblack', 'Ld 110, pb 134, pp 13, PL Â±58, manset rample 2 tumpuk. Kombinasi warna bagian manset & kerah.', 350000.00, 1.00, 350000.00, '2022-02-20 05:15:27', '2022-02-20 05:18:22'),
	(63, 'KFH-000000039', 'Abaya', 'Exo bonanza', 'LD 110, PB 134, PP 13, PL Â±58, manset ombak. Kombinasi warna bagian manset & kerah.', 300000.00, 1.00, 300000.00, '2022-02-20 05:16:22', '2022-02-20 05:21:23'),
	(64, 'KFH-000000039', 'Cadar', 'Arabeschi formal black', 'Poni 3 layer', 95000.00, 1.00, 95000.00, '2022-02-24 17:27:45', '2022-02-24 17:27:45'),
	(65, 'KFH-000000040', 'French Khimar', 'Soft lexus formal black', 'DEPAN sekitar paha bentuk v, belakang oval.', 260000.00, 1.00, 260000.00, '2022-03-12 06:35:47', '2022-03-12 06:35:47'),
	(66, 'KFH-000000041', 'Set GAMIS greenteal', 'Marzan embos kombi polos', 'Ld 92/pb 138. Manset kancing 18/20. Jilbab pd 100/pb 120 + cadar poni.', 605000.00, 1.00, 605000.00, '2022-03-12 22:34:18', '2022-03-12 22:35:29'),
	(67, 'KFH-000000042', 'Jilbab pet', 'Soft lexus formal black', 'Pd 115 / pb 145. Soft PET basic lebar 7 / panjang 30', 250000.00, 1.00, 250000.00, '2022-03-12 23:51:17', '2022-03-12 23:58:24'),
	(68, 'KFH-000000043', 'Jilbab soft-pel', 'Exo bonanza formal black', 'Pd Â±125', 225000.00, 1.00, 225000.00, '2022-04-21 04:18:49', '2022-04-21 04:18:49'),
	(69, 'KFH-000000044', 'KHIMAR LUBANG LENGAN RITS', 'Mina jb', 'NONPAD. PD 130CM / PB140CM', 390000.00, 1.00, 390000.00, '2022-05-06 02:50:06', '2022-05-06 02:50:06'),
	(70, 'KFH-000000045', 'FK OVAL + cadar bandana', 'Mina jetblack', 'FK Pd Â±125 / pb Â±150\nCadar Â±40/Â±43', 335000.00, 1.00, 335000.00, '2022-05-23 19:10:52', '2022-05-23 19:31:18'),
	(71, 'KFH-000000046', 'Jilbab 2 layer', 'Arabeschi ekspor', 'Pd Â±100cm', 330000.00, 1.00, 330000.00, '2022-10-24 18:37:34', '2022-10-24 18:37:34'),
	(72, 'KFH-000000046', 'Cadar poni', 'Arabeschi ekspor', '2 layer', 75000.00, 1.00, 75000.00, '2022-10-24 18:38:13', '2022-10-24 22:39:10'),
	(73, 'KFH-000000046', 'Niqab yaman poni', 'ARABESCHI ekspor', '2 layer', 150000.00, 1.00, 150000.00, '2022-10-24 18:38:43', '2022-10-24 22:39:24'),
	(74, 'KFH-000000047', 'Set gamis umbrella', 'Soft lexus emboss kombinasi polos', 'Ld 100 / pb 138\nManset daun, tali gamis lebar dan panjang', 720000.00, 1.00, 720000.00, '2022-11-03 07:02:35', '2022-11-03 07:07:31'),
	(75, 'KFH-000000048', 'Set jilbab', 'Soft lexus', 'Size bawah lutut. Cadar poni.', 295000.00, 1.00, 295000.00, '2022-11-19 18:08:43', '2022-11-19 18:08:43'),
	(76, 'KFH-000000048', 'Cadar poni', 'Soft lexus', NULL, 55000.00, 1.00, 55000.00, '2022-11-19 18:09:12', '2022-11-19 18:09:12'),
	(77, 'KFH-000000049', 'Set mazen', 'Mazen deep lilac', 'Ld 92 / pb 138 semi umbrella. Jilbab nonpet antem 100/120 + cadar poni. Manset kancing 12cm lebar 18/20cm.', 635000.00, 1.00, 635000.00, '2022-11-20 22:03:18', '2022-12-20 16:49:45'),
	(78, 'KFH-000000049', 'Set mina', 'Mina burgundy', 'LD 92 / PB 138 semi umbrella. Jilbab nonpet 100/120 + cadar poni. Manset rits 12CM lebar 18/20CM.', 685000.00, 1.00, 685000.00, '2022-11-20 22:04:28', '2022-12-20 16:49:08'),
	(79, 'KFH-000000050', 'Jilbab pet jadul', 'Mina army', 'Plus cadar kancing', 330000.00, 1.00, 330000.00, '2022-12-01 02:45:38', '2022-12-01 02:45:38'),
	(80, 'KFH-000000050', 'SAMPLE 3 kain', NULL, NULL, 9000.00, 1.00, 9000.00, '2022-12-01 02:46:10', '2022-12-01 02:46:10'),
	(81, 'KFH-000000051', 'Set gamis umbrella', 'Soft lexina formal black', 'Gamis ld 102 / pb 132 umbrella, manset opnaisel, jilbab nonpet tegak pd 110 / pb 140', 685000.00, 1.00, 685000.00, '2023-01-18 07:42:20', '2023-01-18 07:42:20'),
	(82, 'KFH-000000052', 'french khimar', 'Sifon burj warna hitam', 'pd 110/ pb 138. samping menutup tangan + cadar tali kerut hidung', 405000.00, 1.00, 405000.00, '2023-02-05 22:55:22', '2023-02-18 06:33:59'),
	(83, 'KFH-000000053', 'set gamis semi umbrella', 'mazen dark plum', 'ld fix 88 / pb fix 125, p.badan atas 30cm, p.pundak 10, p.lengan siku 54, p.manset kancing 10cm, lingkar manset 12/15 (belum fix).\nkhimar pet basic busa, model runcing depan, pet 9cm/38cm (diukur dari dalam dengan kampuh 1,5cm)', 655000.00, 1.00, 655000.00, '2023-02-18 06:01:05', '2023-02-18 06:04:48'),
	(84, 'KFH-000000054', 'set gamis umbrella', 'internet black', 'ld 102/pb 132, manset panjang 11cm lebar 19/21, model opnaisel (rits). jilbab nonpet antem pd 110/ pb 140. cadar bandana poni.', 725000.00, 1.00, 725000.00, '2023-02-18 06:15:17', '2023-02-18 20:24:16'),
	(85, 'KFH-000000055', 'abaya batwing dan fk', 'mina', 'ld 240/ pb 135, p. tangan 75, manset kancing tinggi 15cm lebar 19/24. french khimar pd90/ pb125', 750000.00, 1.00, 750000.00, '2023-02-18 06:23:53', '2023-02-18 06:25:49'),
	(86, 'KFH-000000056', 'Set gamis umbrella', 'Mina embos kombi polos', 'Gamis umbrella ld 100 / pb 34 / pg 138. Rok dan manset emboss, badan dan lengan polos. Kerah rebah tumpuk. Jilbab nonpet pd 117 / pb menyesuaikan + CADAR poni sifon arab', 880000.00, 1.00, 880000.00, '2023-02-23 21:27:00', '2023-02-23 21:27:00'),
	(87, 'KFH-000000057', 'Cadar yaman poni', 'Arabeschi', NULL, 160000.00, 1.00, 160000.00, '2023-02-27 14:43:08', '2023-02-27 14:43:49'),
	(88, 'KFH-000000058', 'Set semi umbrella', 'Mina velvet', 'Gamis \nPB 130cm\nLD 94cm\nLebar bawah Â±3m\n\nJilbab\nPD 110-115cm\nPB 140-145cm\nCutting depan V \nNon pet satu garis', 690000.00, 1.00, 690000.00, '2023-03-04 22:01:27', '2023-03-04 22:01:27'),
	(89, 'KFH-000000059', 'Set abaya', 'Soft lexina formal black', 'Ld 120 / pb 135.\nManset 23/25.\nJILBAB nonpet antem pd 120 / pb 145', 720000.00, 1.00, 720000.00, '2023-03-16 22:00:19', '2023-03-16 22:00:19'),
	(90, 'KFH-000000059', 'Cadar bandana', 'Arabeschi ekspor', '2 layer warna hitam', 85000.00, 1.00, 85000.00, '2023-03-16 22:01:28', '2023-03-16 22:01:28'),
	(91, 'KFH-000000059', 'Cadar tali', 'Arabeschi ekspor', '2 layer warna hitam', 65000.00, 1.00, 65000.00, '2023-03-16 22:02:42', '2023-03-16 22:02:42'),
	(92, 'KFH-000000063', 'Set gamis umbrella', 'Mina', 'Size M ld 100 pb 34 pg 137 cm. bagian perut dan lengan kombinasi wintercreme. Kerah kupu tumpuk  kombinasi. Manset 10cm - 20/22.\njilbab nonpet pd 115 cm pb 135 cm. catatan tambahan: Rok hanya satu jahitan atau belahan. Pake ikat pinggang', 850000.00, 1.00, 850000.00, '2023-06-15 07:23:20', '2023-06-15 07:23:20'),
	(93, 'KFH-000000063', 'Cadar poni', 'Arabeschi', 'Warna coklat', 85000.00, 1.00, 85000.00, '2023-06-15 07:23:45', '2023-06-15 07:23:45'),
	(94, 'KFH-000000064', 'cadar', NULL, 'Cadar poni batwing formal black', 110000.00, 1.00, 110000.00, '2023-08-05 17:07:14', '2023-08-05 17:13:53'),
	(95, 'KFH-000000064', 'French khimar', 'MAZEN', 'FK mazen midnight blue panjang depan sepaha', 310000.00, 1.00, 310000.00, '2023-08-05 17:07:40', '2023-08-05 17:12:17'),
	(96, 'KFH-000000065', 'Set gamis umbrella', 'Soft lexina Dan arabeschi', 'LD 105/PB 36/PG 137, KHIMAR: SEGI 4 150X150CM (CADAR TALI SHIFON)', 695000.00, 1.00, 695000.00, '2023-08-08 19:07:11', '2023-08-26 16:46:43'),
	(97, 'KFH-000000066', 'ABAYA LD 92/ PB138, JILBAB NONPET PD 100 / PB 120, CADAR PONI', 'Mina anti UV', NULL, 680000.00, 1.00, 680000.00, '2023-10-29 18:25:31', '2023-10-29 19:06:57'),
	(98, 'KFH-000000066', 'ABAYA LD 92/ PB138, JILBAB NONPET PD 100 / PB 120,  CADAR PONI', 'Mina anti uv', NULL, 680000.00, 1.00, 680000.00, '2023-10-29 18:26:02', '2023-10-29 18:26:02'),
	(99, 'KFH-000000066', 'ABAYA LD 92/ PB138, JILBAB NONPET PD 100 / PB 120,  CADAR PONI', 'mina anti uv', NULL, 660000.00, 1.00, 660000.00, '2023-10-29 18:26:23', '2023-10-29 18:26:23'),
	(100, 'KFH-000000067', 'SET ABAYA', 'GAMIS: MINA NEUTRAL WHITE EMBOSS ETHNIC, JILBAB: MAZEN NEUTRAL WHITE POLOS', 'ABAYA LOSS LD 110/PB140, MANSET OPNAISEL DAUN, KERAH BULAT. UKURAN TANGAN PAS (17-28). JILBAB PET ANTEM SOFTPEL PD 110/PB 135. JILBAB PET ANTEM SOFTPEL PD 82/PB 105', 950000.00, 1.00, 950000.00, '2023-10-30 08:49:55', '2023-10-30 08:52:10'),
	(101, 'KFH-000000067', 'SET ABAYA', 'GAMIS: MAZEN JETBLACK EMBOS IVYFALL, JILBAB: MAZEN JETBLACK POLOS', 'ABAYA LOSS LD 110/PB140, MANSET OPNAISEL DAUN, KERAH BULAT. UKURAN TANGAN PAS (17-28). JILBAB PET ANTEM SOFTPEL PD 110/PB 135. JILBAB PET ANTEM SOFTPEL PD 82/PB 105', 920000.00, 1.00, 920000.00, '2023-10-30 08:51:53', '2023-10-30 08:51:53'),
	(102, 'KFH-000000068', 'Jilbab pinguin internet PD Â±120 / PB Â±140 cadar bandana', 'INTERNET', NULL, 290000.00, 1.00, 290000.00, '2023-11-17 02:01:45', '2023-11-17 02:01:45'),
	(103, 'KFH-000000068', 'Jilbab pinguin mazen PD Â±120 / PB Â±140 Cadar bandana', 'MAZEN', NULL, 290000.00, 1.00, 290000.00, '2023-11-17 02:02:04', '2023-11-17 02:02:04'),
	(104, 'KFH-000000068', 'POTONG BAWAH GAMIS & TAMBAH KOMBINASI MANSET', NULL, NULL, 30000.00, 1.00, 30000.00, '2023-11-17 02:02:37', '2023-11-17 02:02:37'),
	(105, 'KFH-000000069', 'Abaya ibu', 'Mazen', 'LD 100 PB 135, jilbab softpet antem PD 110 PB 135', 650000.00, 1.00, 650000.00, '2023-12-27 02:23:17', '2023-12-27 06:21:56'),
	(106, 'KFH-000000069', 'Abaya remaja', 'Mazen', 'Ld 48 Pb 130, Jilbab soft pet antem pd 100 pb 115', 585000.00, 1.00, 585000.00, '2023-12-27 02:25:11', '2023-12-27 06:22:41'),
	(107, 'KFH-000000069', 'Abaya anak', 'Mazen', 'Ld 37 Pb 92, Jilbab soft pet antem pd 60 pb 75', 360000.00, 1.00, 360000.00, '2023-12-27 02:26:41', '2023-12-27 05:58:32'),
	(108, 'KFH-000000069', 'Koko dewasa', 'Toyobo fodu', 'Ld 59 PB 87 lengan pendek, kerah bulat, kancing dada', 200000.00, 1.00, 200000.00, '2023-12-27 02:33:17', '2023-12-27 06:05:05'),
	(109, 'KFH-000000069', 'Jubah anak', 'Toyobo fodu', 'Ld 45 PB 105 jubah lengan pendek, kerah bulat, resleting dada', 200000.00, 1.00, 200000.00, '2023-12-27 02:35:53', '2023-12-27 06:04:48'),
	(110, 'KFH-000000070', 'Jilbab pinguin oval nonpet antem', 'Mazen hitam dan carafe', 'Oval depan belakang, samping naik sekitar menutup tangan, pd 120 / pb 140', 285000.00, 2.00, 570000.00, '2024-01-12 23:04:55', '2024-01-23 06:53:46'),
	(111, 'KFH-000000070', 'Cadar bandana', 'Sifon arabeschi', 'Coklat 2 layer', 70000.00, 1.00, 70000.00, '2024-01-23 06:44:49', '2024-01-23 06:44:49'),
	(112, 'KFH-000000070', 'Cadar tali', 'Sifon arabeschi', 'Coklat 2 layer', 50000.00, 1.00, 50000.00, '2024-01-23 06:45:14', '2024-01-23 06:45:34'),
	(113, 'KFH-000000070', 'Cadar tali', 'Sifon arabeschi', 'Hitam 2 layer', 50000.00, 2.00, 100000.00, '2024-01-23 06:46:02', '2024-01-23 06:46:02'),
	(114, 'KFH-000000070', 'Kain Mazen cocoa', NULL, NULL, 75000.00, 2.50, 187500.00, '2024-01-23 06:48:21', '2024-01-23 06:48:21'),
	(115, 'KFH-000000070', 'Kain Mazen driftwood', NULL, NULL, 75000.00, 2.00, 150000.00, '2024-01-23 06:49:01', '2024-01-23 06:49:01'),
	(116, 'KFH-000000071', 'Jilbab nonpet basic + cadar bandana', 'Mazen', NULL, 290000.00, 1.00, 290000.00, '2024-02-12 01:07:12', '2024-02-12 01:07:12'),
	(117, 'KFH-000000072', 'Jilbab nonpet + cadar karet', 'Mazen caramel', 'PD 120/ PB 140', 295000.00, 1.00, 295000.00, '2024-02-18 02:52:08', '2024-02-18 02:52:27'),
	(118, 'KFH-000000072', 'Jilbab pet antem', 'Mazen caramel', 'PD 100/ PB 115', 240000.00, 1.00, 240000.00, '2024-02-18 02:54:40', '2024-02-18 02:54:40'),
	(119, 'KFH-000000072', 'Jilbab pet antem + cadar karet', 'Mazen hitam', 'PD 100/ PB 115', 260000.00, 1.00, 260000.00, '2024-02-18 02:55:06', '2024-02-18 02:55:06'),
	(120, 'KFH-000000072', 'Jilbab pet antem', 'Mazen Caramel & hitam', 'PD 90/ PB 105', 225000.00, 2.00, 450000.00, '2024-02-18 02:56:19', '2024-02-18 02:56:19'),
	(121, 'KFH-000000072', 'Jamu detox', NULL, NULL, 50000.00, 4.00, 200000.00, '2024-02-18 02:56:32', '2024-02-18 23:35:16'),
	(122, 'KFH-000000073', 'Set gamis', 'Soft lexina', 'Semi umbrella kombinasi jaguard \nUkuran gamis\nLD : 102\nPB : 130\nUkuran jilbab (softpet antem)\nPD : 110\nPB : 140\nPanjang manset : 10 cm\nLebar manset rits : 20/23cm', 655000.00, 1.00, 655000.00, '2024-02-19 08:47:07', '2024-03-18 19:24:48'),
	(123, 'KFH-000000073', 'Kemko', 'Toyobo fodu ori warna navy', 'Lengan panjang\nUkuran size XL untuk TB : 172 / BB : 78', 190000.00, 1.00, 190000.00, '2024-02-19 08:50:52', '2024-02-19 08:50:52'),
	(124, 'KFH-000000074', 'Set abaya', 'Mazen', 'Abaya ld 110 pb 137 dark emerald emboss ivy fall manset opnaisel 3 baris+rample kecil. Ukuran manset 21/24\nJilbab pd 82 pb 105 dark emerald polos softpad antem', 670000.00, 1.00, 670000.00, '2024-04-25 06:08:33', '2024-04-25 06:26:39'),
	(125, 'KFH-000000074', 'Set abaya', 'Mazen', 'ABAYA LD 110 PB 137 mood indigo emboss mini mega mendung MANSET OPNAISEL 3 BARIS+RAMPLE KECIL. UKURAN MANSET 21/24 \nJILBAB PD 82 PB 105 mood indigo POLOS SOFTPAD ANTEM', 670000.00, 1.00, 670000.00, '2024-04-25 06:22:11', '2024-04-25 06:26:54'),
	(126, 'KFH-000000074', 'Set Abaya', 'Mazen', 'ABAYA LD 110 PB 137 red peony emboss songket MANSET OPNAISEL 3 BARIS+RAMPLE KECIL. UKURAN MANSET 21/24\nJILBAB PD 82 PB 105 coffemilk POLOS SOFTPAD ANTEM', 670000.00, 1.00, 670000.00, '2024-04-25 06:24:10', '2024-04-26 04:32:18'),
	(127, 'KFH-000000074', 'Set abaya', 'Mazen', 'ABAYA LD 110 PB 137 DARK mustard polos MANSET OPNAISEL 3 BARIS+RAMPLE KECIL. UKURAN MANSET 21/24\nJILBAB PD 82 PB 105 DARK mustard POLOS SOFTPAD ANTEM', 650000.00, 1.00, 650000.00, '2024-04-25 06:26:03', '2024-04-25 06:26:03'),
	(128, 'KFH-000000076', 'Gamis', 'Mina', 'Warna decorose Kombi dusty pink Ld 89 pb 127 pd 38 pl 52 manset 12cm 18/20 resleting', 430000.00, 1.00, 430000.00, '2024-04-26 04:31:30', '2024-04-26 16:56:26'),
	(129, 'KFH-000000076', 'Permak potong & kelim bawah gamis', NULL, 'Potong 5cm', 15000.00, 4.00, 60000.00, '2024-04-26 14:22:43', '2024-04-26 20:45:38'),
	(130, 'KFH-000000079', 'Set abaya', 'Mina dark grey emboss tartan kombinasi polos', 'LD 104 / PB 138\nBagian lengan dibuat seukuran size M.\nPakai ikat pinggang lebar yang bisa di lepas pasang (cantolan samping kanan kiri)\nKerah kupu tumpuk kombinasi.\nManset tinggi 10cm kombinasi lengkung emboss polos + rample tumpuk.\nJilbab nonpet bulat PD 112/ PB 132', 780000.00, 1.00, 780000.00, '2024-07-12 00:24:16', '2024-07-12 15:23:15'),
	(131, 'KFH-000000079', 'Set Abaya', 'Mina dark grey emboss tartan kombinasi polos', 'LD 112 / PB 137\nKerah kupu tumpuk kombinasi.\nManset tinggi 10cm kombinasi lengkung emboss polos + rample tumpuk.\nJilbab nonpet bulat PD 107/ PB 130', 780000.00, 1.00, 780000.00, '2024-07-12 00:25:18', '2024-07-12 16:03:09'),
	(132, 'KFH-000000079', 'Cadar poni warna abu', 'Arabeschi', NULL, 65000.00, 2.00, 130000.00, '2024-07-12 00:25:47', '2024-08-06 07:23:15'),
	(133, 'KFH-000000080', 'set abaya', 'mina hitam kombi oatmeal', 'manset sisik ikan warna oatmeal, kerah shanghai, size seperti contoh. p gamis: 135 cm, jilbab pet antem list oatmeal. pd 100 cm/ PB 120', 780000.00, 1.00, 780000.00, '2024-07-14 18:50:12', '2024-07-14 19:15:06'),
	(134, 'KFH-000000080', 'set abaya', 'Miqot caramel', 'manset opnaisel vertical, kerah rebah, size seperti contoh. P.  Gamis 135 cm, jilbab V nonpet antem PD 110 / PB 130', 730000.00, 1.00, 730000.00, '2024-07-14 18:54:41', '2024-07-14 19:11:35'),
	(137, 'KFH-000000081', 'FK jumbo', 'Mazen anti uv warna steel grey dan plump truffle', 'Size PD 120/ PB 145/ ps 80', 380000.00, 2.00, 760000.00, '2024-07-27 20:45:33', '2024-07-27 20:45:33'),
	(136, 'KFH-000000080', 'set abaya', 'mazen dark plum', 'manset opnaisel daun,  kerah shanghai, lebar bawah gamis habiskan kain. p gamis: 135 cm,\nJilbab nonpet antem pinguin diatas manset, model belah bawah, pd 110 cm/ PB 130', 710000.00, 1.00, 710000.00, '2024-07-14 18:57:11', '2024-07-14 19:16:52'),
	(138, 'KFH-000000079', 'Cadar poni', 'Sifon silk jetblack', NULL, 75000.00, 1.00, 75000.00, '2024-08-06 07:21:18', '2024-08-06 07:21:18'),
	(139, 'KFH-000000079', 'Cadar poni batwing', 'Arabeschi', NULL, 150000.00, 1.00, 150000.00, '2024-08-06 07:22:06', '2024-08-06 07:31:58'),
	(140, 'KFH-000000082', 'Cadar Tali', 'Sifon silk premium', 'Oval 2 layer (kelim dobel Stitch)', 45000.00, 2.00, 90000.00, '2024-08-07 19:22:47', '2024-08-07 19:22:47'),
	(141, 'KFH-000000082', 'Cadar karet', 'Sifon silk premium', 'Oval 2 layer (kelim dobel Stitch)', 45000.00, 1.00, 45000.00, '2024-08-07 19:24:35', '2024-08-07 19:24:35'),
	(142, 'KFH-000000082', 'Cadar bandana', 'Sifon silk premium', 'Oval 2 layer (kelim dobel Stitch)', 70000.00, 1.00, 70000.00, '2024-08-07 19:25:32', '2024-08-07 19:29:38'),
	(143, 'KFH-000000079', 'Cadar long Yaman poni', 'Sifon silk premium', NULL, 160000.00, 4.00, 640000.00, '2024-08-09 19:00:41', '2024-08-09 19:00:41'),
	(144, 'KFH-000000079', 'Cadar karet', 'Sifon silk premium', NULL, 35000.00, 1.00, 35000.00, '2024-08-09 19:01:39', '2024-08-09 20:49:46'),
	(145, 'KFH-000000083', 'Jahit jilbab pet', 'Kain ekspor mazen', NULL, 290000.00, 4.00, 1160000.00, '2024-09-07 22:54:15', '2024-09-12 22:00:36'),
	(146, 'KFH-000000084', 'jahit gamis pecah pola', 'Mazen', NULL, 250000.00, 2.00, 500000.00, '2024-09-14 23:07:01', '2024-09-14 23:07:44'),
	(147, 'KFH-000000084', 'Jahit jilbab pet semi fk', 'Mazen', NULL, 150000.00, 2.00, 300000.00, '2024-09-14 23:07:30', '2024-09-14 23:07:30'),
	(148, 'KFH-000000084', 'Jahit cadar karet', 'Mazen', NULL, 25000.00, 2.00, 50000.00, '2024-09-14 23:08:08', '2024-09-14 23:08:08'),
	(149, 'KFH-000000085', 'Set gamis', 'Mazen', 'Ld 98 / PB 130 manset rits jepang dengan hiasan kancing & pengait jari tengah 11/20/22. Jilbab nonpet antem 117/135/80', 675000.00, 1.00, 675000.00, '2024-10-08 06:02:01', '2024-10-08 06:02:01'),
	(150, 'KFH-000000085', 'gamis', 'Mazen', 'Ld 98 pb 130 tangan rample karet 6 baris', 425000.00, 1.00, 425000.00, '2024-10-08 06:03:31', '2024-10-08 06:03:31'),
	(151, 'KFH-000000085', 'Jilbab', 'Arabeschi ekspor', '2 layer oval depan belakang, 117/135', 375000.00, 1.00, 375000.00, '2024-10-08 06:04:51', '2024-10-08 16:20:00'),
	(152, 'KFH-000000086', 'Cadar tali kotak', 'Silk premium', NULL, 40000.00, 2.00, 80000.00, '2024-10-23 01:07:44', '2024-10-23 01:07:44'),
	(153, 'KFH-000000086', 'Cadar karet kotak', 'Silk premium', NULL, 40000.00, 3.00, 120000.00, '2024-10-23 01:08:05', '2024-10-23 01:08:05'),
	(154, 'KFH-000000086', 'Cadar poni kotak', 'Silk premium', NULL, 70000.00, 2.00, 140000.00, '2024-10-23 01:08:42', '2024-10-23 01:08:42'),
	(155, 'KFH-000000086', 'Cadar poni oval', 'Silk premium', NULL, 80000.00, 1.00, 80000.00, '2024-10-23 01:08:59', '2024-10-23 01:08:59'),
	(156, 'KFH-000000086', 'Cadar bandana tegak', 'Silk premium', NULL, 70000.00, 1.00, 70000.00, '2024-10-23 01:09:12', '2024-10-23 01:09:12'),
	(157, 'KFH-000000087', 'Cadar karet', 'Sifon silk premium', NULL, 40000.00, 2.00, 80000.00, '2024-10-30 16:44:47', '2024-10-30 16:44:47'),
	(158, 'KFH-000000088', 'Cadar bandana', 'Sifon silk premium', NULL, 60000.00, 1.00, 60000.00, '2024-11-02 02:27:10', '2024-11-02 02:27:10'),
	(159, 'KFH-000000089', 'Cadar tali oval', 'Sifon silk premium', NULL, 45000.00, 1.00, 45000.00, '2024-11-03 23:04:25', '2024-11-05 20:58:26'),
	(160, 'KFH-000000089', 'Cadar karet oval', 'Sifon silk premium', NULL, 45000.00, 1.00, 45000.00, '2024-11-03 23:04:38', '2024-11-05 20:57:34'),
	(161, 'KFH-000000089', 'Cadar bandana oval', 'Sifon silk premium', NULL, 70000.00, 2.00, 140000.00, '2024-11-03 23:04:54', '2024-11-05 20:57:11'),
	(162, 'KFH-000000089', 'Cadar poni oval', 'Sifon silk premium', NULL, 80000.00, 1.00, 80000.00, '2024-11-03 23:05:10', '2024-11-05 20:57:48'),
	(163, 'KFH-000000089', 'French Khimar', 'Fortaleza', NULL, 275000.00, 2.00, 550000.00, '2024-11-03 23:05:31', '2024-11-05 20:58:49'),
	(164, 'KFH-000000089', 'Jilbab nonpet v-Oval', 'Thuba ombre blue', NULL, 320000.00, 1.00, 320000.00, '2024-11-03 23:06:24', '2024-11-03 23:06:24'),
	(165, 'KFH-000000090', 'Jilbab pinguin nonpet', 'Crinckle airflow premium', 'PD 100 / PB 125', 120000.00, 1.00, 120000.00, '2024-11-10 02:09:30', '2024-11-10 02:09:30'),
	(166, 'KFH-000000091', 'Set kombinasi warna', 'Mazen', 'Gamis ld 96/ PB 130 (lingkar nadi pas 14-15/18-19) kerah bunga tumpuk (lengkung 3), manset opnaisel sudut, jilbab nonpet PD 110/ PB 125, Cadar poni', 715000.00, 1.00, 715000.00, '2024-11-20 02:16:51', '2024-11-20 02:16:51'),
	(167, 'KFH-000000092', 'Mukena', 'Rayon viscose', 'PD Â±115 + PB Â±135\nDengan renda putih, dagu Malay.', 320000.00, 1.00, 320000.00, '2024-12-12 02:54:01', '2024-12-12 02:56:56'),
	(168, 'KFH-000000092', 'Cadar poni kotak', 'Sifon silk premium', NULL, 70000.00, 1.00, 70000.00, '2024-12-12 02:54:59', '2024-12-12 02:54:59'),
	(169, 'KFH-000000092', 'Cadar poni oval', 'Sifon silk premium', NULL, 80000.00, 1.00, 80000.00, '2024-12-12 02:55:12', '2024-12-12 02:55:12'),
	(170, 'KFH-000000093', 'Cadar karet', 'Sifon silk premium', NULL, 40000.00, 2.00, 80000.00, '2024-12-16 04:06:01', '2024-12-16 04:06:01'),
	(171, 'KFH-000000093', 'Cadar poni kotak', 'Sifon silk premium', NULL, 70000.00, 2.00, 140000.00, '2024-12-16 04:06:23', '2024-12-16 04:06:23'),
	(172, 'KFH-000000093', 'Poni batwing', 'Sifon silk premium', NULL, 140000.00, 2.00, 280000.00, '2024-12-16 04:07:02', '2024-12-16 04:07:02'),
	(173, 'KFH-000000094', 'Cadar poni kancing', 'Sifon silk premium', NULL, 70000.00, 1.00, 70000.00, '2024-12-16 04:51:30', '2024-12-16 04:51:30'),
	(174, 'KFH-000000094', 'Cadar poni', 'Sifon silk premium', NULL, 70000.00, 1.00, 70000.00, '2024-12-16 04:51:46', '2024-12-16 04:51:46'),
	(175, 'KFH-000000095', 'Jilbab soft pet antem', 'Mina putih', 'Pd 125cm / PB 140 / ps 90\nModel oval pinguin\nCadar tali', 320000.00, 1.00, 320000.00, '2025-02-06 22:21:24', '2025-02-07 21:18:27'),
	(176, 'KFH-000000095', 'Jilbab soft pet antem', 'Mazen hitam', 'Pd 125 / PB 140 / ps 90\nModel oval pinguin\nCadar tali', 300000.00, 1.00, 300000.00, '2025-02-06 22:22:18', '2025-02-07 21:18:48'),
	(177, 'KFH-000000095', 'Jilbab soft pet antem', 'Mazen navy', 'PD 125 / PB 140 / PS 90\nModel oval pinguin\nCadar tali', 300000.00, 1.00, 300000.00, '2025-02-06 22:23:10', '2025-02-07 21:19:11'),
	(178, 'KFH-000000096', 'Set gamis', 'Fortaleza jetblack + sifon silk premium', 'Gamis umbrella ld 100 / PB 135.\nKerah bunga kombinasi jaguard glitter. \nManset karet aplikasi kancing hias. \nJilbab nonpet v 2 layer pd Â±120 PB Â±140 PS Â±85.', 720000.00, 1.00, 720000.00, '2025-02-06 22:43:03', '2025-02-07 06:48:27'),
	(180, 'KFH-000000098', 'Jilbab PET niqabis', 'Thuba hitam', 'Model pinguin oval (samping menutup tangan) untuk tb 47 / bb 146. Jilbab pd 120 / pb 135', 310000.00, 1.00, 310000.00, '2025-02-08 22:44:24', '2025-02-08 22:47:17'),
	(181, 'KFH-000000098', 'Cadar poni', 'Sifon silk premium', 'Tanpa jahitan bawah mata', 70000.00, 1.00, 70000.00, '2025-02-08 22:45:10', '2025-02-08 22:45:10'),
	(182, 'KFH-000000099', 'Cadar poni', 'Sifon silk premium', NULL, 70000.00, 1.00, 70000.00, '2025-02-25 14:29:08', '2025-02-25 14:29:08'),
	(183, 'KFH-000000099', 'Cadar bandana', 'Sifon silk premium', NULL, 60000.00, 1.00, 60000.00, '2025-02-25 14:29:26', '2025-02-25 14:29:26'),
	(184, 'KFH-000000100', 'Jilbab 2 layer', 'Sifon silk premium', 'Pd Â±100 / PB Â±127 / PS Â±80 (daerah manset) \nDepan V, belakang OVAL.', 290000.00, 2.00, 580000.00, '2025-07-02 16:40:57', '2025-07-02 16:40:57');
/*!40000 ALTER TABLE `data_order_detail_old` ENABLE KEYS */;

-- Dumping structure for table kaffah.data_order_old
CREATE TABLE IF NOT EXISTS `data_order_old` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `jenis_toko` varchar(255) DEFAULT 'kaffah hijab',
  `kode` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_customer` varchar(255) DEFAULT NULL,
  `no_hp` varchar(25) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `status_bayar` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_order` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(15,2) DEFAULT 0.00,
  `ongkir` decimal(15,2) DEFAULT 0.00,
  `ekspedisi` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table kaffah.data_order_old: 96 rows
DELETE FROM `data_order_old`;
/*!40000 ALTER TABLE `data_order_old` DISABLE KEYS */;
INSERT INTO `data_order_old` (`id`, `jenis_toko`, `kode`, `tanggal`, `nama_customer`, `no_hp`, `alamat`, `status_bayar`, `total_order`, `discount`, `ongkir`, `ekspedisi`, `status`, `created_at`, `updated_at`) VALUES
	(3, 'kaffah hijab', 'KFH-000000003', '2021-02-01', 'Diana Haq', '081269232333', 'jl. medan, km 4,5 simp. mesjid (ponsel ori no 144) kel. naga pita, kec. siantar martoba, pematangsiantar, sumut 21139', 400000.00, 0.00, 0.00, 46000.00, 'JNE REG', 'Selesai', '2021-02-06 16:52:23', '2021-02-11 06:11:09'),
	(4, 'kaffah hijab', 'KFH-000000004', '2021-02-01', 'Usman/ Ummu Haidar', '089605077475', 'Kavling Griya Pesona\nJln. Kampung pulo no.10 rt:002,rw: 036\nDesa Sumberjaya kec.tambun selatan kab.bekasi jawa barat\n17510', 400000.00, 975000.00, 0.00, 26000.00, 'TIKI OKE', 'Menunggu Antrian', '2021-02-07 03:33:17', '2021-02-24 01:38:56'),
	(5, 'alkha store', 'KFH-000000005', '2021-02-07', 'dian jayasastri', '08233139222', 'jl. bunga kumis kucing dalam 10 rt 3 rw 2 (samping timur mushola nurul muthi\'ah) lowokwaru, malang', 100000.00, 285000.00, 0.00, NULL, NULL, 'proses', '2021-02-07 08:13:36', '2021-02-15 19:48:56'),
	(6, 'kaffah hijab', 'KFH-000000006', '2021-02-01', 'vitha yolandary', '081253227030', 'jl. ampera gang pelangi no. 49, kec. pontianak kota, pontianak, kalimantan barat 78113', 300000.00, 825000.00, 0.00, 38000.00, 'JNE OKE', 'selesai', '2021-02-09 06:35:37', '2021-02-23 19:52:43'),
	(7, 'kaffah hijab', 'KFH-000000007', '2021-02-01', 'Wida Ummu Umair', '081298410185', 'Cluster Mutiara Blok Rubby 3 no 10. Kelurahan Palumbon sari Kecamatan Karawang timur. Kabupaten Karawang', 300000.00, 660000.00, 0.00, 13000.00, 'TIKI OKE', 'Menunggu Antrian', '2021-02-15 19:10:36', '2021-02-15 19:23:05'),
	(8, 'kaffah hijab', 'KFH-000000008', '2021-02-17', 'Azridawati ummu Naura (Toko Arroyyan)', '081267450507', 'Jln. Cipta karya km 2 panam\nKel : Sialang munggu\nKec: Tampan\nPekanbaru\nRiau', 719000.00, 685000.00, 0.00, 68000.00, 'JNE OKE', 'Menunggu Antrian', '2021-02-16 19:28:42', '2021-04-15 16:02:58'),
	(9, 'kaffah hijab', 'KFH-000000009', '2021-02-19', 'Hesti', '085108167345', 'Butuh sakinah 1', 230000.00, 230000.00, 0.00, NULL, NULL, 'selesai', '2021-02-19 06:35:27', '2021-02-23 19:55:03'),
	(12, 'kaffah hijab', 'KFH-000000012', '2021-02-23', 'Shinta', '089659118678', 'Cod AL Irsyad', 0.00, 205000.00, 0.00, NULL, NULL, 'proses pengiriman', '2021-02-23 07:31:22', '2021-02-23 19:53:24'),
	(13, 'kaffah hijab', 'KFH-000000013', '2021-03-04', 'Ummu raihan', '081310319399', 'ANEKA JAYA\njl. Bhayangkara Rt 03 RW 04 Kel/kec. Palabuhanratu kab. Sukabumi, jawa barat', 0.00, 730000.00, 0.00, 16000.00, 'TIKI OKE', 'Menunggu Antrian', '2021-03-03 18:23:48', '2021-03-03 18:28:36'),
	(14, 'kaffah hijab', 'KFH-000000014', '2021-03-04', 'Suci', '082169050678', 'Perum Nusa Indah Blok D1 no.7\nKel. Mangsang\nKec. Sei Beduk\nKota Batam', 500000.00, 911000.00, 50000.00, 72000.00, 'JNE OKE', 'Menunggu Antrian', '2021-03-03 19:40:12', '2021-03-30 15:13:52'),
	(17, 'kaffah hijab', 'KFH-000000017', '2021-04-01', 'nining ummu zhafira (muh. anshorullah)', '082340622322', 'jl. kamboja gang kenanga no 12 rt 002/01 suntu kel. paruga, kec. rasanae barat, bima ntb', 0.00, 176000.00, NULL, 39000.00, 'JNE OKE', 'Menunggu Antrian', '2021-04-19 08:24:25', '2021-04-19 08:25:57'),
	(16, 'kaffah hijab', 'KFH-000000016', '2021-03-30', 'An. Callysta Kusumasari D/a. Rumah Bapak Purwanto', '087734874697', 'DS/DK. KEMBANGAN, RT 01 / RW I KEL. KATEGUHAN, KEC. SAWIT, BOYOLALI (JL. JOGJA-SOLO SEBELAH JEMBATAN TEGALGONDO, DEKET RUMAH PAGODA)', 0.00, 600000.00, 50000.00, 10000.00, 'POS Indonesia', 'Menunggu Antrian', '2021-03-29 20:59:58', '2021-03-29 21:00:04'),
	(18, 'kaffah hijab', 'KFH-000000018', '2021-07-07', 'Ummu Rifa\'i', '+62 821-3697-2598', NULL, 0.00, 1295000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2021-07-07 07:35:27', '2021-07-07 08:13:33'),
	(19, 'kaffah hijab', 'KFH-000000019', '2021-07-11', 'Ummu Haidar', '089605077475', 'Kavling Griya Pesona\nJln.kampung pulo no.10 rt:002,rw: 036\nDesa Sumberjaya kec.tambun selatan kab.bekasi jawa barat\n17510', 400000.00, 975000.00, NULL, 26000.00, 'TIKI ECO', 'Menunggu Antrian', '2021-07-11 07:26:52', '2021-08-29 17:44:05'),
	(20, 'kaffah hijab', 'KFH-000000020', '2021-07-14', 'Niken kania', '081519148490', 'perum puri sentosa blok e1 no 55 cicau,  cikarang pusat kab bekasi 17530', 0.00, 540000.00, NULL, 19000.00, 'JNT', 'Menunggu Antrian', '2021-07-13 19:09:38', '2021-07-13 19:17:46'),
	(23, 'kaffah hijab', 'KFH-000000021', '2021-08-06', 'Ustadzah naya', '+62 857-0114-9049', NULL, 0.00, 500000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2021-08-06 05:51:19', '2021-08-06 05:58:51'),
	(27, 'kaffah hijab', 'KFH-000000025', '2021-09-13', 'Ummi karimah', '085728652592', 'Jl. KRAGILAN DUSUN TEBON DESA SIDOLUHUR (RUMAH SAMPING PARIT AIR PINGGIR JALAN)\nKab. Sleman, GODEAN, DI YOGYAKARTA, 55264', 0.00, 310000.00, 20000.00, 10000.00, 'POS Indonesia', 'Menunggu Antrian', '2021-09-13 04:52:05', '2021-09-13 04:54:41'),
	(24, 'kaffah hijab', 'KFH-000000022', '2021-08-23', 'Ummu AQIIL / EMING', '085321175880', 'D/A : Pondok Tahfidz Dhuafa Hidayatullah jl. Khatulistiwa Gg.flora Siantan batu layang Pontianak Utara, Kotamadya : pontianak, Provinsi : Kalbar.', 200000.00, 445000.00, 25000.00, 33500.00, 'JNT', 'Menunggu Antrian', '2021-08-23 02:55:19', '2021-08-30 06:23:43'),
	(25, 'kaffah hijab', 'KFH-000000023', '2021-08-23', 'Niken', NULL, NULL, 0.00, 375000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2021-08-23 07:09:21', '2021-08-23 17:27:05'),
	(26, 'kaffah hijab', 'KFH-000000024', '2021-08-31', 'Ana asma', '+62 813-6617-3890', 'Jujugan,rt 02,RW 02,pekon Yogyakarta selatan,kec gading Rejo,kab Pringsewu Lampung', 119000.00, 415000.00, NULL, 29000.00, 'POS Indonesia', 'Menunggu Antrian', '2021-08-31 00:11:08', '2021-08-31 00:12:45'),
	(28, 'kaffah hijab', 'KFH-000000026', '2021-09-15', 'YULIANI', '+62 821-1112-7271', NULL, 0.00, 285000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2021-09-15 04:43:15', '2021-09-15 04:45:10'),
	(29, 'kaffah hijab', 'KFH-000000027', '2021-11-02', 'Rosyida', NULL, NULL, 0.00, 235000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2021-11-02 06:21:36', '2021-11-02 06:22:23'),
	(30, 'kaffah hijab', 'KFH-000000028', '2021-11-06', 'Ummu zaid', '+6282122891660', 'Jl.wr. gantung kp. Rawalele Blok A no 79 RT.003/10\nKel. Kalideres kec. Kalideres\nJakarta barat 11840', 0.00, 400000.00, 20000.00, 11500.00, 'POS Indonesia', 'Menunggu Antrian', '2021-11-06 07:48:15', '2021-11-06 07:49:16'),
	(31, 'kaffah hijab', 'KFH-000000029', '2021-11-11', 'Ummu AQIIL / EMING', '085321175880', 'D/A : Pondok Tahfidz Dhuafa Hidayatullah jl. Khatulistiwa Gg.flora Siantan batu layang Pontianak Utara, Kotamadya : pontianak, Provinsi : Kalbar.', 200000.00, 600000.00, NULL, 38000.00, 'POS Indonesia', 'Menunggu Antrian', '2021-11-11 06:39:41', '2021-11-11 06:41:09'),
	(32, 'kaffah hijab', 'KFH-000000030', '2021-12-28', 'Mamah sabrina', '+62 881-1286-141', 'Mamah Sabrina\nPerumahan griya bukit jaya 1\nJl. Semeru 4 blok k1 no 21\nRumah warna pink\nGunung putri, bogor', 0.00, 435000.00, 15000.00, 14000.00, 'POS Indonesia', 'Menunggu Antrian', '2021-12-27 19:26:28', '2021-12-27 19:29:35'),
	(33, 'kaffah hijab', 'KFH-000000031', '2022-01-12', 'Ummu AQIIL / Eming', '+62 853-2117-5880', 'D/A : Pondok Tahfidz Dhuafa Hidayatullah jl. Khatulistiwa Gg.flora Siantan batu layang Pontianak Utara, Kotamadya : pontianak, Provinsi : Kalbar.', 200000.00, 650000.00, NULL, 38000.00, NULL, 'Menunggu Antrian', '2022-01-12 03:39:54', '2022-01-12 03:44:48'),
	(34, 'kaffah hijab', 'KFH-000000032', '2022-01-14', 'YUSNIA PURWANINGRUM', '081232463924', 'Kampung Sapi Adventure\nJl. Makam Gg. 1 Desa Beji\nKec. Junrejo\nKota Batu\nJatim', 0.00, 280000.00, NULL, 15000.00, 'POS Indonesia', 'Menunggu Antrian', '2022-01-13 15:16:40', '2022-01-13 15:16:43'),
	(35, 'kaffah hijab', 'KFH-000000033', '2022-01-20', 'Umu Abdullah / Mbak ani', '081372817933', 'D/A TOKO JAM AMBO JLN. MALIOBORO NO 131 SEB KFC (DEPAN DPRD) YOGYAKARTA', 0.00, 395000.00, NULL, 8000.00, NULL, 'Menunggu Antrian', '2022-01-19 17:49:51', '2022-01-19 19:46:57'),
	(36, 'kaffah hijab', 'KFH-000000034', '2022-02-04', 'ENDAH winarti', '081311061381', 'Endah winarti  Jl nusa indah rt 02/11 kec maos kab cilacap jawa tengah 53272', 900000.00, 955000.00, NULL, 22000.00, 'POS Indonesia', 'Menunggu Antrian', '2022-02-04 05:30:27', '2022-02-04 05:34:08'),
	(37, 'kaffah hijab', 'KFH-000000035', '2022-02-05', 'Silvi', '082112421998', 'Jl. Asy Syafi\'iyah Jl. Taman Melati No.102, RT.5/RW.3, Cilangkap, Kec. Cipayung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13870', 0.00, 695000.00, NULL, 13000.00, 'JNT', 'Menunggu Antrian', '2022-02-04 23:26:42', '2022-02-04 23:26:46'),
	(38, 'kaffah hijab', 'KFH-000000036', '2022-02-07', 'Ummu Zaid', '082122891660', 'Jl.wr. gantung kp. Rawalele Blok A no 79 RT.003/10\nKel. Kalideres kec. Kalideres\nJakarta barat 11840', 0.00, 174000.00, NULL, 11500.00, 'POS Indonesia', 'Menunggu Antrian', '2022-02-06 20:56:24', '2022-02-06 20:56:27'),
	(39, 'kaffah hijab', 'KFH-000000037', '1970-01-01', 'Ayyub/Desi', '081575786646', 'GANG DELIMA 1 RT 01/RW 03 (RUMAH HIJAU DI BELAKANG WARUNG), KEL. JAJAR, KEC. LAWEYAN, SURAKARTA. 57144', 0.00, 295000.00, NULL, 7000.00, 'TIKI ECO', 'Menunggu Antrian', '2022-02-16 14:58:36', '2022-02-16 14:58:44'),
	(40, 'kaffah hijab', 'KFH-000000038', '2022-02-18', 'Elis Mulyani', '089670269782', 'JL. RAYA BARAT KP. TEGAL KAWUNG  RT.01/RW.08 KELURAHAN CIPAGERAN KEC.CIMAHI UTARA KOTA CIMAHI 40511 ( BELAKANG PT.BIMA NO. 518 GANG MESJID MIFTAHUL JANNAH )', 0.00, 270000.00, NULL, 14000.00, 'JNE OKE', 'Menunggu Antrian', '2022-02-17 17:28:26', '2022-02-17 17:28:31'),
	(41, 'kaffah hijab', 'KFH-000000039', '2022-02-20', 'DINI UMMU RAFI', '089679029478', 'Noborejo', 0.00, 745000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2022-02-20 05:15:26', '2022-02-24 17:27:53'),
	(42, 'kaffah hijab', 'KFH-000000040', '2022-03-12', 'Vitha Yolandary', '081253227030', 'JALAN AMPERA GANG PELANGI NO.49, KEL. SUNGAI JAWI KEC. PONTIANAK KOTA, KOTA PONTIANAK, KALIMANTAN BARAT, ID, 78112', 0.00, 260000.00, NULL, 38000.00, 'JNE OKE', 'Menunggu Antrian', '2022-03-12 06:35:47', '2022-03-12 06:35:54'),
	(43, 'kaffah hijab', 'KFH-000000041', '2022-03-13', 'susy fitria', '083195927383', 'GD. GRAHA UTOMO LT.2 AKADEMI KEPOLISIAN JALAN SULTAN AGUNG CANDI BARU.  KEC. GAJAHMUNGKUR - SEMARANG', 200000.00, 605000.00, NULL, 10000.00, 'JNE OKE', 'Menunggu Antrian', '2022-03-12 22:34:18', '2022-03-12 22:36:46'),
	(44, 'kaffah hijab', 'KFH-000000042', '2022-03-13', 'AYYUB/DESI', '081575786646', 'GANG DELIMA 1 RT 01/RW 03 (RUMAH HIJAU DI BELAKANG WARUNG), KEL. JAJAR, KEC. LAWEYAN, SURAKARTA. 57144', 0.00, 250000.00, NULL, 7000.00, 'TIKI ECO', 'Menunggu Antrian', '2022-03-12 23:51:17', '2022-03-12 23:58:32'),
	(45, 'kaffah hijab', 'KFH-000000043', '2022-04-21', 'DENTI PUSPITASARI', '081281955674', 'PERUM CIKAMPEK BARU BLOK B3 NO 23 GANG CENDANA  DESA BALONGGANDU  KECAMATAN JATISARI, KARAWANG. 41374', 100000.00, 225000.00, NULL, 14000.00, 'JNE OKE', 'Menunggu Antrian', '2022-04-21 04:18:49', '2022-04-21 04:20:22'),
	(46, 'kaffah hijab', 'KFH-000000044', '2022-05-06', 'fatma mak umar', '085853962898', 'KOMPLEK BHAYANGKARA PERMAI BLOK D 1/9, SUNGAI RAYA DALAM, SEI RAYA. KAB. KUBURAYA-KALBAR (78317)', 100000.00, 390000.00, NULL, 53000.00, 'JNT', 'Menunggu Antrian', '2022-05-06 02:50:06', '2022-05-12 02:55:06'),
	(47, 'kaffah hijab', 'KFH-000000045', '2022-05-24', 'Nining', '0823-4062-2422', 'jalan kamboja no 12 kelurahan paruga Rt 02 Rw 01 kampung suntu kecamatan rasanae barat\nKota bima \nNusa tenggara barat', 0.00, 335000.00, NULL, 39000.00, 'JNE OKE', 'Menunggu Antrian', '2022-05-23 19:10:52', '2022-05-23 19:31:20'),
	(48, 'kaffah hijab', 'KFH-000000046', '1970-01-01', 'Ummu zaid', '+62821-2289-1660', 'Jl.wr. gantung kp. Rawalele Blok A no 79 RT.003/10\nKel. Kalideres kec. Kalideres\nJakarta barat 11840', 0.00, 555000.00, 33000.00, 13000.00, 'JNT', 'Menunggu Antrian', '2022-10-24 18:37:34', '2022-10-24 22:43:33'),
	(49, 'kaffah hijab', 'KFH-000000047', '2022-11-03', 'Ibu Eming nasir', '0853 2117 5880', 'PANTI ASUHAN AN NAHL JL. P. NATAKUSUMA GG. TAMAN ASRI NO.B11, SUNGAI BANGKONG  KECAMATAN/ KOTA :  PONTIANAK KOTA,KOTA PONTIANAK ,KALBAR KODEPOS : 78113', 400000.00, 720000.00, NULL, 39000.00, 'JNT', 'Menunggu Antrian', '2022-11-03 07:02:35', '2022-11-03 07:08:07'),
	(50, 'kaffah hijab', 'KFH-000000048', '2022-11-20', 'Eming / ummu aqiil', '0853 2117 5880', 'Panti Asuhan An nahl\nJl. P. Natakusuma Gg. Taman Asri No.B11, Sungai Bangkong\n\nKecamatan/ Kota :  pontianak kota,kota pontianak ,kalbar\nKodepos : 78113', 150000.00, 350000.00, NULL, 39000.00, 'JNT', 'Menunggu Antrian', '2022-11-19 18:08:43', '2022-11-19 18:10:15'),
	(51, 'kaffah hijab', 'KFH-000000049', '2022-11-21', 'Susy fitria', '+62 831-9592-7383', 'Susy Fitria\nKomplek Akademi Kepolisian Blok DD No.5 \nJl. Sultan Agung Candi Baru Semarang.', 1125000.00, 1320000.00, NULL, 21000.00, 'JNT', 'Menunggu Antrian', '2022-11-20 22:03:18', '2022-12-20 18:35:35'),
	(52, 'kaffah hijab', 'KFH-000000050', '2022-12-01', 'EKA JPR', '085225358989', 'IRIAN FAJRA EXPRESS\njl kampung gusti, taman permata indah 2 blok N no 45 jakarta UTARA\n(TLP 021 6628028)', 0.00, 339000.00, NULL, 13000.00, 'JNT', 'Menunggu Antrian', '2022-12-01 02:45:38', '2022-12-01 02:46:55'),
	(53, 'kaffah hijab', 'KFH-000000051', '2023-01-18', 'Ummu haidar', NULL, NULL, 0.00, 685000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2023-01-18 07:42:20', '2023-01-18 07:42:22'),
	(54, 'kaffah hijab', 'KFH-000000052', '2023-02-06', 'Alifah ummu aisyah / dody sugiyanto', '083870951844', 'Jalan Kesehatan B, No. 24, Sinduadi, Mlati (Zaffmila Kost Putri)\nMlati, Kab. Sleman, DI. Yogyakarta, 55284', 370000.00, 405000.00, NULL, 10000.00, 'JNT', 'Menunggu Antrian', '2023-02-05 22:55:22', '2023-02-18 06:39:43'),
	(55, 'kaffah hijab', 'KFH-000000053', '2023-02-18', 'niken kania', '081519148490', 'perumahan rawa bakti residence kav 8. Kelurahan mojorejo\nkecamatan Taman\nkota Madiun', 300000.00, 655000.00, 20000.00, 20000.00, 'JNT', 'Menunggu Antrian', '2023-02-18 06:01:05', '2023-02-23 21:36:29'),
	(56, 'kaffah hijab', 'KFH-000000054', '2023-02-18', 'USMAN/UMMU HAIDAR', '089605077475', 'Kavling Griya Pesona\nJln.kampung pulo no.10 rt:002,rw: 036\nDesa Sumberjaya kec.tambun selatan kab.bekasi jawa barat\n17510', 300000.00, 725000.00, 20000.00, 17000.00, 'JNT', 'Menunggu Antrian', '2023-02-18 06:15:17', '2023-02-18 20:24:20'),
	(57, 'kaffah hijab', 'KFH-000000055', '2023-02-18', 'endah winarti', '081311061381', 'jalan nusa indah rt02/ rw11, tambangan timur maos lor, kec. maos, kab. cilacap, jawa tengah', 800000.00, 750000.00, NULL, 14000.00, 'JNT', 'Menunggu Antrian', '2023-02-18 06:23:53', '2023-02-18 06:27:14'),
	(58, 'kaffah hijab', 'KFH-000000056', '2023-02-24', 'UMMI EMING NASIR D/A : ANANDA NADIA NURFATIYYAH ( NAFA) KLS 3 MUKATSAF', '+62 858-6589-9368', 'D/ A : Ponpes Bina Madani  Putri ..Tegalrandu RT03/ RW01 Grabag.. Magelang..Kota Magelang..Jawa Tengah kode pos 56196', 510000.00, 880000.00, 20000.00, 14000.00, 'JNT', 'Menunggu Antrian', '2023-02-23 21:27:00', '2023-02-23 21:29:35'),
	(59, 'kaffah hijab', 'KFH-000000057', '2023-02-28', 'Devis oktora / Tika ummu lili', '082179997775', 'Jalan citarum 4 no 23 rt 13 rw 5 kel jalan gedang kec. Gading cempaka kode pos 38225', 0.00, 160000.00, NULL, 31000.00, 'JNT', 'Menunggu Antrian', '2023-02-27 14:43:08', '2023-02-27 14:43:57'),
	(60, 'kaffah hijab', 'KFH-000000058', '2023-03-05', 'Nur Anisaa', '+62 858-5501-0538', 'TIRTASANI ROYAL RESORT CLUSTER PARK ROYAL 1 NO 21 KEC. KARANGPLOSO MALANG JATIM', 300000.00, 690000.00, NULL, 6000.00, 'Wahana', 'Menunggu Antrian', '2023-03-04 22:01:27', '2023-03-04 22:02:23'),
	(61, 'kaffah hijab', 'KFH-000000059', '2023-03-17', 'Suci', '+62 819-3364-4169', 'Perum Nusa Indah \nBlok D1 no.7 \nKel. Mangsang\nKec. Sei Beduk\nKota Batam', 0.00, 870000.00, 50000.00, 40000.00, 'JNT', 'Menunggu Antrian', '2023-03-16 22:00:19', '2023-03-17 04:49:49'),
	(62, NULL, 'KFH-000000060', '2023-06-15', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2023-06-15 07:20:07', '2023-06-15 07:20:07'),
	(63, NULL, 'KFH-000000061', '2023-06-15', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2023-06-15 07:21:20', '2023-06-15 07:21:20'),
	(64, NULL, 'KFH-000000062', '2023-06-15', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2023-06-15 07:23:01', '2023-06-15 07:23:01'),
	(65, 'kaffah hijab', 'KFH-000000063', '2023-06-15', 'Ibu eming nasir', '+62 853-2117-5880', 'Panti Asuhan An nahl\nJl. P. Natakusuma Gg. Taman Asri No.B11, Sungai Bangkong\n\nKecamatan/ Kota :  pontianak kota,kota pontianak ,\nKodepos : 78113\nProvinsi : Kalbar', 585000.00, 935000.00, 19000.00, 39000.00, 'JNT', 'Menunggu Antrian', '2023-06-15 07:23:20', '2023-06-15 07:28:37'),
	(66, 'kaffah hijab', 'KFH-000000064', '2023-08-06', 'Amelia', '0811943251', 'Jl. Baru gg 2 dalam no 8 Rt 004/02 cilincing\nJakarta utara 14120\n(Depan sekolahan SMP SYAHID 2, rumah no 8)', 0.00, 420000.00, NULL, 13000.00, 'JNT', 'Menunggu Antrian', '2023-08-05 17:07:14', '2023-08-05 17:14:10'),
	(67, 'kaffah hijab', 'KFH-000000065', '2023-08-09', 'nea OYDIS', '+62898-9790-707', 'SRI EXPRESS/ NEA OYDIS\nJALAN CEMPAKA PUTIH TENGAH XV NO.20, RT.2/RW.8, CEMPAKA PUTIH TIMUR, CEMPAKA PUTIH, KOTA JAKARTA PUSAT, CEMPAKA PUTIH, DKI JAKARTA, ID, 10510', 400000.00, 695000.00, NULL, 13000.00, 'JNT', 'Menunggu Antrian', '2023-08-08 19:07:11', '2023-08-26 16:47:21'),
	(68, 'kaffah hijab', 'KFH-000000066', '2023-10-30', 'susy fitria', '083195927383', 'GD. GRAHA UTOMO LT.2 AKADEMI KEPOLISIAN JALAN SULTAN AGUNG CANDI BARU.  KEC. GAJAHMUNGKUR - SEMARANG', 1000000.00, 2020000.00, NULL, 18000.00, 'JNT', 'Menunggu Antrian', '2023-10-29 18:25:31', '2023-10-29 19:07:00'),
	(69, 'kaffah hijab', 'KFH-000000067', '2023-10-30', 'Nursaidah', '081513345667', 'Komplek BDN, Jl. Mahoni No. 14, Jatiwaringin, Pondok Gede, Bekasi 17411', 0.00, 1870000.00, NULL, 24000.00, 'JNT', 'Menunggu Antrian', '2023-10-30 08:49:55', '2023-10-30 08:52:15'),
	(70, 'kaffah hijab', 'KFH-000000068', '2023-11-17', 'NIKEN', NULL, 'TENGARAN', 100000.00, 610000.00, 10000.00, NULL, NULL, 'Menunggu Antrian', '2023-11-17 02:01:45', '2023-11-17 02:03:52'),
	(71, 'kaffah hijab', 'KFH-000000069', '2023-12-25', 'Putri Ummu hamzah / Bagas Udi Sahsangka', '085728958783', 'Desa Wisata Kandri RT 01 RW 01 (sebelah sri rejeki tailor & laundry) Kec. Gn Pati, Kota Semarang, Jawa Tengah (warung mbah endang/slamet nggogo)', 2000000.00, 1995000.00, 50000.00, 18900.00, 'JNT', 'Menunggu Antrian', '2023-12-27 02:23:17', '2023-12-27 06:22:43'),
	(72, 'kaffah hijab', 'KFH-000000070', '2024-01-13', 'Leni', '089635017579', 'Nusa indah a3 no.4 piayu, kec sei beduk,  batam', 0.00, 1127500.00, 22100.00, 54600.00, 'JNT', 'Menunggu Antrian', '2024-01-12 23:04:55', '2024-01-23 06:53:49'),
	(73, 'kaffah hijab', 'KFH-000000071', '2024-02-12', 'Setyawati ummu al', '087874689400', 'Jl bumi bahagia lV  rt 2 rw 44 no 4 ujung harapan bahagia babelan bekasi', 0.00, 290000.00, NULL, 11900.00, 'JNT', 'Menunggu Antrian', '2024-02-12 01:07:12', '2024-02-12 01:07:19'),
	(74, 'kaffah hijab', 'KFH-000000072', '2024-02-18', 'Suci', '0819-3364-4169', 'PERUM NUSA INDAH BLOK D1 NO.7\nKEL. MANGSANG\nKEC. SEI BEDUK\nKOTA BATAM', 0.00, 1445000.00, 26000.00, 56000.00, 'JNT', 'Menunggu Antrian', '2024-02-18 02:52:08', '2024-02-18 23:37:54'),
	(75, 'kaffah hijab', 'KFH-000000073', '2024-02-19', 'Usman/ Ummu haidar', '089605077475', 'Kavling Griya Pesona\nJln.kampung pulo no.10 rt:002,rw: 036\nDesa Sumberjaya kec.tambun selatan kab.bekasi jawa barat\n17510', 400000.00, 845000.00, NULL, 11900.00, 'JNT', 'Menunggu Antrian', '2024-02-19 08:47:07', '2024-03-18 19:24:52'),
	(76, 'kaffah hijab', 'KFH-000000074', '2024-04-25', 'Nursaidah', '081513345667', 'Komplek BDN, Jl. Mahoni No. 14, Jatiwaringin, Pondok Gede, Bekasi 17411', 0.00, 2660000.00, NULL, 68000.00, 'JNT', 'Menunggu Antrian', '2024-04-25 06:08:33', '2024-04-25 06:30:36'),
	(77, NULL, 'KFH-000000075', '2024-04-26', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2024-04-26 04:30:13', '2024-04-26 04:30:13'),
	(78, 'kaffah hijab', 'KFH-000000076', '2024-04-26', 'Susy fitria', '083195927383', 'GD. GRAHA UTOMO LT.2 AKADEMI KEPOLISIAN JALAN SULTAN AGUNG CANDI BARU.  KEC. GAJAHMUNGKUR - SEMARANG', 0.00, 490000.00, NULL, 9000.00, 'JNT', 'Menunggu Antrian', '2024-04-26 04:31:30', '2024-04-26 20:45:42'),
	(79, NULL, 'KFH-000000077', '2024-07-12', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2024-07-12 00:17:01', '2024-07-12 00:17:01'),
	(80, NULL, 'KFH-000000077', '2024-07-12', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2024-07-12 00:17:01', '2024-07-12 00:17:01'),
	(81, NULL, 'KFH-000000078', '2024-07-12', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, '2024-07-12 00:17:01', '2024-07-12 00:17:01'),
	(82, 'kaffah hijab', 'KFH-000000079', '2024-07-12', 'Ibu eming nasir', '085321175880', 'Panti Asuhan An nahl\nJl. P. Natakusuma Gg. Taman Asri No.B11, Sungai Bangkong\n\nKecamatan/ Kota :  pontianak kota,kota pontianak ,\nKodepos : 78113\nProvinsi : Kalbar', 1900000.00, 2590000.00, 93000.00, 78000.00, 'JNT', 'Menunggu Antrian', '2024-07-12 00:24:16', '2024-08-09 20:49:50'),
	(83, 'kaffah hijab', 'KFH-000000080', '2024-07-15', 'Aisyah', NULL, NULL, 1000000.00, 2220000.00, 0.00, 0.00, NULL, 'Menunggu Antrian', '2024-07-14 18:50:12', '2024-07-14 19:43:52'),
	(84, 'kaffah hijab', 'KFH-000000081', '2024-07-28', 'Ammah Lathief', '0812-2909-4826', 'Rekesan', 0.00, 760000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2024-07-27 20:45:33', '2024-07-27 20:45:40'),
	(85, 'kaffah hijab', 'KFH-000000082', '2024-08-08', 'Noer endah', '0857-3000-5292', 'Faraza Moslemstore\nSurya citra residence Blok K33 jln tropodo 1 Waru Sidoarjo', 0.00, 205000.00, NULL, 6000.00, 'Wahana', 'Menunggu Antrian', '2024-08-07 19:22:47', '2024-08-07 21:16:04'),
	(86, 'kaffah hijab', 'KFH-000000083', '2024-09-08', 'Arni Indra', '0857-2523-8552', 'Metland Cileungsi Sektor 7 GE5 No 44.\nDesa Cipenjo. Kec.Cileungsi kab Bogor 16820', 0.00, 1160000.00, 40000.00, 34000.00, 'JNT', 'Menunggu Antrian', '2024-09-07 22:54:15', '2024-09-12 22:00:43'),
	(87, 'kaffah hijab', 'KFH-000000084', '1970-01-01', 'Lusi sr', '+62 813-1606-1229', 'Jalan Muhammad Alif Raya No.30 rt 03/05 Kukusan Beji \nDepok - Jawa Barat 16425', 0.00, 850000.00, NULL, 34000.00, 'JNT', 'Menunggu Antrian', '2024-09-14 23:07:01', '2024-09-15 02:55:37'),
	(88, 'kaffah hijab', 'KFH-000000085', '2024-10-08', 'Bu indah', NULL, 'Salatiga', 600000.00, 1475000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2024-10-08 06:02:01', '2024-10-08 16:21:26'),
	(89, 'kaffah hijab', 'KFH-000000086', '2024-10-23', 'Niken', NULL, NULL, 0.00, 490000.00, 65000.00, NULL, NULL, 'Menunggu Antrian', '2024-10-23 01:07:44', '2024-10-23 01:09:16'),
	(90, 'kaffah hijab', 'KFH-000000087', '2024-10-31', 'Niken', NULL, NULL, 0.00, 80000.00, 10000.00, NULL, NULL, 'Menunggu Antrian', '2024-10-30 16:44:47', '2024-10-30 16:44:57'),
	(91, 'kaffah hijab', 'KFH-000000088', '2024-11-02', 'Niken', NULL, NULL, 0.00, 60000.00, 6000.00, NULL, NULL, 'Menunggu Antrian', '2024-11-02 02:27:10', '2024-11-02 02:27:13'),
	(92, 'kaffah hijab', 'KFH-000000089', '1970-01-01', 'Suci', '0819-3364-4169', NULL, 0.00, 1180000.00, 100000.00, 40000.00, 'JNT', 'Menunggu Antrian', '2024-11-03 23:04:25', '2024-11-05 22:00:01'),
	(93, 'kaffah hijab', 'KFH-000000090', '2024-11-10', 'Yusika', '+62 823-1809-9878', 'Jl. Korpri Raya 13b RT.06 RW.07 Perum Korpri Tukmudal Sumber Cirebon', 0.00, 120000.00, NULL, 18000.00, 'JNT', 'Menunggu Antrian', '2024-11-10 02:09:30', '2024-11-10 02:09:35'),
	(94, 'kaffah hijab', 'KFH-000000091', '2024-11-20', 'Ummu adit', NULL, NULL, 0.00, 715000.00, NULL, NULL, NULL, 'Menunggu Antrian', '2024-11-20 02:16:51', '2024-11-20 02:16:53'),
	(95, 'kaffah hijab', 'KFH-000000092', '2024-12-12', 'Ibu Eming nasir', '+62 853-2117-5880', 'Alamat  : Panti Asuhan An nahl\nJl. P. Natakusuma Gg. Taman Asri No.B11, Sungai Bangkong\nKecamatan/ Kota :  pontianak kota,kota pontianak ,\nKodepos : 78113\nProvinsi : Kalbar', 300000.00, 470000.00, 35000.00, 39000.00, NULL, 'Menunggu Antrian', '2024-12-12 02:54:01', '2024-12-12 02:56:57'),
	(96, 'kaffah hijab', 'KFH-000000093', '2024-12-16', 'Rahmawati', '0889-5030-787', 'Ruang Dosen Prodi Pendidikan Kimia.\nFKIP Universitas Mataram.\nJln. Majapahit no 62, Kecamatan Selaparang  Mataram. NTB', 0.00, 500000.00, NULL, 35000.00, 'JNT', 'Menunggu Antrian', '2024-12-16 04:06:01', '2024-12-16 04:07:12'),
	(97, 'kaffah hijab', 'KFH-000000094', '2024-12-16', 'indri fajar sari', '081244394724', 'perum jogonegoro indah, jl peluru 3, blok UU no 8, jogonegoro, mertoyudan, magelang 56172', 0.00, 140000.00, NULL, 14000.00, 'JNT', 'Menunggu Antrian', '2024-12-16 04:51:30', '2024-12-16 04:51:49'),
	(98, 'kaffah hijab', 'KFH-000000095', '2025-02-07', 'Nisa', '0813-2531-4292', 'Jl Kyai Mojo \nCluster My Home Residence no B1 B2\nGenuk\nUngaran Barat\nKab Semarang', 0.00, 920000.00, NULL, 18000.00, 'JNT', 'Menunggu Antrian', '2025-02-06 22:21:24', '2025-02-07 21:19:16'),
	(99, 'kaffah hijab', 'KFH-000000096', '2025-02-07', 'Ammah Atik', '0858-9949-2227', 'Tengaran', 0.00, 720000.00, 20000.00, NULL, NULL, 'Menunggu Antrian', '2025-02-06 22:43:03', '2025-02-07 06:48:35'),
	(101, 'kaffah hijab', 'KFH-000000098', '2025-02-09', 'Maryam', '08971289225', 'D.a : dusun Ngelo rt 2 rw 3, kelurahan Beluk, kecamatan Bayat, kab Klaten 57462', 0.00, 380000.00, NULL, 6000.00, 'Wahana', 'Menunggu Antrian', '2025-02-08 22:44:24', '2025-02-08 22:47:21'),
	(102, 'kaffah hijab', 'KFH-000000099', '2025-02-26', 'Maryam', '08971289225', 'dusun Ngelo rt 2 rw 3, kelurahan Beluk, kecamatan Bayat, kab Klaten 57462', 0.00, 130000.00, NULL, 6500.00, NULL, 'Menunggu Antrian', '2025-02-25 14:29:08', '2025-02-25 14:29:39'),
	(103, 'kaffah hijab', 'KFH-000000100', '2025-07-03', 'Hana', '0821-3336-3367', 'Perum pondok baru permai gang parkit blok J 17( paling ujung)  RT 07 /RW 12\nkel.gentan\nKec.baki\nKab.sukoharjo', 0.00, 580000.00, NULL, 11000.00, 'JNT', 'Menunggu Antrian', '2025-07-02 16:40:57', '2025-07-02 16:41:12'),
	(108, 'kaffah hijab', 'KFH-000000001', '2025-10-31', 'Ummu aqiil / ibu eming nasir', NULL, 'Alamat  : Panti Asuhan An nahl\nJl. P. Natakusuma Gg. Taman Asri No.B11, Sungai Bangkong\n\nKecamatan/ Kota :  pontianak kota,kota pontianak ,\nKodepos : 78113\nProvinsi : Kalbar', 2300000.00, 2185000.00, 50000.00, 78000.00, NULL, 'Menunggu Antrian', '2025-08-05 06:09:46', '2025-10-31 04:29:19');
/*!40000 ALTER TABLE `data_order_old` ENABLE KEYS */;

-- Dumping structure for table kaffah.data_pembayaran
CREATE TABLE IF NOT EXISTS `data_pembayaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(25) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `nominal` decimal(15,0) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kaffah.data_pembayaran: 41 rows
DELETE FROM `data_pembayaran`;
/*!40000 ALTER TABLE `data_pembayaran` DISABLE KEYS */;
INSERT INTO `data_pembayaran` (`id`, `order_id`, `tanggal_bayar`, `nominal`, `created_at`, `updated_at`) VALUES
	(1, 'KFH-000000003', '2021-01-15', 400000, '2021-02-09 08:00:59', '2021-02-09 08:00:59'),
	(2, 'KFH-000000006', '2021-02-01', 300000, '2021-02-09 08:02:17', '2021-02-09 08:02:17'),
	(3, 'KFH-000000004', '2021-02-01', 400000, '2021-02-09 08:03:28', '2021-02-09 08:03:28'),
	(4, 'KFH-000000007', '2021-02-16', 300000, '2021-02-15 19:11:07', '2021-02-15 19:11:07'),
	(5, 'KFH-000000009', '2021-02-22', 230000, '2021-02-23 19:55:03', '2021-02-23 19:55:03'),
	(6, 'KFH-000000008', '2021-02-18', 719000, '2021-02-23 19:55:18', '2021-02-23 19:55:18'),
	(7, 'KFH-000000014', '2021-03-10', 500000, '2021-03-30 04:33:08', '2021-03-30 04:33:08'),
	(8, 'KFH-000000019', '2021-07-25', 400000, '2021-08-24 07:42:29', '2021-08-24 07:42:29'),
	(9, 'KFH-000000022', '2021-08-24', 200000, '2021-08-30 06:23:43', '2021-08-30 06:23:43'),
	(10, 'KFH-000000024', '2021-08-25', 119000, '2021-08-31 00:12:45', '2021-08-31 00:12:45'),
	(11, 'KFH-000000029', '2021-10-19', 200000, '2021-11-11 06:41:09', '2021-11-11 06:41:09'),
	(12, 'KFH-000000031', '2021-12-20', 200000, '2022-01-12 03:40:57', '2022-01-12 03:40:57'),
	(13, 'KFH-000000034', '2022-01-07', 900000, '2022-02-04 05:34:08', '2022-02-04 05:34:08'),
	(14, 'KFH-000000041', '2022-02-02', 200000, '2022-03-12 22:36:46', '2022-03-12 22:36:46'),
	(15, 'KFH-000000043', '2022-04-15', 100000, '2022-04-21 04:19:32', '2022-04-21 04:19:32'),
	(16, 'KFH-000000044', '2022-05-06', 100000, '2022-05-12 02:55:06', '2022-05-12 02:55:06'),
	(17, 'KFH-000000047', '2022-10-14', 400000, '2022-11-03 07:08:07', '2022-11-03 07:08:07'),
	(18, 'KFH-000000048', '2022-11-15', 150000, '2022-11-19 18:10:15', '2022-11-19 18:10:15'),
	(26, 'KFH-000000055', '2023-01-12', 800000, '2023-02-18 06:27:14', '2023-02-18 06:27:14'),
	(25, 'KFH-000000054', '2023-02-02', 300000, '2023-02-18 06:15:42', '2023-02-18 06:15:42'),
	(24, 'KFH-000000053', '2023-01-19', 300000, '2023-02-18 06:05:46', '2023-02-18 06:05:46'),
	(23, 'KFH-000000052', '2023-02-06', 370000, '2023-02-05 22:55:54', '2023-02-05 22:55:54'),
	(27, 'KFH-000000052', '2023-02-06', 370000, '2023-02-18 06:34:40', '2023-02-18 06:34:40'),
	(28, 'KFH-000000052', '2023-02-16', -740000, '2023-02-18 06:39:02', '2023-02-18 06:39:02'),
	(29, 'KFH-000000052', '2023-02-06', 370000, '2023-02-18 06:39:43', '2023-02-18 06:39:43'),
	(30, 'KFH-000000056', '2023-02-12', 510000, '2023-02-23 21:27:55', '2023-02-23 21:27:55'),
	(31, 'KFH-000000058', '2023-02-02', 300000, '2023-03-04 22:02:23', '2023-03-04 22:02:23'),
	(32, 'KFH-000000063', '2023-05-20', 585000, '2023-06-15 07:25:47', '2023-06-15 07:25:47'),
	(33, 'KFH-000000065', '2023-08-09', 400000, '2023-08-26 16:47:21', '2023-08-26 16:47:21'),
	(34, 'KFH-000000066', '2023-07-08', 1000000, '2023-10-29 18:29:24', '2023-10-29 18:29:24'),
	(35, 'KFH-000000068', '2023-11-01', 100000, '2023-11-17 02:03:52', '2023-11-17 02:03:52'),
	(36, 'KFH-000000069', '2023-10-29', 2000000, '2023-12-27 02:38:24', '2023-12-27 02:38:24'),
	(37, 'KFH-000000073', '2024-02-22', 400000, '2024-03-18 19:22:06', '2024-03-18 19:22:06'),
	(38, 'KFH-000000079', '2024-07-12', 750000, '2024-07-12 06:43:55', '2024-07-12 06:43:55'),
	(41, 'KFH-000000080', '2024-07-01', 1000000, '2024-07-14 19:43:52', '2024-07-14 19:43:52'),
	(42, 'KFH-000000079', '2024-08-09', 1150000, '2024-08-09 19:58:01', '2024-08-09 19:58:01'),
	(43, 'KFH-000000085', '2024-09-10', 600000, '2024-10-08 06:05:26', '2024-10-08 06:05:26'),
	(44, 'KFH-000000092', '2024-12-12', 300000, '2024-12-12 02:56:02', '2024-12-12 02:56:02'),
	(45, 'KFH-000000001', '2025-07-21', 300000, '2025-07-30 07:34:05', '2025-07-30 07:34:05'),
	(46, 'KFH-000000001', '2025-09-28', 1000000, '2025-10-31 04:23:48', '2025-10-31 04:23:48'),
	(47, 'KFH-000000001', '2025-09-28', 1000000, '2025-10-31 04:29:19', '2025-10-31 04:29:19');
/*!40000 ALTER TABLE `data_pembayaran` ENABLE KEYS */;

-- Dumping structure for table kaffah.history_harga
CREATE TABLE IF NOT EXISTS `history_harga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produk_varian_id` varchar(50) DEFAULT NULL,
  `harga` decimal(20,6) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.history_harga: ~0 rows (approximately)
DELETE FROM `history_harga`;

-- Dumping structure for table kaffah.kategori_produk
CREATE TABLE IF NOT EXISTS `kategori_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(255) NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.kategori_produk: ~6 rows (approximately)
DELETE FROM `kategori_produk`;
INSERT INTO `kategori_produk` (`id`, `kategori`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Sparepart', NULL, '2025-08-31 10:36:07', '2025-08-31 10:42:19'),
	(2, 'Semen', '2025-08-31 10:42:58', '2025-08-31 10:39:46', '2025-08-31 10:42:58'),
	(3, 'Bahan Baku Produksi', '2025-09-10 20:23:27', '2025-09-10 20:23:21', '2025-09-10 20:23:27'),
	(4, 'Bahan Produksi Aja', '2025-09-25 13:11:21', '2025-09-25 13:11:05', '2025-09-25 13:11:21'),
	(5, 'Bahan Produksi', NULL, '2025-09-25 13:15:01', '2025-09-25 13:15:33'),
	(6, 'Bahan Baku Oplosan', '2025-09-25 13:15:39', '2025-09-25 13:15:07', '2025-09-25 13:15:39');

-- Dumping structure for table kaffah.menu_akses
CREATE TABLE IF NOT EXISTS `menu_akses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` varchar(50) DEFAULT NULL,
  `menu_group_id` int(11) DEFAULT NULL,
  `allowed_ip` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_ip`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.menu_akses: ~1 rows (approximately)
DELETE FROM `menu_akses`;
INSERT INTO `menu_akses` (`id`, `userid`, `menu_group_id`, `allowed_ip`, `created_at`, `updated_at`) VALUES
	(1, 'arham', 1, '["*"]', '2023-01-28 14:05:50', '2023-01-28 14:10:35');

-- Dumping structure for table kaffah.menu_group
CREATE TABLE IF NOT EXISTS `menu_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.menu_group: ~1 rows (approximately)
DELETE FROM `menu_group`;
INSERT INTO `menu_group` (`id`, `nama`, `created_at`, `updated_at`) VALUES
	(1, 'Superadmin', '2023-01-28 14:05:22', '2023-01-28 14:05:24');

-- Dumping structure for table kaffah.menu_group_akses
CREATE TABLE IF NOT EXISTS `menu_group_akses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` varchar(50) DEFAULT NULL,
  `menu_id` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.menu_group_akses: ~1 rows (approximately)
DELETE FROM `menu_group_akses`;
INSERT INTO `menu_group_akses` (`id`, `group_id`, `menu_id`, `created_at`, `updated_at`) VALUES
	(1, '1', '1', '2023-01-28 14:05:35', '2023-01-28 14:05:36');

-- Dumping structure for table kaffah.menu_master
CREATE TABLE IF NOT EXISTS `menu_master` (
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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.menu_master: ~19 rows (approximately)
DELETE FROM `menu_master`;
INSERT INTO `menu_master` (`id`, `no_urut`, `id_header`, `modul`, `nama_menu`, `type_menu`, `icon`, `route_name`, `class`, `controller`, `url`, `created_at`, `updated_at`) VALUES
	(1, 1, NULL, 'Dashboard', 'Dashboard', 'header', 'fas fa-tachometer-alt', 'dashboard', 'nav-item', 'HomeController@index', '/', '2023-01-28 07:04:48', '2023-02-05 18:27:04'),
	(2, 9, NULL, NULL, 'SYSTEM', 'header', NULL, NULL, 'nav-section', NULL, NULL, '2023-01-29 02:14:31', '2025-09-10 13:34:46'),
	(3, 10, NULL, 'Users', 'Users', 'header', 'fas fa-users', 'system.users', 'nav-item', 'SystemController@viewUsers', 'users', '2023-01-29 02:21:17', '2025-09-10 13:34:48'),
	(4, 11, NULL, 'Menu', 'Master Menu', 'header', 'fas fa-bars', NULL, 'nav-item', NULL, NULL, '2023-02-02 02:39:31', '2025-09-10 13:34:50'),
	(5, 1, '4', 'Menu', 'Data Menu', 'child', 'far fa-circle', 'system.menu', 'nav-item', 'SystemController@viewMenu', 'menu', '2023-02-02 02:49:45', '2025-09-25 09:03:00'),
	(7, 2, '4', 'Menu', 'User Akses', 'child', 'far fa-circle', 'menu.akses-user', 'nav-item', 'SystemController@viewMenu', 'system/akses-user', '2023-02-05 18:31:33', '2025-09-25 09:03:01'),
	(8, 2, NULL, NULL, 'MASTER', 'header', NULL, NULL, 'nav-section', NULL, NULL, '2023-02-05 18:42:14', '2025-08-30 13:00:35'),
	(10, 3, NULL, 'Produk', 'Produk', 'header', 'fas fa-box', NULL, 'nav-item', NULL, NULL, '2025-08-30 13:22:20', '2025-08-31 01:08:21'),
	(11, 2, '10', 'Produk', 'Kategori Produk', 'child', 'far fa-circle', 'produk.kategori', 'nav-item', 'ProdukController@viewKategori', 'produk/kategori', '2025-08-30 13:23:24', '2025-09-25 09:02:56'),
	(12, 3, '10', 'Produk', 'Satuan Produk', 'child', 'far fa-circle', 'produk.satuan', 'nav-item', 'ProdukController@viewSatuanProduk', 'produk/satuan', '2025-08-31 01:07:22', '2025-09-25 09:02:57'),
	(13, 1, '10', 'Produk', 'Brand Produk', 'child', 'far fa-circle', 'produk.brand', 'nav-item', 'ProdukController@viewBrand', 'produk/brand', '2025-08-31 11:20:54', '2025-09-25 09:02:47'),
	(15, 4, NULL, 'Supplier', 'Supplier', 'header', 'fas fa-truck-moving', 'supplier.view', 'nav-item', 'SupplierController@viewMaster', 'supplier', '2025-09-10 13:37:11', '2025-09-24 14:10:47'),
	(16, 4, '10', 'Produk', 'Data Produk', 'child', 'far fa-circle', 'produk.master', 'nav-item', 'ProdukController@viewMasterProduk', 'produk/data', '2025-09-10 13:38:35', '2025-11-02 12:54:04'),
	(17, 5, NULL, 'Customer', 'Customer', 'header', 'fas fa-user-tag', NULL, 'nav-item', 'CustomerController@viewMaster', 'customer', '2025-09-10 13:40:49', NULL),
	(18, 6, NULL, 'Gudang', 'Gudang', 'header', 'fas fa-warehouse', NULL, 'nav-item', 'WarehouseController@viewMaster', 'warehouse', '2025-09-10 13:42:51', NULL),
	(19, 7, NULL, NULL, 'TRANSAKSI', 'header', NULL, NULL, 'nav-section', NULL, NULL, '2025-11-03 09:39:26', '2025-11-03 09:39:32'),
	(20, 8, NULL, 'Pesanan', 'Pesanan', 'header', 'fas fa-cash-register', NULL, 'nav-item', NULL, NULL, '2025-11-03 09:41:18', '2025-11-04 02:48:44'),
	(21, 1, '20', 'Pesanan', 'Data Pesanan', 'child', 'fas fa-circle', 'order.data', 'nav-item', 'OrderController@viewData', 'order/data', '2025-11-03 09:42:07', '2025-11-04 02:48:41'),
	(22, 2, '20', 'Pesanan', 'Input Pesanan', 'child', 'fas fa-circle', 'order.add', 'nav-item', 'OrderController@viewAdd', 'order/add', '2025-11-03 09:43:55', '2025-11-04 02:48:43');

-- Dumping structure for table kaffah.produk
CREATE TABLE IF NOT EXISTS `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_produk` varchar(255) NOT NULL DEFAULT '0',
  `nama_produk` varchar(255) NOT NULL DEFAULT '0',
  `kategori_id` varchar(50) NOT NULL DEFAULT '0',
  `brand_id` varchar(50) NOT NULL DEFAULT '0',
  `satuan_id` varchar(50) NOT NULL DEFAULT '0',
  `deskripsi` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_by` varchar(50) NOT NULL DEFAULT '0',
  `deleted_by` varchar(50) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.produk: ~13 rows (approximately)
DELETE FROM `produk`;
INSERT INTO `produk` (`id`, `kode_produk`, `nama_produk`, `kategori_id`, `brand_id`, `satuan_id`, `deskripsi`, `status`, `created_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'SEMEN001', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 12:30:33', '2025-11-02 02:33:18', '2025-11-02 02:33:18'),
	(2, 'PROD-001', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 19:31:52', '2025-11-02 02:33:22', '2025-11-02 02:33:22'),
	(3, 'PROD-001', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 19:32:13', '2025-11-02 02:33:27', '2025-11-02 02:33:27'),
	(4, '1231231', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 19:32:37', '2025-11-02 02:35:17', '2025-11-02 02:35:17'),
	(5, 'asdasdasd', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 19:33:31', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(6, '2424242424', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 19:35:25', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(7, 'dsfsdfwt', '0', '0', '0', '0', NULL, 0, '0', '1', '2025-09-14 19:36:12', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(8, '5454545', 'semen', '1', '4', '1', 'oke sip', 1, '1', '1', '2025-09-14 21:04:22', '2025-11-02 02:35:35', '2025-11-02 02:35:35'),
	(9, '5345353', 'gfdgfdgdgdfg', '1', '4', '1', 'dgdfgdfg', 1, '1', '1', '2025-09-14 21:10:10', '2025-11-02 02:35:39', '2025-11-02 02:35:39'),
	(10, 'dadasdasd', 'adasdasd', '1', '4', '1', 'asdasdasd', 1, '1', '1', '2025-09-14 21:13:49', '2025-11-02 02:35:45', '2025-11-02 02:35:45'),
	(11, 'dadasdasd', 'adasdasd', '1', '4', '1', 'asdasdasd', 1, '1', '1', '2025-09-14 21:13:59', '2025-11-02 02:35:50', '2025-11-02 02:35:50'),
	(12, 'PROD-11', 'Kemeja', '1', '4', '1', 'Produk dari sharp untuk membuat sparepart baru', 1, '1', '0', '2025-11-01 11:29:53', '2025-11-02 20:07:56', NULL),
	(13, 'PROD-002', '0', '0', '0', '0', NULL, 0, '0', '0', '2025-11-02 07:28:38', '2025-11-02 20:03:12', '2025-11-02 07:29:48');

-- Dumping structure for table kaffah.produk_varian
CREATE TABLE IF NOT EXISTS `produk_varian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produk_id` varchar(50) NOT NULL DEFAULT '0',
  `kode_varian` varchar(255) NOT NULL DEFAULT '0',
  `attribute_varian` varchar(255) NOT NULL DEFAULT '0',
  `barcode` varchar(255) NOT NULL DEFAULT '0',
  `harga` int(11) NOT NULL DEFAULT 0,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimal` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `deleted_by` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.produk_varian: ~18 rows (approximately)
DELETE FROM `produk_varian`;
INSERT INTO `produk_varian` (`id`, `produk_id`, `kode_varian`, `attribute_varian`, `barcode`, `harga`, `stok`, `stok_minimal`, `status`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, '1', 'SEMENSACHET-001', 'KRESEK', '01364654168', 0, 0, 0, 1, 0, '2025-09-14 12:30:33', '2025-09-14 12:30:33', NULL),
	(2, '1', 'SEMENSACHET-002', 'GALON', '1848749879', 0, 0, 0, 1, 0, '2025-09-14 12:31:00', '2025-09-14 12:31:00', NULL),
	(3, '1', 'SEMENSACHET-003', 'GELAS', '1564984189', 0, 0, 0, 1, 0, '2025-09-14 12:32:06', '2025-09-14 12:32:06', NULL),
	(4, '1', 'SEMENSACHET-004', 'SAK', '15646849689', 0, 0, 0, 1, 0, '2025-09-14 12:33:02', '2025-09-14 12:33:02', NULL),
	(5, '2', 'PROD-001-SACHET', 'SACHET', '1658498498', 0, 0, 0, 1, 0, '2025-09-14 19:31:52', '2025-09-14 19:31:52', NULL),
	(6, '3', 'PROD-001-SACHET', 'SACHET', '1658498498', 0, 0, 0, 1, 0, '2025-09-14 19:32:13', '2025-09-14 19:32:13', NULL),
	(7, '4', '12343423424', 'dsfsdfsf', 'sfsf2342424', 0, 0, 0, 1, 1, '2025-09-14 19:32:37', '2025-11-02 02:35:17', '2025-11-02 02:35:17'),
	(8, '5', 'adasdad', 'nkjnkjn', 'nkjnk', 0, 0, 0, 1, 1, '2025-09-14 19:33:31', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(9, '5', 'adasdad', 'nkjnkjn', 'nkjnk', 0, 0, 0, 1, 1, '2025-09-14 19:33:56', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(10, '5', 'adasdad', 'nkjnkjn', 'nkjnk', 0, 0, 0, 1, 1, '2025-09-14 19:33:59', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(11, '6', '24234234', '242424', '234234234', 0, 0, 0, 1, 1, '2025-09-14 19:35:25', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(12, '6', 'sdfsfsdfqpkpo', 'kpokpok', 'kpok', 0, 0, 0, 1, 1, '2025-09-14 19:35:30', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(13, '6', 'lmfsdfkjlk', 'kjpoikpok', 'kpokpok', 0, 0, 0, 1, 1, '2025-09-14 19:35:36', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(14, '7', 'dadqwrej', 'kpokpok', 'kpokok', 0, 0, 0, 1, 1, '2025-09-14 19:36:12', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(15, '7', 'kdfidfj', 'joijoij', 'joijioj', 0, 0, 0, 1, 1, '2025-09-14 19:36:16', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(16, '7', 'sdfkjsodifj', 'mpjoij', 'moij', 0, 0, 0, 1, 1, '2025-09-14 19:36:20', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(17, '12', 'Ukuran', '10\'', '1698748641654', 0, 0, 0, 1, 0, '2025-11-01 11:29:53', '2025-11-01 11:29:53', NULL),
	(18, '13', 'PROD-TCL-001', 'AC Portable', '18964531354445221', 0, 0, 0, 1, 1, '2025-11-02 07:28:38', '2025-11-02 07:29:48', '2025-11-02 07:29:48');

-- Dumping structure for table kaffah.satuan_produk
CREATE TABLE IF NOT EXISTS `satuan_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `satuan` varchar(255) NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.satuan_produk: ~8 rows (approximately)
DELETE FROM `satuan_produk`;
INSERT INTO `satuan_produk` (`id`, `satuan`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Persegi', NULL, '2025-08-31 11:13:51', '2025-09-10 20:28:42'),
	(2, 'Gram', '2025-08-31 11:14:02', '2025-08-31 11:13:57', '2025-08-31 11:14:02'),
	(3, 'Persegi', '2025-09-10 20:28:36', '2025-09-10 20:28:28', '2025-09-10 20:28:36'),
	(4, 'Kg', '2025-09-25 13:31:07', '2025-09-25 13:25:41', '2025-09-25 13:31:07'),
	(5, 'CMC', '2025-09-25 13:31:37', '2025-09-25 13:31:17', '2025-09-25 13:31:37'),
	(6, 'adasdads', '2025-09-25 13:32:02', '2025-09-25 13:31:42', '2025-09-25 13:32:02'),
	(7, 'adasdasd', '2025-09-25 13:32:09', '2025-09-25 13:31:51', '2025-09-25 13:32:09'),
	(8, 'sdfsdfrete', '2025-09-25 13:32:15', '2025-09-25 13:31:55', '2025-09-25 13:32:15');

-- Dumping structure for table kaffah.supplier
CREATE TABLE IF NOT EXISTS `supplier` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(255) DEFAULT NULL,
  `pic` varchar(255) DEFAULT NULL,
  `no_hp` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(50) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kaffah.supplier: ~0 rows (approximately)
DELETE FROM `supplier`;

-- Dumping structure for table kaffah.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(45) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_UNIQUE` (`user`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table kaffah.users: ~1 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `user`, `nama`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'arham', 'Mufarrihin Arham', 'farri.arham@gmail.com', '$2y$10$SkIxvRc5gQi250zb2FpuzOJ99L2E0yDfXc/KVHSxTPnYH.NtxrvAm', NULL, '2023-01-30 08:09:24', '2023-01-30 08:10:28');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
