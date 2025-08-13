<?php
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $image_path = "";

    // Database connection
    $conn = new mysqli("localhost", "root", "", "hrmsdb");

    if ($conn->connect_error) {
        die(json_encode(["success" => false, "message" => "Database connection failed!"]));
    }

    // Check for duplicate title
    $check_sql = "SELECT COUNT(*) FROM announcements WHERE title = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $title);
    $check_stmt->execute();
    $check_stmt->bind_result($count);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($count > 0) {
        echo json_encode(["success" => false, "message" => "Duplicate title is not allowed!"]);
        exit;
    }


    // Insert into the database
    $sql = "INSERT INTO announcements (title, content) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $content);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Announcement added successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Database insert failed!"]);
    }

    $stmt->close();
    $conn->close();
}
?>
