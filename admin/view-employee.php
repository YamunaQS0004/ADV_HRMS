<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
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
        <link rel="stylesheet" href="../admin/assets/css/responsive.css">
        <style>
            /* .profile-img {
                    width: 180px;
                    height: auto;
                    border-radius: 50%;
                } */
            .profile-img {
                width: 100px;
                height: 100px;
                border-radius: 50%;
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
                        <?php
                        $page = 'employee';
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
                                <h4 class="page-title pull-left">Employee Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="employees.php">Employee</a></li>
                                    <li><span>View Employee Details</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-sm-6 clearfix">
                            <div class="user-profile pull-right" style="display: flex; align-items: center; gap: 10px;">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar"
                                    style="width: 40px; height: 40px; border-radius: 50%;">
                                <a href="index.php" class="btn btn-primary"
                                    style="background-color: #8914fe;border-color: #8914fe;">Log Out</a>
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




                                        <div class="row">
                                            <!-- Card 1: Personal Information -->
                                            <div class="col-md-6">
                                                <div class="card custom-card1">
                                                    <style>
                                                        .custom-card1 {
                                                            width: 500px;
                                                        }
                                                    </style>
                                                    <form name="addemp" method="POST">
                                                        <div class="card-body">

                                                            <?php
                                                            $eid = intval($_GET['empid']);
                                                            $sql = "SELECT * FROM tblemployees WHERE id = :eid";
                                                            $query = $dbh->prepare($sql);
                                                            $query->bindParam(':eid', $eid, PDO::PARAM_INT);
                                                            $query->execute();
                                                            $results = $query->fetchAll(PDO::FETCH_OBJ);

                                                            if ($query->rowCount() > 0) {
                                                                foreach ($results as $result) { ?>

                                                                    <h5 class="card-title">Personal Information</h5>

                                                                    <div class="form-group">
                                                                        <label for="example-text-input"
                                                                            class="col-form-label">Employee Profile</label>
                                                                        <?php
                                                                        $defaultImage = "/admin/assets/images/avatar-new.jpg";
                                                                        // Adjust this base URL according to your project structure
                                                                        $baseImagePath = "../User/"; // Base path to images directory
                                                                        $profileImagePath = htmlentities($result->ProfileImage);

                                                                        // Construct the full path to the image
                                                                        $fullImagePath = $baseImagePath . $profileImagePath;

                                                                        // Check if the image file exists
                                                                        if (file_exists($fullImagePath)) { ?>
                                                                            <img src="<?php echo $fullImagePath; ?>" alt="Profile Image"
                                                                                class="profile-img"
                                                                                onerror="this.onerror=null;this.src='<?php echo $defaultImage; ?>';">
                                                                            <?php
                                                                        } else {
                                                                            // If the image doesn't exist, show default
                                                                            echo '<img src="' . $defaultImage . '" alt="Default Profile Image" class="profile-img">';
                                                                        }
                                                                        ?>
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="example-text-input"
                                                                            class="col-form-label">Employee ID: &nbsp;
                                                                            <?php echo htmlentities($result->EmpId); ?> </label>
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="example-text-input"
                                                                            class="col-form-label">Employee Name: &nbsp;
                                                                            <?php echo htmlentities($result->FirstName . ' ' . $result->LastName); ?></label>
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label class="col-form-label">Marital Status:
                                                                            &nbsp;<?php echo htmlentities($result->marital_status); ?></label>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="col-form-label">Gender:
                                                                            &nbsp;<?php echo htmlentities($result->Gender); ?></label>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="example-date-input"
                                                                            class="col-form-label">D.O.B:
                                                                            &nbsp;<?php echo htmlentities($result->Dob); ?></label>
                                                                    </div>

                                                                    <?php
                                                                }
                                                            } else {
                                                                echo '<p>No employee found with this ID.</p>';
                                                            }
                                                            ?>

                                                        </div>
                                                    </form>



                                                </div>
                                            </div>

                                            <!-- Card 2: Contact & Address Information -->
                                            <div class="col-md-6">
                                                <div class="card custom-card2">
                                                    <style>
                                                        .custom-card2 {
                                                            width: 500px;
                                                            margin-left: 85%;
                                                        }

                                                        .form-group {
                                                            margin-bottom: 5px;
                                                        }

                                                        .card-title {
                                                            margin-bottom: 15px;
                                                        }
                                                    </style>
                                                    <form name="addemp" method="POST">
                                                        <div class="card-body">
                                                            <h5 class="card-title">Contact & Address Information</h5>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Contact
                                                                    Number:
                                                                    &nbsp;<?php echo htmlentities($result->Phonenumber); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-email-input"
                                                                    class="col-form-label">Email Id:
                                                                    &nbsp;<?php echo htmlentities($result->EmailId); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Address:
                                                                    &nbsp;<?php echo htmlentities($result->Address); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input" class="col-form-label">City:
                                                                    &nbsp;<?php echo htmlentities($result->City); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Country:
                                                                    &nbsp;<?php echo htmlentities($result->Country); ?></label>

                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Card 3: Employment & Bank Information -->
                                            <div class="col-md-6">
                                                <div class="card custom-card3">
                                                    <style>
                                                        .custom-card3 {
                                                            width: 500px;
                                                            margin-top: 30px;
                                                        }
                                                    </style>
                                                    <form name="addemp" method="POST">
                                                        <div class="card-body">
                                                            <h5 class="card-title">Employment & Bank Information</h5>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Employment:
                                                                    &nbsp;<?php echo htmlentities($result->Employment); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Department:
                                                                    &nbsp;<?php echo htmlentities($result->Department); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Adhaar
                                                                    Number:
                                                                    &nbsp;<?php echo htmlentities($result->Adhaar); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input" class="col-form-label">PAN
                                                                    Number:
                                                                    &nbsp;<?php echo htmlentities($result->PAN); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input" class="col-form-label">Bank
                                                                    Name:
                                                                    &nbsp;<?php echo htmlentities($result->Bankname); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input"
                                                                    class="col-form-label">Account
                                                                    Number:
                                                                    &nbsp;<?php echo htmlentities($result->AccountNumber); ?></label>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="example-text-input" class="col-form-label">IFSC
                                                                    Code:
                                                                    &nbsp;<?php echo htmlentities($result->IFSC); ?></label>

                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!--- salary details card starts-->
                                            <div class="col-md-6">
                                                <div class="card custom-card4">
                                                    <style>
                                                        .custom-card4 {
                                                            width: 500px;
                                                            margin-left: 85%;
                                                            margin-top: 30px;
                                                        }

                                                        .form-group {
                                                            margin-bottom: 5px;
                                                        }

                                                        .card-title {
                                                            margin-bottom: 15px;
                                                        }
                                                    </style>
                                                    <form name="addemp" method="POST">
                                                        <div class="card-body">
                                                            <?php $eid = intval($_GET['empid']);
                                                            $sql = "SELECT p.*
                                                            FROM payslip p
                                                            INNER JOIN tblemployees e ON p.empid = e.EmpId
                                                            WHERE e.id = :eid ORDER BY p.id DESC LIMIT 1";
                                                            $query = $dbh->prepare($sql);
                                                            $query->bindParam(':eid', $eid, PDO::PARAM_INT);
                                                            $query->execute();
                                                            $salary_results = $query->fetchAll(PDO::FETCH_OBJ);?>
                                                            <h5 class="card-title">Salary Details</h5>
                                                           <?php if ($query->rowCount() > 0) {
                                                                foreach ($salary_results as $salary) { ?>
                                                                    

                                                                    <div class="form-group">
                                                                        <label for="example-text-input"
                                                                            class="col-form-label">Annual CTC:
                                                                            &nbsp;<?php echo htmlentities($salary->annual_ctc); ?></label>

                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="example-text-input" class="col-form-label">Basic
                                                                            Salary:
                                                                            &nbsp;<?php echo htmlentities($salary->basicsalary); ?></label>

                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="example-text-input" class="col-form-label">
                                                                            Professional Tax:
                                                                            &nbsp;<?php echo htmlentities($salary->hra); ?></label>

                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="example-text-input" class="col-form-label">Fixed
                                                                            Allowance:
                                                                            &nbsp;<?php echo htmlentities($salary->fa); ?></label>

                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="example-text-input" class="col-form-label">Total
                                                                            Gross Earnings:
                                                                            &nbsp;<?php echo htmlentities($salary->gross); ?></label>

                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="example-text-input" class="col-form-label">Total
                                                                            Deductions:
                                                                            &nbsp;<?php echo htmlentities($salary->totaldeduction); ?></label>

                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="example-text-input" class="col-form-label">Total
                                                                            Net Payable:
                                                                            &nbsp;<?php echo htmlentities($salary->totalnet); ?></label>

                                                                    </div>
                                                                    <?php
                                                                }
                                                            } else {
                                                                echo '<p>No Data Found.</p>';
                                                            }
                                                            ?>

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- salary details card ends -->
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
    </body>

    </html>

<?php } ?>