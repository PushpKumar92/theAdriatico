<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        .background-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1557683316-973673baf926?q=80&w=2000') center/cover no-repeat;
            filter: blur(8px);
            z-index: 1;
        }
        .sparkling-lines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
            overflow: hidden;
        }
        .sparkle {
            position: absolute;
            width: 2px;
            height: 100px;
            background: linear-gradient(to bottom, transparent, rgba(255, 255, 255, 0.8), transparent);
            animation: sparkleMove linear infinite;
            opacity: 0.7;
        }
        @keyframes sparkleMove {
            0% {
                transform: translateY(-100px) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.7;
            }
            100% {
                transform: translateY(100vh) translateX(50px);
                opacity: 0;
            }
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 3;
        }
        .login-container {
            position: relative;
            z-index: 4;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            animation: fadeInUp 0.8s ease;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .login-card h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.6);
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .input-group-text {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            border-radius: 10px 0 0 10px;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: #fff;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px 0 rgba(116, 79, 168, 0.4);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px 0 rgba(116, 79, 168, 0.6);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        .btn-login:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        .form-check-label,
        .forgot-password {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
        }
        .forgot-password:hover {
            color: #fff;
            text-decoration: underline;
        }
        .login-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 2px solid rgba(255, 255, 255, 0.4);
        }
        .login-icon i {
            font-size: 40px;
            color: #fff;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.7);
            z-index: 10;
        }
        .password-toggle:hover {
            color: #fff;
        }
        .alert {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            backdrop-filter: blur(10px);
            border-radius: 10px;
        }
        .alert-danger {
            border-color: rgba(220, 53, 69, 0.6);
            background: rgba(220, 53, 69, 0.2);
        }
        .alert-success {
            border-color: rgba(25, 135, 84, 0.6);
            background: rgba(25, 135, 84, 0.2);
        }
        .spinner-border {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }
        .is-invalid {
            border-color: rgba(220, 53, 69, 0.8) !important;
        }
        .invalid-feedback {
            color: #ffcccc;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
<!-- Blurred Background -->
<div class="background-container"></div>
<!-- Sparkling Lines -->
<div class="sparkling-lines" id="sparklingLines"></div>
<!-- Overlay -->
<div class="overlay"></div>
<!-- Login Container -->
<div class="login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-sm-9">
                <div class="login-card">
                    <!-- Icon -->
                    <div class="login-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h2>Admin Login</h2>

                    <!-- Alert Messages -->
                    <div id="alertContainer"></div>

                    <!-- Login Form -->
                    <form id="loginForm" method="POST" action="{{ route('admin.login.submit') }}">
                     @csrf
                        
                        <!-- CSRF Token (for Laravel) - Remove if not using Laravel -->
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrfToken">

                        <!-- Email Input -->
                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="emailInput"
                                    class="form-control" 
                                    placeholder="Email Address" 
                                    required
                                    autocomplete="email">
                            </div>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-4 position-relative">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input 
                                    type="password" 
                                    name="password" 
                                    class="form-control" 
                                    id="passwordField" 
                                    placeholder="Password" 
                                    required
                                    autocomplete="current-password">
                                <span class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback" id="passwordError"></div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">
                                    Remember Me
                                </label>
                            </div>
                            <a href="{{route('password.request')}}" class="forgot-password">Forgot Password?</a>
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="btn btn-login w-100" id="loginBtn">
                            <span id="btnText">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </span>
                            <span id="btnSpinner" class="d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Logging in...
                            </span>
                        </button>
                    </form>

                    <!-- Copyright -->
                    <div class="text-center mt-4">
                        <p class="text-white mb-0">
                            <small>© 2025 Admin Panel. All rights reserved.</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Password Visibility
    function togglePassword() {
        const passwordField = document.getElementById('passwordField');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Create Sparkling Lines
    function createSparklingLines() {
        const container = document.getElementById('sparklingLines');
        const numberOfSparkles = 15;

        for (let i = 0; i < numberOfSparkles; i++) {
            const sparkle = document.createElement('div');
            sparkle.classList.add('sparkle');
            
            sparkle.style.left = Math.random() * 100 + '%';
            sparkle.style.animationDuration = (Math.random() * 3 + 2) + 's';
            sparkle.style.animationDelay = Math.random() * 5 + 's';
            
            container.appendChild(sparkle);
        }
    }

    // Show Alert Message
    function showAlert(message, type = 'danger') {
        const alertContainer = document.getElementById('alertContainer');
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show mb-3`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        alertContainer.innerHTML = '';
        alertContainer.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }

    // Clear Field Error
    function clearError(fieldId) {
        const field = document.getElementById(fieldId);
        const errorDiv = document.getElementById(fieldId + 'Error');
        field.classList.remove('is-invalid');
        if (errorDiv) errorDiv.textContent = '';
    }

    // Show Field Error
    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const errorDiv = document.getElementById(fieldId + 'Error');
        field.classList.add('is-invalid');
        if (errorDiv) errorDiv.textContent = message;
    }

    // Form Validation
    function validateForm() {
        let isValid = true;
        const email = document.getElementById('emailInput').value.trim();
        const password = document.getElementById('passwordField').value;

        clearError('emailInput');
        clearError('passwordField');

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email) {
            showError('emailInput', 'Email is required');
            isValid = false;
        } else if (!emailRegex.test(email)) {
            showError('emailInput', 'Please enter a valid email address');
            isValid = false;
        }

        // Password validation
        if (!password) {
            showError('passwordField', 'Password is required');
            isValid = false;
        } else if (password.length < 6) {
            showError('passwordField', 'Password must be at least 6 characters');
            isValid = false;
        }

        return isValid;
    }

    // Handle Form Submission
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return;
        }

        const loginBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');
        
        // Disable button and show spinner
        loginBtn.disabled = true;
        btnText.classList.add('d-none');
        btnSpinner.classList.remove('d-none');

        // Get form data
        const formData = new FormData(this);
        const email = formData.get('email');
        const password = formData.get('password');
        const remember = formData.get('remember') === 'on';

        try {
            // OPTION 1: For Laravel Backend
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.getElementById('csrfToken')?.value || ''
                },
                body: JSON.stringify({
                    email: email,
                    password: password,
                    remember: remember
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                showAlert('Login successful! Redirecting...', 'success');
                
                setTimeout(() => {
                    window.location.href = data.redirect || '/admin/dashboard';
                }, 1000);
            } else {
                throw new Error(data.message || 'Invalid credentials');
            }

        } catch (error) {
            // OPTION 2: Demo Mode - Remove this in production
            console.log('Login attempt:', { email, password, remember });
            
            // Simulate authentication (REMOVE THIS IN PRODUCTION)
            if (email === 'admin@example.com' && password === 'password') {
                showAlert('Login successful! Redirecting...', 'success');
                setTimeout(() => {
                    // Redirect to dashboard
                    window.location.href = '/admin/dashboard';
                }, 1500);
            } else {
                showAlert(error.message || 'Invalid email or password. Please try again.', 'danger');
                loginBtn.disabled = false;
                btnText.classList.remove('d-none');
                btnSpinner.classList.add('d-none');
            }
        }
    });

    // Clear errors on input
    document.getElementById('emailInput').addEventListener('input', function() {
        clearError('emailInput');
    });

    document.getElementById('passwordField').addEventListener('input', function() {
        clearError('passwordField');
    });

    // Initialize sparkling effect
    createSparklingLines();

    // Demo credentials hint (REMOVE IN PRODUCTION)
    console.log('Demo Credentials: admin@example.com / password');
</script>
</body>
</html>