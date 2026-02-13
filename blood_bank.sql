-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2024 at 05:48 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood bank`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_registration`
--

CREATE TABLE `admin_registration` (
  `id` int(255) NOT NULL,
  `admin_username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_registration`
--

INSERT INTO `admin_registration` (`id`, `admin_username`, `email`, `mobile`, `password`, `cpassword`) VALUES
(2, 'Ankleshwar Singh', 'ankleshwarsingh485@gmail.com', '6387092485', '$2y$10$mrVHJ6iz7CfkiDHAmn1ezuhR24aOQ4czprFDqwagB5dsl0JhMP1GC', '$2y$10$Od/xO9elmY4KZMsN.HwKau1niEgtFzVJdj8rDVgsnQP4I18sf1NAu');

-- --------------------------------------------------------

--
-- Table structure for table `blood_request`
--

CREATE TABLE `blood_request` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `mobile` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `blood_group` varchar(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blood_request`
--

INSERT INTO `blood_request` (`id`, `name`, `mobile`, `email`, `blood_group`, `status`) VALUES
(1, 'Ankleshwar Singh', '6387092485', 'ankleshwarsingh@gmail.com', 'B+', 'Approved'),
(2, 'Ankleshwar Singh', '06387092485', 'singhtenthouse001@gmail.com', 'Select Your', 'Approved'),
(3, 'Ankleshwar Singh', '06387092485', 'singhtenthouse@gmail.com', 'AB+', 'Approved'),
(4, 'Ankleshwar Singh', '06387092485', 'sifghg01@gmail.com', 'A-', 'Approved'),
(5, 'Ankleshwar Singh', '06387092485', 'singhtentho@gmail.com', 'B+', 'Approved'),
(6, 'Ankleshwar Singh', '06387092485', 'singhtenthou@gmail.com', 'A+', 'Approved'),
(7, 'Ankleshwar Singh', '06387092485', 'sashjdgas@gmail.com', 'A+', 'Approved'),
(8, 'Ritesh Singh', '6387092485', 'ritechsingh@gmail.com', 'B+', 'Approved'),
(9, 'Ankleshwar Singh', '6387092485', 'anku@gmail.com', 'A+', 'Approved'),
(10, 'Adarsh Tripathi', '9832487389', 'adarshmedia@gmail.com', 'O+', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `id` int(50) NOT NULL,
  `city_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`id`, `city_name`) VALUES
(11, 'Gorakhpur'),
(12, 'Deoria'),
(13, 'Basti'),
(14, 'Gonda'),
(15, 'Lucknow'),
(16, 'Kushinagar');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `blood_group` varchar(50) NOT NULL,
  `dob` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `blood` int(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `username`, `blood_group`, `dob`, `email`, `mobile`, `blood`, `city`, `password`, `cpassword`, `image`) VALUES
(1, 'Ankleshwar Singh', 'A+', '2005-02-03', 'ankleshwarsingh485@gmail.com', '6387092485', 4, 'Gorakhpur', '$2y$10$ftWW9oVc.cTEa1nn2SP0lOH8NFhIHrKnp9c21TG8R7v2bl1L7KANW', '$2y$10$UzI.QWKb8LObtI35VdQje.3/rdM9p5c5qw1t7PaKnd/GnDXQkfRia', 'profile1.jpg'),
(2, 'Vivek Mishra', 'B+', '2003-12-06', 'vivekmishra@gmail.com', '8303674915', 2, 'Santkabir Nagar', '$2y$10$Crx.7ruojzNBX67NJXgCWelFDx5r5CxKwvji5OaQcMh.UiS8gUGom', '$2y$10$Q2nCqDUIhesTQ9OzDthVYuOSAUbkEePtIOal8.duWCd1R0y78V8zK', 'profile2.jpg'),
(3, 'Raunit Dubey', 'O+', '2003-03-30', 'raunitdubey@gmail.com', '9792097398', 0, 'Kushinagar', '$2y$10$li0qwpj9zWu12JBH8VWBLOopv4EsKFNsDwW0lrY/GFg.Epy54Ym/u', '$2y$10$GYatbn9FAjF.Qw81QEY2zOYWnqsx4kj/VoBTfHB37HVvZ1gtm7Hfa', 'profile.jpg'),
(4, 'Nikhil Choudhary', 'A+', '2002-09-18', 'nikhilchoudhary@gmail.com', '8009079438', 8, 'Gorakhpur', '$2y$10$SwO8acw0vCMl8UDNPZf8COdW6fG6BIBt.bE.tHvGeQjrhQQhTORTy', '$2y$10$Zxz3mmePPZU7m2cJ4nALb./I.CQOoPf2pdXC8GF1Fp5wMy0BMLOWK', 'profile5.jpg'),
(5, 'Chirag Tripathi', 'AB+', '2003-10-23', 'chiraganmolces@gmail.com', '7800292991', 0, 'Kushinagar', '$2y$10$WQcQXVc6NTdXpiOJEqjhiO41t7mN6ugZ0hBqzbL0TUEh73Ls4o4vi', '$2y$10$1LO9Ud.VI1VNAVuIiW/rS.zUQ3RhXeAerQjwBq2hfqBz6DM4H56l6', 'profile3.jpg'),
(6, 'Ansh Singh', 'A+', '2004-05-18', 'anshsingh@gmail.com', '7233885267', 12, 'Gorakhpur', '$2y$10$5zboH9QCokob0ja/OIh2V.XLCukU7GP6SU7JEvjGNvBVt2kLn1qTW', '$2y$10$xHLYYDybuF4jYmCHwqTpX.A1g37jkzJch1ZakQRmHBIN6yxunpXla', 'profile4.jpg'),
(7, 'Ankleshwar Singh', 'O+', '2023-10-25', 'singhtenthouse@gmail.com', '6387092485', 0, 'Gorakhpur', '$2y$10$eobjQihMqzOuDhXnVgc2KegoIWZxX7GHQ39W36DkpHQqibubqfPLy', '$2y$10$xlIwZ6mRIkcE890XT1sZrebP0TcCx/qc3h60Xh6lO4rAR6pa6DCiW', 'IMG_20221024_184744.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_registration`
--
ALTER TABLE `admin_registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blood_request`
--
ALTER TABLE `blood_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_registration`
--
ALTER TABLE `admin_registration`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blood_request`
--
ALTER TABLE `blood_request`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
