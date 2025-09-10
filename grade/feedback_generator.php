<?php
session_start();
include "instructor_navbar.php";
include "instructor_sidebar.php";
include "config.php";

// Ensure only instructors can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

$instructor_id = $_SESSION['user']['id'];

$query = "
    SELECT u.username AS student_name, pq.question, pq.correct_answer, sa.student_answer
    FROM student_answers sa
    JOIN python_questions pq ON sa.question_id = pq.id
    JOIN users u ON sa.student_id = u.id
    ORDER BY u.username, pq.id
";

$result = $conn->query($query);

$feedback_data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $student = $row['student_name'];
        $question = $row['question'];
        $correct = $row['correct_answer'];
        $student_ans = $row['student_answer'];
        $feedback_text = ($correct === $student_ans)
            ? "✅ Good job! Your answer is correct."
            : "❌ The correct answer was option '$correct'. Keep practicing!";

        $feedback_data[$student][] = [
            'question' => $question,
            'student_answer' => $student_ans,
            'correct_answer' => $correct,
            'feedback' => $feedback_text
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Feedback Generator - Instructor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container-main { margin-left: 260px; padding: 20px; }
        .card { margin-bottom: 20px; }
        .feedback-box { background: #f9f9f9; border-left: 4px solid #007bff; padding: 10px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container-main">
        <h2 class="mb-4 text-center">Automated Student Feedback</h2>

        <?php if (!empty($feedback_data)): ?>
            <?php foreach ($feedback_data as $student => $entries): ?>
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        Feedback for: <?= htmlspecialchars($student); ?>
                    </div>
                    <div class="card-body">
                        <?php foreach ($entries as $entry): ?>
                            <p><strong>Question:</strong> <?= htmlspecialchars($entry['question']); ?></p>
                            <p><strong>Your Answer:</strong> <?= $entry['student_answer']; ?> | 
                               <strong>Correct Answer:</strong> <?= $entry['correct_answer']; ?></p>
                            <div class="feedback-box"><?= $entry['feedback']; ?></div>
                            <hr>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">No feedback available at this time.</div>
        <?php endif; ?>
    </div>
</body>
</html>
