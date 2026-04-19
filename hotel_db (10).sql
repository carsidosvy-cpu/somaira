-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2026 at 05:50 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_info`
--

CREATE TABLE `about_info` (
  `id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_info`
--

INSERT INTO `about_info` (`id`, `type`, `title`, `content`, `updated_at`) VALUES
(1, 'mission', 'Our Mission', 'Our mission is to provide exceptional hospitality and event management services...', '2026-04-13 16:41:24'),
(2, 'vision', 'Our Vision', 'Our vision is to become a leading and highly respected convention hall and hotel...', '2026-04-13 16:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `fullname`, `created_at`) VALUES
(1, 'admin', 'admin123', 'System Administrator', '2026-04-13 16:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `shift` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Confirmed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chefs`
--

CREATE TABLE `chefs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chefs`
--

INSERT INTO `chefs` (`id`, `name`, `position`, `image`, `created_at`) VALUES
(2, 'CLyde Gayanan', 'Cooker', '1776147518_chefs.jpg', '2026-04-14 06:18:38'),
(3, 'FDSF', 'CHEFS', '1776147923_chefs-3.jpg', '2026-04-14 06:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_customers`
--

CREATE TABLE `food_customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `customer_type` enum('Guest','Walk-in') DEFAULT 'Walk-in',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_customers`
--

INSERT INTO `food_customers` (`id`, `full_name`, `email`, `password`, `customer_type`, `created_at`) VALUES
(1, 'radjie ventura', 'radj@gmail.com', '$2y$10$w1sjwZeIEXr8KUjG3K203e188iWWPRgZ5Hm4aGi7WNOE15WArxBuO', 'Walk-in', '2026-04-15 01:22:25'),
(2, 'hh', 'shena@gmail.com', '$2y$10$ZbVzduUQ7KM3qOvL6WoKpuHsc3r9dTWPSJ2caVXnMe6V0Hgiaxgau', 'Walk-in', '2026-04-15 01:43:16'),
(3, 'rads', 'rads@gmail.com', '$2y$10$R3qe.e8qgI3pN4b.DZSXIea0ZYydyOTW3FhUFj8EqWe.4bpYduq4W', 'Walk-in', '2026-04-15 01:45:51'),
(4, 'sajusha', 'radss@Gmail.com', '$2y$10$kmO9jybgwWWV8y.mOonj/OsW5C/kIDK0vuxCVPb9z9qV9WeuM1yiq', 'Walk-in', '2026-04-15 06:21:28'),
(5, 'hhh', 'ramz@gmail.com', '$2y$10$bxZpkcpctJYaC8RKVacm4eiptBJySEuNKMDLX2hrElAP/TXzW5Yc6', 'Walk-in', '2026-04-15 06:24:13');

-- --------------------------------------------------------

--
-- Table structure for table `food_orders`
--

CREATE TABLE `food_orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `food_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `room_or_table` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_orders`
--

INSERT INTO `food_orders` (`id`, `customer_id`, `food_name`, `quantity`, `price`, `total_amount`, `room_or_table`, `status`, `order_date`) VALUES
(1, 8, 'fdsfs', 2, 230.00, 460.00, 'walk in', 'Pending', '2026-04-19 02:37:10'),
(4, 8, 'dsgdsg', 1, 245.00, 245.00, 'walk in', 'Pending', '2026-04-19 02:45:01'),
(5, 8, 'rerewr', 2, 455.00, 910.00, 'walk in', 'Pending', '2026-04-19 02:48:02'),
(6, 8, 'sdf', 1, 50.00, 50.00, 'walk in', 'Pending', '2026-04-19 02:54:36');

-- --------------------------------------------------------

--
-- Table structure for table `food_users`
--

CREATE TABLE `food_users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('Walk-in','Guest') DEFAULT 'Walk-in',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_users`
--

INSERT INTO `food_users` (`id`, `fullname`, `email`, `password`, `user_type`, `created_at`) VALUES
(1, 'radjie ventura', 'ramz@gmail.com', '$2y$10$/LTKI.cSB/oA1QF8EuqAAuuQX4ospK/P3c62pB3iyZ6OjbviOU0Ke', 'Walk-in', '2026-04-15 07:56:21'),
(2, 'maica bantal', 'bantal@gmail.com', '$2y$10$qVh8Oz/BcScjjv9JAMTcOudoTOp.O/U/weiLC.t8HvD.z9bMK5Ece', 'Guest', '2026-04-15 08:16:01'),
(3, 'maica bantal', 'lanaghap@gmail.com', '$2y$10$wkiEE5HVdIphiEij5LnWH.IYX8ZOIRxyjTDs2CRigNmto6y0vgPFm', 'Walk-in', '2026-04-15 08:18:27'),
(4, 'maica bantal', 'ventura@gmail.com', '$2y$10$2C/7XpY5xM.Tn6G5J.wSA.fz0QjqG3QqjNbbP3BdDtmMlCttBxa8u', 'Walk-in', '2026-04-15 08:20:06'),
(5, 'langhap', 'radjie@gmail.com', '$2y$10$xA4eb1SN6tXVBx9WPiVJS.NihBOCOs8FskCz49qPW3qh0pjRxt8MC', 'Walk-in', '2026-04-15 08:21:48'),
(6, 'maica bantal', 'mama@gmail.com', '$2y$10$CYdsYDwDLb4I4QoBQfIVyOuKqQjTvRZDRNtEy6h2TxUHBC43avJy2', 'Walk-in', '2026-04-15 08:23:01'),
(7, 'maica bantal', 'mamas@gmail.com', '$2y$10$bLkFcwVGbD/dHDQGHLOF.O1Plx0.KHH1xVALOWRmDnIkppyFwWbIy', 'Walk-in', '2026-04-16 11:01:21'),
(8, 'cc', 'lawis@gmail.com', '$2y$10$s655GDh7nmC4UJJ1oapsqePO962HD1cVAQGW.zyj.0YGaVCnt8wq6', 'Walk-in', '2026-04-19 02:02:39'),
(9, 'radjie ventura', 'rads@gmail.com', '$2y$10$Bk6mEDUiVNOZtAkPVhjImORNZYuAkEGbB3cyEX/WdMyuV8RvkDcem', 'Walk-in', '2026-04-19 03:30:55');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` enum('rooms','menu','events') NOT NULL DEFAULT 'rooms',
  `uploaded_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `category`, `uploaded_on`) VALUES
(2, 'loso', '1776123998_0_1766132084_cf104eb2-348a-4ca9-a7b1-5a81c79ca072.jpg', 'rooms', '2026-04-13 16:46:38'),
(3, 'loso', '1776123998_1_1766132161_a64acb99-c96e-424d-9198-b23eac0e178b.jpg', 'rooms', '2026-04-13 16:46:38'),
(4, 'loso', '1776123998_2_1767846763_cf104eb2-348a-4ca9-a7b1-5a81c79ca072.jpg', 'rooms', '2026-04-13 16:46:38'),
(5, 'loso', '1776123998_3_1767846773_9db945b9-5701-4880-b69f-2f226cfb9653 (1).jpg', 'rooms', '2026-04-13 16:46:38'),
(6, 'ddsa', '1776124030_0_food1.png', 'menu', '2026-04-13 16:47:10'),
(7, 'ddsa', '1776124030_1_food2.png', 'menu', '2026-04-13 16:47:10'),
(8, 'ddsa', '1776124030_2_food3.png', 'menu', '2026-04-13 16:47:10'),
(9, 'ddsa', '1776124030_3_food4.png', 'menu', '2026-04-13 16:47:10'),
(10, 'ddsa', '1776124030_4_food5.png', 'menu', '2026-04-13 16:47:10'),
(11, 'ddsa', '1776124030_5_menu-item-1.png', 'menu', '2026-04-13 16:47:10'),
(12, 'ddsa', '1776124030_6_menu-item-2.png', 'menu', '2026-04-13 16:47:10'),
(13, 'ddsa', '1776124030_7_menu-item-3.png', 'menu', '2026-04-13 16:47:10'),
(14, 'ddsa', '1776124030_8_menu-item-4.png', 'menu', '2026-04-13 16:47:10'),
(15, 'ddsa', '1776124030_9_menu-item-5.png', 'menu', '2026-04-13 16:47:10'),
(16, 'ddsa', '1776124030_10_menu-item-6.png', 'menu', '2026-04-13 16:47:10'),
(17, 'nn', '1776124090_0_gallery-1.jpg', 'events', '2026-04-13 16:48:10'),
(18, 'nn', '1776124090_1_gallery-2.jpg', 'events', '2026-04-13 16:48:10'),
(19, 'nn', '1776124090_2_gallery-3.jpg', 'events', '2026-04-13 16:48:10'),
(20, 'nn', '1776124090_3_gallery-4.jpg', 'events', '2026-04-13 16:48:10'),
(21, 'nn', '1776124090_4_gallery-5.jpg', 'events', '2026-04-13 16:48:10'),
(22, 'nn', '1776124090_5_gallery-6.jpg', 'events', '2026-04-13 16:48:10'),
(23, 'nn', '1776124090_6_gallery-7.jpg', 'events', '2026-04-13 16:48:10'),
(24, 'nn', '1776124090_7_gallery-8 - Copy.jpg', 'events', '2026-04-13 16:48:10'),
(25, 'nn', '1776124090_8_gallery-8.jpg', 'events', '2026-04-13 16:48:10');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `name`, `description`, `price`, `category`, `image`, `created_at`) VALUES
(1, 'dsgdsg', 'lami kaau ni', 245.00, 'Breakfast', '1776122822_food1.png', '2026-04-13 23:27:02'),
(2, 'fdsfs', 'fdsf', 230.00, 'Breakfast', '1776122888_food2.png', '2026-04-13 23:28:08'),
(3, 'rerewr', 'fdfg', 455.00, 'Breakfast', '1776122909_food3.png', '2026-04-13 23:28:29'),
(5, 'eewdr', 'kani lami kaau', 234.00, 'Lunch', '1776123001_food4.png', '2026-04-13 23:30:01'),
(6, 'fdf', '', 231.00, 'Lunch', '1776123032_food5.png', '2026-04-13 23:30:32'),
(7, 'edfr', '', 210.00, 'Lunch', '1776123056_menu-item-4.png', '2026-04-13 23:30:56'),
(8, 'dsd', '', 234.00, 'Dinner', '1776123086_menu-item-3.png', '2026-04-13 23:31:26'),
(9, 'dfs', '', 340.00, 'Dinner', '1776123134_menu-item-2.png', '2026-04-13 23:32:14'),
(10, 'dfs', '', 340.00, 'Dinner', '1776123179_menu-item-2.png', '2026-04-13 23:32:59'),
(11, 'ahah', 'lami', 100.00, 'Drinks', '1776131787_download (1).jfif', '2026-04-14 01:56:27'),
(12, 'sdf', '', 50.00, 'Drinks', '1776131815_download (4).jfif', '2026-04-14 01:56:55'),
(13, 'sa', '', 125.00, 'Drinks', '1776131850_download (5).jfif', '2026-04-14 01:57:30'),
(14, 'xzx', '', 130.00, 'Drinks', '1776131874_download.jfif', '2026-04-14 01:57:54'),
(15, 'gg', '', 458.00, 'Foods', '1776213257_food4.png', '2026-04-15 00:34:17'),
(16, 'gg1', '', 150.00, 'Drinks', '1776213319_download.jfif', '2026-04-15 00:35:19');

-- --------------------------------------------------------

--
-- Table structure for table `menu_categories`
--

CREATE TABLE `menu_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_categories`
--

INSERT INTO `menu_categories` (`id`, `category_name`, `slug`) VALUES
(1, 'Food', 'menu-food'),
(2, 'Drinks', 'menu-drinks');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `room_or_table` varchar(50) NOT NULL,
  `status` enum('Pending','Confirmed','Preparing','Served','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `food_name`, `price`, `quantity`, `total_amount`, `room_or_table`, `status`, `order_date`) VALUES
(43, 8, 'rerewr', 455.00, 1, 455.00, 'walk in', 'Confirmed', '2026-04-19 03:00:59'),
(44, 8, 'rerewr', 455.00, 1, 455.00, 'walk in', 'Confirmed', '2026-04-19 03:01:44'),
(45, 8, 'sdf', 50.00, 1, 50.00, 'walk in', 'Confirmed', '2026-04-19 03:05:11'),
(47, 8, 'gg1', 150.00, 1, 150.00, 'walk in', 'Confirmed', '2026-04-19 03:18:22'),
(48, 8, 'ahah', 100.00, 1, 100.00, 'walk in', 'Confirmed', '2026-04-19 03:20:16'),
(49, 8, 'edfr', 210.00, 1, 210.00, 'walk in', 'Confirmed', '2026-04-19 03:20:55'),
(50, 8, 'fdsfs', 230.00, 1, 230.00, 'walk in', 'Cancelled', '2026-04-19 03:25:22'),
(51, 8, 'fdsfs', 230.00, 1, 230.00, 'walk in', 'Cancelled', '2026-04-19 03:29:44'),
(52, 9, 'fdsfs', 230.00, 1, 230.00, 'walk in', 'Cancelled', '2026-04-19 03:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `room_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_categories`
--

CREATE TABLE `room_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(50) DEFAULT NULL,
  `slug` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_categories`
--

INSERT INTO `room_categories` (`id`, `category_name`, `slug`) VALUES
(1, 'Solo', 'solo'),
(2, 'Double', 'double'),
(3, 'Family', 'family'),
(4, 'Barkadahan', 'barkada'),
(5, 'Convention Hall', 'hall');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` enum('Solo','Double','Family','Barkadahan','Convention Hall') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `extend_price` decimal(10,2) DEFAULT 100.00,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `category`, `price`, `extend_price`, `description`, `image`, `created_at`) VALUES
(1, 'solo', 'Solo', 750.00, 100.00, '', '1776123307_1767846773_9db945b9-5701-4880-b69f-2f226cfb9653 (1).jpg', '2026-04-13 23:35:07'),
(2, 'solo', 'Solo', 750.00, 100.00, '', '1776123333_1767846763_cf104eb2-348a-4ca9-a7b1-5a81c79ca072.jpg', '2026-04-13 23:35:33'),
(3, 'solo', 'Solo', 750.00, 100.00, '', '1776123382_1766132084_cf104eb2-348a-4ca9-a7b1-5a81c79ca072.jpg', '2026-04-13 23:36:22'),
(4, 'double', 'Double', 450.00, 100.00, '', '1776123417_1766132161_a64acb99-c96e-424d-9198-b23eac0e178b.jpg', '2026-04-13 23:36:57'),
(5, 'double', 'Double', 1000.00, 100.00, '', '1776123463_1767846773_9db945b9-5701-4880-b69f-2f226cfb9653 (1).jpg', '2026-04-13 23:37:43'),
(6, 'Barkadahan', 'Barkadahan', 250.00, 100.00, '', '1776147649_1766132134_0d1376b6-f838-479e-9c9d-91beed402cdd.jpg', '2026-04-14 06:20:49'),
(7, 'B100ARKADAHAN', 'Barkadahan', 250.00, 100.00, 'per head', '1776147822_1766132148_41116a30-5e25-41a6-9206-245cc8677e66.jpg', '2026-04-14 06:23:42'),
(8, 'SDAA', 'Family', 250.00, 100.00, '', '1776148024_1767846831_41116a30-5e25-41a6-9206-245cc8677e66.jpg', '2026-04-14 06:27:04'),
(9, 'dsad', 'Barkadahan', 250.00, 100.00, 'nindut bembangan', '1776154759_1767846831_41116a30-5e25-41a6-9206-245cc8677e66.jpg', '2026-04-14 08:19:19');

-- --------------------------------------------------------

--
-- Table structure for table `site_contents`
--

CREATE TABLE `site_contents` (
  `id` int(11) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `meta_key` varchar(255) NOT NULL,
  `meta_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`, `updated_at`) VALUES
(1, 'home_title', 'CONVENTION HALL & HOTEL MANAGEMENT', '2026-04-19 01:51:55'),
(2, 'home_subtitle', 'Experience comfort, elegance, and world-class service', '2026-04-19 01:51:55'),
(3, 'about_img', 'assets/img/site/about_image_1776122724.jpg', '2026-04-13 23:25:24'),
(4, 'about_desc', 'Welcome to our hotel, where comfort meets convenience. Whether you’re traveling solo, with family, or with friends, we provide a wide range of accommodations and services designed to make your stay truly memorable. From modern rooms to cozy corners, every detail is crafted with your comfort in mind.\r\n          ', '2026-04-13 23:25:24'),
(5, 'about_features', 'Spacious Family Rooms perfect for the whole family, complete with modern amenities.\r\n             Cozy Double Rooms for couples or friends seeking privacy and comfort.\r\n             Fun Barkadahan Rooms ideal for groups on a budget, designed for a lively stay.\r\n             Free high-speed Wi-Fi available throughout the hotel to keep you connected.\r\n             24/7 customer service to assist you anytime during your stay.\r\n             Delicious meals and beverages from our in-house restaurant, catering to all tastes.\r\n             Convenient parking and easy access to local attractions.\r\n          ', '2026-04-13 23:25:24'),
(6, 'about_footer_text', ' Our hotel is designed for relaxation and convenience. Enjoy modern amenities, clean and comfortable rooms, and a welcoming atmosphere that feels like home. We aim to provide a seamless experience that makes every visit memorable and enjoyable.\r\n          ', '2026-04-13 23:25:24'),
(7, 'mission', ' Our mission is to provide exceptional hospitality and event management services that\r\n      create meaningful and memorable experiences for our guests. We are dedicated to offering\r\n      comfortable accommodations, modern facilities, and well-maintained convention spaces\r\n      that cater to a wide range of events, from corporate meetings to social gatherings.\r\n\r\n      We strive to deliver excellent customer service through professionalism, attention to\r\n      detail, and a genuine commitment to guest satisfaction. By continuously improving our\r\n      services, embracing innovation, and maintaining high standards of quality, we aim to\r\n      build lasting relationships with our clients and become a trusted name in the hospitality\r\n      industry.', '2026-04-13 23:25:24'),
(8, 'vision', ' Our vision is to become a leading and highly respected convention hall and hotel,\r\nrecognized for excellence in hospitality, innovation, and service quality. We aspire to\r\nbe the preferred destination for guests seeking comfort, elegance, and reliability in\r\nboth accommodation and event management.\r\n\r\nWe envision a future where our establishment sets the benchmark for outstanding guest\r\nexperiences by combining modern facilities, dedicated staff, and a welcoming\r\nenvironment. Through continuous growth, sustainable practices, and a passion for service,\r\nwe aim to contribute positively to the community and the tourism industry while achieving\r\nlong-term success and customer loyalty.', '2026-04-13 23:25:24'),
(9, 'contact_phone', '+63 912 345 6789', '2026-04-13 16:41:24'),
(10, 'contact_email', 'waterfalls@gmail.com', '2026-04-19 01:51:55'),
(11, 'address', 'Bhaga, Lapuyan, Zamboanga del Sur', '2026-04-13 16:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `created_at`) VALUES
(19, 'nilo@gmail.com', '$2y$10$dwtf25QNMmGAHkRB04BG9uYQczrlmABYkQbSBa/LgyeFwMN4Mznj6', 'nilo', '2026-04-15 01:01:25'),
(20, '4', '$2y$10$Egrdo.NsX2zYt4/pKMcMse2C98gFAmy.UeczstHy3ZC/PoFp/9Sii', 'radjie ventura', '2026-04-16 11:16:49'),
(21, 'ramz', '$2y$10$5EnU9kXPbh5jG5otS7OrFeLSxJlw1.7msfqpGV8mE8Etpe47MNCKC', 'ram', '2026-04-16 11:17:29'),
(22, 'maica@gmail.com', '$2y$10$eCuj.7nNLOmzC.TJ44uDE.8uoLG.5SvcWHwKGxT8yaTYXjFnsa9De', 'maica bantal', '2026-04-19 03:26:37'),
(23, 'rads@gmail.com', '$2y$10$.W.WiAvpcKXG38AnseNHUuVtd8ryDBMlSsyxt.al5mSYdrVjvsxQa', 'radjie ventura', '2026-04-19 03:41:26'),
(24, 'maicas@gmail.com', '$2y$10$0hZlCsAqbdH45HeCgYs1zu7KPmtp1RiYS445DDeYEAzQ6VYwMSJ2O', 'maica bantal', '2026-04-19 03:43:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_info`
--
ALTER TABLE `about_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `chefs`
--
ALTER TABLE `chefs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_customers`
--
ALTER TABLE `food_customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_order` (`customer_id`,`food_name`,`status`);

--
-- Indexes for table `food_users`
--
ALTER TABLE `food_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_categories`
--
ALTER TABLE `menu_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `room_categories`
--
ALTER TABLE `room_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_contents`
--
ALTER TABLE `site_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meta_key` (`meta_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_info`
--
ALTER TABLE `about_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `chefs`
--
ALTER TABLE `chefs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_customers`
--
ALTER TABLE `food_customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food_orders`
--
ALTER TABLE `food_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `food_users`
--
ALTER TABLE `food_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `menu_categories`
--
ALTER TABLE `menu_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_categories`
--
ALTER TABLE `room_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `site_contents`
--
ALTER TABLE `site_contents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `room_categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
