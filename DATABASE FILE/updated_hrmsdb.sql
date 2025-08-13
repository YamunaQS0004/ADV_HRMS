-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2025 at 10:45 AM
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
(1, 'admin', '95dddf91323b56200fc98d7fd02b7e25', 'Liam Moore', 'qineossoftware@gmail.com', '2025-03-24 08:52:34', 'e2d58b6ec3e0ff43f4a615c039015c0fd3447981906cdd7431bba3bbe7efa36c', '2024-10-18 08:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `gst_in` varchar(50) NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `tblattendance`
--

CREATE TABLE `tblattendance` (
  `id` int(11) NOT NULL,
  `empid` varchar(50) NOT NULL,
  `empName` varchar(100) NOT NULL,
  `department` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `checkin_time` varchar(20) DEFAULT NULL,
  `checkout_time` varchar(20) DEFAULT NULL,
  `location` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  ADD UNIQUE KEY `tax_id` (`gst_in`),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblattendance`
--
ALTER TABLE `tblattendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblcepleaves`
--
ALTER TABLE `tblcepleaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbldocuments`
--
ALTER TABLE `tbldocuments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblholiday`
--
ALTER TABLE `tblholiday`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `tblleaves`
--
ALTER TABLE `tblleaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tblpayroll`
--
ALTER TABLE `tblpayroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teamleader`
--
ALTER TABLE `teamleader`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
