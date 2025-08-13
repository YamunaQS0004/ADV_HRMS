<?php
session_start();
include('../user/includes/dbconn.php');

if (isset($_POST['reset_password'])) {
    $uname = $_POST['username'];
    $newpassword = md5($_POST['newpassword']); // Ensure proper hashing

    // Check if username exists
    $sql = "SELECT * FROM teamleader WHERE UserName=:uname";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uname', $uname, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        // Update password
        $sqlUpdate = "UPDATE teamleader SET Password=:password WHERE UserName=:uname";
        $updateQuery = $dbh->prepare($sqlUpdate);
        $updateQuery->bindParam(':password', $newpassword, PDO::PARAM_STR);
        $updateQuery->bindParam(':uname', $uname, PDO::PARAM_STR);
        if ($updateQuery->execute()) {
            echo "<script>alert('Password reset successfully.'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error in resetting password. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Username does not exist.');</script>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
        /* Custom CSS for styling the form */
        body {
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            max-width: 400px;
            width: 100%;
        }
        .login-form-head {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-form-head h4 {
            font-size: 24px;
            color: #333;
        }
        .form-gp {
            position: relative;
            margin-bottom: 20px;
        }
        .form-gp label {
            font-size: 14px;
            color: #333;
            font-weight: bold;
        }
        .form-gp input {
            width: 100%;
            padding: 10px 15px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 5px;
            outline: none;
            transition: border 0.3s ease;
        }
        .form-gp input:focus {
            border-color: #5cb85c;
        }
        .submit-btn-area button {
            width: 100%;
            padding: 10px;
            background-color: blue;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .submit-btn-area button:hover {
            background-color: blue;
        }
        .form-footer {
            text-align: center;
            margin-top: 10px;
        }
        .form-footer a {
            color: blue;
            text-decoration: none;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }
        .toggle-password {
            position: absolute;
            top: 70%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="login-area">
        <div class="login-box">
            <form method="POST">
                <div class="login-form-head">
                    <h4>Reset Password</h4>
                </div>
                <div class="login-form-body">
                    <div class="form-gp">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-gp">
                        <label for="newpassword">New Password</label>
                        <input type="password" id="newpassword" name="newpassword" required>
                        <i class="fas fa-eye toggle-password" id="toggleNewPassword" onclick="toggleNewPasswordVisibility()"></i>
                    </div>
                    <div class="form-gp">
                        <label for="confirmpassword">Confirm Password</label>
                        <input type="password" id="confirmpassword" name="confirmpassword" required>
                        <i class="fas fa-eye toggle-password" id="toggleConfirmPassword" onclick="toggleConfirmPasswordVisibility()"></i>
                    </div>
                    <div class="submit-btn-area">
                        <button type="submit" name="reset_password">Reset Password</button>
                    </div>
                    <div class="form-footer text-center mt-5">
                        <p class="text-muted"><a href="index.php">Back to Login</a></p>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/jquery-2.2.4.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script>
        function toggleNewPasswordVisibility() {
            const newPasswordField = document.getElementById('newpassword');
            const toggleIcon = document.getElementById('toggleNewPassword');
            newPasswordField.type = newPasswordField.type === 'password' ? 'text' : 'password';
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        }

        function toggleConfirmPasswordVisibility() {
            const confirmPasswordField = document.getElementById('confirmpassword');
            const toggleIcon = document.getElementById('toggleConfirmPassword');
            confirmPasswordField.type = confirmPasswordField.type === 'password' ? 'text' : 'password';
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>
</html>
