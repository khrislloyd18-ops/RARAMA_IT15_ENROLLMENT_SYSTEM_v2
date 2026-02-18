<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - ACFI</title>
    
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
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .reset-card {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 30px;
            padding: 50px 40px;
            box-shadow: 0 30px 60px rgba(255, 20, 147, 0.15);
            border: 1px solid rgba(255, 20, 147, 0.1);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-section img {
            width: 80px;
            height: auto;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.2);
        }

        .logo-section h2 {
            color: #FF1493;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .logo-section p {
            color: #666;
            font-size: 14px;
        }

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

        .btn-submit {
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
            margin: 25px 0 20px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.35);
        }

        .back-link {
            text-align: center;
        }

        .back-link a {
            color: #FF1493;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .back-link a:hover {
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

        .password-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            margin-left: 10px;
        }

        @media (max-width: 576px) {
            .reset-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="logo-section">
            <img src="{{ asset('acfi.png') }}" alt="ACFI Logo">
            <h2>Reset Password</h2>
            <p>Enter your new password below</p>
        </div>

        @if($errors->any())
            <div class="alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="far fa-envelope"></i></span>
                    <input type="email" 
                           class="form-control-custom @error('email') is-invalid @enderror" 
                           name="email" 
                           value="{{ $email ?? old('email') }}" 
                           readonly
                           style="background-color: #f5f5f5;">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <div class="password-wrapper">
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" 
                           class="form-control-custom @error('password') is-invalid @enderror" 
                           name="password" 
                           id="password"
                           placeholder="Enter new password"
                           required>
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                <div class="password-hint">
                    <i class="fas fa-info-circle"></i> Min. 8 characters
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <div class="password-wrapper">
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" 
                           class="form-control-custom" 
                           name="password_confirmation" 
                           id="password_confirmation"
                           placeholder="Confirm new password"
                           required>
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Reset Password
            </button>

            <div class="back-link">
                <a href="{{ route('login.choice') }}">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Login
                </a>
            </div>
        </form>
    </div>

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