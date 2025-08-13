<?php
session_start();
include('../admin/includes/dbconn.php');

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token is valid
    $sql = "SELECT * FROM admin WHERE reset_token=:token AND reset_token_expiry > NOW()";
    $query = $dbh->prepare($sql);
    $query->bindParam(':token', $token, PDO::PARAM_STR);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_OBJ);

    if (!$user) {
        echo "<script>alert('Invalid or expired token'); document.location = 'signin.php';</script>";
        exit;
    }

    if (isset($_POST['submit'])) {
        $newPassword = md5($_POST['password']);

        // Update the password in the database
        $sql = "UPDATE admin SET Password=:password, reset_token=NULL, reset_token_expiry=NULL WHERE reset_token=:token";
        $query = $dbh->prepare($sql);
        $query->bindParam(':password', $newPassword, PDO::PARAM_STR);
        $query->bindParam(':token', $token, PDO::PARAM_STR);
        $query->execute();

        echo "<script>alert('Password reset successfully'); document.location = 'signin.php';</script>";
    }
} else {
    echo "<script>alert('No reset token provided.'); document.location = 'signin.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <div class="login-box ptb--100">
            <h4>Reset Your Password</h4>
            <form method="POST">
                <div class="form-group">
                    <label for="password">New Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Reset Password</button>
            </form>
        </div>
    </div>
</body>
</html>
