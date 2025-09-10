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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Instructor Dashboard - LMS</title>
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
    <h2 class="text-center">Welcome, <?= htmlspecialchars($instructor['first_name'] ?? 'Instructor'); ?>!</h2>

    <!-- Instructor Details -->
    <div class="card">
        <h4>Instructor Details</h4>
        <p><strong>Email:</strong> <?= htmlspecialchars($instructor['email'] ?? 'N/A'); ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($instructor['mobile'] ?? 'N/A'); ?></p>
        <p><strong>State:</strong> <?= htmlspecialchars($instructor['state'] ?? 'N/A'); ?></p>
        <p><strong>City:</strong> <?= htmlspecialchars($instructor['city'] ?? 'N/A'); ?></p>
    </div>

    <hr>

    <!-- Your Courses Section -->
    <h4>Your Courses</h4>
    
    <?php if ($courses->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow">
                <thead class="table-dark">
                    <tr>
                        <th>Course Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($course = $courses->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($course['course_name']); ?></td>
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

    <a href="create_course.php" class="btn btn-success mt-3">➕ Create New Course</a>

    <hr>

    
</div>

</body>
</html>
