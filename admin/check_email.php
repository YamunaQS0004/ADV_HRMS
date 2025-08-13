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

if (isset($_POST['email'])) {
    $email = $_POST['email'];

    // Query to check if the email already exists
    $sql = "SELECT * FROM tblemployees WHERE EmailId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Email already exists.";
    } else {
        echo ""; // Email is available
    }

    $stmt->close();
}

$conn->close();
?>
