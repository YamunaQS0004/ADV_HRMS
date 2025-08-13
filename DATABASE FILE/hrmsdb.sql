-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 21, 2025 at 10:24 AM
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
-- Database: `hrmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(55) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `fullname`, `email`, `updationDate`, `reset_token`, `reset_token_expiry`) VALUES
(1, 'admin', 'b7aa01a2a9ec2ace96a250d624b10fa4', 'Liam Moore', 'jogayamuna123@gmail.com', '2024-10-22 06:37:43', 'e2d58b6ec3e0ff43f4a615c039015c0fd3447981906cdd7431bba3bbe7efa36c', '2024-10-18 08:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `image`, `created_at`) VALUES
(1, 'Upcoming Holiday - Festival Leave', 'Dear Team, please note that the office will remain closed on March 25th due to the upcoming festival. Enjoy your holiday!', NULL, '2025-03-10 05:26:00'),
(2, 'Payroll Processing Update', 'Salary processing for this month will be completed by the 30th. Please ensure that your attendance records are updated.', NULL, '2025-03-10 05:26:00'),
(3, 'New Work From Home Policy', 'We have introduced a new work-from-home policy allowing employees to work remotely for up to 2 days a week. Please refer to the HR guidelines for more details.', NULL, '2025-03-10 05:26:00'),
(4, 'Mandatory Compliance Training', 'All employees are required to complete the annual compliance training by April 10th. The training link has been shared via email.', NULL, '2025-03-10 05:26:00'),
(5, 'Employee Referral Program', 'Refer talented candidates for open positions and earn rewards! Check the HR portal for eligible positions and referral bonuses.', NULL, '2025-03-10 05:26:00'),
(6, 'Annual Performance Review Schedule', 'Performance review meetings will be conducted from April 1st to April 15th. Managers will share the details with their teams.', NULL, '2025-03-10 05:26:00'),
(7, 'IT Security Alert - Password Change Required', 'As a security measure, all employees must reset their system passwords by March 20th. Please update your password via the IT portal.', NULL, '2025-03-10 05:26:00'),
(8, 'Health and Wellness Initiative', 'We are launching a wellness program with weekly fitness sessions and mental health support. Join us every Friday at 4 PM in the recreation hall.', NULL, '2025-03-10 05:26:00'),
(9, 'Company Anniversary Celebration', 'We are celebrating our company’s 10th anniversary on April 5th. Join us for an evening of fun, awards, and team bonding!', NULL, '2025-03-10 05:26:00'),
(10, 'Important Update - Attendance System', 'The new biometric attendance system will be implemented from April 1st. Ensure your fingerprint is registered with HR.', NULL, '2025-03-10 05:26:00');

-- --------------------------------------------------------

--
-- Table structure for table `employee_payroll`
--

CREATE TABLE `employee_payroll` (
  `id` int(11) NOT NULL,
  `empid` varchar(50) NOT NULL,
  `empname` varchar(255) NOT NULL,
  `doj` date NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `workmail` varchar(100) DEFAULT NULL,
  `payperiod` varchar(255) NOT NULL,
  `paydate` date NOT NULL,
  `annual_ctc` decimal(10,2) DEFAULT NULL,
  `basicsalary` decimal(10,2) DEFAULT NULL,
  `hra` decimal(10,2) DEFAULT NULL,
  `fa` decimal(10,2) DEFAULT NULL,
  `cost_to_comp` decimal(10,2) DEFAULT NULL,
  `gross` decimal(10,2) DEFAULT NULL,
  `personalmail` varchar(255) NOT NULL,
  `mobilenumber` varchar(15) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `pan` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `account_holder` varchar(100) DEFAULT NULL,
  `bank` varchar(100) DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `ifsc` varchar(20) DEFAULT NULL,
  `account_type` enum('Savings','Current','Fixed Deposit') DEFAULT NULL,
  `epf` decimal(10,2) DEFAULT NULL,
  `totaldeduction` decimal(10,2) DEFAULT NULL,
  `totalnet` decimal(10,2) DEFAULT NULL,
  `paiddays` int(11) DEFAULT NULL,
  `lop` int(11) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `organization_setup`
--

CREATE TABLE `organization_setup` (
  `id` int(11) NOT NULL,
  `org_name` varchar(255) NOT NULL,
  `num_employees` int(11) NOT NULL,
  `tax_id` varchar(50) NOT NULL,
  `reg_number` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fax` varchar(50) DEFAULT NULL,
  `address1` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `zipcode` varchar(10) NOT NULL,
  `nation` varchar(100) NOT NULL,
  `company_logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payslip`
--

CREATE TABLE `payslip` (
  `id` int(11) NOT NULL,
  `empname` varchar(100) NOT NULL,
  `empid` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `doj` date NOT NULL,
  `payperiod` varchar(50) NOT NULL,
  `paydate` date NOT NULL,
  `totalnet` decimal(10,2) NOT NULL,
  `totaldays` varchar(55) NOT NULL,
  `paiddays` decimal(10,2) NOT NULL,
  `lop` decimal(10,2) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `basicsalary` decimal(10,2) NOT NULL,
  `epf` decimal(10,2) NOT NULL,
  `hra` decimal(10,2) NOT NULL,
  `fa` decimal(10,2) NOT NULL,
  `gross` decimal(10,2) NOT NULL,
  `totaldeduction` decimal(10,2) NOT NULL,
  `logoPath` varchar(255) NOT NULL,
  `filePath` varchar(255) NOT NULL,
  `workmail` varchar(255) NOT NULL,
  `annual_ctc` decimal(10,2) NOT NULL,
  `cost_to_camp` decimal(10,2) NOT NULL,
  `perday` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payslip`
--

INSERT INTO `payslip` (`id`, `empname`, `empid`, `department`, `doj`, `payperiod`, `paydate`, `totalnet`, `totaldays`, `paiddays`, `lop`, `account_number`, `basicsalary`, `epf`, `hra`, `fa`, `gross`, `totaldeduction`, `logoPath`, `filePath`, `workmail`, `annual_ctc`, `cost_to_camp`, `perday`, `created_at`) VALUES
(1, 'Rajani Thapa', '122023', 'Digital Marketing', '2024-05-20', '2025, March', '2025-03-19', 9677.42, '31', 12.00, 19.00, '38715753247', 12500.00, 0.00, 0.00, 12500.00, 25000.00, 0.00, '', 'D:\\ADV-HRMS-dev\\admin\\payslip\\122023\\122023_payslip_2025_March.pdf', 'rajanithapa333@gmail.com', 300000.00, 300000.00, 806.45, '2025-03-19 11:50:54'),
(2, 'Vismitha C', '082023', 'Android Development', '2023-12-07', '2025, June', '2025-03-20', 15555.55, '30', 29.00, 2.00, '50100697296506', 8333.33, 0.00, 0.00, 8333.33, 16666.66, 0.00, '', 'D:\\xampp\\htdocs\\ADV-HRMS-new-20250320T052621Z-001\\ADV-HRMS-new\\admin\\payslip\\082023\\082023_payslip_2025_June.pdf', 'vismithac9@gmail.com', 200000.00, 200000.00, 536.40, '2025-03-20 05:48:42'),
(3, 'Swathi B', '202023', 'Web Development', '2025-03-19', '2025, June', '2025-03-20', 21516.13, '31', 29.00, 0.00, '', 12500.00, 1800.00, 200.00, 12500.00, 25000.00, 2000.00, '', 'D:\\xampp\\htdocs\\HRMS portal\\admin\\payslip\\202023\\202023_payslip_2025_June.pdf', 'swathi123@gmail.com', 300000.00, 300000.00, 741.94, '2025-03-20 10:21:17'),
(4, 'Aishwarya L', '062023', 'Web Development', '2023-12-19', '2025, March', '2025-03-20', 15903.23, '31', 29.00, 2.00, '50100689291942', 8500.00, 0.00, 0.00, 8500.00, 17000.00, 0.00, '', 'D:\\xampp\\htdocs\\HRMS portal\\admin\\payslip\\062023\\062023_payslip_2025_March.pdf', 'aishusuri2000@gmail.com', 204000.00, 204000.00, 548.39, '2025-03-20 10:23:16'),
(5, 'Aishwarya L', '062023', 'Web Development', '2023-12-19', '2025, June', '2025-03-20', 15903.23, '31', 29.00, 2.00, '50100689291942', 8500.00, 0.00, 0.00, 8500.00, 17000.00, 0.00, '', 'D:\\xampp\\htdocs\\HRMS portal\\admin\\payslip\\062023\\062023_payslip_2025_June.pdf', 'aishusuri2000@gmail.com', 204000.00, 204000.00, 548.39, '2025-03-20 10:25:17'),
(6, 'Suma M P', '192023', 'Web Development', '2025-03-03', '2025, November', '2025-03-20', 15903.23, '31', 29.00, 0.00, '50100458156230', 8500.00, 0.00, 0.00, 8500.00, 17000.00, 0.00, '', 'D:\\xampp\\htdocs\\HRMS portal\\admin\\payslip\\192023\\192023_payslip_2025_November.pdf', 'sumamp9@gmail.com', 204000.00, 204000.00, 548.39, '2025-03-20 10:28:02'),
(7, 'Suma M P', '192023', 'Web Development', '2025-03-03', '2025, March', '2025-03-20', 17000.00, '31', 31.00, 0.00, '50100458156230', 8500.00, 0.00, 0.00, 8500.00, 17000.00, 0.00, '', 'D:\\xampp\\htdocs\\HRMS portal\\admin\\payslip\\192023\\192023_payslip_2025_March.pdf', 'sumamp9@gmail.com', 204000.00, 204000.00, 548.39, '2025-03-20 10:31:02');

-- --------------------------------------------------------

--
-- Table structure for table `tblattendance`
--

CREATE TABLE `tblattendance` (
  `id` int(11) NOT NULL,
  `empid` varchar(100) DEFAULT NULL,
  `EmpName` varchar(300) NOT NULL,
  `Department` varchar(255) NOT NULL,
  `checkin_time` datetime DEFAULT NULL,
  `checkout_time` datetime DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblattendance`
--

INSERT INTO `tblattendance` (`id`, `empid`, `EmpName`, `Department`, `checkin_time`, `checkout_time`, `location`, `created_at`) VALUES
(1, '132023', 'Prathishta Almeda', 'Accounts', '2025-03-20 16:36:00', '2025-03-20 18:00:00', '', '2025-03-20 11:07:08'),
(2, '', '', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '', '2025-03-20 11:07:56'),
(3, '202023', 'Swathi B', 'Web Development', '2025-03-21 14:32:00', '2025-03-21 18:00:00', '', '2025-03-21 09:02:42'),
(4, '182023', 'Abhijit  Routray', 'Web Development', '2025-03-21 10:00:00', '2025-03-21 18:00:00', '', '2025-03-21 09:07:07');

-- --------------------------------------------------------

--
-- Table structure for table `tblcepleaves`
--

CREATE TABLE `tblcepleaves` (
  `id` int(11) NOT NULL,
  `Month` varchar(255) NOT NULL,
  `empid` varchar(150) NOT NULL,
  `Department` varchar(255) NOT NULL,
  `EmpName` varchar(250) NOT NULL,
  `CarryForward` varchar(100) NOT NULL,
  `CL` varchar(100) NOT NULL,
  `EL` varchar(100) NOT NULL,
  `PL` varchar(100) NOT NULL,
  `CompOff` varchar(100) NOT NULL,
  `Total_CEP` varchar(100) NOT NULL,
  `TotalLeave` varchar(100) NOT NULL,
  `LOP` varchar(100) NOT NULL,
  `TakenLeave` varchar(100) NOT NULL,
  `BalanceLeave` varchar(100) NOT NULL,
  `TotalPresent` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcepleaves`
--

INSERT INTO `tblcepleaves` (`id`, `Month`, `empid`, `Department`, `EmpName`, `CarryForward`, `CL`, `EL`, `PL`, `CompOff`, `Total_CEP`, `TotalLeave`, `LOP`, `TakenLeave`, `BalanceLeave`, `TotalPresent`) VALUES
(2, 'October', '062023', '', 'Aishwarya L', '10.5', '1', '1.5', '0', '1', '3.5', '14', '0', '0', '14', '31'),
(3, 'October', '082023', '', 'Vismitha C', '4.5', '1', '1.5', '0', '1', '3.5', '8', '0', '1', '7', '30'),
(4, 'October', '112023', '', 'Joga Yamuna', '5', '1', '0', '0', '1', '2', '7', '0', '7', '0', '24'),
(5, 'October', '122023', '', 'Rajani Thapa', '0', '1', '0', '0', '0', '1', '1', '0', '1', '0', '30'),
(6, 'October', '132023', '', 'Prathishta Almeda', '3', '1', '0', '0', '1', '2', '5', '0', '1', '4', '30'),
(7, 'October', '152023', '', 'Shiva Sahani', '0', '1', '0', '0', '0', '1', '1', '0', '0', '1', '31'),
(8, 'November', '052023', '', 'Kamal K N', '7', '1', '1.5', '0', '0', '2.5', '9.5', '0', '2', '7.5', '6'),
(9, 'November', '062023', '', 'Aishwarya L', '14', '1', '1.5', '0', '1', '3.5', '17.5', '0', '1', '16.5', ''),
(10, 'November', '082023', '', 'Vismitha C', '6', '1', '1.5', '0', '0', '2.5', '8.5', '0', '0', '8.5', '0'),
(11, 'November', '112023', '', 'Joga Yamuna', '0', '1', '1.5', '0', '1', '3.5', '3.5', '0', '1', '2.5', ''),
(12, 'November', '122023', '', 'Rajani Thapa', '0', '1', '0', '0', '0', '1', '1', '1', '1', '0', ''),
(13, 'November', '132023', '', 'Prathishta Almeda', '4', '1', '0', '0', '0', '1', '5', '0', '1', '4', ''),
(14, 'November', '152023', '', 'Shiva Sahani', '1', '1', '0', '0', '0', '1', '2', '0', '0', '2', ''),
(15, 'November', '162023', '', 'Aishwarya Rajashekar', '0', '1', '0', '0', '1', '1', '1', '0.5', '1', '0', ''),
(16, 'December', '052023', '', 'Kamal K N', '7.5', '1', '1.5', '0', '0', '2.5', '10', '', '2', '8', ''),
(17, 'December', '062023', '', 'Aishwarya L', '17.5', '1', '1.5', '0', '0', '2.5', '20', '', '2', '18', ''),
(19, 'December', '082023', '', 'Vismitha C', '8.5', '1', '1.5', '0', '1', '3.5', '12', '', '4', '8', ''),
(20, 'December', '112023', '', 'Joga Yamuna', '2.5', '1', '1.5', '0', '1', '3.5', '6', '', '1', '5', ''),
(21, 'December', '122023', '', 'Rajani Thapa', '0', '1', '1.5', '0', '0', '2.5', '2.5', '1', '2.5', '-1', ''),
(22, 'December', '132023', '', 'Prathishta Almeda', '4', '1', '0', '0', '0', '1', '5', '', '2', '3', ''),
(23, 'December', '152023', '', 'Shiva Sahani', '2', '1', '0', '0', '0', '1', '3', '', '1', '2', ''),
(24, 'December', '162023', '', 'Aishwarya Rajashekar', '0', '1', '0', '0', '1', '2', '2', '', '2', '0', ''),
(25, 'January', '052023', '', 'Kamal K N', '8', '1', '1.5', '0', '0', '2.5', '10.5', '', '', '10.5', ''),
(26, 'January', '062023', '', 'Aishwarya L', '18', '1', '1.5', '0', '0', '2.5', '20.5', '', '4', '16.5', ''),
(27, 'January', '082023', '', 'Vismitha C', '8', '1', '1.5', '', '', '2.5', '10.5', '', '1', '9.5', ''),
(28, 'January', '112023', '', 'Joga Yamuna', '5', '1', '1.5', '', '', '2.5', '7.5', '', '1', '6.5', ''),
(29, 'January', '122023', '', 'Rajani Thapa', '0', '1', '1.5', '', '', '2.5', '2.5', '', '2', '0.5', ''),
(30, 'January', '132023', '', 'Prathishta Almeda', '3', '1', '1.5', '', '', '2.5', '5.5', '', '2', '3.5', ''),
(31, 'January', '152023', '', 'Shiva Sahani', '2', '1', '0', '0', '0', '1', '3', '', '1', '2', ''),
(32, 'January', '162023', '', 'Aishwarya Rajashekar', '0', '1', '0', '0', '0', '1', '1', '1', '1', '-1', ''),
(33, 'January', '172023', '', 'Ms Charishma', '0', '1', '0', '0', '0', '1', '1', '', '', '1', ''),
(34, 'January', '182023', '', 'Abhijit  Routray', '0', '1', '0', '0', '0', '1', '1', '', '', '1', ''),
(35, 'February', '052023', '', 'Kamal K N', '10.5', '1', '1.5', '', '', '2.5', '13', '', '1', '12', ''),
(36, 'February', '062023', '', 'Aishwarya L', '16.5', '1', '1.5', '', '', '2.5', '19', '', '3', '16', ''),
(37, 'February', '082023', '', 'Vismitha C', '9.5', '1', '1.5', '', '', '2.5', '12', '', '3', '9', ''),
(38, 'February', '112023', '', 'Joga Yamuna', '6.5', '1', '1.5', '', '', '2.5', '9', '', '', '9', ''),
(39, 'February', '132023', '', 'Prathishta Almeda', '3.5', '1', '1.5', '', '', '2.5', '6', '', '2', '4', ''),
(40, 'February', '152023', '', 'Shiva Sahani', '2', '1', '0', '0', '', '1', '3', '', '2', '1', ''),
(41, 'February', '172023', '', 'Ms Charishma', '1', '1', '0', '0', '0', '1', '2', '', '', '2', ''),
(42, 'February', '182023', '', 'Abhijit  Routray', '1', '1', '0', '0', '0', '1', '2', '', '2', '0', ''),
(43, 'March', '052023', '', 'Kamal K N', '12', '1', '1.5', '', '1', '3.5', '15.5', '', '', '15.5', ''),
(44, 'March', '062023', '', 'Aishwarya L', '17', '1', '1.5', '', '', '2.5', '19.5', '', '', '19.5', ''),
(45, 'March', '082023', '', 'Vismitha C', '9', '1', '1.5', '', '1', '3.5', '12.5', '', '', '12.5', ''),
(46, 'March', '112023', '', 'Joga Yamuna', '9', '1', '1.5', '', '1', '3.5', '12.5', '', '', '12.5', ''),
(47, 'March', '132023', '', 'Prathishta Almeda', '4', '1', '1.5', '', '', '2.5', '6.5', '', '', '6.5', ''),
(48, 'March', '152023', '', 'Shiva Sahani', '1', '1', '0', '', '', '1', '2', '', '', '2', ''),
(49, 'March', '172023', '', 'Ms Charishma', '2', '1', '0', '', '1', '2', '4', '', '1', '3', ''),
(50, 'March', '182023', '', 'Abhijit  Routray', '0', '1', '0', '', '1', '2', '2', '', '', '2', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

CREATE TABLE `tbldepartments` (
  `id` int(11) NOT NULL,
  `DepartmentName` varchar(150) DEFAULT NULL,
  `DepartmentCode` varchar(50) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`id`, `DepartmentName`, `DepartmentCode`, `CreationDate`) VALUES
(1, 'Administration', 'ADM101', '2024-10-15 09:28:34'),
(2, 'Android Development', 'AND102', '2024-10-15 09:28:51'),
(3, 'Digital Marketing', 'DGM103', '2024-10-15 09:29:11'),
(4, 'Web Development', 'WEB104', '2024-10-15 09:29:29'),
(5, 'Accounts', 'ACC105', '2024-10-15 09:30:08'),
(8, 'Project Coordinator', 'PCC106', '2024-11-04 08:47:28'),
(9, 'Business Development Executive', 'BDE107', '2024-12-31 05:39:16');

-- --------------------------------------------------------

--
-- Table structure for table `tbldocuments`
--

CREATE TABLE `tbldocuments` (
  `id` int(11) NOT NULL,
  `empid` varchar(50) NOT NULL,
  `employee_name` varchar(500) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbldocuments`
--

INSERT INTO `tbldocuments` (`id`, `empid`, `employee_name`, `file_name`, `file_path`, `uploaded_at`) VALUES
(1, '122023', 'Rajani Thapa', 'Rajani Thapa DM-PGP Certificate.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Rajani Thapa DM-PGP Certificate.pdf', '2024-10-16 06:45:20'),
(2, '122023', 'Rajani Thapa', 'aadhar half.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/aadhar half.jpg', '2024-10-17 05:13:09'),
(3, '122023', 'Rajani Thapa', 'Pan Card.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Pan Card.jpg', '2024-10-17 05:13:59'),
(4, '062023', 'Aishwarya L', 'Aadhar.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Aadhar.pdf', '2024-10-28 09:52:38'),
(6, '062023', 'Aishwarya L', 'Pan.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Pan.pdf', '2024-10-28 09:54:47'),
(7, '132023', 'Prathishta Almeda', '4SO22ID005_Provisional_Grade_Card (3).pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/4SO22ID005_Provisional_Grade_Card (3).pdf', '2024-10-28 10:00:37'),
(8, '132023', 'Prathishta Almeda', 'WhatsApp Image 2024-10-28 at 3.25.09 PM.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/WhatsApp Image 2024-10-28 at 3.25.09 PM.jpg', '2024-10-28 10:03:50'),
(9, '082023', 'Vismitha C', 'pancard.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/pancard.pdf', '2024-10-28 10:03:53'),
(10, '132023', 'Prathishta Almeda', 'WhatsApp Image 2024-10-28 at 3.25.09 PM (1).jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/WhatsApp Image 2024-10-28 at 3.25.09 PM (1).jpg', '2024-10-28 10:04:00'),
(11, '082023', 'Vismitha C', 'Adhar.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Adhar.pdf', '2024-10-28 10:04:13'),
(12, '052023', 'Kamal K N', 'Pan card.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Pan card.pdf', '2024-10-28 10:04:17'),
(13, '052023', 'Kamal K N', 'Kamal Aadhaar.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Kamal Aadhaar.pdf', '2024-10-28 10:04:52'),
(14, '052023', 'Kamal K N', 'MCA Certificate.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/MCA Certificate.pdf', '2024-10-28 10:05:11'),
(15, '082023', 'Vismitha C', 'VTU Result 2023(1).PDF', 'C:/xampp/htdocs/hrms_leave/employees/uploads/VTU Result 2023(1).PDF', '2024-10-28 10:05:59'),
(16, '112023', 'Joga Yamuna', 'adhar_card.png', 'C:/xampp/htdocs/hrms_leave/employees/uploads/adhar_card.png', '2024-10-28 10:09:49'),
(17, '112023', 'Joga Yamuna', 'pan_card.png', 'C:/xampp/htdocs/hrms_leave/employees/uploads/pan_card.png', '2024-10-28 10:10:01'),
(18, '112023', 'Joga Yamuna', 'yamuna_10thcertifications.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/yamuna_10thcertifications.jpg', '2024-10-29 06:17:59'),
(19, '112023', 'Joga Yamuna', 'yamuna_puccertifications.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/yamuna_puccertifications.jpg', '2024-10-29 06:18:10'),
(20, '112023', 'Joga Yamuna', 'yamuna_btcertifications.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/yamuna_btcertifications.jpg', '2024-10-29 06:18:21'),
(21, '162023', 'Aishwarya Rajashekar', 'IMG_2065.PNG', 'C:/xampp/htdocs/hrms_leave/employees/uploads/IMG_2065.PNG', '2024-11-06 06:37:41'),
(22, '162023', 'Aishwarya Rajashekar', 'pancard front and back.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/pancard front and back.pdf', '2024-11-06 06:37:51'),
(23, '162023', 'Aishwarya Rajashekar', 'pdc and course.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/pdc and course.pdf', '2024-11-06 06:38:02'),
(27, '172023', 'Ms Charishma', '1734421634113-b2375b6f-2b17-4f8b-8f81-60101c7d6b8f_16.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/1734421634113-b2375b6f-2b17-4f8b-8f81-60101c7d6b8f_16.jpg', '2024-12-17 07:52:15'),
(28, '172023', 'Ms Charishma', '1734421634113-b2375b6f-2b17-4f8b-8f81-60101c7d6b8f_17.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/1734421634113-b2375b6f-2b17-4f8b-8f81-60101c7d6b8f_17.jpg', '2024-12-17 07:52:15'),
(29, '172023', 'Ms Charishma', '1734421634113-b2375b6f-2b17-4f8b-8f81-60101c7d6b8f_18.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/1734421634113-b2375b6f-2b17-4f8b-8f81-60101c7d6b8f_18.jpg', '2024-12-17 07:52:15'),
(30, '182023', 'Abhijit  Routray', 'Aadhar.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Aadhar.pdf', '2024-12-31 12:29:02'),
(31, '182023', 'Abhijit  Routray', 'certificate.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/certificate.pdf', '2024-12-31 12:29:02'),
(32, '182023', 'Abhijit  Routray', 'pancard.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/pancard.pdf', '2024-12-31 12:29:02'),
(33, '062023', 'Aishwarya L', '4th sem MCA.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/4th sem MCA.pdf', '2025-01-02 05:50:44'),
(34, '152023', 'Shiva Sahani', '4 sem.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/4 sem.jpg', '2025-01-02 06:07:21'),
(35, '152023', 'Shiva Sahani', 'mca degree.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/mca degree.jpg', '2025-01-02 06:07:21'),
(36, '152023', 'Shiva Sahani', 'aadhar.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/aadhar.jpg', '2025-01-02 06:07:21'),
(37, '152023', 'Shiva Sahani', 'PanCard.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/PanCard.jpg', '2025-01-02 06:07:21'),
(38, '192023', 'Suma M P', 'Degree_certificate.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Degree_certificate.jpg', '2025-03-03 07:22:50'),
(39, '192023', 'Suma M P', 'Adhar1.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Adhar1.jpg', '2025-03-03 07:22:50'),
(40, '192023', 'Suma M P', 'pan_card.jpg', 'C:/xampp/htdocs/hrms_leave/employees/uploads/pan_card.jpg', '2025-03-03 07:22:50'),
(41, '062023', 'Aishwarya L', 'Email Campaign Quotation per month.pdf', 'C:/xampp/htdocs/hrms_leave/employees/uploads/Email Campaign Quotation per month.pdf', '2025-03-21 04:58:40'),
(42, '062023', 'Aishwarya L', 'Pan card.pdf', '062023/Pan card.pdf', '2025-03-21 08:56:30');

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE `tblemployees` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) NOT NULL,
  `FirstName` varchar(150) NOT NULL,
  `LastName` varchar(150) NOT NULL,
  `EmailId` varchar(200) NOT NULL,
  `Password` varchar(180) NOT NULL,
  `Gender` varchar(100) NOT NULL,
  `Dob` varchar(100) NOT NULL,
  `Doj` varchar(100) NOT NULL,
  `Department` varchar(255) NOT NULL,
  `DepartmentCode` varchar(55) NOT NULL,
  `Employment` varchar(255) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `permanentaddress` varchar(255) NOT NULL,
  `City` varchar(200) NOT NULL,
  `Country` varchar(150) NOT NULL,
  `Phonenumber` char(11) NOT NULL,
  `Adhaar` char(12) NOT NULL,
  `PAN` varchar(255) NOT NULL,
  `Bankname` varchar(255) NOT NULL,
  `AccountNumber` char(15) NOT NULL,
  `IFSC` varchar(255) NOT NULL,
  `ProfileImage` text NOT NULL,
  `Status` int(1) NOT NULL,
  `is_teamleader` varchar(50) NOT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`id`, `EmpId`, `FirstName`, `LastName`, `EmailId`, `Password`, `Gender`, `Dob`, `Doj`, `Department`, `DepartmentCode`, `Employment`, `Address`, `permanentaddress`, `City`, `Country`, `Phonenumber`, `Adhaar`, `PAN`, `Bankname`, `AccountNumber`, `IFSC`, `ProfileImage`, `Status`, `is_teamleader`, `RegDate`) VALUES
(1, '052023', 'Kamal', 'K N', 'kamalkandhvar10@gmail.com', '7084469dd4340722a4ce4e81a916014b', 'Male', '1996-06-16', '2024-01-02', 'Android Development', 'AND102', 'Confirmed', 'No 1233 3rd cross Kongadiyappa Main Road Doddaballapura Bengaluru Rural 561203', 'No 1233 3rd cross Kongadiyappa Main Road Doddaballapura Bengaluru Rural 561203', 'Doddaballapura', 'India', '9916464558', '992398681232', 'GBJPK6720D', 'HDFC Bank', '50100693499094', 'HDFC0001745', 'employees/uploads/profile_images/Kamal01.jpg', 1, '1', '2024-10-15 09:35:39'),
(2, '062023', 'Aishwarya', 'L', 'aishusuri2000@gmail.com', '96a66d020f57b3aaf2d2bbb1b13dd18d', 'Female', '2000-09-06', '2023-12-19', 'Web Development', 'WEB104', 'Confirmed', 'Sanjeevini Nagar, SLN Ladies PG, Kodigehalli gate, Bangluru', '#869/14-35 Chikkanahalli New Extension Davangere', 'Davangere', 'India', '9353760104', '765308099954', 'BTTPL6671F', 'HDFC ', '50100689291942', 'HDFC0004367', 'uploads\\profile_images\\profile.jpg', 1, '0', '2024-10-15 09:38:53'),
(3, '082023', 'Vismitha', 'C', 'vismithac9@gmail.com', '81b804e8d8408a78e7961e965984dd55', 'Female', '2001-10-07', '2023-12-07', 'Android Development', 'AND102', 'Confirmed', '746/1, 5th main Rajajinagar, Bangalore', 'Somu mane Kodi, Kundapura', 'Kundapura', 'India', '9108470199', '631839591918', 'BTYPV1166N', 'HDFC Bank', '50100697296506', 'HDFC0002047', 'employees/uploads/profile_images/vismitha.jpg', 1, '0', '2024-10-15 09:42:00'),
(4, '112023', 'Joga', 'Yamuna', 'jogayamuna123@gmail.com', '5c75ffeba106215949b20a70c6afef29', 'Female', '2002-08-12', '2024-04-16', 'Web Development', 'WEB104', 'Confirmed', '294, Periti street, Palli Saradhi,Chinnavanka village', 'Chinavanka, Srikakulam', 'Vajrapukotturu mandal,sklm', 'India', '6300370846', '662794033165', 'CLCPJ0561J', 'State Bank Of India', '35311226904', 'SBIN0018138', 'employees/uploads/profile_images/yamuna profile.jpg', 0, '1', '2024-10-15 09:44:11'),
(5, '122023', 'Rajani', 'Thapa', 'rajanithapa333@gmail.com', '2f14d3653c93c11e913a77e3e4081994', 'Female', '1990-07-15', '2024-05-20', 'Digital Marketing', 'DGM103', 'Confirmed', 'Bagluru Cross, Vinayaka Nagar, Banglore', 'Khaprail, Siliguri, West Bengal', 'Bangalore', 'India', '8887908147', '759084917090', 'ANYPT0943L', 'STATE BANK OF INDIA', '38715753247', 'SBIN0009962', 'employees/uploads/profile_images/IMG-20240930-WA0032.jpg', 0, '1', '2024-10-15 09:52:46'),
(6, '132023', 'Prathishta', 'Almeda', 'prathishtaalmeda@gmail.com', 'f5e9469dcdcfe73274a2ae41c8e73b30', 'Female', '2002-01-11', '2024-06-10', 'Accounts', 'ACC106', 'Confirmed', 'Sanjeevni Nagar SLN Ladies PG Kodigehalli gate, Bengaluru', 'Shera House, Kadeshwalya Village and Post, Dakshina kannada ', 'Dakshina kannada ', 'India', '7090676421', '649649077364', 'EIPPA3225J', 'BOB', '70490100001364', 'BARB0VJKADE', 'employees/uploads/profile_images/Photo (4).jpeg', 1, '0', '2024-10-15 09:57:30'),
(7, '152023', 'Shiva', 'Sahani', 'sahanishiva123.ss@gmail.com', '5533bebd98f68e9699b2284bb8d24df9', 'Male', '2000-02-13', '2024-10-01', 'Android Development', 'AND102', 'Confirmed', 'No.13 Blue moon Garden ,vidyaranyapura', 'No.13 Blue moon Garden ,vidyaranyapura', 'Bangalore', 'India', '9035081871', '468703023337', 'KBAPS9786J', 'HDFC Bank', '50100767570232', 'HDFC0004367', 'employees/uploads/profile_images/profile.jpg', 1, '0', '2024-10-15 10:01:22'),
(8, '162023', 'Aishwarya', 'Rajashekar', 'aishwaryarajashekar06@gmail.com', 'eb4bed19a1957f7017518d9edbeee4bd', 'Female', '1999-06-06', '2024-11-04', 'Project Coordinator', 'PCC106', 'Confirmed', '#1686, 1st floor, Rajarajeshwari Nilaya, Dgroup Layout, Deepa Complex, Nagarbhavi', '#1686, 1st floor, Rajarajeshwari Nilaya, Dgroup Layout, Deepa Complex, Nagarbhavi', 'Bangalore', 'India', '7892843487', '220713429534', 'CVUPA6350E', 'ICICI Bank', '315701502485', 'ICIC0003157', 'employees/uploads/profile_images/f138e44a-315f-4c36-accd-171695e60d03.jpg', 0, '0', '2024-11-04 08:54:14'),
(9, '172023', 'Ms', 'Charishma', 'charishma67@gmail.com', '52cf92933861a6d3a48f1cc66aa2c637', 'Female', '2000-08-12', '2024-12-12', 'Business Development Executive', 'BDE107', 'Probation', 'SAI KRIPA near rama mandira Perdoor post Udupi district Karnataka 576124', 'SAI KRIPA near rama mandira Perdoor post Udupi district Karnataka 576124', 'Udupi', 'India', '9880721418', '612513132594', 'CXEPC9301F', 'Charishma ', '84930100005758', 'BARB0VJPERD', 'employees/uploads/profile_images/1000052073.jpg', 1, '', '2024-12-12 05:10:30'),
(10, '182023', 'Abhijit', ' Routray', 'abhijitroutray24@gmail.com', '7dd01387521f7e87baa6408919dd90d5', 'Male', '2001-05-13', '2024-12-26', 'Web Development', 'WEB104', 'Probation', ' Bangalore ', ' puri , Odisha ', 'Bhubaneshwar', 'India', '8249304425', '936246700986', 'FWEPR2730D', 'CANARA BANK', '110156733690', 'CNRB0001797', 'employees/uploads/profile_images/Image (2).jpeg', 1, '0', '2024-12-26 11:06:12'),
(11, '192023', 'Suma', 'M P', 'sumamp9@gmail.com', '65473a19a83512e3f02222677f198c37', 'Female', '1996-04-06', '2025-03-03', 'Web Development', 'WEB104', 'Probation', 'No. 6, Anandha Nilayam,  7th cross, KVS  Layout, Virupakshapura, Near Maramma temple, Kodegehalli,  Bangalore -560097', 'No. 6, Anandha Nilayam,  7th cross, KVS  Layout, Virupakshapura, Near Maramma temple, Kodegehalli,  Bangalore -560097', ' Bangalore', 'India', '8951727725', '454374700875', 'IULPS9592C', 'HDFC BANK LTD', '50100458156230', 'HDFC0002560', 'employees/uploads/profile_images/SUMA.jpg', 1, '0', '2025-03-03 07:15:52'),
(12, '202023', 'Swathi', 'B', 'swathi123@gmail.com', '74807b31df82a71fc46174f2f0a98634', 'Female', '2004-01-19', '2025-03-19', 'Web Development', 'WEB104', 'Confirmed', 'Bengaluru', 'Davangere', 'Bangalore', 'India', '9874565255', '', '', '', '', '', '', 1, '0', '2025-03-19 10:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `tblholiday`
--

CREATE TABLE `tblholiday` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `FromDate` varchar(55) NOT NULL,
  `ToDate` varchar(55) NOT NULL,
  `Location` varchar(55) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `RestrictedHoliday` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblholiday`
--

INSERT INTO `tblholiday` (`id`, `Name`, `FromDate`, `ToDate`, `Location`, `Description`, `RestrictedHoliday`) VALUES
(23, 'NEW YEAR', '2025-01-01', '2025-01-01', 'QSPL', 'New Calendar Year', 'False'),
(25, 'MAKARA SANKRANTHI', '2025-01-14', '2025-01-14', 'QSPL', 'MAHA SHIVARATRI', 'False'),
(30, 'HOLI FESTIVAL', '2025-03-14', '2025-03-14', 'QSPL', 'HOLI', 'False'),
(32, 'GOOD FRIDAY', '2025-04-18', '2025-04-18', 'QSPL', 'GOOD FRIDAY', 'False'),
(33, 'LABOUR DAY', '2025-05-01', '2025-05-01', 'QSPL', 'LABOUR DAY', 'False'),
(34, 'VARAMAHALAXMI POOJA', '2025-08-08', '2025-08-08', 'QSPL', 'Regional Festival', 'False'),
(35, 'INDEPENDENCE DAY', '2025-08-15', '2025-08-15', 'QSPL', 'INDEPENDENCE DAY', 'False'),
(36, 'GANESH CHATURTHI', '2025-08-27', '2025-08-27', 'QSPL', 'GANESH CHATURTHI', 'False'),
(37, 'MAHA SHIVARATRI', '2025-02-26', '2025-02-26', 'QSPL', 'MAHA SHIVARATRI', 'False'),
(38, 'ONAM FESTIVAL', '2025-09-05', '2025-09-05', 'QSPL', 'ONAM', 'False'),
(39, 'AYUDHA POOJA', '2025-10-01', '2025-10-01', 'QSPL', 'AYUDHA POOJA', 'False'),
(40, 'GANDHI JAYANTI / DUSSHERA', '2025-10-02', '2025-10-02', 'QSPL', 'GANDHI JAYANTI / DUSSHERA', 'False'),
(41, 'DEEPAVALI FESTIVAL', '2025-10-20', '2025-10-21', 'QSPL', 'DIWALI', 'False'),
(42, 'CHRISTMAS DAY', '2025-12-25', '2025-12-25', 'QSPL', 'CHRISTMAS DAY', 'False');

-- --------------------------------------------------------

--
-- Table structure for table `tblleaves`
--

CREATE TABLE `tblleaves` (
  `id` int(11) NOT NULL,
  `LeaveType` varchar(110) NOT NULL,
  `ToDate` varchar(120) NOT NULL,
  `FromDate` varchar(120) NOT NULL,
  `Description` mediumtext NOT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `TLRemark` mediumtext DEFAULT NULL,
  `TLRemarkDate` varchar(120) DEFAULT NULL,
  `TLStatus` int(1) NOT NULL,
  `AdminRemark` mediumtext DEFAULT NULL,
  `AdminRemarkDate` varchar(120) DEFAULT NULL,
  `AdminStatus` int(1) NOT NULL,
  `IsRead` int(1) NOT NULL,
  `empid` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblleaves`
--

INSERT INTO `tblleaves` (`id`, `LeaveType`, `ToDate`, `FromDate`, `Description`, `PostingDate`, `TLRemark`, `TLRemarkDate`, `TLStatus`, `AdminRemark`, `AdminRemarkDate`, `AdminStatus`, `IsRead`, `empid`) VALUES
(1, 'WFH', '2024-10-18', '2024-10-18', 'ntg', '2024-10-18 10:35:23', NULL, NULL, 0, 'Approved by Admin', '2024-10-18 16:26:32', 1, 1, 4),
(2, 'CL', '2024-10-21', '2024-10-21', 'Hi Sir I need one day leave on Monday(21/10/2024) because i need to attend my Family function.', '2024-10-18 10:40:43', NULL, NULL, 0, 'Approved by Admin', '2024-10-18 16:27:03', 1, 1, 1),
(3, 'CL', '2024-10-23', '2024-10-23', 'Hi sir i need Leave today(23/10/24).  Due to Unforeseen Medical Emergency ', '2024-10-23 04:43:12', NULL, NULL, 0, 'Approved by Admin', '2024-10-23 10:34:07', 1, 1, 1),
(4, 'WFH', '2024-10-29', '2024-10-29', 'my health is not well (heavy period cramps) and backpain, I kindly request you to grant me work from home permission today.', '2024-10-29 04:19:41', NULL, NULL, 0, 'Approved by Admin', '2024-10-29 12:25:52', 1, 1, 4),
(5, 'CL', '2024-11-07', '2024-11-07', 'I am requesting a one-day leave on [07/11/2024] to attend my brother’s marriage.\r\nThank you for your consideration.', '2024-11-05 11:09:46', NULL, NULL, 0, 'Approved by Admin', '2024-11-05 16:51:44', 1, 1, 1),
(6, 'CL', '2024-11-11', '2024-11-11', 'I would like to request one day of leave on [11/11/2024] to attend a marriage. \r\nThank you for your consideration.', '2024-11-05 11:11:31', NULL, NULL, 0, 'Approved by Admin', '2024-11-05 16:52:17', 1, 1, 1),
(7, 'CL', '2024-11-05', '2024-11-05', 'Respected Sir,\r\nI hope you are doing well. I am writing to request a menstrual leave due to period cramps and pain.\r\nI am going through severe pain due to my periods. I am having period cramps and it pains like ailing. I am unable to travel during this period. So kindly allow me to work from home for 2 days and 1 day of leave,  which is from 5/11/2024 to 7/11/2024. I\'ll be available during office hours by phone while working from home for 2 days. I hope you will understand.\r\n\r\nThanks and Regards\r\nRajani Thapa ', '2024-11-05 11:38:38', NULL, NULL, 0, 'Approved by Admin', '2024-11-06 11:41:15', 1, 1, 5),
(8, 'WFH', '2024-11-07', '2024-11-07', 'Respected Sir,\r\nI hope you are doing well. I am writing to request a menstrual leave due to period cramps and pain.\r\nI am going through severe pain due to my periods. I am having period cramps and it pains like ailing. I am unable to travel during this period. So kindly allow me to work from home for 2 days, which is from 6/11/2024 to 7/11/2024. I\'ll be available by phone during office hours. I hope you will understand.\r\n\r\nThanks and Regards\r\nRajani Thapa ', '2024-11-07 08:27:36', 'Approved by Admin', '2024-11-08 10:25:29', 1, 'Approved by Admin', '2024-11-08 10:36:14', 1, 1, 5),
(9, 'WFH', '2024-11-08', '2024-11-08', 'NA', '2024-11-08 05:06:17', NULL, NULL, 0, 'Approved by Admin', '2024-11-08 10:36:39', 1, 1, 8),
(10, 'Comp off', '2024-11-15', '2024-11-15', 'I am writing to request a one-day leave on the 15th of November to attend a special pooja being held, this is an important family event, and my presence is essential for the preparations and rituals. Please grant me permission. ', '2024-11-12 10:53:55', NULL, NULL, 0, 'Approved by Admin', '2024-11-20 10:22:32', 1, 1, 4),
(11, 'WFH', '2024-11-22', '2024-11-22', 'I have severe cough and cold ', '2024-11-22 05:29:30', 'keep updating every hour work report.', '2024-11-22 11:31:13 ', 1, 'Approved by Admin', '2024-11-22 11:32:22', 1, 1, 2),
(12, 'LOP', '2024-11-25', '2024-11-25', 'Respected Sir,\r\nI hope you are doing well. I am writing to inform you that I am taking leave due to cramps and pain in my legs.\r\nI am going through severe pain due to my leg muscle cramps. I am unable to walk. So kindly allow me 1 day\'s leave for today 25/11/2024. I hope you will understand.\r\n\r\nThanks and Regards\r\nRajani Thapa ', '2024-11-25 06:57:24', NULL, NULL, 0, 'Approved by Admin', '2024-11-25 13:24:06', 1, 1, 5),
(13, 'LOP', '2024-11-26', '2024-11-26', 'Half Day- Emergency Leave', '2024-11-26 06:54:05', NULL, NULL, 0, 'Approved by Admin', '2024-11-26 12:28:05', 1, 1, 8),
(14, 'LOP', '2024-11-29', '2024-11-29', 'Sick leave', '2024-11-29 05:14:21', NULL, NULL, 0, 'Approved by Admin', '2024-12-02 10:18:31', 1, 1, 8),
(15, 'CL', '2024-12-02', '2024-12-02', 'I am suffering from fever due to the weather condition.', '2024-12-02 04:50:23', 'approve', '2024-12-05 11:06:15 ', 1, 'Approved by Admin', '2024-12-05 16:09:00', 1, 1, 2),
(16, 'WFH', '2024-12-02', '2024-12-03', 'Respected Sir,\r\nI hope you are doing well. I am writing to inform you that I am going through severe pain due to my period cramps. I am unable to travel during this period. So kindly allow me to work from home for two days, from 2/12/2024 to 3/12/2024. I\'ll be available by phone during office hours.\r\n\r\nThanks and Regards\r\nRajani Thapa', '2024-12-02 05:05:37', NULL, NULL, 0, 'Approved by Admin', '2024-12-05 10:26:10', 1, 1, 5),
(17, 'WFH', '2024-12-05', '2024-12-06', 'Work from home', '2024-12-05 05:13:12', NULL, NULL, 0, 'Approved by Admin', '2024-12-05 16:09:33', 1, 1, 8),
(18, 'CL', '2024-12-09', '2024-12-10', 'As I am going to my native, I would like to apply for 2 days leave from 09/12/24 to 10/12/24  Kindly accept my request and grant me permission to take leave on those 2 days.', '2024-12-05 10:43:04', 'Leave Approved', '2024-12-05 16:24:09 ', 1, 'Approved by Admin', '2024-12-06 17:32:04', 1, 1, 3),
(19, 'CL', '2024-12-05', '2024-12-05', 'Respected sir,\r\n\r\nI am writing to inform you that I\'m taking sick leave today. I have an eye infection, and the doctor prescribed that I minimize my screen time.\r\n\r\nThank you.\r\nRajani Thapa \r\n', '2024-12-05 10:50:01', NULL, NULL, 0, 'Approved by Admin', '2024-12-06 17:32:37', 1, 1, 5),
(20, 'WFH', '2024-12-06', '2024-12-06', 'Work from home', '2024-12-06 12:02:04', NULL, NULL, 0, 'Approved by Admin', '2024-12-06 17:33:03', 1, 1, 8),
(21, 'WFH', '2024-12-10', '2024-12-10', 'Due to my health issues.', '2024-12-10 04:57:07', 'Complete your work in time.', '2024-12-10 10:31:37 ', 1, 'Approved by Admin', '2024-12-10 11:05:11', 1, 1, 2),
(22, 'CL', '2024-12-17', '2024-12-17', 'Due to health issues.', '2024-12-17 07:10:34', NULL, NULL, 0, 'Approved by Admin', '2024-12-17 12:49:00', 1, 1, 8),
(23, 'CL', '2024-12-20', '2024-12-20', 'I am writing to request one day leave on 20/12/2024[Friday]  to visit temple.\r\nSo Please approve my leave request.', '2024-12-17 07:13:44', NULL, NULL, 0, 'Approved by Admin', '2024-12-17 12:48:13', 1, 1, 1),
(24, 'WFH', '2024-12-23', '2024-12-23', 'I am taking WFH due to I\'m in my home town', '2024-12-17 08:36:44', 'Approve', '2024-12-18 10:19:06 ', 1, 'Approved by Admin', '2024-12-19 11:03:02', 1, 1, 6),
(25, 'CL', '2024-12-24', '2024-12-26', 'Due to my Festival', '2024-12-17 08:37:41', 'Approve', '2024-12-18 10:18:32 ', 1, 'Approved by Admin', '2024-12-19 11:03:54', 1, 1, 6),
(26, 'EL', '2024-12-23', '2024-12-24', 'Respected Sir,\r\nI hope this email finds you well. I would like to request leave for the following duration:\r\n\r\n 1.5 Days of EL: From 23 December to the first half of the next day 24 December.\r\n0.5 Day LOP: For the second half of [next day 24 December.\r\n\r\nThe reason for my leave is that I am going out of the station due to important family commitments. I will ensure all pending tasks are completed before my leave and will remain accessible in case of any urgent requirements.\r\nPlease let me know if further details are needed. I kindly request your approval for this.\r\n\r\nThank you for your understanding and support.\r\nRegards\r\nRajani Thapa', '2024-12-18 12:19:08', NULL, NULL, 0, 'Decline by Admin', '2024-12-19 11:05:18', 2, 1, 5),
(27, 'LOP', '2024-12-24', '2024-12-24', 'Respected Sir,\r\nI hope this email finds you well. I would like to request leave for the following duration:\r\n\r\n 1.5 Days of EL: From 23 December to the first half of the next day 24 December.\r\n0.5 Day LOP: For the second half of next day 24 December.\r\n\r\nThe reason for my leave is that I am going out of the station due to important family commitments. I will ensure all pending tasks are completed before my leave and will remain accessible in case of any urgent requirements.\r\nPlease let me know if further details are needed. I kindly request your approval for this.\r\n\r\nThank you for your understanding and support.\r\nRegards\r\nRajani Thapa', '2024-12-18 12:20:18', NULL, NULL, 0, 'Approved by Admin', '2024-12-19 11:06:36', 1, 1, 5),
(28, 'Comp off', '2024-12-20', '2024-12-20', 'Going to native', '2024-12-19 04:47:51', 'ntg', '2024-12-20 12:31:51 ', 1, 'Approved by Admin', '2024-12-19 11:07:15', 1, 1, 2),
(29, 'EL', '2024-12-23', '2024-12-24', 'Respected Sir, I hope this email finds you well. I would like to request leave for the following duration: 1.5 Days of EL: From 23 December to the first half of the next day 24 December. 0.5 Day LOP: For the second half of [next day 24 December. The reason for my leave is that I am going out of the station due to important family commitments. I will ensure all pending tasks are completed before my leave and will remain accessible in case of any urgent requirements. Please let me know if further details are needed. I kindly request your approval for this. Thank you for your understanding and support. Regards Rajani Thapa', '2024-12-19 05:41:36', NULL, NULL, 0, 'Approved by Admin', '2024-12-19 11:13:28', 1, 1, 5),
(30, 'Comp off', '2024-12-24', '2024-12-24', 'I would like to request leave for one day, on 24th December 2024, to visit Tirumala  for darshanam. This visit is significant to me for religious purposes with my family Members.', '2024-12-23 05:10:23', NULL, NULL, 0, 'Approved by Admin', '2024-12-26 15:51:34', 1, 1, 4),
(31, 'CL', '2024-12-27', '2024-12-27', 'As I’m suffering from fever it is not possible to come to office so pls grant me one day leave.', '2024-12-27 06:57:23', NULL, NULL, 0, 'Approved by Admin', '2024-12-27 12:45:39', 1, 1, 1),
(32, 'LOP', '2024-12-27', '2024-12-27', 'Respected Sir,\r\nI want to inform you that,  I\'m taking half day leave which is half LOP due to some important work. So kindly grant me today after 1:00 PM.\r\nThanks & Regards\r\nRajani Thapa', '2024-12-27 07:00:57', NULL, NULL, 0, 'Approved by Admin', '2024-12-27 12:46:05', 1, 1, 5),
(33, 'CL', '2024-12-30', '2024-12-30', 'I am unable to come to the office today due to fever and neck pain. I kindly request you to grant me leave for the day.', '2024-12-30 05:07:44', 'Ok', '2024-12-30 10:45:22 ', 1, 'Approved by Admin', '2024-12-30 11:12:02', 1, 1, 3),
(34, 'Comp off', '2024-12-30', '2024-12-30', 'Emergency', '2024-12-30 06:04:25', NULL, NULL, 0, 'Approved by Admin', '2024-12-31 10:42:23', 1, 1, 8),
(35, 'CL', '2024-12-31', '2024-12-31', 'Travelling out of station', '2024-12-30 12:00:24', 'OK', '2024-12-30 17:32:23 ', 1, 'Approved by Admin', '2024-12-31 10:42:42', 1, 1, 7),
(36, 'CL', '2024-12-31', '2024-12-31', 'Due to neck pain, I am unable to attend the office today.  So please grant me a leave today.', '2024-12-31 04:47:25', 'Ok TakeCare', '2024-12-31 10:20:28 ', 1, 'Approved by Admin', '2024-12-31 10:43:04', 1, 1, 3),
(37, 'LOP', '2024-12-31', '2024-12-31', 'My body has smoe problems', '2024-12-31 04:59:45', 'take care of your health.', '2024-12-31 10:34:21 ', 1, 'Approved by Admin', '2024-12-31 10:41:54', 1, 1, 10),
(38, 'WFH', '2025-01-02', '2025-01-02', 'NA', '2025-01-02 04:44:14', NULL, NULL, 0, 'Approved by Admin', '2025-01-02 12:30:48', 1, 1, 8),
(39, 'WFH', '2025-01-03', '2025-01-03', 'NA', '2025-01-03 05:06:02', NULL, NULL, 0, 'Approved by Admin', '2025-01-03 11:19:52', 1, 1, 8),
(41, 'CL', '2025-01-06', '2025-01-06', 'As I am going to my native, I would like to apply for 1 day leave from 06/01/25 Kindly accept my request and grant me permission to take leave.', '2025-01-03 08:26:41', 'Approved', '2025-01-03 13:56:58 ', 1, 'Approved by Admin', '2025-01-07 10:16:26', 1, 1, 3),
(42, 'CL', '2025-01-06', '2025-01-06', 'Respected sir, I am writing to inform you that I\'m taking Emergency leave today.Thank you. Rajani Thapa', '2025-01-06 10:44:36', NULL, NULL, 0, 'Approved by Admin', '2025-01-07 10:16:47', 1, 1, 5),
(43, 'CL', '2025-01-10', '2025-01-10', 'Due to Sankranti', '2025-01-07 09:38:10', 'Next time onwards don\'t take too many leaves. we have upcoming project Schedules are There.', '2025-01-07 15:12:08 ', 1, 'Approved by Admin', '2025-01-09 11:03:51', 1, 1, 2),
(44, 'CL', '2025-01-13', '2025-01-13', 'Due to Sankranthi', '2025-01-07 09:38:35', 'Next time onwards don\'t take too many leaves. we have upcoming project Schedules are There.', '2025-01-07 15:12:33 ', 1, 'Approved by Admin', '2025-01-09 11:04:16', 1, 1, 2),
(45, 'CL', '2025-01-15', '2025-01-15', 'Due to Sankranthi', '2025-01-07 09:39:14', 'Next time onwards don\'t take too many leaves. we have upcoming project Schedules are There.', '2025-01-07 15:12:50 ', 1, 'Approved by Admin', '2025-01-09 11:04:42', 1, 1, 2),
(46, 'CL', '2025-01-13', '2025-01-13', 'Planned Leave', '2025-01-08 06:46:33', NULL, NULL, 0, 'Approved by Admin', '2025-01-09 11:05:04', 1, 1, 8),
(47, 'CL', '2025-01-13', '2025-01-13', 'Sick leave due to improper health condition', '2025-01-13 06:42:03', '.', '2025-01-13 14:23:07 ', 1, 'Approved by Admin', '2025-01-15 10:34:21', 1, 1, 7),
(48, 'LOP', '2025-01-15', '2025-01-15', 'Sick leave', '2025-01-15 05:37:50', NULL, NULL, 0, NULL, NULL, 0, 1, 8),
(49, 'WFH', '2025-01-20', '2025-01-20', 'I am suffering with heavy Stomach Pain  and Back Pain.', '2025-01-20 05:06:56', NULL, NULL, 0, 'Approved by Admin', '2025-01-20 11:39:53', 1, 1, 4),
(50, 'EL', '2025-01-20', '2025-01-20', 'Respected Sir\r\nI wanted to inform you that I\'m taking leave today due to a high fever and cannot travel to the office.\r\nSo kindly grant me leave for 1 day.\r\n\r\nThanks and Regards\r\nRajani Thapa', '2025-01-20 06:16:48', NULL, NULL, 0, 'Approved by Admin', '2025-01-21 11:39:23', 1, 1, 5),
(51, 'WFH', '2025-01-20', '2025-01-20', 'Health Issues ', '2025-01-20 06:17:08', NULL, NULL, 0, 'Approved by Admin', '2025-01-21 11:40:01', 1, 1, 9),
(52, 'WFH', '2025-01-21', '2025-01-21', 'I am suffering with heavy Stomach Pain and Back Pain.', '2025-01-21 04:36:42', NULL, NULL, 0, 'Approved by Admin', '2025-01-21 16:18:18', 1, 1, 4),
(53, 'CL', '2025-01-22', '2025-01-22', 'Due to Pooja', '2025-01-21 10:47:43', 'ntg', '2025-01-21 16:20:41 ', 1, 'Approved by Admin', '2025-01-22 11:36:46', 1, 1, 2),
(54, 'CL', '2025-01-27', '2025-01-28', '', '2025-01-23 07:02:12', NULL, NULL, 0, 'Approved by Admin', '2025-01-27 10:59:51', 1, 1, 6),
(55, 'CL', '2025-01-27', '2025-01-28', 'Respected Sir I wanted to inform you that I\'m taking leave From 27-01-2025 to 28-01-2025 to bring the certificate from the college and attend church festival , So kindly grant me leave for 2 day. Thanks and Regards Prathishta Almeda', '2025-01-23 07:07:17', 'Approve', '2025-01-24 10:23:07 ', 1, 'Approved by Admin', '2025-01-27 10:59:30', 1, 1, 6),
(56, 'WFH', '2025-01-24', '2025-01-24', 'Working from home due to period cramps', '2025-01-24 04:47:08', NULL, NULL, 0, 'Approved by Admin', '2025-01-27 10:52:59', 1, 1, 5),
(57, 'WFH', '2025-01-27', '2025-01-27', 'Respected Sir,\r\nI want to inform you that I\'m taking work from home on Monday, due to period cramps.\r\n\r\nThanks & Regards\r\nRajani Thapa', '2025-01-24 09:03:13', NULL, NULL, 0, 'Approved by Admin', '2025-01-27 11:00:36', 1, 1, 5),
(58, 'EL', '2025-01-27', '2025-01-27', 'I am writing to request emergency leave as my sister’s daughter has met with a small accident, and my immediate presence is required sir.', '2025-01-27 04:59:45', NULL, NULL, 0, 'Approved by Admin', '2025-01-27 10:59:00', 1, 1, 4),
(59, 'CL', '2025-02-05', '2025-02-07', 'As I am going to my native, I would like to apply for 3 days leave from 05/02/25 to 07/02/25 Kindly accept my request and grant me permission to take leave on those 3 days.', '2025-02-04 11:10:57', 'OK', '2025-02-04 16:43:12 ', 1, 'Approved by Admin', '2025-02-05 11:36:01', 1, 1, 3),
(60, 'WFH', '2025-02-05', '2025-02-05', 'Dear Sir,\r\nI hope this message finds you well. I am writing to inform you that, Today I am taking work from home due to my periods. I kindly request you to grant me.\r\n\r\nDate: 05 February 2025\r\nThank you \r\nSincerely,\r\nPrathishta Almeda', '2025-02-05 05:00:17', NULL, NULL, 0, 'Approved by Admin', '2025-02-05 11:36:28', 1, 1, 6),
(61, 'CL', '2025-02-06', '2025-02-06', 'My laptop was broken ', '2025-02-06 05:00:56', '...', '2025-02-06 10:56:47 ', 1, 'Approved by Admin', '2025-02-07 11:39:05', 1, 1, 10),
(62, 'WFH', '2025-02-06', '2025-02-06', 'I hope this message finds you well. I am writing to inform you that, Today I am taking work from home due to my periods. I kindly request you to grant me.\r\n\r\n Date: 06 February 2025 \r\nThank you\r\n Sincerely, Prathishta Almeda', '2025-02-06 05:31:28', NULL, NULL, 0, 'Approved by Admin', '2025-02-07 11:39:23', 1, 1, 6),
(63, 'CL', '2025-02-10', '2025-02-10', 'Due to Tirupathi Dharshanam crowd not able to return', '2025-02-10 05:27:44', 'NA', '2025-02-10 11:13:09 ', 1, 'Approved by Admin', '2025-02-10 12:03:36', 1, 1, 2),
(64, 'CL', '2025-02-13', '2025-02-13', 'For Festival', '2025-02-12 04:53:48', NULL, NULL, 0, 'Approved by Admin', '2025-02-12 10:59:15', 1, 1, 1),
(65, 'WFH', '2025-02-14', '2025-02-14', 'Due to cramps', '2025-02-14 04:41:51', NULL, NULL, 0, 'Approved by Admin', '2025-02-17 10:37:00', 1, 1, 2),
(66, 'CL', '2025-02-14', '2025-02-14', 'Not well', '2025-02-14 04:46:40', 'Ok Take Care', '2025-02-14 10:20:50 ', 1, 'Approved by Admin', '2025-02-25 14:10:11', 1, 1, 7),
(67, 'WFH', '2025-02-19', '2025-02-20', 'I am experiencing heavy stomach pain due to periods and would prefer to work from home for the next two days (19-02-2025 to 20-02-2025)for better rest and hygiene. I will ensure all my tasks are managed remotely.', '2025-02-19 04:27:35', NULL, NULL, 0, 'Approved by Admin', '2025-02-19 16:24:10', 1, 1, 4),
(68, 'WFH', '2025-02-20', '2025-02-21', 'Health issues ', '2025-02-20 04:35:29', NULL, NULL, 0, 'Approved by Admin', '2025-02-20 10:19:55', 1, 1, 9),
(69, 'Comp off', '2025-02-25', '2025-02-25', 'Due to personal reasons.', '2025-02-25 05:22:17', 'Ok', '2025-02-25 14:08:30 ', 1, 'Approved by Admin', '2025-02-25 14:10:43', 1, 1, 10),
(70, 'CL', '2025-02-27', '2025-02-28', 'Due to festival', '2025-02-25 08:36:30', '...', '2025-02-25 14:08:59 ', 1, 'Approved by Admin', '2025-02-25 14:11:13', 1, 1, 2),
(71, 'WFH', '2025-02-27', '2025-02-27', 'For Health Issues ', '2025-02-27 08:09:49', NULL, NULL, 0, 'Approved by Admin', '2025-03-04 10:52:24', 1, 1, 6),
(72, 'CL', '2025-02-28', '2025-02-28', 'For Personal reason ', '2025-02-27 08:10:20', NULL, NULL, 0, 'Approved by Admin', '2025-03-04 12:17:02', 1, 1, 6),
(73, 'WFH', '2025-03-05', '2025-03-05', 'Due to stomach discomfort and not in a condition to travel. Requesting WFH for the day to rest while handling work remotely.', '2025-03-05 04:50:52', 'take care and complete the task.', '2025-03-05 10:24:59 ', 1, 'Approved by Admin', '2025-03-05 10:54:31', 1, 1, 11),
(74, 'CL', '2025-03-12', '2025-03-13', 'Respected Sir, I would like to request leave for 12/03/25 - 13/03/25  as we are performing a pooja at home. Kindly grant me leave for these two days.\r\n\r\nThank you. ', '2025-03-07 06:56:36', NULL, NULL, 0, 'Approved by Admin', '2025-03-07 17:57:36', 1, 1, 9),
(75, 'Comp off', '2025-03-13', '2025-03-13', 'NOOO', '2025-03-13 07:02:45', 'Decline by Admin', '2025-03-13 12:33:46', 2, NULL, NULL, 0, 1, 2),
(76, 'LOP', '2025-03-17', '2025-03-17', 'VDFRGHSBGYSYGQ', '2025-03-17 05:22:18', 'ghj', '2025-03-17 10:53:47 ', 1, NULL, NULL, 0, 1, 2),
(77, 'LOP', '2025-03-17', '2025-03-17', 'SWDFE', '2025-03-17 06:25:41', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(78, 'LOP', '2025-03-17', '2025-03-17', 'SWDFE', '2025-03-17 06:26:47', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(79, 'WFH', '2025-03-17', '2025-03-17', 'GVTYVVG', '2025-03-17 06:29:03', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(80, 'CL', '2025-03-24', '2025-03-20', 'YGGUGGIK', '2025-03-17 06:30:57', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(81, 'EL', '2025-03-17', '2025-03-17', 'GYFTYFY', '2025-03-17 06:34:14', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(82, 'LOP', '2025-03-17', '2025-03-17', 'FEFR', '2025-03-17 06:36:34', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(83, 'Paid Leave', '2025-03-17', '2025-03-17', 'DFFFFFF', '2025-03-17 06:44:18', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(84, 'Paid Leave', '2025-03-17', '2025-03-17', 'DFFFFFF', '2025-03-17 07:02:37', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(85, 'EL', '2025-03-25', '2025-03-22', 'ADSSDRF', '2025-03-17 07:03:21', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(86, 'EL', '2025-03-17', '2025-03-17', 'FEDRE', '2025-03-17 08:24:44', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(87, 'EL', '2025-03-17', '2025-03-17', 'FEDRE', '2025-03-17 08:38:16', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(88, 'EL', '2025-03-17', '2025-03-17', 'SS#S#', '2025-03-17 08:38:30', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(89, 'EL', '2025-03-17', '2025-03-17', 'SS#S#', '2025-03-17 08:41:05', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(90, 'EL', '2025-03-17', '2025-03-17', 'SS#S#', '2025-03-17 08:41:10', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(91, 'EL', '2025-03-17', '2025-03-17', 'EDEDED', '2025-03-17 08:41:21', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(92, 'EL', '2025-03-17', '2025-03-17', 'EDEDED', '2025-03-17 08:45:02', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(93, 'EL', '2025-03-17', '2025-03-17', 'EDEDED', '2025-03-17 08:45:08', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(94, 'LOP', '2025-03-22', '2025-03-20', 'BBYHBBH', '2025-03-17 08:56:14', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(95, 'EL', '2025-03-17', '2025-03-17', 'HGTYGY', '2025-03-17 09:00:36', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(96, '', '2025-03-17', '2025-03-17', 'HGTYGY', '2025-03-17 09:01:29', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(97, 'EL', '2025-03-17', '2025-03-17', 'HGTYGY', '2025-03-17 09:01:38', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(98, 'LOP', '2025-03-17', '2025-03-17', 'SDEFR', '2025-03-17 09:32:55', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(99, 'EL', '2025-03-17', '2025-03-17', 'DSDFGGR', '2025-03-17 09:34:04', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(100, 'LOP', '2025-03-17', '2025-03-17', 'CRTFTYF', '2025-03-17 09:45:56', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(101, 'LOP', '2025-03-17', '2025-03-17', 'CRTFTYF', '2025-03-17 09:46:59', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(102, 'LOP', '2025-03-17', '2025-03-17', 'FTFYFY', '2025-03-17 09:47:40', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(103, 'Paid Leave', '2025-03-17', '2025-03-17', 'TFTYVYVU', '2025-03-17 09:50:08', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(104, 'EL', '2025-03-17', '2025-03-17', 'CTFYVHV', '2025-03-17 09:51:40', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(105, 'EL', '2025-03-17', '2025-03-17', 'CTFYVHV', '2025-03-17 09:52:28', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(106, 'LOP', '2025-03-17', '2025-03-17', 'FFDGGRG', '2025-03-17 09:56:39', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(107, 'EL', '2025-03-17', '2025-03-17', 'VHGVUV', '2025-03-17 10:10:41', NULL, NULL, 0, NULL, NULL, 0, 1, 2),
(108, 'EL', '2025-03-17', '2025-03-17', 'VHGVUV', '2025-03-17 10:10:45', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(109, 'EL', '2025-03-17', '2025-03-17', 'VHGVUV', '2025-03-17 10:10:50', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(110, 'EL', '2025-03-17', '2025-03-17', 'HGVYFVY', '2025-03-17 10:11:07', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(111, 'EL', '2025-03-17', '2025-03-17', 'HGVYFVY', '2025-03-17 10:11:11', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(112, 'EL', '2025-03-17', '2025-03-17', 'HGVYFVY', '2025-03-17 10:11:14', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(113, 'LOP', '2025-03-17', '2025-03-17', 'ASDFGHJKKJHGFGHJKLJHG', '2025-03-17 10:14:12', NULL, NULL, 0, NULL, NULL, 0, 0, 2),
(114, 'WFH', '2025-03-18', '2025-03-18', 'FYTFFUY', '2025-03-18 06:56:19', NULL, NULL, 0, NULL, NULL, 0, 1, 2),
(115, 'LOP', '2025-03-21', '2025-03-21', 'VFFUYF', '2025-03-21 05:42:08', NULL, NULL, 0, NULL, NULL, 0, 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblleavetype`
--

CREATE TABLE `tblleavetype` (
  `id` int(11) NOT NULL,
  `LeaveType` varchar(200) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblleavetype`
--

INSERT INTO `tblleavetype` (`id`, `LeaveType`, `Description`, `CreationDate`) VALUES
(14, 'CL', NULL, '2024-08-20 07:25:47'),
(16, 'EL', NULL, '2024-09-25 09:44:25'),
(17, 'LOP', NULL, '2024-09-25 09:44:39'),
(19, 'Paid Leave', NULL, '2024-09-25 09:47:26'),
(20, 'Comp off', NULL, '2024-09-25 09:55:31'),
(23, 'WFH', NULL, '2024-10-17 06:44:40');

-- --------------------------------------------------------

--
-- Table structure for table `tblpayroll`
--

CREATE TABLE `tblpayroll` (
  `id` int(11) NOT NULL,
  `EmpName` varchar(255) NOT NULL,
  `Department` varchar(255) NOT NULL,
  `Designation` varchar(255) NOT NULL,
  `EmpId` varchar(100) NOT NULL,
  `EmailId` varchar(255) NOT NULL,
  `Gender` varchar(155) NOT NULL,
  `Doj` varchar(255) NOT NULL,
  `PayPeriod` varchar(255) NOT NULL,
  `PayDate` varchar(255) NOT NULL,
  `Annual_CTC` float NOT NULL,
  `BasicSalary` float NOT NULL,
  `FA` float NOT NULL,
  `HRA` float NOT NULL,
  `GrossEarnings` float NOT NULL,
  `Cost_To_Company` varchar(255) NOT NULL,
  `Mobile` varchar(150) NOT NULL,
  `Dob` varchar(250) NOT NULL,
  `Age` int(15) NOT NULL,
  `PAN` varchar(100) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `City` varchar(100) NOT NULL,
  `State` varchar(100) NOT NULL,
  `Pincode` varchar(150) NOT NULL,
  `AccountHolder` varchar(100) NOT NULL,
  `AccountNumber` varchar(555) NOT NULL,
  `BankName` varchar(100) NOT NULL,
  `IFSC` varchar(100) NOT NULL,
  `AccountType` varchar(255) NOT NULL,
  `EPF` float NOT NULL,
  `TotalDeduction` float NOT NULL,
  `TotalNet` float NOT NULL,
  `PaidDays` int(55) NOT NULL,
  `LOP` int(55) NOT NULL,
  `logo_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teamleader`
--

CREATE TABLE `teamleader` (
  `id` int(11) NOT NULL,
  `EmpId` varchar(100) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `FirstName` varchar(150) NOT NULL,
  `LastName` varchar(150) NOT NULL,
  `Department` varchar(555) NOT NULL,
  `DepartmentCode` varchar(55) NOT NULL,
  `EmailId` varchar(555) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `teamleader`
--

INSERT INTO `teamleader` (`id`, `EmpId`, `UserName`, `Password`, `FirstName`, `LastName`, `Department`, `DepartmentCode`, `EmailId`, `updationDate`, `Status`) VALUES
(1, '052023', '052023', '7084469dd4340722a4ce4e81a916014b', 'Kamal', 'K N', 'Android Development', 'AND102', 'Kamalkandhvar10@gmail.com', '2024-10-15 12:28:11', 0),
(2, '112023', '112023', '65773ec33447f5451cd5920d8262c00f', 'Joga', 'Yamuna', 'Web Development', 'WEB104', 'jogayamuna123@gmail.com', '2024-11-22 05:58:29', 0),
(3, '122023', '122023', '2f14d3653c93c11e913a77e3e4081994', 'RAJANI', 'THAPA', 'Digital Marketing', 'DGM103', 'rajanithapa333@gmail.com', '2024-10-15 12:33:09', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `image_path`) VALUES
(1, 1, 'uploads/logo.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_payroll`
--
ALTER TABLE `employee_payroll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organization_setup`
--
ALTER TABLE `organization_setup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `org_name` (`org_name`),
  ADD UNIQUE KEY `tax_id` (`tax_id`),
  ADD UNIQUE KEY `reg_number` (`reg_number`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `fax` (`fax`);

--
-- Indexes for table `payslip`
--
ALTER TABLE `payslip`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblcepleaves`
--
ALTER TABLE `tblcepleaves`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbldocuments`
--
ALTER TABLE `tbldocuments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblemployees`
--
ALTER TABLE `tblemployees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblholiday`
--
ALTER TABLE `tblholiday`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblleaves`
--
ALTER TABLE `tblleaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `UserEmail` (`empid`);

--
-- Indexes for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblpayroll`
--
ALTER TABLE `tblpayroll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teamleader`
--
ALTER TABLE `teamleader`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `employee_payroll`
--
ALTER TABLE `employee_payroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization_setup`
--
ALTER TABLE `organization_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payslip`
--
ALTER TABLE `payslip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblattendance`
--
ALTER TABLE `tblattendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblcepleaves`
--
ALTER TABLE `tblcepleaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbldocuments`
--
ALTER TABLE `tbldocuments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblholiday`
--
ALTER TABLE `tblholiday`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tblleaves`
--
ALTER TABLE `tblleaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tblpayroll`
--
ALTER TABLE `tblpayroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teamleader`
--
ALTER TABLE `teamleader`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
