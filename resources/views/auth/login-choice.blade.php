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
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecf2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .choice-card {
            max-width: 1100px;
            width: 100%;
            background: white;
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(255, 20, 147, 0.2);
            border: 1px solid rgba(255, 20, 147, 0.1);
        }

        .choice-header {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            padding: 50px 40px;
            text-align: center;
            color: white;
        }

        .choice-header img {
            width: 100px;
            height: auto;
            border-radius: 20px;
            margin-bottom: 20px;
            background: white;
            padding: 5px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .choice-header h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .choice-header p {
            font-size: 18px;
            opacity: 0.95;
        }

        .choice-body {
            padding: 60px 40px;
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
            background: #FFF9FC;
            border: 3px solid #FFE4F0;
            border-radius: 30px;
            padding: 50px 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }

        .login-option:hover {
            transform: translateY(-15px);
            border-color: #FF1493;
            box-shadow: 0 20px 40px rgba(255, 20, 147, 0.2);
        }

        .option-icon {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            color: white;
            font-size: 70px;
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.3);
        }

        .login-option h3 {
            color: #FF1493;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .login-option p {
            color: #666;
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .option-badge {
            display: inline-block;
            background: #FFE4F0;
            color: #FF1493;
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-option:hover .option-badge {
            background: #FF1493;
            color: white;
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
            font-size: 18px;
            font-weight: 500;
            padding: 12px 30px;
            border: 2px solid #FF1493;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .back-link a:hover {
            background: #FF1493;
            color: white;
            transform: translateX(-5px);
        }

        .back-link i {
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .choice-header {
                padding: 30px 20px;
            }
            
            .choice-header h1 {
                font-size: 32px;
            }
            
            .choice-body {
                padding: 40px 20px;
            }
            
            .login-options {
                gap: 20px;
            }
            
            .login-option {
                min-width: 100%;
                padding: 30px 20px;
            }
            
            .option-icon {
                width: 100px;
                height: 100px;
                font-size: 50px;
            }
            
            .login-option h3 {
                font-size: 24px;
            }
            
            .back-link a {
                font-size: 16px;
                padding: 10px 25px;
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
                    <p>Access your courses, enrollments,<br>and academic records</p>
                    <span class="option-badge">
                        <i class="fas fa-arrow-right me-1"></i> Login as Student
                    </span>
                </a>
                
                <!-- TEACHER LOGIN OPTION -->
                <a href="{{ url('/teacher/login') }}" class="login-option">
                    <div class="option-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Teacher Login</h3>
                    <p>Manage courses, classes,<br>and approve enrollments</p>
                    <span class="option-badge">
                        <i class="fas fa-arrow-right me-1"></i> Login as Teacher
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