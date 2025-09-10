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

// Get student ID
$student_id = $_SESSION['user']['id'];

// Fetch student's submitted answers and compare with correct answers
$results = $conn->query("
    SELECT sa.question_id, q.question, sa.student_answer, q.correct_answer 
    FROM student_answers sa
    JOIN python_questions q ON sa.question_id = q.id
    WHERE sa.student_id = $student_id
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Quiz Results - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container-main { margin-left: 260px; padding: 20px; }
        .card { padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Quiz Results</h2>

    <?php if ($results->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow">
                <thead class="table-dark">
                    <tr>
                        <th>Question</th>
                        <th>Your Answer</th>
                        <th>Correct Answer</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $correct_count = 0;
                    $total_questions = $results->num_rows;
                    
                    while ($row = $results->fetch_assoc()): 
                        $is_correct = $row['student_answer'] === $row['correct_answer'];
                        if ($is_correct) {
                            $correct_count++;
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['question']); ?></td>
                            <td><?= htmlspecialchars($row['student_answer']); ?></td>
                            <td><?= htmlspecialchars($row['correct_answer']); ?></td>
                            <td>
                                <?= $is_correct ? '<span class="badge bg-success">✔ Correct</span>' : '<span class="badge bg-danger">✖ Incorrect</span>'; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <h4 class="text-center">Your Score: <?= $correct_count . " / " . $total_questions; ?></h4>
    <?php else: ?>
        <div class="alert alert-warning">No quiz attempts found.</div>
    <?php endif; ?>
</div>

</body>
</html>
