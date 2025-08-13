<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS - Human Resource Management System</title>
    <link rel="stylesheet" href="./user/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-brand">
            <img src="HRMS.png" alt="HRMS Logo">
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <h1>WELCOME TO HRMS</h1>
        <p>Manage employees, payroll, and tasks efficiently</p>

        <div class="btn-container">
            <a href="user/index1.php" class="btn-custom">
                <i class="fas fa-user"></i> Employee/TL Login
            </a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features">
        <h2 class="features-title">OUR CORE FEATURES</h2>

        <div class="feature-box">
            <div class="feature-icon">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="feature-title">Employee Management</div>
            <div class="feature-description">Easily manage employee profiles and documentation in one place.</div>
        </div>

        <div class="feature-box">
            <div class="feature-icon">
                <i class="fas fa-money-check-alt"></i>
            </div>
            <div class="feature-title">Payroll System</div>
            <div class="feature-description">Process salaries and generate payslips automatically.</div>
        </div>

        <div class="feature-box">
            <div class="feature-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="feature-title">Attendance Tracking</div>
            <div class="feature-description">Monitor employee attendance and leave management efficiently.</div>
        </div>

        <div class="feature-box">
            <div class="feature-icon">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="feature-title">Task Management</div>
            <div class="feature-description">Assign and track tasks to improve team productivity.</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; <span id="year">2025</span>Human Resource Management System | Developed By QSPL
    </div>

    <script>
        // Current year for copyright
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>

</html>