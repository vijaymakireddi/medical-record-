// Register Page Functionality

document.addEventListener('DOMContentLoaded', () => {
    const registerForm = document.getElementById('registerForm');
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const registerError = document.getElementById('registerError');
    const registerSuccess = document.getElementById('registerSuccess');

    // Toggle password visibility
    if (togglePassword) {
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = togglePassword.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }

    // Toggle confirm password visibility
    if (toggleConfirmPassword) {
        toggleConfirmPassword.addEventListener('click', () => {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            
            const icon = toggleConfirmPassword.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }

    // Real-time password match validation
    confirmPasswordInput.addEventListener('input', () => {
        if (confirmPasswordInput.value && passwordInput.value !== confirmPasswordInput.value) {
            confirmPasswordInput.setCustomValidity('Passwords do not match');
            confirmPasswordInput.style.borderColor = '#ef4444';
        } else {
            confirmPasswordInput.setCustomValidity('');
            confirmPasswordInput.style.borderColor = '#e5e7eb';
        }
    });

    passwordInput.addEventListener('input', () => {
        if (confirmPasswordInput.value) {
            if (passwordInput.value !== confirmPasswordInput.value) {
                confirmPasswordInput.setCustomValidity('Passwords do not match');
                confirmPasswordInput.style.borderColor = '#ef4444';
            } else {
                confirmPasswordInput.setCustomValidity('');
                confirmPasswordInput.style.borderColor = '#10b981';
            }
        }
    });

    // Handle registration form submission
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Hide previous messages
            registerError.style.display = 'none';
            registerSuccess.style.display = 'none';
            
            // Get form data
            const fullName = document.getElementById('fullName').value.trim();
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const role = document.getElementById('role').value;
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const agreeTerms = document.getElementById('agreeTerms').checked;
            
            // Validation
            if (!fullName || !username || !email || !role || !password || !confirmPassword) {
                registerError.textContent = 'Please fill in all fields';
                registerError.style.display = 'block';
                return;
            }

            if (password !== confirmPassword) {
                registerError.textContent = 'Passwords do not match';
                registerError.style.display = 'block';
                return;
            }

            if (password.length < 6) {
                registerError.textContent = 'Password must be at least 6 characters long';
                registerError.style.display = 'block';
                return;
            }

            if (!agreeTerms) {
                registerError.textContent = 'You must agree to the Terms & Conditions';
                registerError.style.display = 'block';
                return;
            }

            // Validate username format
            const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
            if (!usernameRegex.test(username)) {
                registerError.textContent = 'Username must be 3-20 characters (letters, numbers, underscore only)';
                registerError.style.display = 'block';
                return;
            }

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                registerError.textContent = 'Please enter a valid email address';
                registerError.style.display = 'block';
                return;
            }

            try {
                showLoading();
                
                console.log('Sending registration request...');
                console.log('API URL:', API_CONFIG.BASE_URL + API_CONFIG.ENDPOINTS.REGISTER);
                console.log('Data:', { full_name: fullName, username, email, role });
                
                const response = await api.post(API_CONFIG.ENDPOINTS.REGISTER, {
                    full_name: fullName,
                    username: username,
                    email: email,
                    role: role,
                    password: password
                });
                
                hideLoading();
                
                console.log('Response received:', response);
                
                if (response && response.success) {
                    registerSuccess.textContent = response.message + ' Redirecting to login...';
                    registerSuccess.style.display = 'block';
                    registerForm.reset();
                    
                    // Redirect to login page after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'index.html';
                    }, 2000);
                } else {
                    registerError.textContent = response.message || 'Registration failed. Please try again.';
                    registerError.style.display = 'block';
                }
            } catch (error) {
                hideLoading();
                console.error('Registration error:', error);
                
                let errorMessage = 'An error occurred. Please try again.';
                
                // Check if it's a network error
                if (error.message && error.message.includes('Failed to fetch')) {
                    errorMessage = 'Cannot connect to server. Please ensure XAMPP is running and the database is configured correctly.';
                } else if (error.message) {
                    errorMessage = error.message;
                }
                
                registerError.innerHTML = errorMessage + '<br><small>Check browser console (F12) for details.</small>';
                registerError.style.display = 'block';
            }
        });
    }

    // Add enter key support
    const inputs = registerForm.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && input.type !== 'submit') {
                e.preventDefault();
                const form = input.form;
                const index = Array.prototype.indexOf.call(form, input);
                if (form.elements[index + 1]) {
                    form.elements[index + 1].focus();
                } else {
                    registerForm.dispatchEvent(new Event('submit'));
                }
            }
        });
    });
});
