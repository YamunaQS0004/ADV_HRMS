<?php
include('../admin/includes/dbconn.php');

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = $_POST['id'];
    $newStatus = $_POST['status'] == 1 ? 0 : 1; // Toggle Status

    // $sql = "UPDATE tblemployees SET Status=:status WHERE id=:id";
    $sql = "UPDATE tblemployees SET Status=:status, is_teamleader=:status WHERE id=:id";

    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $newStatus, PDO::PARAM_INT);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($query->execute()) {
        echo json_encode(["success" => true, "newStatus" => $newStatus]);
    } else {
        echo json_encode(["success" => false]);
    }
}
?>
