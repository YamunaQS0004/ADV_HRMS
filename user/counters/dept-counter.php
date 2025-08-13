<?php
include '../user/includes/dbconn.php';

try {
    // Fetch all departments and count employees, including those with zero employees
    $sql = "SELECT d.DepartmentCode, d.DepartmentName AS Department, 
                   COUNT(e.id) AS EmployeeCount 
            FROM tbldepartments d
            LEFT JOIN tblemployees e ON d.DepartmentCode = e.DepartmentCode AND e.status = 1
            GROUP BY d.DepartmentCode, d.DepartmentName";

    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array

    // Set JSON header
    header('Content-Type: application/json');
    echo json_encode($results, JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
