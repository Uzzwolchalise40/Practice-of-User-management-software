// Register Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');
    const strengthBar = document.querySelector('.strength-bar');
    const strengthText = document.querySelector('.strength-text');
    const passwordMatch = document.getElementById('passwordMatch');
    const submitBtn = document.getElementById('submitBtn');
    
    if (registerForm) {
        // Real-time password strength check
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
            checkPasswordMatch();
        });
        
        // Real-time password match check
        confirmInput.addEventListener('input', checkPasswordMatch);
        
        // Form submission
        registerForm.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showToast('Please fix the errors in the form', 'error');
            }
        });
        
        // Photo upload feedback
        const photoInput = document.getElementById('photoInput');
        if (photoInput) {
            photoInput.addEventListener('change', function() {
                if (this.files[0]) {
                    showToast('Photo selected! Click Register to upload.', 'success');
                }
            });
        }
    }
    
    function checkPasswordStrength(password) {
        let strength = 0;
        let messages = [];
        
        // Length check
        if (password.length >= 8) strength += 25;
        else messages.push('At least 8 characters');
        
        // Lowercase check
        if (/[a-z]/.test(password)) strength += 25;
        else messages.push('One lowercase letter');
        
        // Uppercase check
        if (/[A-Z]/.test(password)) strength += 25;
        else messages.push('One uppercase letter');
        
        // Number check
        if (/[0-9]/.test(password)) strength += 25;
        else messages.push('One number');
        
        // Update UI
        strengthBar.style.width = strength + '%';
        
        // Set color based on strength
        if (strength < 50) {
            strengthBar.style.background = '#ff4757';
            strengthText.textContent = 'Weak Password';
        } else if (strength < 75) {
            strengthBar.style.background = '#ffa502';
            strengthText.textContent = 'Medium Password';
        } else {
            strengthBar.style.background = '#2ed573';
            strengthText.textContent = 'Strong Password';
        }
        
        // Show requirements if weak
        if (strength < 75 && messages.length > 0) {
            strengthText.textContent += ' - Needs: ' + messages.join(', ');
        }
        
        return strength;
    }
    
    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirm = confirmInput.value;
        
        if (!password || !confirm) {
            passwordMatch.textContent = '';
            passwordMatch.className = 'password-match';
            return false;
        }
        
        if (password === confirm) {
            passwordMatch.textContent = '✓ Passwords match';
            passwordMatch.className = 'password-match valid';
            return true;
        } else {
            passwordMatch.textContent = '✗ Passwords do not match';
            passwordMatch.className = 'password-match invalid';
            return false;
        }
    }
    
    function validateForm() {
        let isValid = true;
        const errors = [];
        
        // Check required fields
        const requiredFields = registerForm.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('invalid');
                errors.push(`${field.previousElementSibling.textContent} is required`);
            } else {
                field.classList.remove('invalid');
            }
        });
        
        // Check password strength
        const password = passwordInput.value;
        if (password && checkPasswordStrength(password) < 50) {
            isValid = false;
            errors.push('Password is too weak');
        }
        
        // Check password match
        if (!checkPasswordMatch()) {
            isValid = false;
            errors.push('Passwords do not match');
        }
        
        // Check email format
        const emailField = document.getElementById('email');
        if (emailField.value && !isValidEmail(emailField.value)) {
            isValid = false;
            errors.push('Invalid email format');
        }
        
        // Show errors if any
        if (errors.length > 0) {
            showToast(errors.join('<br>'), 'error');
        }
        
        return isValid;
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Add visual feedback for invalid fields
    registerForm.querySelectorAll('input').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.classList.add('invalid');
            } else {
                this.classList.remove('invalid');
            }
        });
        
        input.addEventListener('input', function() {
            this.classList.remove('invalid');
        });
    });
    
    // Add CSS for invalid fields
    const invalidStyle = document.createElement('style');
    invalidStyle.textContent = `
        .invalid {
            border-color: #ff4757 !important;
            background: rgba(255, 71, 87, 0.05) !important;
        }
        
        .invalid:focus {
            box-shadow: 0 0 0 3px rgba(255, 71, 87, 0.2) !important;
        }
    `;
    document.head.appendChild(invalidStyle);
});