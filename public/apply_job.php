<?php
/**
 * Job Application Page
 * Syllabus Compliant: PHP + MySQL
 */

require_once '../includes/config.php';
require_once '../includes/session_check.php';

if (!isStudent()) {
    header('Location: login.php');
    exit();
}

$jobId = intval($_GET['job_id'] ?? 0);
$userId = getCurrentUserId();

if ($jobId <= 0) {
    header('Location: view_jobs.php');
    exit();
}

// Get student info
$studentQuery = "SELECT student_id, CGPA, backlogs FROM STUDENTS WHERE user_id = ?";
$stmt = $conn->prepare($studentQuery);
$stmt->bind_param('i', $userId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$studentId = $student['student_id'];
$stmt->close();

// Get job details
$jobQuery = "SELECT j.*, c.company_name FROM JOBS j JOIN COMPANY c ON j.company_id = c.company_id WHERE j.job_id = ?";
$stmt = $conn->prepare($jobQuery);
$stmt->bind_param('i', $jobId);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) {
    header('Location: view_jobs.php');
    exit();
}

// Check if already applied
$checkQuery = "SELECT application_id FROM APPLICATIONS WHERE student_id = ? AND job_id = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param('ii', $studentId, $jobId);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    header('Location: my_applications.php?error=Already applied for this job');
    exit();
}
$stmt->close();

// Get student resumes
$resumeQuery = "SELECT resume_id, document_name FROM RESUME WHERE user_id = ?";
$stmt = $conn->prepare($resumeQuery);
$stmt->bind_param('i', $userId);
$stmt->execute();
$resumes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resumeId = intval($_POST['resume_id'] ?? 0);
    
    if ($resumeId <= 0) {
        $error = "Please select a resume to apply.";
    } else {
        // Final eligibility check
        if ($student['CGPA'] >= $job['CGPA_requirement'] && $student['backlogs'] <= $job['backlog_requirement']) {
            $insertQuery = "INSERT INTO APPLICATIONS (student_id, job_id, resume_id) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param('iii', $studentId, $jobId, $resumeId);
            if ($stmt->execute()) {
                header('Location: my_applications.php?success=Application submitted successfully');
                exit();
            } else {
                $error = "Error submitting application: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "You are not eligible for this job.";
        }
    }
}

$pageTitle = 'Apply for Job - ' . $job['company_name'];
include '../includes/header.php';
?>

<main class="container">
    <div style="max-width: 800px; margin: 2rem auto;">
        <div class="card">
            <div class="card-header">
                <h2>Apply for Job</h2>
                <h3 style="color: var(--primary-color);"><?php echo htmlspecialchars($job['company_name']); ?></h3>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="mb-4">
                <p><strong>Job Description:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($job['job_description'])); ?></p>
                <div class="grid grid-2 mt-2">
                    <p><strong>Salary:</strong> <?php echo htmlspecialchars($job['salary_information']); ?></p>
                    <p><strong>Closing Date:</strong> <?php echo date('M d, Y', strtotime($job['closing_date'])); ?></p>
                </div>
            </div>

            <div class="card mb-4" style="background: var(--light-bg);">
                <h3>Requirements Check</h3>
                <div class="grid grid-2 mt-2">
                    <div>
                        <p>Required CGPA: <?php echo $job['CGPA_requirement']; ?></p>
                        <p>Your CGPA: <?php echo $student['CGPA']; ?></p>
                    </div>
                    <div>
                        <p>Max Backlogs: <?php echo $job['backlog_requirement']; ?></p>
                        <p>Your Backlogs: <?php echo $student['backlogs']; ?></p>
                    </div>
                </div>
            </div>

            <?php if (empty($resumes)): ?>
                <div class="alert alert-warning">
                    You haven't uploaded any resumes yet. <a href="upload_resume.php">Upload a resume</a> to apply.
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Select Resume</label>
                        <?php foreach ($resumes as $resume): ?>
                            <div style="margin-bottom: 0.5rem;">
                                <input type="radio" name="resume_id" value="<?php echo $resume['resume_id']; ?>" id="res_<?php echo $resume['resume_id']; ?>" required>
                                <label for="res_<?php echo $resume['resume_id']; ?>" style="display: inline;"><?php echo htmlspecialchars($resume['document_name']); ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Application</button>
                </form>
            <?php endif; ?>
            
            <div class="text-center mt-3">
                <a href="view_jobs.php" class="btn btn-secondary">Back to Jobs</a>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
