-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2023 at 02:19 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `odms`
--

-- --------------------------------------------------------

--
-- Table structure for table `death_info`
--

CREATE TABLE `death_info` (
  `death_id` int(11) NOT NULL,
  `user_id` int(255) NOT NULL,
  `death_name` varchar(255) NOT NULL,
  `death_cnic` varchar(255) NOT NULL,
  `death_age` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `death_info`
--

INSERT INTO `death_info` (`death_id`, `user_id`, `death_name`, `death_cnic`, `death_age`, `timestamp`) VALUES
(7, 40, 'Murtza Ali Hussain', '41504-1111111-1', '25', '2023-11-26 07:11:52');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `employee_email` varchar(255) NOT NULL,
  `employee_password` varchar(255) NOT NULL,
  `employee_mobile` varchar(15) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `user_id`, `employee_name`, `employee_email`, `employee_password`, `employee_mobile`, `state`, `city`) VALUES
(3, '43', 'Kashif', 'kashif@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '123456789', 'sindh', 'hyderabad');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `feedback_text` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `user_id`, `feedback_text`, `timestamp`) VALUES
(1, '40', 'asdasd', '2023-11-26 08:59:02'),
(2, '40', 'asdasd', '2023-11-26 08:59:21'),
(3, '40', 'aasdasd', '2023-11-26 09:00:14'),
(4, '40', 'Nice Dashboard', '2023-11-26 09:00:17'),
(5, '40', 'Nice Dashboard', '2023-11-26 09:00:19'),
(6, '40', 'Nice Dashboard', '2023-11-26 09:00:21'),
(7, '40', 'well', '2023-11-26 09:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `user_id` int(255) NOT NULL,
  `name_of_person` varchar(255) NOT NULL,
  `relationship_to_head` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` int(11) NOT NULL,
  `marital_status` varchar(255) NOT NULL,
  `religion` varchar(255) NOT NULL,
  `disability` enum('Yes','No') NOT NULL,
  `sc_st_status` enum('Yes','No') NOT NULL,
  `mother_tongue` varchar(255) NOT NULL,
  `literacy_status` varchar(255) NOT NULL,
  `work_last_year` varchar(255) NOT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `industry_trade_services` varchar(255) DEFAULT NULL,
  `class_of_work` varchar(255) DEFAULT NULL,
  `qualification_type` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `village_town` varchar(255) NOT NULL,
  `cnic` varchar(15) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `user_id`, `name_of_person`, `relationship_to_head`, `gender`, `date_of_birth`, `age`, `marital_status`, `religion`, `disability`, `sc_st_status`, `mother_tongue`, `literacy_status`, `work_last_year`, `occupation`, `industry_trade_services`, `class_of_work`, `qualification_type`, `country_name`, `state`, `district`, `village_town`, `cnic`, `contact`, `status`, `reason`) VALUES
(39, 40, 'Murtza Ali Hussain', 'Son', 'male', '1998-11-11', 25, 'married', 'Islam', 'Yes', 'Yes', 'Urdu', 'Literacy', 'Worked Less Than 6 Months', 'Teacher', 'N/A', 'N/A', 'PhD', 'Pakistan', 'sindh', 'jamshoro', 'Jamshoro', '41504-xxxxxxx-1', '0301-xxxxxx1', 'Pending', ''),
(40, 40, 'Ali Khan', 'Son', 'Male', '1990-05-15', 32, 'single', 'Islam', 'No', '', 'Urdu', 'Illiteracy', 'Yes', 'Engineer', 'Technology', 'Professional', 'Bachelor', 'Pakistan', 'Punjab', 'Lahore', 'Model Town', '12345-6789012-3', '1234567890', 'Pending', ''),
(41, 40, 'Murtza Ali Hussain', 'Son', 'male', '1998-11-11', 25, 'single', 'Islam', 'Yes', 'Yes', 'Urdu', 'Literacy', 'Worked Less Than 6 Months', 'Teacher', 'N/A', 'N/A', 'PhD', 'Pakistan', 'sindh', 'jamshoro', 'Jamshoro', '41504-1111111-1', '0301-xxxxxx1', 'Pending', ''),
(42, 40, 'Ali Khan', 'Son', 'Male', '1990-05-15', 32, 'widowed', 'Islam', 'No', 'Yes', 'Urdu', 'Literacy', 'Yes', 'Engineer', 'Technology', 'Professional', 'Bachelor', 'Pakistan', 'Punjab', 'Lahore', 'Model Town', '12345-6789012-3', '1234567890', 'Pending', ''),
(43, 40, 'Murtza Ali Hussain', 'Son', 'male', '1998-11-11', 25, 'married', 'Islam', 'Yes', 'Yes', 'Urdu', 'Illiteracy', 'Worked Less Than 6 Months', 'Teacher', 'N/A', 'N/A', 'PhD', 'Pakistan', 'sindh', 'jamshoro', 'Jamshoro', '41504-xxxxxxx-1', '0301-xxxxxx1', 'Pending', ''),
(44, 40, 'abc', 'Son', 'male', '1111-05-04', 78, 'married', 'Islam', 'No', 'No', 'Urdu', 'illiteracy', 'Non Worker', 'Teacher', 'N/A', 'N/A', 'Graduate', 'Pakistan', 'sindh', 'hyderabad', 'Jamshoro', '45454654654', '4578212455', 'Pending', NULL),
(45, 40, 'adasd', 's', 'male', '8888-08-07', 88, 'Divorced', '88', 'Yes', 'Yes', '8', 'literacy', 'Worked More Than 6 Months', '8', '8', '8', 'SSC', '8', 'sindh', 'kasur', '8', '888', '8', 'Pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `profile_id` int(11) NOT NULL,
  `user_id` int(255) DEFAULT NULL,
  `name_of_person` varchar(255) DEFAULT NULL,
  `relationship_to_head` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `marital_status` varchar(255) DEFAULT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `disability` varchar(255) DEFAULT NULL,
  `sc_st_status` varchar(255) DEFAULT NULL,
  `mother_tongue` varchar(255) DEFAULT NULL,
  `literacy_status` varchar(255) DEFAULT NULL,
  `work_last_year` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `industry_trade_services` varchar(255) DEFAULT NULL,
  `class_of_work` varchar(255) DEFAULT NULL,
  `qualification_type` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `village_town` varchar(255) DEFAULT NULL,
  `cnic` varchar(255) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`profile_id`, `user_id`, `name_of_person`, `relationship_to_head`, `gender`, `date_of_birth`, `age`, `marital_status`, `religion`, `disability`, `sc_st_status`, `mother_tongue`, `literacy_status`, `work_last_year`, `occupation`, `industry_trade_services`, `class_of_work`, `qualification_type`, `country_name`, `state`, `district`, `village_town`, `cnic`, `contact`) VALUES
(1, 40, 'Shahzad', 'Father', 'male', '2023-11-04', 23, 'married', 'Islam', 'no', 'no', 'Sindhi', 'literacy', 'Worked Less Than 6 Months', 'Teacher', 'N/A', 'N/A', 'PhD', 'Pakistan', 'sindh', 'nankanasahib', 'Jamshoro', '41205-5038630-3', '58454645');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_type` varchar(255) DEFAULT 'User'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `user_type`) VALUES
(32, 'admin', 'admin@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'Admin'),
(40, 'Shazad', 'shahzad@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'User'),
(43, 'Kashif', 'kashif@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'Employee');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `death_info`
--
ALTER TABLE `death_info`
  ADD PRIMARY KEY (`death_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`profile_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `death_info`
--
ALTER TABLE `death_info`
  MODIFY `death_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
