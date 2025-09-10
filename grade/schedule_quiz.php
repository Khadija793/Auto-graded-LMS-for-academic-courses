<?php
session_start();
include "instructor_navbar.php";
include "instructor_sidebar.php";
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

$instructor_id = $_SESSION['user']['id'];
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = $_POST['course_id'];
    $quiz_title = $_POST['quiz_title'];
    $quiz_date = $_POST['quiz_date'];
    $quiz_duration = $_POST['quiz_duration'];

    $stmt = $conn->prepare("INSERT INTO quizzes (course_id, title, quiz_date, duration) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $course_id, $quiz_title, $quiz_date, $quiz_duration);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Quiz scheduled successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to schedule quiz.</div>";
    }
    $stmt->close();
}

// Fetch instructor's courses
$courses = $conn->query("SELECT * FROM courses WHERE instructor_id = $instructor_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Schedule Quiz</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container-main {
            margin-left: 260px;
            padding: 20px;
        }
    </style>
</head>
<body>
<div class="container-main">
    <h2>📝 Schedule a New Quiz</h2>
    <?= $message ?>
    <form method="post" class="mt-4">
        <div class="mb-3">
            <label for="course_id" class="form-label">Select Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                <?php while ($row = $courses->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['course_name'] ?> (<?= $row['course_code'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="quiz_title" class="form-label">Quiz Title</label>
            <input type="text" name="quiz_title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="quiz_date" class="form-label">Quiz Date</label>
            <input type="date" name="quiz_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="quiz_duration" class="form-label">Duration (in minutes)</label>
            <input type="number" name="quiz_duration" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Schedule Quiz</button>
    </form>
</div>
</body>
</html>
