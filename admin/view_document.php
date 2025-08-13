<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
} else {
    // Get the employee ID and file name from the URL
    if (isset($_GET['empid']) && isset($_GET['file_name'])) {
        $empid = $_GET['empid'];
        $file_name = $_GET['file_name'];

        // Prepare and execute the SQL query to fetch the document
        $sql = "SELECT file_path FROM tbldocuments WHERE empid = :empid AND file_name = :file_name LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':empid', $empid);
        $stmt->bindValue(':file_name', $file_name);
        $stmt->execute();

        // Check if any document is found
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // ✅ Use dirname(__DIR__) to go outside "admin"
            $relativeFilePath = "uploads/" . $row['file_path'];
            $absoluteFilePath = dirname(__DIR__) . "/" . $relativeFilePath;

            // Debugging: Check correct path
            if (!file_exists($absoluteFilePath)) {
                echo "File does not exist: " . $absoluteFilePath;
                exit;
            }

            // Determine the file type and set the appropriate content type header
            $fileExtension = strtolower(pathinfo($absoluteFilePath, PATHINFO_EXTENSION));
            switch ($fileExtension) {
                case 'pdf':
                    header('Content-Type: application/pdf');
                    break;
                case 'doc':
                    header('Content-Type: application/msword');
                    break;
                case 'docx':
                    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
                    break;
                case 'jpg':
                case 'jpeg':
                    header('Content-Type: image/jpeg');
                    break;
                case 'png':
                    header('Content-Type: image/png');
                    break;
                default:
                    echo 'Unsupported file type.';
                    exit;
            }

            // Set headers to view the document in the browser
            header('Content-Description: File Transfer');
            header('Content-Disposition: inline; filename="' . basename($absoluteFilePath) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($absoluteFilePath));
            flush(); // Flush system output buffer
            readfile($absoluteFilePath); // Read the file
            exit;
        } else {
            echo 'No document found for this employee.';
        }
    } else {
        echo 'No employee ID or file name provided.';
    }
}
?>