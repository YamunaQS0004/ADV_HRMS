<?php
session_start();
error_reporting(0);
include('../user/includes/dbconn.php');

if (strlen($_SESSION['tllogin']) == 0) {
    header('location:index.php');
    exit();
}

try {
    // Get the team lead's employee ID from the session
    $tlid = $_SESSION['tllogin'];

    // First, find the team lead's department
    $sql_tl_dept = "SELECT Department FROM tblemployees WHERE EmpId = :tlid";
    $query_tl_dept = $dbh->prepare($sql_tl_dept);
    $query_tl_dept->bindParam(':tlid', $tlid, PDO::PARAM_STR);
    $query_tl_dept->execute();
    $tl_department = $query_tl_dept->fetch(PDO::FETCH_COLUMN);

    // If no department found, redirect or show error
    if (!$tl_department) {
        die("Department not found for the logged-in team lead.");
    }

    // Main query to fetch leave records for the team lead's department
    $sql = "SELECT 
            tblleaves.id as lid, 
            tblemployees.FirstName, 
            tblemployees.LastName, 
            tblemployees.EmpId, 
            tblemployees.Department, 
            tblemployees.id as emp_id, 
            tblleaves.LeaveType, 
            tblleaves.PostingDate, 
            tblleaves.TLStatus 
        FROM tblleaves 
        JOIN tblemployees ON tblleaves.empid = tblemployees.id 
        WHERE tblemployees.Department = :department 
        ORDER BY tblleaves.id DESC";

    $query = $dbh->prepare($sql);
    $query->bindParam(':department', $tl_department, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $cnt = 1;
} catch (PDOException $e) {
    // Log error or handle appropriately
    die("Database Error: " . $e->getMessage());
}
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- ... (previous head content remains the same) ... -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="assets/images/icon/favicon.ico">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/metisMenu.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/slicknav.min.css">
    <!-- amchart css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- Start datatable css -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
    <!-- others css -->
    <link rel="stylesheet" href="assets/css/typography.css">
    <link rel="stylesheet" href="assets/css/default-css.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    
    <link rel="stylesheet" href="assets/css/responsive.css">
    <!-- modernizr css -->
    <script src="assets/js/vendor/modernizr-2.8.3.min.js"></script>
    <title>HRMS - <?php echo htmlentities($tl_department); ?> Department Leave History</title>
</head>

<body>
    <div class="page-container">
        <!-- ... (previous sidebar and header content) ... -->
        <div class="sidebar-menu">
            <div class="sidebar-header">
                <div class="logo">
                    <a href="dashboard.php"><img src="assets/images/icon/logo.png" alt="logo"></a>
                </div>
            </div>
            <div class="main-menu">
                <div class="menu-inner">
                    <?php
                    $page = 'manage-leave';
                    include '../user/includes/tl-sidebar.php';
                    ?>
                </div>
            </div>
        </div>


        <div class="main-content-inner">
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
                            <?php include '../user/includes/admin-notification.php' ?>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                            <h4 class="page-title pull-left">Leave History</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="tldashboard.php">Home</a></li>
                                <li><span>Leave <i class="fa fa-history" aria-hidden="true"></i></span></li>

                            </ul>
                        </div>
                    </div>
                </div>

                <div class="main-content-inner">
                    <div class="row">
                        <div class="col-12 mt-5">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Leave History - <?php echo htmlentities($tl_department); ?> Department</h5>
                                    <div class="single-table">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped table-bordered progress-table text-center">
                                                <thead class="text-uppercase">
                                                    <tr>
                                                        <td>S.N</td>
                                                        <td>Employee ID</td>
                                                        <td>Full Name</td>
                                                        <td>Department</td>
                                                        <td>Leave Type</td>
                                                        <td>Applied On</td>
                                                        <td>Current Status</td>
                                                        <td>Actions</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if ($query->rowCount() > 0) {
                                                        foreach ($results as $result) {
                                                    ?>
                                                            <tr>
                                                                <td><b><?php echo htmlentities($cnt); ?></b></td>
                                                                <td><?php echo htmlentities($result->EmpId); ?></td>
                                                                <td>
                                                                    <a href="update-employee.php?empid=<?php echo htmlentities($result->emp_id); ?>" target="_blank">
                                                                        <?php echo htmlentities($result->FirstName . " " . $result->LastName); ?>
                                                                    </a>
                                                                </td>
                                                                <td><?php echo htmlentities($result->Department); ?></td>
                                                                <td><?php echo htmlentities($result->LeaveType); ?></td>
                                                                <td><?php echo htmlentities($result->PostingDate); ?></td>
                                                                <td>
                                                                    <?php
                                                                    $stats = $result->TLStatus;
                                                                    if ($stats == 1) {
                                                                        echo '<span style="color: green">Approved <i class="fa fa-check-square-o"></i></span>';
                                                                    } elseif ($stats == 2) {
                                                                        echo '<span style="color: red">Declined <i class="fa fa-times"></i></span>';
                                                                    } elseif ($stats == 0) {
                                                                        echo '<span style="color: blue">Pending <i class="fa fa-spinner"></i></span>';
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <a href="employeeLeave-details.php?leaveid=<?php echo htmlentities($result->lid); ?>" class="btn btn-secondary btn-sm">View Details</a>
                                                                </td>
                                                            </tr>
                                                    <?php
                                                            $cnt++;
                                                        }
                                                    } else {
                                                        echo '<tr><td colspan="8" class="text-center">No leave applications found in the ' . htmlentities($tl_department) . ' department</td></tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ... (rest of the page content) ... -->
            </div>
        </div>
        <?php include '../user/includes/footer.php' ?>
        <!-- footer area end-->
    </div>
    <!-- main content area end -->




    </div>
    <!-- jquery latest version -->
    <script src="assets/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/metisMenu.min.js"></script>
    <script src="assets/js/jquery.slimscroll.min.js"></script>
    <script src="assets/js/jquery.slicknav.min.js"></script>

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
    <script src="assets/js/line-chart.js"></script>
    <!-- all pie chart -->
    <script src="assets/js/pie-chart.js"></script>

    <!-- Start datatable js -->
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>

    <!-- others plugins -->
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/scripts.js"></script>
</body>

</html>