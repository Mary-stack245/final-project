-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 10:06 AM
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
-- Database: `osbms`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pickup` varchar(255) DEFAULT NULL,
  `dropoff` varchar(255) DEFAULT NULL,
  `seat_no` int(11) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `route_id` int(11) DEFAULT NULL,
  `shuttle_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `mpesa_checkout_request_id` varchar(255) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `booking_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `schedule_id`, `user_id`, `pickup`, `dropoff`, `seat_no`, `status`, `booked_at`, `route_id`, `shuttle_id`, `created_at`, `mpesa_checkout_request_id`, `payment_status`, `booking_date`) VALUES
(12, 8, 10, NULL, NULL, 0, 'pending', '2025-10-09 10:55:02', 3, NULL, '2025-10-09 13:55:02', NULL, 'Pending', '2025-10-14 10:46:42'),
(13, 8, 10, NULL, NULL, 0, 'pending', '2025-10-09 10:57:25', 3, NULL, '2025-10-09 13:57:25', NULL, 'Pending', '2025-10-14 10:46:42'),
(15, 8, 10, NULL, NULL, 0, 'pending', '2025-10-13 05:08:55', 3, NULL, '2025-10-13 08:08:55', NULL, 'Pending', '2025-10-14 10:46:42'),
(21, 0, 0, NULL, NULL, 0, 'pending', '2025-10-14 07:48:21', 1, NULL, '2025-10-14 10:48:21', NULL, 'Pending', '2025-10-13 10:48:21'),
(22, 0, 0, NULL, NULL, 0, 'pending', '2025-10-14 07:48:21', 1, NULL, '2025-10-14 10:48:21', NULL, 'Pending', '2025-10-12 10:48:21'),
(23, 0, 0, NULL, NULL, 0, 'pending', '2025-10-14 07:48:21', 2, NULL, '2025-10-14 10:48:21', NULL, 'Pending', '2025-10-12 10:48:21'),
(24, 0, 0, NULL, NULL, 0, 'pending', '2025-10-14 07:48:21', 3, NULL, '2025-10-14 10:48:21', NULL, 'Pending', '2025-10-11 10:48:21'),
(25, 0, 0, NULL, NULL, 0, 'pending', '2025-10-14 07:48:21', 1, NULL, '2025-10-14 10:48:21', NULL, 'Pending', '2025-10-14 10:48:21'),
(26, 15, 10, NULL, NULL, 0, 'pending', '2025-10-15 17:38:55', 2, NULL, '2025-10-15 20:38:55', NULL, 'Pending', '2025-10-15 20:38:55');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'john.smith', 'john@example.com', 'vehicles', 'hey', '2025-10-15 16:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `license_number`, `phone`, `email`) VALUES
(1, 'John Smith', 'DL-11223344', '+1-555-1234', 'john.smith@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` enum('booking','payment','system') DEFAULT 'system',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('mpesa','paypal','card','cash') DEFAULT 'mpesa',
  `transaction_code` varchar(100) DEFAULT NULL,
  `status` enum('pending','success','failed') DEFAULT 'pending',
  `paid_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(100) NOT NULL,
  `origin` varchar(50) NOT NULL,
  `destination` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`route_id`, `route_name`, `origin`, `destination`) VALUES
(1, 'Nairobi to olkalou', 'Nairobi', 'olkalou'),
(2, 'Nairobi to Nyahururu', 'Nairobi', 'Nyahururu'),
(3, 'Nairobi to Eldoret', 'Nairobi', 'Eldoret');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('scheduled','cancelled','completed') DEFAULT 'scheduled',
  `shuttle_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `route_id`, `vehicle_id`, `driver_id`, `departure_time`, `arrival_time`, `price`, `status`, `shuttle_name`) VALUES
(8, 3, 4, 2, '2025-10-12 06:30:00', '2025-10-12 12:30:00', 1300.00, 'scheduled', 'Shuttle D'),
(15, 2, 2, 5, '2025-10-15 19:39:00', '2025-10-16 19:39:00', 700.00, '', ''),
(16, 2, 2, 5, '2025-10-15 19:39:00', '2025-10-16 19:39:00', 700.00, '', ''),
(17, 1, 2, 5, '2025-10-20 08:00:00', '2025-10-20 10:30:00', 500.00, '', ''),
(18, 2, 3, 6, '2025-10-20 09:00:00', '2025-10-20 12:00:00', 700.00, '', ''),
(19, 3, 3, 5, '2025-10-15 20:49:00', '2025-10-15 20:49:00', 500.00, '', ''),
(20, 3, 3, 5, '2025-10-15 20:49:00', '2025-10-15 20:49:00', 500.00, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `shuttles`
--

CREATE TABLE `shuttles` (
  `shuttle_id` int(11) NOT NULL,
  `shuttle_name` varchar(100) NOT NULL,
  `seats_available` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shuttles`
--

INSERT INTO `shuttles` (`shuttle_id`, `shuttle_name`, `seats_available`, `route_id`, `vehicle_id`) VALUES
(1, 'Shuttle A', 40, 1, 0),
(2, 'Shuttle B', 35, 1, 0),
(3, 'Shuttle C', 50, 2, 0),
(4, 'Shuttle D', 45, 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `trip_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `shuttle_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime DEFAULT NULL,
  `fare` decimal(10,2) NOT NULL,
  `seats_available` int(11) NOT NULL DEFAULT 0,
  `status` enum('Scheduled','Ongoing','Completed','Cancelled') DEFAULT 'Scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('customer','admin','driver') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT 'default.png',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `role`, `created_at`, `profile_pic`, `profile_image`, `reset_token`, `reset_expires`) VALUES
(3, 'me', 'met@gmail.com', '$2y$10$zQDiq8fLWposHSDW9EZ73OZ/BRmp2iOZX.MAku6jJjgkrM4jZtjg6', '', 'admin', '2025-09-30 07:42:05', NULL, 'default.png', '1b26a823c7ef032ab848cad0506da3200a2821951d39973a9f37e5d1cb58b40e', '2025-10-15 18:59:59'),
(5, 'at', 'at@gmail.com', '$2y$10$n1Dj4J4lwud.EWu4yOwlK.p4Hhnld3cFnNzYa8spuGBfN6Y6adQOm', '', 'driver', '2025-10-01 08:03:24', NULL, 'default.png', NULL, NULL),
(6, 'dcl', 'definition@gmail.com', '$2y$10$I8tEsQJm6stJqqhUGkTh0.kU.TyF34Cs/WbgCiCmbtHTXoWM.otxG', '0799888777', 'customer', '2025-10-06 08:46:55', NULL, 'default.png', 'b4df0979ce1cbb5c9c976bf7fc59ae4439086bccdc47a875405761f8a40251f3', '2025-10-14 10:33:42'),
(7, 'i', 'i@gmail.com', '$2y$10$AFnDVXDBKRN06DOSb2KzY.Q2taRA8WbNnNNUvLremlon1JMDLeOUO', '', 'customer', '2025-10-06 17:59:14', NULL, 'default.png', NULL, NULL),
(8, 'john.smith', 'john.smith@example.com', '$2y$10$ImZf/ZRB86CJD.mMNLZMHufrre9/fVHJIXqjsEGnsHjFbbcNKmhbO', '0799888777', 'customer', '2025-10-08 07:17:29', NULL, 'default.png', NULL, NULL),
(9, 'Test User', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'customer', '2025-10-08 07:46:55', NULL, 'default.png', NULL, NULL),
(10, 'John Passenger', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0712345678', 'customer', '2025-10-08 10:58:52', NULL, 'default.png', NULL, NULL),
(11, 'davis', 'd@gmail.com', '$2y$10$f/S9He6HqCfNH7.le.a/D.ZniBmazJRNi7b6dO57ks/TZUE4TQ49.', '', 'customer', '2025-10-08 13:41:00', NULL, 'default.png', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `vehicle_id` int(11) NOT NULL,
  `plate_no` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `model` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`vehicle_id`, `plate_no`, `capacity`, `model`, `status`, `image`, `created_at`) VALUES
(1, 'KBA 123A', 30, 'Toyota Coaster', 'active', 'coaster.jpg', '2025-10-08 16:45:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `schedule_id` (`schedule_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_route` (`route_id`),
  ADD KEY `fk_shuttle` (`shuttle_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `fk_schedule_route` (`route_id`),
  ADD KEY `fk_schedule_driver` (`driver_id`);

--
-- Indexes for table `shuttles`
--
ALTER TABLE `shuttles`
  ADD PRIMARY KEY (`shuttle_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`trip_id`),
  ADD KEY `trips_fk_route` (`route_id`),
  ADD KEY `trips_fk_shuttle` (`shuttle_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`vehicle_id`),
  ADD UNIQUE KEY `plate_no` (`plate_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `shuttles`
--
ALTER TABLE `shuttles`
  MODIFY `shuttle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `trip_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`schedule_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_shuttle` FOREIGN KEY (`shuttle_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `fk_schedule_driver` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_schedule_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_schedules_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`vehicle_id`) REFERENCES `shuttles` (`shuttle_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_3` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `shuttles`
--
ALTER TABLE `shuttles`
  ADD CONSTRAINT `shuttles_ibfk_1` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_fk_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trips_fk_shuttle` FOREIGN KEY (`shuttle_id`) REFERENCES `shuttles` (`shuttle_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
