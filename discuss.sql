-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 08:40 AM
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
-- Database: `discuss`
--

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `id` int(100) NOT NULL,
  `answer` varchar(300) NOT NULL,
  `question_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`id`, `answer`, `question_id`, `user_id`) VALUES
(1, 'php is not dead because ai is only hype ', 1, 1),
(2, 'yes, java is a very good programing language ', 4, 1),
(3, 'php never die.', 1, 1),
(4, 'depands on your intrest.\r\n\r\n', 3, 1),
(5, 'i think you should go with oneplus nord ce3 lite 5g because i have same phone.', 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(30) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`) VALUES
(1, 'mobile'),
(2, 'laptop'),
(3, 'food'),
(4, 'coding'),
(5, 'general');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `id` int(30) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(300) NOT NULL,
  `category_id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `title`, `description`, `category_id`, `user_id`) VALUES
(4, 'is java good proframing language ?', 'is java good proframing language', 4, 29),
(14, 'who is the pm of india ?', 'anyone can give answer ?', 5, 1),
(15, 'what is the full form of php ?', 'tell me full form of php!', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `address`) VALUES
(1, 'sunil', 'sunil@gmail.com', 'sunil', 'ager nager  prem nagar delhi86'),
(2, 'anil', 'anil@gmail.com', '1234', 'delhi'),
(3, 'anil', 'anil@gmail.com', '1234', 'delhi'),
(4, 'anil', 'anil@gmail.com', '1234', 'delhi'),
(5, 'anil', 'anil@gmail.com', '1234', 'delhi'),
(6, '', '', '', ''),
(7, '', '', '', ''),
(8, '', '', '', ''),
(9, '', '', '', ''),
(10, 'amlesh', 'amlesh6274kumar@gmail.com', 'amlesh123', 'noida'),
(11, 'abcd', ' abcd@gmail.com', '123', 'ager nager'),
(12, 'ashish', 'ashish@gmail.com', '123', 'delhi '),
(13, 'amlesh', 'himanshu@gmail.com', 'df', 'asda'),
(14, 'himu123', 'hk7158466@gmail.com', 'sdkkfn', 'kassnd'),
(15, 'admin', 'admin@gmail.com', 'Test@12345', '1234'),
(16, 'root', '', '', ''),
(17, 'root', '', '', ''),
(18, 'root', '', '', ''),
(19, 'root', '', '', ''),
(20, 'root', '', '', ''),
(21, 'root', '', '', ''),
(22, 'root', '', '', ''),
(23, 'root', '', '', ''),
(24, 'root', '', '', ''),
(25, 'root', '', '', ''),
(26, 'root', '', '', ''),
(27, 'root', '', '', ''),
(28, 'root', '', '', ''),
(29, 'test', 'test@gmail.com', '123', 'florida '),
(30, 'kjdbks', 'harsh@gmail.com', 'js', 'lkaksnc'),
(31, 'kjdbks', 'harsh@gmail.com', 'js', 'lkaksnc');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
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
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
