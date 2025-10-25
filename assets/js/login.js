// Login Page Functionality

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const loginError = document.getElementById('loginError');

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

    // Handle login form submission
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Hide previous errors
            loginError.style.display = 'none';
            
            // Get form data
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                loginError.textContent = 'Please enter both username and password';
                loginError.style.display = 'block';
                return;
            }

            try {
                showLoading();
                
                const response = await api.post(API_CONFIG.ENDPOINTS.LOGIN, {
                    username: username,
                    password: password
                });
                
                hideLoading();
                
                if (response && response.success) {
                    // Store user data in sessionStorage
                    sessionStorage.setItem('user', JSON.stringify(response.data));
                    
                    // Redirect to dashboard
                    window.location.href = 'dashboard.html';
                } else {
                    loginError.textContent = response.message || 'Login failed. Please try again.';
                    loginError.style.display = 'block';
                }
            } catch (error) {
                hideLoading();
                loginError.textContent = 'An error occurred. Please try again.';
                loginError.style.display = 'block';
            }
        });
    }

    // Add enter key support
    const inputs = document.querySelectorAll('#username, #password');
    inputs.forEach(input => {
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                loginForm.dispatchEvent(new Event('submit'));
            }
        });
    });
});
