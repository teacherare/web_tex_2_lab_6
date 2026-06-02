-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: MySQL-8.4:3306
-- Generation Time: Jun 02, 2026 at 11:42 PM
-- Server version: 8.4.6
-- PHP Version: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `2-kitob-6-lab`
--

-- --------------------------------------------------------

--
-- Table structure for table `buyurtmalar`
--

CREATE TABLE `buyurtmalar` (
  `id` int NOT NULL,
  `id_tort` int NOT NULL,
  `buyurtmachi` varchar(100) NOT NULL,
  `soni` int NOT NULL,
  `manzil` varchar(200) NOT NULL,
  `tel` varchar(25) NOT NULL,
  `email` varchar(50) NOT NULL,
  `holat` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buyurtmalar`
--

INSERT INTO `buyurtmalar` (`id`, `id_tort`, `buyurtmachi`, `soni`, `manzil`, `tel`, `email`, `holat`) VALUES
(1, 4, 'Salimov Komil', 2, 'Samarqand Shahar Bobur ko&#039;chasi 57 - xonadon', '+998925124578', 'skomils@gmail.com', 0),
(2, 3, 'Karimova Sadoqat', 1, 'Samarqand sh. Bobur Mirzo 45', '+998942364574', 'ksadoaqatk@gmail.com', 1),
(3, 5, 'Sanjar', 1, 'Samarqand tumani, Aliq Qushchi 17', '+998941254736', 'sanjar4736@gmail.com', 3),
(4, 4, 'Latifjon', 1, 'Samarqand sh. M. Qashg&#039;ariy 81', '+998952314765', 'lms@gmail.com', 4),
(5, 1, 'Odiljon', 2, 'Samarqand sh. Universitet hiyoboni 17', '+998912354762', 'trted@gmail.com', 4),
(6, 2, 'Yo&#039;ldoshov G&#039;ulom', 1, 'Samarqand sh. Siyob ko&#039;chasi 45-uy', '+998941716565', 'gulyam@gmail.com', 1),
(7, 3, 'To&#039;ychiyev Samandar', 1, 'Samarqand sh. Jomiy 21', '+998900023625', 'stuychiyev@gmail.com', 4),
(8, 3, 'Karimjon', 1, 'Samarqand sh. Lutfiy ko&#039;chasi 109', '+998945263221', 'karimbenz@gmail.com', 4),
(9, 6, 'Turg&#039;un', 15, 'Samarqand Shahar Bobur ko&#039;chasi 42 - xonadon', '+998915316311', 'sadullayevturgun@gmail.com', 1),
(10, 12, 'Jamol', 15, 'Samarqand Shahar Bobur ko&#039;chasi 57 - xonadon', '99854236', 'researcher.are@gmail.com', 4),
(11, 3, 'Gulrux', 1, 'Samarqand shahar Namozgoh ko&#039;chasi 96', '+998948573343', 'aminagulrux8@gmail.com', 1),
(12, 5, 'Asilbek', 2, 'Samarqand shahar Namozgoh ko&#039;chasi 59', '+998930418054', 'asilbeksuyunov13@gmail.com', 1),
(13, 6, 'Akbar', 1, 'Qorasuv 116/67', '+998942364574', 'akbar.22.07.94@gmail.com', 0),
(14, 8, 'Oynisa', 1, 'Qorasuv, Bahodir Yalangto\'sh, Iftixor 116/67', '+998932616422', 'aoynisaa@gmail.com', 4);

-- --------------------------------------------------------

--
-- Table structure for table `savatcha`
--

CREATE TABLE `savatcha` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `tort_id` int NOT NULL,
  `soni` int DEFAULT '1',
  `vaqt` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `savatcha`
--

INSERT INTO `savatcha` (`id`, `user_id`, `tort_id`, `soni`, `vaqt`) VALUES
(6, 100, 3, 1, '2026-05-24 04:54:53'),
(7, 100, 1, 1, '2026-05-24 04:55:00'),
(8, 100, 5, 1, '2026-05-24 05:08:44'),
(9, 100, 6, 1, '2026-05-24 05:08:48'),
(10, 100, 2, 1, '2026-05-24 05:15:45'),
(11, 100, 8, 1, '2026-05-24 05:15:54'),
(12, 22, 5, 1, '2026-05-24 05:18:21'),
(13, 22, 6, 1, '2026-05-24 05:18:36'),
(14, 22, 2, 1, '2026-05-24 05:18:46'),
(15, 22, 3, 1, '2026-05-24 05:18:50'),
(16, 22, 4, 1, '2026-05-24 10:47:31'),
(17, 22, 7, 1, '2026-05-24 10:50:45'),
(18, 17, 1, 1, '2026-05-24 14:38:02'),
(19, 17, 3, 1, '2026-05-24 14:38:30'),
(20, 17, 7, 1, '2026-05-24 14:39:13'),
(21, 17, 8, 1, '2026-05-24 14:40:18'),
(22, 17, 5, 1, '2026-05-24 14:41:42'),
(23, 17, 4, 1, '2026-05-24 14:44:16'),
(24, 8, 1, 1, '2026-05-24 14:54:02'),
(25, 8, 5, 1, '2026-05-24 14:54:11'),
(26, 8, 6, 1, '2026-05-24 14:54:35'),
(57, 24, 4, 1, '2026-05-26 03:27:08'),
(58, 24, 2, 1, '2026-05-26 06:18:36'),
(59, 24, 3, 1, '2026-05-26 06:25:57'),
(60, 24, 1, 1, '2026-05-26 06:25:59'),
(61, 24, 7, 1, '2026-05-26 06:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `tortlar`
--

CREATE TABLE `tortlar` (
  `id` int NOT NULL,
  `turi` varchar(25) NOT NULL,
  `xususiyati` varchar(1000) NOT NULL,
  `narxi` float NOT NULL,
  `rasm` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tortlar`
--

INSERT INTO `tortlar` (`id`, `turi`, `xususiyati`, `narxi`, `rasm`) VALUES
(1, 'Tug`ilgan kun uchun', ' Juda mazali, tarkibiga shokalad qo&#039;shilgan, tabbiy ranglardan foydalanilgan holda tayyorlangan tug&#039;ilgan kun torti. O&#039;lchamlari: bo&#039;yi 14 sm, diametri 25 sm', 150000, 'tortlar/20250306102649.jpg'),
(2, 'Nikoh to`y uchun', 'Aoyib bezatilgan, oq rangli kremdan foydalanilgan, to&#039;y oqshomlariga mo&#039;ljallangan tort. O&#039;lchamlari: bo&#039;yi 53 sm, diametri 38 sm', 250000, 'tortlar/20250306103130.jpg'),
(3, 'Tug`ilgan kun uchun', 'Tug&#039;ulgan kun uchun mo&#039;ljallangan, ajoyib ta&#039;mga ega, hamyonbop an&#039;anaviy tug&#039;ilgna kun torti. O&#039;lchamlari: bo&#039;yi 15 sm, diametri 20 sm', 100000, 'tortlar/20250306103300.avif'),
(4, 'Maxsus', ' Shokalad ta&#039;mli, chiryoli shaklga ega kunlik disert uchun maxsus tor. O&#039;lchamlari: bo&#039;yi - 15 sm, diametri 15 sm', 70000, 'tortlar/20250306113646.jpg'),
(5, 'Maxsus', ' Tabbiy maxsulotlar bilan tayyorlangan dissert uchun foydali maxsus tort. O&#039;lchamlari: bo&#039;yi -13 sm, diametri 10 sm', 45000, 'tortlar/20250306113813.jpg'),
(6, 'Maxsus', ' Juda mazmunli asar', 80000, 'tortlar/20250417131721.png'),
(7, 'Nikoh to`y uchun', ' To&#039;y uchun ajoyb shokaladli tort', 150000, 'tortlar/20250924143249.jpg'),
(8, 'Maxsus', ' Ajoyib tamga ega maxsus kunlar uchun to&#039;rt. Tarkibida barcha maxsulotlar tabbiy, xato rang ham tabiy ingridentlar asosida tayyorlangan', 199000, '|tortlar/20260302093705_0.avif|tortlar/20260302093705_1.avif|tortlar/20260302093705_2.avif');

-- --------------------------------------------------------

--
-- Table structure for table `tort_likes`
--

CREATE TABLE `tort_likes` (
  `id` int NOT NULL,
  `tort_id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tort_likes`
--

INSERT INTO `tort_likes` (`id`, `tort_id`, `user_id`, `created_at`) VALUES
(1, 2, 1, '2026-05-21 01:54:37'),
(2, 2, 2, '2026-05-21 01:54:37'),
(3, 2, 3, '2026-05-21 01:57:16'),
(22, 1, 1, '2026-05-23 06:07:31'),
(26, 1, 100, '2026-05-23 06:21:18'),
(27, 7, 100, '2026-05-23 06:21:32'),
(28, 2, 100, '2026-05-23 06:21:39'),
(31, 5, 100, '2026-05-23 13:20:05'),
(32, 6, 100, '2026-05-23 13:20:11'),
(34, 4, 22, '2026-05-24 10:47:41'),
(35, 5, 22, '2026-05-24 10:47:44'),
(36, 1, 17, '2026-05-24 14:17:40'),
(37, 7, 17, '2026-05-24 14:17:50'),
(38, 4, 17, '2026-05-24 14:17:54'),
(39, 5, 17, '2026-05-24 14:18:00'),
(40, 1, 8, '2026-05-24 14:54:47'),
(41, 2, 8, '2026-05-24 14:54:50'),
(42, 1, 24, '2026-05-24 14:55:08'),
(43, 2, 24, '2026-05-24 17:51:42'),
(44, 5, 24, '2026-05-24 17:51:47'),
(45, 8, 24, '2026-05-24 17:51:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buyurtmalar`
--
ALTER TABLE `buyurtmalar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `savatcha`
--
ALTER TABLE `savatcha`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`tort_id`);

--
-- Indexes for table `tortlar`
--
ALTER TABLE `tortlar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tort_likes`
--
ALTER TABLE `tort_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_tort_like` (`tort_id`,`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buyurtmalar`
--
ALTER TABLE `buyurtmalar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `savatcha`
--
ALTER TABLE `savatcha`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `tortlar`
--
ALTER TABLE `tortlar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tort_likes`
--
ALTER TABLE `tort_likes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
