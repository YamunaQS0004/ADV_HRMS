<?php
session_start();
error_reporting(1);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_POST['add'])) {
        // Sanitize input
        $empid = $_POST['empid'] ?? '';
        $name = $_POST['empname'] ?? '';
        $department = $_POST['department'] ?? '';
        $checkin_time = $_POST['checkin'] ?? '';
        $checkout_time = $_POST['checkout'] ?? '';
        $location = $_POST['location'] ?? '';
    
        // Extract the date for `id_date` (YYYY-MM-DD format)
        $date = date("Y-m-d", strtotime($checkin_time));
    
        // Convert datetime-local format to "DD-MM-YYYY HH:MM:SS"
        $checkin_time = date("d-m-Y H:i:s", strtotime($checkin_time)); 
        $checkout_time = date("d-m-Y H:i:s", strtotime($checkout_time));
    
        // Prepare SQL
        $sql = "INSERT INTO tblattendance (empid, EmpName, Department, date, checkin_time, checkout_time, location) 
                VALUES (:empid, :name, :department, :date, :checkin_time, :checkout_time, :location)";
        $query = $dbh->prepare($sql);
    
        // Bind parameters
        $query->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':department', $department, PDO::PARAM_STR);
        $query->bindParam(':date', $date, PDO::PARAM_STR); // Bind new column
        $query->bindParam(':checkin_time', $checkin_time, PDO::PARAM_STR);
        $query->bindParam(':checkout_time', $checkout_time, PDO::PARAM_STR);
        $query->bindParam(':location', $location, PDO::PARAM_STR);
    
        // Execute query
        if ($query->execute()) {
            $lastInsertId = $dbh->lastInsertId();
            if ($lastInsertId) {
                $_SESSION['success_msg'] = "New attendance has been added successfully.";
            } else {
                $_SESSION['error_msg'] = "ERROR: Could not insert attendance record.";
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
                                <h4 class="page-title pull-left">Add Attendance Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="attendance.php">Manage Attendance</a></li>
                                    <li><span>Add</span></li>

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
                                                <p class="text-muted font-14 mb-4">Please fill up the form in order to add
                                                    new attendance</p>


                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Employee
                                                        Id</label>
                                                    <select id="empid" class="custom-select" name="empid"
                                                        autocomplete="off">
                                                        <option value="">Click here to select any ...</option>
                                                        <!-- Options populated by PHP -->
                                                        <?php
                                                        $sql = "SELECT EmpID, FirstName, LastName, Department FROM tblemployees WHERE Status = '1'";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);

                                                        if ($query->rowCount() > 0) {
                                                            foreach ($results as $result) { ?>
                                                                <option value="<?php echo htmlentities($result->EmpID); ?>"
                                                                    data-firstname="<?php echo htmlentities($result->FirstName); ?>"
                                                                    data-lastname="<?php echo htmlentities($result->LastName); ?>"
                                                                    data-department="<?php echo htmlentities($result->Department); ?>">
                                                                    <?php echo htmlentities($result->EmpID); ?>
                                                                </option>
                                                        <?php }
                                                        }
                                                        ?>

                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="empname" class="col-form-label">Employee Name</label>
                                                    <input type="text" name="empname" id="empname" class="form-control" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label for="dateofjoining" class="col-form-label">Department</label>
                                                    <input type="text" id="department" name="department" class="form-control" readonly>
                                                </div>

                                                <!-- <div class="form-group">
                                                    <label for="example-date-input" class="col-form-label">Date</label>
                                                    <input class="form-control" type="date" name="todays" id="today">
                                                </div> -->
                                                <div class="form-group">
                                                    <label for="checkin" class="col-form-label">Check-In</label>
                                                    <input class="form-control" type="datetime-local" name="checkin" id="checkin">
                                                </div>

                                                <div class="form-group">
                                                    <label for="checkout" class="col-form-label">Check-Out</label>
                                                    <input class="form-control" type="datetime-local" name="checkout" id="checkout">
                                                </div>

                                                <!-- <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Status</label>
                                                    <select class="custom-select" name="status" autocomplete="off">
                                                        <option value="">Choose..</option>
                                                        <option value="Present">Present</option>
                                                        <option value="Absent">Absent</option>
                                                        <option value="Holiday">Holiday</option>
                                                    </select>
                                                </div> -->

                                                <!-- <div class="form-group">
                                                    <label class="col-form-label">Leave Type</label>
                                                    <select class="custom-select" name="leavetype" autocomplete="off">
                                                        <option value="">Click here to select any ...</option>

                                                        <?php $sql = "SELECT LeaveType from tblleavetype";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt = 1;
                                                        if ($query->rowCount() > 0) {
                                                            foreach ($results as $result) { ?>
                                                                <option value="<?php echo htmlentities($result->LeaveType); ?>">
                                                                    <?php echo htmlentities($result->LeaveType); ?>
                                                                </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div> -->

                                                <button class="btn btn-primary" name="add" id="add" type="submit"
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
            document.addEventListener('DOMContentLoaded', function() {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('today').value = today;
            });
        </script>

        <script>
            document.getElementById('empid').addEventListener('change', function() {
                // Get the selected option
                var selectedOption = this.options[this.selectedIndex];

                // Get data attributes
                var firstName = selectedOption.getAttribute('data-firstname') || '';
                var lastName = selectedOption.getAttribute('data-lastname') || '';
                var department = selectedOption.getAttribute('data-department') || '';

                // Update the input fields
                document.getElementById('empname').value = firstName + ' ' + lastName;
                document.getElementById('department').value = department;
            });
        </script>
        <!--<script>
   document.getElementById("empid").addEventListener("change", function() {
    var selectedOption = this.options[this.selectedIndex];

    // Get current date in YYYY-MM-DD format
    var today = new Date().toISOString().split("T")[0];

    // Get current time in HH:MM format
    var now = new Date();
    var hours = now.getHours().toString().padStart(2, '0');
    var minutes = now.getMinutes().toString().padStart(2, '0');
    var currentTime = hours + ":" + minutes;

    // Set Check-In to current date & time
    document.getElementById("checkin").value = today + "T" + currentTime;

    // Set Check-Out to 06:00 PM
    document.getElementById("checkout").value = today + "T18:00";
});
</script>-->
<script>
            document.getElementById("empid").addEventListener("change", function () {
                var checkinField = document.getElementById("checkin");
                var checkoutField = document.getElementById("checkout");

                // Get current date in YYYY-MM-DD format
                var today = new Date().toISOString().split("T")[0];

                // Get current time in HH:MM format
                var now = new Date();
                var hours = now.getHours().toString().padStart(2, '0');
                var minutes = now.getMinutes().toString().padStart(2, '0');
                var currentTime = hours + ":" + minutes;

                // Set default Check-In and Check-Out times
                checkinField.value = today + "T" + currentTime;
                checkoutField.value = today + "T18:00"; // Default checkout at 6 PM

                function validateTime() {
                    var checkinTime = new Date(checkinField.value);
                    var checkoutTime = new Date(checkoutField.value);
                    var nowTime = new Date(); // Current timestamp

                    var checkinDate = checkinField.value.split("T")[0];
                    var checkoutDate = checkoutField.value.split("T")[0];

                    // Prevent future Check-In time
                    if (checkinTime > nowTime) {
                        alert("Invalid Check-In time.");
                        checkinField.value = today + "T" + currentTime; // Reset to now
                        return;
                    }

                    //  If Check-In Date is a Previous Date, Checkout must be on the Same Date
                    if (checkinDate < today) {
                        checkoutField.value = checkinDate + "T18:00";
                        //return;
                        //}
                    }


                    // Prevent Check-Out before Check-In
                    if (checkinTime >= checkoutTime) {
                        alert("Check-In time must be earlier than Check-Out time.");
                        checkoutField.value = checkinDate + "T18:00"; // Reset checkout
                    }
                }

                checkinField.addEventListener("change", validateTime);
                checkoutField.addEventListener("change", validateTime);
            });
        </script>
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


    </body>

    </html>

<?php } ?>