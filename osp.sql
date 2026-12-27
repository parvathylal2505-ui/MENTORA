-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 06:54 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `osp`
--

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `id` int(11) NOT NULL,
  `student` int(11) NOT NULL,
  `exam` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `file` varchar(200) NOT NULL,
  `mark` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`id`, `student`, `exam`, `date`, `file`, `mark`) VALUES
(1, 4, 1, '2025-09-10 07:29:52', 'media/download (3).jpg', 55),
(2, 6, 2, '2025-09-10 12:23:14', 'media/1756900062_1756881154_pexels-rileyfranzke-1822838.jpg', 40),
(3, 5, 2, '2025-09-11 03:57:48', 'media/1756900062_1756881154_pexels-rileyfranzke-1822838.jpg', 32),
(4, 4, 3, '2025-09-13 09:41:36', 'media/Screenshot 2025-09-09 184603.png', 30);

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `msg` varchar(200) NOT NULL,
  `sender` int(11) NOT NULL,
  `receiver` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id`, `msg`, `sender`, `receiver`, `time`) VALUES
(1, 'hiiiiiiiiiii', 11, 2, '2025-09-10 15:40:01'),
(2, 'heloo\r\n', 2, 11, '2025-09-10 15:53:59'),
(3, 'hiii 🐽🥊', 11, 2, '2025-09-10 16:06:02'),
(4, 'hiii', 3, 12, '2025-09-10 17:46:56'),
(5, 'hii', 12, 3, '2025-09-10 17:52:11'),
(6, 'mb', 2, 11, '2025-09-13 15:03:46'),
(7, 'sjhflksje', 11, 2, '2025-09-13 15:10:49'),
(8, 'hellooooooo\r\n', 2, 11, '2025-09-15 14:24:10'),
(9, 'kjh', 2, 11, '2025-09-15 14:49:11'),
(10, 'jgh', 2, 11, '2025-09-15 15:06:39');

-- --------------------------------------------------------

--
-- Table structure for table `doubt`
--

CREATE TABLE `doubt` (
  `id` int(11) NOT NULL,
  `vedio_id` int(11) NOT NULL,
  `doubt` varchar(200) NOT NULL,
  `student_id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `doubt`
--

INSERT INTO `doubt` (`id`, `vedio_id`, `doubt`, `student_id`, `date`) VALUES
(1, 1, '..........', 4, '2025-09-10 11:33:56'),
(2, 2, 'what is .....', 6, '2025-09-10 12:18:00'),
(3, 3, 'helloooo', 4, '2025-09-13 09:36:55'),
(4, 3, 'jh', 4, '2025-09-15 09:19:50');

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `instructions` varchar(200) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `file` varchar(200) NOT NULL,
  `dept` varchar(200) NOT NULL,
  `staff` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`id`, `title`, `instructions`, `date`, `file`, `dept`, `staff`) VALUES
(1, 'Computer Exam', '1.......................', '2025-09-10 04:28:22', 'media/1091-the-boy-and-the-drum.pdf', 'BCA', 2),
(2, 'SQL EXAM', 'd1.', '2025-09-10 12:16:40', 'media/sample.pdf', 'BBA', 3),
(3, 'alooo', 'vjhfkytg1', '2025-09-13 09:33:03', 'media/Screenshot 2025-09-09 190935.png', 'BCA', 2);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `login_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` enum('teacher','student','parent','admin') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`login_id`, `user_id`, `user_name`, `password`, `user_type`, `status`) VALUES
(0, 0, 'admin', 'admin', 'admin', 'active'),
(1, 1, 'john@gmail.com', 'John@123', 'teacher', 'active'),
(3, 1, 'nandanaps4567@gmail.com', 'Nandana@123', 'student', 'active'),
(4, 2, 'parvathylal3456@gmail.com', 'Parvathy@123', 'student', 'active'),
(5, 3, 'yuktharajeev004@gmail.com', 'Yuktha@123', 'student', 'active'),
(13, 8, 'bindhu123@gmail.com', 'Bindhu@123', 'parent', 'active'),
(14, 2, 'aa@mail.com', 'Aa@12345', 'teacher', 'active'),
(15, 4, 'st@mail.com', 'St@12345', 'student', 'active'),
(18, 11, 'pa@mail.com', 'Pa@12345', 'parent', 'active'),
(19, 3, 'bb@mail.com', 'Bb@12345', 'teacher', 'active'),
(20, 5, 'ss@mail.com', 'Ss@12345', 'student', 'active'),
(21, 6, 'stu@mail.com', 'St@12345', 'student', 'active'),
(22, 12, 'pp@mail.com', 'Pp@12345', 'parent', 'active'),
(23, 4, 'nimnavijay9876@mail.com', 'Nimna@12345', 'teacher', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `note`
--

CREATE TABLE `note` (
  `id` int(11) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `note` varchar(255) NOT NULL,
  `dept` varchar(100) NOT NULL,
  `staff` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `note`
--

INSERT INTO `note` (`id`, `topic`, `description`, `date`, `note`, `dept`, `staff`) VALUES
(1, 'Computer Application', '........................................', '2025-09-09 12:57:35', 'media/1091-the-boy-and-the-drum.pdf', 'BCA', 2),
(2, 'Notes', '$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$', '2025-09-10 17:44:26', 'media/1091-the-boy-and-the-drum.pdf', 'BBA', 3),
(3, 'project', 'project review', '2025-09-13 15:02:11', 'media/OSP second review.pdf', 'BCA', 2);

-- --------------------------------------------------------

--
-- Table structure for table `parentregistration`
--

CREATE TABLE `parentregistration` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) DEFAULT NULL,
  `student_rollno` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `parentregistration`
--

INSERT INTO `parentregistration` (`id`, `staff_id`, `student_rollno`, `full_name`, `email`, `phone_no`) VALUES
(8, '1', '2', 'Bindhu Lal', 'bindhu123@gmail.com', '9956454254'),
(11, '2', '4', 'pa', 'pa@mail.com', '9876543212'),
(12, '3', '5', 'pp', 'pp@mail.com', '9872345679');

-- --------------------------------------------------------

--
-- Table structure for table `studentregistration`
--

CREATE TABLE `studentregistration` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) DEFAULT NULL,
  `student_rollno` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `department` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `studentregistration`
--

INSERT INTO `studentregistration` (`id`, `staff_id`, `student_rollno`, `full_name`, `email`, `phone`, `department`) VALUES
(1, '1', '2979', 'Nandana PS', 'nandanaps4567@gmail.com', '9956454254', 'BCA'),
(2, '1', '2983', 'Parvathy Lal', 'parvathylal3456@gmail.com', '9876543232', 'BCA'),
(3, '1', '2986', 'Yuktha Rajeev', 'yuktharajeev004@gmail.com', '9876543232', 'BCA'),
(4, '2', '33', 'st', 'st@mail.com', '9876541234', 'BCA'),
(5, '3', '34', 'stu', 'ss@mail.com', '8765432345', 'BBA'),
(6, '3', '36', 'qh', 'stu@mail.com', '9876543234', 'BBA');

-- --------------------------------------------------------

--
-- Table structure for table `teacherregistration`
--

CREATE TABLE `teacherregistration` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacherregistration`
--

INSERT INTO `teacherregistration` (`id`, `staff_id`, `full_name`, `email`, `phone_no`, `qualification`, `address`) VALUES
(1, 'CS-2023/122', 'John', 'john@gmail.com', '8565656565', 'MCA', 'Kaloor'),
(2, '11SNGIST22', 'aa', 'aa@mail.com', '9876543210', 'MCA', 'AAAAAAABBBBBBBBBB'),
(3, '11SNGIST25', 'bb', 'bb@mail.com', '9878765432', 'MBA\r\n', 'ghjdfg'),
(4, '11SNGIST3', 'Nimna Vijay', 'nimnavijay9876@mail.com', '9876544354', 'MCA', 'dufbvb');

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `id` int(11) NOT NULL,
  `topic` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `video` varchar(200) NOT NULL,
  `dept` varchar(200) NOT NULL,
  `staff` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`id`, `topic`, `description`, `date`, `video`, `dept`, `staff`) VALUES
(1, 'New Topic', '..............................................', '2025-09-09 07:02:39', 'media/22182-325698769_small.mp4', 'BCA', 2),
(2, 'New Topics', '##############################', '2025-09-10 12:10:46', 'media/video-2.mp4', 'BBA', 3),
(3, 'CF', 'computer system', '2025-09-13 09:31:27', 'media/UNIT 1- 1. Parts of a Computer System - PIXEL CLASSROOM (720p, h264).mp4', 'BCA', 2);

-- --------------------------------------------------------

--
-- Table structure for table `v_attendence`
--

CREATE TABLE `v_attendence` (
  `id` int(11) NOT NULL,
  `vedio_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `v_attendence`
--

INSERT INTO `v_attendence` (`id`, `vedio_id`, `student_id`, `date`) VALUES
(1, 1, 4, '2025-09-09 10:16:21'),
(2, 2, 6, '2025-09-10 12:17:40'),
(3, 2, 5, '2025-09-10 12:25:26'),
(4, 3, 4, '2025-09-13 09:36:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doubt`
--
ALTER TABLE `doubt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`login_id`),
  ADD UNIQUE KEY `user_name` (`user_name`);

--
-- Indexes for table `note`
--
ALTER TABLE `note`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parentregistration`
--
ALTER TABLE `parentregistration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `studentregistration`
--
ALTER TABLE `studentregistration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `teacherregistration`
--
ALTER TABLE `teacherregistration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `v_attendence`
--
ALTER TABLE `v_attendence`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `doubt`
--
ALTER TABLE `doubt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `exam`
--
ALTER TABLE `exam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `note`
--
ALTER TABLE `note`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parentregistration`
--
ALTER TABLE `parentregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `studentregistration`
--
ALTER TABLE `studentregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `teacherregistration`
--
ALTER TABLE `teacherregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `v_attendence`
--
ALTER TABLE `v_attendence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
