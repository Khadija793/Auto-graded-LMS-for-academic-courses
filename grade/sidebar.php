<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center text-white py-3">Admin Menu</h4>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="manage_users.php">👥 Manage Users</a>
    <a href="manage_courses.php">📚 Manage Courses</a>
    <a href="manage_students.php">🎓 Manage Students</a>
    <a href="manage_exams.php">📝 Manage Exams</a>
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
    .logout {
        color: red !important;
        font-weight: bold;
    }
</style>
