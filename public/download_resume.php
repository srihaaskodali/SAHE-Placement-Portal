<?php
/**
 * Resume Download Handler
 * Syllabus Compliant: PHP
 */

require_once '../includes/config.php';
require_once '../includes/session_check.php';

checkLogin();

$resumeId = intval($_GET['resume_id'] ?? 0);

if ($resumeId <= 0) {
    die("Invalid resume ID");
}

// Get resume from database
$query = "SELECT document, document_name FROM RESUME WHERE resume_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $resumeId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $resume = $result->fetch_assoc();
    
    // Set headers for download
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"" . $resume['document_name'] . "\"");
    
    echo $resume['document'];
} else {
    die("Resume not found");
}

$stmt->close();
$conn->close();
?>
