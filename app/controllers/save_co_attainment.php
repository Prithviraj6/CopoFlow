<?php
// Database Connection
$host = "localhost";
$username = "root";
$password = "";
$database = "facultydb";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the JSON data from the request
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data)) {
    $stmt = $conn->prepare("INSERT INTO co_attainment (co, question_number, max_marks, total_marks_scored, co_attainment) VALUES (?, ?, ?, ?, ?)");

    foreach ($data as $row) {
        $stmt->bind_param(
            "ssiii",
            $row['co'],
            $row['questionNumber'],
            $row['maxMarks'],
            $row['totalMarksScored'],
            $row['coAttainment']
        );
        $stmt->execute();
    }

    $stmt->close();
    echo json_encode(["message" => "Data saved successfully"]);
} else {
    echo json_encode(["error" => "No data received"]);
}

$conn->close();
?>
