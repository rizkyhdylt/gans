-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 05:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `diagnosa_kakao_gans`
--

-- --------------------------------------------------------

--
-- Table structure for table `dataset_gans`
--

CREATE TABLE `dataset_gans` (
  `id_data` int(11) NOT NULL,
  `nama_file_asli` varchar(255) DEFAULT NULL,
  `nama_file_hasil` varchar(255) DEFAULT NULL,
  `id_penyakit` int(11) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diagnosa_gambar`
--

CREATE TABLE `diagnosa_gambar` (
  `id_diagnosa` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `hasil_prediksi` varchar(100) DEFAULT NULL,
  `akurasi` decimal(5,2) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diagnosa_gambar`
--

INSERT INTO `diagnosa_gambar` (`id_diagnosa`, `id_user`, `nama_file`, `hasil_prediksi`, `akurasi`, `tanggal`) VALUES
(1, 3, 'diagnosa_1761811126_69031ab61ba2e.jpg', 'Pod Borer', 41.85, '2025-10-30 07:59:11'),
(2, 3, 'diagnosa_1761811178_69031aea06267.jpg', 'Pod Borer', 41.85, '2025-10-30 07:59:49'),
(3, 3, 'diagnosa_1761811218_69031b129c5c0.jpg', 'Pod Borer', 41.85, '2025-10-30 08:00:29'),
(4, 4, 'diagnosa_1761811808_69031d603eec8.jpg', 'Monilia', 44.99, '2025-10-30 08:10:21'),
(5, 4, 'diagnosa_1761811967_69031dff5161b.jpg', 'Monilia', 35.65, '2025-10-30 08:12:57'),
(6, 4, 'diagnosa_1761812124_69031e9cc66a7.jpg', 'Monilia', 35.65, '2025-10-30 08:15:35'),
(7, 4, 'diagnosa_1761812148_69031eb432681.jpg', 'Monilia', 35.65, '2025-10-30 08:15:58'),
(8, 4, 'diagnosa_1761812236_69031f0c0ce60.jpg', 'Monilia', 35.65, '2025-10-30 08:17:26'),
(9, 4, 'diagnosa_1761812310_69031f569c842.jpg', 'Monilia POD', 35.65, '2025-10-30 08:18:42'),
(10, 4, 'diagnosa_1761812377_69031f993c82d.jpg', 'Pod Borer', 41.85, '2025-10-30 08:19:48'),
(11, 3, 'diagnosa_1761813535_6903241f1b2a1.jpg', 'Pod Borer', 41.85, '2025-10-30 08:39:08'),
(12, 3, 'diagnosa_1761814479_690327cf14b07.jpeg', 'Monilia', 39.83, '2025-10-30 08:54:53'),
(13, 3, 'diagnosa_1761885478_69043d26293a2.jpg', 'Pod Borer', 41.85, '2025-10-31 04:38:34'),
(14, 3, 'diagnosa_1761885911_69043ed76dd5d.jpg', 'Monilia', 46.51, '2025-10-31 04:45:26'),
(15, 3, 'diagnosa_1761893738_69045d6a333af.jpg', 'Pod Borer', 41.85, '2025-10-31 06:55:51'),
(16, 3, 'diagnosa_1761893774_69045d8ea14b9.jpg', 'Pod Borer', 41.85, '2025-10-31 06:56:26'),
(17, 3, 'diagnosa_1761893887_69045dff103b8.jpg', 'Black Pod Rot', 31.58, '2025-10-31 06:58:19'),
(18, 3, 'diagnosa_1761893960_69045e48d948f.jpg', 'Monilia', 35.65, '2025-10-31 06:59:32'),
(19, 3, 'diagnosa_1761894884_690461e47a170.jpg', 'Sehat', 33.30, '2025-10-31 07:14:59'),
(20, 3, 'diagnosa_1761894970_6904623a4412e.jpg', 'Black Pod Rot', 38.58, '2025-10-31 07:16:23'),
(21, 3, 'diagnosa_1762069837_69070d4dd08fd.jpg', 'Pod Borer', 41.85, '2025-11-02 07:51:17'),
(22, 3, 'diagnosa_1762069913_69070d99af922.jpg', 'Pod Borer', 47.54, '2025-11-02 07:52:05'),
(23, 3, 'diagnosa_1762069988_69070de4c1f78.jpg', 'Monilia', 47.54, '2025-11-02 07:53:19'),
(24, 3, 'diagnosa_1762070022_69070e066109b.jpg', 'Black Pod Rot', 37.66, '2025-11-02 07:53:53'),
(25, 3, 'diagnosa_1763822448_6921cb70a99c0.png', 'Sehat', 33.47, '2025-11-22 14:41:33'),
(26, 3, 'diagnosa_1763822563_6921cbe3a1bca.jpg', 'Sehat', 52.89, '2025-11-22 14:43:06'),
(27, 3, 'diagnosa_1763822608_6921cc106c4c7.png', 'Bukan Kakao', 100.00, '2025-11-22 14:43:46'),
(28, 3, 'diagnosa_1763822687_6921cc5f2832c.jpg', 'Pod Borer', 94.14, '2025-11-22 14:45:10'),
(29, 3, 'diagnosa_1763822752_6921cca0c9097.jpg', 'Bukan Kakao', 56.83, '2025-11-22 14:46:16'),
(30, 3, 'diagnosa_1763822791_6921ccc7dfc02.jpg', 'Bukan Kakao', 94.18, '2025-11-22 14:46:55'),
(31, 3, 'diagnosa_1763822892_6921cd2cb2f63.jpg', 'Pod Borer', 83.71, '2025-11-22 14:48:36'),
(32, 3, 'diagnosa_1763822952_6921cd685789d.jpg', 'Pod Borer', 87.01, '2025-11-22 14:49:35'),
(33, 3, 'diagnosa_1763823020_6921cdac68a50.jpg', 'Monilia', 80.11, '2025-11-22 14:50:43'),
(34, 3, 'diagnosa_1763823157_6921ce356de6a.png', 'Sehat', 58.17, '2025-11-22 14:53:02'),
(35, 3, 'diagnosa_1763823296_6921cec0dc0c2.jpeg', 'Pod Borer', 92.92, '2025-11-22 14:55:18'),
(36, 3, 'diagnosa_1764069435_6925903bd4d4b.jpeg', 'Pod Borer', 92.92, '2025-11-25 11:18:07'),
(37, 3, 'diagnosa_1764230707_69280633a726d.jpg', 'Sehat', 84.43, '2025-11-27 08:05:54'),
(38, 3, 'diagnosa_1764230774_69280676eeca2.jpg', 'Black Pod Rot', 79.37, '2025-11-27 08:06:32'),
(39, 3, 'diagnosa_1764309611_69293a6b28a57.png', 'Pod Borer', 85.41, '2025-11-28 06:01:01'),
(40, 3, 'diagnosa_1764310028_69293c0c7c836.png', 'Pod Borer', 56.31, '2025-11-28 06:07:27'),
(41, 3, 'diagnosa_1764310372_69293d6401c8b.png', 'Pod Borer', 61.84, '2025-11-28 06:13:15'),
(42, 3, 'diagnosa_1764310743_69293ed7ab69a.png', 'Pod Borer', 72.85, '2025-11-28 06:19:30'),
(43, 3, 'diagnosa_1764310839_69293f378e096.jpg', 'Sehat', 58.74, '2025-11-28 06:21:00'),
(44, 3, 'diagnosa_1764310905_69293f7970656.jpg', 'Sehat', 99.50, '2025-11-28 06:22:04'),
(45, 3, 'diagnosa_1764311177_692940896f1af.png', 'Monilia', 55.85, '2025-11-28 06:26:43'),
(46, 3, 'diagnosa_1764311284_692940f4a7032.png', 'Bukan Kakao', 48.84, '2025-11-28 06:28:26'),
(47, 3, 'diagnosa_1764311326_6929411e3b0cf.png', 'Bukan Kakao', 93.94, '2025-11-28 06:29:01'),
(48, 3, 'diagnosa_1764311451_6929419ba2c62.png', 'Sehat', 63.65, '2025-11-28 06:31:06'),
(49, 3, 'diagnosa_1764311522_692941e2ae243.png', 'Bukan Kakao', 43.83, '2025-11-28 06:32:22'),
(50, 3, 'diagnosa_1764311760_692942d019898.png', 'Monilia', 43.54, '2025-11-28 06:36:23'),
(51, 3, 'diagnosa_1764312156_6929445c689e5.png', 'Pod Borer', 85.69, '2025-11-28 06:42:57'),
(52, 3, 'diagnosa_1764312374_69294536d8b8f.png', 'Pod Borer', 86.73, '2025-11-28 06:46:37'),
(53, 3, 'diagnosa_1764312550_692945e6905c9.png', 'Pod Borer', 50.28, '2025-11-28 06:49:29'),
(54, 3, 'diagnosa_1764312652_6929464c4cd07.png', 'Monilia', 76.76, '2025-11-28 06:51:12'),
(55, 3, 'diagnosa_1764312743_692946a76c9db.png', 'Pod Borer', 95.72, '2025-11-28 06:52:42'),
(56, 3, 'diagnosa_1764312910_6929474edf8d4.png', 'Sehat', 75.25, '2025-11-28 06:55:30'),
(57, 3, 'diagnosa_1764313149_6929483d529da.png', 'Sehat', 53.53, '2025-11-28 06:59:31'),
(58, 3, 'diagnosa_1764313256_692948a821272.png', 'Pod Borer', 50.49, '2025-11-28 07:01:16'),
(59, 3, 'diagnosa_1764313347_69294903f2ff7.jpg', 'Sehat', 85.74, '2025-11-28 07:02:46'),
(60, 3, 'diagnosa_1764313416_69294948869a0.jpg', 'Sehat', 82.36, '2025-11-28 07:03:54'),
(61, 3, 'diagnosa_1764313742_69294a8edde9f.jpg', 'Black Pod Rot', 69.78, '2025-11-28 07:09:17'),
(62, 3, 'diagnosa_1764315115_69294feb4a810.png', 'Monilia', 49.35, '2025-11-28 07:32:18'),
(63, 3, 'diagnosa_1764315247_6929506f4dd1a.png', 'Pod Borer', 75.61, '2025-11-28 07:34:25'),
(64, 3, 'diagnosa_1764315368_692950e8e76ab.jpg', 'Black Pod Rot', 80.07, '2025-11-28 07:36:28'),
(65, 3, 'diagnosa_1764338803_6929ac73b4141.png', 'Bukan Kakao', 74.06, '2025-11-28 14:07:08'),
(66, 3, 'diagnosa_1764339063_6929ad778f31a.png', 'Monilia', 31.13, '2025-11-28 14:11:23'),
(67, 3, 'diagnosa_1764339135_6929adbfe7a00.png', 'Bukan Kakao', 100.00, '2025-11-28 14:12:31'),
(68, 3, 'diagnosa_1764340615_6929b387bf14d.jpg', 'Black Pod Rot', 37.24, '2025-11-28 14:37:18'),
(69, 3, 'diagnosa_1764340723_6929b3f309035.jpeg', 'Bukan Kakao', 98.11, '2025-11-28 14:39:02'),
(70, 3, 'diagnosa_1764340769_6929b4213ee50.jpg', 'Bukan Kakao', 92.64, '2025-11-28 14:39:48'),
(71, 5, 'diagnosa_1764378234_692a467ad6015.jpg', 'Bukan Kakao', 94.18, '2025-11-29 01:04:44'),
(72, 3, 'diagnosa_1764585129_692d6ea996d6c.jpg', 'Bukan Kakao', 96.71, '2025-12-01 10:32:35'),
(73, 5, 'diagnosa_1764634187_692e2e4b259f2.png', 'Monilia', 43.54, '2025-12-02 00:10:15'),
(74, 5, 'diagnosa_1764640814_692e482e4d4fc.jpg', 'Bukan Kakao', 96.71, '2025-12-02 02:01:08'),
(75, 5, 'diagnosa_1764641257_692e49e90e55c.jpg', 'Bukan Kakao', 95.44, '2025-12-02 02:08:01'),
(76, 5, 'diagnosa_1764641314_692e4a2220484.png', 'Monilia', 43.54, '2025-12-02 02:08:53'),
(77, 5, 'diagnosa_1764663407_692ea06f918ec.png', 'Pod Borer', 27.69, '2025-12-02 08:17:38'),
(78, 3, 'diagnosa_1764663556_692ea104d32e7.png', 'Bukan Kakao', 94.39, '2025-12-02 08:19:36'),
(79, 3, 'diagnosa_1764663713_692ea1a1bb229.png', 'Monilia', 45.70, '2025-12-02 08:22:19'),
(80, 3, 'diagnosa_1764663773_692ea1dd7cb8d.png', 'Monilia', 95.62, '2025-12-02 08:23:15'),
(81, 3, 'diagnosa_1764663914_692ea26a75537.png', 'Pod Borer', 49.91, '2025-12-02 08:25:34'),
(82, 3, 'diagnosa_1764664028_692ea2dc194a6.png', 'Bukan Kakao', 84.95, '2025-12-02 08:27:31'),
(83, 3, 'diagnosa_1764718475_692f778b6ccdd.png', 'Pod Borer', 89.63, '2025-12-02 23:35:25'),
(84, 3, 'diagnosa_1764719521_692f7ba16939b.png', 'Pod Borer', 39.92, '2025-12-02 23:52:25'),
(85, 3, 'diagnosa_1764719843_692f7ce3345eb.png', 'Monilia', 78.74, '2025-12-02 23:57:46'),
(86, 3, 'diagnosa_1764719913_692f7d29f25be.png', 'Bukan Kakao', 92.58, '2025-12-02 23:58:53'),
(87, 3, 'diagnosa_1764719994_692f7d7a84aab.png', 'Pod Borer', 53.18, '2025-12-03 00:00:13'),
(88, 3, 'diagnosa_1764720710_692f804665a15.png', 'Sehat', 41.79, '2025-12-03 00:12:10'),
(89, 3, 'diagnosa_1764720785_692f80912d94d.png', 'Black Pod Rot', 59.11, '2025-12-03 00:13:24'),
(90, 3, 'diagnosa_1769514460_6978a5dc80e5b.jpg', 'Bukan Kakao', 95.63, '2026-01-27 11:48:39'),
(91, 3, 'diagnosa_1769514538_6978a62a389fc.png', 'Pod Borer', 89.63, '2026-01-27 11:49:22'),
(92, 3, 'diagnosa_1769775722_697ca26a4d9b9.jpeg', 'Monilia', 74.49, '2026-01-30 12:22:56'),
(93, 3, 'diagnosa_1769775855_697ca2ef046fe.jpeg', 'Pod Borer', 68.14, '2026-01-30 12:24:34'),
(94, 3, 'diagnosa_1769775988_697ca37438722.jpeg', 'Sehat', 56.41, '2026-01-30 12:26:54'),
(95, 3, 'diagnosa_1769776207_697ca44f249aa.jpeg', 'Sehat', 51.55, '2026-01-30 12:30:28'),
(96, 3, 'diagnosa_1769776274_697ca49215e76.jpeg', 'Pod Borer', 80.96, '2026-01-30 12:31:35'),
(97, 3, 'diagnosa_1769776433_697ca5316c9b7.jpg', 'Pod Borer', 47.24, '2026-01-30 12:34:15'),
(98, 3, 'diagnosa_1769776486_697ca5662413a.jpg', 'Monilia', 53.64, '2026-01-30 12:35:09'),
(99, 3, 'diagnosa_1769776538_697ca59a543bf.jpeg', 'Pod Borer', 49.94, '2026-01-30 12:36:00'),
(100, 3, 'diagnosa_1769776928_697ca720c02ce.jpeg', 'Pod Borer', 90.10, '2026-01-30 12:42:32'),
(101, 3, 'diagnosa_1769860267_697decab5781b.jpeg', 'Pod Borer', 90.10, '2026-01-31 11:52:07');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id_penyakit` int(11) NOT NULL,
  `nama_penyakit` varchar(100) NOT NULL,
  `gejala` text DEFAULT NULL,
  `solusi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id_penyakit`, `nama_penyakit`, `gejala`, `solusi`, `gambar`) VALUES
(1, 'Pod Borer', 'Buah belang kuning hijau, terdapat lubang kecil akibat larva, biji hitam dan lengket.', 'Lakukan sanitasi kebun, panen rutin, gunakan perangkap feromon..', 'pod_borer.jpg'),
(2, 'Monilia', 'gejala awalnya seringkali tidak terlihat tetapi akan berkembang menjadi nekrosis cepat yang menghasilkan massa spora berwarna cokelat dan seperti tepung di permukaan buah kakao. \r\n', 'pemeliharaan tinggi pohon dan pembuangan polong yang terinfeksi dan metode kimia seperti nordox.', 'Monilia ..jpg'),
(3, 'Black Pod Rot', 'penyakit pada tanaman dewasa ditandai dengan bercak kecil pada buah yang cepat meluas hingga menutupi seluruh permukaan dan jaringan dalam buah. Biji kakao menjadi berkerut, berubah warna, dan buah akhirnya menghitam serta membusuk total hingga menjadi mumi.', 'Pangkas bagian terinfeksi, semprot fungisida tembaga, dan penggunaan bibi unggul ', 'black_pod_rot.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petani') DEFAULT 'petani',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Sistem', 'admin', '$2y$10$xIK22Fib4SuitUmSVN3oDO5MdeoETp4BfO8DGGPQFOIkk9zEZdDFO', 'admin', '2025-10-18 03:43:20'),
(2, 'Petani Kakao', 'petani', 'e10adc3949ba59abbe56e057f20f883e', 'petani', '2025-10-18 03:43:20'),
(3, 'santia isabela', 'santia', '$2y$10$xWGkH7hqyx5PbY27JBJEbOM7/8Os9DIklkBGroMmPeTyKM2JVwRR2', 'petani', '2025-10-19 11:35:23'),
(4, 'mingka amalia', 'mingka', '$2y$10$CufmYuioE3ipdrofXgkQJegyAONi5dLv9HjxohAFsARiuEWn29BOK', 'petani', '2025-10-30 08:04:05'),
(5, 'vialie', 'pia', '$2y$10$FjjBL/bi8X0HAq5fwwbVR.Dp4j1tuXV.WYwr5ko/zz6cyGLvZoSJi', 'petani', '2025-11-29 01:03:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dataset_gans`
--
ALTER TABLE `dataset_gans`
  ADD PRIMARY KEY (`id_data`),
  ADD KEY `id_penyakit` (`id_penyakit`);

--
-- Indexes for table `diagnosa_gambar`
--
ALTER TABLE `diagnosa_gambar`
  ADD PRIMARY KEY (`id_diagnosa`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id_penyakit`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dataset_gans`
--
ALTER TABLE `dataset_gans`
  MODIFY `id_data` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diagnosa_gambar`
--
ALTER TABLE `diagnosa_gambar`
  MODIFY `id_diagnosa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `penyakit`
--
ALTER TABLE `penyakit`
  MODIFY `id_penyakit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dataset_gans`
--
ALTER TABLE `dataset_gans`
  ADD CONSTRAINT `fk_dataset_penyakit` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diagnosa_gambar`
--
ALTER TABLE `diagnosa_gambar`
  ADD CONSTRAINT `fk_diagnosa_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
