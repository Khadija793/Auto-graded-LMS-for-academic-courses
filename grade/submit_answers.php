<?php
session_start();
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user']['id']; // Get logged-in student ID

// Fetch student name from USERS table
$student_query = $conn->prepare("SELECT username FROM users WHERE id = ?");
$student_query->bind_param("i", $student_id);
$student_query->execute();
$student_result = $student_query->get_result();
$student = $student_result->fetch_assoc();
$student_name = $student ? $student['username'] : 'Unknown'; // Fixed this line
$student_query->close();

// Process submitted answers
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($_POST['answers'] as $question_id => $student_answer) {
        $stmt = $conn->prepare("INSERT INTO student_answers (student_id, student_name, question_id, student_answer) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $student_id, $student_name, $question_id, $student_answer);
        $stmt->execute();
        $stmt->close();
    }

    echo "<script>alert('Answers submitted successfully!'); window.location='quiz_results.php';</script>";
}
?>
