<!DOCTYPE html>
<html lang="en">
<head>
    <title>LMS - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        /* Custom Styling */
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
        .hero-section { 
            background: url('assets/hero-bg.jpg') no-repeat center center/cover;
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .hero-section h1 { font-size: 36px; font-weight: bold; }
        .hero-section p { font-size: 18px; margin-bottom: 20px; }
        .btn-custom { padding: 12px 20px; font-size: 18px; border-radius: 5px; }
        .btn-register { background-color: #ffc107; color: black; }
        .btn-login { background-color: #28a745; color: white; }
        .btn-register:hover { background-color: #e0a800; }
        .btn-login:hover { background-color: #218838; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">📚 LMS System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="register.php">📝 Register</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">🔑 Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<header class="hero-section">
    <div class="container">
        <h1>Welcome to the Intelligent Auto-Grader LMS</h1>
        <p>Register as a Student, Instructor, or Admin to get started.</p>
        <a href="register.php" class="btn btn-custom btn-register">📝 Register Now</a>
        <a href="login.php" class="btn btn-custom btn-login">🔑 Login</a>
    </div>
</header>

</body>
</html>
