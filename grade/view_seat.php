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

$student_id = $_SESSION['user']['id'];

// Fetch student's seating assignment
$result = $conn->query("SELECT s.seat_number, s.exam_room, s.exam_date, c.course_name FROM seating_assignments s JOIN courses c ON s.course_id = c.id WHERE s.student_id = $student_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Seating - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container-main {
            margin-left: 260px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .card {
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container-main">
    <h2 class="mb-4">📍 Your Seating Assignment</h2>
    <?php if ($result->num_rows > 0): ?>
        <div class="card">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Seat Number</th>
                        <th>Exam Room</th>
                        <th>Exam Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['course_name']) ?></td>
                            <td><?= htmlspecialchars($row['seat_number']) ?></td>
                            <td><?= htmlspecialchars($row['exam_room']) ?></td>
                            <td><?= htmlspecialchars($row['exam_date']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">You do not have any seating assignments yet.</div>
    <?php endif; ?>
</div>
</body>
</html>
