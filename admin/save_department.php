<?php
include('../admin/includes/dbconn.php');

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id'], $data['name'], $data['code'])) {
    $id = $data['id'];
    $name = $data['name'];
    $code = $data['code'];

    $sql = "UPDATE tbldepartments SET DepartmentName = :name, DepartmentCode = :code WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':code', $code, PDO::PARAM_STR);
    $query->bindParam(':id', $id, PDO::PARAM_INT);

    if ($query->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
}
?>