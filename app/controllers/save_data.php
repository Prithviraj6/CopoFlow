<?php
header("Content-Type: application/json");

// Database credentials
$host = "localhost";
$dbname = "facultydb";
$user = "root";
$password = "";

// Connect to the database
$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]));
}

// Retrieve and decode JSON data
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $questions = isset($_POST['questions']) ? json_decode($_POST['questions'], true) : [];
    $students = isset($_POST['students']) ? json_decode($_POST['students'], true) : [];

    // Store questions data
    if (!empty($questions)) {
        $stmt = $conn->prepare("INSERT INTO questions (question_number, question_text, max_marks, mapped_co, mapped_po) VALUES (?, ?, ?, ?, ?)");

        foreach ($questions as $q) {
            $stmt->bind_param("ssiss", $q['number'], $q['text'], $q['marks'], $q['co'], $q['po']);
            $stmt->execute();
        }
        $stmt->close();
    }

    // Store student marks and calculate averages
    if (!empty($students)) {
        $marksStmt = $conn->prepare("INSERT INTO student_marks (usn, question_number, marks) VALUES (?, ?, ?)");
        $averageStmt = $conn->prepare("INSERT INTO student_averages (usn, average_marks) VALUES (?, ?) ON DUPLICATE KEY UPDATE average_marks = ?");

        $studentAverages = [];

        foreach ($students as $student) {
            $usn = $student['usn'];
            $totalMarks = 0;
            $questionCount = count($student['marks']);

            foreach ($student['marks'] as $index => $mark) {
                $questionNumber = $student['question_numbers'][$index];
                $marksStmt->bind_param("ssd", $usn, $questionNumber, $mark);
                $marksStmt->execute();
                $totalMarks += $mark;
            }

            $average = $questionCount > 0 ? $totalMarks / $questionCount : 0;
            $studentAverages[$usn] = $average;

            // Store average
            $averageStmt->bind_param("sdd", $usn, $average, $average);
            $averageStmt->execute();
        }

        $marksStmt->close();
        $averageStmt->close();
    }

    echo json_encode(["status" => "success", "message" => "Data saved successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}

$conn->close();
?>
