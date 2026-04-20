// Form Validation Functions
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^[0-9]{10,}$/;
    return phoneRegex.test(phone.replace(/\D/g, ''));
}

// Validate Order Form
function validateOrderForm() {
    const fullName = document.getElementById('fullName').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const menu = document.getElementById('menu').value;
    const address = document.getElementById('address').value.trim();
    const date = document.getElementById('date').value;

    if (!fullName) {
        showAlert('Please enter your full name', 'error');
        return false;
    }

    if (!validateEmail(email)) {
        showAlert('Please enter a valid email address', 'error');
        return false;
    }

    if (!validatePhone(phone)) {
        showAlert('Please enter a valid phone number (at least 10 digits)', 'error');
        return false;
    }

    if (!menu) {
        showAlert('Please select a menu item', 'error');
        return false;
    }

    if (!address) {
        showAlert('Please enter your address', 'error');
        return false;
    }

    if (!date) {
        showAlert('Please select a date', 'error');
        return false;
    }

    return true;
}

// Validate Contact Form
function validateContactForm() {
    const fullName = document.getElementById('contactName').value.trim();
    const email = document.getElementById('contactEmail').value.trim();
    const phone = document.getElementById('contactPhone').value.trim();
    const location = document.getElementById('location').value.trim();
    const message = document.getElementById('message').value.trim();

    if (!fullName) {
        showAlert('Please enter your full name', 'error');
        return false;
    }

    if (!validateEmail(email)) {
        showAlert('Please enter a valid email address', 'error');
        return false;
    }

    if (!validatePhone(phone)) {
        showAlert('Please enter a valid phone number', 'error');
        return false;
    }

    if (!location) {
        showAlert('Please enter your location', 'error');
        return false;
    }

    if (!message) {
        showAlert('Please enter a message', 'error');
        return false;
    }

    if (message.length < 10) {
        showAlert('Message must be at least 10 characters long', 'error');
        return false;
    }

    return true;
}

// Validate Login Form
function validateLoginForm() {
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;

    if (!validateEmail(email)) {
        showAlert('Please enter a valid email address', 'error');
        return false;
    }

    if (!password) {
        showAlert('Please enter your password', 'error');
        return false;
    }

    if (password.length < 6) {
        showAlert('Password must be at least 6 characters', 'error');
        return false;
    }

    return true;
}

// Show Alert Messages
function showAlert(message, type) {
    const alertContainer = document.getElementById('alertContainer');
    if (alertContainer) {
        const alertClass = type === 'error' ? 'error-message' : type === 'success' ? 'success-message' : 'info-message';
        alertContainer.innerHTML = `<div class="${alertClass}">${message}</div>`;
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        alert(message);
    }
}

// Format Phone Number
function formatPhoneNumber(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length > 10) {
        value = value.slice(0, 10);
    }
    input.value = value;
}

// Set minimum date to today
function setMinimumDate() {
    const dateInput = document.getElementById('date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }
}

// Gallery Lightbox
document.addEventListener('DOMContentLoaded', function() {
    setMinimumDate();
    
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
        });
    });
});

// Smooth Scroll for Navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Active Navigation Link
document.addEventListener('DOMContentLoaded', function() {
    const currentLocation = location.pathname;
    const navLinks = document.querySelectorAll('.nav a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentLocation || link.href === window.location.href) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
});
