<?php 
// Enable error reporting to catch issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


// Check if the session variable for employee login exists
if (!isset($_SESSION['emplogin']) || strlen($_SESSION['emplogin']) == 0) {
    header('location:../index.php');
    exit(); // Ensure the script stops executing after redirection
}

// Get the Employee ID from the session
$eid = $_SESSION['emplogin']; // Assuming 'emplogin' holds EmpId

try {
    // Query to fetch the profile image path for the logged-in employee
    $sql = "SELECT ProfileImage FROM tblemployees WHERE EmpId = :eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_STR);
    $query->execute();

    // Fetch the result
    $result = $query->fetch(PDO::FETCH_ASSOC);

    // Set a default image if no profile image exists
    $profileImagePath = "../assets/images/avatar.jpg"; // Default image path

    if ($result && !empty($result['ProfileImage'])) {
        $profileImagePath = "../" . $result['ProfileImage']; // Prepend '../' to make it relative to the current file path
    } else {
        // Debugging output if no image is found
        error_log("No profile image found for Employee ID: " . $eid);
    }
} catch (PDOException $e) {
    // Handle any errors that occur during the query
    error_log("Database error: " . $e->getMessage());
    // Optionally set a default image in case of an error
    $profileImagePath = "../assets/images/avatar.jpg";
}
?>

<div class="user-profile pull-right">
    <!-- Use PHP to dynamically set the src of the image -->
    <img class="avatar user-thumb" src="<?php echo htmlspecialchars($profileImagePath); ?>" alt="avatar">
    <h4 class="user-name dropdown-toggle" data-toggle="dropdown">
        <?php include 'logged.php'; ?> 
        <i class="fa fa-angle-down"></i>
    </h4>
    <div class="dropdown-menu">
        <a class="dropdown-item" href="view-profile.php">View Profile</a>
        <a class="dropdown-item" href="change-password-employee.php">Password</a>
        <a class="dropdown-item" href="logout.php">Log Out</a>
    </div>
</div>
