<?php
session_start();
error_reporting(E_ALL); // Show all errors for debugging
ini_set('display_errors', 1); // Display errors on the page

/// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if the session variable is set
if (!isset($_SESSION['emplogin']) || strlen($_SESSION['emplogin']) == 0) {
    header('location:../index.php');
    exit; // Make sure to exit after the redirect
} else {
    // Get the employee ID from the session
    $empid = $_SESSION['emplogin'];
    $stmt = null; // Initialize $stmt variable

    // Prepare and execute the SQL query to fetch attendance details
    try {
        $sql = "SELECT Month, empid,Department, EmpName, CarryForward AS C_F, CL, EL, PL,CompOff,
                       (CL + EL + PL+ CompOff) AS TotalLeaves,
                       TotalLeave, TakenLeave, LOP, BalanceLeave 
                FROM tblcepleaves 
                WHERE empid = :empid 
                ORDER BY Month DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':empid', $empid, PDO::PARAM_STR);
        $stmt->execute();
    } catch (PDOException $e) {
        $error = "Error fetching attendance records: " . $e->getMessage();
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
?>

    <!doctype html>
    <html class="no-js" lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>HRMS</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="shortcut icon" type="image/png" href="../assets/images/icon/favicon.ico">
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
                        <a href="leave.php"><img src="../user/assets/images/HRMS.png" alt="logo"></a>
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

                                <li class="active">
                                    <a href="attendance.php" aria-expanded="true"><i class="ti-write"></i><span>Attendance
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
                                <h4 class="page-title pull-left">My Attendance</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="attendance-register.php"> Attendance Updates</a></li>
                                    <li><span>Attendance Register</span></li>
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
                        <!-- Dark table start -->
                        <div class="col-12 mt-5">

                            <div class="card">



                                <div class="card-body">
                                    <div class="data-tables datatable-dark">
                                        <!-- <center><a href="add-cl.php" class="btn btn-sm btn-info">Add</a></center><br> -->
                                        <table id="dataTable3" class="table table-hover table-striped text-center">
                                            <thead class="text-capitalize">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Month</th>
                                                    <th>Employee ID</th>
                                                    <th>Department</th>
                                                    <th>Employee Name</th>
                                                    <th>C/F</th>
                                                    <th>CL</th>
                                                    <th>EL</th>
                                                    <th>PL</th>
                                                    <th>CompOff</th>
                                                    <th>Total (CL+EL+PL+CompOff)</th>
                                                    <th>Total Leave</th>
                                                    <th>Taken Leave</th>
                                                    <th>LOP</th>
                                                    <th>Balance Leave</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Check if any attendance records were found
                                                if ($stmt && $stmt->rowCount() > 0) {
                                                    $count = 1; // Initialize row count for numbering
                                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        echo "<tr>";
                                                        echo "<td>{$count}</td>";
                                                        echo "<td>{$row['Month']}</td>";
                                                        echo "<td>{$row['empid']}</td>";
                                                        echo "<td>{$row['Department']}</td>";
                                                        echo "<td>{$row['EmpName']}</td>";
                                                        echo "<td>{$row['C_F']}</td>";
                                                        echo "<td>{$row['CL']}</td>";
                                                        echo "<td>{$row['EL']}</td>";
                                                        echo "<td>{$row['PL']}</td>";
                                                        echo "<td>{$row['CompOff']}</td>";
                                                        echo "<td>{$row['TotalLeaves']}</td>";
                                                        echo "<td>{$row['TotalLeave']}</td>";
                                                        echo "<td>{$row['TakenLeave']}</td>";
                                                        echo "<td>{$row['LOP']}</td>";
                                                        echo "<td>{$row['BalanceLeave']}</td>";
                                                        echo "<td></td>"; // Example action button
                                                        echo "</tr>";
                                                        $count++; // Increment the count for each row
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='14'>No attendance records found for this employee.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Dark table end -->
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