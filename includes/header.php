<?php
/**
 * Reusable Header Component
 * Syllabus Compliant: PHP Includes
 */
require_once __DIR__ . '/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Placement Portal'; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Navigation Header -->
    <header>
        <nav>
            <a href="index.html" class="logo">🎓 Placement Portal</a>
            <ul class="nav-links">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <!-- Guest Navigation -->
                    <li><a href="index.html">Home</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php else: ?>
                    <!-- Logged-in Navigation -->
                    <?php if (isStudent()): ?>
                        <li><a href="student_dashboard.php">Dashboard</a></li>
                        <li><a href="view_jobs.php">Browse Jobs</a></li>
                        <li><a href="my_applications.php">My Applications</a></li>
                        <li><a href="upload_resume.php">Resumes</a></li>
                    <?php elseif (isHR()): ?>
                        <li><a href="hr_dashboard.php">Dashboard</a></li>
                        <li><a href="post_job.php">Post a Job</a></li>
                        <li><a href="view_applicants.php">View Applicants</a></li>
                    <?php endif; ?>
                    
                    <li style="margin-left: 1rem; font-weight: 500;">
                        Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>
                    </li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
