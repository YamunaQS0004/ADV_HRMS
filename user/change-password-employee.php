<?php
session_start();
error_reporting(0);
include('../user/includes/dbconn.php');
if (strlen($_SESSION['emplogin']) == 0) {
    header('location:../index.php');
} else {

    if (isset($_POST['change'])) {
        $password = md5($_POST['password']);
        $newpassword = md5($_POST['newpassword']);
        $username = $_SESSION['emplogin'];
        $sql = "SELECT Password FROM tblemployees WHERE EmpId=:username and Password=:password";
        $query = $dbh->prepare($sql);
        $query->bindParam(':username', $username, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        if ($query->rowCount() > 0) {

            $con = "UPDATE tblemployees set Password=:newpassword where EmpId=:username";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->bindParam(':username', $username, PDO::PARAM_STR);
            $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
            $chngpwd1->execute();
            $msg = "Your Password Has Been Updated.";
        } else {
            $error = "Sorry your current password is wrong!";
        }
    }
    ?>

    <!doctype html>
    <html class="no-js" lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>HRMS</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="shortcut icon" type="image/png" href="assets/images/icon/favicon.ico">
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">
        <link rel="stylesheet" href="assets/css/themify-icons.css">
        <link rel="stylesheet" href="assets/css/metisMenu.css">
        <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="assets/css/slicknav.min.css">
        <!-- amchart css -->
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css"
            media="all" />
        <!-- others css -->
        <link rel="stylesheet" href="assets/css/typography.css">
        <link rel="stylesheet" href="assets/css/default-css.css">
        <link rel="stylesheet" href="assets/css/styles.css">
        <link rel="stylesheet" href="assets/css/responsive.css">
        <!-- modernizr css -->
        <script src="../assets/js/vendor/modernizr-2.8.3.min.js"></script>
    </head>

    <body>
        <!-- preloader area start -->
        <!-- <div id="preloader">
        <div class="loader"></div>
    </div> -->
        <!-- preloader area end -->
        <!-- page container area start -->
        <div class="page-container">
            <!-- sidebar menu area start -->
            <div class="sidebar-menu">
                <div class="sidebar-header">
                    <div class="logo">
                        <a href="leave.php"><img src="assets/images/icon/logo.png" alt="logo"></a>
                    </div>
                </div>
                <div class="main-menu">
                    <div class="menu-inner">
                        <nav>
                            <ul class="metismenu" id="menu">

                                <li class="#">
                                    <a href="my-profile.php" aria-expanded="true"><i class="ti-user"></i><span>My Profile
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="attendance.php" aria-expanded="true"><i class="ti-wirte"></i><span>Attendance
                                            Register
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="manage-document.php" aria-expanded="true"><i class="ti-files"></i><span>Document Vault
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="payslip.php" aria-expanded="true"><i class="ti-receipt"></i><span>Payslip
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="holidays.php" aria-expanded="true"><i class="ti-calendar"></i><span>Holidays
                                        </span></a>
                                </li>

                                <!-- <li class="#">
                                <a href="#" aria-expanded="true"><i class="ti-gift"></i><span>Birthdays
                                    </span></a>
                            </li> -->

                                <li class="#">
                                    <a href="leave.php" aria-expanded="true"><i class="ti-pencil-alt"></i><span>Apply Leave
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="leave-history.php" aria-expanded="true"><i class="ti-agenda"></i><span>View My
                                            Leave Status
                                        </span></a>
                                </li>

                                <!-- <li class="#">
                                <a href="#" aria-expanded="true"><i class="ti-user"></i><span>Thoughts for The Day
                                    </span></a>
                            </li> -->

                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- sidebar menu area end -->
            <!-- main content area start -->
            <div class="main-content">
                <!-- header area start -->
                <div class="header-area">
                    <div class="row align-items-center">
                        <!-- nav and search button -->
                        <div class="col-md-6 col-sm-8 clearfix">
                            <div class="nav-btn pull-left">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                        </div>
                        <!-- profile info & task notification -->
                        <div class="col-md-6 col-sm-4 clearfix">
                            <ul class="notification-area pull-right">
                                <li id="full-view"><i class="ti-fullscreen"></i></li>
                                <li id="full-view-exit"><i class="ti-zoom-out"></i></li>

                            </ul>
                        </div>
                    </div>
                </div>
                <!-- header area end -->
                <!-- page title area start -->
                <div class="page-title-area">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <div class="breadcrumbs-area clearfix">
                                <h4 class="page-title pull-left">Change Current Password</h4>
                                <ul class="breadcrumbs pull-left">

                                    <li><span>Password Fields</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 clearfix">

                            <?php include '../user/includes/employee-profile-section.php' ?>

                        </div>
                    </div>
                </div>
                <!-- page title area end -->
                <div class="main-content-inner">
                    <div class="row">
                        <div class="col-lg-6 col-ml-12">
                            <div class="row">
                                <!-- Textual inputs start -->
                                <div class="col-12 mt-5">
                                    <?php if ($error) { ?>
                                        <div class="alert alert-danger alert-dismissible fade show"><strong>Info:
                                            </strong><?php echo htmlentities($error); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>

                                        </div><?php } else if ($msg) { ?>
                                            <div class="alert alert-success alert-dismissible fade show"><strong>Info:
                                                </strong><?php echo htmlentities($msg); ?>
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div><?php } ?>
                                    <div class="card">
                                        <form name="chngpwd" method="POST">

                                            <div class="card-body">
                                                <h4 class="header-title">Change Password</h4>
                                                <p class="text-muted font-14 mb-4">Please fill up the form to change your
                                                    current password.</p>

                                                <div class="form-group">
                                                    <label for="current-password" class="col-form-label">Existing
                                                        Password</label>
                                                    <div class="input-group">
                                                        <input class="form-control" id="current-password" type="password"
                                                            name="password" autocomplete="off" required>
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-secondary" type="button"
                                                                onclick="togglePassword('current-password', this)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label for="new-password" class="col-form-label">New Password</label>
                                                    <div class="input-group">
                                                        <input class="form-control" id="new-password" type="password"
                                                            name="newpassword" autocomplete="off" required>
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-secondary" type="button"
                                                                onclick="togglePassword('new-password', this)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="confirm-password" class="col-form-label">Confirm
                                                        Password</label>
                                                    <div class="input-group">
                                                        <input class="form-control" id="confirm-password" type="password"
                                                            name="confirmpassword" autocomplete="off" required>
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-secondary" type="button"
                                                                onclick="togglePassword('confirm-password', this)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button class="btn btn-primary" name="change" type="submit"
                                                    onclick="return valid();">CHANGE PASSWORD</button>

                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- main content area end -->
            <!-- footer area start-->
            <?php include '../user/includes/footer.php' ?>
            <!-- footer area end-->
        </div>
        <!-- page container area end -->
        <!-- offset area start -->
        <div class="offset-area">
            <div class="offset-close"><i class="ti-close"></i></div>


        </div>
        <!-- offset area end -->
        <!-- jquery latest version -->
        <script src="assets/js/vendor/jquery-2.2.4.min.js"></script>
        <!-- bootstrap 4 js -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/owl.carousel.min.js"></script>
        <script src="assets/js/metisMenu.min.js"></script>
        <script src="assets/js/jquery.slimscroll.min.js"></script>
        <script src="assets/js/jquery.slicknav.min.js"></script>

        <!-- others plugins -->
        <script src="assets/js/plugins.js"></script>
        <script src="assets/js/scripts.js"></script>

        <script>
            // Toggle password visibility
            function togglePassword(fieldId, toggleBtn) {
                const passwordField = document.getElementById(fieldId);
                const icon = toggleBtn.querySelector('i');

                if (passwordField.type === "password") {
                    passwordField.type = "text";
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = "password";
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        </script>

    </body>

    </html>

<?php } ?>