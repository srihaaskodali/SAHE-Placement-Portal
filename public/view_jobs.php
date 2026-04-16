<?php
/**
 * Browse Jobs Page
 * Syllabus Compliant: PHP + MySQL
 */

require_once '../includes/config.php';
require_once '../includes/session_check.php';

if (!isStudent()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUserId();

// Get student info for eligibility check
$studentQuery = "SELECT student_id, CGPA, backlogs FROM STUDENTS WHERE user_id = ?";
$stmt = $conn->prepare($studentQuery);
$stmt->bind_param('i', $userId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$studentId = $student['student_id'];
$stmt->close();

// Get all active jobs
$jobsQuery = "SELECT j.*, c.company_name, c.company_mail, c.company_address 
              FROM JOBS j 
              JOIN COMPANY c ON j.company_id = c.company_id 
              WHERE j.closing_date > NOW() 
              ORDER BY j.posting_date DESC";
$jobs = $conn->query($jobsQuery)->fetch_all(MYSQLI_ASSOC);

// Get jobs already applied for
$appliedQuery = "SELECT job_id FROM APPLICATIONS WHERE student_id = ?";
$stmt = $conn->prepare($appliedQuery);
$stmt->bind_param('i', $studentId);
$stmt->execute();
$appliedResult = $stmt->get_result();
$appliedJobs = [];
while ($row = $appliedResult->fetch_assoc()) {
    $appliedJobs[] = $row['job_id'];
}
$stmt->close();

$pageTitle = 'Browse Jobs - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div class="card mb-4">
        <div class="card-header">
            <h2>🔍 Browse Available Jobs</h2>
            <p class="text-muted">Find opportunities that match your profile</p>
        </div>
    </div>

    <div class="grid grid-1">
        <?php if (empty($jobs)): ?>
            <div class="card text-center p-4">
                <p>No active job postings available at the moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($jobs as $job): ?>
                <?php 
                    $isEligible = ($student['CGPA'] >= $job['CGPA_requirement'] && $student['backlogs'] <= $job['backlog_requirement']);
                    $hasApplied = in_array($job['job_id'], $appliedJobs);
                ?>
                <div class="card mb-3">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h3 style="color: var(--primary-color);"><?php echo htmlspecialchars($job['company_name']); ?></h3>
                            <p class="text-muted mb-2"><?php echo htmlspecialchars($job['company_mail']); ?></p>
                            <div class="mb-2">
                                <strong>Description:</strong>
                                <p><?php echo nl2br(htmlspecialchars($job['job_description'])); ?></p>
                            </div>
                            <div class="grid grid-3 mb-2">
                                <div><strong>Salary:</strong> <?php echo htmlspecialchars($job['salary_information']); ?></div>
                                <div><strong>Min CGPA:</strong> <?php echo htmlspecialchars($job['CGPA_requirement']); ?></div>
                                <div><strong>Max Backlogs:</strong> <?php echo htmlspecialchars($job['backlog_requirement']); ?></div>
                            </div>
                            <p class="text-small text-muted">Closing Date: <?php echo date('M d, Y', strtotime($job['closing_date'])); ?></p>
                        </div>
                        <div style="text-align: right;">
                            <?php if ($hasApplied): ?>
                                <span class="btn btn-secondary" style="cursor: default; opacity: 0.7;">Already Applied</span>
                            <?php elseif (!$isEligible): ?>
                                <span class="btn btn-danger" style="cursor: default; opacity: 0.7;">Not Eligible</span>
                                <p class="text-small text-error mt-1">Check CGPA/Backlogs</p>
                            <?php else: ?>
                                <a href="apply_job.php?job_id=<?php echo $job['job_id']; ?>" class="btn btn-primary">Apply Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
