<?php
/**
 * Company Selection Page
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
$error = '';
$success = '';

// Check if user already has a company assigned
$query = "SELECT hr_id FROM HRS WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header('Location: hr_dashboard.php');
    exit();
}
$stmt->close();

// Get all companies
$query = "SELECT company_id, company_name FROM COMPANY ORDER BY company_name";
$companies = $conn->query($query)->fetch_all(MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'select') {
        $companyId = intval($_POST['company_id'] ?? 0);
        if ($companyId > 0) {
            $insertQuery = "INSERT INTO HRS (user_id, company_id) VALUES (?, ?)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param('ii', $userId, $companyId);
            if ($stmt->execute()) {
                header('Location: hr_dashboard.php');
                exit();
            } else {
                $error = 'Error selecting company: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = 'Please select a valid company';
        }
    } else if ($action == 'create') {
        $companyName = trim($_POST['company_name'] ?? '');
        $companyMail = trim($_POST['company_mail'] ?? '');
        $companyAddress = trim($_POST['company_address'] ?? '');

        if (empty($companyName) || empty($companyMail)) {
            $error = 'Company name and email are required';
        } else {
            $conn->begin_transaction();
            try {
                $insertCompanyQuery = "INSERT INTO COMPANY (company_name, company_mail, company_address) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($insertCompanyQuery);
                $stmt->bind_param('sss', $companyName, $companyMail, $companyAddress);
                $stmt->execute();
                $companyId = $conn->insert_id;

                $insertHRQuery = "INSERT INTO HRS (user_id, company_id) VALUES (?, ?)";
                $stmt2 = $conn->prepare($insertHRQuery);
                $stmt2->bind_param('ii', $userId, $companyId);
                $stmt2->execute();

                $conn->commit();
                header('Location: hr_dashboard.php');
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                $error = 'Error creating company: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Select Company - Placement Portal';
include '../includes/header.php';
?>

<main class="container">
    <div style="max-width: 700px; margin: 2rem auto;">
        <div class="card">
            <div class="card-header">
                <h2>Complete Your HR Profile</h2>
                <p class="text-muted">Select an existing company or create a new one</p>
            </div>

            <div style="display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 2px solid var(--border-color);">
                <button type="button" onclick="showTab('select')" id="selectTab" style="padding: 1rem; border: none; background: none; cursor: pointer; font-weight: 500; border-bottom: 3px solid var(--primary-color); color: var(--primary-color);">
                    Select Existing Company
                </button>
                <button type="button" onclick="showTab('create')" id="createTab" style="padding: 1rem; border: none; background: none; cursor: pointer; font-weight: 500; border-bottom: 3px solid transparent; color: var(--text-light);">
                    Create New Company
                </button>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div id="selectContent">
                <form method="POST" action="select_company.php">
                    <div class="form-group">
                        <label for="company_id">Select Company</label>
                        <select id="company_id" name="company_id" required>
                            <option value="">-- Choose a Company --</option>
                            <?php foreach ($companies as $company): ?>
                                <option value="<?php echo $company['company_id']; ?>">
                                    <?php echo htmlspecialchars($company['company_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <input type="hidden" name="action" value="select">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Select Company</button>
                </form>
            </div>

            <div id="createContent" style="display: none;">
                <form method="POST" action="select_company.php">
                    <div class="form-group">
                        <label for="company_name">Company Name</label>
                        <input type="text" id="company_name" name="company_name" required>
                    </div>
                    <div class="form-group">
                        <label for="company_mail">Company Email</label>
                        <input type="email" id="company_mail" name="company_mail" required>
                    </div>
                    <div class="form-group">
                        <label for="company_address">Company Address</label>
                        <textarea id="company_address" name="company_address"></textarea>
                    </div>
                    <input type="hidden" name="action" value="create">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Company</button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    function showTab(tabName) {
        document.getElementById('selectContent').style.display = tabName === 'select' ? 'block' : 'none';
        document.getElementById('createContent').style.display = tabName === 'create' ? 'block' : 'none';
        
        document.getElementById('selectTab').style.borderBottomColor = tabName === 'select' ? 'var(--primary-color)' : 'transparent';
        document.getElementById('selectTab').style.color = tabName === 'select' ? 'var(--primary-color)' : 'var(--text-light)';
        
        document.getElementById('createTab').style.borderBottomColor = tabName === 'create' ? 'var(--primary-color)' : 'transparent';
        document.getElementById('createTab').style.color = tabName === 'create' ? 'var(--primary-color)' : 'var(--text-light)';
    }
</script>

<?php include '../includes/footer.php'; ?>
