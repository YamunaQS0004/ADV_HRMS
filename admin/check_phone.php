<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$dbname = "hrmsdb";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['mobileno'])) {
    $mobileno = $_POST['mobileno'];

    // Query to check if the Employee ID already exists
    $sql = "SELECT * FROM tblemployees WHERE Phonenumber = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $mobileno);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Employee Phone Number already exists.";
    } else {
        echo "";
    }

    $stmt->close();
}

$conn->close();
?>
