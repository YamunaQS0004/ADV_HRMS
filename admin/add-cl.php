<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_POST['add'])) {
        $empid = $_POST['empid'];
        $Department = $_POST['Department'];
        $doj = $_POST['doj'];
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


        $sql = "INSERT INTO tblcepleaves(empid,Department,doj,EmpName,Month,CarryForward,CL,EL,PL,CompOff,Total_CEP,TotalLeave,TakenLeave,takenleavetype,LOP,BalanceLeave,TotalPresent) VALUES(:empid,:Department,:doj,:empname,:month,:cf,:cl,:el,:pl,:compoff,:total_cep,:totalleave,:takenleave,:takenleavetype,:lop,:balanceleave,:totalpresent)";
        $query = $dbh->prepare($sql);

        $query->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query->bindParam(':Department', $Department, PDO::PARAM_STR);
        $query->bindParam(':doj', $Department, PDO::PARAM_STR);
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

        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
            $msg = "New attendance has been added Successfully";
        } else {
            $error = "ERROR";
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
                                <h4 class="page-title pull-left">Add Attendance Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="attendance.php">Manage Attendance</a></li>
                                    <li><span>Add</span></li>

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
                                        <form name="addemp" method="POST">

                                            <div class="card-body">
                                                <p class="text-muted font-14 mb-4">Please fill up the form in order to add
                                                    new attendance</p>


                                                <div class="form-group">
                                                    <label class="col-form-label">Month</label>
                                                    <select class="custom-select" name="month" autocomplete="off">
                                                        <option>Choose..</option>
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
                                                    <label for="example-text-input" class="col-form-label">Employee Id</label>
                                                    <select id="empid" class="custom-select" name="empid" autocomplete="off" onchange="fetchEmployeeDetails()">
                                                            <option value="">Click here to select any ...</option>
                                                            <?php
                                                            $sql = "SELECT EmpID, Department, Doj, FirstName, LastName FROM tblemployees WHERE Status = '1'";
                                                            $query = $dbh->prepare($sql);
                                                            $query->execute();
                                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                            if ($query->rowCount() > 0) {
                                                                foreach ($results as $result) { ?>
                                                                    <option value="<?php echo htmlentities($result->EmpID); ?>"
                                                                        data-department="<?php echo htmlentities($result->Department); ?>"
                                                                        data-firstname="<?php echo htmlentities($result->FirstName); ?>"
                                                                        data-lastname="<?php echo htmlentities($result->LastName); ?>"
                                                                        data-doj="<?php echo htmlentities($result->Doj); ?>">
                                                                        <?php echo htmlentities($result->EmpID); ?>
                                                                    </option>
                                                            <?php }
                                                            }
                                                            ?>
                                                        </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Employee Name</label>
                                                    <input class="form-control" name="empname" type="text" autocomplete="off" required id="empname" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Department</label>
                                                    <input class="form-control" name="Department" type="text" autocomplete="off" required id="Department" readonly>
                                                </div>
                                                <div class="form-group">
                                                        <label for="doj" class="col-form-label">Date of Joining</label>
                                                        <input type="date" name="doj" id="doj" class="form-control" readonly>
                                                    </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">C/F</label>
                                                    <input class="form-control" name="cf" type="number" autocomplete="off"
                                                        required id="cf" step="any" oninput="calculateTotalLeave()" required>
                                                </div>


                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">CL</label>
                                                    <input class="form-control" type="text" name="cl" id="cl" value="1"
                                                        oninput="calculateTotal()" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">EL</label>
                                                    <input class="form-control" type="text" name="el" id="el"
                                                        oninput="calculateTotal()" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">PL</label>
                                                    <input class="form-control" type="text" name="pl" id="pl"
                                                        oninput="calculateTotal()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Comp Off</label>
                                                    <input class="form-control" type="text" name="compoff" id="compoff"
                                                        oninput="calculateTotal()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input"
                                                        class="col-form-label">Total(CL+EL+PL+C/Off)</label>
                                                    <input class="form-control" type="text" name="total_cep" id="total_cep"
                                                        oninput="calculateTotalLeave()" readonly>
                                                </div>


                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Total
                                                        Leave</label>
                                                    <input class="form-control" type="text" name="totalleave"
                                                        id="totalleave" readonly oninput="calculateBalanceLeave()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Taken
                                                        Leave</label>
                                                    <input class="form-control" type="text" name="takenleave"
                                                        id="takenleave" oninput="calculateBalanceLeave()">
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
                                                        oninput="calculateBalanceLeave()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Balance
                                                        Leave</label>
                                                    <input class="form-control" type="text" name="balanceleave"
                                                        id="balanceleave" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">Total
                                                        Present</label>
                                                    <input class="form-control" type="text" name="totalpresent"
                                                        id="totalpresent">
                                                </div>


                                                <button class="btn btn-primary" name="add" id="add"
                                                    type="submit">PROCEED</button>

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
            function fetchEmployeeDetails() {
                var empSelect = document.getElementById("empid");
                var selectedOption = empSelect.options[empSelect.selectedIndex];
                var firstname = selectedOption.getAttribute("data-firstname");
                var lastname = selectedOption.getAttribute("data-lastname");
                var department = selectedOption.getAttribute("data-department");
                var doj = selectedOption.getAttribute("data-doj"); // Corrected attribute name
                var empid = selectedOption.value;

                // Set Employee Name, Department, and DOJ
                document.getElementById("empname").value = firstname + " " + lastname;
                document.getElementById("Department").value = department;
                document.getElementById("doj").value = doj;

                // Fetch CF value from last month's balance leave
                if (empid) {
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "fetch-cf.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xhr.onreadystatechange = function() {
                        if (this.readyState === 4 && this.status === 200) {
                            var response = JSON.parse(this.responseText);
                            if (response.success) {
                                document.getElementById("cf").value = response.cf;
                                document.getElementById("cf").dataset.original = response.cf;
                                calculateTotal(); // Recalculate totals after setting CF
                            } else {
                                document.getElementById("cf").value = "0";
                                document.getElementById("cf").dataset.original = "0";
                                calculateTotal();
                            }
                        }
                    };
                    xhr.send("empid=" + empid);
                }
            }


            function calculateTotal() {
                var doj = document.getElementById('doj').value; // Get DOJ value
                var clInput = document.getElementById('cl'); // CL input field
                var elInput = document.getElementById('el'); // EL input field
                var today = new Date();
                var joiningDate = new Date(doj);

                // Calculate the difference in months between DOJ and today
                var monthsDiff = (today.getFullYear() - joiningDate.getFullYear()) * 12 + (today.getMonth() - joiningDate.getMonth());

                // Set CL value
                if (today.getFullYear() === joiningDate.getFullYear() && today.getMonth() === joiningDate.getMonth()) {
                    clInput.value = 0; // If DOJ is in the current month, CL = 0
                } else {
                    clInput.value = 1; // Otherwise, CL = 1
                }

                // Set EL value only if 6+ months have passed
                if (monthsDiff < 6) {
                    elInput.value = 0; // No EL for employees with less than 6 months of service
                } else {
                    elInput.value = 1.5; // EL = 1.5 after 6 months
                }

                // Get values from input fields
                var cl = parseFloat(clInput.value) || 0;
                var el = parseFloat(elInput.value) || 0;
                var pl = parseFloat(document.getElementById('pl').value) || 0;
                var compoff = parseFloat(document.getElementById('compoff').value) || 0;

                // Calculate total CL + EL + PL + CompOff
                var total = cl + el + pl + compoff;

                // Set total to the 'total_cep' input field
                document.getElementById('total_cep').value = total;

                // Recalculate total leave whenever CL, EL, PL, or CompOff changes
                calculateTotalLeave();
            }

            // Ensure CL & EL update automatically when DOJ changes
            document.getElementById('doj').addEventListener('change', calculateTotal);


            function calculateTotalLeave() {
                try {
                    // Get input elements
                    var cfInput = document.getElementById('cf');
                    var totalCepInput = document.getElementById('total_cep');
                    var totalLeaveInput = document.getElementById('totalleave');

                    // Validate inputs exist
                    if (!cfInput || !totalCepInput || !totalLeaveInput) {
                        console.error('One or more input elements not found');
                        return;
                    }

                    // Safely parse input values
                    var cf = Number(cfInput.value) || 0;
                    var total_cep = Number(totalCepInput.value) || 0;

                    // Debug logging
                    console.log('C/F Value:', cf);
                    console.log('Total CEP:', total_cep);

                    // Calculate total leave with precise decimal handling
                    var total_leave = Number((cf + total_cep).toFixed(2));

                    // Set the total to the 'totalleave' input field
                    totalLeaveInput.value = total_leave;

                    // Debug logging of total leave
                    console.log('Total Leave:', total_leave);

                    // Recalculate balance leave whenever total leave changes
                    calculateBalanceLeave();
                } catch (error) {
                    console.error('Error in calculateTotalLeave():', error);
                }
            }

            // Optional: Add event listeners to ensure calculation on input change
            document.getElementById('cf').addEventListener('input', calculateTotalLeave);
            document.getElementById('total_cep').addEventListener('input', calculateTotalLeave);

            function calculateBalanceLeave() {
                // Get values from input fields
                var total_leave = parseFloat(document.getElementById('totalleave').value) || 0;
                var taken_leave = parseFloat(document.getElementById('takenleave').value) || 0;
                var lop = parseFloat(document.getElementById('lop').value) || 0;

                // Calculate the balance properly
                var balance_leave = total_leave - (taken_leave);

                // Ensure balance is not negative
                balance_leave = Math.max(balance_leave, 0);

                // Update the balance field
                document.getElementById('balanceleave').value = balance_leave;
            }

            // Initialize calculations on page load
            document.addEventListener("DOMContentLoaded", function() {
                // Set event listeners for all input fields
                document.getElementById('cl').addEventListener('input', calculateTotal);
                document.getElementById('el').addEventListener('input', calculateTotal);
                document.getElementById('pl').addEventListener('input', calculateTotal);
                document.getElementById('compoff').addEventListener('input', calculateTotal);
                document.getElementById('cf').addEventListener('input', calculateTotalLeave);
                document.getElementById('takenleave').addEventListener('input', calculateBalanceLeave);
                document.getElementById('lop').addEventListener('input', calculateBalanceLeave);
            });
        </script>

    </body>

    </html>

<?php } ?>