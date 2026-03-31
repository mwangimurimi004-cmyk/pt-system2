/**
 * Parent-Teacher Communication System - NIBS Technical College
 * Main JavaScript - Vanilla JS only, no frameworks
 */

// ========== Modal Functions ==========
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Close modal on overlay click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal-overlay.active');
        modals.forEach(m => {
            m.classList.remove('active');
            document.body.style.overflow = '';
        });
    }
});

// ========== Form Validation ==========
function validateForm(formId, rules) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    let isValid = true;
    const errors = [];
    
    rules.forEach(rule => {
        const field = form.querySelector(rule.selector);
        if (!field) return;
        
        const value = field.value.trim();
        let error = '';
        
        if (rule.required && !value) {
            error = rule.message || 'This field is required';
        } else if (rule.minLength && value.length < rule.minLength) {
            error = rule.message || `Minimum ${rule.minLength} characters required`;
        } else if (rule.pattern && !rule.pattern.test(value)) {
            error = rule.message || 'Invalid format';
        }
        
        if (error) {
            isValid = false;
            errors.push(error);
            field.classList.add('error');
        } else {
            field.classList.remove('error');
        }
    });
    
    if (!isValid && errors.length > 0) {
        alert(errors[0]);
    }
    return isValid;
}

// ========== Notification Simulation (Push-style) ==========
function showNotification(message, type = 'info') {
    if (typeof alert !== 'undefined') {
        alert(message);
    }
}

// ========== Confirm Dialog ==========
function confirmAction(message) {
    return confirm(message);
}

// ========== Toggle Sidebar on Mobile ==========
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('mobile-open');
    }
}

// ========== Initialize on DOM Ready ==========
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});
