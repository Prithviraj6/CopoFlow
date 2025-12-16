<?php
// Database connection settings
$servername = "localhost"; // Change if using a remote server
$username = "root"; // Default username for MySQL
$password = ""; // Default password for MySQL
$dbname = "project_db"; // Database name

try {
    // Establish the database connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Uncomment to test the connection
    // echo "Database connection successful!";
} catch (PDOException $e) {
    // Handle connection errors
    echo "Connection failed: " . $e->getMessage();
}
?>
