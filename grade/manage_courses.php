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

// Get instructor ID
$instructor_id = $_SESSION['user']['id'];

// Fetch instructor's courses
$courses = $conn->query("SELECT * FROM courses WHERE instructor_id = $instructor_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Courses - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; }
        .table-responsive { margin-top: 20px; }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Manage Your Courses</h2>

    <a href="create_course.php" class="btn btn-success mb-3">➕ Create New Course</a>

    <?php if ($courses->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow">
                <thead class="table-dark">
                    <tr>
                        <th>Course Name</th>
                        <th>Course Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($course = $courses->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($course['course_name']); ?></td>
                            <td><?= htmlspecialchars($course['course_code']); ?></td>
                            <td>
                                <a href="edit_course.php?id=<?= $course['id']; ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                                <a href="delete_course.php?id=<?= $course['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this course?');">🗑 Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">You have not created any courses yet.</div>
    <?php endif; ?>
</div>

</body>
</html>
