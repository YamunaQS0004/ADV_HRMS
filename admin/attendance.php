<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php'); // Include database connection

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php'); // Redirect to login if not logged in
} else {
    if (isset($_GET['del'])) {
        $id = intval($_GET['del']); // Ensure the ID is an integer (security measure)

        $sql = "DELETE FROM tblcepleaves WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);

        if ($query->execute()) {
            echo "<script>
                    alert('Record deleted successfully!');
                    window.location.href='attendance.php'; // Redirect to the main page
                  </script>";
        } else {
            echo "<script>alert('Failed to delete record!');</script>";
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
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
        <!-- Start datatable css -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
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
                                <h4 class="page-title pull-left">Attendance Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="dashboard.php">Home</a></li>
                                    <li><span>Attendance Register</span></li>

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
                        <!-- Dark table start -->
                        <div class="col-12 mt-5">

                            <div class="card">


                                <?php if ($error) { ?><div class="alert alert-danger alert-dismissible fade show"><strong>Info: </strong><?php echo htmlentities($error); ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>

                                    </div><?php } else if ($msg) { ?><div class="alert alert-success alert-dismissible fade show"><strong>Info: </strong><?php echo htmlentities($msg); ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div><?php } ?>



                                <div class="card-body">
                                    <div class="data-tables datatable-dark">
                                        <center><a href="add-cl.php" class="btn btn-sm btn-info">Add</a></center><br>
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
                                                    <th>C/Off</th>
                                                    <th>Total(CL+EL+PL+C/Off)</th>
                                                    <th>Total Leave</th>
                                                    <th>Taken Leave</th>
                                                    <th>Taken Leave Type</th>
                                                    <th>LOP</th>
                                                    <th>Balance Leave</th>
                                                    <th>Total Present</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Fetch records in ascending order
                                                $sql = "SELECT * FROM tblcepleaves ORDER BY id DESC"; // Change 'id' to 'Month' if needed
                                                $query = $dbh->prepare($sql);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;

                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) {
                                                ?>
                                                        <tr>
                                                            <td><?php echo htmlentities($cnt); ?></td>
                                                            <td><?php echo htmlentities($result->Month); ?></td>
                                                            <td><?php echo htmlentities($result->empid); ?></td>
                                                            <td><?php echo htmlentities($result->Department); ?></td>
                                                            <td><?php echo htmlentities($result->EmpName); ?></td>
                                                            <td><?php echo htmlentities($result->CarryForward); ?></td>
                                                            <td><?php echo htmlentities($result->CL); ?></td>
                                                            <td><?php echo htmlentities($result->EL); ?></td>
                                                            <td><?php echo htmlentities($result->PL); ?></td>
                                                            <td><?php echo htmlentities($result->CompOff); ?></td>
                                                            <td><?php echo htmlentities($result->Total_CEP); ?></td>
                                                            <td><?php echo htmlentities($result->TotalLeave); ?></td>
                                                            <td><?php echo htmlentities($result->TakenLeave); ?></td>
                                                            <td><?php echo htmlentities($result->takenleavetype); ?></td>
                                                            <td><?php echo htmlentities($result->LOP); ?></td>
                                                            <td><?php echo htmlentities($result->BalanceLeave); ?></td>
                                                            <td><?php echo htmlentities($result->TotalPresent); ?></td>
                                                            <td>
                                                                <a href="update-cl.php?clid=<?php echo htmlentities($result->id); ?>">
                                                                    <i class="fa fa-edit" style="color:green"></i>
                                                                </a>
                                                                <a href="attendance.php?del=<?php echo htmlentities($result->id); ?>"
                                                                    onclick="return confirm('Are you sure you want to delete this record?');">
                                                                    <i class="fa fa-trash" style="color:red; margin-left:10px;"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                <?php
                                                        $cnt++;
                                                    }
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
                    <!-- row area end -->

                </div>
                <!-- row area start-->
            </div>
            <!-- Counting form ends here -->

            <?php include '../admin/includes/footer.php' ?>
        </div>
        <!-- main content area end -->


        <!-- footer area end-->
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

        <!-- Start datatable js -->
        <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
        <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>

        <!-- others plugins -->
        <script src="../admin/assets/js/plugins.js"></script>
        <script src="../admin/assets/js/scripts.js"></script>
    </body>

    </html>

<?php } ?>