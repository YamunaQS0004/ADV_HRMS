<?php
// Enable error reporting to catch issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new PDO("mysql:host=localhost;dbname=hrmsdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Function to convert numbers to words (optional)
function convertNumberToWords($number) {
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
  $empid,
  $designation,
  $doj,
  $payperiod,
  $paydate,
  $totalnet,
  $paiddays,
  $lop,
  $account_number,
  $basicsalary,
  $epf,
  $hra,
  $fa,
  $gross,
  $totaldeduction,
  $logoPath
) {
  // Include TCPDF library
  require_once('D:\xampp\htdocs\HRMS portal\TCPDF-main\tcpdf.php');

  // Define base directory for PDF storage (modify as needed)
  $baseDir = __DIR__ . "/payslip/" . $empid;

  // Create directory if it doesn't exist
  if (!file_exists($baseDir)) {
    if (!mkdir($baseDir, 0777, true)) {
      throw new Exception('Failed to create directory: ' . $baseDir);
    }
  }

  // Generate unique filename for the PDF
  $filename = $empid . "_payslip_" . date("Y_m_d") . ".pdf";
  $filepath = $baseDir . "/" . $filename;

  // Create a new PDF document
  $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
  $pdf->SetCreator(PDF_CREATOR);
  $pdf->SetAuthor('Qineos Software Private Limited');
  $pdf->SetTitle('Employee Payslip');
  $pdf->SetHeaderData('', 0, 'Qineos Software Private Limited', '25/15, Kodigehalli Main Road, Defence Layout, Bengaluru, Karnataka');
  $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
  $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
  $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
  $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
  $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
  $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
  $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
  $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

  // Set a font that supports the rupee symbol (₹)
  $pdf->SetFont('dejavusans', '', 10);

  // Add a page
  $pdf->AddPage();

  // Initialize HTML content
  $html = '';

  // Add logo and header
  $html .= '
  <table border="0" cellpadding="5">
      <tr>
          <td style="text-align: left;">
              <strong style="font-size: 12px; font-weight: bold;">Payslip for the month of ' . date('F Y') . '</strong><br>
          </td>
          <td style="text-align: right;">
              <img src="' . htmlspecialchars($logoPath) . '" alt="Logo" width="150">
          </td>
      </tr>
  </table>
  <br><br>';

  // Add employee details and net pay section
  $html .= '
  <table border="0" cellpadding="5">
      <tr>
          <td style="text-align: left;">
              <strong style="font-size: 16px; font-weight: bold;">Employee Pay Summary</strong><br><br>
              <strong>Employee ID:</strong> ' . htmlspecialchars($empid) . '<br>
              <strong>Designation:</strong> ' . htmlspecialchars($designation) . '<br>
              <strong>Date of Joining:</strong> ' . htmlspecialchars($doj) . '<br>
              <strong>Pay Period:</strong> ' . htmlspecialchars($payperiod) . '<br>
              <strong>Pay Date:</strong> ' . htmlspecialchars($paydate) . '<br>
          </td>
          <td style="text-align: right;">
              <strong style="font-size: 16px; font-weight: bold;">Employee Net Pay (₹)</strong><br><br>
              <strong style="font-size: 20px; font-weight: bold;">' . htmlspecialchars($totalnet) . '</strong><br>
              <strong>Paid Days:</strong> ' . htmlspecialchars($paiddays) . '<br>
              <strong>LOP Days:</strong> ' . htmlspecialchars($lop) . '<br>
          </td>
      </tr>
  </table><br><br><hr>';

  // Salary breakdown
  $html .= '
  <table border="1.2" cellpadding="6" cellspacing="0" nobr="true" style="width: 100%; border-collapse: collapse; margin: 15px 0;">
      <thead>
          <tr>
              <th style="background-color:#cefad0; text-align: center;"><strong>EARNINGS</strong></th>
              <th style="background-color:#cefad0; text-align: center;"><strong>AMOUNT</strong></th>
              <th style="background-color:#cefad0;text-align: center; "><strong>DEDUCTIONS</strong></th>
              <th style="background-color:#cefad0;text-align: center;"><strong>AMOUNT</strong></th>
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
              <td>House Rent Allowance (₹)</td>
              <td>' . htmlspecialchars($hra) . '</td>
          </tr>
          <tr>
              <td>Fixed Amount (₹)</td>
              <td>' . htmlspecialchars($fa) . '</td>
          </tr>
          <tr>
              <td><strong>Total Gross Earnings (₹)</strong></td>
              <td>' . htmlspecialchars($gross) . '</td>
              <td><strong>Total Deductions (₹)</strong></td>
              <td>' . htmlspecialchars($totaldeduction) . '</td>
          </tr>
      </tbody>
  </table><br><br><br><br>';

  // Net pay breakdown
  $html .= '
  <table border="1" cellpadding="4" cellspacing="0" nobr="true" style="width: 100%; border-collapse: collapse; margin: 15px 0;">
      <thead>
          <tr>
              <th style="background-color:#cefad0; text-align: center;"><strong>NET PAY</strong></th>
              <th style="background-color:#cefad0; text-align: center;"><strong>AMOUNT</strong></th>
          </tr>
      </thead>
      <tbody>
          <tr>
              <td>Total Gross Earnings (₹)</td>
              <td>' . htmlspecialchars($gross) . '</td>
          </tr>
          <tr>
              <td>Total Deductions(₹)</td>
              <td>' . htmlspecialchars($totaldeduction) . '</td>
          </tr>
          <tr>
              <td><strong>Total Net Payable (₹)</strong></td>
              <td>' . htmlspecialchars($totalnet) . '</td>
          </tr>
      </tbody>
  </table><br><br><br><br>';

  // Add the total in words
  $html .= '
<table border="0" cellpadding="5">
  <tr>
      <td style="text-align: left;">
          <strong style="background-color:#cefad0; color: #000000;">TOTAL NET PAYABLE AMOUNT IN WORDS</strong><br><br>
          <span style="font-size: 16px;">' . nl2br(convertNumberToWords($totalnet)) . '</span>
      </td>
  </tr>
</table><br><br><br><br><br><br>';


  // Write HTML content to PDF
  $pdf->writeHTML($html, true, false, true, false, '');

  // Add the footer note
  $pdf->SetY(-58); // Adjust the Y position to be above the footer
  $pdf->SetFillColor(206, 250, 208); // Background color: light red
  $pdf->SetTextColor(0, 0, 0); // Text color: black
  $pdf->SetFont('dejavusans', 'I', 10);
  $pdf->Cell(0, 8, 'NOTE: This is a system-generated payslip.', 0, 1, 'C', true);

  // Footer details
  $pdf->SetY(-50); // Position footer 50mm from the bottom
  $pdf->SetFont('dejavusans', '', 8);
  $pdf->Cell(0, 8, 'Registered office: Qineos Software Private Limited', 0, 1, 'C');
  $pdf->Cell(0, 8, 'Location: India, Karnataka', 0, 1, 'C');
  $pdf->Cell(0, 8, 'Contact Info: info@qineos.com', 0, 1, 'C');


  // Save the PDF to the filepath
  $pdf->Output($filepath, 'F');

  // Return the filepath after generation
  return $filepath;
}
if (isset($_POST['generate_payslip'])) {
    try {
        $empname = $_POST['empname'];
        $empid = $_POST['empid'];
        $designation = $_POST['designation'];
        $doj = $_POST['doj'];
        $payperiod = $_POST['payperiod'];
        $paydate = $_POST['paydate'];
        $totalnet = $_POST['totalnet'];
        $paiddays = $_POST['paiddays'];
        $lop = $_POST['lop'];
        $account_number = $_POST['account_number'];
        $basicsalary = $_POST['basicsalary'];
        $epf = $_POST['epf'];
        $hra = $_POST['hra'];
        $fa = $_POST['fa'];
        $gross = $_POST['gross'];
        $totaldeduction = $_POST['totaldeduction'];
  
        // Handle logo upload
        if (!empty($_FILES['logo']['name'])) {
            $logoPath = 'uploads/' . basename($_FILES['logo']['name']);
            move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
        } else {
            // Use a default logo path if no logo is uploaded
            $logoPath = 'default_logo.png'; // Replace with your default logo path
        }
  
        // Generate the PDF and get the file path
        $pdfPath = generatePDF(
            $empid,
            $designation,
            $doj,
            $payperiod,
            $paydate,
            $totalnet,
            $paiddays,
            $lop,
            $account_number,
            $basicsalary,
            $epf,
            $hra,
            $fa,
            $gross,
            $totaldeduction,
            $logoPath
        );

        // Prepare SQL statement to insert data into payslip table
        $stmt = $conn->prepare("
            INSERT INTO payslip (
                empname,
                empid,
                designation,
                doj,
                payperiod,
                paydate,
                totalnet,
                paiddays,
                lop,
                account_number,
                basicsalary,
                epf,
                hra,
                fa,
                gross,
                totaldeduction,
                logoPath,
                filePath
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
  
        // Bind parameters to the statement
        $stmt->bindParam(1, $empname);
        $stmt->bindParam(2, $empid);
        $stmt->bindParam(3, $designation);
        $stmt->bindParam(4, $doj);
        $stmt->bindParam(5, $payperiod);
        $stmt->bindParam(6, $paydate);
        $stmt->bindParam(7, $totalnet);
        $stmt->bindParam(8, $paiddays);
        $stmt->bindParam(9, $lop);
        $stmt->bindParam(10, $account_number);
        $stmt->bindParam(11, $basicsalary);
        $stmt->bindParam(12, $epf);
        $stmt->bindParam(13, $hra);
        $stmt->bindParam(14, $fa);
        $stmt->bindParam(15, $gross);
        $stmt->bindParam(16, $totaldeduction);
        $stmt->bindParam(17, $logoPath);
        $stmt->bindParam(18, $pdfPath);
  
        // Execute the statement
        $stmt->execute();

        // Redirect to manage-payslip.php
        header('Location: manage-payslip.php');
        exit();
  
    } catch (Exception $e) {
        // Handle exception (you might want to log it or show an error message)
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
                            <div class="user-profile pull-right" style="display: flex; align-items: center; gap: 10px;">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar"
                                    style="width: 40px; height: 40px; border-radius: 50%;">
                                <a href="index.php" class="btn btn-primary" style="background-color: #8914fe;border-color: #8914fe;">Log Out</a>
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
                                                        $sql = "SELECT EmpID, FirstName, LastName, Doj, Department, Gender, EmailId, Phonenumber, PAN FROM tblemployees";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                        if ($query->rowCount() > 0) {
                                                            foreach ($results as $result) { ?>
                                                                <option value="<?php echo htmlentities($result->EmpID); ?>"
                                                                    data-firstname="<?php echo htmlentities($result->FirstName); ?>"
                                                                    data-lastname="<?php echo htmlentities($result->LastName); ?>"
                                                                    data-dateofjoining="<?php echo htmlentities($result->Doj); ?>"
                                                                    data-department="<?php echo htmlentities($result->Department); ?>"
                                                                    data-gender="<?php echo htmlentities($result->Gender); ?>"
                                                                    data-workmail="<?php echo htmlentities($result->EmailId); ?>"
                                                                    data-personalmail="<?php echo htmlentities($result->EmailId); ?>"
                                                                    data-mobilenumber="<?php echo htmlentities($result->Phonenumber); ?>"
                                                                    data-pan="<?php echo htmlentities($result->PAN); ?>">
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
                                                    <input type="text" id="department"  name="department" class="form-control" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="gender" class="col-form-label">Gender</label>
                                                    <input type="text" id="gender" class="form-control" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-form-label">Designation</label>
                                                    <select class="custom-select" name="designation" autocomplete="off">
                                                        <option>Choose..</option>
                                                        <option value="Accounts & Admin">Accounts & Admin</option>
                                                        <option value="Administrative Executive">Administrative Executive
                                                        </option>
                                                        <option value="Android Developer">Android Developer</option>
                                                        <option value="Digital Marketing">Digital Marketing</option>
                                                        <option value="Senior Android Developer">Senior Android Developer
                                                        </option>
                                                        <option value="Web Developer">Web Developer</option>
                                                    </select>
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
                                                    <input type="month" id="payperiod" name="payperiod"
                                                        class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="paydate" class="col-form-label">Pay Date</label>
                                                    <input type="date" id="paydate" name="paydate" class="form-control"
                                                        readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="annual-ctc" class="col-form-label">Annual CTC &nbsp;&nbsp;
                                                        <span class="suffix">₹ &nbsp; per year</span></label>
                                                    <span class="currency-symbol"></span><span style="color: red;"></span>
                                                    <input type="number" id="annual_ctc" class="form-control"
                                                        name="annual_ctc" value="0" required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="basicsalary" class="col-form-label">Basic Salary</label>
                                                    <input type="text" id="basicsalary" name="basicsalary"
                                                        class="form-control" oninput="CalculateGrossEarnings()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="hra" class="col-form-label">House Rent Allowance</label>
                                                    <input type="text" id="hra" name="hra" class="form-control"
                                                        oninput="CalculateGrossEarnings()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="fa" class="col-form-label">Fixed Amount</label>
                                                    <input type="text" id="fa" name="fa" class="form-control"
                                                        oninput="CalculateGrossEarnings()">
                                                </div>

                                                <div class="form-group">
                                                    <label for="cost_to_comp" class="col-form-label">Cost To Company</label>
                                                    <input type="text" id="cost_to_comp" name="cost_to_comp"
                                                        class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="gross" class="col-form-label">Gross Earnings</label>
                                                    <input type="text" id="gross" name="gross" class="form-control" readonly>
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
                                                    <label for="dob" class="col-form-label">Date of Birth</label>
                                                    <input type="date" id="dob" name="dob" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="age" class="col-form-label">Age</label>
                                                    <input type="text" id="age" name="age" class="form-control" readonly>
                                                </div>

                                                <!-- <div class="form-group">
                                                    <label for="father" class="col-form-label">Father's Name</label>
                                                    <input type="text" id="father" name="father" class="form-control">
                                                </div> -->

                                                <div class="form-group">
                                                    <label for="pan" class="col-form-label">PAN</label>
                                                    <input type="text" id="pan" name="pan" class="form-control"
                                                        maxlength="10">
                                                </div>

                                                <div class="form-group">
                                                    <label for="address" class="col-form-label">Residential Address</label>
                                                    <input type="text" id="address" name="address" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="city" class="col-form-label">City</label>
                                                    <input type="text" id="city" name="city" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="state" class="col-form-label">State</label>
                                                    <input type="text" id="state" name="state" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="pincode" class="col-form-label">Pincode</label>
                                                    <input type="text" id="pincode" name="pincode" class="form-control">
                                                </div>


                                                <br><br>
                                                <h6 class="header-sub-title">Payment Informations :</h6>
                                                <div class="form-group">
                                                    <label for="account_holder" class="col-form-label">Account Holder
                                                        Name</label>
                                                    <input type="text" id="account_holder" name="account_holder"
                                                        class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="bank" class="col-form-label">Bank Name</label>
                                                    <input type="text" id="bank" name="bank" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="account_number" class="col-form-label">Account
                                                        Number</label>
                                                    <input type="text" id="account_number" name="account_number"
                                                        class="form-control" maxlength="14">
                                                </div>

                                                <div class="form-group">
                                                    <label for="re_account_number" class="col-form-label">Re-enter Account
                                                        Number</label>
                                                    <input type="text" id="re_account_number" name="re_account_number"
                                                        class="form-control" maxlength="14">
                                                </div>

                                                <div class="form-group">
                                                    <label for="ifsc" class="col-form-label">IFSC</label>
                                                    <input type="text" id="ifsc" name="ifsc" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="account_type" class="col-form-label">Account Type</label>
                                                    <select class="custom-select" name="account_type" autocomplete="off">
                                                        <option>Choose..</option>
                                                        <option value="Current">Current</option>
                                                        <option value="Savings">Savings</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="epf" class="col-form-label">Employee Provident Fund</label>
                                                    <input type="text" id="epf" name="epf" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="totaldeduction" class="col-form-label">Total
                                                        Deduction</label>
                                                    <input type="text" id="totaldeduction" name="totaldeduction"
                                                        class="form-control" readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="totalnet" class="col-form-label">Total Net Payable
                                                        Amount</label>
                                                    <input type="text" id="totalnet" name="totalnet" class="form-control"
                                                        readonly>
                                                </div>

                                                <div class="form-group">
                                                    <label for="paiddays" class="col-form-label">Paid Days</label>
                                                    <input type="text" id="paiddays" name="paiddays" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="lop" class="col-form-label">LOP</label>
                                                    <input type="text" id="lop" name="lop" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label for="logo" class="col-form-label">Upload Company Logo</label>
                                                    <input type="file" id="logo" name="logo" class="form-control"
                                                        accept="image/*" required>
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


        <!-- automatically fetching data from table -->
        <script>
            document.getElementById('empname').addEventListener('change', function () {
                // Get the selected option
                var selectedOption = this.options[this.selectedIndex];

                // Get data attributes from the selected option
                var empID = selectedOption.value;
                var firstName = selectedOption.getAttribute('data-firstname');
                var lastName = selectedOption.getAttribute('data-lastname');
                var dateOfJoining = selectedOption.getAttribute('data-dateofjoining');
                var department = selectedOption.getAttribute('data-department');
                var gender = selectedOption.getAttribute('data-gender');
                var workmail = selectedOption.getAttribute('data-workmail');
                var personalmail = selectedOption.getAttribute('data-personalmail');
                var mobile = selectedOption.getAttribute('data-mobilenumber');
                var pan = selectedOption.getAttribute('data-pan');


                // Populate fields with data
                document.getElementById('empid').value = empID;
                document.getElementById('dateofjoining').value = dateOfJoining;
                document.getElementById('department').value = department;
                document.getElementById('gender').value = gender;
                document.getElementById('workmail').value = workmail;
                document.getElementById('personalmail').value = personalmail;
                document.getElementById('mobilenumber').value = mobile;
                document.getElementById('pan').value = pan;

            });
        </script>


        <!-- getting only month and year -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var today = new Date();
                var year = today.getFullYear();
                var month = String(today.getMonth() + 1).padStart(2, '0'); // `getMonth()` is zero-based
                document.getElementById('payperiod').value = month + '-' + year;
            });
        </script>


        <!-- currentdate -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var today = new Date(); // Create a new Date object for today's date
                var year = today.getFullYear(); // Get the full year (e.g., 2024)
                var month = String(today.getMonth() + 1).padStart(2, '0'); // Get the month (zero-based) and pad with leading zero if needed
                var day = String(today.getDate()).padStart(2, '0'); // Get the day of the month and pad with leading zero if needed

                var currentDate = year + '-' + month + '-' + day; // Format the date as yyyy-mm-dd
                document.getElementById('paydate').value = currentDate; // Set the value of the input field to the current date
            });
        </script>
 <script>

// Calculating gross earnings
function CalculateGrossEarnings() {
// Get values from input fields
var basic = parseFloat(document.getElementById('basicsalary').value) || 0;
var fa = parseFloat(document.getElementById('fa').value) || 0;
var hra = parseFloat(document.getElementById('hra').value) || 0;

// Calculate the gross earnings
var gross = basic + fa + hra;

// Set the balance to the 'gross earnings' input field
document.getElementById('gross').value = gross;

// Trigger total net calculation after updating gross earnings
calculatetotalnet();
}

// Function to calculate and update totalNet
function calculatetotalnet() {
// Get the values from the gross and totalDeduction fields
var gross = parseFloat(document.getElementById('gross').value) || 0;
var totaldeduction = parseFloat(document.getElementById('totaldeduction').value) || 0;

// Calculate totalNet
var totalnet = gross - totaldeduction;

// Update the totalNet field
document.getElementById('totalnet').value = totalnet.toFixed(2);
}

// Add event listeners to input fields
document.getElementById('basicsalary').addEventListener('input', CalculateGrossEarnings);
document.getElementById('hra').addEventListener('input', CalculateGrossEarnings);
document.getElementById('fa').addEventListener('input', CalculateGrossEarnings);

// Attach event listeners to gross and totalDeduction fields to automatically recalculate totalNet
document.getElementById('gross').addEventListener('input', calculatetotalnet);
document.getElementById('totaldeduction').addEventListener('input', calculatetotalnet);

// Add an event listener to the EPF input field to update Total Deduction and recalculate totalNet
document.getElementById('epf').addEventListener('input', function () {
var epfValue = parseFloat(this.value) || 0; // Get the value from the EPF input field
document.getElementById('totaldeduction').value = epfValue; // Set the Total Deduction field to the EPF value

// Trigger total net calculation after updating total deduction
calculatetotalnet();
}); </script>

        <!-- Autofetch the annual ctc to cost to company field-->
        <script>
            document.getElementById('annual_ctc').addEventListener('input', function () {
                var annualCtc = parseFloat(this.value) || 0; // Get the input value or default to 0
                var costToCompany = annualCtc; // Adjust this if any calculation is needed

                document.getElementById('cost_to_comp').value = costToCompany.toFixed(2); // Display with 2 decimal points
            });
        </script>


        <!-- calculating age -->
        <script>
            function calculateAge(dob) {
                var dobDate = new Date(dob);
                var today = new Date();

                var age = today.getFullYear() - dobDate.getFullYear();
                var monthDifference = today.getMonth() - dobDate.getMonth();

                // Check if the birthday hasn't occurred yet this year
                if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < dobDate.getDate())) {
                    age--;
                }

                return age;
            }

            document.getElementById('dob').addEventListener('change', function () {
                var dobValue = this.value;

                if (dobValue) {
                    var age = calculateAge(dobValue);
                    document.getElementById('age').value = age;
                } else {
                    document.getElementById('age').value = ''; // Clear the age field if no DOB is entered
                }
            });
        </script>
        

    </body>

    </html>



