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

// Fetch Python questions
$questions = $conn->query("SELECT * FROM python_questions");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Attempt Quiz - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; }
        .card { padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Python Objective Quiz</h2>
    
    <form action="submit_answers.php" method="POST">
        <?php if ($questions->num_rows > 0): ?>
            <?php while ($question = $questions->fetch_assoc()): ?>
                <div class="card mb-3">
                    <h5><?= htmlspecialchars($question['question']); ?></h5>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['id']; ?>]" value="A" required>
                        <label class="form-check-label"><?= htmlspecialchars($question['option_a']); ?></label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['id']; ?>]" value="B">
                        <label class="form-check-label"><?= htmlspecialchars($question['option_b']); ?></label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['id']; ?>]" value="C">
                        <label class="form-check-label"><?= htmlspecialchars($question['option_c']); ?></label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['id']; ?>]" value="D">
                        <label class="form-check-label"><?= htmlspecialchars($question['option_d']); ?></label>
                    </div>
                </div>
            <?php endwhile; ?>
            <button type="submit" class="btn btn-success w-100">Submit Answers</button>
        <?php else: ?>
            <div class="alert alert-warning">No questions available.</div>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
