<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "facultydb";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the POST request
$assessment = $_POST['assessment'];
$totalStudents = $_POST['totalStudents'];
$totalMarks = $_POST['totalMarks'];

// Insert or update data
$sql = "INSERT INTO assessments (assessment_type, total_students, total_marks) 
        VALUES (?, ?, ?) 
        ON DUPLICATE KEY UPDATE 
        total_students = VALUES(total_students), 
        total_marks = VALUES(total_marks)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $assessment, $totalStudents, $totalMarks);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>

