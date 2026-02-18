<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Login - ACFI</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #FF69B4 0%, #FF1493 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            max-width: 1200px;
            width: 100%;
        }

        .login-card {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(255, 20, 147, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        /* Left Side - Info Panel */
        .info-panel {
            flex: 1.2;
            padding: 50px 40px;
            background: linear-gradient(135deg, #FF69B4 0%, #FF1493 100%);
            position: relative;
            overflow: hidden;
            color: white;
        }

        .info-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .acfi-logo-large {
            width: 100px;
            height: auto;
            margin-bottom: 30px;
            border-radius: 20px;
            background: white;
            padding: 5px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .welcome-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .welcome-subtitle {
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 40px;
            opacity: 0.95;
            letter-spacing: 1px;
        }

        .feature-list {
            margin: 40px 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s;
        }

        .feature-item:hover {
            transform: translateX(10px);
            background: rgba(255, 255, 255, 0.2);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FF1493;
            font-size: 24px;
        }

        .feature-text h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: white;
        }

        .feature-text p {
            font-size: 13px;
            opacity: 0.9;
            margin: 0;
        }

        .testimonial-box {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 25px;
            margin-top: 40px;
            border-left: 4px solid white;
        }

        .testimonial-box p {
            font-size: 14px;
            line-height: 1.6;
            font-style: italic;
            margin-bottom: 10px;
        }

        .testimonial-author {
            font-weight: 600;
            font-size: 14px;
        }

        /* Right Side - Login Panel */
        .login-panel {
            flex: 0.8;
            padding: 60px 50px;
            background: white;
        }

        .student-portal {
            text-align: center;
            margin-bottom: 40px;
        }

        .portal-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 40px;
            box-shadow: 0 10px 30px rgba(255, 20, 147, 0.3);
        }

        .portal-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .portal-subtitle {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        .campus-badge {
            display: inline-block;
            background: #f8f9fa;
            color: #FF1493;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            margin: 20px 0 30px;
            border: 1px solid #FFE4F0;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .campus-badge i {
            margin-right: 8px;
            color: #FF1493;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: #FF69B4;
            font-size: 18px;
            z-index: 1;
        }

        .form-control-custom {
            width: 100%;
            padding: 16px 15px 16px 50px;
            border: 2px solid #FFE4F0;
            border-radius: 15px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            color: #333;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #FF1493;
            background: white;
            box-shadow: 0 5px 20px rgba(255, 20, 147, 0.15);
        }

        .form-control-custom::placeholder {
            color: #999;
            font-size: 14px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #FF69B4;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: #FF1493;
        }

        .forgot-password {
            text-align: right;
            margin: 5px 0 25px;
        }

        .forgot-password a {
            color: #FF69B4;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            color: #FF1493;
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border: none;
            border-radius: 15px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 25px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.4);
        }

        .btn-login i {
            margin-right: 8px;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #FFE4F0;
            z-index: 1;
        }

        .divider span {
            background: white;
            padding: 0 20px;
            color: #666;
            font-size: 14px;
            position: relative;
            z-index: 2;
        }

        .social-login {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .btn-social {
            flex: 1;
            padding: 14px;
            border-radius: 15px;
            border: 2px solid #FFE4F0;
            background: white;
            color: #333;
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-social:hover {
            background: #f8f9fa;
            border-color: #FF1493;
            transform: translateY(-2px);
        }

        /* Improved Google Icon */
        .google-icon-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
        }

        .google-svg {
            width: 18px;
            height: 18px;
        }

        .fa-google {
            color: #DB4437;
            font-size: 18px;
        }

        .fa-facebook {
            color: #4267B2;
            font-size: 18px;
        }

        .register-link {
            text-align: center;
        }

        .register-link a {
            color: #FF1493;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #666;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s;
        }

        .back-link a:hover {
            color: #FF1493;
        }

        /* Alert Messages */
        .alert-danger {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .row {
                flex-direction: column;
            }
            
            .info-panel, .login-panel {
                flex: auto;
            }
        }

        @media (max-width: 576px) {
            .info-panel, .login-panel {
                padding: 30px 20px;
            }

            .welcome-title {
                font-size: 32px;
            }

            .portal-title {
                font-size: 24px;
            }

            .social-login {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="row">
                <!-- Left Panel - Information -->
                <div class="info-panel">
                    <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="acfi-logo-large">
                    
                    <h1 class="welcome-title">Welcome to ACFI</h1>
                    <h2 class="welcome-subtitle">Student Portal</h2>
                    
                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Access Your Courses</h4>
                                <p>View enrolled courses and materials</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Track Enrollments</h4>
                                <p>Monitor your enrollment status</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="feature-text">
                                <h4>View Grades</h4>
                                <p>Check your academic progress</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-box">
                        <p>"The student portal makes it so easy to manage my courses and track my academic journey. ACFI truly cares about student success!"</p>
                        <div class="testimonial-author">— Maria Santos, Nursing Student</div>
                    </div>
                </div>
                
                <!-- Right Panel - Student Login Form -->
                <div class="login-panel">
                    <div class="student-portal">
                        <div class="portal-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="portal-title">Student Portal</div>
                        <div class="portal-subtitle">Access your academic dashboard</div>
                    </div>
                    
                    <!-- Campus Badge -->
                    <div class="campus-badge">
                        <i class="fas fa-map-marker-alt"></i> BONIFACIO | VISAYAN CAMPUS
                    </div>

                    <!-- Error Messages -->
                    @if($errors->any())
                        <div class="alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first('login') }}</span>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('student.login') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label class="form-label">Student ID or Email</label>
                            <div class="input-group-custom">
                                <span class="input-icon"><i class="fas fa-user"></i></span>
                                <input type="text" 
                                       class="form-control-custom @error('login') is-invalid @enderror" 
                                       name="login" 
                                       value="{{ old('login') }}" 
                                       placeholder="Enter your student ID or email"
                                       required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="password-wrapper">
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                                    <input type="password" 
                                           class="form-control-custom @error('password') is-invalid @enderror" 
                                           name="password" 
                                           id="password"
                                           placeholder="Enter your password"
                                           required>
                                </div>
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="far fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="forgot-password">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">
                                    <i class="fas fa-key"></i> Forgot Password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt"></i> LOGIN
                        </button>
                    </form>
                    
                    <div class="divider">
                        <span>OR</span>
                    </div>
                    
                    <div class="social-login">
                        <!-- Google Button with Improved SVG Icon -->
                        <button class="btn-social">
                            <div class="google-icon-wrapper">
                                <svg class="google-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                                    <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                    <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                    <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                    <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                </svg>
                            </div>
                            Google
                        </button>
                        
                        <!-- Facebook Button with Improved Icon -->
                        <button class="btn-social">
                            <i class="fab fa-facebook fa-lg"></i>
                            Facebook
                        </button>
                    </div>
                    
                    <div class="register-link">
                        <span style="color: #666;">New student? </span>
                        <a href="{{ route('register') }}">Create an account</a>
                    </div>
                    
                    <div class="back-link">
                        <a href="{{ route('login.choice') }}">
                            <i class="fas fa-arrow-left"></i> Back to Login Options
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Toggle Script -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>