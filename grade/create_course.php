<?php
session_start();
include "instructor_navbar.php"; // Include navbar
include "instructor_sidebar.php"; // Include sidebar
include "config.php"; // Include database connection

// Ensure only instructors can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['create_course'])) {
    $course_name = trim($_POST['course_name']);
    $course_code = trim($_POST['course_code']);
    $instructor_id = $_SESSION['user']['id'];

    if (!empty($course_name) && !empty($course_code)) {
        $stmt = $conn->prepare("INSERT INTO courses (instructor_id, course_name, course_code) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $instructor_id, $course_name, $course_code);
        $stmt->execute();

        $_SESSION['success'] = "Course created successfully!";
        header("Location: manage_courses.php");
        exit();
    } else {
        $_SESSION['error'] = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Course - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; }
        .form-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Create New Course</h2>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php elseif (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Course Name</label>
                <input type="text" name="course_name" class="form-control" placeholder="Enter course name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course Code</label>
                <input type="text" name="course_code" class="form-control" placeholder="Enter course code" required>
            </div>
            <button type="submit" name="create_course" class="btn btn-success w-100">➕ Create Course</button>
        </form>
    </div>
</div>

</body>
</html>
