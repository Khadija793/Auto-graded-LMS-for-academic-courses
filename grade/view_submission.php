<?php
session_start();
include "student_navbar.php"; // Use the appropriate navbar for the role
include "student_sidebar.php"; // Use the appropriate sidebar for the role
include "config.php";

// Ensure the user is logged in and is a student
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user']['id'];
$assignment_id = isset($_GET['assignment_id']) ? (int)$_GET['assignment_id'] : 0;

// Fetch the assignment details
$sql = "SELECT a.*, c.course_name, c.course_code
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        WHERE a.id = $assignment_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $assignment = $result->fetch_assoc();
} else {
    echo "Assignment not found.";
    exit();
}

// Check if the student has submitted this assignment
$sql_submission = "SELECT * FROM submissions
                   WHERE student_id = $student_id AND assignment_id = $assignment_id";
$submission_result = $conn->query($sql_submission);

$submission = null;
if ($submission_result->num_rows > 0) {
    $submission = $submission_result->fetch_assoc();
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    // Ensure file upload is successful
    if ($_FILES['file']['error'] == UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_path = basename($_FILES['file']['name']);
        $file_dest = "uploads/" . $file_path;

        // Move the uploaded file to the uploads directory
        if (move_uploaded_file($file_tmp, $file_dest)) {
            // Insert submission into the database
            $comments = isset($_POST['comments']) ? $_POST['comments'] : '';
            $stmt_insert = $conn->prepare("INSERT INTO submissions (student_id, assignment_id, file_path, comments, submission_date) 
                                          VALUES (?, ?, ?, ?, NOW())");
            $stmt_insert->bind_param("iiss", $student_id, $assignment_id, $file_path, $comments);
            if ($stmt_insert->execute()) {
                $_SESSION['success'] = "Assignment submitted successfully!";
                header("Location: view_submission.php?assignment_id=" . $assignment_id);
                exit();
            } else {
                echo "Error in saving submission to the database.";
            }
        } else {
            echo "Error uploading the file.";
        }
    } else {
        echo "File upload error: " . $_FILES['file']['error'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Submission - <?= htmlspecialchars($assignment['title']) ?></title>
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
    <h2 class="mb-4">Assignment: <?= htmlspecialchars($assignment['title']) ?> (<?= htmlspecialchars($assignment['course_name']) ?>)</h2>

    <div class="card p-4 shadow-sm">
        <h4>Description</h4>
        <p><?= nl2br(htmlspecialchars($assignment['description'])) ?></p>

        <h4>Due Date</h4>
        <p><?= $assignment['due_date'] ?></p>

        <hr>

        <?php if ($submission): ?>
            <h4>Your Submission</h4>
            <p><strong>Submitted on:</strong> <?= $submission['submission_date'] ?></p>
            <p><strong>Submitted File:</strong> <a href="uploads/<?= htmlspecialchars($submission['file_path']) ?>" target="_blank">View File</a></p>
            <p><strong>comments (if any):</strong> <?= nl2br(htmlspecialchars($submission['comments'] ?? 'No comments provided.')) ?></p>
            <div class="alert alert-info mt-3">
                ✅ You have already submitted this assignment.
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                ⚠️ You have not yet submitted this assignment.
            </div>
            <hr>

            <h4>Submit Your Assignment</h4>
            <form action="view_submission.php?assignment_id=<?= $assignment_id ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="file" class="form-label">Choose File (PDF, DOCX, etc.):</label>
                    <input type="file" name="file" id="file" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="comments" class="form-label">comments (Optional):</label>
                    <textarea name="comments" id="comments" rows="3" class="form-control"></textarea>
                </div>

                <button type="submit" name="submit_assignment" class="btn btn-success">📤 Submit Assignment</button>
            </form>

            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger mt-3"><?= htmlspecialchars($error_msg) ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
