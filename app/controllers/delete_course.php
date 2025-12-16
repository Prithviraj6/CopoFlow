
echo "<td>
  <button class='view-btn' onclick='openCOPOModal(this)'>Attach CO/PO</button>
  <button class='view-btn' onclick='editCourse(this)'>Edit</button>
  <form action='delete_course.php' method='POST' style='display:inline;'>
    <input type='hidden' name='id' value='{$row['id']}'>
    <button class='view-btn delete-btn' type='submit'>Delete</button>
  </form>
</td>";
<?php
include '../../config/config.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = $_POST['id']; // Get course_id from the form

    // Delete the course from the database
    $sql = "DELETE FROM courses WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../../public/Faculty Dashboard.html?delete=success");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>

