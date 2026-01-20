-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 03:27 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_casing`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `model_hp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `description` text COLLATE utf8mb4_general_ci,
  `image_local` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_marketplace` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `brand`, `model_hp`, `name`, `price`, `stock`, `description`, `image_local`, `link_marketplace`) VALUES
(2, 'iphone', 'iphone 15', 'casing hp iphone motif', 666666.00, 3, '', 'product_images\\product_666666.jpg', NULL),
(3, 'iphone', 'iphone 11', 'casing hp bentuk kembang', 70000.00, 5, 'Warna tersedia:\r\npink ', 'product_images\\product_700000.jpg', 'https://shopee.co.id/MagSafe-Case-Anticrack-For-iPhone-X-14-Pro-Max-i.1131373.18504104356?extraParams=%7B%22display_model_id%22%3A162870306653%2C%22model_selection_logic%22%3A2%7D&sp_atk=f5cdcc52-63cc-44fc-b308-cdc36d1c2695&xptdk=f5cdcc52-63cc-44fc-b308-c'),
(42, 'redmi ', 'redmi 9', 'Redmi Casing Ponsel untuk Redmi 9', 17000.00, 1000, '• Desain graffiti berwarna trendi\r\n\r\n• Bahan TPU silikon anti-jatuh\r\n\r\n• Anti-debu dan anti-keringat\r\n\r\n• Kualitas tinggi dari produsen langsung\r\n\r\n• Layanan pelanggan cepat dan efektif\r\n\r\n\r\n\r\nKonten di atas dihasilkan oleh AI sebagai referensi.\r\n\r\nBerikut adalah detail produk:\r\n\r\n\r\n\r\nSelamat datang di DR.Caseshop Keuntungan dari produk kami:\r\n\r\n\r\n\r\n&nbsp;\r\n\r\n\r\n\r\n1. Harga murah, semua produk dijual langsung oleh produsen. Memberikan harga terbaik untuk Anda.\r\n\r\n\r\n\r\n&nbsp;\r\n\r\n\r\n\r\n2. Kualitas tinggi, diproduksi di bengkel terbesar, teknologi matang, menjamin kualitas produk. Pada saat yang sama, kami menyediakan layanan pelanggan yang cepat dan efektif, termasuk konsultasi sebelum penjualan dan purna jual.', 'product_images/product_1767154057.jpg', 'https://shopee.co.id/Untuk-Redmi-Casing-Ponsel-untuk-Redmi-A1-A2-A3-Redmi9-10-12-13-redmi-note8-9-10-11-12-13-poco-C40-C65-M3-M5s-M6-X3-X5-X6-Casing-Lunak-Ponsel-TPU-Silikon-Tekstur-matte-Tren-Graffiti-Berwarna-Putih-i.1459647709.29186212134?extraParams=%7B%22display_model_id%22%3A258391435512%2C%22model_selection_logic%22%3A2%7D&sp_atk=d47cb847-78d2-400c-87f2-de1051979655&xptdk=d47cb847-78d2-400c-87f2-de1051979655'),
(43, ' Iphone', ' Iphone 12', 'Casing Cover Protect Hp Ori  Iphone 12', 95000.00, 9, 'Case iPhone 12 Pro Max CASETIFY IMPACT Case ORIGINAL\r\n\r\nOur innovative shockproof material, qìtech™, practically begs you to drop your phone and put it to the test. Every detail is fine-tuned to create optimal protection and superior impact resistance in an ultra sleek and slim phone case.\r\n\r\n\r\n\r\n● 6.6-feet drop tested with ultra-slim design\r\n\r\n● Made with qìtech™, our proprietary shock-absorbing material\r\n\r\n● DEFENSiFY antimicrobial coating eliminates 99% of bacteria\r\n\r\n● Wireless charging compatible\r\n\r\n● Customizable with a monogram or initials\r\n\r\n● 50% recycled materials plus 100% recyclable packaging printed with eco-friendly ink\r\n\r\n● Compatible with MagSafe', 'product_images/product_1767154205.jpg', 'https://shopee.co.id/Original-Casetify-Impact-Hard-Soft-Case-Iphone-12-12Pro-12-Pro-Max-Casing-Cover-Protect-Hp-Ori-i.225193023.11300500413?extraParams=%7B%22display_model_id%22%3A35293314911%2C%22model_selection_logic%22%3A3%7D&sp_atk=5d2d29a2-8a78-43c9-bf55-46b82fb1ce9a&xptdk=5d2d29a2-8a78-43c9-bf55-46b82fb1ce9a'),
(44, 'IPHONE ', 'IPHONE 15', 'MAGSAFE CLEAR CASE UNTUK IPHONE 15', 20000.00, 20, 'Warna ：Bening\r\n\r\n\r\n\r\nSupport ： Support Wireless Charger\r\n\r\n\r\n\r\nGaransi : Tidak ada\r\n\r\n\r\n\r\nFitur Utama :\r\n\r\n\r\n\r\n- Crystal Clear finish\r\n\r\n\r\n\r\n- Screen Lips : 1.5MM\r\n\r\n\r\n\r\n- Camera Lips : 1.55MM\r\n\r\n\r\n\r\n- Back Lips : 0.52MM\r\n\r\n\r\n\r\n- Full Coverage Protection (Semua sisi terlindungi)\r\n\r\n\r\n\r\n- Magnetic Technology\r\n\r\n\r\n\r\n- Button cover yang tactile dan terlindungi dan tertutup\r\n\r\n\r\n\r\n- Side Bumper untuk melindungi dari benturan jatuh\r\n\r\n\r\n\r\nBahan : TPU dan PC (Hybrid Case)\r\n\r\n\r\n\r\n- Silicone Bumper\r\n\r\n\r\n\r\n- Transparent Polycarbonate Back\r\n\r\n\r\n\r\n- Neodymium Permanent Magnet\r\n\r\n\r\n\r\nFunction :\r\n\r\n\r\n\r\n- Ultra Slim Style\r\n\r\n\r\n\r\n- Internal Magnetic\r\n\r\n\r\n\r\n- Signal Non-Effect\r\n\r\n\r\n\r\n- Ultralight\r\n\r\n\r\n\r\n- Anti-Skid\r\n\r\n\r\n\r\n- Shockproof\r\n\r\n\r\n\r\n- Ductproof\r\n\r\n\r\n\r\n- Drop-Resistant\r\n\r\n\r\n\r\nProduct Advantages ：\r\n\r\n\r\n\r\n- Case ini sudah memiliki built in magnet di bagian belakang, sehingga pasti aman untuk aksesoris Magnetic , menepel lebih kuat\r\n\r\n\r\n\r\n- Melindungi phone Anda dari goresan dan benturan, juga menampilkan desain minimal dengan gaya dan perlindungan maksimal.\r\n\r\n\r\n\r\n- HaloLock magnetic ring ensures a strong lock and seamless compatibility with Magnetic chargers and accessories\r\n\r\n\r\n\r\n- Grippy shock absorbing frame protects your phone and keeps it secure in your hand\r\n\r\n\r\n\r\n- Raised edges protect your screen and camera against scratches and drops\r\n\r\n\r\n\r\n- Inlaid ferromagnetic ring on the outside of the case keeps your phone’s back scratch free', 'product_images/product_1767154351.jpg', 'https://shopee.co.id/MAGSAFE-CLEAR-CASE-UNTUK-IPHONE-15-15-PRO-15-PRO-MAX-15-PLUS-BY-VERDANT-i.1384827037.28984780780?extraParams=%7B%22display_model_id%22%3A253285899252%2C%22model_selection_logic%22%3A2%7D&sp_atk=ee6d5c02-517a-43ee-9bac-c3fbd9d0a486&xptdk=ee6d5c02-517a-43ee-9bac-c3fbd9d0a486');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image_local` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `product_id`, `name`, `image_local`) VALUES
(1, 3, 'pink', 'product_images/color_1765636273_MoonkoShopMinimalistLogo2.png');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_general_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `location`, `ip_address`, `rating`, `comment`, `avatar`, `created_at`) VALUES
(1, 'Sarah A.', 'Jakarta', NULL, 5, 'Casingnya beneran premium! Bahannya tebal tapi gak bikin HP bulky. Pengiriman juga super cepet, pesen pagi sore sampe.', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80', '2025-12-13 14:21:08'),
(2, 'Budi S.', 'Surabaya', NULL, 5, 'Suka banget sama desain minimalisnya. Pas banget buat iPhone 13 aku. Admin CS-nya juga ramah banget bantuin pilih warna.', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80', '2025-12-13 14:21:08'),
(3, 'Jessica T.', 'Bandung', NULL, 5, 'Worth every penny! Kualitasnya jauh diatas harga pasar. Bakal langganan terus disini buat ganti-ganti style HP.', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=150&q=80', '2025-12-13 14:21:08'),
(4, 'dickho', 'Semarang', NULL, 5, 'Casingnya beneran premium! Bahannya tebal tapi gak bikin HP bulky. Pengiriman juga super cepet, pesen pagi sore sampe.', 'https://ui-avatars.com/api/?name=dickho&background=random', '2025-12-13 14:22:57'),
(6, 'bu', 'dsd', '::1', 5, 'sds', 'https://ui-avatars.com/api/?name=bu&background=random', '2025-12-13 14:37:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD CONSTRAINT `product_colors_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
