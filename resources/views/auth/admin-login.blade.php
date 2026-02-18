<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ACFI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecf2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            max-width: 450px;
            width: 100%;
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(255, 20, 147, 0.15);
        }
        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-section img {
            width: 80px;
            border-radius: 15px;
            margin-bottom: 15px;
        }
        .logo-section h2 {
            color: #FF1493;
            font-size: 28px;
            font-weight: 700;
        }
        .form-group { margin-bottom: 20px; }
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
        }
        .form-control-custom {
            width: 100%;
            padding: 16px 15px 16px 50px;
            border: 2px solid #FFE4F0;
            border-radius: 15px;
            font-size: 15px;
            background: #f8f9fa;
        }
        .form-control-custom:focus {
            outline: none;
            border-color: #FF1493;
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
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.35);
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #FF1493;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-section">
            <img src="{{ asset('acfi.png') }}" alt="ACFI Logo">
            <h2>Admin Login</h2>
        </div>
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control-custom" name="email" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control-custom" name="password" required>
                </div>
            </div>
            <button type="submit" class="btn-login">LOGIN</button>
        </form>
        <div class="back-link">
            <a href="{{ route('login.choice') }}"><i class="fas fa-arrow-left"></i> Back to Login Options</a>
        </div>
    </div>
</body>
</html>
