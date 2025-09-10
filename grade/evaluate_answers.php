<?php
session_start();
include "instructor_navbar.php";
include "instructor_sidebar.php";
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

// Fetch student answers
$student_answers = $conn->query("SELECT sa.id, sa.student_name, q.question, sa.student_answer, q.correct_answer 
                                FROM student_answers sa 
                                JOIN python_questions q ON sa.question_id = q.id");
								
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Evaluate Answers - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .container-main {
            margin-left: 260px; /* Adjust for sidebar */
            padding: 20px;
            min-height: 100vh; /* Full page height */
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }

        .table {
            margin-top: 20px;
        }

        .badge {
            font-size: 16px;
            padding: 8px 12px;
            border-radius: 8px;
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            .container-main {
                margin-left: 0; /* Remove sidebar margin for mobile */
                padding: 10px;
            }
            .table-container {
                padding: 15px;
            }
            .table th, .table td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="container-main">
    <h2>Evaluate Student Answers</h2>

    <div class="table-container">
        <?php if ($student_answers->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Student Name</th>
                            <th>Question</th>
                            <th>Student Answer</th>
                            <th>Correct Answer</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $student_answers->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['student_name']); ?></td>
                                <td><?= htmlspecialchars($row['question']); ?></td>
                                <td><?= htmlspecialchars($row['student_answer']); ?></td>
                                <td><?= htmlspecialchars($row['correct_answer']); ?></td>
                                <td>
                                    <?= ($row['student_answer'] === $row['correct_answer']) 
                                        ? '<span class="badge bg-success">✔ Correct</span>' 
                                        : '<span class="badge bg-danger">✖ Incorrect</span>'; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No answers submitted yet.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
