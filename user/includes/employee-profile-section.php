<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
include_once(__DIR__ . "/../includes/dbconn.php");

// Your existing code to fetch and display the profile image
if (strlen($_SESSION['emplogin']) == 0) {
    header('location:index.php');
    exit(); // Ensure the script stops executing after redirection
} else {
    $eid = $_SESSION['emplogin'];  // Assuming 'emplogin' holds EmpId

    // Query to fetch the profile image path for the logged-in employee
    $sql = "SELECT ProfileImage FROM tblemployees WHERE EmpId=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);

    // Set a default image if no profile image exists
    $profileImagePath = "assets/images/avatar-new.jpg";  // Default image path

    if ($result && !empty($result['ProfileImage'])) {
        $profileImagePath = $result['ProfileImage'];
    }
}
?>

<div class="user-profile pull-right">
<?php //$profileImagePath = !empty($result['ProfileImage']) ? str_replace('\\', '/', $result['ProfileImage']) : 'uploads/profile_images/default-avatar.png';?>
    <img class="avatar user-thumb" src="<?php echo htmlspecialchars($profileImagePath); ?>" alt="avatar">
    <h4 class="user-name dropdown-toggle" data-toggle="dropdown">
        <?php include 'logged.php'; ?> 
        <i class="fa fa-angle-down"></i>
    </h4>
    <div class="dropdown-menu">
        <a class="dropdown-item" href="../user/view-profile.php">View Profile</a>
        <a class="dropdown-item" href="../user/change-password-employee.php">Password</a>
        <a class="dropdown-item" href="../user/index1.php">Log Out</a>
    </div>
</div>
