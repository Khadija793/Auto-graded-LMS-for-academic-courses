<?php
session_start();
include('../config.php');

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user data from the database and check approval status
    $sql = "SELECT * FROM users WHERE email='$email' AND status='approved'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user; // Store full user data in session

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ../admin_dashboard.php");
            } elseif ($user['role'] === 'instructor') {
                header("Location: ../instructor_dashboard.php");
            } elseif ($user['role'] === 'student') {
                header("Location: ../student_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid Password'); window.location.href='../login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found or not approved. Contact admin.'); window.location.href='../login.php';</script>";
    }
}
?>
