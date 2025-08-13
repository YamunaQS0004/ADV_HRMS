<?php
header('Content-Type: application/json');

include '../user/includes/dbconn.php';

try {
    // Get date range from GET parameters
    $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : '2023-06-01';
    $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : '2023-08-31';

    // Prepare SQL queries for each leave status
    $queries = [
        'pending' => "SELECT COUNT(*) as count FROM tblleaves 
                      WHERE AdminStatus = '0' 
                      AND LeaveDate BETWEEN :startDate AND :endDate",
        'declined' => "SELECT COUNT(*) as count FROM tblleaves 
                       WHERE AdminStatus = '2' 
                       AND LeaveDate BETWEEN :startDate AND :endDate",
        'approved' => "SELECT COUNT(*) as count FROM tblleaves 
                       WHERE AdminStatus = '1' 
                       AND LeaveDate BETWEEN :startDate AND :endDate"
    ];

    $results = [];

    // Execute each query
    foreach ($queries as $key => $sql) {
        $query = $dbh->prepare($sql);
        $query->bindParam(':startDate', $startDate, PDO::PARAM_STR);
        $query->bindParam(':endDate', $endDate, PDO::PARAM_STR);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        $results[$key] = (int)$result['count'];
    }

    // Output as JSON
    echo json_encode($results);

} catch(PDOException $e) {
    // Error handling
    echo json_encode([
        'pending' => 0,
        'declined' => 0,
        'approved' => 0,
        'error' => $e->getMessage()
    ]);
}
?>