<?php
session_start();
include "navbar.php"; // Include navbar
include "config.php";

// Ensure only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get admin data
$admin = $_SESSION['user'];

// Fetch pending users
$pending_users = $conn->query("SELECT * FROM users WHERE status='pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container-main { padding: 20px; }
        .admin-card { padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .table-responsive { margin-top: 20px; }
    </style>
</head>
<body>

<div class="container-main">
    <h2 class="text-center">Welcome, Admin <?= htmlspecialchars($admin['first_name'] ?? ''); ?>!</h2>

    <div class="admin-card">
        <h4>Admin Details</h4>
        <p><strong>Email:</strong> <?= htmlspecialchars($admin['email'] ?? 'N/A'); ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($admin['mobile'] ?? 'N/A'); ?></p>
        <p><strong>State:</strong> <?= htmlspecialchars($admin['state'] ?? 'N/A'); ?></p>
        <p><strong>City:</strong> <?= htmlspecialchars($admin['city'] ?? 'N/A'); ?></p>
    </div>

    <hr>

    <h4>Pending User Approvals</h4>

    <?php if ($pending_users->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow">
                <thead class="table-dark">
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $pending_users->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['username']); ?></td>
                            <td><?= htmlspecialchars($user['email']); ?></td>
                            <td><?= ucfirst($user['role']); ?></td>
                            <td>
                                <a href="includes/approve.php?id=<?= $user['id']; ?>" class="btn btn-success btn-sm">✔ Approve</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No pending users.</div>
    <?php endif; ?>
</div>

</body>
</html>
