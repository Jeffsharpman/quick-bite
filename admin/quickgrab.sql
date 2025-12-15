-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 02:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quickgrab`
--

-- --------------------------------------------------------

--
-- Table structure for table `addons`
--

CREATE TABLE `addons` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text DEFAULT 'default-addon.jpg',
  `branch_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addons`
--

INSERT INTO `addons` (`id`, `restaurant_id`, `name`, `price`, `image`, `branch_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'malt', 1200.00, 'default-addon.jpg', NULL, '2025-12-07 22:37:36', '2025-12-07 22:37:36');

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `street` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip_code` varchar(50) DEFAULT NULL,
  `country` varchar(255) DEFAULT 'Nigeria',
  `is_default` tinyint(1) DEFAULT 0,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `street`, `city`, `state`, `zip_code`, `country`, `is_default`, `title`, `created_at`, `updated_at`) VALUES
(1, 6, '9 idera street agbede olorogbo', 'ikorodu', 'Lagos', '104214', 'Nigeria', 1, 'home', '2025-12-07 23:02:30', '2025-12-07 23:02:30');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` text DEFAULT 'default-banner.jpg',
  `link` varchar(255) DEFAULT NULL,
  `position` enum('homepage','menu','order') DEFAULT 'homepage',
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(50) NOT NULL,
  `zip_code` varchar(20) NOT NULL,
  `country` varchar(100) DEFAULT 'NIGERIA',
  `phone_number` varchar(20) NOT NULL,
  `cover_image` text DEFAULT 'default-branch.jpg',
  `email` varchar(255) DEFAULT NULL,
  `manager_name` varchar(100) DEFAULT NULL,
  `opening_hours` text DEFAULT NULL,
  `seating_capacity` int(11) DEFAULT NULL,
  `restaurant_id` int(11) NOT NULL,
  `has_drive_thru` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `established_date` date DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`, `address_line1`, `address_line2`, `city`, `state`, `zip_code`, `country`, `phone_number`, `cover_image`, `email`, `manager_name`, `opening_hours`, `seating_capacity`, `restaurant_id`, `has_drive_thru`, `is_active`, `established_date`, `last_updated`) VALUES
(1, 'victorial island', 'main land', '', 'ikeja', 'Lagos', '104214', 'NIGERIA', '07941896844', '1765147159_joshua-earle-X_roZ7toBJY-unsplash.jpg', 'jeffjohnson@gmail.com', 'jeff johnson', '9:00', 10, 1, 0, 1, '2025-12-07', '2025-12-07 22:39:19');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `restaurant_id`, `name`, `description`, `icon`, `created_at`, `updated_at`) VALUES
(1, 1, 'local dish', 'your local dish', 'fa-pizza-slice', '2025-12-07 22:32:00', '2025-12-07 22:32:00'),
(2, 1, 'pizza', 'crunchy', 'fa-pizza-slice', '2025-12-07 22:33:14', '2025-12-07 22:33:14');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order` decimal(10,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT 1,
  `used_count` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bio` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `loyalty_points` int(11) DEFAULT 0,
  `preferred_branch_id` int(11) DEFAULT NULL,
  `preferred_payment_method` enum('card','bank_transfer','online','cash_on_delivery') DEFAULT 'cash_on_delivery',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `error_logs`
--

CREATE TABLE `error_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `error_logs`
--

INSERT INTO `error_logs` (`id`, `user_id`, `action`, `description`, `created_at`) VALUES
(1, 6, 'Order Failed', 'Cart total: 1870', '2025-12-07 23:02:36'),
(2, 6, 'Order Failed', 'Cart total: 1870', '2025-12-07 23:02:45'),
(3, 6, 'Order Failed', 'Cart total: 1870', '2025-12-07 23:02:58'),
(4, 6, 'Order Failed', 'Cart total: 1870', '2025-12-07 23:03:44'),
(5, 6, 'Order Failed', 'Cart total: 4320', '2025-12-07 23:06:52'),
(6, NULL, 'Signup Error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:06:55'),
(7, NULL, 'Signup Error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:06:58'),
(8, 6, 'Order Failed', 'Cart total: 4320', '2025-12-07 23:07:18'),
(9, 6, 'Order Failed', 'Cart total: 4320', '2025-12-07 23:07:24'),
(10, NULL, 'Signup Error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:10:52'),
(11, 6, 'Order Failed', 'Cart total: 4320', '2025-12-07 23:15:16'),
(12, NULL, 'initialize error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:15:28'),
(13, NULL, 'initialize error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:16:41'),
(14, NULL, 'initialize error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:17:45'),
(15, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-07 23:58:28'),
(16, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-07 23:58:30'),
(17, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-07 23:58:39'),
(18, NULL, 'initialize error', 'Field \'order_id\' is required. From IP: ::1', '2025-12-07 23:58:47'),
(19, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:06:30'),
(20, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:06:35'),
(21, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:08:18'),
(22, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:08:32'),
(23, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:16:21'),
(24, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:16:26'),
(25, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:16:30'),
(26, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:16:32'),
(27, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:21:35'),
(28, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:21:37'),
(29, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:21:39'),
(30, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:21:42'),
(31, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:21:48'),
(32, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:21:50'),
(33, 6, 'COD Order Failed', 'Failed to create order. Please try again.', '2025-12-08 00:27:05'),
(34, 6, 'Paystack Init Failed', 'Failed to create order', '2025-12-08 00:27:08');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `stock_level` decimal(10,2) DEFAULT 0.00,
  `low_threshold` decimal(10,2) DEFAULT 0.00,
  `supplier` varchar(255) DEFAULT NULL,
  `branch_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`id`, `restaurant_id`, `name`, `unit`, `stock_level`, `low_threshold`, `supplier`, `branch_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'salt', '0', 100.00, 10.00, '', 1, '2025-12-08 01:25:42', '2025-12-08 01:25:42');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action`, `description`, `created_at`) VALUES
(1, 1, 'admin Super Admin Loggedin', 'Loggedin: from IP: ::1', '2025-12-07 21:57:56'),
(2, 2, 'Restaurant Creation', 'New Restaurant created: from IP: ::1', '2025-12-07 22:02:46'),
(3, 2, 'restaurant_owner Mama&amp;#039;s Kitchen Loggedin', 'Loggedin: from IP: ::1', '2025-12-07 22:10:05'),
(4, NULL, 'Branch Added', 'Added branch: victorial island (ID: 1)', '2025-12-07 22:39:19'),
(5, 3, 'Manager Creation', 'New Manager created: from IP: ::1', '2025-12-07 22:39:48'),
(6, 3, 'branch_manager jeff johnson Loggedin', 'Loggedin: from IP: ::1', '2025-12-07 22:40:03'),
(7, 4, 'Staff Creation', 'New Staff created: from IP: ::1', '2025-12-07 22:40:45'),
(8, 5, 'Rider Creation', 'New Rider created: from IP: ::1', '2025-12-07 22:41:14'),
(9, 6, 'User Registered', 'New account created: from IP: ::1', '2025-12-07 22:41:35'),
(10, 6, 'User Tunde Adebayo Loggedin', 'Loggedin: tunde@gmail.com from IP: ::1', '2025-12-07 22:41:45'),
(11, 6, 'Order Created', 'Order #QB202512081203AB | Total: ₦4,320.00', '2025-12-08 00:47:05'),
(12, 6, 'Order Created', 'Order #QB20251208621048 | Total: ₦2,850.00', '2025-12-08 00:49:59'),
(13, 6, 'Order Created', 'Order #QB20251208D25239 | Total: ₦10,200.00', '2025-12-08 00:50:25'),
(14, 6, 'Order Created', 'Order #QB2025120889A8E1 | Total: ₦1,870.00', '2025-12-08 00:54:17'),
(15, 6, 'Order Created', 'Order #QB20251208FF30B0 | Total: ₦1,870.00', '2025-12-08 00:55:01'),
(16, 1, 'admin Super Admin Loggedin', 'Loggedin: from IP: ::1', '2025-12-08 00:56:01'),
(17, 6, 'User Tunde Adebayo Loggedin', 'Loggedin: tunde@gmail.com from IP: ::1', '2025-12-08 00:56:59'),
(18, 6, 'Order Created', 'Order #QB20251208C72BE0 | Total: ₦1,870.00', '2025-12-08 00:57:05'),
(19, 6, 'Order Created', 'Order #QB202512083349AA | Total: ₦1,870.00', '2025-12-08 00:59:35'),
(20, 6, 'Order Created', 'Order #QB202512081F06FB | Total: ₦1,870.00', '2025-12-08 01:00:00'),
(21, 6, 'Order Created', 'Order #QB20251208003AB2 | Total: ₦1,870.00', '2025-12-08 01:02:40'),
(22, 6, 'Order Created', 'Order #QB202512085048C4 | Total: ₦1,870.00', '2025-12-08 01:05:22'),
(23, 6, 'Order Created', 'Order #QB202512082BC1DD | Total: ₦1,870.00', '2025-12-08 01:06:29'),
(24, 6, 'Order Created', 'Order #QB202512083ABC5A | Total: ₦1,870.00', '2025-12-08 01:07:36'),
(25, 6, 'Order Created', 'Order #QB20251208397547 | Total: ₦1,870.00', '2025-12-08 01:09:42'),
(26, 6, 'Order Created', 'Order #QB20251208B2DEFE | Total: ₦7,260.00', '2025-12-08 01:11:06'),
(27, 6, 'Order Created', 'Order #QB202512080E660E | Total: ₦7,260.00', '2025-12-08 01:11:40'),
(28, 6, 'Order Created', 'Order #QB202512085542AF | Total: ₦7,260.00', '2025-12-08 01:13:25'),
(29, 4, 'staff mary jane Loggedin', 'Loggedin: from IP: ::1', '2025-12-08 01:15:38'),
(30, 3, 'branch_manager jeff johnson Loggedin', 'Loggedin: from IP: ::1', '2025-12-08 01:28:20'),
(31, 5, 'rider kingsley Loggedin', 'Loggedin: from IP: ::1', '2025-12-08 01:28:35'),
(32, 4, 'staff mary jane Loggedin', 'Loggedin: from IP: ::1', '2025-12-08 02:02:55'),
(33, 5, 'rider kingsley Loggedin', 'Loggedin: from IP: ::1', '2025-12-08 02:11:54'),
(34, 6, 'User Tunde Adebayo Loggedin', 'Loggedin: tunde@gmail.com from IP: ::1', '2025-12-10 21:48:27'),
(35, 6, 'User Tunde Adebayo Loggedin', 'Loggedin: tunde@gmail.com from IP: ::1', '2025-12-10 21:50:03'),
(36, 6, 'User Tunde Adebayo Loggedin', 'Loggedin: tunde@gmail.com from IP: ::1', '2025-12-11 19:10:20'),
(37, 6, 'Order Created', 'Order #QB20251211D00236 | Total: ₦2,850.00', '2025-12-11 19:12:46'),
(38, 6, 'Order Created', 'Order #QB20251211DA16F7 | Total: ₦1,870.00', '2025-12-11 19:12:53');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text DEFAULT 'default-menu.jpg',
  `ingredients` text DEFAULT NULL,
  `allergens` text DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `delivery_time` varchar(20) DEFAULT '25-35 min',
  `veg` tinyint(1) DEFAULT 1,
  `trending` tinyint(1) DEFAULT 0,
  `popular` tinyint(1) DEFAULT 0,
  `favorite` tinyint(1) DEFAULT 0,
  `branch_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `restaurant_id`, `category_id`, `name`, `description`, `price`, `image`, `ingredients`, `allergens`, `active`, `delivery_time`, `veg`, `trending`, `popular`, `favorite`, `branch_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Pepperoni Pizza', 'crunchy', 2000.00, 'dish_1765146895_6445.jpg', '', '', 1, '25-35 min', 1, 0, 0, 0, NULL, '2025-12-07 22:33:47', '2025-12-07 22:34:55'),
(2, 1, 2, 'Pepperoni spicy', 'tasty', 1200.00, 'dish_1765147030_8813.jpg', NULL, NULL, 1, '25-35 min', 1, 0, 0, 0, NULL, '2025-12-07 22:37:10', '2025-12-07 22:37:10');

-- --------------------------------------------------------

--
-- Table structure for table `menu_addons`
--

CREATE TABLE `menu_addons` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `addon_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `address_id` int(11) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 0.00,
  `platform_fee` decimal(10,2) DEFAULT 0.00,
  `vat` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `coupon_code` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `paystack_ref` varchar(100) DEFAULT NULL,
  `payment_method` enum('card','bank_transfer','cash_on_delivery','online') NOT NULL,
  `status` enum('pending_payment','payment_completed','pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled','failed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rider_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `restaurant_id`, `branch_id`, `address_id`, `delivery_fee`, `platform_fee`, `vat`, `discount_amount`, `coupon_code`, `total_amount`, `grand_total`, `amount_paid`, `paystack_ref`, `payment_method`, `status`, `notes`, `created_at`, `updated_at`, `rider_id`) VALUES
(1, 'QB202512081203AB', 6, 1, 1, 1, 400.00, 480.00, 240.00, 0.00, NULL, 4320.00, 4320.00, 0.00, NULL, 'cash_on_delivery', 'delivered', NULL, '2025-12-08 00:47:05', '2025-12-08 01:48:11', 2),
(2, 'QB20251208621048', 6, 1, 1, 1, 400.00, 300.00, 150.00, 0.00, NULL, 2850.00, 2850.00, 0.00, NULL, 'cash_on_delivery', 'delivered', NULL, '2025-12-08 00:49:59', '2025-12-08 01:48:13', 2),
(3, 'QB20251208D25239', 6, 1, 1, 1, 400.00, 1200.00, 600.00, 0.00, NULL, 10200.00, 10200.00, 0.00, NULL, 'cash_on_delivery', 'delivered', NULL, '2025-12-08 00:50:25', '2025-12-08 01:48:25', 2),
(4, 'QB2025120889A8E1', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155257_b49a9e0da6', 'online', 'ready', NULL, '2025-12-08 00:54:17', '2025-12-08 02:10:49', NULL),
(5, 'QB20251208FF30B0', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155301_90aea8275e', 'online', 'ready', NULL, '2025-12-08 00:55:01', '2025-12-08 02:10:50', NULL),
(6, 'QB20251208C72BE0', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155425_0229d7da9d', 'online', 'ready', NULL, '2025-12-08 00:57:05', '2025-12-08 02:03:25', NULL),
(7, 'QB202512083349AA', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155575_4d41d0fc24', 'online', 'ready', NULL, '2025-12-08 00:59:35', '2025-12-08 02:03:35', NULL),
(8, 'QB202512081F06FB', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155600_d77d32f521', 'online', 'ready', NULL, '2025-12-08 01:00:00', '2025-12-08 02:03:33', NULL),
(9, 'QB20251208003AB2', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155760_087bda1676', 'online', 'out_for_delivery', NULL, '2025-12-08 01:02:40', '2025-12-08 02:22:07', 5),
(10, 'QB202512085048C4', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155922_60b10bfdc31c', 'online', 'ready', NULL, '2025-12-08 01:05:22', '2025-12-08 02:03:28', NULL),
(11, 'QB202512082BC1DD', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765155989_82978d32837e', 'online', 'ready', NULL, '2025-12-08 01:06:29', '2025-12-08 02:03:25', NULL),
(12, 'QB202512083ABC5A', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 0.00, 'QB_1765156056_c8fd330c634d', 'online', 'ready', NULL, '2025-12-08 01:07:36', '2025-12-08 02:03:31', NULL),
(13, 'QB20251208397547', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 1870.00, 'QB_1765156182_1be5807134c0', 'online', 'delivered', NULL, '2025-12-08 01:09:42', '2025-12-08 01:48:05', 2),
(14, 'QB20251208B2DEFE', 6, 1, 1, 1, 400.00, 840.00, 420.00, 0.00, NULL, 7260.00, 7260.00, 0.00, 'QB_1765156266_358cfe64d7c2', 'online', 'ready', NULL, '2025-12-08 01:11:06', '2025-12-08 02:03:30', NULL),
(15, 'QB202512080E660E', 6, 1, 1, 1, 400.00, 840.00, 420.00, 0.00, NULL, 7260.00, 7260.00, 0.00, 'QB_1765156300_5850deea0ea2', 'online', 'ready', NULL, '2025-12-08 01:11:40', '2025-12-08 02:03:27', NULL),
(16, 'QB202512085542AF', 6, 1, 1, 1, 400.00, 840.00, 420.00, 0.00, NULL, 7260.00, 7260.00, 7260.00, 'QB_1765156405_67cf996ab546', 'online', 'out_for_delivery', NULL, '2025-12-08 01:13:25', '2025-12-08 01:37:52', 5),
(17, 'QB20251211D00236', 6, 1, 1, 1, 400.00, 300.00, 150.00, 0.00, NULL, 2850.00, 2850.00, 0.00, NULL, 'cash_on_delivery', 'pending', NULL, '2025-12-11 19:12:46', '2025-12-11 19:12:46', NULL),
(18, 'QB20251211DA16F7', 6, 1, 1, 1, 400.00, 180.00, 90.00, 0.00, NULL, 1870.00, 1870.00, 1870.00, 'QB_1765480373_a7ec690d8213', 'online', 'payment_completed', NULL, '2025-12-11 19:12:53', '2025-12-11 19:13:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_coupons`
--

CREATE TABLE `order_coupons` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `quantity`, `price`, `subtotal`, `created_at`) VALUES
(1, 1, 2, 1, 1200.00, 1200.00, '2025-12-08 00:47:05'),
(2, 1, 1, 1, 2000.00, 2000.00, '2025-12-08 00:47:05'),
(3, 2, 1, 1, 2000.00, 2000.00, '2025-12-08 00:49:59'),
(4, 3, 1, 4, 2000.00, 8000.00, '2025-12-08 00:50:25'),
(5, 4, 2, 1, 1200.00, 1200.00, '2025-12-08 00:54:17'),
(6, 5, 2, 1, 1200.00, 1200.00, '2025-12-08 00:55:01'),
(7, 6, 2, 1, 1200.00, 1200.00, '2025-12-08 00:57:05'),
(8, 7, 2, 1, 1200.00, 1200.00, '2025-12-08 00:59:35'),
(9, 8, 2, 1, 1200.00, 1200.00, '2025-12-08 01:00:00'),
(10, 9, 2, 1, 1200.00, 1200.00, '2025-12-08 01:02:40'),
(11, 10, 2, 1, 1200.00, 1200.00, '2025-12-08 01:05:22'),
(12, 11, 2, 1, 1200.00, 1200.00, '2025-12-08 01:06:29'),
(13, 12, 2, 1, 1200.00, 1200.00, '2025-12-08 01:07:36'),
(14, 13, 2, 1, 1200.00, 1200.00, '2025-12-08 01:09:42'),
(15, 14, 2, 3, 1200.00, 3600.00, '2025-12-08 01:11:06'),
(16, 14, 1, 1, 2000.00, 2000.00, '2025-12-08 01:11:06'),
(17, 15, 2, 3, 1200.00, 3600.00, '2025-12-08 01:11:40'),
(18, 15, 1, 1, 2000.00, 2000.00, '2025-12-08 01:11:40'),
(19, 16, 2, 3, 1200.00, 3600.00, '2025-12-08 01:13:25'),
(20, 16, 1, 1, 2000.00, 2000.00, '2025-12-08 01:13:25'),
(21, 17, 1, 1, 2000.00, 2000.00, '2025-12-11 19:12:46'),
(22, 18, 2, 1, 1200.00, 1200.00, '2025-12-11 19:12:53');

-- --------------------------------------------------------

--
-- Table structure for table `order_item_addons`
--

CREATE TABLE `order_item_addons` (
  `id` int(11) NOT NULL,
  `order_item_id` int(11) NOT NULL,
  `addon_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('card','bank_transfer') NOT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`details`)),
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint(20) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gateway_reference` varchar(100) NOT NULL,
  `gateway` varchar(50) NOT NULL DEFAULT 'paystack',
  `amount` decimal(10,2) NOT NULL,
  `currency` char(3) DEFAULT 'NGN',
  `payment_method` varchar(50) DEFAULT 'card',
  `status` enum('pending','success','failed','abandoned','cancelled','refunded') DEFAULT 'pending',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `order_id`, `user_id`, `gateway_reference`, `gateway`, `amount`, `currency`, `payment_method`, `status`, `payload`, `metadata`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 4, 6, 'QB_1765155257_b49a9e0da6', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 00:54:17', '2025-12-08 00:54:17'),
(2, 5, 6, 'QB_1765155301_90aea8275e', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 00:55:01', '2025-12-08 00:55:01'),
(3, 6, 6, 'QB_1765155425_0229d7da9d', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 00:57:05', '2025-12-08 00:57:05'),
(4, 7, 6, 'QB_1765155575_4d41d0fc24', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 00:59:35', '2025-12-08 00:59:35'),
(5, 8, 6, 'QB_1765155600_d77d32f521', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:00:00', '2025-12-08 01:00:00'),
(6, 9, 6, 'QB_1765155760_087bda1676', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:02:40', '2025-12-08 01:02:40'),
(7, 10, 6, 'QB_1765155922_60b10bfdc31c', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:05:22', '2025-12-08 01:05:22'),
(8, 11, 6, 'QB_1765155989_82978d32837e', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:06:29', '2025-12-08 01:06:29'),
(9, 12, 6, 'QB_1765156056_c8fd330c634d', 'paystack', 1870.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:07:36', '2025-12-08 01:07:36'),
(10, 13, 6, 'QB_1765156182_1be5807134c0', 'paystack', 1870.00, 'NGN', 'card_visa', 'success', '{\"id\":5613908232,\"domain\":\"test\",\"status\":\"success\",\"reference\":\"QB_1765156182_1be5807134c0\",\"receipt_number\":null,\"amount\":187000,\"message\":null,\"gateway_response\":\"Successful\",\"paid_at\":\"2025-12-08T01:09:49.000Z\",\"created_at\":\"2025-12-08T01:09:43.000Z\",\"channel\":\"card\",\"currency\":\"NGN\",\"ip_address\":\"102.89.82.238\",\"metadata\":{\"order_id\":\"13\",\"user_id\":\"6\",\"cancel_action\":\"https:\\/\\/localhost\\/checkout.php\",\"referrer\":\"http:\\/\\/localhost\\/\"},\"log\":{\"start_time\":1765156187,\"time_spent\":3,\"attempts\":1,\"errors\":0,\"success\":true,\"mobile\":false,\"input\":[],\"history\":[{\"type\":\"action\",\"message\":\"Attempted to pay with card\",\"time\":3},{\"type\":\"success\",\"message\":\"Successfully paid with card\",\"time\":3}]},\"fees\":2805,\"fees_split\":null,\"authorization\":{\"authorization_code\":\"AUTH_56reqmo1nj\",\"bin\":\"408408\",\"last4\":\"4081\",\"exp_month\":\"12\",\"exp_year\":\"2030\",\"channel\":\"card\",\"card_type\":\"visa \",\"bank\":\"TEST BANK\",\"country_code\":\"NG\",\"brand\":\"visa\",\"reusable\":true,\"signature\":\"SIG_pKME5dAqxcq0Mm1dZBoP\",\"account_name\":null,\"receiver_bank_account_number\":null,\"receiver_bank\":null},\"customer\":{\"id\":323374683,\"first_name\":null,\"last_name\":null,\"email\":\"tunde@gmail.com\",\"customer_code\":\"CUS_v702ohvo3vdqs4m\",\"phone\":null,\"metadata\":null,\"risk_action\":\"default\",\"international_format_phone\":null},\"plan\":null,\"split\":[],\"order_id\":null,\"paidAt\":\"2025-12-08T01:09:49.000Z\",\"createdAt\":\"2025-12-08T01:09:43.000Z\",\"requested_amount\":187000,\"pos_transaction_data\":null,\"source\":null,\"fees_breakdown\":null,\"connect\":null,\"transaction_date\":\"2025-12-08T01:09:43.000Z\",\"plan_object\":[],\"subaccount\":[]}', NULL, '2025-12-08 01:09:53', '2025-12-08 01:09:42', '2025-12-08 01:09:53'),
(11, 14, 6, 'QB_1765156266_358cfe64d7c2', 'paystack', 7260.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:11:06', '2025-12-08 01:11:06'),
(12, 15, 6, 'QB_1765156300_5850deea0ea2', 'paystack', 7260.00, 'NGN', 'card', 'pending', NULL, NULL, NULL, '2025-12-08 01:11:40', '2025-12-08 01:11:40'),
(13, 16, 6, 'QB_1765156405_67cf996ab546', 'paystack', 7260.00, 'NGN', 'card_visa', 'success', '{\"id\":5613910682,\"domain\":\"test\",\"status\":\"success\",\"reference\":\"QB_1765156405_67cf996ab546\",\"receipt_number\":null,\"amount\":726000,\"message\":null,\"gateway_response\":\"Successful\",\"paid_at\":\"2025-12-08T01:13:33.000Z\",\"created_at\":\"2025-12-08T01:13:27.000Z\",\"channel\":\"card\",\"currency\":\"NGN\",\"ip_address\":\"102.89.82.238\",\"metadata\":{\"order_id\":\"16\",\"user_id\":\"6\",\"cancel_action\":\"https:\\/\\/localhost\\/checkout.php\",\"referrer\":\"http:\\/\\/localhost\\/\"},\"log\":{\"start_time\":1765156411,\"time_spent\":3,\"attempts\":1,\"errors\":0,\"success\":true,\"mobile\":false,\"input\":[],\"history\":[{\"type\":\"action\",\"message\":\"Attempted to pay with card\",\"time\":2},{\"type\":\"success\",\"message\":\"Successfully paid with card\",\"time\":3}]},\"fees\":20890,\"fees_split\":null,\"authorization\":{\"authorization_code\":\"AUTH_b9nk02hgzh\",\"bin\":\"408408\",\"last4\":\"4081\",\"exp_month\":\"12\",\"exp_year\":\"2030\",\"channel\":\"card\",\"card_type\":\"visa \",\"bank\":\"TEST BANK\",\"country_code\":\"NG\",\"brand\":\"visa\",\"reusable\":true,\"signature\":\"SIG_pKME5dAqxcq0Mm1dZBoP\",\"account_name\":null,\"receiver_bank_account_number\":null,\"receiver_bank\":null},\"customer\":{\"id\":323374683,\"first_name\":null,\"last_name\":null,\"email\":\"tunde@gmail.com\",\"customer_code\":\"CUS_v702ohvo3vdqs4m\",\"phone\":null,\"metadata\":null,\"risk_action\":\"default\",\"international_format_phone\":null},\"plan\":null,\"split\":[],\"order_id\":null,\"paidAt\":\"2025-12-08T01:13:33.000Z\",\"createdAt\":\"2025-12-08T01:13:27.000Z\",\"requested_amount\":726000,\"pos_transaction_data\":null,\"source\":null,\"fees_breakdown\":null,\"connect\":null,\"transaction_date\":\"2025-12-08T01:13:27.000Z\",\"plan_object\":[],\"subaccount\":[]}', NULL, '2025-12-08 01:13:36', '2025-12-08 01:13:25', '2025-12-08 01:13:36'),
(14, 18, 6, 'QB_1765480373_a7ec690d8213', 'paystack', 1870.00, 'NGN', 'card_visa', 'success', '{\"id\":5626749459,\"domain\":\"test\",\"status\":\"success\",\"reference\":\"QB_1765480373_a7ec690d8213\",\"receipt_number\":null,\"amount\":187000,\"message\":null,\"gateway_response\":\"Successful\",\"paid_at\":\"2025-12-11T19:13:01.000Z\",\"created_at\":\"2025-12-11T19:12:55.000Z\",\"channel\":\"card\",\"currency\":\"NGN\",\"ip_address\":\"105.113.77.133\",\"metadata\":{\"order_id\":\"18\",\"user_id\":\"6\",\"cancel_action\":\"https:\\/\\/localhost\\/checkout.php\",\"referrer\":\"http:\\/\\/localhost\\/\"},\"log\":{\"start_time\":1765480378,\"time_spent\":3,\"attempts\":1,\"errors\":0,\"success\":true,\"mobile\":false,\"input\":[],\"history\":[{\"type\":\"action\",\"message\":\"Attempted to pay with card\",\"time\":2},{\"type\":\"success\",\"message\":\"Successfully paid with card\",\"time\":3}]},\"fees\":2805,\"fees_split\":null,\"authorization\":{\"authorization_code\":\"AUTH_ugeyujtb98\",\"bin\":\"408408\",\"last4\":\"4081\",\"exp_month\":\"12\",\"exp_year\":\"2030\",\"channel\":\"card\",\"card_type\":\"visa \",\"bank\":\"TEST BANK\",\"country_code\":\"NG\",\"brand\":\"visa\",\"reusable\":true,\"signature\":\"SIG_pKME5dAqxcq0Mm1dZBoP\",\"account_name\":null,\"receiver_bank_account_number\":null,\"receiver_bank\":null},\"customer\":{\"id\":323374683,\"first_name\":null,\"last_name\":null,\"email\":\"tunde@gmail.com\",\"customer_code\":\"CUS_v702ohvo3vdqs4m\",\"phone\":null,\"metadata\":null,\"risk_action\":\"default\",\"international_format_phone\":null},\"plan\":null,\"split\":[],\"order_id\":null,\"paidAt\":\"2025-12-11T19:13:01.000Z\",\"createdAt\":\"2025-12-11T19:12:55.000Z\",\"requested_amount\":187000,\"pos_transaction_data\":null,\"source\":null,\"fees_breakdown\":null,\"connect\":null,\"transaction_date\":\"2025-12-11T19:12:55.000Z\",\"plan_object\":[],\"subaccount\":[]}', NULL, '2025-12-11 19:13:03', '2025-12-11 19:12:53', '2025-12-11 19:13:03');

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `logo` varchar(255) DEFAULT 'default-logo.jpg',
  `cover_image` text DEFAULT 'default-restaurant.jpg',
  `opening_hours` time DEFAULT NULL,
  `closing_hours` time DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 0.00,
  `minimum_order` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','banned') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `owner_id`, `name`, `description`, `address`, `phone_number`, `logo`, `cover_image`, `opening_hours`, `closing_hours`, `delivery_fee`, `minimum_order`, `created_at`, `updated_at`, `status`) VALUES
(1, 2, 'Chicken Republic', 'your food island', '119 victorial island lagos', '09028988919', 'logo_6936002740885.jpg', 'cover_6936002740ac5.jpg', '09:00:00', '21:00:00', 400.00, 2000.00, '2025-12-07 22:31:03', '2025-12-11 21:37:39', 'banned');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `status` enum('pending','approved','declined') DEFAULT 'pending',
  `branch_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_type` enum('string','number','boolean','json','image') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0,
  `encrypted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`, `encrypted`, `created_at`, `updated_at`) VALUES
(1, 'restaurant_name', 'QuickGrab', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(2, 'currency_code', 'NGN', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(3, 'currency_symbol', '₦', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(4, 'support_email', 'oyenuga@quickbite.com', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(5, 'support_phone', '+234 7041898844', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(6, 'address', '9 idera, agbede ikorodu, Lagos, Nigeria', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(7, 'restaurant_commission_rate', '15', 'number', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(8, 'vat_percentage', '7.5', 'number', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:46'),
(9, 'delivery_fee_fixed', '800', 'number', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(10, 'minimum_order_amount', '2000', 'number', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(11, 'paystack_mode', 'test', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(12, 'paystack_public_key', 'sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(13, 'paystack_secret_key', 'sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 01:13:00'),
(14, 'paystack_test_public_key', 'sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(15, 'paystack_test_secret_key', '', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(16, 'enable_delivery', '1', 'boolean', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(17, 'enable_pickup', '1', 'boolean', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(18, 'enable_wallet', '0', 'boolean', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(19, 'maintenance_mode', '0', 'boolean', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-08 00:56:47'),
(20, 'site_logo', 'logo-1765144900.png', 'string', NULL, 0, 0, '2025-12-07 22:01:40', '2025-12-07 22:01:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `status` enum('active','banned') DEFAULT 'active',
  `role` enum('customer','restaurant_owner','branch_manager','staff','rider','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone_number`, `branch_id`, `restaurant_id`, `status`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@quickbite.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08000000000', NULL, NULL, 'active', 'admin', '2025-12-07 21:56:40', '2025-12-07 21:56:40'),
(2, 'Mama&amp;#039;s Kitchen', 'aisha@chickenrepublic.com', '$2y$12$C3/WkpQxA2Gt.BwrG8gfFOtZ4jsSqZFVtPkH2gJ/vJxhm6F0F62Y6', '+2347941896844', NULL, 1, 'active', 'restaurant_owner', '2025-12-07 22:02:46', '2025-12-07 22:02:46'),
(3, 'jeff johnson', 'jeffjohnson1@gmail.com', '$2y$12$lQ9fgTsyNiTGkbWhhtVPkO2zieRKoUfG6QQDzUWSyx4YX0i/h024a', '+2347941896844', 1, 1, 'active', 'branch_manager', '2025-12-07 22:39:48', '2025-12-07 22:39:48'),
(4, 'mary jane', 'staff.vi1@chicken.com', '$2y$12$KKjmDYEMYMUjjww8WjOU6.rWuA15fNw1WODzkUSs5E4f.Gb2SwYZy', '+2347941896844', 1, 1, 'active', 'staff', '2025-12-07 22:40:45', '2025-12-07 22:40:45'),
(5, 'kingsley', 'kingsley@gmail.com', '$2y$12$/VhAP9RW4OYyZ6FvgTxvs.Iggleg4MrsF5EGMe2LxWEjBi0XtfHii', '+2347941896844', 1, 1, 'active', 'rider', '2025-12-07 22:41:14', '2025-12-07 22:41:14'),
(6, 'Tunde Adebayo', 'tunde@gmail.com', '$2y$12$KVq2TJOMHxrPM2YpqYtJ8OGam8O3xHgRpj0mfOS7xCeTPHxO7J2ye', '+2347941896844', NULL, NULL, 'active', 'customer', '2025-12-07 22:41:35', '2025-12-07 22:41:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addons`
--
ALTER TABLE `addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `preferred_branch_id` (`preferred_branch_id`);

--
-- Indexes for table `error_logs`
--
ALTER TABLE `error_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `menu_addons`
--
ALTER TABLE `menu_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_id` (`menu_id`),
  ADD KEY `addon_id` (`addon_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD UNIQUE KEY `paystack_ref` (`paystack_ref`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `restaurant_id` (`restaurant_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `order_coupons`
--
ALTER TABLE `order_coupons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `coupon_id` (`coupon_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `order_item_addons`
--
ALTER TABLE `order_item_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_item_id` (`order_item_id`),
  ADD KEY `addon_id` (`addon_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gateway_reference` (`gateway_reference`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_gateway_ref` (`gateway_reference`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_paid_at` (`paid_at`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `restaurant_id` (`restaurant_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addons`
--
ALTER TABLE `addons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `error_logs`
--
ALTER TABLE `error_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_addons`
--
ALTER TABLE `menu_addons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_coupons`
--
ALTER TABLE `order_coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `order_item_addons`
--
ALTER TABLE `order_item_addons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addons`
--
ALTER TABLE `addons`
  ADD CONSTRAINT `addons_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `addons_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `banners_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `branches`
--
ALTER TABLE `branches`
  ADD CONSTRAINT `branches_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupons`
--
ALTER TABLE `coupons`
  ADD CONSTRAINT `coupons_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `coupons_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`preferred_branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `customers_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `error_logs`
--
ALTER TABLE `error_logs`
  ADD CONSTRAINT `error_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ingredients_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `menu_ibfk_3` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `menu_addons`
--
ALTER TABLE `menu_addons`
  ADD CONSTRAINT `menu_addons_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_addons_ibfk_2` FOREIGN KEY (`addon_id`) REFERENCES `addons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_coupons`
--
ALTER TABLE `order_coupons`
  ADD CONSTRAINT `order_coupons_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_coupons_ibfk_2` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_item_addons`
--
ALTER TABLE `order_item_addons`
  ADD CONSTRAINT `order_item_addons_ibfk_1` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_item_addons_ibfk_2` FOREIGN KEY (`addon_id`) REFERENCES `addons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD CONSTRAINT `payment_methods_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_payment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD CONSTRAINT `restaurants_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reviews_ibfk_4` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reviews_ibfk_5` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
