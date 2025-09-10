<?php
session_start();
include "student_navbar.php"; 
include "student_sidebar.php"; 
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student = $_SESSION['user'];
$student_id = $student['id'];

$enrolled_courses = $conn->query("
    SELECT c.course_name FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.student_id = $student_id
");

$available_courses = $conn->query("
    SELECT * FROM courses WHERE id NOT IN (SELECT course_id FROM enrollments WHERE student_id = $student_id)
");

$python_questions = $conn->query("SELECT * FROM python_questions ORDER BY RAND() LIMIT 5");

// Fetch feedback if available
$feedback_result = $conn->query("SELECT * FROM feedback WHERE id = $student_id ORDER BY created_at DESC LIMIT 1");
$feedback = $feedback_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Dashboard - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; min-height: 100vh; }
        .card, .quiz-container { background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); padding: 20px; margin-bottom: 20px; }
        .question { margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Welcome, <?= htmlspecialchars($student['username']); ?>!</h2>

   

    <div class="card">
        <h4>Your Enrolled Courses</h4>
        <?php if ($enrolled_courses->num_rows > 0): ?>
            <ul class="list-group">
                <?php while ($course = $enrolled_courses->fetch_assoc()): ?>
                    <li class="list-group-item"><?= htmlspecialchars($course['course_name']); ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <div class="alert alert-warning">You are not enrolled in any courses.</div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h4>Enroll in New Course</h4>
        <form action="enroll_course.php" method="POST">
            <select name="course_id" class="form-control mb-2" required>
                <option value="">-- Select a Course --</option>
                <?php while ($course = $available_courses->fetch_assoc()): ?>
                    <option value="<?= $course['id']; ?>"><?= htmlspecialchars($course['course_name']); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary w-100">Enroll</button>
        </form>
    </div>

    <div class="quiz-container">
        <h4>🧠 Practice Python Questions</h4>
        <?php if ($python_questions->num_rows > 0): ?>
            <?php $qno = 1; while ($q = $python_questions->fetch_assoc()): ?>
                <div class="question">
                    <strong>Q<?= $qno++; ?>: <?= htmlspecialchars($q['question']); ?></strong>
                    <ul>
                        <li>A. <?= htmlspecialchars($q['option_a']); ?></li>
                        <li>B. <?= htmlspecialchars($q['option_b']); ?></li>
                        <li>C. <?= htmlspecialchars($q['option_c']); ?></li>
                        <li>D. <?= htmlspecialchars($q['option_d']); ?></li>
                    </ul>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No practice questions available at the moment.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h4>📝 Quick Links</h4>
        <ul>
            <li><a href="attempt_quiz.php" class="btn btn-outline-primary w-100 mb-2">Attempt Quiz</a></li>
            <li><a href="quiz_results.php" class="btn btn-outline-success w-100 mb-2">View Quiz Results</a></li>
           
        </ul>
    </div>

    <?php if ($feedback): ?>
        <div class="card">
            <h4>🧾 Latest Feedback</h4>
            <p><?= nl2br(htmlspecialchars($feedback['feedback_text'])); ?></p>
            <small class="text-muted">Given on: <?= htmlspecialchars($feedback['created_at']); ?></small>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
