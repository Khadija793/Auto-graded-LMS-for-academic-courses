<?php
include('../config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("UPDATE users SET status='approved' WHERE id=$id");
    header("Location: ../admin_dashboard.php");
}
?>
