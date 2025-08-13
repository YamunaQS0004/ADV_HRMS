<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    $clid = intval($_GET['clid']);

    if (isset($_POST['update'])) {
        $empid = $_POST['empid'];
        $empname = $_POST['empname'];
        $month = $_POST['month'];
        $cf = $_POST['cf'];
        $cl = $_POST['cl'];
        $el = $_POST['el'];
        $pl = $_POST['pl'];
        $compoff = $_POST['compoff'];
        $total_cep = $_POST['total_cep'];
        $totalleave = $_POST['totalleave'];
        $takenleave = $_POST['takenleave'];
        $takenleavetype = $_POST['takenleavetype'];
        $lop = $_POST['lop'];
        $balanceleave = $_POST['balanceleave'];
        $totalpresent = $_POST['totalpresent'];

        $sql = "UPDATE tblcepleaves set empid=:empid, EmpName=:empname, Month=:month, CarryForward=:cf, CL=:cl, EL=:el, PL=:pl, CompOff=:compoff, Total_CEP=:total_cep, TotalLeave=:totalleave, TakenLeave=:takenleave,takenleavetype=:takenleavetype, LOP=:lop, BalanceLeave=:balanceleave, TotalPresent=:totalpresent where id=:clid";

        $query = $dbh->prepare($sql);
        $query->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query->bindParam(':empname', $empname, PDO::PARAM_STR);
        $query->bindParam(':month', $month, PDO::PARAM_STR);
        $query->bindParam(':cf', $cf, PDO::PARAM_STR);
        $query->bindParam(':cl', $cl, PDO::PARAM_STR);
        $query->bindParam(':el', $el, PDO::PARAM_STR);
        $query->bindParam(':pl', $pl, PDO::PARAM_STR);
        $query->bindParam(':compoff', $compoff, PDO::PARAM_STR);
        $query->bindParam(':total_cep', $total_cep, PDO::PARAM_STR);
        $query->bindParam(':totalleave', $totalleave, PDO::PARAM_STR);
        $query->bindParam(':takenleave', $takenleave, PDO::PARAM_STR);
        $query->bindParam(':takenleavetype', $takenleavetype, PDO::PARAM_STR);
        $query->bindParam(':lop', $lop, PDO::PARAM_STR);
        $query->bindParam(':balanceleave', $balanceleave, PDO::PARAM_STR);
        $query->bindParam(':totalpresent', $totalpresent, PDO::PARAM_STR);
        $query->bindParam(':clid', $clid, PDO::PARAM_STR);
        $query->execute();

        $msg = "Attendance Record updated successfully";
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
                                <h4 class="page-title pull-left">Edit Attendance Record Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="attendance.php">Manage Attendance Record</a></li>
                                    <li><span>Edit</span></li>

                                </ul>
                            </div>
                        </div>

                        <div class="col-sm-6 clearfix">
                            <div class="user-profile pull-right">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar">
                                <h4 class="user-name dropdown-toggle" data-toggle="dropdown">ADMIN <i
                                        class="fa fa-angle-down"></i></h4>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="admin_login.php">Log Out</a>
                                </div>
                            </div>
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
                                                $clid = intval($_GET['clid']);
                                                $sql = "SELECT * from tblcepleaves where id=:clid";
                                                $query = $dbh->prepare($sql);
                                                $query->bindParam(':clid', $clid, PDO::PARAM_STR);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;
                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) { ?>


                                                        <div class="form-group">
                                                            <label class="col-form-label">Month</label>
                                                            <select class="custom-select" name="month" autocomplete="off">
                                                                <option value="<?php echo htmlentities($result->Month); ?>">
                                                                    <?php echo htmlentities($result->Month); ?>
                                                                </option>
                                                                <option value="January">January</option>
                                                                <option value="February">February</option>
                                                                <option value="March">March</option>
                                                                <option value="April">April</option>
                                                                <option value="May">May</option>
                                                                <option value="June">June</option>
                                                                <option value="July">July</option>
                                                                <option value="August">August</option>
                                                                <option value="September">September</option>
                                                                <option value="October">October</option>
                                                                <option value="November">November</option>
                                                                <option value="December">December</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Employee
                                                                Id</label>
                                                            <input class="form-control" name="empid" type="text" autocomplete="off"
                                                                required id="empid"
                                                                value="<?php echo htmlentities($result->empid); ?>">

                                                        </div>


                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Employee
                                                                Name</label>
                                                            <input class="form-control" name="empname" type="text"
                                                                autocomplete="off" required id="empname"
                                                                value="<?php echo htmlentities($result->EmpName); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">C/F</label>
                                                            <input class="form-control" name="cf" type="number" autocomplete="off"
                                                                required id="cf" oninput="calculateTotalLeave()"
                                                                value="<?php echo htmlentities($result->CarryForward); ?>">

                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">CL</label>
                                                            <input class="form-control" type="text" name="cl" id="cl" value="1"
                                                                oninput="calculateTotal()" required
                                                                value="<?php echo htmlentities($result->CL); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">EL</label>
                                                            <input class="form-control" type="text" name="el" id="el"
                                                                oninput="calculateTotal()"
                                                                value="<?php echo htmlentities($result->EL); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">PL</label>
                                                            <input class="form-control" type="text" name="pl" id="pl"
                                                                oninput="calculateTotal()"
                                                                value="<?php echo htmlentities($result->PL); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Comp Off</label>
                                                            <input class="form-control" type="text" name="compoff" id="compoff"
                                                                oninput="calculateTotal()"
                                                                value="<?php echo htmlentities($result->CompOff); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Total(CL+EL+PL+C/Off)</label>
                                                            <input class="form-control" type="text" name="total_cep" id="total_cep"
                                                                oninput="calculateTotalLeave()" readonly
                                                                value="<?php echo htmlentities($result->Total_CEP); ?>">
                                                        </div>


                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Total
                                                                Leave</label>
                                                            <input class="form-control" type="text" name="totalleave"
                                                                id="totalleave" readonly oninput="calculateBalanceLeave()"
                                                                value="<?php echo htmlentities($result->TotalLeave); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Taken
                                                                Leave</label>
                                                            <input class="form-control" type="text" name="takenleave"
                                                                id="takenleave" oninput="calculateBalanceLeave()"
                                                                value="<?php echo htmlentities($result->TakenLeave); ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Taken
                                                                Leave Type</label>
                                                            <input class="form-control" type="text" name="takenleavetype"
                                                                id="takenleavetype">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">LOP</label>
                                                            <input class="form-control" type="text" name="lop" id="lop"
                                                                oninput="calculateBalanceLeave()"
                                                                value="<?php echo htmlentities($result->LOP); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Balance
                                                                Leave</label>
                                                            <input class="form-control" type="text" name="balanceleave"
                                                                id="balanceleave" required
                                                                value="<?php echo htmlentities($result->BalanceLeave); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Total
                                                                Present</label>
                                                            <input class="form-control" type="text" name="totalpresent"
                                                                id="totalpresent"
                                                                value="<?php echo htmlentities($result->TotalPresent); ?>">
                                                        </div>

                                                <?php }
                                                } ?>


                                                <button class="btn btn-primary" name="update" id="update" type="submit"
                                                    onclick="return valid();">MAKE CHANGES</button>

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

        <script>
            function calculateTotal() {
                // Get values from input fields
                var cl = parseFloat(document.getElementById('cl').value) || 0;
                var el = parseFloat(document.getElementById('el').value) || 0;
                var pl = parseFloat(document.getElementById('pl').value) || 0;
                var compoff = parseFloat(document.getElementById('compoff').value) || 0;


                // Calculate the total CL+EL+PL
                var total = cl + el + pl + compoff;

                // Set the total to the 'total_cep' input field
                document.getElementById('total_cep').value = total;

                // Recalculate total leave whenever CL+EL+PL total changes
                calculateTotalLeave();
            }

            function calculateTotalLeave() {
                // Get values from input fields
                var cf = parseFloat(document.getElementById('cf').value) || 0;
                var total_cep = parseFloat(document.getElementById('total_cep').value) || 0;

                // Calculate the total leave (C/F + Total CL+EL+PL)
                var total_leave = cf + total_cep;

                // Set the total to the 'totalleave' input field
                document.getElementById('totalleave').value = total_leave;

                // Recalculate balance leave whenever total leave changes
                calculateBalanceLeave();
            }

            function calculateBalanceLeave() {
                // Get values from input fields
                var total_leave = parseFloat(document.getElementById('totalleave').value) || 0;
                var taken_leave = parseFloat(document.getElementById('takenleave').value) || 0;
                var lop = parseFloat(document.getElementById('lop').value) || 0;


                // Calculate the balance leave (Total Leave - Taken Leave)
                var balance_leave = total_leave - (taken_leave + lop);

                // Set the balance to the 'balanceleave' input field
                document.getElementById('balanceleave').value = balance_leave;
            }
        </script>
    </body>

    </html>

<?php } ?>