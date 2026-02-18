<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ACFI - Arriesgado College Foundation, Inc.</title>
    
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
            background: #e5f2f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .wrapper {
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
        }

        /* Navigation Styles */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(255, 20, 147, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
        }

        .navbar-logo {
            height: 40px;
            width: auto;
            border-radius: 8px;
            margin-right: 10px;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #FF1493 !important;
        }

        .btn-login {
            background-color: transparent;
            border: 2px solid #FF69B4;
            color: #FF69B4;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-login:hover {
            background-color: #FF69B4;
            color: white;
        }

        .btn-register {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
        }

        .btn-dashboard {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
        }

        .btn-logout {
            background-color: transparent;
            border: 2px solid #FF1493;
            color: #FF1493;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            background: none;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #FF1493;
            color: white;
        }

        /* Hero Section */
        .hero-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            background: #e5f2f9;
        }

        .hero-content {
            text-align: center;
            color: #212529;
            max-width: 900px;
            margin: 0 auto;
        }

        .hero-logo {
            margin-bottom: 20px;
        }
        
        .hero-logo img {
            max-width: 120px;
            height: auto;
        }

        .hero-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #212529;
        }

        .hero-description {
            font-size: 18px;
            margin-bottom: 30px;
            color: #212529;
            line-height: 1.6;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-description strong {
            font-weight: 700;
            color: #212529;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 50px;
        }

        .btn-hero {
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-students {
            background: #FF1493;
            color: white;
            border: 2px solid #FF1493;
        }

        .btn-students:hover {
            background: transparent;
            color: #FF1493;
            transform: translateY(-3px);
        }

        .btn-courses {
            background: transparent;
            color: #FF1493;
            border: 2px solid #FF1493;
        }

        .btn-courses:hover {
            background: #FF1493;
            color: white;
            transform: translateY(-3px);
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 60px;
            margin-top: 20px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #FF1493;
            display: block;
        }

        .stat-label {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #212529;
            font-weight: 500;
        }

        /* Programs Offered Section - 2nd Section */
        .programs-section {
            background: white;
            padding: 80px 20px;
            margin-top: 40px;
        }

        .programs-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            color: #FF1493;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            font-size: 18px;
            margin-bottom: 50px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 2px;
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 50px;
        }

        .program-card {
            background: linear-gradient(135deg, #FFF9FC, #FFE4F0);
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            border: 2px solid #FFE4F0;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .program-card:hover {
            transform: translateY(-10px);
            border-color: #FF1493;
            box-shadow: 0 20px 40px rgba(255, 20, 147, 0.15);
        }

        .program-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 40px;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.3);
        }

        .program-card h3 {
            color: #FF1493;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .program-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }

        .program-specializations {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
            text-align: left;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            padding: 15px;
        }

        .program-specializations li {
            color: #212529;
            font-size: 13px;
            padding: 5px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid rgba(255, 20, 147, 0.1);
        }

        .program-specializations li:last-child {
            border-bottom: none;
        }

        .program-specializations li i {
            color: #FF1493;
            font-size: 12px;
        }

        .program-badge {
            display: inline-block;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .programs-cta {
            text-align: center;
            margin-top: 40px;
        }

        .btn-explore {
            display: inline-block;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.3);
        }

        .btn-explore:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 20, 147, 0.4);
        }

        .btn-explore i {
            margin-left: 8px;
            transition: transform 0.3s;
        }

        .btn-explore:hover i {
            transform: translateX(5px);
        }

        /* Vision & Mission Section */
        .vision-mission-section {
            background: white;
            padding: 80px 20px;
            margin-top: 40px;
        }

        .vision-mission-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .vision-mission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .vision-box {
            background: linear-gradient(135deg, #FFF9FC, #FFE4F0);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1);
            border: 2px solid #FFE4F0;
            transition: transform 0.3s ease;
            height: 100%;
        }

        .vision-box:hover {
            transform: translateY(-5px);
            border-color: #FF1493;
            box-shadow: 0 15px 40px rgba(255, 20, 147, 0.15);
        }

        .vision-icon {
            font-size: 48px;
            color: #FF1493;
            margin-bottom: 20px;
            text-align: center;
        }

        .vision-box h3 {
            color: #FF1493;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }

        .vision-text {
            color: #212529;
            font-size: 16px;
            line-height: 1.8;
            text-align: justify;
        }

        .mission-box {
            background: linear-gradient(135deg, #FFF9FC, #FFE4F0);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1);
            border: 2px solid #FFE4F0;
            transition: transform 0.3s ease;
            height: 100%;
        }

        .mission-box:hover {
            transform: translateY(-5px);
            border-color: #FF1493;
            box-shadow: 0 15px 40px rgba(255, 20, 147, 0.15);
        }

        .mission-icon {
            font-size: 48px;
            color: #FF1493;
            margin-bottom: 20px;
            text-align: center;
        }

        .mission-box h3 {
            color: #FF1493;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }

        .mission-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mission-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            color: #212529;
            font-size: 15px;
            line-height: 1.6;
        }

        .mission-list li i {
            color: #FF1493;
            font-size: 18px;
            margin-top: 3px;
            min-width: 24px;
        }

        .mission-list li span {
            flex: 1;
        }

        /* ACFI Hymn Section */
        .hymn-section {
            background: linear-gradient(135deg, #fff9fc 0%, #ffffff 100%);
            padding: 80px 20px;
            margin-top: 40px;
            border-top: 4px solid #FF1493;
            border-bottom: 4px solid #FF1493;
        }

        .hymn-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .hymn-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hymn-info {
            padding-right: 30px;
        }

        .hymn-title {
            color: #FF1493;
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .hymn-subtitle {
            color: #212529;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .hymn-description p {
            color: #212529;
            font-size: 18px;
            line-height: 1.8;
            font-style: italic;
            margin-bottom: 30px;
        }

        .hymn-credits {
            background: rgba(255, 20, 147, 0.05);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 4px solid #FF1493;
        }

        .credit-item {
            display: flex;
            margin-bottom: 12px;
            font-size: 16px;
            line-height: 1.6;
        }

        .credit-item:last-child {
            margin-bottom: 0;
        }

        .credit-label {
            font-weight: 600;
            color: #FF1493;
            min-width: 120px;
        }

        .credit-value {
            color: #212529;
            flex: 1;
        }

        .hymn-message p {
            color: #212529;
            font-size: 18px;
            line-height: 1.7;
            font-weight: 500;
        }

        .hymn-hashtags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .hashtag {
            color: #FF1493;
            font-size: 14px;
            font-weight: 500;
            background: rgba(255, 20, 147, 0.1);
            padding: 5px 12px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .hashtag:hover {
            background: #FF1493;
            color: white;
            transform: translateY(-2px);
        }

        .hymn-video {
            width: 100%;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(255, 20, 147, 0.2);
            background: #000;
            border: 4px solid #FF1493;
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Developer Section */
        .developer-section {
            background: white;
            padding: 80px 20px;
            margin-top: 40px;
            position: relative;
            overflow: hidden;
        }

        .developer-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF69B4, #FF1493, #FF69B4);
        }

        .developer-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .developer-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 60px;
            align-items: center;
        }

        .developer-photo {
            position: relative;
            padding: 20px;
        }

        .photo-wrapper {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 40px rgba(255, 20, 147, 0.3);
            transform: rotate(2deg);
            transition: all 0.3s ease;
        }

        .photo-wrapper:hover {
            transform: rotate(0deg) scale(1.02);
            box-shadow: 0 40px 60px rgba(255, 20, 147, 0.4);
        }

        .developer-photo-img {
            width: 100%;
            height: auto;
            display: block;
            border: 5px solid #FF1493;
            border-radius: 30px;
        }

        .photo-decoration {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 100px;
            height: 100px;
            background: rgba(255, 20, 147, 0.2);
            border-radius: 50%;
            z-index: -1;
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.2; }
            50% { transform: scale(1.5); opacity: 0.1; }
            100% { transform: scale(1); opacity: 0.2; }
        }

        .developer-quote {
            position: relative;
            padding: 40px 30px;
            background: linear-gradient(135deg, #fff9fc 0%, #ffffff 100%);
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(255, 20, 147, 0.15);
            border: 2px solid #FFE4F0;
        }

        .quote-icon {
            position: absolute;
            top: 20px;
            left: 30px;
            font-size: 48px;
            color: rgba(255, 20, 147, 0.2);
        }

        .quote-text {
            margin: 40px 0 30px;
            position: relative;
            z-index: 1;
        }

        .quote-text p {
            color: #212529;
            font-size: 18px;
            line-height: 1.8;
            font-style: italic;
            text-align: justify;
            padding: 0 20px;
        }

        .quote-author {
            text-align: right;
            padding-right: 30px;
            border-right: 4px solid #FF1493;
            margin-bottom: 20px;
        }

        .quote-author h3 {
            color: #FF1493;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .author-title {
            color: #666;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .author-graduate {
            color: #FF1493;
            font-size: 14px;
            font-weight: 600;
            background: rgba(255, 20, 147, 0.1);
            display: inline-block;
            padding: 5px 15px;
            border-radius: 50px;
        }

        .quote-decoration {
            position: absolute;
            bottom: 20px;
            right: 30px;
            font-size: 36px;
            color: rgba(255, 20, 147, 0.2);
            transform: rotate(180deg);
        }

        @media (max-width: 1024px) {
            .programs-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .vision-mission-grid,
            .hymn-grid,
            .developer-grid {
                grid-template-columns: 1fr;
            }
            
            .developer-photo,
            .hymn-info {
                max-width: 500px;
                margin: 0 auto;
            }
            
            .hymn-info {
                padding-right: 0;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 32px;
            }
            
            .hero-description {
                font-size: 16px;
            }
            
            .hero-buttons {
                flex-direction: column;
                gap: 10px;
            }
            
            .stats-container {
                flex-direction: column;
                gap: 20px;
            }

            .programs-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 28px;
            }

            .vision-box, .mission-box {
                padding: 30px 20px;
            }

            .vision-box h3, .mission-box h3 {
                font-size: 24px;
            }

            .hymn-subtitle {
                font-size: 32px;
            }

            .hymn-description p,
            .hymn-message p {
                font-size: 16px;
            }

            .credit-item {
                flex-direction: column;
                gap: 5px;
            }

            .credit-label {
                min-width: auto;
            }

            .hymn-hashtags {
                justify-content: center;
            }

            .quote-text p {
                font-size: 16px;
            }

            .quote-author h3 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="navbar-logo">
                    Arriesgado College Foundation, Inc.
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('students.index') }}">
                                <i class="fas fa-user-graduate me-1"></i>Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('courses.index') }}">
                                <i class="fas fa-book-open me-1"></i>Courses
                            </a>
                        </li>
                        
                        @php
                            $isTeacher = Auth::guard('teacher')->check();
                            $isStudent = Auth::guard('student')->check();
                            $isAdmin = Auth::guard('admin')->check();
                            $isLoggedIn = $isTeacher || $isStudent || $isAdmin;
                        @endphp
                        
                        @if($isLoggedIn)
                            @if($isTeacher)
                                <li class="nav-item">
                                    <a class="btn-dashboard ms-2" href="{{ route('teacher.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <form method="POST" action="{{ route('teacher.logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-logout ms-2">
                                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            @elseif($isStudent)
                                <li class="nav-item">
                                    <a class="btn-dashboard ms-2" href="{{ route('student.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <form method="POST" action="{{ route('student.logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-logout ms-2">
                                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            @endif
                        @else
                            <li class="nav-item">
                                <a class="btn-login me-2" href="{{ route('login.choice') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="btn-register" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i>Register
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <!-- 1st Section: Hero Section -->
        <div class="hero-section">
            <div class="hero-content">
                <div class="hero-logo">
                    <img src="{{ asset('acfi.png') }}" alt="ACFI Logo">
                </div>
                
                <div class="hero-title">Arriesgado College Foundation, Inc.</div>
                
                <p class="hero-description">
                    <strong>ACFI</strong> Providing accessible, quality education across multiple levels since 1989. 
                    Committed to serving students—especially those less fortunate—with affordable tuition and strong academic support.
                </p>
                
                <div class="hero-buttons">
                    <a href="{{ route('students.index') }}" class="btn-hero btn-students">
                        VIEW STUDENTS
                    </a>
                    <a href="{{ route('courses.index') }}" class="btn-hero btn-courses">
                        VIEW COURSES
                    </a>
                </div>

                <div class="stats-container">
                    <div class="stat-item">
                        <span class="stat-number">35+</span>
                        <span class="stat-label">YEARS</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">5,000+</span>
                        <span class="stat-label">STUDENTS</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">COURSES</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2nd Section: Programs Offered -->
        <div class="programs-section">
            <div class="programs-container">
                <h2 class="section-title">Programs Offered</h2>
                <p class="section-subtitle">Choose from our diverse range of academic programs designed to shape future professionals</p>
                
                <div class="programs-grid">
                    <!-- Nursing Program -->
                    <div class="program-card">
                        <div class="program-icon">
                            <i class="fas fa-thermometer"></i>
                        </div>
                        <h3>Bachelor of Science in Nursing</h3>
                        <p>Prepare for a rewarding career in healthcare with comprehensive nursing education and clinical training.</p>
                        <div class="program-specializations">
                            <li><i class="fas fa-check-circle"></i> General Nursing</li>
                        </div>
                        <span class="program-badge">4 Years</span>
                    </div>

                    <!-- Midwifery Program -->
                    <div class="program-card">
                        <div class="program-icon">
                            <i class="fas fa-female"></i>
                        </div>
                        <h3>Bachelor of Science in Midwifery</h3>
                        <p>Specialize in maternal and child health care with comprehensive midwifery education and practice.</p>
                        <div class="program-specializations">
                            <li><i class="fas fa-check-circle"></i> General Midwifery</li>
                        </div>
                        <span class="program-badge">4 Years</span>
                    </div>

                    <!-- Business Administration -->
                    <div class="program-card">
                        <div class="program-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>BS in Business Administration</h3>
                        <p>Develop leadership and management skills for the corporate world.</p>
                        <div class="program-specializations">
                            <li><i class="fas fa-check-circle"></i> Financial Management</li>
                            <li><i class="fas fa-check-circle"></i> Marketing Management</li>
                            <li><i class="fas fa-check-circle"></i> Human Resource Management</li>
                            <li><i class="fas fa-check-circle"></i> Operations Management</li>
                        </div>
                        <span class="program-badge">4 Years</span>
                    </div>

                    <!-- Elementary Education -->
                    <div class="program-card">
                        <div class="program-icon">
                            <i class="fas fa-child"></i>
                        </div>
                        <h3>Bachelor of Elementary Education</h3>
                        <p>Shape young minds with quality elementary education training.</p>
                        <div class="program-specializations">
                            <li><i class="fas fa-check-circle"></i> Generalist</li>
                            <li><i class="fas fa-check-circle"></i> Special Education</li>
                            <li><i class="fas fa-check-circle"></i> Early Childhood Education</li>
                        </div>
                        <span class="program-badge">4 Years</span>
                    </div>

                    <!-- Secondary Education -->
                    <div class="program-card">
                        <div class="program-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3>Bachelor of Secondary Education</h3>
                        <p>Train to become an effective secondary school educator.</p>
                        <div class="program-specializations">
                            <li><i class="fas fa-check-circle"></i> Science - Biology</li>
                            <li><i class="fas fa-check-circle"></i> Science - Chemistry</li>
                            <li><i class="fas fa-check-circle"></i> Science - Physics</li>
                            <li><i class="fas fa-check-circle"></i> Social Studies</li>
                            <li><i class="fas fa-check-circle"></i> Mathematics</li>
                            <li><i class="fas fa-check-circle"></i> English</li>
                            <li><i class="fas fa-check-circle"></i> Filipino</li>
                        </div>
                        <span class="program-badge">4 Years</span>
                    </div>

                    <!-- Technology and Livelihood Education -->
                    <div class="program-card">
                        <div class="program-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h3>Bachelor of Technology and Livelihood Education</h3>
                        <p>Combine technical skills with teaching methodology.</p>
                        <div class="program-specializations">
                            <li><i class="fas fa-check-circle"></i> Home Economics</li>
                            <li><i class="fas fa-check-circle"></i> Industrial Arts</li>
                            <li><i class="fas fa-check-circle"></i> Information and Communication Technology</li>
                            <li><i class="fas fa-check-circle"></i> Agri-Fishery Arts</li>
                        </div>
                        <span class="program-badge">4 Years</span>
                    </div>
                </div>

                <div class="programs-cta">
                    <a href="{{ route('courses.index') }}" class="btn-explore">
                        Explore All Courses <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- 3rd Section: Vision & Mission -->
        <div class="vision-mission-section">
            <div class="vision-mission-container">
                <h2 class="section-title">Vision & Mission</h2>
                
                <div class="vision-mission-grid">
                    <!-- Vision Box -->
                    <div class="vision-box">
                        <div class="vision-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Vision</h3>
                        <p class="vision-text">
                            To be a culture-friendly center for excellence and achievement that produces globally competent 
                            professionals who are responsive to evolving social, cultural, spiritual, and economic needs.
                        </p>
                    </div>
                    
                    <!-- Mission Box -->
                    <div class="mission-box">
                        <div class="mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Mission</h3>
                        <ul class="mission-list">
                            <li>
                                <i class="fas fa-heart"></i>
                                <span>Serve God and the community with love</span>
                            </li>
                            <li>
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span>Provide a proactive, student-centered learning environment</span>
                            </li>
                            <li>
                                <i class="fas fa-users"></i>
                                <span>Develop students into skilled, self-reliant citizens</span>
                            </li>
                            <li>
                                <i class="fas fa-flag"></i>
                                <span>Strengthen Filipino values and culture</span>
                            </li>
                            <li>
                                <i class="fas fa-leaf"></i>
                                <span>Promote environmental conservation and sustainability</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4th Section: ACFI School Hymn -->
        <div class="hymn-section">
            <div class="hymn-container">
                <div class="hymn-grid">
                    <!-- Left Side: Hymn Information -->
                    <div class="hymn-info">
                        <h2 class="hymn-title">Proudly Presenting the</h2>
                        <h3 class="hymn-subtitle">ACFI School Hymn</h3>
                        
                        <div class="hymn-description">
                            <p>A melody that resonates with our shared dreams and unwavering dedication, the ACFI School Hymn is a testament to our unity and excellence.</p>
                        </div>
                        
                        <div class="hymn-credits">
                            <div class="credit-item">
                                <span class="credit-label">Produced by:</span>
                                <span class="credit-value">The ACFI Board of Trustees</span>
                            </div>
                            <div class="credit-item">
                                <span class="credit-label">Lyrics by:</span>
                                <span class="credit-value">Dr. Zadrack B. Fiel</span>
                            </div>
                            <div class="credit-item">
                                <span class="credit-label">Arranged by:</span>
                                <span class="credit-value">Dana Althea Algabre</span>
                            </div>
                        </div>
                        
                        <div class="hymn-message">
                            <p>Let this hymn inspire us to reach greater heights and embody the true spirit of Arriesgado College Foundation, Inc.</p>
                        </div>
                        
                        <div class="hymn-hashtags">
                            <span class="hashtag">#ACFI</span>
                            <span class="hashtag">#SchoolHymn</span>
                            <span class="hashtag">#ExcellenceAndUnity</span>
                            <span class="hashtag">#ProudACFI</span>
                            <span class="hashtag">#BugsayEdukasyonACFI</span>
                        </div>
                    </div>
                    
                    <!-- Right Side: Video -->
                    <div class="hymn-video">
                        <div class="video-wrapper">
                            <iframe 
                                src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/watch/?v=542582591863803&width=500&show_text=false&height=280&appId" 
                                width="100%" 
                                height="100%" 
                                style="border:none;overflow:hidden" 
                                scrolling="no" 
                                frameborder="0" 
                                allowfullscreen="true" 
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5th Section: Developer Section -->
        <div class="developer-section">
            <div class="developer-container">
                <div class="developer-grid">
                    <!-- Left Side: Developer Photo -->
                    <div class="developer-photo">
                        <div class="photo-wrapper">
                            <img src="{{ asset('khris18.jpg') }}" alt="Khris Lloyder A. Rarama" class="developer-photo-img">
                            <div class="photo-decoration"></div>
                        </div>
                    </div>
                    
                    <!-- Right Side: Testimonial Quote -->
                    <div class="developer-quote">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        
                        <div class="quote-text">
                            <p>As a proud graduate of Senior High School at Arriesgado College Foundation, Inc., I developed this system to give back to the institution that shaped my future. The quality education, supportive faculty, and strong sense of community at ACFI inspired me to create a platform that would help manage and showcase the excellence of this great institution. Every line of code in this system represents my gratitude and commitment to helping ACFI continue its mission of providing accessible, quality education to students—especially those less fortunate.</p>
                        </div>
                        
                        <div class="quote-author">
                            <h3>KHRIS LLOYDFER A. RARAMA</h3>
                            <p class="author-title">System Developer</p>
                            <p class="author-graduate">ACFI Senior High School Graduate</p>
                        </div>
                        
                        <div class="quote-decoration">
                            <i class="fas fa-quote-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('layouts.welcome-footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>