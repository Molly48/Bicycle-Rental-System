-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 05:38 PM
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
-- Database: `pedal_malaysia`
--

-- --------------------------------------------------------

--
-- Table structure for table `bicycles`
--

CREATE TABLE `bicycles` (
  `bike_id` int(11) NOT NULL,
  `bike_name` varchar(100) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `price_per_hour` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `deposit` decimal(10,2) DEFAULT 0.00,
  `status` enum('Available','Unavailable','Maintenance') NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bicycles`
--

INSERT INTO `bicycles` (`bike_id`, `bike_name`, `image_url`, `price_per_hour`, `description`, `created_at`, `deposit`, `status`) VALUES
(2, 'Hybrid Bike', 'hybrid.jpeg', 10.00, 'A mix of road and mountain features.', '2025-06-16 10:38:05', 0.00, 'Available'),
(3, 'Tandem Bike', 'OIP.jpeg', 10.00, 'Ride together with this 2-seater bike.', '2025-06-16 10:38:05', 0.00, 'Available'),
(4, 'Cruiser Bike', 'OIP (2).jpeg', 10.00, 'Relaxed riding for leisure.', '2025-06-16 10:38:05', 0.00, 'Available'),
(5, 'Electric Bike', 'RadRover.jpeg', 10.00, 'Boosted ride with electric motor.', '2025-06-16 10:38:05', 0.00, 'Available'),
(6, 'Touring Bike', 'touring.jpg', 10.00, 'Perfect for long-distance rides.', '2025-06-16 10:38:05', 0.00, 'Available'),
(7, 'Mountain Bike', 'OIP (3).jpeg', 10.00, 'Great for off-road trails.', '2025-06-16 10:38:05', 0.00, 'Available'),
(8, 'Fixie Bike', 'fixie.jpeg', 10.00, 'Single-speed for simplicity.', '2025-06-16 10:38:05', 0.00, 'Available'),
(9, 'Folding Bike', 'OIP (4).jpeg', 10.00, 'Compact and easy to store.', '2025-06-16 10:38:05', 0.00, 'Available'),
(13, 'City Bike', 'uploads/bike2.jpg', 0.00, 'Easy and comfortable', '2025-11-12 22:21:45', 0.00, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `inquiry_type` varchar(50) DEFAULT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `nric` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `user_id`, `full_name`, `email`, `phone_number`, `nric`, `username`, `created_at`, `password`) VALUES
(6, 2, 'Raudah', 'sitiraudah2011@gmail.com', '0126918961', '030222-14-0648', 'sraudah', '2025-06-16 16:18:10', '$2y$10$aZfztlfx5qRviaBwyt7.z.bZGBdh20MS7Jh5doSKjM3k0sopTBooy'),
(7, 10, 'amirah', 'mira@gmail.com', '0126918961', '03014-14-1444', 'amirahh', '2025-06-16 18:22:25', '$2y$10$7cAO5T91VMTf6xU.FKZbbe5vgC.9ExbrNct4iZqbkJpcXWjAaoWfO'),
(9, 0, 'mollyneko', 'molly@gmail.com', '01243445545', '093472384723', 'molly', '2025-10-28 18:08:23', '$2y$10$2CdMdKJMHtrS6dMNuh6qde8238B0bEoUILHWfI5g.AqSzMv/Ph75i'),
(10, 13, 'amin', 'amin@gmail.com', '0123456789', '03092023133', 'amin', '2025-11-12 21:41:10', '$2y$10$AOxLGnJVi2ekLXpDb3nR1u2iuSSmi3eQMPtROxo9RwsKCaR/r8M0.');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bike_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL COMMENT '1-5 stars',
  `review` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `user_id`, `bike_id`, `rating`, `review`, `created_at`) VALUES
(4, 13, 4, 5, 'love it', '2025-11-12 22:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `rental_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bike_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `rental_hours` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `booking_time` time DEFAULT NULL,
  `status` enum('Pending','Late','Complete') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`rental_id`, `user_id`, `bike_id`, `booking_date`, `rental_hours`, `total_price`, `created_at`, `booking_time`, `status`) VALUES
(12, 12, 3, '2025-11-14', 2, 20.00, '2025-11-12 16:36:08', '11:00:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(2, 'sitiraudah', '$2y$10$aZfztlfx5qRviaBwyt7.z.bZGBdh20MS7Jh5doSKjM3k0sopTBooy', 'customer'),
(3, 'raudah', 'raudah111', 'admin'),
(4, 'amirah', 'amirah222', 'admin'),
(5, 'aufa', 'aufa333', 'admin'),
(6, 'ardini', 'ardini444', 'admin'),
(10, 'amirahh', '$2y$10$7cAO5T91VMTf6xU.FKZbbe5vgC.9ExbrNct4iZqbkJpcXWjAaoWfO', 'customer'),
(12, 'molly', '$2y$10$7sIqtn1o1pT5/7k5ypyRYOeWixK7o6aLo6meO/9.73LxhhQQRU.0.', 'customer'),
(13, 'amin', '$2y$10$AOxLGnJVi2ekLXpDb3nR1u2iuSSmi3eQMPtROxo9RwsKCaR/r8M0.', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bicycles`
--
ALTER TABLE `bicycles`
  ADD PRIMARY KEY (`bike_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD KEY `user_id_idx` (`user_id`),
  ADD KEY `bike_id_idx` (`bike_id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`rental_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bike_id` (`bike_id`);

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
-- AUTO_INCREMENT for table `bicycles`
--
ALTER TABLE `bicycles`
  MODIFY `bike_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`bike_id`) REFERENCES `bicycles` (`bike_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
