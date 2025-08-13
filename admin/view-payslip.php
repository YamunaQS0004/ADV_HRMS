<?php
// Start output buffering to prevent any unwanted output
ob_start();

try {
    // Database connection
    $host = 'localhost';
    $dbname = 'hrmsdb';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Parse employee ID from URL
    $empid = isset($_GET['empid']) ? $_GET['empid'] : '';
    
    // Parse pay period from URL - URL decode to handle %2C (comma) and other special characters
    $payperiod = isset($_GET['payperiod']) ? urldecode($_GET['payperiod']) : '';
    
    // Validate parameters
    if (empty($empid) || empty($payperiod)) {
        throw new Exception("Employee ID and pay period are required");
    }
    
    // Extract year and month from pay period (assuming format like "2025, January")
    if (preg_match('/(\d{4})(?:\s*,\s*|\s+)(\w+)/', $payperiod, $matches)) {
        $year = $matches[1];
        $month = $matches[2];
    } else {
        // If format doesn't match, try to parse differently
        $parts = explode(' ', $payperiod);
        if (count($parts) >= 2) {
            $year = trim($parts[0]);
            $month = trim($parts[1]);
        } else {
            $year = date('Y');
            $month = $payperiod;
        }
    }
    
    // First try to get the file path from database
    $sql = "SELECT filePath FROM payslip WHERE empid = :empid AND payperiod = :payperiod ORDER BY created_at DESC LIMIT 1";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':empid', $empid, PDO::PARAM_STR);
    $stmt->bindParam(':payperiod', $payperiod, PDO::PARAM_STR);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Define file paths for both cases
    $baseDir = "D:/xampp/htdocs/HRMS portal/admin/payslip/{$empid}";
    $fileName = "{$empid}_payslip_{$year}_{$month}.pdf";
    $filePath = "{$baseDir}/{$fileName}";
    
    // Convert backslashes to forward slashes for web server
    $filePath = str_replace('\\', '/', $filePath);
    
    // Check if we got a result from the database
    if ($result && isset($result['filePath'])) {
        $dbFilePath = $result['filePath'];
        
        // If the path doesn't start with a drive letter or slash, assume it's relative
        if (!preg_match('/^[a-zA-Z]:|^\//', $dbFilePath)) {
            $dbFilePath = "D:/xampp/htdocs/HRMS portal/admin/" . $dbFilePath;
        }
        
        // Ensure proper path format
        $dbFilePath = str_replace('\\', '/', $dbFilePath);
        
        if (file_exists($dbFilePath)) {
            // Use the path from database
            $filePath = $dbFilePath;
        }
    }
    
    // Check if file exists at the determined path
    if (file_exists($filePath)) {
        // Clear any output buffer
        ob_clean();
        
        // Set appropriate headers for PDF
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        
        // Output the file
        readfile($filePath);
        exit;
    } else {
        // If nothing worked, show error with debug info
        throw new Exception("Payslip file not found at location: " . $filePath);
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>