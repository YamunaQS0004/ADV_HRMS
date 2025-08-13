<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    $attid = intval($_GET['attid']);
    if (isset($_POST['update'])) {
        $empcode = $_POST['empcode'];
        $name = $_POST['name'];
        $department = $_POST['department'];
        
        // Convert datetime format for MySQL storage
        $checkin = !empty($_POST['checkin']) ? date("d-m-Y H:i:s", strtotime($_POST['checkin'])) : NULL;
        $checkout = !empty($_POST['checkout']) ? date("d-m-Y H:i:s", strtotime($_POST['checkout'])) : NULL;
    
        $sql = "UPDATE tblattendance 
                SET empid=:empcode, empName=:name, department=:department, 
                    checkin_time=:checkin, checkout_time=:checkout
                WHERE id=:attid";
    
        $query = $dbh->prepare($sql);
        $query->bindParam(':empcode', $empcode, PDO::PARAM_STR);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':department', $department, PDO::PARAM_STR);
        $query->bindParam(':checkin', $checkin, PDO::PARAM_STR);
        $query->bindParam(':checkout', $checkout, PDO::PARAM_STR);
        $query->bindParam(':attid', $attid, PDO::PARAM_INT);
       // $query->execute();
    
        //$msg = "Employee record updated Successfully";
        if ($query->execute()) {
            $_SESSION['success_msg'] = "Employee record updated successfully!";
        } else {
            $_SESSION['error_msg'] = "Error updating record!";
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                        $page = 'attendance';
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
                                <?php include '../includes/admin-notification.php' ?>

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
                                <h4 class="page-title pull-left">Update Attendance Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="attendance.php">Attendance</a></li>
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
                                                    order to update attendance</p>

                                                <?php
                                                $attid = intval($_GET['attid']);
                                                $sql = "SELECT * from  tblattendance where id=:attid";
                                                $query = $dbh->prepare($sql);
                                                $query->bindParam(':attid', $attid, PDO::PARAM_STR);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;
                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) { 
//print_r($result);exit();?>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Employee
                                                                Id</label>
                                                            <input class="form-control" name="empcode"
                                                                value="<?php echo htmlentities($result->empid); ?>" type="text"
                                                                required id="example-text-input" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Employee
                                                                Name</label>
                                                            <input class="form-control" name="name"
                                                                value="<?php echo htmlentities($result->empName); ?>" type="text"
                                                                autocomplete="off" required id="example-text-input" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Department</label>
                                                            <select class="custom-select" name="department" autocomplete="off">
                                                                <option value="<?php echo htmlentities($result->department); ?>">
                                                                    <?php echo htmlentities($result->department); ?></option>
                                                            </select>
                                                        </div>

                                                        <!-- <div class="form-group">
                                                            <label for="example-date-input" class="col-form-label">Date</label>
                                                            <input class="form-control" type="date" name="todays" id="todays"
                                                                value="<?php echo htmlentities($result->DateOn); ?>">
                                                        </div> -->
                                                        <?php //print_r($result);exit();?>
                                                        <?php 
                                                        $checkin_value = (!empty($result->checkin_time)) 
                                                            ? date("Y-m-d\TH:i", strtotime($result->checkin_time)) 
                                                            : "";
                                                        $checkout_value = (!empty($result->checkout_time)) 
                                                            ? date("Y-m-d\TH:i", strtotime($result->checkout_time)) 
                                                            : "";
                                                        ?>

                                                        <div class="form-group">
                                                            <label for="checkin" class="col-form-label">Check-In</label>
                                                            <input class="form-control" type="datetime-local" name="checkin" id="checkin" 
                                                                value="<?php echo htmlentities($checkin_value); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="checkout" class="col-form-label">Check-Out</label>
                                                            <input class="form-control" type="datetime-local" name="checkout" id="checkout" 
                                                                value="<?php echo htmlentities($checkout_value); ?>">
                                                        </div>

                                                         <!-- <div class="form-group">
                                                            <label class="col-form-label">Status</label>
                                                            <select class="custom-select" name="status" autocomplete="off">
                                                                <option value="<?php echo htmlentities($result->status); ?>">
                                                                    <?php echo htmlentities($result->status); ?></option>
                                                                <option value="Present">Present</option>
                                                                <option value="Absent">Absent</option>
                                                                <option value="Holiday">Holiday</option>
                                                            </select>
                                                        </div> -->

                                                        <!-- <div class="form-group">
                                                            <label class="col-form-label">Leave Type</label>
                                                            <select class="custom-select" name="leavetype" autocomplete="off">
                                                                <option value="<?php echo htmlentities($result->LeaveType); ?>">
                                                                    <?php echo htmlentities($result->LeaveType); ?></option>
                                                                <option value="CL/EL">CL/EL</option>
                                                                <option value="LOP">LOP</option>
                                                                <option value="NA">NA</option>
                                                            </select>
                                                        </div> -->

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
        <!-- SweetAlert Success/Error Handling -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if (isset($_SESSION['success_msg'])) { ?>
        Swal.fire({
            title: "Success!",
            text: "<?= $_SESSION['success_msg']; ?>",
            icon: "success",
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "checkin.php";  // Redirect after clicking OK
        });
        <?php unset($_SESSION['success_msg']); } ?>

    <?php if (isset($_SESSION['error_msg'])) { ?>
        Swal.fire({
            title: "Error!",
            text: "<?= $_SESSION['error_msg']; ?>",
            icon: "error",
            confirmButtonText: "OK"
        });
        <?php unset($_SESSION['error_msg']); } ?>
});
</script>
<script>
            document.addEventListener("DOMContentLoaded", function () {
                let checkinField = document.getElementById("checkin");
                let checkoutField = document.getElementById("checkout");
                let updateButton = document.getElementById("update");

                // Listen for check-in field changes
                checkinField.addEventListener("change", function () {
                    let checkin = new Date(checkinField.value);
                    let now = new Date();
                    let today = new Date();
                    today.setHours(0, 0, 0, 0); // Reset to start of the day

                    // If check-in is a past date, set check-out automatically to the same date at 18:00
                    if (checkin < today) {
                        let formattedCheckinDate = checkin.toISOString().split("T")[0]; // Format: YYYY-MM-DD
                        checkoutField.value = formattedCheckinDate + "T18:00";
                    }
                });

                updateButton.addEventListener("click", function (event) {
                    let checkin = new Date(checkinField.value);
                    let checkout = new Date(checkoutField.value);
                    let now = new Date();
                    let today = new Date();
                    today.setHours(0, 0, 0, 0); // Reset to start of the day

                    // If check-in is in the future
                    if (checkin > now) {
                        Swal.fire("Error!", "Check-in time cannot be in the future.", "error");
                        event.preventDefault();
                        return;
                    }

                    // If check-out is before or equal to check-in
                    if (checkoutField.value && checkout <= checkin) {
                        Swal.fire("Error!", "Check-out time must be after check-in.", "error");
                        event.preventDefault();
                        return;
                    }
                });
            });
            </script>
    </body>

    </html>

<?php } ?>