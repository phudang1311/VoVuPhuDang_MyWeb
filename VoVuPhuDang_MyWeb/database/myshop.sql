-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 23, 2026 lúc 03:25 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `myshop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'BearHouse', 'bearhouse', 'Thương hiệu gấu bông nội địa', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(2, 'FluffyWorld', 'fluffyworld', 'Dòng thú bông lông nhung cao cấp', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(3, 'MochiPlush', 'mochiplush', 'Gối ôm và thú bông co giãn mềm mịn', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(4, 'MiniPaw', 'minipaw', 'Phụ kiện và móc khóa gấu mini', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(5, 'GiftBoxVN', 'giftboxvn', 'Chuyên set quà tặng gấu bông', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Gấu Teddy', 'gau-teddy', 'Gấu bông Teddy nhiều kích thước', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(2, 'Thú nhồi bông', 'thu-nhoi-bong', 'Thú bông hoạt hình và động vật', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(3, 'Gối ôm', 'goi-om', 'Gối ôm lông mềm cho bé và người lớn', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(4, 'Móc khóa gấu', 'moc-khoa-gau', 'Móc khóa gấu bông treo balo, túi xách', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(5, 'Combo quà tặng', 'combo-qua-tang', 'Hộp quà gấu bông kèm thiệp', NULL, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'BEAR-001', 'Gấu Teddy áo len nâu 60cm', 'gau-teddy-ao-len-nau-60cm', 250000.00, 219000.00, 15, NULL, 'Gấu Teddy mặc áo len mềm', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(2, 1, 1, 'BEAR-002', 'Gấu Teddy kem 80cm', 'gau-teddy-kem-80cm', 340000.00, NULL, 10, NULL, 'Gấu bông cỡ lớn', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(3, 1, 2, 'BEAR-003', 'Gấu Teddy socola 40cm', 'gau-teddy-socola-40cm', 165000.00, NULL, 20, NULL, 'Gấu bông nhỏ gọn', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(4, 1, 2, 'BEAR-004', 'Gấu Teddy nơ đỏ 50cm', 'gau-teddy-no-do-50cm', 210000.00, 189000.00, 12, NULL, 'Phù hợp tặng sinh nhật', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(5, 1, 5, 'BEAR-005', 'Gấu Teddy tốt nghiệp 35cm', 'gau-teddy-tot-nghiep-35cm', 155000.00, NULL, 25, NULL, 'Quà tặng lễ tốt nghiệp', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(6, 2, 2, 'BEAR-006', 'Thỏ bông tai dài hồng', 'tho-bong-tai-dai-hong', 180000.00, NULL, 18, NULL, 'Lông mịn không rụng', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(7, 2, 3, 'BEAR-007', 'Mèo bông mochi xám', 'meo-bong-mochi-xam', 145000.00, 129000.00, 22, NULL, 'Chất liệu co giãn', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(8, 2, 2, 'BEAR-008', 'Capybara nhồi bông 30cm', 'capybara-nhoi-bong-30cm', 175000.00, NULL, 30, NULL, 'Mẫu hot trend', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(9, 2, 1, 'BEAR-009', 'Cún Shiba bông vàng', 'cun-shiba-bong-vang', 195000.00, NULL, 14, NULL, 'Cún bông đáng yêu', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(10, 2, 3, 'BEAR-010', 'Chim cánh cụt bông 40cm', 'chim-canh-cut-bong-40cm', 160000.00, NULL, 16, NULL, 'Thú nhồi bông để bàn', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(11, 3, 3, 'BEAR-011', 'Gối ôm gấu nâu 75cm', 'goi-om-gau-nau-75cm', 230000.00, 199000.00, 12, NULL, 'Gối ôm êm ái', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(12, 3, 3, 'BEAR-012', 'Gối ôm mèo dài 80cm', 'goi-om-meo-dai-80cm', 240000.00, NULL, 9, NULL, 'Dùng khi ngủ hoặc đọc sách', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(13, 3, 2, 'BEAR-013', 'Gối ôm khủng long xanh', 'goi-om-khung-long-xanh', 220000.00, NULL, 11, NULL, 'Màu xanh pastel', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(14, 3, 1, 'BEAR-014', 'Gối ôm heo hồng 65cm', 'goi-om-heo-hong-65cm', 190000.00, NULL, 15, NULL, 'Gối ôm mềm mịn', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(15, 3, 3, 'BEAR-015', 'Gối ôm vịt vàng 70cm', 'goi-om-vit-vang-70cm', 215000.00, NULL, 8, NULL, 'Bông gòn đàn hồi tốt', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(16, 4, 4, 'BEAR-016', 'Móc khóa gấu mini nâu', 'moc-khoa-gau-mini-nau', 45000.00, NULL, 50, NULL, 'Móc khóa treo balo', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(17, 4, 4, 'BEAR-017', 'Móc khóa thỏ đội mũ', 'moc-khoa-tho-doi-mu', 55000.00, 49000.00, 40, NULL, 'Kèm móc kim loại', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(18, 4, 4, 'BEAR-018', 'Móc khóa capybara có nước mũi', 'moc-khoa-capybara-mini', 50000.00, NULL, 45, NULL, 'Phụ kiện nhỏ gọn', 0, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(19, 5, 5, 'BEAR-019', 'Combo gấu + đèn ngủ', 'combo-gau-den-ngu', 320000.00, 289000.00, 10, NULL, 'Hộp quà kèm đèn LED', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(20, 5, 5, 'BEAR-020', 'Combo gấu đôi + socola', 'combo-gau-doi-socola', 390000.00, NULL, 7, NULL, 'Set quà tặng lễ tình nhân', 1, 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@bearshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000001', 'TP. Hồ Chí Minh', NULL, 'admin', 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(2, 'Nhân viên kho', 'staff', 'staff@bearshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000002', 'Thủ Đức, TP. Hồ Chí Minh', NULL, 'staff', 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55'),
(3, 'Khách hàng mẫu', 'customer', 'customer@bearshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000003', 'Quận 1, TP. Hồ Chí Minh', NULL, 'customer', 1, '2026-12-23 09:24:55', '2026-12-23 09:24:55');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_products_category` (`category_id`),
  ADD KEY `fk_products_brand` (`brand_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
