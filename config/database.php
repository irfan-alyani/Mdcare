<?php
// MEDCARE+ database connection.
// Update these values for your AWS MySQL database before deployment.
$host = "localhost";
$username = "medcare_user";
$password = "CHANGE_THIS_TO_YOUR_DB_PASSWORD";
$database = "medcare_db";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    error_log("MEDCARE+ database connection failed: " . $conn->connect_error);
    http_response_code(500);
    die("Database connection failed. Please check the server configuration.");
}

$conn->set_charset("utf8mb4");
?>
