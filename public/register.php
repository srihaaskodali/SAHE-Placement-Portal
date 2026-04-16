<?php
/**
 * Registration Page
 * Syllabus Compliant: PHP + MySQL
 */

// Include configuration and session management
require_once '../includes/config.php';
require_once '../includes/session_check.php';

// Initialize variables
$firstName = '';
$lastName = '';
$email = '';
$password = '';
$confirmPassword = '';
$userType = '';
$error = '';
$success = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['userType'] == 'student') {
        header('Location: student_dashboard.php');
        exit();
    } else if ($_SESSION['userType'] == 'hr') {
        header('Location: hr_dashboard.php');
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $userType = $_POST['userType'] ?? '';

    // Validate input
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($userType)) {
        $error = 'All fields are required';
    } else if ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        // Check if email already exists
        $checkQuery = "SELECT user_id FROM USERS WHERE email = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param('s', $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $error = 'Email address is already registered';
        } else {
            // Start transaction
            $conn->begin_transaction();

            try {
                // Insert into USERS table
                $insertUserQuery = "INSERT INTO USERS (first_name, last_name, email, password, userType) VALUES (?, ?, ?, ?, ?)";
                $userStmt = $conn->prepare($insertUserQuery);
                $userStmt->bind_param('sssss', $firstName, $lastName, $email, $password, $userType);
                $userStmt->execute();
                $userId = $conn->insert_id;

                if ($userType == 'student') {
                    // Insert into STUDENTS table with default values
                    $insertStudentQuery = "INSERT INTO STUDENTS (user_id, CGPA, backlogs) VALUES (?, 0.00, 0)";
                    $studentStmt = $conn->prepare($insertStudentQuery);
                    $studentStmt->bind_param('i', $userId);
                    $studentStmt->execute();
                    
                    $conn->commit();
                    $success = 'Registration successful! You can now login.';
                    // Reset form
                    $firstName = $lastName = $email = $userType = '';
                } else {
                    // For HR, we need to link to a company. 
                    // Set session variables so select_company.php can verify the user
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['first_name'] = $firstName;
                    $_SESSION['last_name'] = $lastName;
                    $_SESSION['email'] = $email;
                    $_SESSION['userType'] = $userType;
                    
                    $conn->commit();
                    header('Location: select_company.php');
                    exit();
                }
            } catch (Exception $e) {
                $conn->rollback();
                $error = 'Registration failed: ' . $e->getMessage();
            }
        }
        $checkStmt->close();
    }
}

$pageTitle = 'Register - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div style="max-width: 600px; margin: 2rem auto;">
        <div class="card">
            <div class="card-header">
                <h2>Create an Account</h2>
            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" action="register.php" onsubmit="return validateRegistrationForm()">
                <div class="grid grid-2">
                    <!-- First Name -->
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <input 
                            type="text" 
                            id="firstName" 
                            name="firstName" 
                            value="<?php echo htmlspecialchars($firstName); ?>" 
                            required
                        >
                    </div>

                    <!-- Last Name -->
                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <input 
                            type="text" 
                            id="lastName" 
                            name="lastName" 
                            value="<?php echo htmlspecialchars($lastName); ?>" 
                            required
                        >
                    </div>
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($email); ?>" 
                        required
                    >
                </div>

                <div class="grid grid-2">
                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                        >
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input 
                            type="password" 
                            id="confirmPassword" 
                            name="confirmPassword" 
                            required
                        >
                    </div>
                </div>

                <!-- User Type Selection -->
                <div class="form-group">
                    <label for="userType">Register As</label>
                    <select id="userType" name="userType" required>
                        <option value="">-- Select User Type --</option>
                        <option value="student" <?php echo ($userType == 'student') ? 'selected' : ''; ?>>Student</option>
                        <option value="hr" <?php echo ($userType == 'hr') ? 'selected' : ''; ?>>HR / Company Representative</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
            </form>

            <!-- Login Link -->
            <div style="text-align: center; margin-top: 1.5rem;">
                <p>Already have an account? <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">Login here</a></p>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
