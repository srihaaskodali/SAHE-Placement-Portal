<?php
/**
 * Database Configuration
 * Syllabus Compliant: PHP + MySQL
 */

// Database credentials (default for XAMPP/WAMP)
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'placement_portal');

// Attempt to connect to MySQL database server
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, "", 3308);

// Check connection
if ($conn->connect_error) {
    die("ERROR: Could not connect. " . $conn->connect_error);
}

// Make sure DB exists and select it
$dbExists = $conn->select_db(DB_NAME);
if (!$dbExists) {
    $conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $conn->select_db(DB_NAME);
}

// Check if tables are created (using USERS as reference)
$tableCheck = $conn->query("SHOW TABLES LIKE 'USERS'");
if ($tableCheck && $tableCheck->num_rows == 0) {
    // Database schema is not initialized, run the SQL script
    $sqlScriptPath = __DIR__ . '/../database.sql';
    if (file_exists($sqlScriptPath)) {
        $sqlScript = file_get_contents($sqlScriptPath);
        if ($conn->multi_query($sqlScript)) {
            // Free multi_query results to avoid synchronization errors
            do {
                if ($res = $conn->store_result()) {
                    $res->free();
                }
            } while ($conn->more_results() && $conn->next_result());
        } else {
            die("ERROR: Could not initialize database. " . $conn->error);
        }
    }
}

// Check if dummy data needs to be populated
$dataCheck = $conn->query("SELECT COUNT(*) as count FROM USERS");
if ($dataCheck) {
    $row = $dataCheck->fetch_assoc();
    if ($row['count'] == 0) {
        // Insert dummy Company
        $conn->query("INSERT INTO COMPANY (company_name, company_mail, company_address) VALUES ('Tech Innovations Inc', 'hr@techinnovations.com', '123 Tech Park, Innovation City')");
        $companyId = $conn->insert_id;
        
        // Insert dummy HR
        $conn->query("INSERT INTO USERS (first_name, last_name, email, password, userType) VALUES ('Alice', 'HR Manager', 'hr@demo.com', 'hrpass123', 'hr')");
        $hrUserId = $conn->insert_id;
        $conn->query("INSERT INTO HRS (user_id, company_id) VALUES ($hrUserId, $companyId)");
        
        // Insert dummy Student
        $conn->query("INSERT INTO USERS (first_name, last_name, email, password, userType) VALUES ('Bob', 'Student', 'student@demo.com', 'studentpass123', 'student')");
        $studentUserId = $conn->insert_id;
        $conn->query("INSERT INTO STUDENTS (user_id, CGPA, backlogs, skills) VALUES ($studentUserId, 8.50, 0, 'PHP, MySQL, JavaScript')");
    }
}

// Set charset to utf8mb4 for better compatibility
$conn->set_charset("utf8mb4");
?>
