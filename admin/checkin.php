<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_GET['del'])) {
        $id = $_GET['del'];
        $sql = "DELETE from tblattendance WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_STR);
        $query->execute();
        $msg = "Record has been deleted successfully";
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
                                <h4 class="page-title pull-left">Check-In Updates</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="dashboard.php">Home</a></li>
                                    <li><span>Attendance Updates</span></li>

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
                                        <center><a href="add-attendance.php" class="btn btn-sm btn-info">Add Attendance</a></center><br>
                                        <table id="dataTable3" class="table table-hover table-striped text-center">
                                            <thead class="text-capitalize">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Employe ID</th>
                                                    <th>Employee Name</th>
                                                    <th>Department</th>
                                                    <th>Check-In</th>
                                                    <th>Check-Out</th>
                                                    <th>Location</th>
                                                    <!-- <th>Date</th> -->
                                                    <th>Status</th>
                                                    <th>Leave Type</th>
                                                    <th></th>

                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php
                                                //$sql = "SELECT empid,EmpName,Department,DateOn,Status,LeaveType,id from tblattendance";
                                                $sql = "
                                                SELECT 
                                                    a.id, 
                                                    e.EmpId AS empid, 
                                                    e.FirstName, 
                                                    e.LastName, 
                                                    e.Department, 
                                                    COALESCE(STR_TO_DATE(a.checkin_time, '%d-%m-%Y %H:%i:%s'), STR_TO_DATE(l.ToDate, '%Y-%m-%d')) AS DateOn, 
                                                    a.location, 
                                                    a.checkin_time,
                                                    a.checkout_time,
                                                    CASE 
                                                        WHEN a.empid IS NOT NULL THEN 'Present'
                                                        WHEN l.LeaveType = 'WFH' THEN 'Present'
                                                        WHEN l.empid IS NOT NULL THEN 'Absent'
                                                        ELSE 'Absent'
                                                    END AS Status,
                                                    COALESCE(l.LeaveType, 'N/A') AS LeaveType   
                                                FROM tblemployees e
                                                LEFT JOIN tblleaves l 
                                                    ON e.id = l.empid 
                                                    AND CURDATE() BETWEEN STR_TO_DATE(l.FromDate, '%Y-%m-%d') AND STR_TO_DATE(l.ToDate, '%Y-%m-%d')
                                                LEFT JOIN (
                                                    SELECT t1.*
                                                    FROM tblattendance t1
                                                    INNER JOIN (
                                                        SELECT empid, MAX(STR_TO_DATE(checkin_time, '%d-%m-%Y %H:%i:%s')) AS latest_checkin
                                                        FROM tblattendance
                                                        WHERE DATE(STR_TO_DATE(checkin_time, '%d-%m-%Y %H:%i:%s')) = CURDATE()
                                                        GROUP BY empid
                                                    ) t2 
                                                    ON t1.empid = t2.empid 
                                                    AND STR_TO_DATE(t1.checkin_time, '%d-%m-%Y %H:%i:%s') = t2.latest_checkin
                                                ) a 
                                                ON e.EmpId = a.empid
                                                WHERE e.Status = 1
                                                ORDER BY e.FirstName
                                                ";
                                                

                                                $query = $dbh->prepare($sql);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                //print_r($results);exit();
                                                $cnt = 1;
                                                if ($query->rowCount() > 0) {

                                                    foreach ($results as $result) {               ?>
                                                        <tr>
                                                            <td> <?php echo htmlentities($cnt); ?></td>

                                                            <td><?php echo htmlentities($result->empid); ?></td>

                                                            <!-- <td><?php //echo htmlentities($result->FirstName);
                                                                        ?></td> -->
                                                            <td><?php echo htmlentities($result->FirstName . ' ' . $result->LastName); ?></td>

                                                            <td><?php echo htmlentities($result->Department); ?></td>
                                                            <td><?php echo htmlentities($result->checkin_time); ?></td>
                                                            <td><?php echo htmlentities($result->checkout_time); ?></td>
                                                            <td><?php echo htmlentities($result->location); ?></td>

                                                            <!-- <td><?php //echo htmlentities($result->DateOn);
                                                                        ?></td> -->

                                                            <td style=" <?php
                                                                        if ($result->Status == 'Present') echo 'color: green;';
                                                                        elseif ($result->Status == 'Absent') echo 'color: red;';
                                                                        elseif ($result->Status == 'Holiday') echo 'color: yellow;'; ?>">
                                                                <?php echo htmlentities($result->Status); ?></td>

                                                            <td><?php echo htmlentities($result->LeaveType);?></td>
                                                            <td>
                                                                <a href="update-attendance.php?attid=<?php echo htmlentities($result->id); ?>"><i class="fa fa-edit" style="color:green"></i></a>&nbsp;&nbsp;
                                                                <a href="checkin.php?del=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Are you sure you want to delete the Record?');"> <i class="fa fa-trash" style="color:red"></i></a>
                                                            </td>


                                                            <!-- <td><a href="update-employee.php?empid=<?php echo htmlentities($result->id); ?>"><i class="fa fa-edit" style="color:green"></i></a>
                                        <?php if ($result->Status == 1) { ?>
                                        <a href="employees.php?inid=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Are you sure you want to inactive this employee?');"" > <i class="fa fa-check" style="color:green" title="Active"></i>
                                        <?php } else { ?>

                                            <a href="employees.php?id=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Are you sure you want to active this employee?');""> <i class="fa fa-times-circle" style="color:red" title="Inactive"></i>
                                            <?php } ?> </td> -->
                                                        </tr>
                                                <?php $cnt++;
                                                    }
                                                } ?>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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