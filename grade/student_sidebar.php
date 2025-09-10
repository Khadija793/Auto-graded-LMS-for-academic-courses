<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}
?>
<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center text-white py-3">📚 Student Menu</h4>
    <a href="student_dashboard.php" class="active">🏠 Dashboard</a>
    <a href="enrolled_courses.php">📖 Enrolled Courses</a>   
    <a href="view_assignments.php">📄 View Assignments</a>   
    <a href="view_feedback.php">🗣️ View Feedback</a>
    <a href="attempt_quiz.php">📝 Attempt Quiz</a>
    <a href="quiz_results.php">📊 View Quiz Results</a>
    <a href="index.php" class="logout">🚪 Logout</a>
</div>

<style>
    .sidebar {
        width: 250px;
        background: #343a40;
        color: white;
        height: 100vh;
        position: fixed;
        padding-top: 20px;
        overflow-y: auto;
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
    .logout {
        color: red !important;
        font-weight: bold;
    }
</style>
