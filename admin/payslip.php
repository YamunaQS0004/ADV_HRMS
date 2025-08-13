<?php
//print_r(__DIR__);exit();
require __DIR__ . '/../phpmailer/src/Exception.php';
require __DIR__ . '/../phpmailer/src/PHPMailer.php';
require __DIR__ . '/../phpmailer/src/SMTP.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


// Function to convert numbers to words (optional)
function convertNumberToWords($number)
{
    $hyphen = '-';
    $conjunction = ' and ';
    $separator = ', ';
    $negative = 'negative ';
    $decimal = ' point ';
    $dictionary = [
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety',
        100 => 'Hundred',
        1000 => 'Thousand',
        1000000 => 'Million',
        1000000000 => 'Billion',
        1000000000000 => 'Trillion',
        1000000000000000 => 'Quadrillion',
        1000000000000000000 => 'Quintillion'
    ];

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convertNumberToWords only accepts numbers between ' . PHP_INT_MIN . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convertNumberToWords(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens = ((int) ($number / 10)) * 10;
            $units = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convertNumberToWords($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convertNumberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToWords($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = [];
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }

    return $string;
}
function generatePDF(
    $empname,
    $empid,
    $department,
    $doj,
    $payperiod,
    $paydate,
    $totalnet,
    $totaldays,
    $paiddays,
    $lop,
    $perday,
    $account_number,
    $basicsalary,
    $epf,
    $hra,
    $fa,
    $gross,
    $totaldeduction,
    $workmail = ''  // Added missing parameter
) {
    require_once(__DIR__ . '\..\TCPDF-main\tcpdf.php');
    // Convert "YYYY-MM" to "YYYY, Month Name"
    $lop_amount = $lop * $perday;
    $payperiod = date("Y, F", strtotime($payperiod . "-01")); // Example: "2025, February"

    // Check if $lop is 0.00 and replace it with "-"
    if ($lop == "0.00" || $lop == 0) {
        $lop = "_";
    }


    // Ensure the payslip directory exists for the employee
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR . "payslip" . DIRECTORY_SEPARATOR . $empid;
    if (!file_exists($baseDir)) {
        mkdir($baseDir, 0777, true);
    }

    // Generate the filename with the required format
    $filename = $empid . "_payslip_" . str_replace(", ", "_", $payperiod) . ".pdf";
    $filepath = $baseDir . DIRECTORY_SEPARATOR . $filename;

    // Ensure the file does not get overwritten
    $counter = 1;
    while (file_exists($filepath)) {
        $filename = $empid . "_payslip_" . str_replace(", ", "_", $payperiod) . "_v" . $counter . ".pdf";
        $filepath = $baseDir . DIRECTORY_SEPARATOR . $filename;
        $counter++;
    }

    $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Qineos Software Private Limited');
    $pdf->SetTitle('Employee Payslip');

    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    $pdf->SetMargins(10, 10, 10);
    $pdf->SetAutoPageBreak(true, 20);

    $pdf->SetFont('dejavusans', '', 10);
    $pdf->AddPage();

    $imageFile = __DIR__ . '\assets\images\logo.jpg';    // FIXED: Swapped employee ID and name to match example
    $html = '
    <table border="0" cellspacing="0" cellpadding="3" style="width: 100%;">
        <tr>
            <td width="10%" style="text-align: left;">
                <img src="' . $imageFile . '" width="80" height="60">
            </td>
            <td width="70%" style="text-align: left; font-size: 8px;">
                <strong>Qineos Software Private Limited</strong><br>
                25/15, Kodigehalli Main Road Defence Layout, Sahakar Nagar.<br>
                Bengaluru, Karnataka 560092, India.
            </td>
            <td width="70%" style="text-align: left; font-size: 8px;">
                <div style="font-size: 10px; font-weight: bold; margin-bottom: 5px;">Pay of the Month</div>
                <div style="font-size: 8px;">
                    <strong>Pay Period:</strong> ' . htmlspecialchars($payperiod) . '
                </div>
            </td>
        </tr>
    </table>
    <hr><br>';

    // FIXED: Updated layout to match example and corrected order of $empid and $empname
    $html .= ' 
<table border="0" cellpadding="3" style="width: 100%; border-collapse: collapse;">
    <tr>
<td style="text-align: left; display: block; margin-top: 20px; font-size: 10px;">
    <br><br><br>
    <strong>Employee Name:</strong> ' . htmlspecialchars($empname) . '<br><br>
    <strong>Employee ID:</strong> ' . htmlspecialchars($empid) . '<br><br>
    <strong>Department:</strong> ' . htmlspecialchars($department) . '<br><br>
    <strong>Date of Joining:</strong> ' . htmlspecialchars($doj) . '<br><br>
    <strong>Pay Period:</strong> ' . htmlspecialchars($payperiod) . '<br><br>
    <strong>Pay Date:</strong> ' . htmlspecialchars($paydate) . '<br><br>
    <strong>Bank Account Number:</strong> ' . htmlspecialchars($account_number) . '<br>
</td>

        <td style="text-align: right;">
             <!-- Salary Details with Vertical Sidebar --> 
             <div style="border: 1px solid #ddd; border-radius: 4px; padding: 6px; background-color: #f4fdf4; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
                <div style="display: flex; align-items: center; padding-bottom: 5px; border-bottom: 1px dashed #ccc;">
                    <div style="width: 3px; height: 20px; background-color: #28a745; border-radius: 3px; margin-right: 10px;"></div>
                    <div>
                        <span style="font-size: 18px; font-weight: bold; color: #000;">₹' . number_format($totalnet, 2) . '</span>
                        <p style="margin: 0; font-size: 12px; color: #666;">Total Net Pay</p>
                    </div>
                </div>
                <table style="width: 80%; margin-top:30px; font-size: 12px; color: #000;">
                    <tr>
                        <td>Paid Days</td>
                        <td style="text-align:left;">: ' . htmlspecialchars($paiddays) . '</td>
                    </tr>
                    <tr>
                        <td>LOP Days</td>
                        <td style="text-align:left;">: ' . htmlspecialchars($lop) . '</td>
                    </tr>
                </table>
            </div>
        </td>
    </tr>
</table>
<hr><br><br><br><br><br>';


    // Earnings and Deductions table - FIXED values to match example
    $html .= '
    <table border="1" cellpadding="4" cellspacing="0" style="width: 100%; text-align: center; border-collapse: collapse;">
        <thead>
            <tr style="background-color:#cefad0;">
                <th width="25%"><strong>EARNINGS</strong></th>
                <th width="25%"><strong>AMOUNT</strong></th>
                <th width="25%"><strong>DEDUCTIONS</strong></th>
                <th width="25%"><strong>AMOUNT</strong></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Basic Salary (₹)</td>
                <td>' . htmlspecialchars($basicsalary) . '</td>
                <td>Employee Provident Fund (₹)</td>
                <td>' . htmlspecialchars($epf) . '</td>
                
            </tr>
            <tr>
                <td>Professional Tax(₹)</td>
                <td>' . htmlspecialchars($hra) . '</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Fixed Allowance (₹)</td>
                <td>' . htmlspecialchars($fa) . '</td>
                <td></td>
                <td></td>
            </tr>
            <tr style="background-color:#f5f5f5;">
                <td><strong>Total Gross Earnings (₹)</strong></td>
                <td><strong>' . htmlspecialchars($gross) . '</strong></td>
                <td><strong>Total Deductions (₹)</strong></td>
                <td><strong>' . htmlspecialchars($totaldeduction) . '</strong></td>
            </tr>
        </tbody>
    </table><br><br>';

    // Net Pay breakdown - FIXED to match email format in the example
    $html .= '
    <table border="1" cellpadding="4" cellspacing="0" style="width: 100%; text-align: center; border-collapse: collapse;">
        <thead>
            <tr style="background-color:#cefad0;">
                <th width="50%"><strong>NET PAY</strong></th>
                <th width="50%"><strong>AMOUNT</strong></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Gross Earnings (₹)</td>
                <td>' . htmlspecialchars($gross) . '</td>
            </tr>
            <tr>
                <td>Total Deductions (₹)</td>
                <td>' . htmlspecialchars($totaldeduction) . '</td>
            </tr>
            <tr>
                <td>LOP Amount (₹)</td>
                <td>' . htmlspecialchars($lop_amount) . '</td>
            </tr>
            <tr style="background-color:#f5f5f5;">
                <td><strong>Total Net Payable (₹)</strong></td>
                <td><strong>' . htmlspecialchars($totalnet) . '</strong></td>
            </tr>
        </tbody>
    </table><br><br><br>';

    // Total net payable in words - removed for matching example
    if (function_exists('convertNumberToWords')) {
        $html .= '
        <strong style="background-color:#cefad0; padding: 5px;">TOTAL NET PAYABLE AMOUNT IN WORDS:</strong>
        <p style="font-size: 16px;" style="line-height: 1.2;">RS. ' . htmlspecialchars(convertNumberToWords($totalnet)) . '</p><br><br>';
    }

    // Footer note
    $html .= '
    <div style="text-align: center; font-size: 12px; background-color:#cefad0; padding: 2px;">
        NOTE: This is a system-generated payslip.
    </div> <br><br><br> 
    <div style="text-align: center; font-size: 8px; background-color:white; padding: 5px;">
        Registered Office: Qineos Software Private Limited<br>
        Contact Info: qineossoftware@gmail.com<br>
        Website: https://qineosoftware.com/
    </div>';


    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output($filepath, 'F');

    return $filepath;
}

// Fixed form processing to match the corrected PDF generation function
if (isset($_POST['generate_payslip'])) {
    try {
        $empname = $_POST['empname']; // Swapped to match the example
        $empid = $_POST['empid']; // Swapped to match the example
        $department = $_POST['department'];
        $doj = $_POST['doj'];
        $rawPayPeriod = $_POST['payperiod']; // Example: "2025-02"
        $paydate = $_POST['paydate'];
        $totalnet = $_POST['totalnet'];
        $totaldays = $_POST['totaldays'];
        $paiddays = $_POST['paiddays'];
        $lop = $_POST['lop'];
        $account_number = $_POST['account_number'];
        $basicsalary = $_POST['basicsalary'];
        $epf = $_POST['epf'];
        $hra = $_POST['hra'];
        $fa = $_POST['fa'];
        $gross = $_POST['gross'];
        $totaldeduction = $_POST['totaldeduction'];
        $workmail = $_POST['workmail']; // Added to match the example where workmail is shown in place of deductions

        // These were in the original code but not used in the PDF, keeping them here
        $annual_ctc = $_POST['annual_ctc'];
        $cost_to_camp = $_POST['cost_to_camp'];
        $perday = $_POST['perday'];

        // Convert "YYYY-MM" to "YYYY, Month Name"
        $payperiod = date("Y, F", strtotime($rawPayPeriod . "-01")); // Output: "2025, February"

        // Generate the PDF and get the file path
        $pdfPath = generatePDF(
            $empname,
            $empid,
            $department,
            $doj,
            $payperiod, // Use formatted pay period
            $paydate,
            $totalnet,
            $totaldays,
            $paiddays,
            $lop,
            $perday,
            $account_number,
            $basicsalary,
            $epf,
            $hra,
            $fa,
            $gross,
            $totaldeduction,
            $workmail
        );

        // Prepare SQL statement to insert data into payslip table
        $stmt = $conn->prepare("
            INSERT INTO payslip (
                empname,
                empid,
                department,
                doj,
                payperiod,
                paydate,
                totalnet,
                totaldays,
                paiddays,
                lop,
                account_number,
                basicsalary,
                epf,
                hra,
                fa,
                gross,
                totaldeduction,
                workmail,
                annual_ctc,
                cost_to_camp,
                perday,
                filePath
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $empname,
            $empid,
            $department,
            $doj,
            $payperiod,
            $paydate,
            $totalnet,
            $totaldays,
            $paiddays,
            $lop,
            $account_number,
            $basicsalary,
            $epf,
            $hra,
            $fa,
            $gross,
            $totaldeduction,
            $workmail,
            $annual_ctc,
            $cost_to_camp,
            $perday,
            $pdfPath
        ]);

        // **Send Email**
        $mail = new PHPMailer\PHPMailer\PHPMailer();
        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'qsplofficial@gmail.com'; // HR Department Email
            $mail->Password = 'rfdo ptqc jdtc qtrs'; // Use environment variable in production
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Email Headers
            $mail->setFrom('qsplofficial@gmail.com', 'HR Department - Qineos Software Pvt Ltd');
            $mail->addAddress($workmail, $empname); // Send to employee email
            $mail->addAttachment($pdfPath); // Attach the payslip PDF

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = "Payslip for $payperiod - Qineos Software Pvt Ltd";
            $mail->Body = "
                <p>Dear <strong>$empname</strong>,</p>
                <p>Please find attached your payslip for the pay period <strong>$payperiod</strong>.</p>
                <p>If you have any questions, feel free to contact the HR department.</p>
                <br>
                <p>Best Regards,</p>
                <p><strong>HR Department</strong></p>
                <p><strong>Qineos Software Private Limited</strong></p>
            ";

            // Send Email
            if ($mail->send()) {
                echo "Payslip sent successfully to $workmail!";
            } else {
                echo "Mailer Error: " . $mail->ErrorInfo;
            }
        } catch (Exception $e) {
            echo "Exception Error: " . $e->getMessage();
        }

        // Redirect to manage-payslip.php
        header('Location: manage-payslip.php');
        exit();
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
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
    <!-- page container area start -->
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
                    $page = 'payslip';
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
                            <h4 class="page-title pull-left">Payroll Section</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="manage-payslip.php">Payroll</a></li>
                                <li><span>Manage Payslip</span></li>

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
                <div class="row">
                    <div class="col-lg-6 col-ml-12">
                        <div class="row">
                            <!-- Textual inputs start -->
                            <div class="col-12 mt-5">
                                <div class="card">
                                    <form name="addemp" method="POST" enctype="multipart/form-data" action="">

                                        <div class="card-body">
                                            <h4 class="header-title">Employee Payroll Form</h4>
                                            <p class="text-muted font-14 mb-4">Please fill up the form below.</p>


                                            <h6 class="header-sub-title">Basics :</h6>
                                            <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Employee
                                                    Name</label>
                                                <select id="empname" class="custom-select" name="empname"
                                                    autocomplete="off">
                                                    <option value="">Click here to select any ...</option>
                                                    <!-- Options populated by PHP -->
                                                    <?php
                                                    $sql = "SELECT EmpId, FirstName, LastName, Doj, Department, Gender, EmailId, Phonenumber, PAN, Address, City, AccountNumber, Bankname, IFSC FROM tblemployees WHERE Status = 1";
                                                    $query = $dbh->prepare($sql);
                                                    $query->execute();
                                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                    if ($query->rowCount() > 0) {
                                                        foreach ($results as $result) { ?>
                                                            <option value="<?php echo htmlentities($result->FirstName . ' ' . $result->LastName); ?>"
                                                                data-empid="<?php echo htmlentities($result->EmpId); ?>"
                                                                data-firstname="<?php echo htmlentities($result->FirstName); ?>"
                                                                data-lastname="<?php echo htmlentities($result->LastName); ?>"
                                                                data-dateofjoining="<?php echo htmlentities($result->Doj); ?>"
                                                                data-department="<?php echo htmlentities($result->Department); ?>"
                                                                data-gender="<?php echo htmlentities($result->Gender); ?>"
                                                                data-workmail="<?php echo htmlentities($result->EmailId); ?>"
                                                                data-personalmail="<?php echo htmlentities($result->EmailId); ?>"
                                                                data-mobilenumber="<?php echo htmlentities($result->Phonenumber); ?>"
                                                                data-pan="<?php echo htmlentities($result->PAN); ?>"
                                                                data-address="<?php echo htmlentities($result->Address); ?>"
                                                                data-city="<?php echo htmlentities($result->City); ?>"
                                                                data-bank="<?php echo htmlentities($result->Bankname); ?>"
                                                                data-account_number="<?php echo htmlentities($result->AccountNumber); ?>"
                                                                data-ifsc="<?php echo htmlentities($result->IFSC); ?>">
                                                                <?php echo htmlentities($result->FirstName . ' ' . $result->LastName); ?>
                                                            </option>
                                                    <?php }
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Hidden or visible fields for the additional data -->
                                            <div class="form-group">
                                                <label for="empid" class="col-form-label">Employee ID</label>
                                                <input type="text" id="empid" name="empid" class="form-control" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="dateofjoining" class="col-form-label">Date of
                                                    Joining</label>
                                                <input type="text" name="doj" id="dateofjoining" class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="department" class="col-form-label">Department</label>
                                                <input type="text" id="department" name="department" class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="gender" class="col-form-label">Gender</label>
                                                <input type="text" id="gender" class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="workmail" class="col-form-label">Work Mail</label>
                                                <input type="email" id="workmail" name="workmail" class="form-control"
                                                    readonly>
                                            </div>


                                            <br><br>
                                            <h6 class="header-sub-title">Salary Details :</h6>
                                            <div class="form-group">
                                                <label for="payperiod" class="col-form-label">Pay Period</label>
                                                <input type="month" id="payperiod" name="payperiod" class="form-control" max="" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="paydate" class="col-form-label">Pay Date</label>
                                                <input type="date" id="paydate" name="paydate" class="form-control" min=" ">
                                            </div>

                                            <!-- Annual CTC Input -->
                                            <div class="form-group">
                                                <label for="annual_ctc" class="form-label">Annual CTC</label>
                                                <input type="text" id="annual_ctc" name="annual_ctc" class="form-control">
                                            </div>

                                            <!-- Basic Salary -->
                                            <div class="form-group">
                                                <label for="basicsalary" class="form-label">Basic Salary</label>
                                                <input type="text" id="basicsalary" name="basicsalary" class="form-control" readonly>
                                            </div>

                                            <!-- Fixed Amount -->
                                            <div class="form-group">
                                                <label for="fa" class="form-label">Fixed Amount</label>
                                                <input type="text" id="fa" name="fa" class="form-control" readonly>
                                            </div>

                                            <!-- Gross Salary -->
                                            <div class="form-group">
                                                <label for="gross" class="form-label">Gross Salary</label>
                                                <input type="text" id="gross" name="gross" class="form-control" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="cost_to_comp" class="col-form-label">Cost To Company</label>
                                                <span style="color: red;" id="cost_to_camp_error"></span>
                                                <input type="text" id="cost_to_camp" name="cost_to_camp" class="form-control" readonly>
                                            </div>



                                            <!-- Professional Tax (PT) -->
                                            <div class="form-group">
                                                <label for="hra" class="form-label">Professional Tax (PT)</label>
                                                <input type="text" id="hra" name="hra" class="form-control">
                                            </div>

                                            <!-- Employee Provident Fund (EPF) -->
                                            <div class="form-group">
                                                <label for="epf" class="form-label">Employee Provident Fund (EPF)</label>
                                                <input type="text" id="epf" name="epf" class="form-control">
                                            </div>



                                            <!-- Total Deduction -->
                                            <div class="form-group">
                                                <label for="totaldeduction" class="form-label">Total Deduction</label>
                                                <input type="text" id="totaldeduction" name="totaldeduction" class="form-control" readonly>
                                            </div>
                                            <br><br>
                                            <h6 class="header-sub-title">Personal Informations :</h6>
                                            <div class="form-group">
                                                <label for="personalmail" class="col-form-label">Personal Email
                                                    Address</label>
                                                <input type="email" id="personalmail" name="personalmail"
                                                    class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="mobilenumber" class="col-form-label">Mobile Numebr</label>
                                                <input type="text" id="mobilenumber" name="mobilenumber"
                                                    class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="pan" class="col-form-label">PAN</label>
                                                <input type="text" id="pan" name="pan" class="form-control"
                                                    maxlength="10" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="address" class="col-form-label">Residential Address</label>
                                                <input type="text" id="address" name="address" class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="city" class="col-form-label">City</label>
                                                <input type="text" id="city" name="city" class="form-control" readonly>
                                            </div>


                                            <br><br>
                                            <h6 class="header-sub-title">Payment Informations :</h6>


                                            <div class="form-group">
                                                <label for="bank" class="col-form-label">Bank Name</label>
                                                <input type="text" id="bank" name="bank" class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="account_number" class="col-form-label">Account
                                                    Number</label>
                                                <input type="text" id="account_number" name="account_number"
                                                    class="form-control" maxlength="14" readonly>
                                            </div>

                                            <!-- <div class="form-group">
                                                    <label for="re_account_number" class="col-form-label">Re-enter Account
                                                        Number</label>
                                                    <input type="text" id="re_account_number" name="re_account_number"
                                                        class="form-control" maxlength="14">
                                                </div> -->

                                            <div class="form-group">
                                                <label for="ifsc" class="col-form-label">IFSC</label>
                                                <input type="text" id="ifsc" name="ifsc" class="form-control" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label for="account_type" class="col-form-label">Account Type</label>
                                                <select class="custom-select" name="account_type" autocomplete="off">
                                                    <option>Choose..</option>
                                                    <option value="Current">Current</option>
                                                    <option value="Savings">Savings</option>
                                                </select>
                                            </div>

                                            <!-- Total Net Payable -->
                                            <div class="form-group">
                                                <label for="totalnet" class="form-label">Total Net Payable</label>
                                                <input type="text" id="totalnet" name="totalnet" class="form-control" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="totaldays" class="col-form-label">Days in Month:</label>
                                                <select id="totaldays" name="totaldays" class="form-control" onchange="validateDays(); calculatePerDayPay();">
                                                    <option value="27">27 Days</option>
                                                    <option value="28">28 Days</option>
                                                    <option value="29">29 Days</option>
                                                    <option value="30">30 Days</option>
                                                    <option value="31">31 Days</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="paiddays" class="col-form-label">Paid Days:</label>
                                                <input type="text" id="paiddays" name="paiddays" class="form-control" oninput="validateDays(); calculatePerDayPay();">
                                            </div>

                                            <!-- Loss of Pay (LOP) -->
                                            <div class="form-group">
                                                <label for="lop" class="form-label">Loss of Pay (LOP)</label>
                                                <input type="text" id="lop" name="lop" class="form-control" oninput="validateDays();">
                                            </div>

                                            <!-- Per Day Pay -->
                                            <div class="form-group">
                                                <label for="perday" class="form-label">Per Day Pay</label>
                                                <input type="text" id="perday" name="perday" class="form-control" readonly>
                                            </div>

                                            <button class="btn btn-primary" name="generate_payslip" value="Generate Payslip" id="apply"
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
        <?php include '../admin/includes/footer.php' ?>
        <!-- footer area end-->
    </div>
    <!-- page container area end -->
    <!-- offset area start -->
    <div class="offset-area">
        <div class="offset-close"><i class="ti-close"></i></div>


    </div>
    <!-- offset area end -->
    <!-- jquery latest version -->
    <script src="../admin/assets/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="../admin/assets/js/popper.min.js"></script>
    <script src="../admin/assets/js/bootstrap.min.js"></script>
    <script src="../admin/assets/js/owl.carousel.min.js"></script>
    <script src="../admin/assets/js/metisMenu.min.js"></script>
    <script src="../admin/assets/js/jquery.slimscroll.min.js"></script>
    <script src="../admin/assets/js/jquery.slicknav.min.js"></script>

    <!-- others plugins -->
    <script src="../admin/assets/js/plugins.js"></script>
    <script src="../admin/assets/js/scripts.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var today = new Date();
            var currentMonth = today.toISOString().slice(0, 7); // Format YYYY-MM
            document.getElementById("payperiod").value = currentMonth; // Set default value

            // Set max attribute to current month to prevent future months
            document.getElementById("payperiod").setAttribute("max", currentMonth);
        });
    </script>

    <!-- automatically fetching data from table -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format
            let paydateInput = document.getElementById("paydate");

            paydateInput.setAttribute("min", today); // Disable past dates
            paydateInput.value = today; // Set today's date automatically
        });
        document.getElementById('empname').addEventListener('change', function() {
            // Get the selected option
            var selectedOption = this.options[this.selectedIndex];

            // Get Employee ID from data attribute (not value)
            var empID = selectedOption.getAttribute('data-empid');

            // Get other data attributes
            var dateOfJoining = selectedOption.getAttribute('data-dateofjoining');
            var department = selectedOption.getAttribute('data-department');
            var gender = selectedOption.getAttribute('data-gender');
            var workmail = selectedOption.getAttribute('data-workmail');
            var personalmail = selectedOption.getAttribute('data-personalmail');
            var mobile = selectedOption.getAttribute('data-mobilenumber');
            var pan = selectedOption.getAttribute('data-pan');
            var address = selectedOption.getAttribute('data-address');
            var city = selectedOption.getAttribute('data-city');
            var bank = selectedOption.getAttribute('data-bank');
            var account_number = selectedOption.getAttribute('data-account_number');
            var ifsc = selectedOption.getAttribute('data-ifsc');

            // Populate fields with data
            document.getElementById('empid').value = empID;
            document.getElementById('dateofjoining').value = dateOfJoining;
            document.getElementById('department').value = department;
            document.getElementById('gender').value = gender;
            document.getElementById('workmail').value = workmail;
            document.getElementById('personalmail').value = personalmail;
            document.getElementById('mobilenumber').value = mobile;
            document.getElementById('pan').value = pan;
            document.getElementById('address').value = address;
            document.getElementById('city').value = city;
            document.getElementById('bank').value = bank;
            document.getElementById('account_number').value = account_number;
            document.getElementById('ifsc').value = ifsc;
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Function to validate numeric input
            function validateInput(inputField) {
                let value = inputField.value.replace(/[^0-9.]/g, '');
                inputField.value = value;
            }

            // Function to update Basic Salary, Fixed Amount, and Cost to Company when Annual CTC is entered
            document.getElementById("annual_ctc").addEventListener("input", function() {
                let annualCTC = parseFloat(this.value) || 0;
                let halfCTC = (annualCTC * 0.5) / 12; // 50% divided by 12 months

                document.getElementById("basicsalary").value = halfCTC.toFixed(2);
                document.getElementById("fa").value = halfCTC.toFixed(2);
                document.getElementById("cost_to_camp").value = annualCTC.toFixed(2); // Reflecting Annual CTC in CTC field

                calculateGrossEarnings();
            });

            // Function to calculate Gross Earnings
            function calculateGrossEarnings() {
                let basicSalary = parseFloat(document.getElementById("basicsalary").value) || 0;
                let fa = parseFloat(document.getElementById("fa").value) || 0;
                let grossEarnings = basicSalary + fa;

                document.getElementById("gross").value = grossEarnings.toFixed(2);
                calculateTotalNetPayable();
            }

            // Function to calculate Total Deduction (PT + EPF)
            function calculateTotalDeduction() {
                let hra = parseFloat(document.getElementById("hra").value) || 0;
                let epf = parseFloat(document.getElementById("epf").value) || 0;

                let totalDeduction = hra + epf;
                document.getElementById("totaldeduction").value = totalDeduction.toFixed(2);

                // Ensure net calculation updates after deductions change
                calculateTotalNetPayable();
            }

            // Function to calculate Total Net Payable based on paiddays
            function calculateTotalNetPayable() {
                let gross = parseFloat(document.getElementById("gross").value) || 0;
                let totalDeduction = parseFloat(document.getElementById("totaldeduction").value) || 0;
                let totalDays = parseFloat(document.getElementById("totaldays").value) || 0;
                let paidDays = parseFloat(document.getElementById("paiddays").value) || 0;

                if (totalDays > 0) {
                    let totalNet = gross - totalDeduction;
                    let perday = totalNet / totalDays;
                    let totalPayable = perday * paidDays;

                    document.getElementById("totalnet").value = totalPayable.toFixed(2);
                    document.getElementById("perday").value = perday.toFixed(2);
                }
            }

            // Attach event listeners
            document.getElementById("hra").addEventListener("input", calculateTotalDeduction);
            document.getElementById("epf").addEventListener("input", calculateTotalDeduction);
            document.getElementById("totaldays").addEventListener("input", calculateTotalNetPayable);
            document.getElementById("paiddays").addEventListener("input", calculateTotalNetPayable);
        });
    </script>
   <script>
    function validateDays() {
        let totalDays = parseInt(document.getElementById("totaldays").value);
        let paidDays = parseInt(document.getElementById("paiddays").value) || 0;
        let lop = parseInt(document.getElementById("lop").value) || 0;

        if (paidDays < 0 || lop < 0) {
            alert("Paid Days and Loss of Pay (LOP) cannot be negative.");
            document.getElementById("paiddays").value = Math.max(0, paidDays);
            document.getElementById("lop").value = Math.max(0, lop);
            return false;
        }

        if (paidDays > totalDays) {
            alert("Paid Days cannot be more than Total Days.");
            document.getElementById("paiddays").value = totalDays;
            return false;
        }

        if (paidDays + lop > totalDays) {
            alert("Paid Days and Loss of Pay (LOP) cannot exceed Total Days.");
            document.getElementById("lop").value = totalDays - paidDays;
            return false;
        }

        return true;
    }
</script>
<script>
document.getElementById('empname').addEventListener('change', function() {
    var empID = this.options[this.selectedIndex].getAttribute('data-empid');

    // Make an AJAX request to fetch data based on empID
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "fetch_lop_payslip.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var response = JSON.parse(xhr.responseText);

                if (response.status === "success") {
                    // Display fetched values in input fields
                    document.getElementById("lop").value = response.lop;
                    document.getElementById("paiddays").value = response.total_present;
                } else {
                    console.log("Error: " + response.message);
                    document.getElementById("lop").value = "";
                    document.getElementById("paiddays").value = "";
                }
            } catch (error) {
                console.error("Error parsing response:", error);
            }
        }
    };

    xhr.send("empid=" + empID);
});

</script>

</body>

</html>