<?php
/**
 * Login Page
 * Syllabus Compliant: PHP + MySQL
 */

// Include configuration and session management
require_once '../includes/config.php';
require_once '../includes/session_check.php';

// Initialize variables
$email = '';
$password = '';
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
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = $_POST['userType'] ?? '';

    // Validate input
    if (empty($email) || empty($password) || empty($userType)) {
        $error = 'All fields are required';
    } else {
        // Query database for user
        $query = "SELECT user_id, first_name, last_name, password, userType FROM USERS WHERE email = ? AND userType = ?";
        
        $stmt = $conn->prepare($query);
        
        if ($stmt) {
            $stmt->bind_param('ss', $email, $userType);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                // Verify password (simple comparison for academic project, should use password_hash/verify in production)
                if ($password === $user['password']) {
                    // Set session variables
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                    $_SESSION['email'] = $email;
                    $_SESSION['userType'] = $user['userType'];

                    // Redirect based on user type
                    if ($user['userType'] == 'student') {
                        header('Location: student_dashboard.php');
                        exit();
                    } else if ($user['userType'] == 'hr') {
                        header('Location: hr_dashboard.php');
                        exit();
                    }
                } else {
                    $error = 'Invalid email or password';
                }
            } else {
                $error = 'Invalid email or user type';
            }

            $stmt->close();
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    }
}

$pageTitle = 'Login - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div style="max-width: 500px; margin: 3rem auto;">
        <div class="card">
            <div class="card-header">
                <h2>User Login</h2>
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

            <!-- Login Form -->
            <form method="POST" action="login.php" onsubmit="return validateLoginForm()">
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

                <!-- User Type Selection -->
                <div class="form-group">
                    <label for="userType">Login As</label>
                    <select id="userType" name="userType" required>
                        <option value="">-- Select User Type --</option>
                        <option value="student" <?php echo ($userType == 'student') ? 'selected' : ''; ?>>Student</option>
                        <option value="hr" <?php echo ($userType == 'hr') ? 'selected' : ''; ?>>HR</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>

            <!-- Register Link -->
            <div style="text-align: center; margin-top: 1.5rem;">
                <p>Don't have an account? <a href="register.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">Register here</a></p>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
