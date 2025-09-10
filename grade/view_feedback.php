<?php
session_start();
include "student_navbar.php";
include "student_sidebar.php";
include "config.php";

// Ensure only students can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

// Get student data
$student = $_SESSION['user'];
$student_id = $student['id'];

// Fetch feedback for the student
$query = "SELECT f.feedback_text, f.created_at, c.course_name, u.username AS instructor_name 
          FROM feedback f
          JOIN courses c ON f.id = c.id
          JOIN users u ON f.id = u.id
          WHERE f.student_id = $student_id
          ORDER BY f.created_at DESC";

$feedback_result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Feedback - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; min-height: 100vh; }
        .card { padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .table-responsive { margin-top: 20px; }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Your Feedback</h2>

    <?php if ($feedback_result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Course Name</th>
                        <th>Instructor</th>
                        <th>Feedback</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($feedback = $feedback_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($feedback['course_name']); ?></td>
                            <td><?= htmlspecialchars($feedback['instructor_name']); ?></td>
                            <td><?= nl2br(htmlspecialchars($feedback['feedback_text'])); ?></td>
                            <td><?= htmlspecialchars($feedback['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">You have no feedback yet.</div>
    <?php endif; ?>
</div>

</body>
</html>
