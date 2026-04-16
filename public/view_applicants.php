<?php
/**
 * View Applicants Page
 * Syllabus Compliant: PHP + MySQL
 */

require_once '../includes/config.php';
require_once '../includes/session_check.php';

if (!isHR()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUserId();

// Get HR's company ID
$hrQuery = "SELECT company_id FROM HRS WHERE user_id = ?";
$stmt = $conn->prepare($hrQuery);
$stmt->bind_param('i', $userId);
$stmt->execute();
$hr = $stmt->get_result()->fetch_assoc();
$companyId = $hr['company_id'];
$stmt->close();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $appId = intval($_POST['application_id']);
    $newStatus = $_POST['status'];
    
    // Verify application belongs to this company
    $verifyQuery = "SELECT a.application_id FROM APPLICATIONS a JOIN JOBS j ON a.job_id = j.job_id WHERE a.application_id = ? AND j.company_id = ?";
    $stmt = $conn->prepare($verifyQuery);
    $stmt->bind_param('ii', $appId, $companyId);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $updateQuery = "UPDATE APPLICATIONS SET status = ? WHERE application_id = ?";
        $upStmt = $conn->prepare($updateQuery);
        $upStmt->bind_param('si', $newStatus, $appId);
        $upStmt->execute();
        $upStmt->close();
        $success = "Status updated successfully!";
    }
    $stmt->close();
}

// Get all applicants for this company
$applicantsQuery = "SELECT a.*, u.first_name, u.last_name, u.email, s.CGPA, s.backlogs, j.job_description, r.document_name 
                    FROM APPLICATIONS a 
                    JOIN STUDENTS s ON a.student_id = s.student_id 
                    JOIN USERS u ON s.user_id = u.user_id 
                    JOIN JOBS j ON a.job_id = j.job_id 
                    JOIN RESUME r ON a.resume_id = r.resume_id 
                    WHERE j.company_id = ? 
                    ORDER BY a.submission_time DESC";
$stmt = $conn->prepare($applicantsQuery);
$stmt->bind_param('i', $companyId);
$stmt->execute();
$applicants = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'View Applicants - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div class="card mb-4">
        <div class="card-header">
            <h2>👥 Job Applicants</h2>
            <p class="text-muted">Review and manage student applications</p>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (empty($applicants)): ?>
        <div class="card text-center p-4">
            <p>No applications received yet.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-1">
            <?php foreach ($applicants as $app): ?>
                <div class="card mb-3">
                    <div class="grid grid-2">
                        <div>
                            <h3 style="color: var(--primary-color);"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></h3>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($app['email']); ?></p>
                            <p><strong>CGPA:</strong> <?php echo $app['CGPA']; ?> | <strong>Backlogs:</strong> <?php echo $app['backlogs']; ?></p>
                            <p><strong>Job:</strong> <?php echo htmlspecialchars(substr($app['job_description'], 0, 50)) . '...'; ?></p>
                            <p><strong>Resume:</strong> <a href="download_resume.php?resume_id=<?php echo $app['resume_id']; ?>" style="color: var(--primary-color);"><?php echo htmlspecialchars($app['document_name']); ?></a></p>
                        </div>
                        <div style="text-align: right;">
                            <p class="mb-2"><strong>Status:</strong> 
                                <span class="status-badge status-<?php echo $app['status']; ?>" style="padding: 0.25rem 0.5rem; border-radius: 4px; font-weight: bold; 
                                    background: <?php echo $app['status'] == 'accepted' ? '#d1fae5' : ($app['status'] == 'rejected' ? '#fee2e2' : '#fef3c7'); ?>;
                                    color: <?php echo $app['status'] == 'accepted' ? '#065f46' : ($app['status'] == 'rejected' ? '#7f1d1d' : '#78350f'); ?>;">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </p>
                            <form method="POST" class="mt-2">
                                <input type="hidden" name="application_id" value="<?php echo $app['application_id']; ?>">
                                <select name="status" style="width: auto; padding: 0.25rem;">
                                    <option value="pending" <?php echo $app['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="accepted" <?php echo $app['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                    <option value="rejected" <?php echo $app['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
