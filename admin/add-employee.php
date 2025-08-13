<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_POST['add'])) {
        $empid = $_POST['empID'];
        $fname = $_POST['firstName'];
        $lname = $_POST['lastName'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);
        $gender = $_POST['gender'];
        $marital_status = $_POST['marital_status'];
        $dob = $_POST['dob'];
        $doj = $_POST['doj'];
        $employment = $_POST['employment'];
        $department = $_POST['department'];
        $deptcode = $_POST['deptcode'];
        $address = $_POST['address'];
        $permanentaddress = $_POST['permanentaddress'];
        $city = $_POST['city'];
        $country = $_POST['country'];
        $mobileno = $_POST['mobileno'];
        $istl = $_POST['istl'];
        $status = 1;

        $sql_check = "SELECT * FROM tblemployees WHERE EmpId=:empid";
        $query_check = $dbh->prepare($sql_check);
        $query_check->bindParam(':empid', $empid, PDO::PARAM_STR);
        $query_check->execute();
        $result = $query_check->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // If the department name or code exists, show an error message
            $error = "Employee Id already exists.";
        } else {

            $sql = "INSERT INTO tblemployees(EmpId,FirstName,LastName,EmailId,Password,Gender,marital_status,Dob,Doj,Employment,Department,DepartmentCode,Address,permanentaddress,City,Country,Phonenumber,is_teamleader,Status) VALUES(:empid,:fname,:lname,:email,:password,:gender,:marital_status,:dob,:doj,:employment,:department,:deptcode,:address,:permanentaddress,:city,:country,:mobileno,:istl,:status)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':empid', $empid, PDO::PARAM_STR);
            $query->bindParam(':fname', $fname, PDO::PARAM_STR);
            $query->bindParam(':lname', $lname, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':password', $password, PDO::PARAM_STR);
            $query->bindParam(':gender', $gender, PDO::PARAM_STR);
            $query->bindParam(':marital_status', $marital_status, PDO::PARAM_STR);
            $query->bindParam(':dob', $dob, PDO::PARAM_STR);
            $query->bindParam(':doj', $doj, PDO::PARAM_STR);
            $query->bindParam(':employment', $employment, PDO::PARAM_STR);
            $query->bindParam(':department', $department, PDO::PARAM_STR);
            $query->bindParam(':deptcode', $deptcode, PDO::PARAM_STR);
            $query->bindParam(':address', $address, PDO::PARAM_STR);
            $query->bindParam(':permanentaddress', $permanentaddress, PDO::PARAM_STR);
            $query->bindParam(':city', $city, PDO::PARAM_STR);
            $query->bindParam(':country', $country, PDO::PARAM_STR);
            $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
            $query->bindParam(':istl', $istl, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_STR);
            $query->execute();
            $lastInsertId = $dbh->lastInsertId();
            if ($lastInsertId) {
                $msg = "Record has been added Successfully";
            } else {
                $error = "ERROR";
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
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css"
            media="all" />
        <!-- others css -->
        <link rel="stylesheet" href="../admin/assets/css/typography.css">
        <link rel="stylesheet" href="../admin/assets/css/default-css.css">
        <link rel="stylesheet" href="../admin/assets/css/styles.css">
        <link rel="stylesheet" href="../admin/assets/css/responsive.css">
        <!-- modernizr css -->
        <script src="../admin/assets/js/vendor/modernizr-2.8.3.min.js"></script>

        <!-- Custom form script -->
        <script type="text/javascript">
            function valid() {
                if (document.addemp.password.value != document.addemp.confirmpassword.value) {
                    alert("New Password and Confirm Password Field do not match  !!");
                    document.addemp.confirmpassword.focus();
                    return false;
                }
                return true;
            }
        </script>

        <script>
            function checkAvailabilityEmpid() {
                $("#loaderIcon").show();
                jQuery.ajax({
                    url: "check_availability.php",
                    data: 'empID=' + $("#empID").val(),
                    type: "POST",
                    success: function (data) {
                        $("#empid-availability").html(data);
                        $("#loaderIcon").hide();
                    },
                    error: function () { }
                });
            }
        </script>

        <script>
            function checkAvailabilityEmailid() {
                $("#loaderIcon").show();
                jQuery.ajax({
                    url: "check_availability.php",
                    data: 'emailid=' + $("#email").val(),
                    type: "POST",
                    success: function (data) {
                        $("#emailid-availability").html(data);
                        $("#loaderIcon").hide();
                    },
                    error: function () { }
                });
            }
        </script>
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
                                <h4 class="page-title pull-left">Add Employee Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="employees.php">Employee</a></li>
                                    <li><span>Add</span></li>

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
                                        <div class="card">
                                            <form name="addemp" method="POST">

                                                <div class="card-body">
                                                    <p class="text-muted font-14 mb-4">Please fill up the form in order to
                                                        add
                                                        employee records</p>

                                                    <form action="submit_form.php" method="POST">
                                                        <div class="form-group">
                                                            <label for="empID" class="col-form-label">Employee ID</label>
                                                            <input type="text" class="form-control" id="empID" name="empID"
                                                                maxlength="6" pattern="QS\d{4}"
                                                                title="Please enter 'QS' followed by four digits (e.g., QS0001)"
                                                                onkeyup="checkEmployeeID(); validateEmployeeID()"
                                                                onblur="checkAvailabilityEmpid(); validateEmployeeID()" required>
                                                            <span id="empIDMessage" style="color: red;"></span>
                                                        </div>



                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">First
                                                                Name</label>
                                                            <input class="form-control" name="firstName" type="text"
                                                                required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Last
                                                                Name</label>
                                                            <input class="form-control" name="lastName" type="text"
                                                                autocomplete="off" required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-email-input"
                                                                class="col-form-label">Email</label>
                                                            <input class="form-control" name="email" type="email"
                                                                autocomplete="off" required id="example-email-input"
                                                                onkeyup="checkEmailID()">
                                                            <span id="empemailMessage" style="color: red;"></span>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Preferred Department</label>
                                                            <select id="department" class="custom-select" name="department"
                                                                autocomplete="off" required onchange="updateDeptCode()">
                                                                <option value="">Click here to select any ...</option>
                                                                <?php
                                                                $sql = "SELECT DepartmentName, DepartmentCode FROM tbldepartments";
                                                                $query = $dbh->prepare($sql);
                                                                $query->execute();
                                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                                if ($query->rowCount() > 0) {
                                                                    foreach ($results as $result) { ?>
                                                                        <option
                                                                            value="<?php echo htmlentities($result->DepartmentName); ?>"
                                                                            data-dept="<?php echo htmlentities($result->DepartmentName); ?>"
                                                                            data-deptcode="<?php echo htmlentities($result->DepartmentCode); ?>">
                                                                            <?php echo htmlentities($result->DepartmentName); ?>
                                                                        </option>
                                                                    <?php }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="deptcode" class="col-form-label">Department
                                                                Code</label>
                                                            <input type="text" name="deptcode" id="deptcode"
                                                                class="form-control" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Gender</label>
                                                            <select class="custom-select" name="gender" autocomplete="off">
                                                                <option value="">Choose..</option>
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label">Marital Status</label>
                                                            <select class="custom-select" name="marital_status"
                                                                autocomplete="off">
                                                                <option value="" disabled selected>Select</option>
                                                                <option value="Single">Single</option>
                                                                <option value="Married">Married</option>
                                                                <option value="Divorced">Divorced</option>
                                                                <option value="Widowed">Widowed</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="example-date-input"
                                                                class="col-form-label">D.O.B</label>
                                                            <input class="form-control" type="date" name="dob"
                                                                id="birthdate">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-date-input" class="col-form-label">Join
                                                                Date</label>
                                                            <input class="form-control" type="date" name="doj"
                                                                id="joindate">
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Employment</label>
                                                            <select class="custom-select" name="employment"
                                                                autocomplete="off">
                                                                <option value="">Choose..</option>
                                                                <option value="Confirmed">Confirmed</option>
                                                                <option value="Not Confirmed">Not Confirmed</option>
                                                                <option value="Probation">Probation</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Contact
                                                                Number</label>
                                                            <input class="form-control" name="mobileno" type="tel"
                                                                maxlength="10" minlength="10" autocomplete="off" required
                                                                id="mobileno" pattern="\d{10}"
                                                                title="Phone number must be exactly 10 digits"
                                                                oninput="validatePhoneNumber()" onkeyup="checkPhone()">
                                                            <small id="phone-error" style="color: red; display: none;">Phone
                                                                number must be exactly 10 digits.</small>
                                                            <span id="empphoneMessage" style="color: red;"></span>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Country</label>
                                                            <input class="form-control" name="country" type="text"
                                                                autocomplete="off" required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Address</label>
                                                            <input class="form-control" name="address" type="text"
                                                                autocomplete="off" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Permanent
                                                                Address</label>
                                                            <input class="form-control" name="permanentaddress" type="text"
                                                                autocomplete="off" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">City</label>
                                                            <input class="form-control" name="city" type="text"
                                                                autocomplete="off" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Is this employee
                                                                teamleader?</label>
                                                            <select class="custom-select" name="istl" autocomplete="off">
                                                                <option>Select Here..</option>
                                                                <option value="1">Yes</option>
                                                                <option value="0">No</option>
                                                            </select>
                                                        </div>

                                                        <h4>Set Password for Employee Login</h4>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Password</label>
                                                            <div class="input-group">
                                                                <input class="form-control" id="password" name="password"
                                                                    type="password" autocomplete="off" required>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text" id="togglePassword"
                                                                        onclick="togglePasswordVisibility('password', this)">
                                                                        <i class="fa fa-eye" id="passwordIcon"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Confirmation
                                                                Password</label>
                                                            <div class="input-group">
                                                                <input class="form-control" id="confirmpassword"
                                                                    name="confirmpassword" type="password"
                                                                    autocomplete="off" required>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text"
                                                                        id="toggleConfirmPassword"
                                                                        onclick="togglePasswordVisibility('confirmpassword', this)">
                                                                        <i class="fa fa-eye" id="confirmPasswordIcon"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <button class="btn btn-primary" name="add" id="update" type="submit"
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
                <?php include '../includes/footer.php' ?>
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
            function validateEmployeeID() {
                var empID = document.getElementById("empID").value;
                var pattern = /^QS\d{4}$/; // 'QS' followed by exactly four digits
                var message = document.getElementById("empIDMessage");

                if (!pattern.test(empID)) {
                    message.innerText = "Invalid Employee ID format. Use 'QS' followed by four digits (e.g., QS0001).";
                } else {
                    message.innerText = ""; // Clear error message when format is correct
                }
            }
        </script>

        <script>
            function checkEmployeeID() {
                var empID = document.getElementById("empID").value;

                if (empID) {
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "check_employee_id.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                    xhr.onreadystatechange = function () {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            document.getElementById("empIDMessage").innerHTML = xhr.responseText;
                        }
                    };

                    xhr.send("empID=" + empID);
                }
            }

            function checkEmailID() {
                var email = document.getElementById("example-email-input").value;

                // Validate email format using a regex
                var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (emailPattern.test(email)) {
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "check_email.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                    xhr.onreadystatechange = function () {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            document.getElementById("empemailMessage").innerHTML = xhr.responseText;
                        }
                    };

                    xhr.send("email=" + encodeURIComponent(email));
                } else {
                    document.getElementById("empemailMessage").innerHTML = "Please enter a valid email address.";
                }
            }

            function checkPhone() {
                var mobileno = document.getElementById("mobileno").value;

                if (mobileno) {
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "check_phone.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                    xhr.onreadystatechange = function () {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            document.getElementById("empphoneMessage").innerHTML = xhr.responseText;
                        }
                    };

                    xhr.send("mobileno=" + mobileno);
                }
            }

            function validatePhoneNumber() {
                const phoneInput = document.getElementById('mobileno');
                const errorMessage = document.getElementById('phone-error');

                if (phoneInput.value.length !== 10) {
                    errorMessage.style.display = 'inline';
                } else {
                    errorMessage.style.display = 'none';
                }
            }

            function updateDeptCode() {
                var selectElement = document.getElementById("department");
                var deptCodeInput = document.getElementById("deptcode");
                var selectedOption = selectElement.options[selectElement.selectedIndex];
                deptCodeInput.value = selectedOption.dataset.deptcode; // Use data-deptcode attribute
            }
        </script>

        <script>
            function togglePasswordVisibility(passwordFieldId, icon) {
                const passwordField = document.getElementById(passwordFieldId);
                const iconElement = icon.querySelector('i');

                if (passwordField.type === "password") {
                    passwordField.type = "text"; // Show password
                    iconElement.classList.remove('fa-eye'); // Change icon to eye-slash
                    iconElement.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = "password"; // Hide password
                    iconElement.classList.remove('fa-eye-slash'); // Change icon back to eye
                    iconElement.classList.add('fa-eye');
                }
            }
        </script>
    </body>


    </html>

<?php } ?>