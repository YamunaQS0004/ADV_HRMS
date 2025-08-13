<?php
include '../user/includes/dbconn.php';
session_start(); // Ensure session is started

$tlid = $_SESSION['tlid'];

// Use a parameterized query to prevent SQL injection
$sql = "SELECT Department FROM tblemployees WHERE id = :tlid";
$queryDept = $dbh->prepare($sql);
$queryDept->bindParam(':tlid', $tlid, PDO::PARAM_INT);
$queryDept->execute();
$resultDept = $queryDept->fetch(PDO::FETCH_ASSOC);

if ($resultDept) {
    $department = $resultDept['Department'];
    $today = date('Y-m-d');

    // Query to fetch employees on leave or working from home today within the same department
    $sqlLeaves = "
        SELECT e.FirstName, e.LastName, e.Department, l.LeaveType, l.FromDate, l.ToDate
        FROM tblemployees e
        INNER JOIN tblleaves l ON e.id = l.empid
        WHERE :today BETWEEN l.FromDate AND l.ToDate
        AND e.Department = :department
    ";

    $queryLeaves = $dbh->prepare($sqlLeaves);
    $queryLeaves->bindParam(':today', $today, PDO::PARAM_STR);
    $queryLeaves->bindParam(':department', $department, PDO::PARAM_STR);
    $queryLeaves->execute();
    $employeesOnLeave = $queryLeaves->fetchAll(PDO::FETCH_OBJ);
}

?>
