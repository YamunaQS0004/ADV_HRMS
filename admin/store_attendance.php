<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json"); // Ensure JSON response

$servername = "localhost";
$username = "root"; 
$password = "";  
$dbname = "hrmsdb";  

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["empid"]) || !isset($data["empName"]) || !isset($data["department"])) {
    echo json_encode(["status" => "error", "message" => "Missing required fields."]);
    exit;
}

$empid = $conn->real_escape_string($data["empid"]);
$empName = $conn->real_escape_string($data["empName"]);
$department = $conn->real_escape_string($data["department"]);
$location = $conn->real_escape_string($data["location"] ?? "");
$checkin_time = $conn->real_escape_string($data["checkin_time"] ?? "");
$checkout_time = $conn->real_escape_string($data["checkout_time"] ?? "");

$date = date("Y-m-d");

// Ensure check-in or check-out data is present
if (!empty($checkin_time) && empty($checkout_time)) {
    $sql = "INSERT INTO tblattendance (empid, empName, department, date, checkin_time, checkout_time, location)
            VALUES ('$empid', '$empName', '$department', '$date', '$checkin_time', '', '$location')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Check-In recorded successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }

} elseif (!empty($checkout_time) && empty($checkin_time)) {
    $sql = "UPDATE tblattendance SET checkout_time = '$checkout_time', location = '$location' 
            WHERE empid = '$empid' AND date = '$date' AND checkout_time = ''";

    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo json_encode(["status" => "success", "message" => "Check-Out updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "No Check-In record found for today."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}

$conn->close();
?>
