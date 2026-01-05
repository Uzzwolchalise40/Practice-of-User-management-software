// Edit Profile Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editForm');
    const newPasswordInput = document.getElementById('new_password');
    const confirmInput = document.getElementById('confirm_password');
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    const saveBtn = document.getElementById('saveBtn');
    
    if (editForm) {
        // Password strength check
        if (newPasswordInput) {
            newPasswordInput.addEventListener('input', function() {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
            });
        }
        
        // Password match check
        if (confirmInput) {
            confirmInput.addEventListener('input', checkPasswordMatch);
        }
        
        // Form submission with confirmation
        editForm.addEventListener('submit', async function(e) {
            if (!validateEditForm()) {
                e.preventDefault();
                return;
            }
            
            // Check if password is being changed
            const currentPassword = document.getElementById('current_password');
            const newPassword = document.getElementById('new_password');
            
            if (newPassword && newPassword.value.trim()) {
                if (!currentPassword || !currentPassword.value.trim()) {
                    e.preventDefault();
                    showToast('Current password is required to change password', 'error');
                    return;
                }
                
                // Confirm password change
                const confirmed = await confirmDialog('Are you sure you want to change your password?');
                if (!confirmed) {
                    e.preventDefault();
                    return;
                }
            }
            
            // Check if photo is being uploaded
            if (photoInput && photoInput.files[0]) {
                const confirmed = await confirmDialog('Are you sure you want to change your profile photo?');
                if (!confirmed) {
                    e.preventDefault();
                    return;
                }
            }
            
            // Show loading on save button
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            saveBtn.disabled = true;
        });
        
        // Photo upload with preview
        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = this.files[0];
                if (file) {
                    // Validate file
                    if (file.size > 5 * 1024 * 1024) {
                        showToast('File too large! Maximum size is 5MB', 'error');
                        this.value = '';
                        return;
                    }
                    
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        showToast('Invalid file type! Allowed: JPG, PNG, GIF, WebP', 'error');
                        this.value = '';
                        return;
                    }
                    
                    // Preview image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        photoPreview.src = e.target.result;
                        showToast('New photo selected! Click Save to update.', 'success');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }
    
    function checkPasswordStrength(password) {
        if (!password) return;
        
        const strengthBar = document.querySelector('.strength-bar');
        const strengthText = document.querySelector('.strength-text');
        
        let strength = 0;
        if (password.length >= 8) strength += 25;
        if (/[a-z]/.test(password)) strength += 25;
        if (/[A-Z]/.test(password)) strength += 25;
        if (/[0-9]/.test(password)) strength += 25;
        
        if (strengthBar) strengthBar.style.width = strength + '%';
        
        if (strengthBar && strengthText) {
            if (strength < 50) {
                strengthBar.style.background = '#ff4757';
                strengthText.textContent = 'Weak';
            } else if (strength < 75) {
                strengthBar.style.background = '#ffa502';
                strengthText.textContent = 'Medium';
            } else {
                strengthBar.style.background = '#2ed573';
                strengthText.textContent = 'Strong';
            }
        }
    }
    
    function checkPasswordMatch() {
        if (!newPasswordInput || !confirmInput) return true;
        
        const password = newPasswordInput.value;
        const confirm = confirmInput.value;
        const passwordMatch = document.getElementById('passwordMatch');
        
        if (!password || !confirm) {
            if (passwordMatch) {
                passwordMatch.textContent = '';
                passwordMatch.className = 'password-match';
            }
            return true;
        }
        
        if (password === confirm) {
            if (passwordMatch) {
                passwordMatch.textContent = '✓ Passwords match';
                passwordMatch.className = 'password-match valid';
            }
            return true;
        } else {
            if (passwordMatch) {
                passwordMatch.textContent = '✗ Passwords do not match';
                passwordMatch.className = 'password-match invalid';
            }
            return false;
        }
    }
    
    function validateEditForm() {
        let isValid = true;
        const errors = [];
        
        // Check required fields
        const requiredFields = editForm.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('invalid');
                errors.push(`${field.previousElementSibling.textContent} is required`);
            } else {
                field.classList.remove('invalid');
            }
        });
        
        // Check email format
        const emailField = document.getElementById('email');
        if (emailField.value && !isValidEmail(emailField.value)) {
            isValid = false;
            errors.push('Invalid email format');
        }
        
        // Check new password if provided
        if (newPasswordInput && newPasswordInput.value.trim()) {
            const strength = checkPasswordStrength(newPasswordInput.value);
            if (strength < 50) {
                isValid = false;
                errors.push('New password is too weak');
            }
            
            if (!checkPasswordMatch()) {
                isValid = false;
                errors.push('New passwords do not match');
            }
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
    
    // Delete confirmation function (for delete button)
    window.confirmDelete = async function() {
        return await confirmDialog('Are you sure you want to delete this user? This action cannot be undone.');
    };
    
    // Real-time form validation
    editForm.querySelectorAll('input').forEach(input => {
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
});