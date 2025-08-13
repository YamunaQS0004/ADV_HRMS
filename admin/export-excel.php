<?php
// Database connection
include('../admin/includes/dbconn.php');

// Set the filename for the download
$filename = "Cumulative Salary Statement " . date('M-Y') . ".csv";

// Set headers to prompt download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Open output stream for writing
$output = fopen('php://output', 'w');

// Output column headings
fputcsv($output, ['Sl No', 'Emp ID','Emp Name', 'Working Mail', 'Designation', 'TotalNet Salary']);

// Fetch data from the employee_payroll table
$sql = "SELECT empid, workmail,empname, department, totalnet FROM payslip"; 
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

$cnt = 1;
$totalTotalNetSalary = 0; // Initialize total totalTotalNetSalary salary variable

if ($query->rowCount() > 0) {
    foreach ($results as $result) { 
        $totalTotalNetSalary += $result->totalnet; // Accumulate totalTotalNetSalary salary
        // Output each row to the CSV
        fputcsv($output, [
            $cnt,
            $result->empid,
            $result->empname,
            $result->workmail,
            $result->department,
            number_format($result->totalnet, 2)
        ]);
        $cnt++;
    }
}

// Output total salary row
fputcsv($output, ['', '', '','', 'Total Net Salary', number_format($totalTotalNetSalary, 2)]);

// Close output stream
fclose($output);
exit();
?>
