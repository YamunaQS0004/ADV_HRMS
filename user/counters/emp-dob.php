<?php
include '../user/includes/dbconn.php';

// Get today's date in "MM-DD" format
$today = date('m-d');

// Fetch employees whose DOB matches today's date
$sql = "SELECT FirstName, LastName, Department FROM tblemployees WHERE DATE_FORMAT(Dob, '%m-%d') = :today";
$query = $dbh->prepare($sql);
$query->bindParam(':today', $today, PDO::PARAM_STR);
$query->execute();
$birthdays = $query->fetchAll(PDO::FETCH_OBJ);

// Fetch employees whose DOJ matches today's date
$sqlDoj = "SELECT FirstName, LastName, Department, Doj FROM tblemployees WHERE DATE_FORMAT(Doj, '%m-%d') = :today";
$queryDoj = $dbh->prepare($sqlDoj);
$queryDoj->bindParam(':today', $today, PDO::PARAM_STR);
$queryDoj->execute();
$workAnniversaries = $queryDoj->fetchAll(PDO::FETCH_OBJ);

//Fetch announcements
$currentMonth = date('Y-m');
$sqlAnnouncements = "SELECT id, title, content, created_at FROM announcements WHERE DATE_FORMAT(created_at, '%Y-%m') = :currentMonth
ORDER BY created_at DESC"; // Fetch announcements for the current month

$queryAnnouncements = $dbh->prepare($sqlAnnouncements);
$queryAnnouncements->bindParam(':currentMonth', $currentMonth, PDO::PARAM_STR);
$queryAnnouncements->execute();
$announcements = $queryAnnouncements->fetchAll(PDO::FETCH_OBJ);

// Get today's date
$for_holiday = date('Y-m-d');

// Fetch upcoming holidays
$sqlHolidays = "SELECT Name, FromDate, ToDate FROM tblholiday WHERE ToDate >= :today ORDER BY FromDate ASC";
$queryHolidays = $dbh->prepare($sqlHolidays);
$queryHolidays->bindParam(':today', $for_holiday, PDO::PARAM_STR);
$queryHolidays->execute();
$upcomingHolidays = $queryHolidays->fetchAll(PDO::FETCH_OBJ);

//To fetch who is On leave/WFH
// Get today's date
$today = date('Y-m-d');

// Query to fetch employees who are on leave or working from home today
$sqlLeaves = "
    SELECT e.FirstName,e.LastName, e.Department, l.LeaveType, l.FromDate, l.ToDate
    FROM tblemployees e
    INNER JOIN tblleaves l ON e.id = l.empid
    WHERE :today BETWEEN l.FromDate AND l.ToDate
";

$queryLeaves = $dbh->prepare($sqlLeaves);
$queryLeaves->bindParam(':today', $today, PDO::PARAM_STR);
$queryLeaves->execute();
$employeesOnLeave = $queryLeaves->fetchAll(PDO::FETCH_OBJ);
//print_r($employeesOnLeave);
?>