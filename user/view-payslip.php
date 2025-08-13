<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in
if (strlen($_SESSION['emplogin']) == 0) {
    header('location:index.php');
    exit;
}

// Get the employee ID from the session
$empid = $_SESSION['emplogin'];

// Check if the requested empid matches the logged-in user's ID
if (!isset($_GET['empid']) || $_GET['empid'] !== $empid) {
    echo "Error: You can only view your own payslips.";
    exit;
}

try {
    // Database connection
    $conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Parse pay period from URL - URL decode to handle special characters
    $payperiod = isset($_GET['payperiod']) ? urldecode($_GET['payperiod']) : '';
    
    // Validate parameters
    if (empty($empid) || empty($payperiod)) {
        throw new Exception("Employee ID and pay period are required");
    }
    
    // Get file path from database
    $sql = "SELECT filePath FROM payslip WHERE empid = :empid AND payperiod = :payperiod";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':empid', $empid);
    $stmt->bindParam(':payperiod', $payperiod);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $filePath = $result['filePath'];
        
        // Check if file exists
        if (file_exists($filePath)) {
            // Set appropriate headers for PDF
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
            header('Content-Length: ' . filesize($filePath));
            
            // Clear any output buffer
            ob_clean();
            
            // Output the file
            readfile($filePath);
            exit;
        } else {
            throw new Exception("Payslip file not found at location: " . $filePath);
        }
    } else {
        throw new Exception("No payslip found for employee ID: $empid and pay period: $payperiod");
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>