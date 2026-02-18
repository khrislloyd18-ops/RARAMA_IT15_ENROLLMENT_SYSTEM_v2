<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - ACFI</title>
    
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
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecf2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-wrapper {
            max-width: 1200px;
            width: 100%;
            margin: 40px auto;
            flex: 1;
        }

        .login-card {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(255, 20, 147, 0.15);
            border: 1px solid rgba(255, 20, 147, 0.1);
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        /* Left Side - Info Panel */
        .info-panel {
            flex: 1.2;
            padding: 50px 40px;
            background: linear-gradient(135deg, #FFF0F7 0%, #FFE4F0 100%);
            position: relative;
            overflow: hidden;
        }

        .info-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,20,147,0.03) 0%, transparent 70%);
            pointer-events: none;
        }

        .acfi-logo-large {
            width: 80px;
            height: auto;
            margin-bottom: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.2);
        }

        .welcome-title {
            font-size: 36px;
            font-weight: 700;
            color: #212529;
            margin-bottom: 5px;
        }

        .welcome-subtitle {
            font-size: 20px;
            font-weight: 500;
            color: #FF1493;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .future-text {
            color: #212529;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .future-text p {
            margin-bottom: 15px;
        }

        .see-you {
            color: #FF1493;
            font-weight: 600;
            font-size: 18px;
            margin-top: 20px;
        }

        .registration-link {
            display: inline-block;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white;
            padding: 14px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            margin-top: 30px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
            width: 100%;
            text-align: center;
        }

        .registration-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.4);
        }

        /* Right Side - Login Panel */
        .login-panel {
            flex: 0.8;
            padding: 50px 40px;
            background: white;
            display: flex;
            flex-direction: column;
        }

        /* Updated Student Portal Section */
        .student-portal {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .portal-logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .portal-logo {
            width: 70px;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.2);
        }

        .portal-title {
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .portal-subtitle {
            color: #666;
            font-size: 18px;
            font-weight: 500;
            text-align: center;
            margin-top: 5px;
            letter-spacing: 1px;
        }

        .campus-badge {
            display: inline-block;
            background: #f8f9fa;
            color: #FF1493;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            margin: 10px auto 30px;
            border: 2px solid #FFE4F0;
            letter-spacing: 0.5px;
            text-align: center;
            width: fit-content;
        }

        .campus-badge i {
            margin-right: 8px;
            color: #FF1493;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: #212529;
            font-size: 14px;
            font-weight: 500;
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
            color: #212529;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #FF1493;
            background: white;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.15);
        }

        .form-control-custom::placeholder {
            color: #999;
            font-size: 14px;
        }

        /* Password Toggle Button */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            background: transparent;
            border: none;
            color: #FF69B4;
            cursor: pointer;
            padding: 8px;
            font-size: 20px;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #FF1493;
        }

        .password-toggle:focus {
            outline: none;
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
            transition: color 0.3s ease;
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
            transition: all 0.3s ease;
            margin-bottom: 25px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.35);
        }

        .btn-login i {
            font-size: 18px;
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
            margin-bottom: 25px;
        }

        .btn-social {
            flex: 1;
            padding: 14px;
            border-radius: 15px;
            border: 2px solid #FFE4F0;
            background: white;
            color: #212529;
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-social:hover {
            background: #f8f9fa;
            border-color: #FF1493;
            transform: translateY(-2px);
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        .facebook-icon {
            color: #4267B2;
            font-size: 20px;
        }

        .forgot-link {
            text-align: center;
            margin-top: 20px;
        }

        .forgot-link a {
            color: #FF1493;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .forgot-link a:hover {
            text-decoration: underline;
        }

        .alert-danger {
            background: #FFE4E9;
            border: 1px solid #FFB6C1;
            color: #FF1493;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #E8F5E9;
            border: 1px solid #A5D6A7;
            color: #2E7D32;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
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
                font-size: 28px;
            }

            .welcome-subtitle {
                font-size: 18px;
            }

            .portal-logo-wrapper {
                flex-direction: column;
                gap: 10px;
            }

            .portal-title {
                font-size: 28px;
            }

            .portal-subtitle {
                font-size: 16px;
            }

            .campus-badge {
                font-size: 14px;
                padding: 10px 20px;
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
                    <h2 class="welcome-subtitle">Empowering Minds. Transforming Futures.</h2>
                    
                    <div class="future-text">
                        <p>Hi, Future Arriesgadians!</p>
                        
                        <p>Registering at Arriesgado College Foundation, Inc. opens the door to quality, affordable, and values-centered education. At ACFI, we are committed to developing competent, compassionate, and globally competitive professionals ready to serve the community.</p>
                        
                        <p>We believe every student has the potential to succeed — and we are here to help you achieve your goals.</p>
                    </div>
                    
                    <div class="see-you">See you at ACFI!</div>
                    
                    <!-- Registration Button -->
                    <a href="{{ route('register') }}" class="registration-link">
                        <i class="fas fa-user-plus me-2"></i>For New Student Registration – Click Here
                    </a>
                </div>
                
                <!-- Right Panel - Login Form (UPDATED) -->
                <div class="login-panel">
                    <div class="student-portal">
                        <div class="portal-logo-wrapper">
                            <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="portal-logo">
                            <span class="portal-title">studentportal</span>
                        </div>
                        <div class="portal-subtitle">School Campus</div>
                    </div>
                    
                    <!-- Campus Badge - Centered with increased font -->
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
                    
                    <form method="POST" action="{{ route('student.login.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label class="form-label">Student ID Number or Email</label>
                            <div class="input-group-custom">
                                <span class="input-icon"><i class="far fa-id-card"></i></span>
                                <input type="text" 
                                       class="form-control-custom @error('login') is-invalid @enderror" 
                                       name="login" 
                                       value="{{ old('login') }}" 
                                       placeholder="Enter your ID or email"
                                       required>
                            </div>
                        </div>

                        <!-- Password Field with Show/Hide Toggle -->
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-group-custom password-wrapper">
                                <span class="input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" 
                                       class="form-control-custom @error('password') is-invalid @enderror" 
                                       name="password" 
                                       id="password"
                                       placeholder="Enter your password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="forgot-password">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">
                                    <i class="fas fa-key me-1"></i>Forgot Your Password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn-login">
                            <i class="fas fa-arrow-right"></i>
                            LOGIN
                        </button>
                    </form>
                    
                    <div class="divider">
                        <span>OR</span>
                    </div>
                    
                    <div class="social-login">
                        <!-- Google Button with SVG Icon -->
                        <button class="btn-social">
                            <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            Google
                        </button>
                        
                        <!-- Facebook Button -->
                        <button class="btn-social">
                            <i class="fab fa-facebook facebook-icon"></i>
                            Facebook
                        </button>
                    </div>
                    
                    <div class="forgot-link">
                        <a href="{{ route('password.request') }}">
                            <i class="fas fa-question-circle me-1"></i>Forgot Your Password?
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Password Toggle Script -->
    <script>
        function togglePasswordVisibility(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>