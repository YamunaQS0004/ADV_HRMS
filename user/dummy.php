<?php
session_start();
error_reporting(0);
include('../user/includes/dbconn.php');

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
//print_r(__DIR__);exit();
require __DIR__ . '/../phpmailer/src/Exception.php';
require __DIR__ . '/../phpmailer/src/PHPMailer.php';
require __DIR__ . '/../phpmailer/src/SMTP.php';

if (strlen($_SESSION['emplogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_POST['apply'])) {
        $empid = $_SESSION['eid'];
        $leavetype = $_POST['leavetype'];
        $fromdate = $_POST['fromdate'];
        $todate = $_POST['todate'];
        $description = $_POST['description'];
        $status = 0;
        $isread = 0;

        if ($fromdate > $todate) {
            $error = "End Date should be after the Start Date.";
        } else {
            // Fetch employee details including department and name
            $stmt = $dbh->prepare("SELECT FirstName, Department FROM tblemployees WHERE id = :empid");
            $stmt->bindParam(':empid', $empid, PDO::PARAM_INT);
            $stmt->execute();
            $empData = $stmt->fetch(PDO::FETCH_ASSOC);
            $employeeName = $empData['FirstName'];
            $departmentID = $empData['Department'];

            // Fetch Admin Email
            $stmtAdmin = $dbh->prepare("SELECT email FROM admin WHERE id = 0"); // Assuming Admin ID is always 1
            $stmtAdmin->execute();
            $adminEmail = $stmtAdmin->fetchColumn();

            // Fetch Team Leader Email based on department and is_teamleader = 1
            $stmtTL = $dbh->prepare("SELECT EmailId FROM tblemployees WHERE is_teamleader = '1' AND Department = :dept LIMIT 1");
            $stmtTL->bindParam(':dept', $departmentID, PDO::PARAM_STR);
            $stmtTL->execute();
            $teamLeaderEmail = $stmtTL->fetchColumn();

            $leaveDays = (strtotime($todate) - strtotime($fromdate)) / (60 * 60 * 24) + 1; // Calculate leave days

            $sql = "INSERT INTO tblleaves (LeaveType, FromDate, ToDate, Description, TLStatus, IsRead, empid, LeaveDays) 
                    VALUES (:leavetype, :fromdate, :todate, :description, :status, :isread, :empid, :leavedays)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':leavetype', $leavetype, PDO::PARAM_STR);
            $query->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
            $query->bindParam(':todate', $todate, PDO::PARAM_STR);
            $query->bindParam(':description', $description, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_INT);
            $query->bindParam(':isread', $isread, PDO::PARAM_INT);
            $query->bindParam(':empid', $empid, PDO::PARAM_INT);
            $query->bindParam(':leavedays', $leaveDays, PDO::PARAM_INT);
            $query->execute();
            
            $lastInsertId = $dbh->lastInsertId();

            if ($lastInsertId) {
                $msg = "Your leave application has been successfully submitted.";

                // Send email notification to Admin and Team Leader
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'qsplofficial@gmail.com'; // Your Gmail
                    $mail->Password   = 'rfdo ptqc jdtc qtrs'; // Use App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    $mail->setFrom('qsplofficial@gmail.com', 'HR Leave System');

                    // Add both Admin and Team Leader Emails if available
                    if ($adminEmail) {
                        $mail->addAddress($adminEmail);
                    }
                    if ($teamLeaderEmail) {
                        $mail->addAddress($teamLeaderEmail);
                    }

                    $mail->isHTML(true);
                    $mail->Subject = "Leave Application Notification - Employee: $employeeName";
                    $mail->Body    = "
                        <p>Dear Manager,</p>
                        <p>I hope this mail finds you well.</p>
                        <p>Please be informed that <strong>$employeeName</strong>, an employee under your supervision, has submitted a leave request. Below are the details of the application:</p>
                        <ul>
                            <li><strong>Employee Name:</strong> $employeeName</li>
                            <li><strong>Leave Type:</strong> $leavetype</li>
                            <li><strong>Leave Duration:</strong> " . date("jS F Y", strtotime($fromdate)) . " – " . date("jS F Y", strtotime($todate)) . "</li>
                            <li><strong>Reason for Leave:</strong> $description</li>
                        </ul>
                        <p>Kindly review the request and take the necessary action at your earliest convenience. Should you require any further information, please do not hesitate to reach out.</p>
                        <p>Thank you for your time and consideration.</p>
                        <p><strong>Best Regards,</strong><br>
                        HR Department<br>
                        [Qineos Software Private Limited]</p>";

                    $mail->send();
                } catch (Exception $e) {
                    $error = "Leave applied, but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                $error = "Error processing request. Try again later.";
            }
        }
    }
}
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
                        <a href="leave.php"> <img src="assets/images/icon/logo.png" alt="HRMS Logo"></a>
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
                                    <a href="manage-document.php" aria-expanded="true"><i
                                            class="ti-files"></i><span>Document Vault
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

                                <li class="active">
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
                                <h4 class="page-title pull-left">Apply For Leave Days</h4>
                                <ul class="breadcrumbs pull-left">

                                    <li><span>Leave Form</span></li>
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
                        <div class="col-lg-6 col-ml-12">
                            <div class="row">
                                <!-- Textual inputs start -->
                                <div class="col-12 mt-5">
                                    <?php if (!empty($error)) { ?>
                                        <div class="alert alert-danger alert-dismissible fade show">
                                            <strong>Info:</strong> <?php echo htmlentities($error); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php } elseif (!empty($msg)) { ?>
                                        <div class="alert alert-success alert-dismissible fade show">
                                            <strong>Info:</strong> <?php echo htmlentities($msg); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php } ?>


                                    <div class="card">
                                        <form name="addemp" method="POST">

                                            <div class="card-body">
                                                <h4 class="header-title">Employee Leave Form</h4>
                                                <p class="text-muted font-14 mb-4">Please fill up the form below.</p>

                                                <div class="form-group">
                                                    <label for="example-date-input" class="col-form-label">Starting
                                                        Date</label>
                                                    <input class="form-control" type="date" data-inputmask="'alias': 'date'"
                                                        required id="start-date-input" name="fromdate" onchange="updateEndDate()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-date-input" class="col-form-label">End Date</label>
                                                    <input class="form-control" type="date" data-inputmask="'alias': 'date'"
                                                        required id="end-date-input" name="todate">
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-form-label">Your Leave Type</label>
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
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Describe Your
                                                        Conditions</label>
                                                    <textarea class="form-control" name="description" type="text"
                                                        name="description" length="400" id="example-text-input"
                                                        rows="5"></textarea>
                                                </div>
                                                <input type="hidden" name="team_leader_id" value="<?php echo $teamLeaderId; ?>"> <!-- Set the team leader ID -->

                                                <button class="btn btn-primary" name="apply" id="apply"
                                                    type="submit">SUBMIT</button>

                                            </div>
                                        </form>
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

        <!-- others plugins -->
        <script src="assets/js/plugins.js"></script>
        <script src="assets/js/scripts.js"></script>

        <!-- <script>
            document.addEventListener('DOMContentLoaded', function() {
                var today = new Date();
                var day = String(today.getDate()).padStart(2, '0');
                var month = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
                var year = today.getFullYear();

                // Format today's date as YYYY-MM-DD
                var formattedToday = year + '-' + month + '-' + day;

                // Set the min value of the starting date input to today's date
                var startingDateInput = document.getElementById('start-date-input');
                startingDateInput.value = formattedToday;
                startingDateInput.min = formattedToday;

                // Set the min value of the end date input to today's date
                var endDateInput = document.getElementById('end-date-input');
                endDateInput.value = formattedToday;
                endDateInput.min = formattedToday;
            });
        </script> -->

        <script>
            function updateEndDate() {
                // Get the value of the starting date
                const startDateInput = document.getElementById('start-date-input');
                const endDateInput = document.getElementById('end-date-input');

                const startDate = new Date(startDateInput.value);
                if (!isNaN(startDate.getTime())) { // Check if the date is valid
                    // Set the minimum end date to the selected starting date
                    endDateInput.setAttribute('min', startDate.toISOString().split('T')[0]);
                } else {
                    // If no start date is selected, remove the min attribute
                    endDateInput.removeAttribute('min');
                }
            }
        </script>
    </body>

    </html>
   