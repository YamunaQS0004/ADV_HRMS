<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
include_once('../includes/dbconn.php');

// Check if user is logged in
if (empty($_SESSION['tllogin'])) {
    header('location:index.php');
    exit();
} else {
    $eid = $_SESSION['tllogin'];  // Assuming 'emplogin' holds EmpId

    // Query to fetch the profile image path for the logged-in employee
    $sql = "SELECT ProfileImage FROM tblemployees WHERE EmpId=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);

    // Set a default image if no profile image exists
    $profileImagePath = "../assets/images/default-avatar.png";  // Default image path

    if ($result && !empty($result['ProfileImage'])) {
        $profileImagePath = $result['ProfileImage'];
    }
}
?>

<div class="user-profile pull-right">
    <img class="avatar user-thumb" src="<?php echo htmlspecialchars($profileImagePath); ?>" alt="avatar">
    <h4 class="user-name dropdown-toggle" data-toggle="dropdown">
        <?php include 'logge.php'; ?> 
        <i class="fa fa-angle-down"></i>
    </h4>
    <div class="dropdown-menu">
        <a class="dropdown-item" href="tlview-profile.php">View Profile</a>
        <a class="dropdown-item" href="change-tl-password.php">Password</a>
        <a class="dropdown-item" href="index1.php">Log Out</a>
    </div>
</div>
