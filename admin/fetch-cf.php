<?php
// fetch-cf.php
session_start();
include('../admin/includes/dbconn.php');

if(isset($_POST['empid']) && !empty($_POST['empid'])) {
    $empid = $_POST['empid'];
    
    // Get current month and find the previous month
    $currentMonth = date('F');
    $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $currentMonthIndex = array_search($currentMonth, $months);
    $previousMonthIndex = ($currentMonthIndex - 1 + 12) % 12; // Adjust for January
    $previousMonth = $months[$previousMonthIndex];
    
    // Query to get the balance leave from the previous month
    $sql = "SELECT BalanceLeave FROM tblcepleaves WHERE empid = :empid AND Month = :month ORDER BY id DESC LIMIT 1";
    $query = $dbh->prepare($sql);
    $query->bindParam(':empid', $empid, PDO::PARAM_STR);
    $query->bindParam(':month', $previousMonth, PDO::PARAM_STR);
    $query->execute();
    
    if($query->rowCount() > 0) {
        $result = $query->fetch(PDO::FETCH_OBJ);
        $cf = $result->BalanceLeave;
        
        echo json_encode(['success' => true, 'cf' => $cf]);
    } else {
        // If no record found for previous month, try to get the most recent CF value
        $sql2 = "SELECT BalanceLeave FROM tblcepleaves WHERE empid = :empid ORDER BY id DESC LIMIT 1";
        $query2 = $dbh->prepare($sql2);
        $query2->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query2->execute();
        
        if($query2->rowCount() > 0) {
            $result2 = $query2->fetch(PDO::FETCH_OBJ);
            $cf = $result2->BalanceLeave;
            
            echo json_encode(['success' => true, 'cf' => $cf]);
        } else {
            // No records found at all
            echo json_encode(['success' => false]);
        }
    }
} else {
    echo json_encode(['success' => false]);
}
?>