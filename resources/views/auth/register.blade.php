<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - ACFI</title>
    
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

        .register-wrapper {
            max-width: 1200px;
            width: 100%;
            margin: 40px auto;
            flex: 1;
        }

        .register-card {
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

        .benefits-list {
            margin: 30px 0;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            border: 1px solid rgba(255, 20, 147, 0.1);
            backdrop-filter: blur(5px);
        }

        .benefit-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
        }

        .benefit-text {
            flex: 1;
        }

        .benefit-text h4 {
            color: #212529;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .benefit-text p {
            color: #666;
            font-size: 13px;
            margin: 0;
        }

        .testimonial-box {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
            border-left: 4px solid #FF1493;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.1);
        }

        .testimonial-box p {
            color: #212529;
            font-size: 14px;
            line-height: 1.6;
            font-style: italic;
            margin-bottom: 10px;
        }

        .testimonial-author {
            color: #FF1493;
            font-weight: 600;
            font-size: 14px;
        }

        .login-link {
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

        .login-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.4);
        }

        /* Right Side - Register Panel */
        .register-panel {
            flex: 0.8;
            padding: 50px 40px;
            background: white;
        }

        .student-portal {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .portal-logo {
            width: 70px;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.2);
        }

        .portal-text {
            text-align: left;
        }

        .portal-title {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .portal-subtitle {
            color: #666;
            font-size: 16px;
            font-weight: 500;
            text-align: center;
            margin-bottom: 20px;
        }

        .campus-badge {
            display: inline-block;
            background: #f8f9fa;
            color: #FF1493;
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            margin: 15px 0 25px;
            border: 1px solid #FFE4F0;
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

        select.form-control-custom {
            padding: 16px 15px;
            background: #f8f9fa;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23FF1493'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
        }

        .row-fields {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .row-fields .form-group {
            flex: 1;
            margin-bottom: 0;
        }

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

        .password-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            margin-left: 10px;
        }

        .btn-register {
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
            margin: 25px 0;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.35);
        }

        .btn-register i {
            font-size: 18px;
        }

        .terms-text {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: 15px;
        }

        .terms-text a {
            color: #FF1493;
            text-decoration: none;
            font-weight: 500;
        }

        .terms-text a:hover {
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
            
            .info-panel, .register-panel {
                flex: auto;
            }

            .row-fields {
                flex-direction: column;
                gap: 0;
            }

            .row-fields .form-group {
                margin-bottom: 20px;
            }

            .student-portal {
                flex-direction: column;
                text-align: center;
            }

            .portal-text {
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .info-panel, .register-panel {
                padding: 30px 20px;
            }

            .welcome-title {
                font-size: 28px;
            }

            .welcome-subtitle {
                font-size: 18px;
            }

            .portal-title {
                font-size: 28px;
            }

            .benefit-item {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-card">
            <div class="row">
                <!-- Left Panel - Information -->
                <div class="info-panel">
                    <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="acfi-logo-large">
                    
                    <h1 class="welcome-title">Join ACFI</h1>
                    <h2 class="welcome-subtitle">Start Your Journey Today</h2>
                    
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="benefit-text">
                                <h4>Quality Education</h4>
                                <p>Accessible, affordable, and values-centered learning</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="benefit-text">
                                <h4>Supportive Community</h4>
                                <p>Join a family of compassionate professionals</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-globe-asia"></i>
                            </div>
                            <div class="benefit-text">
                                <h4>Global Competence</h4>
                                <p>Develop skills for international readiness</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <div class="benefit-text">
                                <h4>Scholarship Opportunities</h4>
                                <p>Financial assistance for deserving students</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-box">
                        <p>"ACFI shaped my future and gave me the foundation to succeed in my career. The supportive faculty and quality education made all the difference."</p>
                        <div class="testimonial-author">— Maria Santos, Alumna</div>
                    </div>
                    
                    <!-- Login Button -->
                    <a href="{{ route('login.choice') }}" class="login-link">
                        <i class="fas fa-sign-in-alt me-2"></i>Already Have an Account? Login Here
                    </a>
                </div>
                
                <!-- Right Panel - Register Form with Program Selection -->
                <div class="register-panel">
                    <div class="student-portal">
                        <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="portal-logo">
                        <div class="portal-text">
                            <div class="portal-title">studentportal</div>
                        </div>
                    </div>
                    
                    <div class="portal-subtitle">Create New Account</div>
                    
                    <!-- Campus Badge -->
                    <div class="campus-badge">
                        <i class="fas fa-map-marker-alt"></i> BONIFACIO | VISAYAN CAMPUS
                    </div>

                    <!-- Error Messages -->
                    @if($errors->any())
                        <div class="alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- First Name & Last Name Row -->
                        <div class="row-fields">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="far fa-user"></i></span>
                                    <input type="text" 
                                           class="form-control-custom @error('first_name') is-invalid @enderror" 
                                           name="first_name" 
                                           value="{{ old('first_name') }}" 
                                           placeholder="Enter first name"
                                           required>
                                </div>
                                @error('first_name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="far fa-user"></i></span>
                                    <input type="text" 
                                           class="form-control-custom @error('last_name') is-invalid @enderror" 
                                           name="last_name" 
                                           value="{{ old('last_name') }}" 
                                           placeholder="Enter last name"
                                           required>
                                </div>
                                @error('last_name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <div class="input-group-custom">
                                <span class="input-icon"><i class="far fa-envelope"></i></span>
                                <input type="email" 
                                       class="form-control-custom @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="Enter your email"
                                       required>
                            </div>
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- PROGRAM SELECTION FIELD - NEW -->
                        <div class="form-group">
                            <label class="form-label">Select Your Program <span style="color: #FF1493;">*</span></label>
                            <select name="program_type" class="form-control-custom @error('program_type') is-invalid @enderror" required>
                                <option value="">Choose your program</option>
                                @foreach($programs as $value => $name)
                                    <option value="{{ $value }}" {{ old('program_type') == $value ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('program_type')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                            <small class="text-muted d-block mt-1">This will be your permanent program of study</small>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-group-custom password-wrapper">
                                <span class="input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" 
                                       class="form-control-custom @error('password') is-invalid @enderror" 
                                       name="password" 
                                       id="password"
                                       placeholder="Create password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-hint">
                                <i class="fas fa-info-circle"></i> Min. 8 characters
                            </div>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="form-group">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group-custom password-wrapper">
                                <span class="input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" 
                                       class="form-control-custom" 
                                       name="password_confirmation" 
                                       id="password_confirmation"
                                       placeholder="Confirm password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Register Button -->
                        <button type="submit" class="btn-register">
                            <i class="fas fa-user-plus"></i>
                            CREATE ACCOUNT
                        </button>

                        <!-- Terms Text -->
                        <div class="terms-text">
                            By creating an account, you agree to our 
                            <a href="#">Terms of Service</a> and 
                            <a href="#">Privacy Policy</a>.
                            <br>
                            <small class="text-muted mt-2 d-block">
                                Your student ID will be auto-generated upon registration.
                            </small>
                        </div>
                    </form>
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