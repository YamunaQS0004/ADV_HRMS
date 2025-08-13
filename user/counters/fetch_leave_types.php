<?php
include '../user/includes/dbconn.php';

$empid = $_SESSION['emplogin']; // Get logged-in employee ID

$sql = "SELECT e.EmpID, 
               lt.LeaveType, 
               COUNT(l.id) AS LeaveCount 
        FROM tblleaves l  
        JOIN tblemployees e ON l.empid = e.id  
        JOIN tblleavetype lt ON lt.LeaveType = l.LeaveType  
        WHERE e.EmpID = :empid  
        GROUP BY e.EmpID, lt.LeaveType
        HAVING LeaveCount > 0";

$query = $dbh->prepare($sql);
$query->bindParam(':empid', $empid, PDO::PARAM_STR);
$query->execute();
$leaveTypes = $query->fetchAll(PDO::FETCH_OBJ);

if ($leaveTypes) {
    echo "<ul>";
    foreach ($leaveTypes as $leave) {
        echo "<li>{$leave->EmpID} - {$leave->LeaveType}: {$leave->LeaveCount} leave(s)</li><br>";
    }
    echo "</ul>";
} else {
    echo "<p>No leave records found.</p>";
}
?>
