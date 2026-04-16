<?php
/**
 * Student Dashboard
 * Syllabus Compliant: PHP + MySQL
 */

// Include configuration and session management
require_once '../includes/config.php';
require_once '../includes/session_check.php';

// Verify user is a student
if (!isStudent()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUserId();
$userName = getCurrentUserName();

// Get student information
$query = "SELECT s.student_id, s.CGPA, s.backlogs, s.skills 
          FROM STUDENTS s 
          WHERE s.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

$studentId = $student['student_id'];

// Handle profile update
if (isset($_POST['update_profile'])) {
    $cgpa = $_POST['cgpa'];
    $backlogs = $_POST['backlogs'];
    $skills = $_POST['skills'];

    $updateQuery = "UPDATE STUDENTS SET CGPA = ?, backlogs = ?, skills = ? WHERE user_id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("disi", $cgpa, $backlogs, $skills, $userId);
    $updateStmt->execute();
    $updateStmt->close();

    header("Location: student_dashboard.php?success=Profile updated successfully");
    exit();
}

// Get statistics
// Total jobs
$totalJobsQuery = "SELECT COUNT(*) as total FROM JOBS WHERE closing_date > NOW()";
$totalJobs = $conn->query($totalJobsQuery)->fetch_assoc()['total'];

// Total applied
$appliedQuery = "SELECT COUNT(*) as total FROM APPLICATIONS WHERE student_id = ?";
$appliedStmt = $conn->prepare($appliedQuery);
$appliedStmt->bind_param('i', $studentId);
$appliedStmt->execute();
$totalApplied = $appliedStmt->get_result()->fetch_assoc()['total'];
$appliedStmt->close();

// Application stats
$statsQuery = "SELECT 
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
              FROM APPLICATIONS WHERE student_id = ?";
$statsStmt = $conn->prepare($statsQuery);
$statsStmt->bind_param('i', $studentId);
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();
$statsStmt->close();

// Recent jobs
$recentJobsQuery = "SELECT j.*, c.company_name FROM JOBS j JOIN COMPANY c ON j.company_id = c.company_id WHERE j.closing_date > NOW() ORDER BY j.posting_date DESC LIMIT 5";
$recentJobs = $conn->query($recentJobsQuery)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Student Dashboard - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <section class="hero">
        <h1>Welcome, <?php echo htmlspecialchars($userName); ?>!</h1>
        <p>Manage your job applications and explore new opportunities</p>
    </section>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success mt-2">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-2 mt-4">
        <!-- Profile Card -->
        <div class="card">
            <div class="card-header">
                <h2>📊 Your Profile</h2>
            </div>
            <form method="POST" action="student_dashboard.php">
                <div class="form-group">
                    <label>CGPA</label>
                    <input type="number" step="0.01" name="cgpa" value="<?php echo htmlspecialchars($student['CGPA']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Backlogs</label>
                    <input type="number" name="backlogs" value="<?php echo htmlspecialchars($student['backlogs']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Skills (comma separated)</label>
                    <textarea name="skills"><?php echo htmlspecialchars($student['skills']); ?></textarea>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
            </form>
        </div>

        <!-- Stats Card -->
        <div class="card">
            <div class="card-header">
                <h2>📈 Quick Stats</h2>
            </div>
            <div class="grid grid-2">
                <div class="text-center p-2" style="background: var(--light-bg); border-radius: 8px;">
                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo $totalJobs; ?></div>
                    <div class="text-muted">Active Jobs</div>
                </div>
                <div class="text-center p-2" style="background: var(--light-bg); border-radius: 8px;">
                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo $totalApplied; ?></div>
                    <div class="text-muted">Applied</div>
                </div>
                <div class="text-center p-2" style="background: #d1fae5; border-radius: 8px;">
                    <div style="font-size: 2rem; font-weight: bold; color: #065f46;"><?php echo $stats['accepted'] ?? 0; ?></div>
                    <div class="text-muted">Accepted</div>
                </div>
                <div class="text-center p-2" style="background: #fee2e2; border-radius: 8px;">
                    <div style="font-size: 2rem; font-weight: bold; color: #7f1d1d;"><?php echo $stats['rejected'] ?? 0; ?></div>
                    <div class="text-muted">Rejected</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Jobs -->
    <section class="mt-4">
        <div class="card">
            <div class="card-header">
                <h2>🆕 Recent Job Postings</h2>
            </div>
            <?php if (empty($recentJobs)): ?>
                <p class="text-center p-4">No active job postings found.</p>
            <?php else: ?>
                <div class="grid grid-1">
                    <?php foreach ($recentJobs as $job): ?>
                        <div style="border: 1px solid var(--border-color); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h3 style="color: var(--primary-color);"><?php echo htmlspecialchars($job['company_name']); ?></h3>
                                    <p><?php echo htmlspecialchars(substr($job['job_description'], 0, 100)) . '...'; ?></p>
                                </div>
                                <a href="apply_job.php?job_id=<?php echo $job['job_id']; ?>" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-2">
                    <a href="view_jobs.php" class="btn btn-primary">View All Jobs</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
