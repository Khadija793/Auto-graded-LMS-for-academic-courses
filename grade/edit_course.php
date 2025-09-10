<?php
session_start();
include "config.php"; 
include "instructor_navbar.php";
include "instructor_sidebar.php";

// Ensure user is logged in and has permission
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'instructor' && $_SESSION['user']['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

$course_id = $_GET['id'] ?? null;
$instructor_id = $_SESSION['user']['id'];

// Validate course ID
if (!$course_id) {
    echo "<script>alert('Invalid Course ID!'); window.location='manage_courses.php';</script>";
    exit();
}

// Fetch course details and ensure only the assigned instructor or admin can edit
if ($_SESSION['user']['role'] === 'instructor') {
    $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
    $stmt->bind_param("ii", $course_id, $instructor_id);
} else {
    // Admin can edit any course
    $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->bind_param("i", $course_id);
}

$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
$stmt->close();

// Redirect if course not found or unauthorized
if (!$course) {
    echo "<script>alert('Course not found or access denied!'); window.location='manage_courses.php';</script>";
    exit();
}

// Update course details
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_name = trim($_POST['course_name']);
    $course_code = trim($_POST['course_code']);

    // Update course info
    $update_stmt = $conn->prepare("UPDATE courses SET course_name = ?, course_code = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $course_name, $course_code, $course_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Course updated successfully!'); window.location='manage_courses.php';</script>";
    } else {
        echo "<script>alert('Error updating course.');</script>";
    }

    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Course - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; }
        .card { max-width: 500px; margin: auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Edit Course</h2>

    <div class="card">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Course Name</label>
                <input type="text" name="course_name" class="form-control" value="<?= htmlspecialchars($course['course_name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Course Code</label>
                <input type="text" name="course_code" class="form-control" value="<?= htmlspecialchars($course['course_code']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">💾 Save Changes</button>
        </form>
    </div>
</div>

</body>
</html>
