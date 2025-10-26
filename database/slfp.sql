-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 06, 2022 at 10:30 AM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 7.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `slfp`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts_list`
--

CREATE TABLE `contacts_list` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `Message` text NOT NULL,
  `sent_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `m_grativity`
--

CREATE TABLE `m_grativity` (
  `computer_no` varchar(200) NOT NULL,
  `name` varchar(200) NOT NULL,
  `grativity_payment` int(200) NOT NULL,
  `payment_for` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_grativity`
--

INSERT INTO `m_grativity` (`computer_no`, `name`, `grativity_payment`, `payment_for`) VALUES
('123', 'dithara', 25000, 'සාමාජිකයාගේ මවගේ අභාවය');

-- --------------------------------------------------------

--
-- Table structure for table `m_salary`
--

CREATE TABLE `m_salary` (
  `member_id` varchar(100) NOT NULL,
  `month` varchar(200) NOT NULL,
  `fee` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(100) NOT NULL,
  `computer_no` varchar(100) NOT NULL,
  `month` varchar(100) NOT NULL,
  `fee` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`id`, `computer_no`, `month`, `fee`) VALUES
(1, '123', 'අප්‍රේල්', '50000');

-- --------------------------------------------------------

--
-- Table structure for table `reg`
--

CREATE TABLE `reg` (
  `computer_no` varchar(20) NOT NULL,
  `member_id` varchar(20) NOT NULL,
  `service_no` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `nic` varchar(12) NOT NULL,
  `t_no` int(10) NOT NULL,
  `Divition` varchar(100) NOT NULL,
  `Designation` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reg`
--

INSERT INTO `reg` (`computer_no`, `member_id`, `service_no`, `name`, `nic`, `t_no`, `Divition`, `Designation`) VALUES
('123', '123', '123', ' dithara premachandra ', '200456328756', 118569245, 'port', 'port');

-- --------------------------------------------------------

--
-- Table structure for table `upload`
--

CREATE TABLE `upload` (
  `id` int(11) NOT NULL,
  `fname` text NOT NULL,
  `name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `upload`
--

INSERT INTO `upload` (`id`, `fname`, `name`) VALUES
(1, 'grativity form.pdf', 'grativity form.pdf'),
(2, 'confirmation form of Member Application.pdf', 'confirmation form of Member Application.pdf'),
(3, 'Member Application.pdf', 'Member Application.pdf'),
(4, 'Anuradhapura bangalo.pdf', 'Anuradhapura bangalo.pdf'),
(5, 'katharagama bangalo.pdf', 'katharagama bangalo.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `computer_no` varchar(100) NOT NULL,
  `member_id` varchar(100) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `service_no` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Division` varchar(100) NOT NULL,
  `Designation` varchar(100) NOT NULL,
  `Contact_Number` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `computer_no`, `member_id`, `Name`, `service_no`, `password`, `Division`, `Designation`, `Contact_Number`) VALUES
(1, '', 'admin', 'admin', '', '5f4dcc3b5aa765d61d8327deb882cf99', 'admin', 'admin', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts_list`
--
ALTER TABLE `contacts_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reg`
--
ALTER TABLE `reg`
  ADD PRIMARY KEY (`computer_no`);

--
-- Indexes for table `upload`
--
ALTER TABLE `upload`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts_list`
--
ALTER TABLE `contacts_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `upload`
--
ALTER TABLE `upload`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
