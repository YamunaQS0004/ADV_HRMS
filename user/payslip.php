<?php
session_start();
error_reporting(E_ALL); // Show all errors
ini_set('display_errors', 1); // Display errors on the page

// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if the session variable is set
if (strlen($_SESSION['emplogin']) == 0) {
    header('location:index.php');
    exit; // Make sure to exit after the redirect
} else {
    // Get the employee ID from the session
    $empid = $_SESSION['emplogin'];

    // Handle month/year selection if provided
    $selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('m');
    $selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

    // Convert to numbers for database query
    $queryMonth = $selectedMonth;
    $queryYear = $selectedYear;

    // Prepare and execute the SQL query to fetch the payslip details
    $sql = "SELECT id, empname, empid, payperiod, filePath, created_at 
            FROM payslip 
            WHERE empid = :empid 
            AND MONTH(created_at) = :selectedMonth 
            AND YEAR(created_at) = :selectedYear 
            ORDER BY created_at DESC"; // Ensure latest records appear first

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':empid', $empid);
    $stmt->bindValue(':selectedMonth', $queryMonth);
    $stmt->bindValue(':selectedYear', $queryYear);
    $stmt->execute();

    // Get available payslip years for the dropdown
    $yearSql = "SELECT DISTINCT YEAR(created_at) as year FROM payslip WHERE empid = :empid ORDER BY year DESC";
    $yearStmt = $conn->prepare($yearSql);
    $yearStmt->bindValue(':empid', $empid);
    $yearStmt->execute();
    $years = $yearStmt->fetchAll(PDO::FETCH_COLUMN);

    // If no years found, add current year
    if (empty($years)) {
        $years = [date('Y')];
    }

    // Convert selected month number to month name
    $monthName = date('F', strtotime($selectedYear . '-' . $selectedMonth . '-01')); // e.g., "September"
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
        <!-- Start datatable css -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
        <!-- others css -->
        <link rel="stylesheet" href="assets/css/typography.css">
        <link rel="stylesheet" href="assets/css/default-css.css">
        <link rel="stylesheet" href="assets/css/styles.css">
        <link rel="stylesheet" href="assets/css/responsive.css">
        <!-- modernizr css -->
        <script src="assets/js/vendor/modernizr-2.8.3.min.js"></script>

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
                                <li class="active">
                                    <a href="userdashboard.php" aria-expanded="true"><i class="ti-user"></i><span>Dashboard
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="my-profile.php" aria-expanded="true"><i class="ti-user"></i><span>My Profile
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="attendance.php" aria-expanded="true"><i class="ti-write"></i><span>Attendance
                                            Register
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="document.php" aria-expanded="true"><i class="ti-files"></i><span>Document Vault
                                        </span></a>
                                </li>

                                <li class="active">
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
                                <h4 class="page-title pull-left">Payslip Details</h4>
                            </div>
                        </div>
                        <div class="col-sm-6 clearfix">
                            <?php include '../user/includes/employee-profile-section.php' ?>
                        </div>
                    </div>
                </div>
                <!-- page title area end -->


                <!-- Payslip display -->
                <div class="col-12 mt-5">
                    <div class="card">
                        <div class="card-body">
                            <h4>Payslip for Employee ID: <?php echo htmlspecialchars($empid); ?></h4>
                            <div class="payslip-details">
                                <?php
                                if ($stmt->rowCount() > 0) {
                                    $payslips = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Employee Name</th>
                                                    <th>Employee ID</th>
                                                    <th>Pay Period</th>
                                                    <th>Date Generated</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($payslips as $payslip): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($payslip['empname']); ?></td>
                                                        <td><?php echo htmlspecialchars($payslip['empid']); ?></td>
                                                        <td><?php echo htmlspecialchars($payslip['payperiod']); ?></td>
                                                        <td><?php echo date('d M Y', strtotime($payslip['created_at'])); ?></td> <!-- Formatted Date -->
                                                        <td>
                                                            <a href="view-payslip.php?empid=<?php echo urlencode($payslip['empid']); ?>&payperiod=<?php echo urlencode($payslip['payperiod']); ?>"
                                                                class="btn btn-primary btn-sm" target="_blank">
                                                                View Payslip
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>

                                            </tbody>
                                        </table>
                                    </div>
                                <?php } else { ?>
                                    <div class="alert alert-warning">
                                        No payslip found for <?php echo $monthName . " " . $selectedYear; ?>
                                    </div>
                                <?php } ?>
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

<?php } ?>