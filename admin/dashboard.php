<?php
session_start();
error_reporting(0);
include "../admin/includes/dbconn.php";
if (strlen($_SESSION["alogin"]) == 0) {
    header("location:index.php");
} else {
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
        <link rel="stylesheet" href="../admin/assets/css/dashboard_card.css">
        <link rel="stylesheet" href="../admin/assets/css/responsive.css">
        <!-- modernizr css -->
        <script src="../admin/assets/js/vendor/modernizr-2.8.3.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <style>
    .hover-effect {
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .hover-effect:hover {
        color: blue;
    }
</style>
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
            <?php include "../admin/includes/logo.php"; ?>
            </div>
                <div class="main-menu">
                    <div class="menu-inner">
                        <?php
                        $page = "dashboard";
                        include "../admin/includes/admin-sidebar.php";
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
                                <?php include "../../admin/includes/admin-notification.php"; ?>
                            </ul>
                            <!-- notification ends -->
                        </div>
                    </div>
                </div>
                <!-- header area end -->
                <!-- page title area start -->
                <div class="page-title-area">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <div class="breadcrumbs-area clearfix">
                                <h4 class="page-title pull-left">Dashboard</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="dashboard.php">Home</a></li>
                                    <li><span>Admin's Dashboard</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 clearfix">
                            <div class="user-profile pull-right" style="display: flex; align-items: center; gap: 10px;">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar"
                                    style="width: 40px; height: 40px; border-radius: 50%;">
                                <a href="organization_setup.php" class="btn btn-primary" style="background-color: #8914fe;border-color: #8914fe;">Log Out</a>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- page title area end -->
                <div class="main-content-inner">
                    <!-- sales report area start -->
                    <div class="sales-report-area mt-5 mb-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="single-report mb-xs-30 custom-bg" data-toggle="modal" data-target="#leaveTypeModal">
                                    <div class="s-report-title d-flex justify-content-between">
                                        <h4 class="header-title mb-0 center">Available Leave Types <i class="fa fa-briefcase"></i></h4>
                                    </div>
                                    <div class="d-flex justify-content-between pb-2">
                                        <h1><?php include "counters/leavetype-counter.php"; ?></h1>
                                        <span>Leave Types</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bootstrap Modal -->
                            <div class="modal fade" id="leaveTypeModal" tabindex="-1" role="dialog" aria-labelledby="leaveTypeModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="leaveTypeModalLabel">Leave Types</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <?php include "counters/fetch_leave_types.php"; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="single-report mb-xs-30 custom-bg1">
                                    <div class="s-report-title d-flex justify-content-between">
                                        <h4 class="header-title mb-0">Registered Employees <i class="fa fa-users"></i></h4>

                                    </div>
                                    <div class="d-flex justify-content-between pb-2">
                                        <h1><?php include "counters/emp-counter.php"; ?></h1>
                                        <span>Active Employees</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="single-report custom-bg2">
                                    <div class="s-report-title d-flex justify-content-between">
                                        <h4 class="header-title mb-0">Available Departments <i class="fa fa-th-large"></i></h4>
                                    </div>
                                    <canvas id="departmentCount" width="300" height="150" style="display:block;"></canvas>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row d-flex align-items-stretch">
                        <div class="col-md-4 d-flex">
                                <!-- Announcements card starts -->
                                <div class="custom-card w-100" style="height: 300px; overflow: hidden;">
                                    <?php include "counters/emp-data.php"; ?>
                                    <h2 class="card-title hover-effect" id="openAnnouncementModal">Announcements</h2>
                                    <?php if (!empty($announcements)) { ?>
                                        <div id="announcementCarousel" class="carousel slide" data-bs-ride="carousel" >
                                            <div class="carousel-inner" >
                                                <?php $first = true; ?>
                                                <?php foreach ($announcements as $announcement) {
                                                    $content = htmlentities($announcement->content);
                                                    $shortContent = strlen($content) > 50 ? substr($content, 0, 50) . '...' : $content;
                                                ?>
                                                    <div class="carousel-item <?php echo $first ? 'active' : ''; ?>" >
                                                        <h6><?php echo htmlentities($announcement->title); ?></h6>
                                                        <p class="small text-muted">
                                                            <?php echo date('d M, Y', strtotime($announcement->created_at)); ?>
                                                        </p>
                                                        <p>
                                                            <?php echo nl2br($shortContent); ?>
                                                            <?php if (strlen($content) > 50) { ?>
                                                                <a href="#" class="readsMore"
                                                                    data-title="<?php echo htmlentities($announcement->title); ?>"
                                                                    data-content="<?php echo nl2br($content); ?>">
                                                                    Read More
                                                                </a>
                                                            <?php } ?>
                                                        </p>
                                                    </div>
                                                    <?php $first = false; ?>
                                                <?php } ?>
                                            </div>
                                            <a class="carousel-control-prev" href="#announcementCarousel" role="button"
                                                data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            </a>
                                            <a class="carousel-control-next" href="#announcementCarousel" role="button"
                                                data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            </a>
                                        </div>
                                    <?php } else { ?>
                                        <img src="../admin/assets/images/icon/Announcement.webp" alt="No Announcements"
                                            style="width: 100px; height: 100px; opacity: 1;">
                                        <p>No Announcements.</p>
                                    <?php } ?>
                                </div>
                                <!-- Announcements card ends -->
                            </div>

                             <!-- Read More Modal -->
                             <div class="modal fade" id="announcementModal" tabindex="-1"
                                aria-labelledby="announcementModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="announcementModalTitle"></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p id="announcementModalContent"></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary close-button"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Birthday card starts -->
                            <div class="col-md-4 d-flex">
                                <div class="custom-card w-100">
                                    <?php include "counters/emp-data.php"; ?>
                                    <h2 class="card-title">Today's Birthday</h2>
                                    <?php if (!empty($birthdays)) { ?>
                                        <?php foreach ($birthdays as $person) { ?>
                                            <div class="d-flex align-items-center w-100">
                                                <div class="user-info w-100 text-start">
                                                    <h5 class="mb-0">
                                                        <?php echo htmlentities(
                                                            $person->FirstName . " " . $person->LastName
                                                        ) . " (" . htmlentities($person->Department) . ")"; ?>
                                                    </h5>
                                                    <p class="text-success fw-bold m-0">&#x1F389; Happy Birthday! &#x1F382;</p>
                                                </div>
                                            </div>
                                            <?php } ?>
                                    <?php } else { ?>
                                        <img src="../admin/assets/images/icon/no_birthday.webp" alt="No Birthdays"
                                            style="width: 100px; height: 100px; opacity: 1;">
                                        <p style="color: gray;">No birthdays today!</p>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- Birthday card ends -->
                            <!-- Work anniversary card starts -->
                            <div class="col-md-4 d-flex">
                                <div class="custom-card w-100">
                                    <h4 class="card-title">Work Anniversaries</h4>
                                    <?php include "counters/emp-data.php"; ?>
                                    <?php if (!empty($workAnniversaries)) { ?>
                                        <?php foreach ($workAnniversaries as $work_year) {

                                            $dojYear = date("Y", strtotime($work_year->Doj));
                                            $currentYear = date("Y");
                                            $yearsCompleted = $currentYear - $dojYear;
                                        ?>
                                            <div class="user-info w-100 text-start">
                                                    <h5 class="mb-0">
                                                        <?php echo htmlentities(
                                                            $work_year->FirstName .
                                                                " " .
                                                                $work_year->LastName
                                                        ) .
                                                            " (" .
                                                            htmlentities($work_year->Department) .
                                                            ")"; ?>
                                                    </h5>
                                                    <p style="color: green; font-weight: bold;">
                                                        <?php if ($yearsCompleted == 0): ?>
                                                            &#x1F389 Welcome! Wishing you great success!
                                                        <?php else: ?>
                                                            Congratulations on completing <?php echo $yearsCompleted; ?> year<?php echo ($yearsCompleted > 1) ? "s" : ""; ?>! All the best &#x1F389
                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                        <?php
                                        } ?>
                                    <?php } else { ?>
                                        <img src="../admin/assets/images/icon/work_anniversary.webp" alt="No work anniversaries"
                                            style="width: 100px; height: 100px; opacity: 1;">
                                        <p style="color: gray;">No work anniversaries today!</p>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- Work anniversary card ends -->
                        </div>
                        <br>
                        <div class="row d-flex align-items-stretch">
                            <!-- Leave Card starts -->
                            <div class="col-md-4 d-flex">
                                <div class="custom-card w-100">
                                    <h4 class="header-title">Leave Applications Overview</h4>
                                    <canvas id="leaveChart" style="max-width: 200px; max-height: 200px;"></canvas>
                                </div>
                            </div>
                            <!-- Leave Card ends -->
                            <!-- Upcoming holiday card starts -->
                            <div class="col-md-4 d-flex">
                                <div class="custom-card w-100">
                                    <h4 class="card-title">Upcoming Holidays</h4>
                                    <?php include "counters/upcoming-holidays.php"; ?>

                                    <?php if (!empty($upcomingHolidays)) { ?>
                                        <div id="holidayCarousel" class="carousel slide" data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                <?php $first = true; ?>
                                                <?php foreach ($upcomingHolidays as $holiday) { ?>
                                                    <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
                                                        <div class="text-center p-3">
                                                            <h6><?php echo htmlentities($holiday->Name); ?></h6>
                                                            <p class="text-muted">
                                                                <?php
                                                                $fromDate = date('d M, Y', strtotime($holiday->FromDate));
                                                                $toDate = date('d M, Y', strtotime($holiday->ToDate));

                                                                if ($holiday->FromDate == $holiday->ToDate) {
                                                                    echo $fromDate; // Display only one date
                                                                } else {
                                                                    echo $fromDate . " - " . $toDate; // Display range if multi-day
                                                                }
                                                                ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <?php $first = false; ?>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <p>No upcoming holidays this month.</p>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- Upcoming holiday card ends -->
                            <!-- on leave/WFH -->
                            <div class="col-md-4 d-flex">
                                <div class="custom-card w-100">
                                    <h4 class="card-title">On Leave Today/WFH</h4>
                                    <?php include "counters/emp-data.php"; ?>

                                    <?php if (!empty($employeesOnLeave)) { ?>
                                        <div id="onLeaveCarousel" class="carousel slide" data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                <?php $first = true; ?>
                                                <?php foreach ($employeesOnLeave as $employee_leave) { ?>
                                                    <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
                                                        <div class="text-center p-3">
                                                            <h6>
                                                                <?= htmlspecialchars($employee_leave->FirstName . ' ' . $employee_leave->LastName); ?>
                                                                (<?= htmlspecialchars($employee_leave->Department); ?>)
                                                            </h6>
                                                            <p class="text-muted">
                                                                <?= htmlspecialchars($employee_leave->LeaveType); ?><br>
                                                                <?php
                                                                $fromDate = date('d M, Y', strtotime($employee_leave->FromDate));
                                                                $toDate = date('d M, Y', strtotime($employee_leave->ToDate));

                                                                echo ($employee_leave->FromDate == $employee_leave->ToDate)
                                                                    ? $fromDate
                                                                    : "$fromDate - $toDate";
                                                                ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <?php $first = false; ?>
                                                <?php } ?>
                                            </div>
                                            <a class="carousel-control-prev" href="#onLeaveCarousel" role="button"
                                                data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            </a>
                                            <a class="carousel-control-next" href="#onLeaveCarousel" role="button"
                                                data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            </a>
                                        </div>
                                    <?php } else { ?>
                                        <img src="../admin/assets/images/icon/working.webp" alt="No Birthdays"
                                            style="width: 100px; height: 100px; opacity: 1;">
                                        <p>Everyone is working today.</p>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- On Leave card ends -->
                        </div>

                    </div>





                </div>
                <!-- row area start -->
                <div class="row">

                    <!-- trading history area start -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-center">
                                    <!-- <h4 class="header-title">Employee Leave History</h4> -->
                                    <div class="trd-history-tabs">
                                        <ul class="nav" role="tablist">
                                            <li>
                                                <a class="active" data-toggle="tab" href="dashboard.php" role="tab">Recent
                                                    List</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <select class="custome-select border-0 pr-3">
                                        <option selected>Last 24 Hours</option>
                                    </select>
                                </div>
                                <!-- <h4 class="header-title"></h4> -->
                                <div class="single-table">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered table-striped progress-table text-center">
                                            <thead class="text-uppercase">
                                                <tr>
                                                    <td>S.N</td>
                                                    <td>Employee ID</td>
                                                    <td width="120">Full Name</td>
                                                    <td>Leave Type</td>
                                                    <td>Applied On</td>
                                                    <td>Current Status</td>
                                                    <td></td>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $sql = "SELECT tblleaves.id as lid, tblemployees.FirstName, tblemployees.LastName, 
                tblemployees.EmpId, tblemployees.id, tblleaves.LeaveType, tblleaves.PostingDate, 
                tblleaves.AdminStatus, tblleaves.TLStatus 
                FROM tblleaves 
                JOIN tblemployees ON tblleaves.empid = tblemployees.id 
                ORDER BY lid DESC LIMIT 7";

                                                $query = $dbh->prepare($sql);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;

                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) { ?>

                                                        <tr>
                                                            <td><b><?php echo htmlentities($cnt); ?></b></td>
                                                            <td><?php echo htmlentities($result->EmpId); ?></td>
                                                            <td>
                                                                <a href="update-employee.php?empid=<?php echo htmlentities($result->id); ?>" target="_blank">
                                                                    <?php echo htmlentities($result->FirstName . " " . $result->LastName); ?>
                                                                </a>
                                                            </td>
                                                            <td><?php echo htmlentities($result->LeaveType); ?></td>
                                                            <td><?php echo htmlentities($result->PostingDate); ?></td>
                                                            <td>
                                                                <?php
                                                                $adminStatus = $result->AdminStatus;
                                                                $tlStatus = $result->TLStatus;

                                                                if ($adminStatus == 1) { ?>
                                                                    <span style="color: green">Approved <i class="fa fa-check-square-o"></i></span>
                                                                <?php } elseif ($adminStatus == 2) { ?>
                                                                    <span style="color: red">Declined <i class="fa fa-times"></i></span>
                                                                    <?php } elseif ($adminStatus == 0) {
                                                                    // If TL has not given action, show TL status as well
                                                                    if ($tlStatus == 0) { ?>
                                                                        <span style="color: blue">TL and Admin Status Pending <i class="fa fa-spinner"></i></span>
                                                                    <?php } else { ?>
                                                                        <span style="color: blue">Admin Status Pending <i class="fa fa-spinner"></i></span>
                                                                <?php }
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <a href="employeeLeave-details.php?leaveid=<?php echo htmlentities($result->lid); ?>" class="btn btn-secondary btn-sm">
                                                                    View Details
                                                                </a>
                                                            </td>
                                                        </tr>
                                                <?php $cnt++;
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- trading history area end -->
                </div>
                <!-- row area end -->

            </div>
            <!-- row area start-->
        </div>

        <!-- footer area end-->
        </div>
        <!-- main content area end -->



        </div>

         <!-- Add Announcement Modal -->
         <div class="modal fade" id="addannouncementModal" tabindex="-1" aria-labelledby="addannouncementModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addannouncementModalLabel">Add Announcement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="announcementForm">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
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
        <script src="assets/js/line-chart.js"></script>
        <!-- all pie chart -->
        <script src="assets/js/pie-chart.js"></script>

        <!-- others plugins -->
        <script src="../admin/assets/js/plugins.js"></script>
        <script src="../admin/assets/js/scripts.js"></script>
        <script>
            // Fetch leave data dynamically from PHP
            let pendingCount = <?php include "counters/pendingapp-counter.php"; ?>;
            let declinedCount = <?php include "counters/declineapp-counter.php"; ?>;
            let approvedCount = <?php include "counters/approvedapp-counter.php"; ?>;
            // Get the canvas context
            let leaveCount = document.getElementById('leaveChart').getContext('2d');

            // Create a single Doughnut Chart
            new Chart(leaveCount, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Declined', 'Approved'],
                    datasets: [{
                        data: [pendingCount, declinedCount, approvedCount],
                        backgroundColor: ['#ffc107', '#dc3545', '#28a745'], // Yellow, Red, Green
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: false, // Keep size fixed
                    cutout: '60%', // Adjust inner circle
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        </script>
           <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            document.getElementById('openAnnouncementModal').addEventListener('click', function() {
                var myModal = new bootstrap.Modal(document.getElementById('addannouncementModal'));
                myModal.show();
            });

            document.getElementById('announcementForm').addEventListener('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(this);

                fetch('save_announcement.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Announcement added successfully!',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Something went wrong, please try again.'
                            });
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        </script>
        <script>
           document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener("click", function (event) {
        // Check if "Read More" is clicked
        if (event.target.classList.contains("readsMore")) {
            event.preventDefault(); // Prevent default anchor behavior
            event.stopPropagation(); // Stop event bubbling

            let title = event.target.getAttribute("data-title");
            let content = event.target.getAttribute("data-content");

            document.getElementById("announcementModalTitle").innerText = title;
            document.getElementById("announcementModalContent").innerHTML = content;

            let modalElement = document.getElementById("announcementModal");
            let modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    });


                // Ensure the close button inside the modal works
                document.querySelector("#announcementModal .btn-close").addEventListener("click", function() {
                    if (window.currentModal) {
                        window.currentModal.hide();
                    }
                });

                // Close modal when clicking outside
                document.querySelector("#announcementModal .close-button").addEventListener("click", function(event) {
                    // if (!event.target.closest(".modal-content")) { // Clicked outside modal-content
                    if (window.currentModal) {
                        window.currentModal.hide();
                    }
                    //}
                });
            });
        </script>


        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            fetch('counters/dept-counter.php')
                .then(response => response.json())
                .then(data => {
                    console.log("Fetched Data:", data); // Debugging: Log JSON data

                    if (data.length === 0) {
                        console.error("No department data available!");
                        return;
                    }

                    let labels = data.map(dept => dept.Department);
                    let values = data.map(dept => dept.EmployeeCount);

                    let backgroundColors = [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', 
    '#FF9F40', '#8A2BE2', '#8A2BE6', '#8A2BE1', '#D32F2F', 
    '#388E3C', '#F57C00', '#7B1FA2', '#1976D2', '#C2185B'
                    ];

                    let ctx = document.getElementById('departmentCount').getContext('2d');
                    new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: labels,
                            datasets: [{
                                data: values,
                                backgroundColor: backgroundColors,
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: false,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'right',
                                    labels: {
                                        boxWidth: 15,
                                        padding: 5,
                                        font: {
                                            size: 12
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(tooltipItem) {
                                            return [
                                                labels[tooltipItem.dataIndex],
                                                `${values[tooltipItem.dataIndex]} employees`
                                            ];
                                        }
                                    }
                                }
                            },
                            layout: {
                                padding: {
                                    right: 0
                                }
                            }
                        }
                    });
                })
                .catch(error => console.error('Error fetching data:', error));
        </script>
    </body>

    </html>

<?php
} ?>