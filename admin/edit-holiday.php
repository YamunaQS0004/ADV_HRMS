<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_POST['update'])) {
        $holid = intval($_GET['holid']);
        $name = $_POST['name'];
        $from = $_POST['from'];
        $to = $_POST['to'];
        $location = $_POST['location'];
        $description = $_POST['description'];
        $rest_holiday = $_POST['rest_holiday'];
        $sql = "UPDATE tblholiday set Name=:name, FromDate=:from, ToDate=:to, Location=:location, Description=:description, RestrictedHoliday=:rest_holiday where id=:holid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':from', $from, PDO::PARAM_STR);
        $query->bindParam(':to', $to, PDO::PARAM_STR);
        $query->bindParam(':location', $location, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->bindParam(':rest_holiday', $rest_holiday, PDO::PARAM_STR);
        $query->bindParam(':holid', $holid, PDO::PARAM_STR);
        $query->execute();

        $msg = "Holiday updated successfully";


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
                        $page = 'manage-holiday';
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
                                <h4 class="page-title pull-left">Edit Holiday Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="manage-holiday.php">Manage Holiday</a></li>
                                    <li><span>Edit</span></li>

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
                                        <form method="POST">

                                            <div class="card-body">
                                                <p class="text-muted font-14 mb-4">Please fill up the form in order to edit
                                                    holiday</p>

                                                <?php
                                                $holid = intval($_GET['holid']);
                                                $sql = "SELECT * from tblholiday where id=:holid";
                                                $query = $dbh->prepare($sql);
                                                $query->bindParam(':holid', $holid, PDO::PARAM_STR);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;
                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) { ?>


                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Name</label>
                                                            <input class="form-control" name="name" type="text" required
                                                                value="<?php echo htmlentities($result->Name); ?>"
                                                                id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-date-input" class="col-form-label">From</label>
                                                            <input class="form-control" name="from" type="date" autocomplete="off"
                                                                value="<?php echo htmlentities($result->FromDate); ?>" required
                                                                id="fromdate">
                                                        </div>


                                                        <div class="form-group">
                                                            <label for="example-date-input" class="col-form-label">To</label>
                                                            <input class="form-control" name="to" type="date" autocomplete="off"
                                                                value="<?php echo htmlentities($result->ToDate); ?>" required
                                                                id="todate">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Location</label>
                                                            <select class="custom-select" name="location" autocomplete="off">
                                                                <option value="<?php echo htmlentities($result->Location); ?>">
                                                                    <?php echo htmlentities($result->Location); ?>
                                                                </option>
                                                                <option value="QSPL">QSPL</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Description</label>
                                                            <input class="form-control" name="description" type="text"
                                                                autocomplete="off"
                                                                value="<?php echo htmlentities($result->Description); ?>" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Restricted
                                                                Holiday</label>
                                                            <select class="custom-select" name="rest_holiday" autocomplete="off">
                                                                <option
                                                                    value="<?php echo htmlentities($result->RestrictedHoliday); ?>">
                                                                    <?php echo htmlentities($result->RestrictedHoliday); ?>
                                                                </option>
                                                                <option value="True">True</option>
                                                                <option value="False">False</option>
                                                            </select>
                                                        </div>

                                                    <?php }
                                                } ?>


                                                <button class="btn btn-primary" name="update" id="update" type="submit"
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
    </body>

    </html>

<?php } ?>