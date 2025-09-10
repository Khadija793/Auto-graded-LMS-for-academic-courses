<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure only instructors can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    header("Location: ../login.php");
    exit();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="instructor_dashboard.php">Instructor Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="manage_courses.php">📚 Manage Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="create_course.php">➕ Create Course</a></li>
                
                <!-- Python Objective Questions Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pythonDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        🐍 Python Questions
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="pythonDropdown">
                        <li><a class="dropdown-item" href="generate_questions.php">📜 Generate Questions</a></li>
                        <li><a class="dropdown-item" href="evaluate_answers.php">📊 Evaluate Answers</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link btn btn-danger text-white ms-2" href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
