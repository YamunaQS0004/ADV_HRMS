<?php
// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
//print_r(__DIR__);exit();
require __DIR__ . '/../phpmailer/src/Exception.php';
require __DIR__ . '/../phpmailer/src/PHPMailer.php';
require __DIR__ . '/../phpmailer/src/SMTP.php';


session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    $isread = 1;
    $did = intval($_GET['leaveid']);
    date_default_timezone_set('Asia/Kolkata');
    $admremarkdate = date('Y-m-d G:i:s', strtotime("now"));

    $sql = "UPDATE tblleaves SET IsRead = :isread WHERE id = :did";
    $query = $dbh->prepare($sql);
    $query->bindParam(':isread', $isread, PDO::PARAM_STR);
    $query->bindParam(':did', $did, PDO::PARAM_STR);
    $query->execute();

    // Fetch Employee Email and Leave Details
    $sql = "SELECT tblemployees.EmailId, tblemployees.FirstName, tblemployees.LastName, tblleaves.LeaveType, tblleaves.FromDate, tblleaves.ToDate 
            FROM tblleaves 
            JOIN tblemployees ON tblleaves.empid = tblemployees.id 
            WHERE tblleaves.id = :did";
    $query = $dbh->prepare($sql);
    $query->bindParam(':did', $did, PDO::PARAM_INT);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    $employeeEmail = $result['EmailId'];
    $employeeName = $result['FirstName'] . ' ' . $result['LastName'];
    $leavetype = $result['LeaveType'];
    $fromdate = $result['FromDate'];
    $todate = $result['ToDate'];

    // Determine Approval or Decline
    if (isset($_POST['approve_tl']) || isset($_POST['approve_admin']) || isset($_POST['decline_tl']) || isset($_POST['decline_admin'])) {
        $status = (isset($_POST['approve_tl']) || isset($_POST['approve_admin'])) ? 1 : 2; // 1 = Approved, 2 = Declined
        $statusMessage = ($status == 1) ? "Approved" : "Declined";

        // Fetch description from form
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';

        if (isset($_POST['approve_tl']) || isset($_POST['decline_tl'])) {
            $sql = "UPDATE tblleaves SET TLStatus = :status, TLRemark = :description, TLRemarkDate = :admremarkdate WHERE id = :did";
        } else {
            $sql = "UPDATE tblleaves SET AdminStatus = :status, AdminRemark = :description, AdminRemarkDate = :admremarkdate WHERE id = :did";
        }

        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status, PDO::PARAM_INT);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->bindParam(':admremarkdate', $admremarkdate, PDO::PARAM_STR);
        $query->bindParam(':did', $did, PDO::PARAM_INT);
        $query->execute();

        $msg = "Leave $statusMessage successfully.";

        // Send Email Notification using PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'qsplofficial@gmail.com';
            $mail->Password   = 'rfdo ptqc jdtc qtrs'; // Use App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('qsplofficial@gmail.com', 'HR Leave System');
            $mail->addAddress($employeeEmail);

            $mail->isHTML(true);
            $mail->Subject = "Leave Request Update - $statusMessage";
            $mail->Body    = "
                <p>Dear $employeeName,</p>
                <p>Your leave request has been <strong>$statusMessage</strong>.</p>
                <p><strong>Leave Details:</strong></p>
                <ul>
                    <li><strong>Leave Type:</strong> $leavetype</li>
                    <li><strong>Duration:</strong> " . date("jS F Y", strtotime($fromdate)) . " - " . date("jS F Y", strtotime($todate)) . "</li>
                    <li><strong>Remarks:</strong> $description</li>
                </ul>
                <p>If you have any queries, please contact HR.</p>
                <p>Best Regards,<br>HR Department<br>Qineos Software Private Limited</p>";

            $mail->send();
        } catch (Exception $e) {
            $msg = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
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
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- others css -->
    <link rel="stylesheet" href="../admin/assets/css/typography.css">
    <link rel="stylesheet" href="../admin/assets/css/default-css.css">
    <link rel="stylesheet" href="../admin/assets/css/styles.css">
    <link rel="stylesheet" href="../admin/assets/css/responsive.css">
    <style>
        /* Modal Styles */
        .modal-content {
            border-radius: 8px;
            /* Rounded corners for the modal */
            overflow: hidden;
            /* Prevent overflow of content */
        }

        /* Modal Header Styles */
        .modal-header {
            background-color: #007bff;
            /* Blue background for the header */
            color: white;
            /* White text color */
            padding: 15px;
            /* Padding inside the header */
            border-bottom: 2px solid #0056b3;
            /* Darker border for separation */
        }

        /* Modal Title Styles */
        .modal-title {
            font-size: 1.5rem;
            /* Larger title font size */
            font-weight: bold;
            /* Bold title */
        }

        /* Close Button Styles */
        .close {
            color: white;
            /* White color for close button */
            font-size: 1.5rem;
            /* Font size for close button */
        }

        /* Form Styles */
        form {
            padding: 20px;
            /* Padding inside the form */
        }

        /* Form Group Styles */
        .form-group {
            margin-bottom: 15px;
            /* Space between form elements */
        }

        /* Label Styles */
        label {
            font-weight: bold;
            /* Make labels bold */
            margin-bottom: 5px;
            /* Space below the label */
            display: block;
            /* Ensure labels are block elements */
        }

        /* Textarea Styles */
        textarea.form-control {
            width: 100%;
            /* Full width */
            padding: 10px;
            /* Padding inside textarea */
            border: 1px solid #ccc;
            /* Border color */
            border-radius: 4px;
            /* Rounded corners */
            resize: vertical;
            /* Allow vertical resizing only */
        }

        /* Select Styles */
        select.form-control {
            width: 100%;
            /* Full width */
            padding: 10px;
            /* Padding inside select */
            border: 1px solid #ccc;
            /* Border color */
            border-radius: 4px;
            /* Rounded corners */
        }

        .btn {
            display: inline-block;
            /* Ensure buttons are visible */
            padding: 10px 15px;
            /* Padding inside buttons */
            margin: 5px;
            /* Space around buttons */
            font-size: 16px;
            /* Button text size */
            border: none;
            /* Remove default border */
            border-radius: 4px;
            /* Rounded corners */
            cursor: pointer;
            /* Pointer cursor on hover */
            transition: background-color 0.3s ease;
            /* Smooth background change */
            visibility: visible;
            /* Ensure visibility */
        }

        /* Ensure all buttons are visible */
        .btn-success {
            background-color: #28a745;
            /* Green background for success */
            color: white;
            /* White text color */
        }

        .btn-success:hover {
            background-color: #218838;
            /* Darker green on hover */
        }

        .btt {
            display: inline-block;
            /* Ensure buttons are visible */
            padding: 10px 15px;
            /* Padding inside buttons */
            margin: 5px;
            /* Space around buttons */
            font-size: 16px;
            /* Button text size */
            border: none;
            /* Remove default border */
            border-radius: 4px;
            /* Rounded corners */
            cursor: pointer;
            /* Pointer cursor on hover */
            transition: background-color 0.3s ease;
            /* Smooth background change */
            visibility: visible;
            /* Ensure visibility */
        }

        /* Ensure all buttons are visible */
        .btt-success {
            background-color: red;
            /* Green background for success */
            color: white;
            /* White text color */
        }

        .btt-success:hover {
            background-color: red;
            /* Darker green on hover */
        }

        /* Modal Footer Styles */
        .modal-footer {
            display: flex;
            /* Flexbox layout for buttons */
            flex-wrap: wrap;
            /* Allow buttons to wrap on small screens */
            justify-content: flex-start;
            /* Align buttons to the left */
            gap: 10px;
            /* Space between buttons */
        }

        /* Responsive Styles */
        @media (max-width: 600px) {
            .modal-content {
                width: 90%;
                /* Make modal full width on smaller screens */
                margin: auto;
                /* Center modal */
            }

            .btn {
                width: 80%;
                /* Full width buttons on smaller screens */
                margin-bottom: 8px;
                /* Space between buttons */
            }
        }
    </style>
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
                    <?php $page = "manage-leave";
                    include '../admin/includes/admin-sidebar.php'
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
                            <h4 class="page-title pull-left">Leave Details</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="dashboard.php">Home</a></li>
                                <li><span>Leave Details</span></li>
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

                        <!-- Striped table start -->
                        <div class="col-lg-12 mt-5">
                            <?php if ($error) { ?><div class="alert alert-danger alert-dismissible fade show"><strong>Info: </strong><?php echo htmlentities($error); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>

                                </div><?php } else if ($msg) { ?><div class="alert alert-success alert-dismissible fade show"><strong>Info: </strong><?php echo htmlentities($msg); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div><?php } ?>
                            <div class="card">
                                <div class="card-body">

                                    <div class="single-table">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover text-center">

                                                <tbody>

                                                    <?php
                                                    $lid = intval($_GET['leaveid']);
                                                    $sql = "SELECT tblleaves.id as lid,tblemployees.FirstName,tblemployees.LastName,tblemployees.EmpId,tblemployees.id,tblemployees.Gender,tblemployees.Phonenumber,tblemployees.EmailId,tblleaves.LeaveType,tblleaves.ToDate,tblleaves.FromDate,tblleaves.Description,tblleaves.PostingDate,tblleaves.TLStatus,tblleaves.TLRemark,tblleaves.TLRemarkDate,tblleaves.AdminStatus,tblleaves.AdminRemark,tblleaves.AdminRemarkDate from tblleaves join tblemployees on tblleaves.empid=tblemployees.id where tblleaves.id=:lid";
                                                    $query = $dbh->prepare($sql);
                                                    $query->bindParam(':lid', $lid, PDO::PARAM_STR);
                                                    $query->execute();
                                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                    $cnt = 1;
                                                    if ($query->rowCount() > 0) {
                                                        foreach ($results as $result) {
                                                    ?>

                                                            <tr>

                                                                <td><b>Employee ID:</b></td>
                                                                <td colspan="1"><?php echo htmlentities($result->EmpId); ?></td>
                                                                <td> <b>Employee Name:</b></td>
                                                                <td colspan="1"><a href="update-employee.php?empid=<?php echo htmlentities($result->id); ?>" target="_blank">
                                                                        <?php echo htmlentities($result->FirstName . " " . $result->LastName); ?></a></td>

                                                                <td><b>Gender :</b></td>
                                                                <td colspan="1"><?php echo htmlentities($result->Gender); ?></td>
                                                            </tr>

                                                            <tr>
                                                                <td><b>Employee Email:</b></td>
                                                                <td colspan="1"><?php echo htmlentities($result->EmailId); ?></td>
                                                                <td><b>Employee Contact:</b></td>
                                                                <td colspan="1"><?php echo htmlentities($result->Phonenumber); ?></td>

                                                                <td><b>Leave Type:</b></td>
                                                                <td colspan="1"><?php echo htmlentities($result->LeaveType); ?></td>

                                                            </tr>

                                                            <tr>

                                                                <td><b>Leave From:</b></td>
                                                                <td colspan="1"><?php echo htmlentities($result->FromDate); ?></td>
                                                                <td><b>Leave Upto:</b></td>
                                                                <td colspan="3"><?php echo htmlentities($result->ToDate); ?></td>

                                                            </tr>



                                                            <tr>
                                                                <td><b>Leave Applied:</b></td>
                                                                <td><?php echo htmlentities($result->PostingDate); ?></td>

                                                                <td><b>Team Leader Status:</b></td>
                                                                <td><?php $stat = $result->TLStatus;
                                                                    if ($stat == 1) {
                                                                    ?>
                                                                        <span style="color: green">Approved</span>
                                                                    <?php }
                                                                    if ($stat == 2) { ?>
                                                                        <span style="color: red">Declined</span>
                                                                    <?php }
                                                                    if ($stat == 0) { ?>
                                                                        <span style="color: blue">Pending</span>
                                                                    <?php } ?>
                                                                </td>

                                                                <td><b>Admin Status:</b></td>
                                                                <td><?php $stats = $result->AdminStatus;
                                                                    if ($stats == 1) {
                                                                    ?>
                                                                        <span style="color: green">Approved</span>
                                                                    <?php }
                                                                    if ($stats == 2) { ?>
                                                                        <span style="color: red">Declined</span>
                                                                    <?php }
                                                                    if ($stats == 0) { ?>
                                                                        <span style="color: blue">Pending</span>
                                                                    <?php } ?>
                                                                </td>


                                                            </tr>

                                                            <tr>
                                                                <td><b>Leave Conditions: </b></td>
                                                                <td colspan="5"><?php echo htmlentities($result->Description); ?></td>

                                                            </tr>

                                                            <tr>
                                                                <td><b>Team Leader Remark: </b></td>
                                                                <td colspan="12"><?php
                                                                                    if ($result->TLRemark == "") {
                                                                                        echo "Waiting for Action";
                                                                                    } else {
                                                                                        echo htmlentities($result->TLRemark);
                                                                                    }
                                                                                    ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Admin Remark: </b></td>
                                                                <td colspan="12"><?php
                                                                                    if ($result->AdminRemark == "") {
                                                                                        echo "Waiting for Action";
                                                                                    } else {
                                                                                        echo htmlentities($result->AdminRemark);
                                                                                    }
                                                                                    ?></td>
                                                            </tr>

                                                            <tr>
                                                                <td><b>Team Leader Action On: </b></td>
                                                                <td><?php
                                                                    if ($result->TLRemarkDate == "") {
                                                                        echo "NA";
                                                                    } else {
                                                                        echo htmlentities($result->TLRemarkDate);
                                                                    }
                                                                    ?></td>
                                                                <td><b>Admin Action On: </b></td>
                                                                <td colspan="3"><?php
                                                                                if ($result->AdminRemarkDate == "") {
                                                                                    echo "NA";
                                                                                } else {
                                                                                    echo htmlentities($result->AdminRemarkDate);
                                                                                }
                                                                                ?></td>
                                                            </tr>


                                                            <?php
                                                            if ($stats == 0) {

                                                            ?>
                                                                <tr>
                                                                    <td colspan="12">
                                                                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal">SET ACTION</button>

                                                                        <!-- Modal -->
                                                                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                            <div class="modal-dialog" role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title" id="exampleModalLabel">SET ACTION</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>

                                                                                    <form method="post" action="">
                                                                                        <div class="form-group">
                                                                                            <label for="description">Admin Remark</label>
                                                                                            <textarea class="form-control" name="description" id="description" rows="2" required></textarea>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="status">Status</label>
                                                                                            <select class="form-control" name="status" id="status">
                                                                                                <option value="">Select Status</option>
                                                                                                <option value="1">Approve</option>
                                                                                                <option value="2">Decline</option>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="submit" name="approve_tl" class="btn btn-success">Approve as TL</button>
                                                                                            <button type="submit" name="approve_admin" class="btn btn-success">Approve as Admin</button>
                                                                                            <button type="submit" name="decline_tl" class="btn btn-danger">Decline as TL</button>
                                                                                            <button type="submit" name="decline_admin" class="btn btn-danger">Decline as Admin</button>
                                                                                        </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                            </form>
                                                            </tr>
                                                    <?php $cnt++;
                                                        }
                                                    } ?>
                                                </tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Striped table end -->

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
</body>

</html>