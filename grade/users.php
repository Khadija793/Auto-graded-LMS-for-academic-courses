<?php
session_start();
include('config.php');

// Redirect if user is not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user data
$user = $_SESSION['user'];
$role = $user['role']; // Role: 'patient', 'specialist', 'admin'
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard - Derma Elixir Studio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<div class="container mt-4">
    <div class="card mx-auto" style="max-width: 700px;">
        <div class="card-header text-center">
            <h2>Welcome, <?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?>!</h2>
            <h5 class="text-muted"><?php echo ucfirst($role); ?> Dashboard</h5>
        </div>
        <div class="card-body text-center">
            <img src="uploads/<?php echo htmlspecialchars($user['profile_pic'] ?? 'default.png'); ?>" class="profile-pic mb-3" width="100" height="100"><br>

            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Mobile:</strong> <?php echo htmlspecialchars($user['mobile']); ?></p>
            <p><strong>State:</strong> <?php echo htmlspecialchars($user['state']); ?></p>
            <p><strong>City:</strong> <?php echo htmlspecialchars($user['city']); ?></p>

            <hr>

            <?php if ($role == 'patient'): ?>
                <h4>Your Appointments</h4>
                <a href="appointments.php" class="btn btn-primary">View Appointments</a>

            <?php elseif ($role == 'specialist'): ?>
                <h4>Consultation Requests</h4>
                <a href="consultations.php" class="btn btn-primary">Manage Consultations</a>

            <?php elseif ($role == 'admin'): ?>
                <h4>Admin Panel</h4>
                <p>Manage users, appointments, and site settings.</p>
                <a href="admin_dashboard.php" class="btn btn-danger">Go to Admin Panel</a>

            <?php endif; ?>

            <hr>
            <a href="includes/logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>

</body>
</html>
