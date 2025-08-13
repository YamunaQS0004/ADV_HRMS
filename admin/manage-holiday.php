<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_GET['del'])) {
        $id = $_GET['del'];
        $sql = "DELETE from tblholiday WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_STR);
        $query->execute();
        $msg = "The selected holiday detail has been deleted";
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
        <style>
            #monthFilter {
                width: 200px;
                /* Adjust the width */
                padding: 8px;
                font-size: 14px;
                border: 1px solid #555;
                border-radius: 5px;
                outline: none;
                background-color: #fff;
                transition: border-color 0.3s ease-in-out;
            }

            #monthFilter:focus {
                border-color: #8e44ad;
                /* Highlight border on focus */
                box-shadow: 0 0 5px rgba(142, 68, 173, 0.5);
            }

            .form-group {
                display: inline-block;
                /* Prevent full width */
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
                                <h4 class="page-title pull-left">Holiday Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="dashboard.php">Home</a></li>
                                    <li><span>Manage Holiday</span></li>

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
                        <!-- Data table start -->
                        <div class="col-12 mt-5">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Holiday Table</h4>

                                    <?php if ($error) { ?>
                                        <div class="alert alert-danger alert-dismissible fade show">
                                            <strong>Info:</strong> <?php echo htmlentities($error); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php } else if ($msg) { ?>
                                        <div class="alert alert-success alert-dismissible fade show">
                                            <strong>Info:</strong> <?php echo htmlentities($msg); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php } ?>

                                    <div class="form-group">
                                        <label for="monthFilter">Filter by Month:</label>
                                        <select id="monthFilter" class="form-control" onchange="filterHolidays()">
                                            <option value="">All Months</option>
                                            <option value="01">January</option>
                                            <option value="02">February</option>
                                            <option value="03">March</option>
                                            <option value="04">April</option>
                                            <option value="05">May</option>
                                            <option value="06">June</option>
                                            <option value="07">July</option>
                                            <option value="08">August</option>
                                            <option value="09">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>
                                    </div>
                                    <center><a href="add-holiday.php" class="btn btn-sm btn-info">Add Holiday</a></center>


                                    <div class="card-body">
                                        <div class="data-tables datatable-dark">
                                            <!-- <center><a href="add-holiday.php" class="btn btn-sm btn-info">Add Holiday</a></center> -->
                                            <table id="dataTable3" class="table table-striped table-hover text-center">
                                                <thead class="text-capitalize">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>From</th>
                                                        <th>To</th>
                                                        <th width="30">Locations</th>
                                                        <th width="80">Description</th>
                                                        <th width="50">Restricted Holiday</th>
                                                        <th></th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $sql = "SELECT * from tblholiday";
                                                    $query = $dbh->prepare($sql);
                                                    $query->execute();
                                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                    $cnt = 1;
                                                    if ($query->rowCount() > 0) {
                                                        foreach ($results as $result) { 
                                                            // Extract month from the FromDate field
                                                            $fromDateMonth = date('m', strtotime($result->FromDate));
                                                            ?>
                                                            <tr data-month="<?php echo $fromDateMonth; ?>">
                                                                <td><?php echo htmlentities($cnt); ?></td>
                                                                <td><?php echo htmlentities($result->Name); ?></td>
                                                                <td><?php echo htmlentities($result->FromDate); ?></td>
                                                                <td><?php echo htmlentities($result->ToDate); ?></td>
                                                                <td><?php echo htmlentities($result->Location); ?></td>
                                                                <td><?php echo htmlentities($result->Description); ?></td>
                                                                <td colspan="2"><?php echo htmlentities($result->RestrictedHoliday); ?></td>


                                                                <!-- <td><a href="manage-holiday.php?del=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Do you want to delete');"> <i class="fa fa-trash" style="color:red"></i></a></td> -->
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
                            <!-- Dark table end -->

                        </div>
                        <!-- row area end -->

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
        <script>
            function filterHolidays() {
                let selectedMonth = document.getElementById("monthFilter").value;
                let rows = document.querySelectorAll("#dataTable3 tbody tr");

                rows.forEach(row => {
                    let rowMonth = row.getAttribute("data-month");

                    if (selectedMonth === "" || rowMonth === selectedMonth) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            }
        </script>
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