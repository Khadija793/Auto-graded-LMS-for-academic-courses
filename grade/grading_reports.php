<?php
session_start();
include "instructor_navbar.php"; // Include navbar
include "instructor_sidebar.php"; // Include sidebar
include "config.php";

// Ensure only instructors can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

// Get instructor data
$instructor = $_SESSION['user'];

// Fetch instructor's courses
$instructor_id = $instructor['id'];
$courses = $conn->query("SELECT * FROM courses WHERE instructor_id=$instructor_id");

// Fetch grading reports for each course
$grading_reports = [];
while ($course = $courses->fetch_assoc()) {
    $course_id = $course['id'];
    $students = $conn->query("
        SELECT u.username, sa.student_answer AS grade
        FROM users u 
        JOIN student_answers sa ON u.id = sa.student_id
        WHERE sa.id = $course_id
    ");
    $grading_reports[$course['course_name']] = $students;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Grading Reports - Instructor Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; }
        .card { padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .table-responsive { margin-top: 20px; }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Grading Reports</h2>

    <?php if (!empty($grading_reports)): ?>
        <?php foreach ($grading_reports as $course_name => $students): ?>
            <div class="card mb-4">
                <h4 class="card-header"><?= htmlspecialchars($course_name); ?></h4>
                <div class="card-body">
                    <h5>Student Performance</h5>
                    <?php if ($students->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered bg-white shadow">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($student = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($student['first_name']) . " " . htmlspecialchars($student['last_name']); ?></td>
                                            <td><?= htmlspecialchars($student['grade']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">No students have grades for this course yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning">You don't have any courses or grading data available.</div>
    <?php endif; ?>

</div>

</body>
</html>
