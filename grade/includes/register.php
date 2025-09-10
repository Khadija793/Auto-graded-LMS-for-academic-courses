<?php
include('../config.php');

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];

    // Check if username exists
    $check_user = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($check_user);

    if ($result->num_rows > 0) {
        die("Error: Username already exists. Choose another.");
    }

    // Insert user into database
    $sql = "INSERT INTO users (username, email, password, phone, role) 
            VALUES ('$username', '$email', '$password', '$phone', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful! <a href='../login.php'>Login here</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
