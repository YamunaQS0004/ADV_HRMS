<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    $tlid = intval($_GET['tlid']);
    if (isset($_POST['update'])) {

        $fname = $_POST['firstName'];
        $lname = $_POST['lastName'];
        $department = $_POST['department'];
        $deptcode = $_POST['deptcode'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $username = $_POST['username'];

        $sql = "UPDATE teamleader set FirstName=:fname,LastName=:lname,Department=:department,DepartmentCode=:deptcode,EmailId=:email,Password=:password,Username=:username where id=:tlid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':lname', $lname, PDO::PARAM_STR);
        $query->bindParam(':department', $department, PDO::PARAM_STR);
        $query->bindParam(':deptcode', $deptcode, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':username', $username, PDO::PARAM_STR);
        $query->bindParam(':tlid', $tlid, PDO::PARAM_STR);
        $query->execute();

        $msg = "Teamleader record updated Successfully";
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
                                <h4 class="page-title pull-left">Update Employee Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="manage-tl.php">Team Leader/Manager</a></li>
                                    <li><span>Update</span></li>

                                </ul>
                            </div>
                        </div>

                        <div class="col-sm-6 clearfix">
                            <div class="user-profile pull-right">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar">
                                <h4 class="user-name dropdown-toggle" data-toggle="dropdown">ADMIN <i
                                        class="fa fa-angle-down"></i></h4>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="admin_login.php">Log Out</a>
                                </div>
                            </div>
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

                                                <p class="text-muted font-14 mb-4">Please make changes on the form below in
                                                    order to update your profile</p>

                                                <?php
                                                $tlid = intval($_GET['tlid']);
                                                $sql = "SELECT * from teamleader where id=:tlid";
                                                $query = $dbh->prepare($sql);
                                                $query->bindParam(':tlid', $tlid, PDO::PARAM_STR);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;
                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) { ?>


                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">First
                                                                Name</label>
                                                            <input class="form-control" name="firstName"
                                                                value="<?php echo htmlentities($result->FirstName); ?>" type="text"
                                                                required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Last Name</label>
                                                            <input class="form-control" name="lastName"
                                                                value="<?php echo htmlentities($result->LastName); ?>" type="text"
                                                                autocomplete="off" required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Email Id</label>
                                                            <input class="form-control" name="department" type="text"
                                                                value="<?php echo htmlentities($result->Department); ?>"
                                                                autocomplete="off" id="example-text-input" required >
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Preferred Department</label>
                                                            <select id="department" class="custom-select" name="department"
                                                                autocomplete="off" required onchange="updateDeptCode()">
                                                                <option value="">Click here to select any ...</option>
                                                                <?php
                                                                $sql = "SELECT DepartmentName, DepartmentCode FROM tbldepartments";
                                                                $query = $dbh->prepare($sql);
                                                                $query->execute();
                                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                                if ($query->rowCount() > 0) {
                                                                    foreach ($results as $result) { ?>
                                                                        <option value="<?php echo htmlentities($result->DepartmentName); ?>"
                                                                            data-dept="<?php echo htmlentities($result->DepartmentName); ?>"
                                                                            data-deptcode="<?php echo htmlentities($result->DepartmentCode); ?>">
                                                                            <?php echo htmlentities($result->DepartmentName); ?>
                                                                        </option>
                                                                    <?php }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="deptcode" class="col-form-label">Department Code</label>
                                                            <input type="text" name="deptcode" id="deptcode" class="form-control"
                                                                readonly>
                                                        </div>
                                                        
                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Username</label>
                                                            <input class="form-control" name="username" type="text"
                                                                value="<?php echo htmlentities($result->UserName); ?>"
                                                                autocomplete="off" required>
                                                        </div>

                                                    <?php }
                                                } ?>

                                                <button class="btn btn-primary" name="update" id="update" type="submit">MAKE
                                                    CHANGES</button>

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
            function updateDeptCode() {
                var selectElement = document.getElementById("department");
                var deptCodeInput = document.getElementById("deptcode");
                var selectedOption = selectElement.options[selectElement.selectedIndex];
                deptCodeInput.value = selectedOption.dataset.deptcode; // Use data-deptcode attribute
            }
        </script>
    </body>

    </html>

<?php } ?>