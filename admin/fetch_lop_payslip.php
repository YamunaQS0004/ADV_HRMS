<?php
session_start();
include('../admin/includes/dbconn.php');

error_reporting(E_ALL);
ini_set('display_errors', 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['empid'])) {
        $empid = $_POST['empid'];
        $currentMonth = date("F");
        //$sql = "SELECT LOP, TotalPresent FROM tblcepleaves WHERE empid = :empid AND Month = :month";
        $sql = "SELECT LOP, TotalPresent FROM tblcepleaves WHERE empid = :empid AND Month = :month ORDER BY id DESC LIMIT 1";
        $query = $dbh->prepare($sql);
        if (!$query) {
            die(json_encode(["status" => "error", "message" => "Query preparation failed."]));
        }

        $query->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query->bindParam(':month', $currentMonth, PDO::PARAM_STR);

        if (!$query->execute()) {
            die(json_encode(["status" => "error", "message" => "Query execution failed."]));
        }

        $result = $query->fetch(PDO::FETCH_ASSOC);

        if ($result) {
           echo json_encode([
                "status" => "success",
                "lop" => $result['LOP'],
                "total_present" => $result['TotalPresent']
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "No matching record found in tblcepleaves."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Missing empid."]);
    }
}
?>
