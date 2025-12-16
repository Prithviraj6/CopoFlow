<?php
include '../../config/config.php'; // Include the database connection

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $faculty_id = $_POST['faculty_id'];  // Assuming faculty is logged in
    $academic_year = $_POST['academicYear'];
    $course_name = $_POST['courseName'];
    $credits = $_POST['credits'];
    $semester = $_POST['semester'];
    $division = $_POST['division'];

    // Prepare the SQL query to insert the course data into the database
    $sql = "INSERT INTO courses (faculty_id, academic_year, course_name, credits, semester, division)
            VALUES ('$faculty_id', '$academic_year', '$course_name', '$credits', '$semester', '$division')";

    // Check if the query executed successfully
    if ($conn->query($sql) === TRUE) {
        // Redirect back to the dashboard or show a success message
        header("Location: ../../public/Faculty Dashboard.html?success=true");
        exit();
    } else {
        // Show an error message if insertion fails
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
