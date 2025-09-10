<?php
session_start();
include "student_navbar.php";
include "student_sidebar.php";
include "config.php";

// Ensure the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];

$is_instructor = $user['role'] === 'instructor';
$is_student = $user['role'] === 'student';

if ($is_instructor) {
    // Instructor: Retrieve all assignments for their courses
    $sql = "SELECT a.*, c.course_name, c.course_code 
            FROM assignments a
            JOIN courses c ON a.course_id = c.id
            WHERE c.instructor_id = $user_id
            ORDER BY a.due_date DESC";
    $result = $conn->query($sql);
} elseif ($is_student) {
    // Student: Retrieve assignments for enrolled courses
    $sql = "SELECT a.*, c.course_name, c.course_code
            FROM assignments a
            JOIN courses c ON a.course_id = c.id
            JOIN enrollments e ON e.course_id = c.id
            WHERE e.student_id = $user_id
            ORDER BY a.due_date DESC";
    $result = $conn->query($sql);
} else {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Assignments</title>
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
    <h2 class="mb-4">
        <?= $is_instructor ? '📋 All Assignments' : '📋 Your Assignments' ?>
    </h2>
    
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['course_name']) ?> (<?= htmlspecialchars($row['course_code']) ?>)</td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                    <td><?= $row['due_date'] ?></td>
                    <td>
                        <?php if ($is_instructor): ?>
                            <a href="edit_assignment.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_assignment.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this assignment?');">Delete</a>
                        <?php elseif ($is_student): ?>
                            <?php
                                $now = date('Y-m-d H:i:s');
                                $due_date = $row['due_date'];
                                if ($now <= $due_date):
                            ?>
                                <a href="view_submission.php?assignment_id=<?= $row['id']; ?>" class="btn btn-info btn-sm">View Submission</a>
                                <a href="submit_assignment.php?assignment_id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Submit Assignment</a>
                            <?php else: ?>
                                <span class="text-muted">Assignment closed</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No assignments found.</p>
    <?php endif; ?>
</div>
</body>
</html>
