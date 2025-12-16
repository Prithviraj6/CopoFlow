<?php
// Database connection
$host = 'localhost';
$user = 'root'; // Your database username
$password = ''; // Your database password
$dbname = 'facultydb';

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from POST request
$academicYear = $_POST['academicYear'];
$courseName = $_POST['courseName'];
$credits = $_POST['credits'];
$semester = $_POST['semester'];
$division = $_POST['division'];

// Insert data into database
$sql = "INSERT INTO courses (academic_year, course_name, credits, semester, division)
        VALUES ('$academicYear', '$courseName', $credits, '$semester', '$division')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Course saved successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
}

$conn->close();
?>
