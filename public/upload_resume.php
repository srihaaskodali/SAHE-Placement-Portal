<?php
/**
 * Resume Upload Page
 * Syllabus Compliant: PHP + MySQL
 */

require_once '../includes/config.php';
require_once '../includes/session_check.php';

if (!isStudent()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUserId();
$error = '';
$success = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['resume'])) {
    $file = $_FILES['resume'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = array('pdf', 'doc', 'docx', 'txt');

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 5000000) { // 5MB limit
                $fileContent = file_get_contents($fileTmpName);
                
                $insertQuery = "INSERT INTO RESUME (user_id, document, document_name) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param('ibs', $userId, $null, $fileName);
                $stmt->send_long_data(1, $fileContent);
                
                if ($stmt->execute()) {
                    $success = "Resume uploaded successfully!";
                } else {
                    $error = "Error uploading to database: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error = "File is too large (max 5MB).";
            }
        } else {
            $error = "Error uploading file.";
        }
    } else {
        $error = "Invalid file type. Allowed: PDF, DOC, DOCX, TXT.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $resumeId = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM RESUME WHERE resume_id = ? AND user_id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param('ii', $resumeId, $userId);
    $stmt->execute();
    $stmt->close();
    header('Location: upload_resume.php?success=Resume deleted');
    exit();
}

// Get existing resumes
$query = "SELECT resume_id, document_name, created_at FROM RESUME WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$resumes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Manage Resumes - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div style="max-width: 800px; margin: 2rem auto;">
        <div class="card">
            <div class="card-header">
                <h2>📄 Manage Your Resumes</h2>
                <p class="text-muted">Upload and manage your resumes for job applications</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success) || isset($_GET['success'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success ?: $_GET['success']); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="mb-4">
                <div class="form-group">
                    <label for="resume">Upload New Resume (PDF, DOC, DOCX, TXT - Max 5MB)</label>
                    <input type="file" id="resume" name="resume" required style="border: 1px solid var(--border-color); padding: 0.5rem; width: 100%; border-radius: 4px;">
                </div>
                <button type="submit" class="btn btn-primary">Upload Resume</button>
            </form>

            <h3>Your Uploaded Resumes</h3>
            <?php if (empty($resumes)): ?>
                <p class="text-center p-4">No resumes uploaded yet.</p>
            <?php else: ?>
                <table class="mt-2">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Upload Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resumes as $res): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($res['document_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($res['created_at'])); ?></td>
                                <td>
                                    <a href="upload_resume.php?delete=<?php echo $res['resume_id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="return confirm('Are you sure you want to delete this resume?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
