<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}
?>
<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center text-white py-3">Instructor Menu</h4>
    <a href="instructor_dashboard.php" class="active">🏠 Dashboard</a>
    <a href="manage_courses.php">📚 Manage Courses</a>
    <a href="create_course.php">➕ Create Course</a>

    <!-- Python Objective Questions Section -->
    <h5 class="text-center text-white mt-3">🐍 Python Questions</h5>
    <a href="generate_questions.php">📜 Generate Questions</a>
    <a href="evaluate_answers.php">📊 Evaluate Answers</a>

    <!-- Auto-Grading Section -->
    <h5 class="text-center text-white mt-3">📈 Auto-Grading</h5>
    <a href="grading_reports.php">📊 Grading Reports</a>
    <a href="model_evaluation.php">📈 Evaluate ML/DL Models</a>

    <!-- Feedback Section -->
    <h5 class="text-center text-white mt-3">💬 Feedback</h5>
    <a href="feedback_generator.php">Generate Feedback</a>

    <!-- Instructor Tools Section -->
    <h5 class="text-center text-white mt-3">🛠️ Instructor Tools</h5>
    <a href="create_assignment.php">📝 Create Assignment</a>
	<a href="view_assignments.php">📂 View Assignments</a>

    <a href="schedule_quiz.php">📅 Schedule Quiz</a>
    <a href="question_generator.php">⚙️ Auto Generate Questions</a>

    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<style>
    .sidebar {
        width: 250px;
        background: #343a40;
        color: white;
        height: 100vh;
        position: fixed;
        padding-top: 20px;
    }
    .sidebar a {
        display: block;
        color: white;
        padding: 15px;
        text-decoration: none;
        transition: 0.3s;
    }
    .sidebar a:hover, .sidebar .active {
        background: #495057;
    }
    .sidebar h5 {
        padding: 10px;
        background: #212529;
        margin: 10px;
        border-radius: 5px;
    }
    .logout {
        color: red !important;
        font-weight: bold;
    }
</style>
