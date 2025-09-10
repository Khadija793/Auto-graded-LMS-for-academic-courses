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

// Evaluate student answers
$evaluation_results = [];
while ($course = $courses->fetch_assoc()) {
    $course_id = $course['id'];
    // Fetch all questions for the course
    $questions = $conn->query("SELECT * FROM python_questions WHERE id = $course_id");

    while ($question = $questions->fetch_assoc()) {
        $question_id = $question['id'];
        $correct_answer = $question['correct_answer'];
        
        // Get all student answers for the question
        $student_answers = $conn->query("
            SELECT u.username, sa.student_answer
            FROM student_answers sa
            JOIN users u ON sa.student_id = u.id
            WHERE sa.question_id = $question_id
        ");

        // Store results
        $evaluated_answers = [];
        while ($answer = $student_answers->fetch_assoc()) {
            $student_name = $answer['username'];
            $student_answer = $answer['student_answer'];
            
            // Evaluate the answer (correct or incorrect)
            $is_correct = ($student_answer == $correct_answer) ? 'Correct' : 'Incorrect';
            
            $evaluated_answers[] = [
                'student_name' => $student_name,
                'student_answer' => $student_answer,
                'evaluation' => $is_correct
            ];
        }

        // Save the evaluation results
        $evaluation_results[$course['course_name']][$question['question']] = $evaluated_answers;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Model Evaluation - Instructor Dashboard</title>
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
    <h2 class="text-center">Model Evaluation Results</h2>

    <?php if (!empty($evaluation_results)): ?>
        <?php foreach ($evaluation_results as $course_name => $questions): ?>
            <div class="card mb-4">
                <h4 class="card-header"><?= htmlspecialchars($course_name); ?></h4>
                <div class="card-body">
                    <?php foreach ($questions as $question_text => $answers): ?>
                        <h5><?= htmlspecialchars($question_text); ?></h5>
                        <?php if (count($answers) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered bg-white shadow">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Answer</th>
                                            <th>Evaluation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($answers as $answer): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($answer['student_name']); ?></td>
                                                <td><?= htmlspecialchars($answer['student_answer']); ?></td>
                                                <td><?= htmlspecialchars($answer['evaluation']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">No answers submitted for this question yet.</div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning">No evaluations available at this time.</div>
    <?php endif; ?>

</div>

</body>
</html>
