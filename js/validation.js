/**
 * Placement Portal - Form Validation
 * Basic client-side validation for forms
 */

// Validate email format
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Validate password strength
function validatePassword(password) {
    // Password must be at least 6 characters
    return password.length >= 6;
}

// Validate CGPA (0-10 scale)
function validateCGPA(cgpa) {
    const value = parseFloat(cgpa);
    return value >= 0 && value <= 10;
}

// Validate backlogs (non-negative integer)
function validateBacklogs(backlogs) {
    const value = parseInt(backlogs);
    return value >= 0 && !isNaN(value);
}

// Show error message
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }
}

// Clear error messages
function clearErrors() {
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(msg => msg.remove());
    const errorFields = document.querySelectorAll('.error');
    errorFields.forEach(field => field.classList.remove('error'));
}

// Validate login form
function validateLoginForm() {
    clearErrors();
    let isValid = true;

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    if (!email) {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email');
        isValid = false;
    }

    if (!password) {
        showError('password', 'Password is required');
        isValid = false;
    }

    return isValid;
}

// Validate registration form
function validateRegistrationForm() {
    clearErrors();
    let isValid = true;

    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const userType = document.getElementById('userType').value;

    if (!firstName) {
        showError('firstName', 'First name is required');
        isValid = false;
    }

    if (!lastName) {
        showError('lastName', 'Last name is required');
        isValid = false;
    }

    if (!email) {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email');
        isValid = false;
    }

    if (!password) {
        showError('password', 'Password is required');
        isValid = false;
    } else if (!validatePassword(password)) {
        showError('password', 'Password must be at least 6 characters');
        isValid = false;
    }

    if (password !== confirmPassword) {
        showError('confirmPassword', 'Passwords do not match');
        isValid = false;
    }

    if (!userType) {
        showError('userType', 'Please select a user type');
        isValid = false;
    }

    return isValid;
}

// Validate student profile form
function validateStudentProfileForm() {
    clearErrors();
    let isValid = true;

    const cgpa = document.getElementById('cgpa').value;
    const backlogs = document.getElementById('backlogs').value;

    if (!cgpa) {
        showError('cgpa', 'CGPA is required');
        isValid = false;
    } else if (!validateCGPA(cgpa)) {
        showError('cgpa', 'CGPA must be between 0 and 10');
        isValid = false;
    }

    if (backlogs === '') {
        showError('backlogs', 'Backlogs is required');
        isValid = false;
    } else if (!validateBacklogs(backlogs)) {
        showError('backlogs', 'Backlogs must be a non-negative number');
        isValid = false;
    }

    return isValid;
}

// Validate job application form
function validateJobApplicationForm() {
    clearErrors();

    const selected = document.querySelector('input[name="resume_id"]:checked');

    if (!selected) {
        alert("Please select a resume");
        return false;
    }

    return true;
}

// Validate job posting form
function validateJobPostingForm() {
    clearErrors();
    let isValid = true;

    const jobDescription = document.getElementById('job_description').value.trim();
    const cgpaRequirement = document.getElementById('cgpa_requirement').value;
    const closingDate = document.getElementById('closing_date').value;

    if (!jobDescription) {
        showError('job_description', 'Job description is required');
        isValid = false;
    }

    if (!cgpaRequirement) {
        showError('cgpa_requirement', 'CGPA requirement is required');
        isValid = false;
    } else if (!validateCGPA(cgpaRequirement)) {
        showError('cgpa_requirement', 'CGPA must be between 0 and 10');
        isValid = false;
    }

    if (!closingDate) {
        showError('closing_date', 'Closing date is required');
        isValid = false;
    }

    return isValid;
}

// Add CSS styles for error messages
const style = document.createElement('style');
style.textContent = `
    .error {
        border-color: #ef4444 !important;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
`;
document.head.appendChild(style);
