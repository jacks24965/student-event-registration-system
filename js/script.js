// =============================================
// Student Event Registration System - JavaScript
// =============================================

// --- Event Data (fees per participant) ---
const eventFees = {
    'Web Development Workshop': 15,
    'JavaScript Workshop': 10,
    'UI/UX Design Seminar': 20,
    'Python for Beginners': 12,
    'Database Design Bootcamp': 18
};

// --- Initialize on DOM load ---
document.addEventListener('DOMContentLoaded', function () {
    initFeeCalculation();
    initFormValidation();
});

// =============================================
// Feature 1: Dynamic Fee Calculation
// =============================================
function initFeeCalculation() {
    const eventSelect = document.getElementById('event');
    const participantsInput = document.getElementById('participants');
    const feePerParticipantEl = document.getElementById('fee-per-participant');
    const totalFeeEl = document.getElementById('total-fee');

    if (!eventSelect || !participantsInput) return;

    function updateFeeSummary() {
        const eventName = eventSelect.value;
        const participants = parseInt(participantsInput.value) || 0;
        const feePerPerson = eventFees[eventName] || 0;
        const totalFee = feePerPerson * participants;

        feePerParticipantEl.textContent = 'RM' + feePerPerson;
        totalFeeEl.textContent = 'RM' + totalFee;
    }

    eventSelect.addEventListener('change', updateFeeSummary);
    participantsInput.addEventListener('input', updateFeeSummary);

    // Initial calculation
    updateFeeSummary();
}

// =============================================
// Feature 2: Client-Side Form Validation
// =============================================
function initFormValidation() {
    const form = document.getElementById('registration-form');
    if (!form) return;

    // Real-time validation on blur
    const fields = form.querySelectorAll('input, select');
    fields.forEach(function (field) {
        field.addEventListener('blur', function () {
            validateField(field);
        });
        field.addEventListener('input', function () {
            // Clear error on input
            clearFieldError(field);
        });
    });

    // Submit validation
    form.addEventListener('submit', function (e) {
        let isValid = true;
        fields.forEach(function (field) {
            if (!validateField(field)) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            showToast('Please correct the errors in the form.', 'error');
        }
    });
}

function validateField(field) {
    const name = field.name;
    const value = field.value.trim();
    let valid = true;
    let message = '';

    switch (name) {
        case 'student_name':
            if (!value) {
                valid = false;
                message = 'Full name is required.';
            } else if (value.length < 2) {
                valid = false;
                message = 'Name must be at least 2 characters.';
            } else if (!/^[A-Za-z\s'-]+$/.test(value)) {
                valid = false;
                message = 'Name can only contain letters, spaces, hyphens, and apostrophes.';
            }
            break;

        case 'student_id':
            if (!value) {
                valid = false;
                message = 'Student ID is required.';
            } else if (!/^[A-Za-z]\d{5,}$/.test(value)) {
                valid = false;
                message = 'Student ID must start with a letter followed by at least 5 digits (e.g. A12345).';
            }
            break;

        case 'email':
            if (!value) {
                valid = false;
                message = 'Email is required.';
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                valid = false;
                message = 'Please enter a valid email address.';
            }
            break;

        case 'phone':
            if (!value) {
                valid = false;
                message = 'Phone number is required.';
            } else if (!/^[\d\s\-\+()]{8,15}$/.test(value)) {
                valid = false;
                message = 'Please enter a valid phone number (8-15 digits).';
            }
            break;

        case 'event':
            if (!value) {
                valid = false;
                message = 'Please select an event.';
            }
            break;

        case 'participants':
            const num = parseInt(value);
            if (!value) {
                valid = false;
                message = 'Number of participants is required.';
            } else if (isNaN(num) || num < 1) {
                valid = false;
                message = 'Must be at least 1 participant.';
            } else if (num > 50) {
                valid = false;
                message = 'Maximum 50 participants per registration.';
            }
            break;
    }

    if (!valid) {
        showFieldError(field, message);
    } else {
        clearFieldError(field);
    }
    return valid;
}

function showFieldError(field, message) {
    field.classList.add('input-error');
    let errorEl = field.parentNode.querySelector('.error-msg');
    if (errorEl) {
        errorEl.textContent = message;
        errorEl.style.display = 'block';
    }
}

function clearFieldError(field) {
    field.classList.remove('input-error');
    let errorEl = field.parentNode.querySelector('.error-msg');
    if (errorEl) {
        errorEl.style.display = 'none';
    }
}

// =============================================
// Feature 3: Toast Notification (no refresh)
// =============================================
function showToast(message, type) {
    // Remove existing toast
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = 'toast' + (type === 'error' ? ' error' : '');
    toast.innerHTML = '<h4>' + (type === 'error' ? 'Validation Error' : 'Success') + '</h4><p>' + message + '</p>';
    document.body.appendChild(toast);

    setTimeout(function () {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(function () { toast.remove(); }, 300);
    }, 4000);
}

// =============================================
// Feature 4: Dynamic Confirmation (AJAX-like)
// =============================================
function submitRegistration(event) {
    event.preventDefault();

    const form = document.getElementById('registration-form');
    const fields = form.querySelectorAll('input, select');
    let isValid = true;

    fields.forEach(function (field) {
        if (!validateField(field)) {
            isValid = false;
        }
    });

    if (!isValid) {
        showToast('Please correct the errors before submitting.', 'error');
        return false;
    }

    // Collect form data
    const formData = new FormData(form);

    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Submitting...';
    submitBtn.disabled = true;

    // Send via AJAX
    fetch('process_registration.php', {
        method: 'POST',
        body: formData
    })
    .then(function (response) { return response.text(); })
    .then(function (html) {
        // Parse the response to extract confirmation details
        document.open();
        document.write(html);
        document.close();
    })
    .catch(function (error) {
        showToast('An error occurred. Please try again.', 'error');
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });

    return false;
}
