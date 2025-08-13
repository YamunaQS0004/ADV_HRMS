<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (strlen($_SESSION['emplogin']) == 0) {
    header('location:../index.php');
    exit;
} else {
    $alertMessage = ""; // Initialize alert message

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['documents'])) {
        $empid = $_POST['empcode'];
        $employeeName = $_POST['empname'];

        // Define the base upload directory
        $baseDir = dirname(__DIR__) . "/uploads/";

        // Ensure uploads directory exists
        if (!is_dir($baseDir)) {
            mkdir($baseDir, 0777, true);
        }

        // Define employee-specific directory inside uploads/
        $targetDir = $empid . "/";  
        $fullTargetDir = $baseDir . $targetDir;

        // Ensure the employee directory exists
        if (!is_dir($fullTargetDir)) {
            mkdir($fullTargetDir, 0777, true);
        }

        $uploadOk = 1;
        $validTypes = array("pdf", "doc", "docx", "jpg", "png");

        foreach ($_FILES['documents']['name'] as $key => $name) {
            $relativeFilePath = $targetDir . basename($name);
            $fullFilePath = $fullTargetDir . basename($name);
            $fileType = strtolower(pathinfo($fullFilePath, PATHINFO_EXTENSION));

            if (!in_array($fileType, $validTypes)) {
                $alertMessage .= "Invalid file type for $name.\n";
                $uploadOk = 0;
            } else {
                if (move_uploaded_file($_FILES['documents']['tmp_name'][$key], $fullFilePath)) {
                    try {
                        $stmt = $conn->prepare("INSERT INTO tbldocuments (empid, employee_name, file_name, file_path) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$empid, $employeeName, $name, $relativeFilePath]);

                        $alertMessage .= "File " . htmlspecialchars($name) . " uploaded successfully.\n";
                    } catch (PDOException $e) {
                        $alertMessage .= "Database error: " . $e->getMessage() . "\n";
                    }
                } else {
                    $alertMessage .= "Error uploading $name.\n";
                }
            }
        }

        // ✅ Use json_encode to prevent syntax errors in JavaScript
        echo "<script>
            alert(" . json_encode($alertMessage) . ");
            window.location.href = 'manage-document.php';
        </script>";
        exit;
    }
}
?>
