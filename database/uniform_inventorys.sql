-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 09:49 AM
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
-- Database: `uniform_inventorys`
--

-- --------------------------------------------------------

--
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` int(11) NOT NULL,
  `uniform_id` int(11) NOT NULL,
  `action_type` enum('add','update','delete','issue','return') NOT NULL,
  `quantity_change` int(11) NOT NULL,
  `previous_quantity` int(11) NOT NULL,
  `new_quantity` int(11) NOT NULL,
  `performed_by` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `updated_at`, `updated_by`) VALUES
(1, 'school_name', 'Cagayan De Oro College', '2025-12-27 08:41:48', 1),
(2, 'school_motto', 'PRO DEO ET HUMANITATE', '2025-12-27 08:41:48', 1),
(3, 'school_founded', '1948', '2025-12-27 08:41:48', 1),
(4, 'school_address', 'Max Suniel St. Carmen, Cagayan de Oro City, Misamis Oriental, Philippines 9000', '2025-12-27 08:41:48', 1),
(5, 'school_logo', 'school_logo_1766824908.png', '2025-12-27 08:41:48', 1),
(6, 'favicon', 'favicon_1766824908.png', '2025-12-27 08:41:48', 1),
(7, 'organization_name', 'PHINMA EDUCATION', '2025-12-27 08:41:48', 1),
(8, 'organization_tagline', 'MAKING LIVES BETTER THROUGH EDUCATION', '2025-12-27 08:41:48', 1);

-- --------------------------------------------------------

--
-- Table structure for table `uniforms`
--

CREATE TABLE `uniforms` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `size` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('available','out_of_stock','discontinued') NOT NULL DEFAULT 'available',
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `uniforms`
--

INSERT INTO `uniforms` (`id`, `name`, `category`, `size`, `quantity`, `price`, `status`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'School Shirt', 'Shirt', 'Small', 50, 250.00, 'available', NULL, 'uniform_1_1766824217.jpg', '2025-12-27 07:05:03', '2025-12-27 08:30:17'),
(2, 'School Shirt', 'Shirt', 'Medium', 75, 250.00, 'available', NULL, 'uniform_2_1766824212.jpg', '2025-12-27 07:05:03', '2025-12-27 08:30:12'),
(3, 'School Shirt', 'Shirt', 'Large', 60, 250.00, 'available', NULL, 'uniform_3_1766824208.jpg', '2025-12-27 07:05:03', '2025-12-27 08:30:08'),
(4, 'School Pants', 'Pants', 'Small', 45, 350.00, 'available', NULL, 'uniform_4_1766824194.png', '2025-12-27 07:05:03', '2025-12-27 08:29:54'),
(5, 'School Pants', 'Pants', 'Medium', 70, 350.00, 'available', NULL, 'uniform_5_1766824191.png', '2025-12-27 07:05:03', '2025-12-27 08:29:51'),
(6, 'School Pants', 'Pants', 'Large', 55, 350.00, 'available', NULL, 'uniform_6_1766824188.png', '2025-12-27 07:05:03', '2025-12-27 08:29:48'),
(7, 'School Skirt', 'Skirt', 'Small', 40, 300.00, 'available', NULL, 'uniform_7_1766824171.jpg', '2025-12-27 07:05:03', '2025-12-27 08:29:31'),
(8, 'School Skirt', 'Skirt', 'Medium', 65, 300.00, 'available', NULL, 'uniform_8_1766824166.jpg', '2025-12-27 07:05:03', '2025-12-27 08:29:26'),
(9, 'School Skirt', 'Skirt', 'Large', 50, 300.00, 'available', NULL, 'uniform_9_1766824163.jpg', '2025-12-27 07:05:03', '2025-12-27 08:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `uniform_logs`
--

CREATE TABLE `uniform_logs` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `uniform_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `status` enum('out','in') NOT NULL,
  `date_issued` datetime NOT NULL,
  `date_returned` datetime DEFAULT NULL,
  `staff_id` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `role` enum('admin','staff','student') NOT NULL DEFAULT 'student',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `reset_token`, `reset_token_expiry`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin', '$2y$10$BULjkT651fQL5Hy8lHwGfOYhNaJktweGsoXSqrtdDW5VxuOib.nom', NULL, NULL, 'admin', 'active', '2025-12-27 07:05:03', '2025-12-27 07:25:19'),
(2, 'Staff Member', 'staff', '$2y$10$paK2aXPAlwobnbW9Lr3p0Og0EVkQ7il05VJafvLkKjvlMo0BclH1m', NULL, NULL, 'staff', 'active', '2025-12-27 07:05:03', '2025-12-27 07:26:45'),
(3, 'Sample Student', 'student', '$2y$10$YrEQjkOwp8/3z2wbwxYu/OJFAEigl1Gpy6gND3A2wigU59g.8v.Am', NULL, NULL, 'student', 'active', '2025-12-27 07:05:03', '2025-12-27 07:27:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `performed_by` (`performed_by`),
  ADD KEY `idx_uniform` (`uniform_id`),
  ADD KEY `idx_action` (`action_type`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `uniforms`
--
ALTER TABLE `uniforms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_size` (`size`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `uniform_logs`
--
ALTER TABLE `uniform_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student` (`student_id`),
  ADD KEY `idx_uniform` (`uniform_id`),
  ADD KEY `idx_staff` (`staff_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_date_issued` (`date_issued`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_reset_token` (`reset_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `uniforms`
--
ALTER TABLE `uniforms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `uniform_logs`
--
ALTER TABLE `uniform_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`uniform_id`) REFERENCES `uniforms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_logs_ibfk_2` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `uniform_logs`
--
ALTER TABLE `uniform_logs`
  ADD CONSTRAINT `uniform_logs_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `uniform_logs_ibfk_2` FOREIGN KEY (`uniform_id`) REFERENCES `uniforms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `uniform_logs_ibfk_3` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
