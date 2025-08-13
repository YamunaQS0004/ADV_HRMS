<?php
// Start PHP processing when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $org_name = trim($_POST['org_name']);
    $num_employees = trim($_POST['num_employees']);
    $gst_in = trim($_POST['gst_in']);
    $reg_number = trim($_POST['reg_number']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $fax = !empty(trim($_POST['fax'])) ? trim($_POST['fax']) : null;
    $address1 = trim($_POST['address1']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $address2 = trim($_POST['address2']);
    $zipcode = trim($_POST['zipcode']);
    $nation = trim($_POST['nation']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $org_start_date = trim($_POST['org_start_date']);

    // Handling file upload
    $logo_path = "";
    if (!empty($_FILES['company_logo']['name'])) {
        $upload_folder = "company_logo/";
        $upload_dir = __DIR__ . '/../' . $upload_folder;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES['company_logo']['name']);
        $full_upload_path = $upload_dir . $file_name;
        $logo_path = $upload_folder . $file_name;

        if (!move_uploaded_file($_FILES['company_logo']['tmp_name'], $full_upload_path)) {
            echo "<script>alert('File upload failed.');</script>";
            $logo_path = "";
        }
    }

    // Database connection
    $conn = new mysqli("localhost", "root", "", "hrmsdb");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check for duplicate values in org_name, gst_in, reg_number, phone, and email
    $check_sql = "SELECT COUNT(*) FROM organization_setup WHERE org_name = ? OR gst_in = ? OR reg_number = ? OR phone = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("sssss", $org_name, $gst_in, $reg_number, $phone, $email);
    $check_stmt->execute();
    $check_stmt->bind_result($count);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($count > 0) {
        echo "<script>alert('Duplicate values are not allowed! Organization Name, GSTIN, Registration Number, Phone, or Email already exists.'); window.history.back();</script>";
    } else {
        // Insert into the database
        $sql = "INSERT INTO organization_setup (org_name, num_employees, gst_in, reg_number, phone, email, fax, address1, city, state, address2, zipcode, nation, company_logo,username,password,org_start_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisssssssssssssss", $org_name, $num_employees, $gst_in, $reg_number, $phone, $email, $fax, $address1, $city, $state, $address2, $zipcode, $nation, $logo_path, $username, $hashed_password, $org_start_date);

        if ($stmt->execute()) {
            echo "<script>alert('Organization details updated successfully!'); window.location.href='organization_setup.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }

        $stmt->close();
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Setup</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, rgb(217, 148, 244), rgb(133, 202, 248));
            color: white;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Ensures full height but allows scrolling */
        }

        .container {
            max-width: 950px;
            background: rgb(85, 4, 117);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
            box-sizing: border-box;
            min-height: 70vh;
            /* Fix for mobile layout */
            overflow-y: auto;
            /* Enables scrolling if needed */
        }

        /* Responsive Fix */
        @media (max-width: 768px) {
            .container {
                min-height: auto;
                /* Removes unnecessary height restriction */
            }

            body {
                align-items: flex-start;
                /* Ensures the form starts from the top */
                padding: 10px;
            }
        }


        .header {
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #fff;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: space-between;
        }

        /* Default: Desktop 3-column layout */
        .form-group {
            display: flex;
            flex-direction: column;
            width: 30%;
            min-width: 200px;
            /* Prevents items from being too small */
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .form-group input {
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.8);
            color: #333;
            font-size: 16px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
            width: 100%;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            color: white;
            transition: 0.3s ease-in-out;
        }

        .btn-update {
            background-color: #3498db;
        }

        .btn-cancel {
            background-color: #e74c3c;
        }

        /* Link Styles */
        .text-muted {
            text-align: center;
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-top: 20px;
        }

        .text-muted a {
            color: rgb(241, 240, 234);
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            transition: color 0.3s ease-in-out;
        }

        .text-muted a:hover {
            color: #3498db;
            text-decoration: underline;
        }

        .text-muted i {
            margin-right: 315px;
        }

        /* Responsive Design for Tablets */
        @media (max-width: 1024px) {
            .container {
                max-width: 90%;
            }

            .form-group {
                width: 45%;
                /* 2-column layout */
            }
        }

        /* Responsive Design for Mobile */
        @media (max-width: 768px) {
            .form-group {
                width: 100%;
                /* 1-column layout */
            }

            .buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }

        /* Small Mobile Screens */
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }

            .text-muted a {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">General Information for Organization Setup</div>
        <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()" autocomplete="off"> <!-- Added enctype -->
            <div class="form-group">
                <label>Organization Name:</label>
                <input type="text" id="org_name" name="org_name" placeholder="Enter Organization Name" required>
            </div>
            <div class="form-group">
                <label>Company Logo:</label>
                <input type="file" name="company_logo" accept="image/*">
            </div>
            <div class="form-group">
                <label>Number of Employees:</label>
                <input type="number" id="num_employees" name="num_employees" placeholder="Enter Number of Employees" required>
            </div>
            <div class="form-group">
                <label>GST IN:</label>
                <input type="text" id="gst_in" name="gst_in" placeholder="Enter GST IN  or NA" required>
                <small id="gst_error" style="color: red;"></small> <!-- Error Message -->
            </div>
            <div class="form-group">
                <label>MCA Registration Number:</label>
                <input type="text" id="reg_number" name="reg_number" placeholder="Enter Registration Number" required>
            </div>
            <div class="form-group">
                <label>Phone:</label>
                <input type="text" id="phone" name="phone" placeholder="Enter Phone Number" required>
                <small id="phone_error" style="color: red;"></small> <!-- Error Message -->
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter Email Address" required>
                <small id="email_error" style="color: red;"></small> <!-- Error Message -->
            </div>
            <div class="form-group">
                <label>Fax:</label>
                <input type="text" id="fax" name="fax" placeholder="Enter Fax Number">
            </div>
            <div class="form-group">
                <label>Address 1:</label>
                <input type="text" id="address1" name="address1" placeholder="Enter Address 1" required>
            </div>
            <div class="form-group">
                <label>City:</label>
                <input type="text" id="city" name="city" placeholder="Enter City" required>
            </div>
            <div class="form-group">
                <label>State/Province:</label>
                <input type="text" id="state" name="state" placeholder="Enter State/Province" required>
            </div>
            <div class="form-group">
                <label>Address 2:</label>
                <input type="text" id="address2" name="address2" placeholder="Enter Address 2" required>
            </div>
            <div class="form-group">
                <label>Zipcode:</label>
                <input type="text" id="zipcode" name="zipcode" placeholder="Enter Zipcode" required>
                <small id="zipcode_error" style="color: red;"></small> <!-- Error Message -->
            </div>
            <div class="form-group">
                <label>Nation:</label>
                <input type="text" id="nation" name="nation" placeholder="Enter Nation" required>
            </div>
            <div class="form-group">
                <label>Organization Start Date:</label>
                <input type="date" id="org_start_date" name="org_start_date" placeholder="Enter Password" autocomplete="off" required>
                <small id="org_start_date_error" style="color: red;"></small>
            </div>
            <div class="form-group">
                <label>UserName:</label>
                <input type="text" id="username" name="username" placeholder="Enter UserName" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter Password" autocomplete="off" required>
                <small id="password_error" style="color: red;"></small>
            </div>
            <div class="form-group">
            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-update">Update</button>
                <button type="button" class="btn btn-cancel" onclick="clearFields()">Cancel</button>
            </div>
            <p class="text-muted" style="text-align: center;">
                <a href="organization_setup.php"><i class="ti-arrow-left"></i> Have an account? Go to Dashboard</a>


        </form>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("gst_in").addEventListener("input", validateGST);
            document.getElementById("email").addEventListener("input", validateEmail);
            document.getElementById("phone").addEventListener("input", validatePhone);
            document.getElementById("zipcode").addEventListener("input", validateZipcode);
        });

        // GST Validation
        function validateGST() {
            let gstInput = document.getElementById("gst_in");
            let gstPattern = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[0-9]{1}[A-Z]{1}[0-9]{1}$/;
            let errorElement = document.getElementById("gst_error");

            let gstValue = gstInput.value.trim().toUpperCase(); // Convert to uppercase for consistency

            if (gstValue === "" || gstValue === "NA") {
                errorElement.textContent = ""; // Allow empty or "NA" without error
            } else if (!gstPattern.test(gstValue)) {
                errorElement.textContent = "Invalid GSTIN format (Example: 22AAAAA0000A1Z5)";
            } else {
                errorElement.textContent = "";
            }
        }


        // Email Validation
        function validateEmail() {
            let emailInput = document.getElementById("email");
            let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            let errorElement = document.getElementById("email_error");

            if (emailInput.value.trim() === "") {
                errorElement.textContent = ""; // Hide error if empty
            } else if (!emailPattern.test(emailInput.value.trim())) {
                errorElement.textContent = "Invalid email format";
            } else {
                errorElement.textContent = "";
            }
        }

        // Phone Validation
        function validatePhone() {
            let phoneInput = document.getElementById("phone");
            let phonePattern = /^[0-9]{10}$/;
            let errorElement = document.getElementById("phone_error");

            if (phoneInput.value.trim() === "") {
                errorElement.textContent = ""; // Hide error if empty
            } else if (!phonePattern.test(phoneInput.value.trim())) {
                errorElement.textContent = "Phone number must be 10 digits";
            } else {
                errorElement.textContent = "";
            }
        }

        // Zipcode Validation
        function validateZipcode() {
            let zipcodeInput = document.getElementById("zipcode");
            let zipcodePattern = /^[0-9]{5,6}$/;
            let errorElement = document.getElementById("zipcode_error");

            if (zipcodeInput.value.trim() === "") {
                errorElement.textContent = ""; // Hide error if empty
            } else if (!zipcodePattern.test(zipcodeInput.value.trim())) {
                errorElement.textContent = "Zipcode must be 5 or 6 digits";
            } else {
                errorElement.textContent = "";
            }
        }

        function validatePassword() {
            let passwordInput = document.getElementById("password");
            let passwordPattern = /^(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
            let errorElement = document.getElementById("password_error");
            if (passwordInput.value.trim() === "") {
                errorElement.textContent = ""; // Hide error if empty
            } else if (!passwordPattern.test(passwordInput.value.trim())) {
                errorElement.textContent = "Password must be at least 8 characters long and contain at least one special character.";
            } else {
                errorElement.textContent = "";
            }
        }

        // Prevent Form Submission if Validation Fails
        function validateForm() {
            validateGST();
            validateEmail();
            validatePhone();
            validateZipcode();
            validatePassword();

            let errors = document.querySelectorAll("small:not(:empty)");
            return errors.length === 0; // If there are no error messages, allow submission
        }


        function clearFields() {
            document.querySelectorAll("input").forEach(input => input.value = "");
            document.querySelectorAll("small").forEach(error => error.textContent = "");
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>