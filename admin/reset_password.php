<?php
session_start();
include('../admin/includes/dbconn.php');

if (isset($_POST['reset_password'])) {
    $username = $_POST['username'];
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    // Check if the username exists
    $sql = "SELECT UserName FROM admin WHERE UserName=:username";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        // Check if new password and confirm password match
        if ($newpassword === $confirmpassword) {
            // Hash the new password
            $hashedPassword = md5($newpassword);

            // Update the password in the admin table
            $sql = "UPDATE admin SET Password=:password WHERE UserName=:username";
            $query = $dbh->prepare($sql);
            $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $query->bindParam(':username', $username, PDO::PARAM_STR);
            $query->execute();

            echo "<script>alert('Password reset successfully!');</script>";
            echo "<script type='text/javascript'> document.location = 'index.php'; </script>";
        } else {
            echo "<script>alert('Passwords do not match!');</script>";
        }
    } else {
        echo "<script>alert('Username not found!');</script>";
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
    <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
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
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 70%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #888;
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
                        <span class="toggle-password" onclick="togglePassword('newpassword')">&#128065;</span>
                    </div>
                    <div class="form-gp">
                        <label for="confirmpassword">Confirm Password</label>
                        <input type="password" id="confirmpassword" name="confirmpassword" required>
                        <span class="toggle-password" onclick="togglePassword('confirmpassword')">&#128065;</span>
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

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            if (field.type === "password") {
                field.type = "text";
            } else {
                field.type = "password";
            }
        }
    </script>

    <script src="../admin/assets/js/jquery-2.2.4.min.js"></script>
    <script src="../admin/assets/js/bootstrap.min.js"></script>
</body>
</html>
