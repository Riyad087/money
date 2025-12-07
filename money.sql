-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2025 at 07:51 PM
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
-- Database: `money`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `account_type` enum('Cash','bKash','Nagad','Bank') NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `user_id`, `account_type`, `balance`) VALUES
(1, 1, 'Cash', 3500.00),
(2, 1, 'bKash', 2818.00),
(3, 1, 'Nagad', 390.00),
(4, 1, 'Bank', 1000.00),
(5, 2, 'Cash', 0.00),
(6, 2, 'bKash', 0.00),
(7, 2, 'Nagad', 0.00),
(8, 2, 'Bank', 0.00),
(9, 3, 'Cash', 0.00),
(10, 3, 'bKash', 0.00),
(11, 3, 'Nagad', 0.00),
(12, 3, 'Bank', 0.00),
(13, 4, 'Cash', -200.00),
(14, 4, 'bKash', 0.00),
(15, 4, 'Nagad', 0.00),
(16, 4, 'Bank', 1200.00),
(17, 5, 'Cash', 0.00),
(18, 5, 'bKash', 0.00),
(19, 5, 'Nagad', 0.00),
(20, 5, 'Bank', 0.00),
(21, 7, 'Cash', 680.00),
(22, 7, 'bKash', 620.00),
(23, 7, 'Nagad', 0.00),
(24, 7, 'Bank', 0.00),
(25, 8, 'Cash', 5700.00),
(26, 8, 'bKash', 0.00),
(27, 8, 'Nagad', 0.00),
(28, 8, 'Bank', 0.00),
(29, 9, 'Cash', 0.00),
(30, 9, 'bKash', 0.00),
(31, 9, 'Nagad', 0.00),
(32, 9, 'Bank', 0.00),
(33, 10, 'Cash', 0.00),
(34, 10, 'bKash', 0.00),
(35, 10, 'Nagad', 0.00),
(36, 10, 'Bank', 0.00),
(37, 11, 'Cash', 0.00),
(38, 11, 'bKash', 0.00),
(39, 11, 'Nagad', 0.00),
(40, 11, 'Bank', 0.00),
(41, 12, 'Cash', 0.00),
(42, 12, 'bKash', 0.00),
(43, 12, 'Nagad', 0.00),
(44, 12, 'Bank', 0.00),
(45, 13, 'Cash', 1000.00),
(46, 13, 'bKash', 0.00),
(47, 13, 'Nagad', 0.00),
(48, 13, 'Bank', 0.00),
(49, 14, 'Cash', 0.00),
(50, 14, 'bKash', 0.00),
(51, 14, 'Nagad', 0.00),
(52, 14, 'Bank', 0.00),
(53, 15, 'Cash', 0.00),
(54, 15, 'bKash', 0.00),
(55, 15, 'Nagad', 0.00),
(56, 15, 'Bank', 0.00),
(57, 16, 'Cash', 0.00),
(58, 16, 'bKash', 0.00),
(59, 16, 'Nagad', 0.00),
(60, 16, 'Bank', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_money`
--

CREATE TABLE `borrowed_money` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `friend_name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `account_type` varchar(50) NOT NULL,
  `borrowed_date` datetime NOT NULL,
  `return_date` datetime DEFAULT NULL,
  `status` enum('Borrowed','Returned') NOT NULL DEFAULT 'Borrowed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowed_money`
--

INSERT INTO `borrowed_money` (`id`, `user_id`, `friend_name`, `amount`, `account_type`, `borrowed_date`, `return_date`, `status`) VALUES
(2, 7, 'Riyad ', 500.00, 'Cash', '2025-02-09 20:17:15', NULL, 'Borrowed'),
(4, 8, 'Riyad ', 500.00, 'Cash', '2025-02-09 23:29:53', NULL, 'Borrowed'),
(5, 8, 'Akash ', 2000.00, 'Cash', '2025-02-09 23:30:07', NULL, 'Borrowed'),
(6, 8, 'Razin ', 1000.00, 'Cash', '2025-02-09 23:30:26', NULL, 'Borrowed'),
(7, 8, 'Badhon ', 2000.00, 'Cash', '2025-02-09 23:30:46', NULL, 'Borrowed');

-- --------------------------------------------------------

--
-- Table structure for table `lent_money`
--

CREATE TABLE `lent_money` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `friend_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `account_type` enum('Cash','bKash','Nagad','Bank') NOT NULL,
  `status` enum('Lent','Returned') DEFAULT 'Lent',
  `lent_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lent_money`
--

INSERT INTO `lent_money` (`id`, `user_id`, `friend_name`, `amount`, `account_type`, `status`, `lent_date`) VALUES
(4, 4, 'Siam', 300.00, 'Bank', 'Lent', '2025-02-08 22:30:23'),
(7, 7, 'Riyad', 200.00, 'bKash', 'Returned', '2025-02-09 04:49:21'),
(11, 1, 'Rahi', 510.00, 'Nagad', 'Lent', '2025-02-18 12:55:47'),
(12, 1, 'Ehsan', 500.00, 'Nagad', 'Lent', '2025-02-18 12:56:06');

-- --------------------------------------------------------

--
-- Table structure for table `savings_goals`
--

CREATE TABLE `savings_goals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `goal_name` varchar(100) NOT NULL,
  `target_amount` decimal(10,2) NOT NULL,
  `current_amount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `account_type` enum('Cash','bKash','Nagad','Bank') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` timestamp NULL DEFAULT current_timestamp(),
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `account_type`, `amount`, `category`, `description`, `transaction_date`, `note`) VALUES
(3, 4, 'Cash', 200.00, 'Shopping', NULL, '2025-02-08 22:30:04', NULL),
(4, 4, 'Bank', 300.00, 'Lend to Friend', NULL, '2025-02-08 22:30:23', NULL),
(6, 7, 'Cash', 20.00, 'Lunch', NULL, '2025-02-09 04:50:18', NULL),
(8, 13, 'Cash', 1000.00, 'Deposit', NULL, '2025-02-10 15:02:59', ''),
(9, 1, 'Cash', 3500.00, 'Deposit', NULL, '2025-02-18 05:50:43', 'abbu'),
(10, 1, 'Nagad', 1400.00, 'Deposit', NULL, '2025-02-18 05:51:11', 'old money'),
(11, 1, 'Bank', 1000.00, 'Deposit', NULL, '2025-02-18 05:51:22', 'old'),
(12, 1, 'bKash', 2818.00, 'Deposit', NULL, '2025-02-18 12:57:06', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'riyad08', '$2y$10$zqNE/wy4nLft1jtdJGbsp.dof.FJoiOgp6LOY/xZ4/8FKtIDtii6m', 'si772919@gmail.com', '2025-02-08 20:54:29'),
(2, 'Soha mony', '$2y$10$4iuQMhd5QNxNdjVV81zGU.1CNCBvfrptVVbraYaNxnpGFDewyUiPm', 'sohamony02@gmail.com', '2025-02-08 20:56:56'),
(3, 'yuki.on.ice', '$2y$10$JwwQwj/q/vU9vB3i5etRYei2.7W./wI3CNcIUg0W/HLOU5n3wS4aS', 'dazaiosamukun003@gmail.com', '2025-02-08 21:05:46'),
(4, 'yasirahmed47610', '$2y$10$wpQyhuvp4a3bn9vSNCseJ./uQoqtOPnVeb7YuT5731trYfdU5QNZW', 'htnyasir@gmail.com', '2025-02-08 22:28:32'),
(5, 'Sidratul Tanha', '$2y$10$9KdZK2i/7eQLjhbwk7LIcOq1MUgBcBsuwnEJAo8JwF6Jt2Wmhx1M6', 'sidratultanha12@gmail.com', '2025-02-09 04:29:13'),
(7, 'tanha04', '$2y$10$dVJAthhYmXjk8SIMTzmJWus6ufPnKDz/dq7wRpwjNao4mn.a5td0y', 'tanha@gmail.com', '2025-02-09 04:43:23'),
(8, 'Jawad', '$2y$10$SKj.zTu9K.JCEGK4YdkCNOzwkBttkpzMm4GMLBn6hDwx7DjcBmYiu', 'jawad786chy@gmail.com', '2025-02-09 06:02:37'),
(9, 'BADHON ', '$2y$10$./pyVr0Z2S6b0LhhbQY0p.v.obx2UEW0gyspGBnVO5tuBiVuR89ua', 'bodiulalambadhon@gmail.com', '2025-02-09 06:10:01'),
(10, 'raihanrxbby', '$2y$10$XxoarukH8apeBmGmJaVhu.D4C.ESKzifjGTiD/7jU0ROR9AL.N4OS', 'fazla35-436@diu.edu.bd', '2025-02-09 06:58:11'),
(11, 'Ehsan', '$2y$10$ckPQN.7K9SFBzNTQ8Lpop.ApVNlGJTGqSx7rQJwUskbEfhBHWCuE6', 'kingehsan765@gmail.com', '2025-02-09 11:35:31'),
(12, 'Sneha', '$2y$10$Oj9.xaL1iOn8Az7k4elV7OddqGWppPGe3ZRVB8usjTgQ.NGlBWl26', 'snehaislam774@gmail.com', '2025-02-09 16:22:28'),
(13, 'Akash chandra ray', '$2y$10$hzRtoNgmQRiEimlAa3U58umGA26ZWmv5EVEhOqJONPw6yg6hWBHBG', 'lolmr1767@gmail.com', '2025-02-10 15:00:18'),
(14, 'marium keya', '$2y$10$UdmkJK.zHLlNJVy.lM5IUui2Z0ND4A1UjDk8poNKxCNbYvKDK0/Wq', 'keyamarium4@gmail.com', '2025-02-11 18:42:21'),
(15, 'Urbi', '$2y$10$4JXdN9CuC.hFccBQS7kDI.xKhxv6oHD5RJhdwHq7tnZBy2dzAB5xS', 'sabekunurbi@gmail.com', '2025-02-11 20:33:21'),
(16, 'a_khanss', '$2y$10$YDboDEv./6NCuU0u8/ScZ.ZN4PY6KELk2HPs8w2vDT4.Gzy78326e', 'azamkhan.swe@diu.edu.bd', '2025-02-12 04:59:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `borrowed_money`
--
ALTER TABLE `borrowed_money`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lent_money`
--
ALTER TABLE `lent_money`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `savings_goals`
--
ALTER TABLE `savings_goals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `borrowed_money`
--
ALTER TABLE `borrowed_money`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lent_money`
--
ALTER TABLE `lent_money`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `savings_goals`
--
ALTER TABLE `savings_goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `borrowed_money`
--
ALTER TABLE `borrowed_money`
  ADD CONSTRAINT `borrowed_money_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `lent_money`
--
ALTER TABLE `lent_money`
  ADD CONSTRAINT `lent_money_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `savings_goals`
--
ALTER TABLE `savings_goals`
  ADD CONSTRAINT `savings_goals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
