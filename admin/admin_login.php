<?php
session_start();
include('../admin/includes/dbconn.php');
if (isset($_POST['signin'])) {
    $uname = trim($_POST['username']);
    $password = trim($_POST['password']);

    $hashed_admin_password = md5($password);
    $sql = "SELECT id, UserName FROM admin WHERE UserName = :uname AND Password = :password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uname', $uname, PDO::PARAM_STR);
    $query->bindParam(':password', $hashed_admin_password, PDO::PARAM_STR);
    $query->execute();
    $admin = $query->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $_SESSION['alogin'] = $uname;
       
        echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
        exit;
    }

    $sql = "SELECT id, username, password, org_name,company_logo FROM organization_setup WHERE username = :uname";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uname', $uname, PDO::PARAM_STR);
    $query->execute();
    $organization = $query->fetch(PDO::FETCH_ASSOC);

    if ($organization && password_verify($password, $organization['password'])) {
        $_SESSION['org_name'] = $organization['org_name'];
        $_SESSION['org_id'] = $organization['id'];
        $_SESSION['company_logo'] = $organization['company_logo'];
        echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
        exit;
    }

    echo "<script>alert('Invalid Username or Password');</script>";
}

?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>HRMS - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="../assets/images/icon/favicon.ico">
    <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/assets/css/themify-icons.css">
    <link rel="stylesheet" href="../admin/assets/css/metisMenu.css">
    <link rel="stylesheet" href="../admin/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../admin/assets/css/slicknav.min.css">
    <!-- amchart css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- others css -->
    <link rel="stylesheet" href="../admin/assets/css/typography.css">
    <link rel="stylesheet" href="../admin/assets/css/default-css.css">
    <!-- modernizr css -->
    <script src="../admin/assets/js/vendor/modernizr-2.8.3.min.js"></script>
</head>
<style>
    /* Global Styles */
    @import url('https://fonts.googleapis.com/css?family=Lora:700&family=Montserrat:600&family=Poppins:400,600');

    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #8e44ad, #3498db);
        background-size: cover;
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(8px);
    }

    /* Login Container */
    .login-box {
        background: #ffffff;
        padding: 30px;
        border-radius: 30px;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        width: 400px;
        text-align: center;
        margin: auto;
        max-width: 90%;
    }

    .login-form-head {
        margin-bottom: 20px;
    }

    .login-form-head h4 {
        font-family: 'Lora', serif;
        font-size: 22px;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
        background: linear-gradient(90deg, #8e44ad, #e84393);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        color: transparent;
        margin-bottom: 10px;
    }

    .login-form-head p {
        font-family: "Montserrat", sans-serif;
        font-size: 18px;
        /* Increased font size */
        font-weight: 600;
        letter-spacing: 1px;
        color: black;
        text-transform: uppercase;
        margin-top: 0;
    }


    /* Input Fields */
    .form-gp {
        position: relative;
        margin-bottom: 20px;
    }

    .form-gp input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .form-gp label {
        position: absolute;
        top: -10px;
        left: 10px;
        background: #ffffff;
        padding: 0 5px;
        font-size: 12px;
        color: #555;
    }

    /* Icons */
    .form-gp i {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        cursor: pointer;
    }

    /* Button */
    .submit-btn-area button {
        width: 100%;
        background: #007bff;
        color: #fff;
        padding: 12px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .submit-btn-area button:hover {
        background: #0056b3;
    }

    /* Links */
    .form-footer p a {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }

    .form-footer p a:hover {
        text-decoration: underline;
    }

    /* Error Message */
    .errorWrap {
        background: #f8d7da;
        color: #721c24;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 14px;
    }

    /* General Styling */
    .rmber-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .rmber-area .custom-control {
        font-size: 14px;
    }

    .rmber-area a {
        font-size: 14px;
        color: #007bff;
        text-decoration: none;
    }

    .rmber-area a:hover {
        text-decoration: underline;
    }


    /* Comprehensive Responsive Design */

    /* Large Desktops and Monitors (1200px and up) */
    @media screen and (min-width: 1200px) {
        .login-box {
            width: 400px;
            /* Reduced from 450px */
            padding: 30px;
            /* Reduced from 35px */
        }

        .login-form-head h4 {
            font-size: 22px;
            /* Reduced from 26px */
        }

        .login-form-head p {
            font-size: 18px;
            /* Reduced from 17px */
        }

        .form-gp input {
            padding: 11px;
            /* Reduced from 12px */
            font-size: 14px;
            /* Reduced from 15px */
        }

        .submit-btn-area button {
            padding: 12px;
            /* Reduced from 14px */
            font-size: 16px;
            /* Reduced from 17px */
        }

        /* Reduce Space Between Footer Links */
        .form-footer {
            margin-top: 15px !important;
            /* Reduce space */
        }

        .form-footer p {
            font-size: 14px;
            /* Adjust font size if needed */
            margin-bottom: 5px;
            /* Reduce bottom margin */
        }

        .form-footer a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

    }

    /* Desktop and Small Laptops (992px to 1199px) */
    @media screen and (min-width: 992px) and (max-width: 1199px) {
        .login-box {
            width: 420px;
        }
    }

    /* Tablets and Larger Phones (768px to 991px) */
    @media screen and (min-width: 768px) and (max-width: 991px) {
        .login-box {
            width: 380px;
            padding: 25px;
        }

        .login-form-head h4 {
            font-size: 20px;
        }

        .login-form-head p {
            font-size: 16px;
            letter-spacing: 1.5px;
        }
    }

    /* Medium Phones (576px to 767px) */
    @media screen and (min-width: 576px) and (max-width: 767px) {
        .login-box {
            width: 85%;
            padding: 25px;
            border-radius: 25px;
        }

        .login-form-head {
            margin-bottom: 15px;
        }

        .login-form-head h4 {
            font-size: 20px;
        }

        .login-form-head p {
            font-size: 15px;
            letter-spacing: 1.5px;
        }

        .form-gp {
            margin-bottom: 18px;
        }

        .submit-btn-area button {
            padding: 10px;
        }
    }

    /* Small Phones (320px to 575px) */
    @media screen and (max-width: 575px) {
        body {
            background-attachment: scroll;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 0 15px;
        }

        .login-box {
            width: 90%;
            max-width: 320px;
            padding: 20px;
            border-radius: 20px;
        }

        .login-form-head {
            margin-bottom: 15px;
            text-align: center;
        }

        .login-form-head h4 {
            font-size: 18px;
            letter-spacing: 0.8px;
        }

        .login-form-head p {
            font-size: 12px;
            letter-spacing: 1.2px;
        }

        .form-gp {
            margin-bottom: 15px;
        }

        .form-gp input {
            padding: 9px;
            font-size: 13px;
        }

        .form-gp label {
            font-size: 11px;
        }

        .submit-btn-area button {
            padding: 10px;
            font-size: 14px;
        }

        .form-footer {
            margin-top: 10px !important;
        }

        .form-footer p a {
            font-size: 13px;
        }
    }

    /* Extra Small Phones and Watches (Below 320px) */
    @media screen and (max-width: 319px) {
        .login-box {
            width: 95%;
            padding: 15px;
            border-radius: 15px;
        }

        .login-form-head h4 {
            font-size: 16px;
            letter-spacing: 0.5px;
        }

        .login-form-head p {
            font-size: 11px;
            letter-spacing: 1px;
        }

        .form-gp input {
            padding: 8px;
            font-size: 12px;
        }

        .form-gp i {
            right: 10px;
        }

        .submit-btn-area button {
            padding: 8px;
            font-size: 13px;
        }
    }

    /* Portrait vs Landscape Orientations */
    @media screen and (orientation: landscape) and (max-height: 500px) {
        body {
            height: auto;
            min-height: 100vh;
            padding: 20px 0;
        }

        .login-box {
            margin: 20px auto;
        }
    }

    label[for="exampleInputText1"],
    label[for="exampleInputPassword1"] {
        font-family: 'Poppins', sans-serif;
        /* Change font family */
        font-size: 13px;
        /* Adjust font size */
        font-weight: 400;
        /* Medium weight */
        color: #333;
        /* Darker color for better readability */
    }

    i.ti-eye,
    i.ti-user {
        color: #333;
        /* Dark gray for better readability */
        font-size: 16px;
        /* Adjust size if needed */
    }

    .submit-btn-area button {
        background-color: #007bff;
        /* Button background */
        color: #fff;
        /* Text color */
        font-size: 16px;
        font-weight: 600;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
    }

    .submit-btn-area button:hover {
        background-color: #732d91;
        /* Darker shade on hover */
        box-shadow: 0 4px 10px rgba(142, 68, 173, 0.5);
        /* Soft shadow */
        transform: scale(1.05);
        /* Slight scale effect */
    }

    input[type="text"]#username,
    input[type="text"]#exampleInputEmail1,
    input[type="password"]#exampleInputPassword1 {
        border: 1px solid #555;
        /* Darker border */
        color: #333;
        /* Darker text color */
        font-size: 16px;
        padding: 10px;
        border-radius: 5px;
        outline: none;
        transition: border-color 0.3s ease-in-out;
        width: 100%;
        max-width: 300px;
        /* Adjust width as needed */
    }

    input[type="text"]#username:focus,
    input[type="text"]#exampleInputEmail1:focus,
    input[type="password"]#exampleInputPassword1:focus {
        border-color: #8e44ad;
        /* Highlight border on focus */
        box-shadow: 0 0 5px rgba(142, 68, 173, 0.5);
    }
</style>


<body>
    <!-- preloader area start -->
    <!-- <div id="preloader">
        <div class="loader"></div>
    </div> -->
    <!-- preloader area end -->
    <!-- login area start -->
    <div class="login-area">
        <div class="container">
            <div class="login-box ptb--100">
                <form name="signin" method="POST">
                    <div class="login-form-head">
                        <h4>ADMIN PANEL</h4>
                        <p>HRMS</p>
                    </div>
                    <div class="login-form-body">
                        <div class="form-gp">
                            <label for="exampleInputEmail1">Username</label>
                            <input type="text" id="exampleInputEmail1" name="username" autocomplete="off" required>
                            <i class="ti-user"></i>
                            <div class="text-danger"></div>
                        </div>
                        <div class="form-gp">
                            <label for="exampleInputPassword1">Password</label>
                            <input type="password" id="exampleInputPassword1" name="password" autocomplete="off"
                                required>
                            <i class="ti-eye" id="togglePasswordIcon" onclick="togglePasswordVisibility()"></i>
                            <div class="text-danger"></div>
                        </div>

                        <div class="submit-btn-area">
                            <button id="form_submit" type="submit" name="signin">Submit <i class="ti-arrow-right"></i></button>

                        </div>
                        <div class="form-footer text-center mt-5">
                            <p class="text-muted"><a href="index.php"><i class="ti-arrow-left"></i> Go Back</a></p>
                            <p class="text-muted"><a href="reset_password.php"><i class="ti-arrow-left"></i>Reset password</a></p>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- login area end -->

    <!-- jquery latest version -->
    <script src="../assets/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/metisMenu.min.js"></script>
    <script src="../assets/js/jquery.slimscroll.min.js"></script>
    <script src="../assets/js/jquery.slicknav.min.js"></script>

    <!-- others plugins -->
    <script src="../assets/js/plugins.js"></script>
    <script src="../assets/js/scripts.js"></script>

    <script>
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('exampleInputPassword1');

            if (passwordField.type === 'password') {
                passwordField.type = 'text'; // Show the password
            } else {
                passwordField.type = 'password'; // Hide the password
            }
        }
    </script>

</body>

</html>