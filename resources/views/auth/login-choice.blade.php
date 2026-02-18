<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Login - ACFI</title>
    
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

        .choice-card {
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(255, 20, 147, 0.3);
            border: 1px solid rgba(255, 20, 147, 0.1);
        }

        .choice-header {
            background: linear-gradient(135deg, #FF69B4 0%, #FF1493 100%);
            padding: 50px 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .choice-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .choice-header img {
            width: 100px;
            height: auto;
            border-radius: 20px;
            margin-bottom: 20px;
            background: white;
            padding: 5px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .choice-header h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .choice-header p {
            font-size: 18px;
            opacity: 0.95;
            letter-spacing: 1px;
        }

        .choice-body {
            padding: 60px 40px;
            background: linear-gradient(135deg, #FFF9FC 0%, #FFE4F0 100%);
        }

        .login-options {
            display: flex;
            gap: 40px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .login-option {
            flex: 1;
            min-width: 300px;
            max-width: 400px;
            background: white;
            border: 3px solid transparent;
            border-radius: 30px;
            padding: 50px 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1);
        }

        .login-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF69B4, #FF1493, #FF69B4);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .login-option:hover::before {
            transform: translateX(0);
        }

        .login-option:hover {
            transform: translateY(-10px);
            border-color: #FF1493;
            box-shadow: 0 20px 40px rgba(255, 20, 147, 0.25);
        }

        .option-icon {
            width: 130px;
            height: 130px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 60px;
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.3);
            transition: all 0.3s ease;
        }

        .login-option:hover .option-icon {
            transform: scale(1.05) rotate(5deg);
            box-shadow: 0 20px 40px rgba(255, 20, 147, 0.4);
        }

        .login-option h3 {
            color: #FF1493;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .login-option p {
            color: #666;
            font-size: 15px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .option-badge {
            display: inline-block;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.2);
        }

        .login-option:hover .option-badge {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 20, 147, 0.3);
        }

        .back-link {
            text-align: center;
            margin-top: 50px;
        }

        .back-link a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #FF1493;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            padding: 12px 30px;
            background: white;
            border: 2px solid #FF1493;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .back-link a:hover {
            background: #FF1493;
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
        }

        .back-link i {
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .choice-header h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .choice-header {
                padding: 30px 20px;
            }
            
            .choice-header h1 {
                font-size: 28px;
            }
            
            .choice-header p {
                font-size: 16px;
            }
            
            .choice-body {
                padding: 40px 20px;
            }
            
            .login-options {
                gap: 20px;
            }
            
            .login-option {
                min-width: 100%;
                padding: 40px 20px;
            }
            
            .option-icon {
                width: 100px;
                height: 100px;
                font-size: 45px;
            }
            
            .login-option h3 {
                font-size: 24px;
            }
            
            .back-link a {
                font-size: 14px;
                padding: 10px 25px;
            }
        }

        @media (max-width: 480px) {
            .choice-header img {
                width: 80px;
            }
            
            .choice-header h1 {
                font-size: 24px;
            }
            
            .option-icon {
                width: 80px;
                height: 80px;
                font-size: 35px;
            }
            
            .login-option h3 {
                font-size: 20px;
            }
            
            .option-badge {
                padding: 10px 20px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="choice-card">
        <div class="choice-header">
            <img src="{{ asset('acfi.png') }}" alt="ACFI Logo">
            <h1>Welcome to ACFI</h1>
            <p>Please select your login type to continue</p>
        </div>
        
        <div class="choice-body">
            <div class="login-options">
                <!-- STUDENT LOGIN OPTION -->
                <a href="{{ url('/student/login') }}" class="login-option">
                    <div class="option-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Student Login</h3>
                    <p>Access your courses, track enrollments,<br>and manage your academic records</p>
                    <span class="option-badge">
                        <i class="fas fa-arrow-right me-2"></i>Student Portal
                    </span>
                </a>
                
                <!-- TEACHER LOGIN OPTION -->
                <a href="{{ url('/teacher/login') }}" class="login-option">
                    <div class="option-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Teacher Login</h3>
                    <p>Manage your courses, review requests,<br>and track student enrollments</p>
                    <span class="option-badge">
                        <i class="fas fa-arrow-right me-2"></i>Faculty Portal
                    </span>
                </a>
            </div>
            
            <div class="back-link">
                <a href="{{ url('/') }}">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>