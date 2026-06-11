-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2023 at 07:04 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hm`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `fname`, `email`, `phone`, `message`) VALUES
(1, 'eris', 'erismustafa@gmail.com', '044380789', 'Hhh is the one who wants the house to go with us to get a '),
(2, 'eris', 'email@gmail.com', '9987348932', '6pm you are having fun with the family in a while and then we got to get ');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip` varchar(255) NOT NULL,
  `card` int(16) NOT NULL,
  `expdate` varchar(255) NOT NULL,
  `cvv` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`id`, `user_id`, `name`, `email`, `address`, `city`, `state`, `zip`, `card`, `expdate`, `cvv`) VALUES
(1, 0, 'Ylli', 'yllimustafa99@gmail.com', 'Skenderbeu', 'Lipjan', 'kosovo', '14000', 1234, '12/54', '234');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `emri` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm_password` varchar(255) NOT NULL,
  `is_admin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `emri`, `username`, `email`, `password`, `confirm_password`, `is_admin`) VALUES
(4, 'eris', 'erismustafaa', 'erismustaffa@gmail.com', '$2y$10$CroZi5oj2wdq4OzMDlrKhul1V/1cGn1MnTyPGWqWDTMJje6xmhoFu', '$2y$10$cSOIqavnQh1bpMqMuzl/sOVtHRUFYhZZH9ivjfvSRvFiSfdD/TCH6', ''),
(6, 'eris', 'ERIS', 'eris@gmail.com', '$2y$10$NovzfcL29GEaf0YbB4Ks/eB6mS3kfYbufuN6EVr/0Ep5tg0q8e9IO', '$2y$10$xGTfiQ8FTs0sOZxgAAiv1eBo5Vw5xQAaQ7xUuOuStlzUW2yLtPzPK', ''),
(7, 'eris', 'eris', 'eriseris@gmail.com', '$2y$10$x0smkqtlil7DKl0jd9qmDOHy.i7uMyOR6o7ddCoguwSmuICrZDCI.', '$2y$10$ZBW9iCRpwwm.xVZvYssEJuZTyefsQBIrsFvLfNer.GfVZgxGrxboG', ''),
(8, 'erismustafa', 'erismusstafa', 'erismusstafa@gmail.com', '$2y$10$m7rXI6./RxKRzy2nKoyTveupFBj3a7rK5IdrzF0sgTT2NZuGq/vdy', '$2y$10$PbeQN5ScGHe2WW3EngB0Y.SukSwVkzDuupsekAmbLPDN6CUVD/8dy', ''),
(9, 'eris1', 'eris23', 'erismustafaa@gmail.com', '$2y$10$YFXUL84w/MTQ6PLq.VIuweKxW5j3wV2NiZcy97.zc2uewypQSg2yC', '$2y$10$k3DDr8mfXJFiw1BQaK/2rOQBkYpwDoI0PASr0QVgt5Gx1iIX.VA2q', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`,`name`,`email`,`address`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
