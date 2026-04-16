<?php
/**
 * My Applications Page
 * Syllabus Compliant: PHP + MySQL
 */

require_once '../includes/config.php';
require_once '../includes/session_check.php';

if (!isStudent()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUserId();

// Get student ID
$studentQuery = "SELECT student_id FROM STUDENTS WHERE user_id = ?";
$stmt = $conn->prepare($studentQuery);
$stmt->bind_param('i', $userId);
$stmt->execute();
$studentId = $stmt->get_result()->fetch_assoc()['student_id'];
$stmt->close();

// Get applications
$query = "SELECT a.*, j.job_description, j.salary_information, c.company_name, r.document_name 
          FROM APPLICATIONS a 
          JOIN JOBS j ON a.job_id = j.job_id 
          JOIN COMPANY c ON j.company_id = c.company_id 
          JOIN RESUME r ON a.resume_id = r.resume_id 
          WHERE a.student_id = ? 
          ORDER BY a.submission_time DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $studentId);
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'My Applications - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div class="card mb-4">
        <div class="card-header">
            <h2>📋 My Job Applications</h2>
            <p class="text-muted">Track the status of your submitted applications</p>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (empty($applications)): ?>
        <div class="card text-center p-4">
            <p>You haven't applied for any jobs yet.</p>
            <a href="view_jobs.php" class="btn btn-primary mt-2">Browse Jobs</a>
        </div>
    <?php else: ?>
        <div class="grid grid-1">
            <?php foreach ($applications as $app): ?>
                <div class="card mb-3">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h3 style="color: var(--primary-color);"><?php echo htmlspecialchars($app['company_name']); ?></h3>
                            <p><strong>Job:</strong> <?php echo htmlspecialchars(substr($app['job_description'], 0, 100)) . '...'; ?></p>
                            <p><strong>Salary:</strong> <?php echo htmlspecialchars($app['salary_information']); ?></p>
                            <p><strong>Resume Used:</strong> <?php echo htmlspecialchars($app['document_name']); ?></p>
                            <p class="text-small text-muted">Applied on: <?php echo date('M d, Y', strtotime($app['submission_time'])); ?></p>
                        </div>
                        <div style="text-align: right;">
                            <span class="status-badge" style="padding: 0.5rem 1rem; border-radius: 4px; font-weight: bold; 
                                background: <?php echo $app['status'] == 'accepted' ? '#d1fae5' : ($app['status'] == 'rejected' ? '#fee2e2' : '#fef3c7'); ?>;
                                color: <?php echo $app['status'] == 'accepted' ? '#065f46' : ($app['status'] == 'rejected' ? '#7f1d1d' : '#78350f'); ?>;">
                                <?php echo ucfirst($app['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
