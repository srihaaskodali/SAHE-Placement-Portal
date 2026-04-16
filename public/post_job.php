<?php
/**
 * Post Job Page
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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = trim($_POST['job_description'] ?? '');
    $salary = trim($_POST['salary_information'] ?? '');
    $cgpa = floatval($_POST['cgpa_requirement'] ?? 0);
    $backlogs = intval($_POST['backlog_requirement'] ?? 0);
    $closingDate = $_POST['closing_date'] ?? '';

    if (empty($description) || empty($closingDate)) {
        $error = "Job description and closing date are required.";
    } else {
        $insertQuery = "INSERT INTO JOBS (company_id, job_description, salary_information, CGPA_requirement, backlog_requirement, closing_date) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param('issdis', $companyId, $description, $salary, $cgpa, $backlogs, $closingDate);
        
        if ($stmt->execute()) {
            $success = "Job posted successfully!";
        } else {
            $error = "Error posting job: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = 'Post a Job - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div style="max-width: 800px; margin: 2rem auto;">
        <div class="card">
            <div class="card-header">
                <h2>Post a New Job Opening</h2>
                <p class="text-muted">Fill in the details for the new job posting</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="job_description">Job Description</label>
                    <textarea id="job_description" name="job_description" required placeholder="Describe the role, responsibilities, and requirements..."></textarea>
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="salary_information">Salary Information</label>
                        <input type="text" id="salary_information" name="salary_information" placeholder="e.g. $50,000 - $70,000 per year">
                    </div>
                    <div class="form-group">
                        <label for="closing_date">Closing Date</label>
                        <input type="date" id="closing_date" name="closing_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="cgpa_requirement">Minimum CGPA Requirement</label>
                        <input type="number" step="0.01" id="cgpa_requirement" name="cgpa_requirement" value="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="backlog_requirement">Maximum Backlogs Allowed</label>
                        <input type="number" id="backlog_requirement" name="backlog_requirement" value="0" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Post Job</button>
            </form>
            
            <div class="text-center mt-3">
                <a href="hr_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
