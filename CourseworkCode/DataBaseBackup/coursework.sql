-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 29, 2025 lúc 10:05 AM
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
-- Cơ sở dữ liệu: `coursework`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `author`
--

CREATE TABLE `author` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `author`
--

INSERT INTO `author` (`id`, `name`, `email`) VALUES
(1, 'Nguyen Van A', 'nguyenvana@example.com'),
(2, 'Tran Thi B', 'tranthib@example.com'),
(3, 'Le Hoang C', 'lehoangc@example.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `categoryName` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`id`, `categoryName`) VALUES
(1, 'Web Programming'),
(2, 'Database Systems'),
(3, 'Project Management'),
(5, 'Introduction AI');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `coursework_table`
--

CREATE TABLE `coursework_table` (
  `id` int(11) NOT NULL,
  `questiontext` text DEFAULT NULL,
  `questiondate` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `authorid` int(11) NOT NULL,
  `categoryid` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `coursework_table`
--

INSERT INTO `coursework_table` (`id`, `questiontext`, `questiondate`, `image`, `authorid`, `categoryid`, `user_id`) VALUES
(3, '    VOVINAM Deadline', '2025-11-24', 'vonghonhoan.png', 1, 1, NULL),
(4, 'Web Programing Deadline', '2025-11-25', 'doctor.png', 1, 1, NULL),
(5, 'homework pm week 9', '2025-10-24', 'vonghonhoan.png', 2, 2, NULL),
(11, 'minimo adimato', '2025-10-31', 'knocker.jpg', 3, 3, NULL),
(17, 'nistl music', '2025-11-07', 'knocker.jpg', 2, 2, NULL),
(18, 'ddddd', '2025-11-29', 'admin.png', 2, 3, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `created_date`, `is_active`) VALUES
(3, 'NISTl', 'test123@gmail.com', '$2y$10$wBZnqb/dyMTwWEKUD6jeEOb1SrAZt3IiiEb7AbjJpymT3lrcEQRvC', 'Nguyễn Lê Thanh Đạt', '2025-11-28 15:51:08', 1),
(4, 'dat', 'hello07062004@gmail.com', '$2y$10$emXButieiqfuXv9avdMyxOg2iQc1QSpf6M.ghapEq1Sa3yOS.5XEi', 'Thanh Dat', '2025-11-28 18:23:01', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_messages`
--

CREATE TABLE `user_messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `message` text NOT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_messages`
--

INSERT INTO `user_messages` (`id`, `user_id`, `user_name`, `user_email`, `subject`, `message`, `created_date`, `is_read`) VALUES
(4, NULL, 'NISTl', 'test123@gmail.com', 'test', 'hi admin', '2025-11-28 16:35:00', 1),
(5, NULL, 'NISTl', 'test123@gmail.com', 'test', 'ákdasldlk', '2025-11-28 17:02:08', 1),
(6, NULL, 'NISTl', 'test123@gmail.com', 'test', 'gggggggggggg', '2025-11-28 17:17:51', 0),
(7, NULL, 'NISTl', 'test123@gmail.com', 'test', 'kkkkkkkkkk', '2025-11-28 18:25:42', 0),
(8, NULL, 'NISTl', 'test123@gmail.com', 'test', 'fffffffffffffff', '2025-11-29 14:14:07', 0),
(9, NULL, 'dat', 'hello07062004@gmail.com', 'dsa', 'ggggggggggggggggg', '2025-11-29 14:14:59', 0),
(10, NULL, 'dat', 'hello07062004@gmail.com', 'dsa', 'ffffffffffffffffffffff', '2025-11-29 14:39:31', 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `coursework_table`
--
ALTER TABLE `coursework_table`
  ADD PRIMARY KEY (`id`),
  ADD KEY `authorid` (`authorid`),
  ADD KEY `categoryid` (`categoryid`),
  ADD KEY `idx_coursework_user_id` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `user_messages`
--
ALTER TABLE `user_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_messages_user` (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `author`
--
ALTER TABLE `author`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `coursework_table`
--
ALTER TABLE `coursework_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `user_messages`
--
ALTER TABLE `user_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `coursework_table`
--
ALTER TABLE `coursework_table`
  ADD CONSTRAINT `coursework_table_ibfk_1` FOREIGN KEY (`authorid`) REFERENCES `author` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coursework_table_ibfk_2` FOREIGN KEY (`categoryid`) REFERENCES `category` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_coursework_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `user_messages`
--
ALTER TABLE `user_messages`
  ADD CONSTRAINT `fk_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
