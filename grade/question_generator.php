<?php
session_start();
include "instructor_navbar.php";
include "instructor_sidebar.php";
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $conn->prepare("INSERT INTO python_questions (question, option_a, option_b, option_c, option_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $question, $option_a, $option_b, $option_c, $option_d, $correct_answer);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Question added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to add question.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Generate Python Questions</title>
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
    <h2>➕ Generate Python Question</h2>
    <?= $message ?>
    <form method="post" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Question</label>
            <textarea name="question" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Option A</label>
            <input type="text" name="option_a" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Option B</label>
            <input type="text" name="option_b" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Option C</label>
            <input type="text" name="option_c" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Option D</label>
            <input type="text" name="option_d" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correct Answer</label>
            <select name="correct_answer" class="form-select" required>
                <option value="">-- Select Correct Answer --</option>
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save Question</button>
    </form>
</div>
</body>
</html>
