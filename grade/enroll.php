<?php
session_start();
include('config.php');

if (isset($_POST['enroll'])) {
    $student_id = $_SESSION['user']['id'];
    $course_id = $_POST['course_id'];

    $sql = "INSERT INTO enrollments (student_id, course_id) VALUES ('$student_id', '$course_id')";
    $conn->query($sql);

    header("Location: student_dashboard.php");
}
?>
