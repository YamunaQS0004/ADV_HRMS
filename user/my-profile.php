<?php
session_start();
error_reporting(1);
include('../user/includes/dbconn.php');

if (strlen($_SESSION['emplogin']) == 0) {
    header('location:index.php');
} else {
    $eid = $_SESSION['emplogin'];

    if (isset($_POST['update'])) {
        // Collect form data
        $fname = $_POST['firstName'];
        $lname = $_POST['lastName'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $country = $_POST['country'];
        $mobileno = $_POST['mobileno'];
        $adhaar = $_POST['adhaar'];
        $pan = $_POST['pan'];
        $bank = $_POST['bank'];
        $account = $_POST['account'];
        $ifsc = $_POST['ifsc'];
        $profileimage = ""; // Default empty image path
        $marital_status = $_POST['marital_status'];


        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $profileimage = $_FILES['image']['name'];
            $tempname = $_FILES['image']['tmp_name'];

            // Validate file type (Only allow jpg, jpeg, png)
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_extension = strtolower(pathinfo($profileimage, PATHINFO_EXTENSION));

            if (!in_array($file_extension, $allowed_extensions)) {
                $error = "Invalid file type. Only JPG, JPEG, and PNG are allowed.";
            } else {
                // Define upload directory
                //$upload_dir = "C:/xampp/htdocs/hrms_leave/employees/uploads/profile_images/";
                $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . "profile_images";

                $folder = $upload_dir . DIRECTORY_SEPARATOR . $profileimage;
                // Check if directory exists, create if not
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                // Move the uploaded file
                if (move_uploaded_file($tempname, $folder)) {
                    // $relative_path = "employees/uploads/profile_images/" . basename($profileimage);
                    $relative_path = str_replace(__DIR__ . DIRECTORY_SEPARATOR, "", $folder);
                } else {
                    $error = "Failed to upload image.";
                }
            }
        }

        // Update database if no errors
        if (!isset($error)) {
            try {
                $sql = "UPDATE tblemployees SET 
                        FirstName=:fname, 
                        LastName=:lname, 
                        Gender=:gender,
                        Dob=:dob, 
                        Address=:address, 
                        City=:city, 
                        Country=:country, 
                        Phonenumber=:mobileno, 
                        Adhaar=:adhaar, 
                        PAN=:pan, 
                        Bankname=:bank, 
                        AccountNumber=:account, 
                        IFSC=:ifsc,
                         marital_status=:marital_status ";


                // Include image only if uploaded
                if (!empty($relative_path)) {
                    $sql .= ", ProfileImage=:profileimage";
                }

                $sql .= " WHERE EmpId=:eid";

                $query = $dbh->prepare($sql);
                $query->bindParam(':fname', $fname, PDO::PARAM_STR);
                $query->bindParam(':lname', $lname, PDO::PARAM_STR);
                $query->bindParam(':gender', $gender, PDO::PARAM_STR);
                $query->bindParam(':dob', $dob, PDO::PARAM_STR);
                $query->bindParam(':address', $address, PDO::PARAM_STR);
                $query->bindParam(':city', $city, PDO::PARAM_STR);
                $query->bindParam(':country', $country, PDO::PARAM_STR);
                $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
                $query->bindParam(':adhaar', $adhaar, PDO::PARAM_STR);
                $query->bindParam(':pan', $pan, PDO::PARAM_STR);
                $query->bindParam(':bank', $bank, PDO::PARAM_STR);
                $query->bindParam(':account', $account, PDO::PARAM_STR);
                $query->bindParam(':ifsc', $ifsc, PDO::PARAM_STR);
                $query->bindParam(':eid', $eid, PDO::PARAM_STR);
                $query->bindParam(':marital_status', $marital_status, PDO::PARAM_STR);


                if (!empty($relative_path)) {
                    $query->bindParam(':profileimage', $relative_path, PDO::PARAM_STR);
                }

                $query->execute();
                $msg = "Your record has been updated successfully.";
            } catch (Exception $e) {
                $error = "Error updating record: " . $e->getMessage();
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
        <!-- Start datatable css -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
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
                        <a href="leave.php"> <img src="../user/assets/images/HRMS.png" alt="HRMS Logo"></a>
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

                                <li class="active">
                                    <a href="my-profile.php" aria-expanded="true"><i class="ti-user"></i><span>My Profile
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="attendance.php" aria-expanded="true"><i class="ti-write"></i><span>Attendance
                                            Register
                                        </span></a>
                                </li>

                                <li class="#">
                                    <a href="manage-document.php" aria-expanded="true"><i class="ti-files"></i><span>Document Vault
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

                                <li class="#">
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
                                <h4 class="page-title pull-left">My Profile</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="view-profile.php">view Profile</a></li>
                                    <li><span>update Profile</span></li>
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
                                        <form name="addemp" method="POST" enctype="multipart/form-data">

                                            <div class="card-body">
                                                <h4 class="header-title">Update My Profile</h4>
                                                <p class="text-muted font-14 mb-4">Please make changes on the form below in
                                                    order to update your profile if necessary</p>

                                                <?php
                                                $eid = $_SESSION['emplogin'];
                                                $sql = "SELECT * from  tblemployees where EmpId=:eid";
                                                $query = $dbh->prepare($sql);
                                                $query->bindParam(':eid', $eid, PDO::PARAM_STR);
                                                $query->execute();
                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt = 1;
                                                if ($query->rowCount() > 0) {
                                                    foreach ($results as $result) {
                                                ?>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Employee
                                                                ID</label>
                                                            <input class="form-control" name="empcode" type="text"
                                                                autocomplete="off" readonly required
                                                                value="<?php echo htmlentities($result->EmpId); ?>"
                                                                id="example-text-input" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">First
                                                                Name</label>
                                                            <input class="form-control" name="firstName"
                                                                value="<?php echo htmlentities($result->FirstName); ?>" type="text"
                                                                required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Last Name</label>
                                                            <input class="form-control" name="lastName"
                                                                value="<?php echo htmlentities($result->LastName); ?>" type="text"
                                                                autocomplete="off" required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-email-input" class="col-form-label">Email</label>
                                                            <input class="form-control" name="email" type="email"
                                                                value="<?php echo htmlentities($result->EmailId); ?>" readonly
                                                                autocomplete="off" required id="example-email-input" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Gender</label>
                                                            <select class="custom-select" name="gender" autocomplete="off">
                                                                <option value="<?php echo htmlentities($result->Gender); ?>">
                                                                    <?php echo htmlentities($result->Gender); ?>
                                                                </option>
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label">Marital Status</label>
                                                            <select class="custom-select" name="marital_status" autocomplete="off">
                                                                <option value="" disabled selected>Select</option>
                                                                <option value="Single" <?php echo ($result->marital_status == "Single") ? "selected" : ""; ?>>Single
                                                                </option>
                                                                <option value="Married" <?php echo ($result->marital_status == "Married") ? "selected" : ""; ?>>
                                                                    Married</option>
                                                                <option value="Divorced" <?php echo ($result->marital_status == "Divorced") ? "selected" : ""; ?>>
                                                                    Divorced</option>
                                                                <option value="Widowed" <?php echo ($result->marital_status == "Widowed") ? "selected" : ""; ?>>
                                                                    Widowed</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-date-input" class="col-form-label">D.O.B</label>
                                                            <input class="form-control" type="date" name="dob" id="birthdate"
                                                                value="<?php echo htmlentities($result->Dob); ?>">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-date-input" class="col-form-label">Join Date</label>
                                                            <input class="form-control" type="date" name="doj" id="joindate"
                                                                value="<?php echo htmlentities($result->Doj); ?>" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Contact
                                                                Number</label>
                                                            <input class="form-control" name="mobileno" id="mobileno" type="tel"
                                                                value="<?php echo htmlentities($result->Phonenumber); ?>"
                                                                maxlength="10" autocomplete="off" required>
                                                            <small id="mobileError" style="color:red; display:none;">Invalid contact
                                                                number format</small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input"
                                                                class="col-form-label">Employment</label>
                                                            <input class="form-control" name="employment" type="text"
                                                                autocomplete="off" readonly
                                                                value="<?php echo htmlentities($result->Employment); ?>"
                                                                id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Country</label>
                                                            <input class="form-control" name="country" type="text"
                                                                value="<?php echo htmlentities($result->Country); ?>"
                                                                autocomplete="off" required id="example-text-input">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">Address</label>
                                                            <input class="form-control" name="address" type="text"
                                                                value="<?php echo htmlentities($result->Address); ?>"
                                                                autocomplete="off" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="example-text-input" class="col-form-label">City</label>
                                                            <input class="form-control" name="city" type="text"
                                                                value="<?php echo htmlentities($result->City); ?>"
                                                                autocomplete="off" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Department</label>
                                                            <input class="form-control" name="department" type="text"
                                                                value="<?php echo htmlentities($result->Department); ?>"
                                                                autocomplete="off" readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Adhaar Number</label>
                                                            <input class="form-control" name="adhaar" id="adhaar" type="text"
                                                                autocomplete="off"
                                                                value="<?php echo htmlentities($result->Adhaar); ?>" maxlength="12"
                                                                required>
                                                            <small id="adhaarError" style="color:red; display:none;">Invalid Aadhaar
                                                                number format</small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">PAN Number</label>
                                                            <input class="form-control" name="pan" id="pan" type="text"
                                                                autocomplete="off" value="<?php echo htmlentities($result->PAN); ?>"
                                                                maxlength="10" required>
                                                            <small id="panError" style="color:red; display:none;">Invalid PAN number
                                                                format</small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Bank Name</label>
                                                            <input class="form-control" name="bank" type="text" autocomplete="off"
                                                                value="<?php echo htmlentities($result->Bankname); ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label">Account Number</label>
                                                            <input class="form-control" name="account" id="account" type="text"
                                                                autocomplete="off" maxlength=""
                                                                value="<?php echo htmlentities($result->AccountNumber); ?>"
                                                                required>
                                                            <small id="accountError" style="color:red; display:none;">Invalid
                                                                account number format</small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">IFSC Code</label>
                                                            <input class="form-control" name="ifsc" id="ifsc" type="text"
                                                                autocomplete="off"
                                                                value="<?php echo htmlentities($result->IFSC); ?>" maxlength="11"
                                                                required>
                                                            <small id="ifscError" style="color:red; display:none;">Invalid IFSC code
                                                                format</small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-form-label">Upload Profile Image</label>
                                                            <input class="form-control" id="image" name="image" type="file"
                                                                accept="image/jpg, image/jpeg, image/png" required>
                                                        </div>


                                                <?php }
                                                } ?>

                                                <button class="btn btn-primary" name="update" id="update" type="submit">MAKE
                                                    CHANGES</button>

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
        <script>
            document.getElementById('pan').addEventListener('input', function() {
                const panInput = this.value;
                const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                const errorElement = document.getElementById('panError');

                if (panPattern.test(panInput)) {
                    // Hide error message if PAN is valid
                    errorElement.style.display = 'none';
                } else {
                    // Show error message if PAN is invalid
                    errorElement.style.display = 'block';
                }
            });

            document.getElementById('ifsc').addEventListener('input', function() {
                const ifscInput = this.value.trim().toUpperCase(); // Convert to uppercase for consistency
                const ifscPattern = /^[A-Z]{4}0[A-Z0-9]{6}$/;
                const errorElement = document.getElementById('ifscError');

                if (ifscInput === "" || ifscInput === "NA") {
                    // Allow empty or "NA" without showing an error
                    errorElement.style.display = 'none';
                } else if (ifscPattern.test(ifscInput)) {
                    // Hide error message if IFSC code is valid
                    errorElement.style.display = 'none';
                } else {
                    // Show error message if IFSC code is invalid
                    errorElement.style.display = 'block';
                }
            });


            // Validate contact number (only digits, maximum 10 digits)
            document.getElementById('mobileno').addEventListener('input', function() {
                const mobileInput = this.value;
                const mobilePattern = /^[0-9]{10}$/; // Exactly 10 digits
                const mobileError = document.getElementById('mobileError');

                if (mobilePattern.test(mobileInput)) {
                    mobileError.style.display = 'none'; // Hide error
                } else {
                    mobileError.style.display = 'block'; // Show error
                }
            });

            // Validate Aadhaar number (only digits, exactly 12 digits)
            document.getElementById('adhaar').addEventListener('input', function() {
                const adhaarInput = this.value;
                const adhaarPattern = /^[0-9]{12}$/; // Exactly 12 digits
                const adhaarError = document.getElementById('adhaarError');

                if (adhaarPattern.test(adhaarInput)) {
                    adhaarError.style.display = 'none'; // Hide error
                } else {
                    adhaarError.style.display = 'block'; // Show error
                }
            });

            document.getElementById('account').addEventListener('input', function() {
                const accountInput = this.value.trim().toUpperCase(); // Convert to uppercase for consistency
                const accountPattern = /^[0-9]{1,14}$/; // Up to 14 digits
                const accountError = document.getElementById('accountError');

                if (accountInput === "" || accountInput === "NA") {
                    // Allow empty or "NA" without showing an error
                    accountError.style.display = 'none';
                } else if (accountPattern.test(accountInput)) {
                    // Hide error message if the account number is valid
                    accountError.style.display = 'none';
                } else {
                    // Show error message if the account number is invalid
                    accountError.style.display = 'block';
                }
            });
        </script>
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

        <!-- Start datatable js -->
        <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
        <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>

        <!-- others plugins -->
        <script src="assets/js/plugins.js"></script>
        <script src="assets/js/scripts.js"></script>
    </body>

    </html>

<?php } ?>