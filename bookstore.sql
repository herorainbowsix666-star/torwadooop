-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 11:37 PM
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
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `price` float DEFAULT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `name`, `author`, `price`, `image`) VALUES
(26, 'الأيام', 'طه حسين', 45, 'book1.jpg'),
(27, 'البؤساء', 'فيكتور هوجو', 65, 'book2.jpg'),
(28, 'مئة عام من العزلة', 'غابرييل ماركيز', 55, 'book3.jpg'),
(29, 'رجال في الشمس', 'غسان كنفاني', 40, 'book4.jpg'),
(30, '1984', 'جورج أورويل', 60, 'book5.jpg'),
(31, 'عزازيل', 'يوسف زيدان', 50, 'book6.jpg'),
(32, 'في قلبي أنثى عبرية', 'خولة حمدي', 45, 'book7.jpg'),
(33, 'الخيميائي', 'باولو كويلو', 55, 'book8.jpg'),
(34, 'قواعد العشق الأربعون', 'إليف شافاق', 70, 'book9.jpg'),
(35, 'شيفرة دافنشي', 'دان براون', 80, 'book10.jpg'),
(36, 'يوتوبيا', 'أحمد خالد توفيق', 35, 'book11.jpg'),
(37, 'الفيل الأزرق', 'أحمد مراد', 60, 'book12.jpg'),
(38, 'تراب الماس', 'أحمد مراد', 65, 'book13.jpg'),
(39, 'أرض زيكولا', 'عمرو عبد الحميد', 50, 'book14.jpg'),
(40, 'قصر الشوق', 'نجيب محفوظ', 55, 'book15.jpg'),
(41, 'اللص والكلاب', 'نجيب محفوظ', 45, 'book16.jpg'),
(42, 'دعاء الكروان', 'طه حسين', 40, 'book17.jpg'),
(43, 'نظرية الفستق', 'فهد عامر الأحمدي', 35, 'book18.jpg'),
(44, 'فن اللامبالاة', 'مارك مانسون', 75, 'book19.jpg'),
(45, 'العادات الذرية', 'جيمس كلير', 85, 'book20.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '11111', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
