document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const loginBtn = document.querySelector('.login-btn');
    const btnText = document.querySelector('.btn-text');
    const loadingSpinner = document.querySelector('.loading-spinner');

    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // Email validation
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Password validation
    function validatePassword(password) {
        return password.length >= 6;
    }

    // Show error message
    function showError(inputId, message) {
        const errorElement = document.getElementById(inputId + 'Error');
        errorElement.textContent = message;
        errorElement.classList.add('show');
        document.getElementById(inputId).style.borderColor = '#e74c3c';
    }

    // Clear error message
    function clearError(inputId) {
        const errorElement = document.getElementById(inputId + 'Error');
        errorElement.classList.remove('show');
        document.getElementById(inputId).style.borderColor = '#e1e5e9';
    }

    // Input event listeners for real-time validation
    emailInput.addEventListener('input', function() {
        clearError('email');
        if (this.value && !validateEmail(this.value)) {
            showError('email', 'Format email tidak valid');
        }
    });

    passwordInput.addEventListener('input', function() {
        clearError('password');
        if (this.value && !validatePassword(this.value)) {
            showError('password', 'Password minimal 6 karakter');
        }
    });

    // Form submission
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        let isValid = true;

        // Clear previous errors
        clearError('email');
        clearError('password');

        // Validate email
        if (!email) {
            showError('email', 'Email wajib diisi');
            isValid = false;
        } else if (!validateEmail(email)) {
            showError('email', 'Format email tidak valid');
            isValid = false;
        }

        // Validate password
        if (!password) {
            showError('password', 'Password wajib diisi');
            isValid = false;
        } else if (!validatePassword(password)) {
            showError('password', 'Password minimal 6 karakter');
            isValid = false;
        }

        if (isValid) {
            // Show loading state
            btnText.style.display = 'none';
            loadingSpinner.style.display = 'inline-block';
            loginBtn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // Demo credentials
                if (email === 'adminsmkbn@example.com' && password === 'Kamunanya28') {
                    showSuccessMessage('Login berhasil! Selamat datang.');
                    
                    // Redirect after success (simulate)
                    setTimeout(() => {
                        window.location.href = 'pages/admin.html';
                    }, 1500);
                } else {
                    showErrorMessage('Email atau password salah. Coba lagi.');
                }

                // Reset button state
                btnText.style.display = 'inline';
                loadingSpinner.style.display = 'none';
                loginBtn.disabled = false;
            }, 2000);
        }
    });

    // Success message
    function showSuccessMessage(message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'success-message';
        successDiv.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <span>${message}</span>
        `;
        
        // Add success message styles
        successDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #0e532bff;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(11, 59, 31, 0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInRight 0.3s ease-out;
        `;

        document.body.appendChild(successDiv);

        setTimeout(() => {
            successDiv.remove();
        }, 3000);
    }

    // Error message
    function showErrorMessage(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message-popup';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-circle"></i>
            <span>${message}</span>
        `;
        
        // Add error message styles
        errorDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #e74c3c;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInRight 0.3s ease-out;
        `;

        document.body.appendChild(errorDiv);

        setTimeout(() => {
            errorDiv.remove();
        }, 3000);
    }

    // Social login handlers
    document.querySelector('.google-btn').addEventListener('click', function() {
        alert('Login dengan Google akan diimplementasikan dengan Google OAuth API');
    });

    document.querySelector('.facebook-btn').addEventListener('click', function() {
        alert('Login dengan Facebook akan diimplementasikan dengan Facebook SDK');
    });

    // Remember me functionality
    const rememberMeCheckbox = document.getElementById('rememberMe');
    
    // Load saved credentials
    if (localStorage.getItem('rememberMe') === 'true') {
        const savedEmail = localStorage.getItem('savedEmail');
        if (savedEmail) {
            emailInput.value = savedEmail;
            rememberMeCheckbox.checked = true;
        }
    }

    // Save credentials when form is submitted
    loginForm.addEventListener('submit', function() {
        if (rememberMeCheckbox.checked) {
            localStorage.setItem('rememberMe', 'true');
            localStorage.setItem('savedEmail', emailInput.value);
        } else {
            localStorage.removeItem('rememberMe');
            localStorage.removeItem('savedEmail');
        }
    });

    // Add animation styles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    `;
    document.head.appendChild(style);

    // Demo info
    console.log('Demo Login Credentials:');
    console.log('Email: admin@example.com');
    console.log('Password: admin123');
});