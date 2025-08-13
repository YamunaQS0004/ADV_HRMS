<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../admin/includes/dbconn.php";

// Check if there's a database connection issue
if (!$dbh) {
    die("Database connection failed.");
}

// Check if the table exists using PDO
$table_check = $dbh->prepare("SHOW TABLES LIKE 'tblemployees' ");
$table_check->execute();

if ($table_check->rowCount() == 0) {
    die("Error: The table 'tblemployees' does not exist in the database.");
}

// Check if session is active
if (!isset($_SESSION["alogin"]) || strlen($_SESSION["alogin"]) == 0) {
    header("location:index.php");
    exit();
} else {
    echo "Session active. Proceeding...";
}

// AJAX handler for department filtering
if (isset($_POST['ajax']) && $_POST['ajax'] == 'true') {
    $departmentFilter = isset($_POST['department']) ? $_POST['department'] : null;
    $employees = getEmployees($dbh, $departmentFilter);

    // Return the HTML table rows only
    echo generateEmployeeTableRows($employees);
    exit; // Stop further processing
}

// Function to fetch all departments
function getAllDepartments($dbh)
{
    try {
        $sql = "SELECT id, DepartmentName FROM tbldepartments ORDER BY DepartmentName";
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error fetching departments: " . $e->getMessage() . "</div>";
        return [];
    }
}

// Get all departments
$departments = getAllDepartments($dbh);

// Function to fetch employees by department (or all if none selected)
function getEmployees($dbh, $departmentFilter = null)
{
    try {
        $sql = "SELECT EmpId, FirstName, LastName, EmailId, Doj, Department, Phonenumber FROM tblemployees WHERE Status = 1";

        if ($departmentFilter) {
            $sql .= " AND TRIM(Department) = TRIM(:department) ";
            $stmt = $dbh->prepare($sql);
            $stmt->bindParam(':department', $departmentFilter, PDO::PARAM_STR);
        } else {
            $stmt = $dbh->prepare($sql);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error in SELECT query: " . $e->getMessage() . "</div>";
        return [];
    }
}

// Function to generate employee table rows
function generateEmployeeTableRows($employees)
{
    $html = '';
    if (!empty($employees)) {
        foreach ($employees as $row) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($row['EmpId']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['FirstName']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['LastName']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['EmailId']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['Doj']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['Department']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['Phonenumber']) . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="7">No employees found</td></tr>';
    }
    return $html;
}

// Set department filter if provided in normal request
$departmentFilter = isset($_POST['department']) && !isset($_POST['ajax']) ? $_POST['department'] : null;

// Get employees based on filter for initial page load
$employees = getEmployees($dbh, $departmentFilter);



// AJAX handler for payroll data filtering
if (isset($_GET['action']) && $_GET['action'] == 'get_payroll_data') {
    $payPeriod = isset($_GET['payperiod']) ? $_GET['payperiod'] : null;
    $payrollData = getPayrollData($dbh, $payPeriod);
    echo generatePayrollTableRows($payrollData);
    exit;
}

// Function to fetch payroll data
function getPayrollData($dbh, $payPeriod = null)
{
    try {
        $sql = "SELECT 
                    p.EmpID, 
                    CONCAT(e.FirstName, ' ', e.LastName) AS EmployeeName,
                    e.Department,
                    p.payperiod AS PayPeriod,
                    p.paydate AS PayDate,
                    p.totalnet
                FROM payslip p
                JOIN tblemployees e ON p.EmpID = e.EmpId";

        $params = [];

        if ($payPeriod && $payPeriod !== '') {
            $sql .= " WHERE p.payperiod = ?";
            $params[] = $payPeriod;
        }

        $sql .= " ORDER BY p.payperiod DESC, e.Department, EmployeeName";

        $stmt = $dbh->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error fetching payroll data: " . $e->getMessage() . "</div>";
        return [];
    }
}

// Function to generate payroll table rows
function generatePayrollTableRows($payrollData)
{
    $html = '';
    $totalNetValue = 0;

    if (!empty($payrollData)) {
        foreach ($payrollData as $row) {
            $totalNetValue += $row['totalnet'];
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($row['EmpID']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['EmployeeName']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['Department']) . '</td>';
            $html .= '<td>' . date("F Y", strtotime($row['PayPeriod'])) . '</td>';
            $html .= '<td>' . date('d-m-Y', strtotime($row['PayDate'])) . '</td>';
            $html .= '<td>' . number_format($row['totalnet'], 2) . '</td>';
            $html .= '</tr>';
        }

        $html .= '<tr>';
        $html .= '<td colspan="5" style="text-align: right; font-weight: bold;">Total Value:</td>';
        $html .= '<td style="font-weight: bold;">' . number_format($totalNetValue, 2) . '</td>';
        $html .= '</tr>';
    } else {
        $html = '<tr><td colspan="6" class="text-center">No payroll records found</td></tr>';
    }

    return $html;
}
// Fetch distinct pay periods from the database using PDO
$query = "SELECT DISTINCT payperiod FROM payslip ORDER BY payperiod DESC";
$stmt = $dbh->prepare($query);
$stmt->execute();
$payPeriods = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get initial payroll data for modal
$initialPayrollData = getPayrollData($dbh);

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
    <link rel="stylesheet" href="../admin/assets/css/dashboard_card.css">
    <link rel="stylesheet" href="../admin/assets/css/responsive.css">
    <!-- modernizr css -->
    <script src="../admin/assets/js/vendor/modernizr-2.8.3.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- PDF Generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        .custom-card {
            background-color: #00eaff;
            padding: 20px;
            border-radius: 10px;
            color: black;
            font-weight: 900;
            /* Extra bold */
            font-size: 20px;
            /* Increased font size */
            cursor: pointer;
        }


        .debug-info {
            background-color: #ffeeee;
            padding: 10px;
            border: 1px solid #ff0000;
            margin: 10px 0;
            max-width: 300%;
            /* Ensures it doesn't exceed the parent container */
            box-sizing: border-box;
            /* Includes padding & border inside width */
            overflow: auto;
            /* Prevents content from spilling out */
            word-wrap: break-word;
            /* Ensures long words don't overflow */
        }

        /* Fix for table content going out of the box */
        /* Increase the maximum width for table cells */
        .table td,
        .table th {
            white-space: normal;
            /* Changed from 300% to normal */
            word-wrap: break-word;
            max-width: 200px;
            /* Increased from 150px */
        }

        /* Make the modal wider */
        .modal-lg {
            max-width: 70%;
            /* Increase from the default */
        }

        /* Ensure the table fills the available space */
        .table-responsive {
            width: 100%;
        }

        /* Print styles */
        @media print {
            .no-print {
                display: none;
            }
        }

        #employee-report-content {
            padding: 20px;
        }

        .pdf-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .filter-section {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        /* Loading indicator styles */
        .loading-spinner {
            display: none;
            margin-left: 10px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .employee-count,
        .department-count,
        .leave-count,
        .payroll-count {
            font-size: 30px;
            /* Increased size */
            font-weight: bold;
            color: black;
            display: inline-block;
            /* Ensures consistent size */
            min-width: 30px;
            /* Adds a minimum width for numbers like 8 */
            text-align: center;
        }

        .employee-count+span,
        .department-count+span,
        .leave-count+span,
        .payroll-count+span {
            font-size: 30px;
            /* Adjust size for text labels */
            font-weight: 600;
            /* Slightly bold */
            color: #333;
            /* Darker shade for contrast */
        }
    </style>
</head>

<body>
    <div class="page-container">
        <!-- sidebar menu area start -->
        <div class="sidebar-menu">
            <div class="sidebar-header">
                <?php include "../admin/includes/logo.php"; ?>
            </div>
            <div class="main-menu">
                <div class="menu-inner">
                    <?php
                    $page = "dashboard";
                    include "../admin/includes/admin-sidebar.php";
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
                            <?php include "../admin/includes/admin-notification.php"; ?>
                        </ul>
                        <!-- notification ends -->
                    </div>
                </div>
            </div>
            <!-- header area end -->
            <!-- page title area start -->
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                            <h4 class="page-title pull-left">Reports</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="dashboard.php">Home</a></li>
                                <li><span>Report Dashboard</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 clearfix">
                        <div class="user-profile pull-right" style="display: flex; align-items: center; gap: 10px;">
                            <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar"
                                style="width: 40px; height: 40px; border-radius: 50%;">
                            <a href="logout.php" class="btn btn-primary" style="background-color: #8914fe;border-color: #8914fe;">Log Out</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- page title area end -->
            <div class="main-content-inner">

                <!-- Debug info area start -->
                <?php if (isset($_GET['debug'])): ?>
                    <div class="debug-info">
                        <h4>Database Connection Debug Info</h4>
                        <?php
                        // Display database connection info
                        echo "<p>Connection Status: " . ($dbh ? "Connected" : "Not Connected") . "</p>";

                        try {
                            // Check if the table exists and display its structure using PDO
                            $table_structure = $dbh->prepare("DESCRIBE tblemployees");
                            $table_structure->execute();
                            $columns = $table_structure->fetchAll(PDO::FETCH_ASSOC);

                            if ($columns) {
                                echo "<p>Table Structure:</p><ul>";
                                foreach ($columns as $field) {
                                    echo "<li>{$field['Field']} - {$field['Type']}</li>";
                                }
                                echo "</ul>";
                            } else {
                                echo "<p>Error: Unable to retrieve table structure.</p>";
                            }
                        } catch (PDOException $e) {
                            echo "<p>Error: " . $e->getMessage() . "</p>";
                        }
                        ?>
                    </div>
                <?php endif; ?>


                <!-- Debug info area end -->

                <!-- sales report area start -->
                <div class="sales-report-area mt-5 mb-5">
                    <div class="container mt-5">
                        <div class="row">
                            <!-- Employee Registered Card -->
                            <div class="col-md-4">
                                <div class="custom-card" data-bs-toggle="modal" data-bs-target="#employeeReportModal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="header-title mb-0" style="font-size: 20px; font-weight: bold;">Registered Employees <i class="fa fa-users"></i></h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php
                                        try {
                                            $sql_count = "SELECT COUNT(*) as total FROM tblemployees WHERE Status = 1 ";
                                            $stmt = $dbh->prepare($sql_count);
                                            $stmt->execute();
                                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                                            $employee_count = $row ? $row['total'] : 0;
                                        } catch (PDOException $e) {
                                            echo "<div class='alert alert-danger'>Error in COUNT query: " . $e->getMessage() . "</div>";
                                            $employee_count = 0;
                                        }
                                        ?>
                                        <span class="employee-count" style="font-size: 30px; color:black;"><?php echo $employee_count; ?></span>
                                        <span>Active Employees</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Departments Card (Placed Beside Employees Card) -->
                            <div class="col-md-4">
                                <div class="custom-card" data-bs-toggle="modal" data-bs-target="#departmentReportModal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="header-title mb-0" style="font-size: 20px; font-weight: bold;">Departments <i class="fa fa-building"></i></h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php
                                        try {
                                            $sql_count = "SELECT COUNT(*) as total FROM tbldepartments ";
                                            $stmt = $dbh->prepare($sql_count);
                                            $stmt->execute();
                                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                                            $department_count = $row ? $row['total'] : 0;
                                        } catch (PDOException $e) {
                                            echo "<div class='alert alert-danger'>Error in COUNT query: " . $e->getMessage() . "</div>";
                                            $department_count = 0;
                                        }
                                        ?>
                                        <span class="department-count" style="font-size: 30px; color:black;"><?php echo $department_count; ?></span>
                                        <span>Total Departments</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="custom-card" data-bs-toggle="modal" data-bs-target="#payrollReportModal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="header-title mb-0" style="font-size: 20px; font-weight: bold;">Employee Payroll <i class="fa fa-money-bill"></i></h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php
                                        try {
                                            $sql_count = "SELECT COUNT(*) as total FROM payslip";
                                            $stmt = $dbh->prepare($sql_count);
                                            $stmt->execute();
                                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                                            $payroll_count = $row ? $row['total'] : 0;
                                        } catch (PDOException $e) {
                                            echo "<div class='alert alert-danger'>Error in COUNT query: " . $e->getMessage() . "</div>";
                                            $payroll_count = 0;
                                        }
                                        ?>
                                        <span class="payroll-count" style="font-size: 30px; color:black;"><?php echo $payroll_count; ?></span>
                                        <span>Total Payslips</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sales-report-area mt-5 mb-5">
                    <div class="container mt-5">
                        <div class="row">
                            <!-- Employee Leaves Card -->
                            <div class="col-md-4">
                                <div class="custom-card" data-bs-toggle="modal" data-bs-target="#employeeLeaveReportModal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="header-title mb-0" style="font-size: 20px; font-weight: bold;">Employee Leaves <i class="fa fa-calendar-alt"></i></h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php
                                        try {
                                            $sql_count = "SELECT COUNT(*) as total 
                                          FROM tblleaves 
                                          WHERE MONTH(fromDate) = MONTH(CURRENT_DATE()) 
                                          AND YEAR(fromDate) = YEAR(CURRENT_DATE())";
                                            $stmt = $dbh->prepare($sql_count);
                                            $stmt->execute();
                                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                                            $leave_count = $row ? $row['total'] : 0;
                                        } catch (PDOException $e) {
                                            echo "<div class='alert alert-danger'>Error in COUNT query: " . $e->getMessage() . "</div>";
                                            $leave_count = 0;
                                        }
                                        ?>
                                        <span class="leave-count" style="font-size: 30px; color:black;"><?php echo $leave_count; ?></span>
                                        <span>Total Leaves</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Employees Bank Details Card -->
                            <div class="col-md-4">
                                <div class="custom-card" data-bs-toggle="modal" data-bs-target="#employeeBankReportModal">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="header-title mb-0" style="font-size: 20px; font-weight: bold;">Employees Bank Details <i class="fa fa-credit-card"></i></h4>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php
                                        try {
                                            // Query to count employees with bank details in the tblemployees table
                                            $sql_bank_count = "SELECT COUNT(*) as total 
                                   FROM tblemployees 
                                   WHERE AccountNumber IS NOT NULL AND AccountNumber!= '' AND Status = 1 ";

                                            // Assuming `bank_account` is the column for bank details
                                            $stmt = $dbh->prepare($sql_bank_count);
                                            $stmt->execute();
                                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                                            $bank_details_count = $row ? $row['total'] : 0;
                                        } catch (PDOException $e) {
                                            echo "<div class='alert alert-danger'>Error in COUNT query: " . $e->getMessage() . "</div>";
                                            $bank_details_count = 0;
                                        }
                                        ?>
                                        <span class="bank-details-count" style="font-size: 30px; color:black;"><?php echo $bank_details_count; ?></span>
                                        <span>Employees with Bank Details</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employee Report Modal -->
                <div class="modal fade" id="employeeReportModal" tabindex="-1" aria-labelledby="employeeReportLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div id="employee-report-content">
                                <div class="pdf-header">
                                    <h3>Employee Registered Reports</h3>
                                    <p>Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
                                    <p id="selectedDepartmentText">
                                        <?php if ($departmentFilter): ?>
                                            Department: <?= htmlspecialchars($departmentFilter) ?>
                                        <?php else: ?>
                                            All Departments
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="modal-body">
                                    <!-- Department Filter -->
                                    <div class="filter-section no-print">
                                        <form id="departmentFilterForm" class="row g-3 align-items-center">
                                            <div class="col-md-6">
                                                <label for="department" class="form-label" style="font-size: 20px; font-weight: bold; margin-right: 10px;">Select Department:</label>
                                                <select class="form-select" id="department" name="department" style="font-size: 16px; padding: 8px; width: 200px;">

                                                    <option value="">All Departments</option>
                                                    <?php foreach ($departments as $dept): ?>
                                                        <option value="<?= htmlspecialchars($dept['DepartmentName']) ?>" <?= ($departmentFilter == $dept['DepartmentName']) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($dept['DepartmentName']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="employeesTable">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>EmpId</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Email</th>
                                                    <th>Date of Joining</th>
                                                    <th>Department</th>
                                                    <th>Phone Number</th>
                                                </tr>
                                            </thead>
                                            <tbody id="employeeTableBody">
                                                <?php echo generateEmployeeTableRows($employees); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" onclick="printEmployeesReport()">
                                    <i class="fa fa-file-pdf-o"></i> Export to PDF
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="modal fade" id="departmentReportModal" tabindex="-1" aria-labelledby="departmentReportLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="departmentReportLabel">Department Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped" id="departmentTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Department Name</th>
                                <th>Department Code</th>
                                <th>Total Employees</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                // Fetch department details along with employee count
                                $sql = "SELECT 
    d.DepartmentName, 
    d.DepartmentCode, 
    COUNT(e.EmpId) AS EmployeeCount
FROM tbldepartments d
LEFT JOIN tblemployees e ON TRIM(e.Department) = TRIM(d.DepartmentName) AND e.Status = 1
GROUP BY d.DepartmentName, d.DepartmentCode";


                                $stmt = $dbh->prepare($sql);
                                $stmt->execute();
                                $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($departments as $row) {
                                    echo "<tr>
                                        <td>{$row['DepartmentName']}</td>
                                        <td>{$row['DepartmentCode']}</td>
                                        <td>{$row['EmployeeCount']}</td>
                                      </tr>";
                                }
                            } catch (PDOException $e) {
                                echo "<tr><td colspan='3' class='text-danger'>Error: " . $e->getMessage() . "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php
    try {
        $sql = "SELECT p.EmpID, CONCAT(e.FirstName, ' ', e.LastName) AS EmployeeName, e.Department, p.PayPeriod, p.PayDate, p.BasicSalary, p.EPF, p.HRA, p.FA, p.Gross, p.TotalDeduction, p.totalnet
            FROM payslip p
            JOIN tblemployees e ON p.EmpID = e.EmpId
            ORDER BY p.PayDate DESC";
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
        $payrollData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error fetching payroll data: ' . $e->getMessage() . '</div>';
    }
    ?>

    <div class="modal fade" id="payrollReportModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="pdf-header text-center">
                        <h3>Employee Payslip Report</h3>
                        <p>Generated on: <?= date('Y-m-d H:i:s') ?></p>
                    </div>

                    <div class="filter-section mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="payperiod" class="form-label">Select Pay Period:</label>
                                <select class="form-select" id="payperiod" name="payperiod">
                                    <option value="">All Periods</option>
                                    <?php foreach ($payPeriods as $period): ?>
                                        <option value="<?= htmlspecialchars($period['payperiod']) ?>">
                                            <?= date("F Y", strtotime($period['payperiod'])) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="paySlipTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Employee Name</th>
                                    <th>Department</th>
                                    <th>Pay Period</th>
                                    <th>Pay Date</th>
                                    <th>Net Pay</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php echo generatePayrollTableRows($initialPayrollData); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="printPaySlip()">
                        <i class="fa fa-file-pdf-o"></i> Export to PDF
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Employee Leave Report Modal -->
    <div class="modal fade" id="employeeLeaveReportModal" tabindex="-1" aria-labelledby="employeeLeaveReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeLeaveReportModalLabel">Employee Leave Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="leaveReportTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Employee Name</th>
                                    <th>CarryForward</th>
                                    <th>CompOff</th>
                                    <th>LOP</th>
                                    <th>Taken Leave</th>
                                    <th>Remaining CL</th>
                                    <th>Remaining EL</th>
                                    <th>BalanceLeave</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    // SQL Query: Fetch employee leave details for the current month only
                                    $sql = "SELECT
                                    e.EmpId AS empid,
                                    e.FirstName,
                                    e.LastName,
                                    SUM(c.CL) AS RemainingCL,
                                    SUM(c.EL) AS RemainingEL,
                                    SUM(c.CarryForward) AS CarryForward,
                                    SUM(c.CompOff) AS CompOff,
                                    SUM(c.BalanceLeave) AS BalanceLeave,
                                    SUM(c.LOP) AS LOP,
                                    GROUP_CONCAT(DISTINCT c.takenleavetype SEPARATOR ', ') AS takenleavetype
                                FROM tblemployees e
                                LEFT JOIN tblcepleaves c ON c.empid = e.EmpId
                                WHERE c.Month = MONTHNAME(CURRENT_DATE())
                                GROUP BY e.EmpId, e.FirstName, e.LastName
                                ORDER BY e.EmpId";


                                    // Prepare and execute the query
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);

                                    // Check if any records were returned
                                    if ($query->rowCount() > 0) {
                                        foreach ($results as $result) {
                                            $employeeName = htmlspecialchars(trim($result->FirstName . ' ' . $result->LastName), ENT_QUOTES, 'UTF-8');
                                            $carryForward = isset($result->CarryForward) ? (float)$result->CarryForward : 0;
                                            $compOff = isset($result->CompOff) ? (float)$result->CompOff : 0;
                                            $LOP = isset($result->LOP) ? (float)$result->LOP : 0;
                                            $takenleavetype = !empty($result->takenleavetype) ? htmlspecialchars($result->takenleavetype) : 'No Leave Taken';
                                            $remainingCL = isset($result->RemainingCL) ? (float)$result->RemainingCL : 0;
                                            $remainingEL = isset($result->RemainingEL) ? (float)$result->RemainingEL : 0;
                                            $balanceLeave = isset($result->BalanceLeave) ? (float)$result->BalanceLeave : 0;
                                ?>
                                            <tr>
                                                <td><?= $employeeName ?></td>
                                                <td><?= $carryForward ?></td>
                                                <td><?= $compOff ?></td>
                                                <td><?= $LOP ?></td>
                                                <td><?= $takenleavetype ?></td>
                                                <td><?= $remainingCL ?></td>
                                                <td><?= $remainingEL ?></td>
                                                <td><?= $balanceLeave ?></td>
                                            </tr>
                                <?php
                                        }
                                    } else {
                                        // No data found for this month
                                        echo '<tr><td colspan="8" class="text-center">No records found for the current month</td></tr>';
                                    }
                                } catch (PDOException $e) {
                                    // Show actual error (for debugging - remove or change in production)
                                    echo '<tr><td colspan="8" class="text-center">Database error: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                                }
                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="printLeaveReport()"> <i class="fa fa-file-pdf-o"></i> Export to PDF
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Employee Bank Report Modal -->
    <div class="modal fade" id="employeeBankReportModal" tabindex="-1" aria-labelledby="employeeBankReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeBankReportModalLabel">Employees Bank Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped" id="employeeBankTable">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Bank Name</th>
                                <th>DOB</th>
                                <th>Gender</th>
                                <th>Account Number</th>
                                <th>PAN</th>
                                <th>Aadhar</th>
                                <th>IFSC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $sql = "SELECT
                EmpId,
                FirstName,
                Bankname,
                DOB,
                Gender,
                AccountNumber,
                PAN,
                Adhaar,
                IFSC
            FROM tblemployees
            WHERE AccountNumber IS NOT NULL AND AccountNumber != '' AND STATUS = 1";

                                $stmt = $dbh->prepare($sql);
                                $stmt->execute();
                                $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if (count($employees) > 0) {
                                    foreach ($employees as $emp) {
                                        $empID = htmlspecialchars($emp['EmpId']);
                                        $empName = htmlspecialchars($emp['FirstName']);
                                        $bankName = htmlspecialchars($emp['Bankname']);
                                        $dob = htmlspecialchars($emp['DOB']);
                                        $gender = htmlspecialchars($emp['Gender']);
                                        $accNo = htmlspecialchars($emp['AccountNumber']);
                                        $pan = htmlspecialchars($emp['PAN']);
                                        $aadhar = htmlspecialchars($emp['Adhaar']);
                                        $ifsc = htmlspecialchars($emp['IFSC']);
                            ?>
                                        <tr>
                                            <td><?= $empID ?></td>
                                            <td><?= $empName ?></td>
                                            <td><?= $bankName ?></td>
                                            <td><?= $dob ?></td>
                                            <td><?= $gender ?></td>
                                            <td><?= $accNo ?></td>
                                            <td><?= $pan ?></td>
                                            <td><?= $aadhar ?></td>
                                            <td><?= $ifsc ?></td>
                                        </tr>
                            <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="9" class="text-center text-danger">No employee bank details found.</td></tr>';
                                }
                            } catch (PDOException $e) {
                                echo '<tr><td colspan="9" class="text-center text-danger">Database Error: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="printEmployeeBankReport()"> <i class="fa fa-file-pdf-o"></i> Export to PDF
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>

        <!-- page container area end -->

        <!-- jQuery first, then bootstrap JS -->
        <script src="../admin/assets/js/vendor/jquery-2.2.4.min.js"></script>
        <script src="../admin/assets/js/popper.min.js"></script>
        <script src="../admin/assets/js/bootstrap.min.js"></script>
        <script src="../admin/assets/js/owl.carousel.min.js"></script>
        <script src="../admin/assets/js/metisMenu.min.js"></script>
        <script src="../admin/assets/js/jquery.slimscroll.min.js"></script>
        <script src="../admin/assets/js/jquery.slicknav.min.js"></script>
        <script src="../admin/assets/js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
        <script>
            $(document).ready(function() {
                // Initialize payroll modal
                $('#payrollReportModal').on('shown.bs.modal', function() {
                    loadPayrollData();
                });

                // Pay period filter change handler
                $('#payperiod').on('change', function() {
                    loadPayrollData();
                });

                function loadPayrollData() {
                    const payPeriod = $('#payperiod').val();

                    $('#paySlipTable tbody').html('<tr><td colspan="6" class="text-center">Loading...</td></tr>');

                    $.ajax({
                        url: window.location.pathname,
                        type: 'GET',
                        data: {
                            action: 'get_payroll_data',
                            payperiod: payPeriod
                        },
                        success: function(response) {
                            $('#paySlipTable tbody').html(response);
                        },
                        error: function() {
                            $('#paySlipTable tbody').html(
                                '<tr><td colspan="6" class="text-center text-danger">Error loading data</td></tr>'
                            );
                        }
                    });
                }

                // [Keep your existing department filter JavaScript code]
            });
        </script>

        <!-- AJAX Filtering and PDF Generation Script -->
        <script>
            $(document).ready(function() {
                // Filter button click handler
                $('#filterButton').on('click', function() {
                    filterEmployees();
                });

                // Department dropdown change handler
                $('#department').on('change', function() {
                    filterEmployees();
                });

                // Clear filter button handler
                $('#clearFilterButton').on('click', function() {
                    $('#department').val('');
                    filterEmployees();
                });

                // Function to filter employees with AJAX
                function filterEmployees() {
                    // Show loading spinner
                    $('#loadingSpinner').show();

                    // Get selected department
                    const department = $('#department').val();

                    // Update department text in report
                    if (department) {
                        $('#selectedDepartmentText').text('Department: ' + department);
                    } else {
                        $('#selectedDepartmentText').text('All Departments');
                    }

                    // AJAX request to get filtered data
                    $.ajax({
                        url: window.location.href, // Current page
                        type: 'POST',
                        data: {
                            department: department,
                            ajax: 'true'
                        },
                        success: function(response) {
                            // Update table body with new data
                            $('#employeeTableBody').html(response);

                            // Hide loading spinner
                            $('#loadingSpinner').hide();

                            // Show/hide clear button based on filter
                            if (department) {
                                if ($('#clearFilterButton').length === 0) {
                                    $('#filterButton').after('<button type="button" id="clearFilterButton" class="btn btn-outline-secondary ms-2"><i class="fa fa-times"></i> Clear</button>');
                                    // Attach event handler to the new button
                                    $('#clearFilterButton').on('click', function() {
                                        $('#department').val('');
                                        filterEmployees();
                                    });
                                }
                            } else {
                                $('#clearFilterButton').remove();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Error: " + error);
                            alert("An error occurred while filtering employees. Please try again.");
                            $('#loadingSpinner').hide();
                        }
                    });
                }
            });

            function printEmployeesReport() {
                const {
                    jsPDF
                } = window.jspdf;
                let doc = new jsPDF();

                // Title
                doc.setFontSize(14);
                doc.text("Employees Report", 14, 10);

                // Capture the table
                doc.autoTable({
                    html: '#employeesTable', // Use the table ID
                    startY: 20,
                    theme: 'grid'
                });

                // Save or Print
                doc.save("Employees_Report.pdf");
            }


            function printPaySlip() {
                const {
                    jsPDF
                } = window.jspdf;
                let doc = new jsPDF();

                // Title
                doc.setFontSize(14);
                doc.text("Employee Payslip", 14, 10);

                // Capture the table
                doc.autoTable({
                    html: '#paySlipTable', // Use the table ID
                    startY: 20,
                    theme: 'grid'
                });

                // Save or Print
                doc.save("Payslip.pdf");
            }


            function printLeaveReport() {
                const {
                    jsPDF
                } = window.jspdf;
                let doc = new jsPDF();

                // Title
                doc.setFontSize(14);
                doc.text("Leave Report", 14, 10);

                // Capture the table
                doc.autoTable({
                    html: '#leaveReportTable', // Use the table ID
                    startY: 20,
                    theme: 'grid'
                });

                // Save or Print
                doc.save("Leave_Report.pdf");
            }

            function printEmployeeBankReport() {
                const {
                    jsPDF
                } = window.jspdf;
                let doc = new jsPDF();

                // Title
                doc.setFontSize(14);
                doc.text("Employee Bank Report", 14, 10);

                // AutoTable from the employee bank table
                doc.autoTable({
                    html: '#employeeBankTable', // Ensure the table has this ID
                    startY: 20,
                    theme: 'grid'
                });

                // Save the PDF
                doc.save("Employee_Bank_Report.pdf");
            }
        </script>
</body>

</html>