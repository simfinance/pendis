-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 06, 2023 at 03:11 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `accounting`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu_akses`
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
-- Dumping data for table `menu_akses`
--

INSERT INTO `menu_akses` (`id`, `userid`, `menu_group_id`, `allowed_ip`, `created_at`, `updated_at`) VALUES
(1, 'arham', 1, '[\"*\"]', '2023-01-28 14:05:50', '2023-01-28 14:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `menu_group`
--

CREATE TABLE `menu_group` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `menu_group`
--

INSERT INTO `menu_group` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Superadmin', '2023-01-28 14:05:22', '2023-01-28 14:05:24');

-- --------------------------------------------------------

--
-- Table structure for table `menu_group_akses`
--

CREATE TABLE `menu_group_akses` (
  `id` int(11) NOT NULL,
  `group_id` varchar(50) DEFAULT NULL,
  `menu_id` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `menu_group_akses`
--

INSERT INTO `menu_group_akses` (`id`, `group_id`, `menu_id`, `created_at`, `updated_at`) VALUES
(1, '1', '1', '2023-01-28 14:05:35', '2023-01-28 14:05:36');

-- --------------------------------------------------------

--
-- Table structure for table `menu_master`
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
-- Dumping data for table `menu_master`
--

INSERT INTO `menu_master` (`id`, `no_urut`, `id_header`, `modul`, `nama_menu`, `type_menu`, `icon`, `route_name`, `class`, `controller`, `url`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Dashboard', 'Dashboard', 'header', 'fas fa-tachometer-alt', 'dashboard', 'nav-item', 'HomeController@index', '/', '2023-01-28 07:04:48', '2023-02-05 18:27:04'),
(2, 4, NULL, NULL, 'SYSTEM', 'header', NULL, NULL, 'nav-header', NULL, NULL, '2023-01-29 02:14:31', '2023-02-05 19:10:13'),
(3, 5, NULL, 'Users', 'Users', 'header', 'fas fa-users', 'system.users', 'nav-item', 'SystemController@viewUsers', 'users', '2023-01-29 02:21:17', '2023-02-05 19:10:13'),
(4, 6, NULL, 'Menu', 'Master Menu', 'header', 'fas fa-bars', NULL, 'nav-item', NULL, NULL, '2023-02-02 02:39:31', '2023-02-05 19:10:13'),
(5, 1, '4', 'Menu', 'Data Menu', 'child', 'fas fa-circle', 'system.menu', 'nav-item', 'SystemController@viewMenu', 'menu', '2023-02-02 02:49:45', '2023-02-02 03:59:46'),
(7, 2, '4', 'Menu', 'User Akses', 'child', 'fas fa-cirlce', 'menu.akses-user', 'nav-item', 'SystemController@viewMenu', 'system/akses-user', '2023-02-05 18:31:33', '2023-02-05 18:38:46'),
(8, 2, NULL, NULL, 'MASTER', 'header', NULL, NULL, 'nav-header', NULL, NULL, '2023-02-05 18:42:14', '2023-02-05 18:42:52'),
(9, 3, NULL, 'Bank', 'Data Bank', 'header', 'fas fa-landmark', 'bank.view', 'nav-item', 'BankController@view', 'bank', '2023-02-05 18:55:03', '2023-02-05 19:10:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(45) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user`, `nama`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'arham', 'Mufarrihin Arham', 'farri.arham@gmail.com', '$2y$10$SkIxvRc5gQi250zb2FpuzOJ99L2E0yDfXc/KVHSxTPnYH.NtxrvAm', NULL, '2023-01-30 08:09:24', '2023-01-30 08:10:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu_akses`
--
ALTER TABLE `menu_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_group`
--
ALTER TABLE `menu_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_group_akses`
--
ALTER TABLE `menu_group_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_master`
--
ALTER TABLE `menu_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_UNIQUE` (`user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu_akses`
--
ALTER TABLE `menu_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menu_group`
--
ALTER TABLE `menu_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menu_group_akses`
--
ALTER TABLE `menu_group_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menu_master`
--
ALTER TABLE `menu_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
