<footer>
    <div class="footer-area">
        <p>&copy; <span id="year">2025</span> Human Resource Management System | Developed By 
            <?php
            // Database connection
            $conn = new mysqli("localhost", "root", "", "hrmsdb");

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch org_name from organization_setup table
            $sql = "SELECT org_name FROM organization_setup LIMIT 1";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo htmlspecialchars($row['org_name']); // Output org_name safely
            } else {
                echo "QSPL"; // Default name if no record is found
            }

            $conn->close();
            ?>
        </p>
    </div>

    <script>
        // Update the current year dynamically
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</footer>