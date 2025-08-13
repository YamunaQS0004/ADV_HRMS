<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_POST['add'])) {
        $empid = $_POST['empid'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $department = $_POST['department'];
        $deptcode = $_POST['deptcode'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);
        $username = $_POST['username'];

        $sql_check = "SELECT * FROM teamleader WHERE EmpId=:empid OR EmailId=:email";
        $query_check = $dbh->prepare($sql_check);
        $query_check->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query_check->bindParam(':email', $email, PDO::PARAM_STR);
        $query_check->execute();
        $result = $query_check->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // If the department name or code exists, show an error message
            $error = "Emplloyee already exists.";
        } else {


            $sql = "INSERT INTO teamleader(EmpId,FirstName,LastName,EmailId,Department,DepartmentCode,Password,UserName) VALUES(:empid,:firstname,:lastname,:email,:department,:deptcode,:password,:username)";
            $query = $dbh->prepare($sql);

            $query->bindParam(':empid', $empid, PDO::PARAM_STR);
            $query->bindParam(':firstname', $firstname, PDO::PARAM_STR);
            $query->bindParam(':lastname', $lastname, PDO::PARAM_STR);
            $query->bindParam(':department', $department, PDO::PARAM_STR);
            $query->bindParam(':deptcode', $deptcode, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':password', $password, PDO::PARAM_STR);
            $query->bindParam(':username', $username, PDO::PARAM_STR);

            $query->execute();
            $lastInsertId = $dbh->lastInsertId();
            if ($lastInsertId) {
                $msg = "New teamleader has been added Successfully";
            } else {
                $error = "ERROR";
            }
        }
    }

?>

    <!doctype html>
    <html class="no-js" lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>HRMS - Admin Panel</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="shortcut icon" type="image/png" href="../admin/assets/images/icon/favicon.ico">
        <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="../admin/assets/css/font-awesome.min.css">
        <link rel="stylesheet" href="../admin/assets/css/themify-icons.css">
        <link rel="stylesheet" href="../admin/assets/css/metisMenu.css">
        <link rel="stylesheet" href="../admin/assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="../admin/assets/css/slicknav.min.css">
        <!-- amchart css -->
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css"
            media="all" />
        <!-- others css -->
        <link rel="stylesheet" href="../admin/assets/css/typography.css">
        <link rel="stylesheet" href="../admin/assets/css/default-css.css">
        <link rel="stylesheet" href="../admin/assets/css/styles.css">
        <link rel="stylesheet" href="../admin/assets/css/responsive.css">
        <!-- modernizr css -->
        <script src="../admin/assets/js/vendor/modernizr-2.8.3.min.js"></script>

        <!-- Custom form script -->
        <script type="text/javascript">
            function valid() {
                if (document.addemp.password.value != document.addemp.confirmpassword.value) {
                    alert("New Password and Confirm Password Field do not match  !!");
                    document.addemp.confirmpassword.focus();
                    return false;
                }
                return true;
            }
        </script>

        <script>
            function checkAvailabilityEmpid() {
                $("#loaderIcon").show();
                jQuery.ajax({
                    url: "check_availability.php",
                    data: 'empcode=' + $("#empcode").val(),
                    type: "POST",
                    success: function(data) {
                        $("#empid-availability").html(data);
                        $("#loaderIcon").hide();
                    },
                    error: function() {}
                });
            }
        </script>

        <script>
            function checkAvailabilityEmailid() {
                $("#loaderIcon").show();
                jQuery.ajax({
                    url: "check_availability.php",
                    data: 'emailid=' + $("#email").val(),
                    type: "POST",
                    success: function(data) {
                        $("#emailid-availability").html(data);
                        $("#loaderIcon").hide();
                    },
                    error: function() {}
                });
            }
        </script>
    </head>

    <body>
        <!-- preloader area start -->
        <!-- <div id="preloader">
        <div class="loader"></div>
    </div> -->
        <!-- preloader area end -->

        <div class="page-container">
            <!-- sidebar menu area start -->
            <div class="sidebar-menu">
                <div class="sidebar-header">
                    <div class="logo">
                        <a href="dashboard.php"><img src="../admin/assets/images/icon/logo.png" alt="logo"></a>
                    </div>
                </div>
                <div class="main-menu">
                    <div class="menu-inner">
                        <?php
                        $page = 'manage-tl';
                        include '../admin/includes/admin-sidebar.php';
                        ?>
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

                                <!-- Notification bell -->
                                <?php include '../admin/includes/admin-notification.php' ?>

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
                                <h4 class="page-title pull-left">Add Team Leader Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="manage-tl.php">Manage Team Leader</a></li>
                                    <li><span>Add</span></li>

                                </ul>
                            </div>
                        </div>

                        <div class="col-sm-6 clearfix">
                            <div class="user-profile pull-right" style="display: flex; align-items: center; gap: 10px;">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar"
                                    style="width: 40px; height: 40px; border-radius: 50%;">
                                <a href="index.php" class="btn btn-primary" style="background-color: #8914fe;border-color: #8914fe;">Log Out</a>
                            </div>
                        </div>
                    </div>
                    <!-- page title area end -->
                    <div class="main-content-inner">


                        <!-- row area start -->
                        <div class="row">
                            <div class="col-lg-6 col-ml-12">
                                <div class="row">
                                    <!-- Input form start -->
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
                                            <form name="addemp" method="POST">

                                                <div class="card-body">
                                                    <p class="text-muted font-14 mb-4">Please fill up the form in order to add
                                                        new team leader or manager</p>
                                                    <div class="form-group">
                                                        <label for="example-text-input" class="col-form-label">Employee
                                                            Id</label>
                                                        <select id="empid" class="custom-select" name="empid" autocomplete="off">
                                                            <option value="">Click here to select any ...</option>
                                                            <!-- Options populated by PHP -->
                                                            <?php
                                                            $sql = "SELECT EmpID, FirstName, LastName, Department, DepartmentCode, EmailId 
        FROM tblemployees 
        WHERE Status = '1' AND is_teamleader = '1'";

                                                            $query = $dbh->prepare($sql);
                                                            $query->execute();
                                                            $results = $query->fetchAll(PDO::FETCH_OBJ);

                                                            if ($query->rowCount() > 0) {
                                                                foreach ($results as $result) { ?>
                                                                    <option value="<?php echo htmlentities($result->EmpID); ?>"
                                                                        data-firstname="<?php echo htmlentities($result->FirstName); ?>"
                                                                        data-lastname="<?php echo htmlentities($result->LastName); ?>"
                                                                        data-department="<?php echo htmlentities($result->Department); ?>"
                                                                        data-deptcode="<?php echo htmlentities($result->DepartmentCode); ?>"
                                                                        data-email="<?php echo htmlentities($result->EmailId); ?>">
                                                                        <?php echo htmlentities($result->EmpID); ?>
                                                                    </option>
                                                            <?php }
                                                            }
                                                            ?>

                                                        </select>

                                                    </div>

                                                    <div class="form-group">
                                                        <label for="example-text-input" class="col-form-label">First
                                                            Name</label>
                                                        <input class="form-control" name="firstname" type="text" required
                                                            id="example-text-input">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="example-text-input" class="col-form-label">Last Name</label>
                                                        <input class="form-control" name="lastname" type="text" required
                                                            id="example-text-input">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="dateofjoining" class="col-form-label">Department</label>
                                                        <input type="text" id="department" name="department" class="form-control" readonly>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="deptcode" class="col-form-label">Department Code</label>
                                                        <input type="text" name="deptcode" id="deptcode" class="form-control"
                                                            readonly>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="example-email-input" class="col-form-label">Email ID</label>
                                                        <input class="form-control" name="email" type="email" autocomplete="off"
                                                            required id="example-email-input">
                                                    </div>


                                                    <div class="form-group">
                                                        <label for="example-text-input" class="col-form-label">Username</label>
                                                        <input class="form-control" name="username" type="text"
                                                            autocomplete="off" required id="example-text-input">
                                                    </div>

                                                    <h4>Setting Passwords</h4>

                                                    <div class="form-group">
                                                        <label for="example-text-input" class="col-form-label">Password</label>
                                                        <div class="input-group">
                                                            <input class="form-control" id="password" name="password"
                                                                type="password" autocomplete="off" required>
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" id="togglePassword"
                                                                    onclick="togglePasswordVisibility('password', this)">
                                                                    <i class="fa fa-eye" id="passwordIcon"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="example-text-input" class="col-form-label">Confirmation
                                                            Password</label>
                                                        <div class="input-group">
                                                            <input class="form-control" id="confirmpassword"
                                                                name="confirmpassword" type="password" autocomplete="off"
                                                                required>
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" id="toggleConfirmPassword"
                                                                    onclick="togglePasswordVisibility('confirmpassword', this)">
                                                                    <i class="fa fa-eye" id="confirmPasswordIcon"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <button class="btn btn-primary" name="add" id="update" type="submit"
                                                        onclick="return valid();">PROCEED</button>

                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- Input Form Ending point -->

                        </div>
                        <!-- row area end -->

                    </div>
                    <!-- row area start-->
                </div>
                <?php include '../admin/includes/footer.php' ?>
                <!-- footer area end-->
            </div>
            <!-- main content area end -->

        </div>

        <!-- jquery latest version -->
        <script src="../admin/assets/js/vendor/jquery-2.2.4.min.js"></script>
        <!-- bootstrap 4 js -->
        <script src="../admin/assets/js/popper.min.js"></script>
        <script src="../admin/assets/js/bootstrap.min.js"></script>
        <script src="../admin/assets/js/owl.carousel.min.js"></script>
        <script src="../admin/assets/js/metisMenu.min.js"></script>
        <script src="../admin/assets/js/jquery.slimscroll.min.js"></script>
        <script src="../admin/assets/js/jquery.slicknav.min.js"></script>

        <!-- start chart js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
        <!-- start highcharts js -->
        <script src="https://code.highcharts.com/highcharts.js"></script>
        <!-- start zingchart js -->
        <script src="https://cdn.zingchart.com/zingchart.min.js"></script>
        <script>
            zingchart.MODULESDIR = "https://cdn.zingchart.com/modules/";
            ZC.LICENSE = ["569d52cefae586f634c54f86dc99e6a9", "ee6b7db5b51705a13dc2339db3edaf6d"];
        </script>
        <!-- all line chart activation -->
        <script src="admin/assets/js/line-chart.js"></script>
        <!-- all pie chart -->
        <script src="admin/assets/js/pie-chart.js"></script>

        <!-- others plugins -->
        <script src="../admin/assets/js/plugins.js"></script>
        <script src="../admin/assets/js/scripts.js"></script>

        <script>
document.getElementById("empid").addEventListener("change", function() {
    let selectedOption = this.options[this.selectedIndex];

    document.getElementsByName("firstname")[0].value = selectedOption.getAttribute("data-firstname") || "";
    document.getElementsByName("lastname")[0].value = selectedOption.getAttribute("data-lastname") || "";
    document.getElementById("department").value = selectedOption.getAttribute("data-department") || "";
    document.getElementById("deptcode").value = selectedOption.getAttribute("data-deptcode") || "";
    document.getElementsByName("email")[0].value = selectedOption.getAttribute("data-email") || "";
});
</script>


        <script>
            function togglePasswordVisibility(passwordFieldId, icon) {
                const passwordField = document.getElementById(passwordFieldId);
                const iconElement = icon.querySelector('i');

                if (passwordField.type === "password") {
                    passwordField.type = "text"; // Show password
                    iconElement.classList.remove('fa-eye'); // Change icon to eye-slash
                    iconElement.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = "password"; // Hide password
                    iconElement.classList.remove('fa-eye-slash'); // Change icon back to eye
                    iconElement.classList.add('fa-eye');
                }
            }
        </script>

    </body>

    </html>

<?php } ?>