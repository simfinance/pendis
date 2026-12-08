-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.27-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.7.0.6850
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for warehouse
CREATE DATABASE IF NOT EXISTS `warehouse` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;
USE `warehouse`;

-- Dumping structure for table warehouse.brand_produk
CREATE TABLE IF NOT EXISTS `brand_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `brand` varchar(255) NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.brand_produk: ~8 rows (approximately)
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

-- Dumping structure for table warehouse.history_harga
CREATE TABLE IF NOT EXISTS `history_harga` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produk_varian_id` varchar(50) DEFAULT NULL,
  `harga` decimal(20,6) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.history_harga: ~0 rows (approximately)
DELETE FROM `history_harga`;

-- Dumping structure for table warehouse.kategori_produk
CREATE TABLE IF NOT EXISTS `kategori_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(255) NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.kategori_produk: ~5 rows (approximately)
DELETE FROM `kategori_produk`;
INSERT INTO `kategori_produk` (`id`, `kategori`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Sparepart', NULL, '2025-08-31 10:36:07', '2025-08-31 10:42:19'),
	(2, 'Semen', '2025-08-31 10:42:58', '2025-08-31 10:39:46', '2025-08-31 10:42:58'),
	(3, 'Bahan Baku Produksi', '2025-09-10 20:23:27', '2025-09-10 20:23:21', '2025-09-10 20:23:27'),
	(4, 'Bahan Produksi Aja', '2025-09-25 13:11:21', '2025-09-25 13:11:05', '2025-09-25 13:11:21'),
	(5, 'Bahan Produksi', NULL, '2025-09-25 13:15:01', '2025-09-25 13:15:33'),
	(6, 'Bahan Baku Oplosan', '2025-09-25 13:15:39', '2025-09-25 13:15:07', '2025-09-25 13:15:39');

-- Dumping structure for table warehouse.menu_akses
CREATE TABLE IF NOT EXISTS `menu_akses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` varchar(50) DEFAULT NULL,
  `menu_group_id` int(11) DEFAULT NULL,
  `allowed_ip` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_ip`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.menu_akses: ~1 rows (approximately)
DELETE FROM `menu_akses`;
INSERT INTO `menu_akses` (`id`, `userid`, `menu_group_id`, `allowed_ip`, `created_at`, `updated_at`) VALUES
	(1, 'arham', 1, '["*"]', '2023-01-28 14:05:50', '2023-01-28 14:10:35');

-- Dumping structure for table warehouse.menu_group
CREATE TABLE IF NOT EXISTS `menu_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.menu_group: ~0 rows (approximately)
DELETE FROM `menu_group`;
INSERT INTO `menu_group` (`id`, `nama`, `created_at`, `updated_at`) VALUES
	(1, 'Superadmin', '2023-01-28 14:05:22', '2023-01-28 14:05:24');

-- Dumping structure for table warehouse.menu_group_akses
CREATE TABLE IF NOT EXISTS `menu_group_akses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` varchar(50) DEFAULT NULL,
  `menu_id` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.menu_group_akses: ~0 rows (approximately)
DELETE FROM `menu_group_akses`;
INSERT INTO `menu_group_akses` (`id`, `group_id`, `menu_id`, `created_at`, `updated_at`) VALUES
	(1, '1', '1', '2023-01-28 14:05:35', '2023-01-28 14:05:36');

-- Dumping structure for table warehouse.menu_master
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.menu_master: ~15 rows (approximately)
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
	(18, 6, NULL, 'Gudang', 'Gudang', 'header', 'fas fa-warehouse', NULL, 'nav-item', 'WarehouseController@viewMaster', 'warehouse', '2025-09-10 13:42:51', NULL);

-- Dumping structure for table warehouse.produk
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.produk: ~13 rows (approximately)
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

-- Dumping structure for table warehouse.produk_varian
CREATE TABLE IF NOT EXISTS `produk_varian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produk_id` varchar(50) NOT NULL DEFAULT '0',
  `kode_varian` varchar(255) NOT NULL DEFAULT '0',
  `attribute_varian` varchar(255) NOT NULL DEFAULT '0',
  `barcode` varchar(255) NOT NULL DEFAULT '0',
  `harga` int(11) NOT NULL DEFAULT 0,
  `stok` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `deleted_by` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.produk_varian: ~18 rows (approximately)
DELETE FROM `produk_varian`;
INSERT INTO `produk_varian` (`id`, `produk_id`, `kode_varian`, `attribute_varian`, `barcode`, `harga`, `stok`, `status`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, '1', 'SEMENSACHET-001', 'KRESEK', '01364654168', 0, 0, 1, 0, '2025-09-14 12:30:33', '2025-09-14 12:30:33', NULL),
	(2, '1', 'SEMENSACHET-002', 'GALON', '1848749879', 0, 0, 1, 0, '2025-09-14 12:31:00', '2025-09-14 12:31:00', NULL),
	(3, '1', 'SEMENSACHET-003', 'GELAS', '1564984189', 0, 0, 1, 0, '2025-09-14 12:32:06', '2025-09-14 12:32:06', NULL),
	(4, '1', 'SEMENSACHET-004', 'SAK', '15646849689', 0, 0, 1, 0, '2025-09-14 12:33:02', '2025-09-14 12:33:02', NULL),
	(5, '2', 'PROD-001-SACHET', 'SACHET', '1658498498', 0, 0, 1, 0, '2025-09-14 19:31:52', '2025-09-14 19:31:52', NULL),
	(6, '3', 'PROD-001-SACHET', 'SACHET', '1658498498', 0, 0, 1, 0, '2025-09-14 19:32:13', '2025-09-14 19:32:13', NULL),
	(7, '4', '12343423424', 'dsfsdfsf', 'sfsf2342424', 0, 0, 1, 1, '2025-09-14 19:32:37', '2025-11-02 02:35:17', '2025-11-02 02:35:17'),
	(8, '5', 'adasdad', 'nkjnkjn', 'nkjnk', 0, 0, 1, 1, '2025-09-14 19:33:31', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(9, '5', 'adasdad', 'nkjnkjn', 'nkjnk', 0, 0, 1, 1, '2025-09-14 19:33:56', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(10, '5', 'adasdad', 'nkjnkjn', 'nkjnk', 0, 0, 1, 1, '2025-09-14 19:33:59', '2025-11-02 02:35:26', '2025-11-02 02:35:26'),
	(11, '6', '24234234', '242424', '234234234', 0, 0, 1, 1, '2025-09-14 19:35:25', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(12, '6', 'sdfsfsdfqpkpo', 'kpokpok', 'kpok', 0, 0, 1, 1, '2025-09-14 19:35:30', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(13, '6', 'lmfsdfkjlk', 'kjpoikpok', 'kpokpok', 0, 0, 1, 1, '2025-09-14 19:35:36', '2025-11-02 02:35:29', '2025-11-02 02:35:29'),
	(14, '7', 'dadqwrej', 'kpokpok', 'kpokok', 0, 0, 1, 1, '2025-09-14 19:36:12', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(15, '7', 'kdfidfj', 'joijoij', 'joijioj', 0, 0, 1, 1, '2025-09-14 19:36:16', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(16, '7', 'sdfkjsodifj', 'mpjoij', 'moij', 0, 0, 1, 1, '2025-09-14 19:36:20', '2025-11-02 02:35:32', '2025-11-02 02:35:32'),
	(17, '12', 'Ukuran', '10\'', '1698748641654', 0, 0, 1, 0, '2025-11-01 11:29:53', '2025-11-01 11:29:53', NULL),
	(18, '13', 'PROD-TCL-001', 'AC Portable', '18964531354445221', 0, 0, 1, 1, '2025-11-02 07:28:38', '2025-11-02 07:29:48', '2025-11-02 07:29:48');

-- Dumping structure for table warehouse.satuan_produk
CREATE TABLE IF NOT EXISTS `satuan_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `satuan` varchar(255) NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table warehouse.satuan_produk: ~8 rows (approximately)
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

-- Dumping structure for table warehouse.users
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

-- Dumping data for table warehouse.users: ~0 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `user`, `nama`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'arham', 'Mufarrihin Arham', 'farri.arham@gmail.com', '$2y$10$SkIxvRc5gQi250zb2FpuzOJ99L2E0yDfXc/KVHSxTPnYH.NtxrvAm', NULL, '2023-01-30 08:09:24', '2023-01-30 08:10:28');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
