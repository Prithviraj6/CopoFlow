<?php
include '../../config/config.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = $_POST['courseId']; // Get course_id from the form
    $academic_year = $_POST['academicYear'];
    $course_name = $_POST['courseName'];
    $credits = $_POST['credits'];
    $semester = $_POST['semester'];
    $division = $_POST['division'];

    // Update course data in the database
    $sql = "UPDATE courses 
            SET academic_year = '$academic_year', 
                course_name = '$course_name', 
                credits = '$credits', 
                semester = '$semester', 
                division = '$division' 
            WHERE course_id = '$course_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../../public/Faculty Dashboard.html?update=success");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
