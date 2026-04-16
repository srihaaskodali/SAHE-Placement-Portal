<?php
/**
 * HR Dashboard
 * Syllabus Compliant: PHP + MySQL
 */

// Include configuration and session management
require_once '../includes/config.php';
require_once '../includes/session_check.php';

// Verify user is HR
if (!isHR()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUserId();
$userName = getCurrentUserName();

// Get HR company information
$query = "SELECT h.hr_id, c.company_id, c.company_name, c.company_mail, c.company_address 
          FROM HRS h 
          JOIN COMPANY c ON h.company_id = c.company_id 
          WHERE h.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$hr = $result->fetch_assoc();
$stmt->close();

// Get job statistics
$query = "SELECT 
            COUNT(*) as total_jobs,
            SUM(CASE WHEN closing_date > NOW() THEN 1 ELSE 0 END) as active_jobs,
            SUM(CASE WHEN closing_date <= NOW() THEN 1 ELSE 0 END) as closed_jobs
          FROM JOBS 
          WHERE company_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $hr['company_id']);
$stmt->execute();
$result = $stmt->get_result();
$stats = $result->fetch_assoc();
$stmt->close();

// Get application statistics
$query = "SELECT 
            COUNT(a.application_id) as total_applications,
            SUM(CASE WHEN a.status = 'pending' THEN 1 ELSE 0 END) as pending_applications,
            SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) as accepted_applications,
            SUM(CASE WHEN a.status = 'rejected' THEN 1 ELSE 0 END) as rejected_applications
          FROM APPLICATIONS a
          JOIN JOBS j ON a.job_id = j.job_id
          WHERE j.company_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $hr['company_id']);
$stmt->execute();
$result = $stmt->get_result();
$appStats = $result->fetch_assoc();
$stmt->close();

$pageTitle = 'HR Dashboard - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <section class="hero">
        <h1>Welcome, <?php echo htmlspecialchars($userName); ?>!</h1>
        <p>Manage job postings and review applicants</p>
    </section>

    <section class="grid grid-2 mt-4">
        <!-- Company Profile Card -->
        <div class="card">
            <div class="card-header">
                <h2>🏢 Company Profile</h2>
            </div>
            <table style="width: 100%; border: none;">
                <tr style="border: none;">
                    <td style="border: none; font-weight: 500; padding: 0.5rem 0;">Company Name:</td>
                    <td style="border: none; text-align: right; padding: 0.5rem 0;">
                        <strong><?php echo htmlspecialchars($hr['company_name'] ?? 'N/A'); ?></strong>
                    </td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; font-weight: 500; padding: 0.5rem 0;">Email:</td>
                    <td style="border: none; text-align: right; padding: 0.5rem 0;">
                        <strong><?php echo htmlspecialchars($hr['company_mail'] ?? 'N/A'); ?></strong>
                    </td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; font-weight: 500; padding: 0.5rem 0;">Address:</td>
                    <td style="border: none; text-align: right; padding: 0.5rem 0;">
                        <strong><?php echo htmlspecialchars($hr['company_address'] ?? 'N/A'); ?></strong>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Job Statistics -->
        <div class="card">
            <div class="card-header">
                <h2>📊 Job Statistics</h2>
            </div>
            <table style="width: 100%; border: none;">
                <tr style="border: none;">
                    <td style="border: none; font-weight: 500; padding: 0.5rem 0;">Total Jobs:</td>
                    <td style="border: none; text-align: right; padding: 0.5rem 0;">
                        <strong><?php echo $stats['total_jobs'] ?? 0; ?></strong>
                    </td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; font-weight: 500; padding: 0.5rem 0;">Active Jobs:</td>
                    <td style="border: none; text-align: right; padding: 0.5rem 0;">
                        <strong style="color: var(--success-color);"><?php echo $stats['active_jobs'] ?? 0; ?></strong>
                    </td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; font-weight: 500; padding: 0.5rem 0;">Closed Jobs:</td>
                    <td style="border: none; text-align: right; padding: 0.5rem 0;">
                        <strong style="color: var(--warning-color);"><?php echo $stats['closed_jobs'] ?? 0; ?></strong>
                    </td>
                </tr>
            </table>
        </div>
    </section>

    <!-- Application Statistics -->
    <section class="card mt-4">
        <div class="card-header">
            <h2>📈 Application Overview</h2>
        </div>
        <div class="grid grid-3">
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);">
                    <?php echo $appStats['total_applications'] ?? 0; ?>
                </div>
                <div style="color: var(--text-light);">Total Applications</div>
            </div>
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 2rem; font-weight: bold; color: var(--warning-color);">
                    <?php echo $appStats['pending_applications'] ?? 0; ?>
                </div>
                <div style="color: var(--text-light);">Pending</div>
            </div>
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 2rem; font-weight: bold; color: var(--success-color);">
                    <?php echo $appStats['accepted_applications'] ?? 0; ?>
                </div>
                <div style="color: var(--text-light);">Accepted</div>
            </div>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="card mt-4">
        <div class="card-header">
            <h2>🚀 Quick Actions</h2>
        </div>
        <div class="grid grid-3">
            <a href="post_job.php" class="btn btn-primary" style="text-align: center;">
                Post New Job
            </a>
            <a href="view_applicants.php" class="btn btn-secondary" style="text-align: center;">
                View Applicants
            </a>
            <a href="logout.php" class="btn btn-danger" style="text-align: center;">
                Logout
            </a>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
