-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 04:12 PM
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
-- Database: `souta_thriftshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Clothing', 'Vintage and pre-loved clothing items', '2026-02-16 13:56:28'),
(2, 'Accessories', 'Bags, jewelry, watches, and other accessories', '2026-02-16 13:56:28'),
(3, 'Footwear', 'Shoes, boots, sandals, and sneakers', '2026-02-16 13:56:28'),
(4, 'Electronics', 'Phones, gadgets, and electronic devices', '2026-02-16 13:56:28'),
(5, 'Books', 'Pre-owned books and magazines', '2026-02-16 13:56:28'),
(6, 'Home Decor', 'Furniture, decorations, and household items', '2026-02-16 13:56:28'),
(7, 'Toys & Games', 'Pre-loved toys, games, and collectibles', '2026-02-16 13:56:28'),
(8, 'Sports & Fitness', 'Sports equipment and fitness gear', '2026-02-16 13:56:28'),
(9, 'Beauty & Health', 'Cosmetics, skincare, and health products', '2026-02-16 13:56:28'),
(10, 'Other', 'Miscellaneous items', '2026-02-16 13:56:28');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 'LLoyd Labrado', 'mjell217@gmail.com', 'sdsds', 'sdsd', 0, '2026-02-16 14:11:01'),
(2, 'Mark Jell Geolin', 'mjell217@gmail.com', 'Order', 'I want to resell of your thrifts', 0, '2026-02-16 14:20:13'),
(3, 'Mark Jell Geolin', 'mjell217@gmail.com', 'Order', 'I want to resell of your thrifts', 0, '2026-02-16 14:20:19');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `condition_status` enum('Excellent','Good','Fair','Poor') DEFAULT 'Good',
  `image_url` varchar(500) DEFAULT NULL,
  `status` enum('pending','approved','rejected','sold') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `user_id`, `category_id`, `title`, `description`, `price`, `condition_status`, `image_url`, `status`, `approved_by`, `approved_at`, `rejection_reason`, `views`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'balo', 'yehey', 100.00, 'Poor', 'uploads/items/item_2_1771250734_6993242ee29cd.png', 'approved', 1, '2026-02-16 22:13:50', NULL, 0, '2026-02-16 14:05:34', '2026-02-16 14:13:50'),
(2, 2, 2, 'balo', 'yehey', 100.00, 'Poor', 'uploads/items/item_2_1771250736_69932430709af.png', 'rejected', NULL, NULL, 'badiha wani lami', 0, '2026-02-16 14:05:36', '2026-02-16 14:13:30'),
(3, 2, 2, 'balo', 'yehey', 100.00, 'Poor', 'uploads/items/item_2_1771250736_6993243092d71.png', 'rejected', NULL, NULL, 'fs', 0, '2026-02-16 14:05:36', '2026-02-16 14:13:35'),
(4, 2, 2, 'balo', 'yehey', 100.00, 'Poor', 'uploads/items/item_2_1771250736_69932430b5e1d.png', 'rejected', NULL, NULL, 'ds', 0, '2026-02-16 14:05:36', '2026-02-16 14:13:41'),
(5, 2, 2, 'balo', 'yehey', 100.00, 'Poor', 'uploads/items/item_2_1771250736_69932430d8c17.png', 'rejected', NULL, NULL, 'sdds', 0, '2026-02-16 14:05:36', '2026-02-16 14:13:46'),
(6, 1, 9, 'sadasd', 'asdsadsa', 200.00, 'Good', 'uploads/items/item_1_1771251267_699326438754d.png', 'approved', 1, '2026-02-16 15:14:27', NULL, 0, '2026-02-16 14:14:27', '2026-02-16 14:14:27'),
(7, 2, 4, 'sd', 'asdas200', 200.00, 'Good', 'uploads/items/item_2_1771251519_6993273f025e1.png', 'pending', NULL, NULL, NULL, 0, '2026-02-16 14:18:39', '2026-02-16 14:18:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `profile_picture` varchar(500) DEFAULT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_admin` tinyint(1) DEFAULT 0,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `full_name`, `contact_number`, `profile_picture`, `verification_code`, `is_verified`, `is_admin`, `reset_token`, `reset_token_expiry`, `created_at`, `updated_at`) VALUES
(1, 'souta.co@admin.com', '$2y$10$.9jnIe5mKH0PQTcjbN08fuyAdEzc6cHomlNk8PiSSRWaxjb1GEyWa', 'Admin', '+63 000 000 0000', NULL, NULL, 1, 1, NULL, NULL, '2026-02-16 13:56:28', '2026-02-16 14:40:30'),
(2, 'mjell217@gmail.com', '$2y$10$DGJw0x6ok0we3Lab.bkywOX/HmY4yPKZgtP5S0Z8QA1J3Wdgp4.sC', 'Mark Jell', '0974328593247', 'uploads/profiles/profile_2_1771252971.png', NULL, 1, 0, '960002', '2026-02-16 16:03:17', '2026-02-16 14:04:20', '2026-02-16 14:48:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_items_status` (`status`),
  ADD KEY `idx_items_user` (`user_id`),
  ADD KEY `idx_items_category` (`category_id`),
  ADD KEY `idx_items_created` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_verification` (`verification_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `items_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `items_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
