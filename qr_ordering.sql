-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 28, 2025 at 09:55 PM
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
-- Database: `qr_ordering`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminId` int(11) NOT NULL,
  `adminEmail` varchar(255) NOT NULL,
  `adminFirstName` varchar(100) NOT NULL,
  `adminLastName` varchar(100) NOT NULL,
  `adminPassword` varchar(255) NOT NULL,
  `adminPhone` varchar(20) DEFAULT NULL,
  `storeId` int(11) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminId`, `adminEmail`, `adminFirstName`, `adminLastName`, `adminPassword`, `adminPhone`, `storeId`, `createdAt`, `updatedAt`) VALUES
(3, 'admin@gracenskainan.com', 'Gracen', 'Kainan', '$2y$10$b0NjENzN1EoMsXg4YyxQfOhMNzy2h1PmpIlbVBxTbxoI3mdWLtHmu', '+639123456789', 1, '2025-08-26 06:06:01', '2025-08-26 06:06:01'),
(5, 'newadmin@gmail.com', 'Newest', 'Admin', '$2y$10$w4TXG8oL9uFpTRq7LCntkOI5xe1UYHDFAuceieY1KQ1uRtl1f3CcS', '+6397894561329', 1, '2025-08-26 22:47:05', '2025-08-26 22:47:15');

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `deliveryId` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `storeId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `riderId` int(11) DEFAULT NULL,
  `fromLat` decimal(10,8) NOT NULL,
  `fromLong` decimal(11,8) NOT NULL,
  `status` enum('pending','assigned','picked_up','in_transit','delivered','cancelled') DEFAULT 'pending',
  `toLat` decimal(10,8) NOT NULL,
  `toLong` decimal(11,8) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `doneAt` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `delivery`
--

INSERT INTO `delivery` (`deliveryId`, `orderId`, `storeId`, `userId`, `riderId`, `fromLat`, `fromLong`, `status`, `toLat`, `toLong`, `createdAt`, `doneAt`) VALUES
(1, 10, 1, 2, 2, 16.87900000, 121.58690000, 'cancelled', 15.60420000, 120.60160000, '2025-08-28 09:48:29', '2025-08-28 10:07:01'),
(2, 9, 1, 1, 4, 16.87900000, 121.58690000, 'cancelled', 16.88463420, 121.59332940, '2025-08-28 09:48:41', '2025-08-28 10:06:52'),
(3, 14, 1, 1, 2, 16.87900000, 121.58690000, 'cancelled', 16.88462470, 121.59332920, '2025-08-28 11:12:56', '2025-08-28 11:59:45'),
(4, 15, 1, 1, 2, 16.87900000, 121.58690000, 'delivered', 16.88462470, 121.59332920, '2025-08-28 12:17:42', '2025-08-28 13:41:46');

-- --------------------------------------------------------

--
-- Table structure for table `dinein_tables`
--

CREATE TABLE `dinein_tables` (
  `tableId` int(11) NOT NULL,
  `tableName` varchar(50) NOT NULL,
  `qrCodeIdentifier` varchar(255) NOT NULL,
  `isOccupied` tinyint(1) DEFAULT 0,
  `storeId` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dinein_tables`
--

INSERT INTO `dinein_tables` (`tableId`, `tableName`, `qrCodeIdentifier`, `isOccupied`, `storeId`, `createdAt`, `updatedAt`) VALUES
(1, 'Table1', 'gracenskainan68ae65b26268fTable1', 0, 1, '2025-08-26 19:32:50', '2025-08-27 11:41:24'),
(2, 'Table2', 'gracenskainan68ae65c7b5716Table2', 0, 1, '2025-08-26 19:56:23', '2025-08-28 04:47:01'),
(3, 'Table3', 'gracenskainan68ae65dd7da45Table3', 0, 1, '2025-08-26 19:56:45', '2025-08-28 10:15:10'),
(4, 'Table4', 'gracenskainan68ae65e4b5514Table4', 0, 1, '2025-08-26 19:56:52', '2025-08-28 04:00:47'),
(6, 'Table5', 'gracenskainan68ae668f47ae1Table5', 0, 1, '2025-08-26 19:59:43', '2025-08-28 05:03:31');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedbackId` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `storeId` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comments` text DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `itemId` int(11) NOT NULL,
  `itemName` varchar(255) NOT NULL,
  `itemDescription` text DEFAULT NULL,
  `imageUrl` varchar(255) DEFAULT NULL,
  `itemPrice` decimal(10,2) NOT NULL,
  `itemCost` decimal(10,2) NOT NULL,
  `itemProfit` decimal(10,2) GENERATED ALWAYS AS (`itemPrice` - `itemCost`) STORED,
  `category` varchar(100) NOT NULL,
  `isAvailable` tinyint(1) DEFAULT 1,
  `storeId` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`itemId`, `itemName`, `itemDescription`, `imageUrl`, `itemPrice`, `itemCost`, `category`, `isAvailable`, `storeId`, `createdAt`, `updatedAt`) VALUES
(3, 'Regular', 'Batil Patong With Liver, Veggies, Beef, Egg', '1756234683_538107715_1765430094363549_2131779615938374034_n_1_.jpg', 89.00, 70.00, 'main_course', 1, 1, '2025-08-26 12:58:03', '2025-08-27 07:10:56'),
(4, 'Juice', 'Sample', '1756234818_538107715_1765430094363549_2131779615938374034_n.jpg', 20.00, 15.00, 'appetizer', 1, 1, '2025-08-26 13:00:18', '2025-08-26 13:00:18');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderId` int(11) NOT NULL,
  `orderType` enum('dine_in','take_out','delivery') NOT NULL,
  `orderStatus` enum('pending','confirmed','preparing','ready','completed','cancelled') DEFAULT 'pending',
  `totalAmount` decimal(10,2) NOT NULL,
  `tableId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `specialInstructions` text DEFAULT NULL,
  `deliveryAddress` text DEFAULT NULL,
  `storeId` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderId`, `orderType`, `orderStatus`, `totalAmount`, `tableId`, `userId`, `specialInstructions`, `deliveryAddress`, `storeId`, `createdAt`, `updatedAt`) VALUES
(7, 'dine_in', 'completed', 109.00, 2, 1, '', NULL, 1, '2025-08-28 04:35:22', '2025-08-28 04:47:01'),
(8, 'dine_in', 'cancelled', 109.00, 6, 1, 'Add calamansi', NULL, 1, '2025-08-28 05:02:32', '2025-08-28 05:03:31'),
(9, 'delivery', 'cancelled', 109.00, NULL, 1, '', NULL, 1, '2025-08-28 05:51:41', '2025-08-28 10:11:52'),
(10, 'delivery', 'cancelled', 109.00, NULL, 2, '', NULL, 1, '2025-08-28 06:25:59', '2025-08-28 10:09:41'),
(12, 'delivery', 'cancelled', 218.00, NULL, 1, '', NULL, 1, '2025-08-28 10:17:30', '2025-08-28 10:24:46'),
(13, 'delivery', 'cancelled', 198.00, NULL, 1, '', NULL, 1, '2025-08-28 10:26:24', '2025-08-28 10:26:45'),
(14, 'delivery', 'cancelled', 109.00, NULL, 1, '', NULL, 1, '2025-08-28 10:27:00', '2025-08-28 11:59:48'),
(15, 'delivery', 'completed', 198.00, NULL, 1, '', NULL, 1, '2025-08-28 12:00:02', '2025-08-28 13:41:46');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `orderItemId` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `itemId` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `priceAtTimeOfOrder` decimal(10,2) NOT NULL,
  `storeId` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`orderItemId`, `orderId`, `itemId`, `quantity`, `priceAtTimeOfOrder`, `storeId`, `createdAt`) VALUES
(4, 7, 3, 1, 89.00, 1, '2025-08-28 04:35:22'),
(5, 7, 4, 1, 20.00, 1, '2025-08-28 04:35:22'),
(6, 8, 3, 1, 89.00, 1, '2025-08-28 05:02:32'),
(7, 8, 4, 1, 20.00, 1, '2025-08-28 05:02:32'),
(8, 9, 3, 1, 89.00, 1, '2025-08-28 05:51:41'),
(9, 9, 4, 1, 20.00, 1, '2025-08-28 05:51:41'),
(10, 10, 4, 1, 20.00, 1, '2025-08-28 06:25:59'),
(11, 10, 3, 1, 89.00, 1, '2025-08-28 06:25:59'),
(12, 12, 3, 2, 89.00, 1, '2025-08-28 10:17:30'),
(13, 12, 4, 2, 20.00, 1, '2025-08-28 10:17:30'),
(14, 13, 3, 2, 89.00, 1, '2025-08-28 10:26:24'),
(15, 13, 4, 1, 20.00, 1, '2025-08-28 10:26:24'),
(16, 14, 3, 1, 89.00, 1, '2025-08-28 10:27:00'),
(17, 14, 4, 1, 20.00, 1, '2025-08-28 10:27:00'),
(18, 15, 3, 2, 89.00, 1, '2025-08-28 12:00:02'),
(19, 15, 4, 1, 20.00, 1, '2025-08-28 12:00:02');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `paymentId` int(11) NOT NULL,
  `storeId` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `paymentMethod` enum('gcash','paypal','credit_card','cash') NOT NULL,
  `paymentStatus` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `transactionId` varchar(255) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`paymentId`, `storeId`, `orderId`, `userId`, `amount`, `paymentMethod`, `paymentStatus`, `transactionId`, `createdAt`) VALUES
(1, 1, 7, 1, 109.00, 'cash', 'completed', 'cash7', '2025-08-28 04:47:01');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `promotionId` int(11) NOT NULL,
  `storeId` int(11) NOT NULL,
  `promoCode` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `discountType` enum('percentage','fixed_amount') NOT NULL,
  `discountValue` decimal(10,2) NOT NULL,
  `minOrderAmount` decimal(10,2) DEFAULT 0.00,
  `validFrom` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `validTo` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rider`
--

CREATE TABLE `rider` (
  `riderId` int(11) NOT NULL,
  `riderEmail` varchar(255) NOT NULL,
  `riderFirstName` varchar(100) NOT NULL,
  `riderLastName` varchar(100) NOT NULL,
  `riderPassword` varchar(255) NOT NULL,
  `riderStatus` tinyint(1) NOT NULL DEFAULT 1,
  `riderPhone` varchar(20) DEFAULT NULL,
  `riderAddress` text DEFAULT NULL,
  `vehicleType` enum('motorcycle','bicycle','tricycle','4-wheeler') NOT NULL DEFAULT 'motorcycle',
  `riderCurrentLat` decimal(10,8) DEFAULT NULL,
  `riderCurrentLong` decimal(11,8) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `rider`
--

INSERT INTO `rider` (`riderId`, `riderEmail`, `riderFirstName`, `riderLastName`, `riderPassword`, `riderStatus`, `riderPhone`, `riderAddress`, `vehicleType`, `riderCurrentLat`, `riderCurrentLong`, `createdAt`, `updatedAt`) VALUES
(1, 'rider@gmail.com', 'Rider', 'Account', '$2y$10$iftEKq7xcl5Xl3u2kYlgUujnttKkKKcKYzsqJulzwk5AmyPP5k6d6', 0, '+639123456789', 'Sample Address', 'tricycle', 15.60420000, 120.60160000, '2025-08-25 23:54:53', '2025-08-28 11:33:36'),
(2, 'newrider@gmail.com', 'New', 'Rider', '$2y$10$AnFfvyUctwjHwv1cyeldourxSCGGfkj37hh/Hlgn7VSAisQsncLja', 1, '+639786543219', 'San Mateo', 'motorcycle', NULL, NULL, '2025-08-26 21:33:42', '2025-08-26 21:33:42'),
(4, 'anotherrider@gmail.com', 'Another', 'Rider', '$2y$10$Vx//R4baM1zVf.RhxVM0ve0CqmPyjVsNJK.IQW/nIlwzex.Jh4Yyi', 1, '+639874561239', 'Cabatuan Isabela', 'tricycle', NULL, NULL, '2025-08-26 21:53:26', '2025-08-26 21:53:26');

-- --------------------------------------------------------

--
-- Table structure for table `store`
--

CREATE TABLE `store` (
  `storeId` int(11) NOT NULL,
  `storeName` varchar(255) NOT NULL,
  `storeDescription` text DEFAULT NULL,
  `storeAddress` text NOT NULL,
  `storeLat` decimal(10,8) DEFAULT NULL,
  `storeLong` decimal(11,8) DEFAULT NULL,
  `adminId` int(11) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `store`
--

INSERT INTO `store` (`storeId`, `storeName`, `storeDescription`, `storeAddress`, `storeLat`, `storeLong`, `adminId`, `createdAt`, `updatedAt`) VALUES
(1, 'Gracen\'s Kainan Main Branch', 'The flagship restaurant of Gracen\'s Kainan, serving authentic Filipino dishes', '123 Main Street, San Mateo, Isabela', 16.87900000, 121.58690000, 3, '2025-08-26 06:05:40', '2025-08-26 06:07:58');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userId` int(11) NOT NULL,
  `userEmail` varchar(255) NOT NULL,
  `userFirstName` varchar(100) NOT NULL,
  `userLastName` varchar(100) NOT NULL,
  `userPassword` varchar(255) NOT NULL,
  `userPhone` varchar(20) DEFAULT NULL,
  `userAddress` text DEFAULT NULL,
  `userLat` decimal(10,8) DEFAULT NULL,
  `userLong` decimal(11,8) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userId`, `userEmail`, `userFirstName`, `userLastName`, `userPassword`, `userPhone`, `userAddress`, `userLat`, `userLong`, `createdAt`, `updatedAt`) VALUES
(1, 'sample@gmail.com', 'Sample', 'Customer', '$2y$10$UrmrtVeYl1i6dY98zChrIOsc8DCZDVDDF6zxLTFJl4G.u7S/FzTMq', '+639123456789', 'Dar Sur San Mateo', 16.88462470, 121.59332920, '2025-08-25 23:12:28', '2025-08-28 12:00:02'),
(2, 'new@gmail.com', 'John', 'Doe', '$2y$10$qGLTXfrlklKx.vh.GtylV.5nEeh3LEAZam1BtgxhMlv39X1zl486q', '+639987654321', 'San Manuel San Mateo Isabela', 15.60420000, 120.60160000, '2025-08-25 23:16:22', '2025-08-28 06:25:59'),
(3, 'another@gmail.com', 'Another', 'Customer', '$2y$10$p466P29Ja1SDVhymlYxa/eUVVePT8brlZezWJ7PyA5erYbS1/Hcae', '+639123456789', 'Sample Address', 15.60420000, 120.60160000, '2025-08-25 23:28:42', '2025-08-25 23:28:42'),
(4, 'sample2@gmail.com', 'NewSample', 'Customer', '$2y$10$sA3s5XX1dwh/18YNDm2IL.vh4X5yhjfpECEUbvzxYry7uw8q0M.jG', '09123456789', 'Sample Address', 15.60420000, 120.60160000, '2025-08-25 23:58:02', '2025-08-25 23:58:02'),
(5, 'juan@gmail.com', 'Juan', 'Dela Cruz', '$2y$10$ZolxF0MDZCnqaqEx3AtXcuiMbYqogDR9za4BJuMPeekTLGbOV.Ly2', '+639876543219', 'Sample Address', 15.60420000, 120.60160000, '2025-08-26 21:12:55', '2025-08-26 21:12:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminId`),
  ADD UNIQUE KEY `adminEmail` (`adminEmail`),
  ADD KEY `storeId` (`storeId`);

--
-- Indexes for table `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`deliveryId`),
  ADD KEY `orderId` (`orderId`),
  ADD KEY `storeId` (`storeId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `riderId` (`riderId`),
  ADD KEY `status` (`status`),
  ADD KEY `createdAt` (`createdAt`),
  ADD KEY `idx_created_done` (`createdAt`,`doneAt`);

--
-- Indexes for table `dinein_tables`
--
ALTER TABLE `dinein_tables`
  ADD PRIMARY KEY (`tableId`),
  ADD UNIQUE KEY `qrCodeIdentifier` (`qrCodeIdentifier`),
  ADD KEY `storeId` (`storeId`),
  ADD KEY `qrCodeIdentifier_2` (`qrCodeIdentifier`),
  ADD KEY `isOccupied` (`isOccupied`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedbackId`),
  ADD KEY `orderId` (`orderId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `storeId` (`storeId`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`itemId`),
  ADD KEY `storeId` (`storeId`),
  ADD KEY `category` (`category`),
  ADD KEY `isAvailable` (`isAvailable`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderId`),
  ADD KEY `tableId` (`tableId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `orderStatus` (`orderStatus`),
  ADD KEY `orderType` (`orderType`),
  ADD KEY `storeId` (`storeId`),
  ADD KEY `idx_created_at` (`createdAt`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`orderItemId`),
  ADD KEY `storeId` (`storeId`),
  ADD KEY `orderId` (`orderId`),
  ADD KEY `idx_item_store` (`itemId`,`storeId`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`paymentId`),
  ADD KEY `storeId` (`storeId`),
  ADD KEY `orderId` (`orderId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `paymentStatus` (`paymentStatus`),
  ADD KEY `transactionId` (`transactionId`),
  ADD KEY `idx_created_at` (`createdAt`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promotionId`),
  ADD UNIQUE KEY `unique_promo_store` (`promoCode`,`storeId`),
  ADD KEY `storeId` (`storeId`);

--
-- Indexes for table `rider`
--
ALTER TABLE `rider`
  ADD PRIMARY KEY (`riderId`),
  ADD UNIQUE KEY `riderEmail` (`riderEmail`),
  ADD KEY `riderCurrentLat` (`riderCurrentLat`,`riderCurrentLong`);

--
-- Indexes for table `store`
--
ALTER TABLE `store`
  ADD PRIMARY KEY (`storeId`),
  ADD KEY `adminId` (`adminId`),
  ADD KEY `storeLat` (`storeLat`,`storeLong`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `userEmail` (`userEmail`),
  ADD KEY `userLat` (`userLat`,`userLong`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `delivery`
--
ALTER TABLE `delivery`
  MODIFY `deliveryId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dinein_tables`
--
ALTER TABLE `dinein_tables`
  MODIFY `tableId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedbackId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `itemId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `orderItemId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `paymentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `promotionId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rider`
--
ALTER TABLE `rider`
  MODIFY `riderId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `store`
--
ALTER TABLE `store`
  MODIFY `storeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE SET NULL;

--
-- Constraints for table `delivery`
--
ALTER TABLE `delivery`
  ADD CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`orderId`) REFERENCES `orders` (`orderId`) ON DELETE CASCADE,
  ADD CONSTRAINT `delivery_ibfk_2` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE,
  ADD CONSTRAINT `delivery_ibfk_3` FOREIGN KEY (`userId`) REFERENCES `user` (`userId`) ON DELETE CASCADE,
  ADD CONSTRAINT `delivery_ibfk_4` FOREIGN KEY (`riderId`) REFERENCES `rider` (`riderId`) ON DELETE SET NULL;

--
-- Constraints for table `dinein_tables`
--
ALTER TABLE `dinein_tables`
  ADD CONSTRAINT `dinein_tables_ibfk_1` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`orderId`) REFERENCES `orders` (`orderId`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`userId`) REFERENCES `user` (`userId`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`tableId`) REFERENCES `dinein_tables` (`tableId`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`userId`) REFERENCES `user` (`userId`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`itemId`) REFERENCES `menu` (`itemId`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`orderId`) REFERENCES `orders` (`orderId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_store` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`orderId`) REFERENCES `orders` (`orderId`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_3` FOREIGN KEY (`userId`) REFERENCES `user` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `promotions_ibfk_1` FOREIGN KEY (`storeId`) REFERENCES `store` (`storeId`) ON DELETE CASCADE;

--
-- Constraints for table `store`
--
ALTER TABLE `store`
  ADD CONSTRAINT `store_ibfk_1` FOREIGN KEY (`adminId`) REFERENCES `admin` (`adminId`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
