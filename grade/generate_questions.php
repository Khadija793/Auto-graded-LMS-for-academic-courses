<?php
session_start();
include "instructor_navbar.php";
include "instructor_sidebar.php";
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $question = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $conn->prepare("INSERT INTO python_questions (question, option_a, option_b, option_c, option_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $question, $option_a, $option_b, $option_c, $option_d, $correct_answer);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Question added successfully!'); window.location='generate_questions.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Generate Questions - LMS</title>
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
            min-height: 100vh; /* Full height */
        }

        .card-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }

        .btn-success {
            width: 100%;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container-main {
                margin-left: 0; /* Remove sidebar margin for small screens */
                padding: 10px;
            }
            .card-form {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container-main">
    <h2>Generate Python Objective Questions</h2>

    <div class="card-form">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Question:</label>
                <input type="text" name="question" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Option A:</label>
                <input type="text" name="option_a" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Option B:</label>
                <input type="text" name="option_b" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Option C:</label>
                <input type="text" name="option_c" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Option D:</label>
                <input type="text" name="option_d" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Correct Answer:</label>
                <select name="correct_answer" class="form-select" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">➕ Add Question</button>
        </form>
    </div>
</div>

</body>
</html>
