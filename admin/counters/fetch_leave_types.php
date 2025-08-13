<?php
include '../includes/dbconn.php';

$sqlLeaveTypes = "SELECT LeaveType FROM tblleavetype";
$queryLeaveTypes = $dbh->prepare($sqlLeaveTypes);
$queryLeaveTypes->execute();
$leaveTypes = $queryLeaveTypes->fetchAll(PDO::FETCH_OBJ);

if ($leaveTypes) {
    echo "<ul>";
    foreach ($leaveTypes as $leave) {
        echo "<li>{$leave->LeaveType}</li><br>";
    }
    echo "</ul>";
} else {
    echo "<p>No leave types available.</p>";
}
?>
