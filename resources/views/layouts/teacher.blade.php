<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Teacher Portal - ACFI')</title>
    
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
            background: #f5f7fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 2px solid #FFE4F0;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(255, 20, 147, 0.05);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed .profile-info,
        .sidebar.collapsed .menu-text,
        .sidebar.collapsed .sidebar-footer span {
            display: none;
        }

        .sidebar.collapsed .profile-avatar {
            margin: 0 auto;
        }

        .sidebar.collapsed .sidebar-menu li a {
            justify-content: center;
            padding: 15px 0;
        }

        .sidebar.collapsed .sidebar-menu li a i {
            margin-right: 0;
            font-size: 20px;
        }

        .sidebar.collapsed .sidebar-footer button {
            justify-content: center;
            padding: 15px 0;
        }

        .sidebar.collapsed .sidebar-footer button i {
            margin-right: 0;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 2px solid #FFE4F0;
            background: linear-gradient(135deg, #FFF9FC, #FFF0F7);
            display: flex;
            align-items: center;
        }

        .sidebar-toggle {
            cursor: pointer;
            color: #FF1493;
            font-size: 24px;
            transition: transform 0.3s;
            margin-right: 15px;
        }

        .sidebar-toggle:hover {
            transform: scale(1.1);
        }

        /* Profile Section */
        .sidebar-profile {
            padding: 25px 20px;
            border-bottom: 2px solid #FFE4F0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-avatar {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 26px;
            flex-shrink: 0;
            box-shadow: 0 4px 8px rgba(255, 20, 147, 0.2);
        }

        .profile-info h4 {
            margin: 0 0 5px 0;
            font-size: 15px;
            color: #333;
            font-weight: 600;
        }

        .profile-info p {
            margin: 3px 0;
            font-size: 12px;
            color: #666;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .profile-info p i {
            color: #FF1493;
            font-size: 11px;
            width: 14px;
        }

        /* Sidebar Menu */
        .sidebar-menu {
            flex: 1;
            padding: 20px 0;
        }

        .sidebar-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
        }

        .sidebar-menu li a i {
            width: 24px;
            font-size: 18px;
            color: #FF69B4;
            transition: all 0.3s;
            margin-right: 15px;
        }

        .sidebar-menu li a .menu-text {
            flex: 1;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-menu li a .badge {
            background: #FF1493;
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 5px;
        }

        .sidebar-menu li.active a {
            background: linear-gradient(135deg, #FFF0F7, #FFE4F0);
            color: #FF1493;
            border-right: 3px solid #FF1493;
        }

        .sidebar-menu li.active a i {
            color: #FF1493;
        }

        .sidebar-menu li a:hover {
            background: #FFF9FC;
            color: #FF1493;
        }

        .sidebar-menu li a:hover i {
            color: #FF1493;
            transform: translateX(3px);
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px;
            border-top: 2px solid #FFE4F0;
        }

        .sidebar-logout {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 2px solid #FFE4F0;
            border-radius: 10px;
            color: #FF1493;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            transition: all 0.3s;
        }

        .sidebar-logout:hover {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-color: transparent;
            color: white;
        }

        .sidebar-logout:hover i {
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            transition: margin-left 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        .content-body {
            flex: 1;
        }

        /* Top Header */
        .top-header {
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #FFE4F0;
        }

        .page-title h2 {
            margin: 0 0 5px 0;
            font-size: 24px;
            color: #333;
            font-weight: 700;
        }

        .page-title .date-display {
            margin: 0;
            color: #999;
            font-size: 14px;
        }

        /* Welcome Message */
        .welcome-message {
            background: white;
            border-left: 4px solid #FF1493;
            padding: 20px 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .welcome-message h3 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }

        .welcome-message p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }

        /* Quick Actions */
        .quick-actions-section {
            margin-bottom: 40px;
        }

        .quick-actions-section h3 {
            margin: 0 0 20px 0;
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }

        .action-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .action-card {
            background: white;
            border: 1px solid #FFE4F0;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 20, 147, 0.15);
            border-color: #FF1493;
        }

        .action-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            flex-shrink: 0;
        }

        .action-text h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        .action-text p {
            margin: 0;
            font-size: 12px;
            color: #999;
            line-height: 1.4;
        }

        .badge-pill {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #FF1493;
            color: white;
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: #FF1493;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .action-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-open {
                width: 280px;
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0 !important;
                padding: 20px;
            }
            
            .action-cards {
                grid-template-columns: 1fr;
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </div>
            </div>

            @auth('teacher')
            @php $teacher = Auth::guard('teacher')->user(); @endphp
            <div class="sidebar-profile">
                <div class="profile-avatar">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="profile-info">
                    <h4>{{ $teacher->first_name }} {{ $teacher->last_name }}</h4>
                    <p><i class="fas fa-envelope"></i> {{ $teacher->email }}</p>
                    @if(!empty($teacher->departement))
                        <p><i class="fas fa-building"></i> {{ $teacher->departement }}</p>
                    @endif
                </div>
            </div>

            <div class="sidebar-menu">
                <ul>
                    <li class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('teacher.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('teacher.courses.index') ? 'active' : '' }}">
                        <a href="{{ route('teacher.courses.index') }}">
                            <i class="fas fa-book"></i>
                            <span class="menu-text">My Courses</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('teacher.courses.create') ? 'active' : '' }}">
                        <a href="{{ route('teacher.courses.create') }}">
                            <i class="fas fa-plus-circle"></i>
                            <span class="menu-text">Create Course</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('teacher.enrollment.pending') ? 'active' : '' }}">
                        <a href="{{ route('teacher.enrollment.pending') }}">
                            <i class="fas fa-clock"></i>
                            <span class="menu-text">Pending Requests</span>
                            @if(isset($pendingRequests) && $pendingRequests > 0)
                                <span class="badge">{{ $pendingRequests }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('teacher.enrollment.processed') ? 'active' : '' }}">
                        <a href="{{ route('teacher.enrollment.processed') }}">
                            <i class="fas fa-history"></i>
                            <span class="menu-text">Processed Requests</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-footer">
                <button type="button" class="sidebar-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
                <form id="logout-form" action="{{ route('teacher.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
            @endauth
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <div class="content-body">
                @yield('content')
            </div>

            <!-- Footer - Welcome Page Style -->
            <footer class="welcome-footer">
                <div class="footer-container">
                    <!-- Main Footer Content - Pink Background -->
                    <div class="footer-main">
                        <!-- Left Side - Logo + Vertical Line + Paragraph -->
                        <div class="footer-left">
                            <div class="logo-paragraph-wrapper">
                                <!-- Logo -->
                                <div class="footer-logo-wrapper">
                                    <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="footer-logo-img">
                                </div>
                                
                                <!-- Vertical Line -->
                                <div class="vertical-line"></div>
                                
                                <!-- Paragraph -->
                                <div class="footer-paragraph-wrapper">
                                    <p class="footer-paragraph">
                                        Arriesgado College Foundation, Inc. is a private, non-stock, non-profit educational institution 
                                        in Tagum City, Davao del Norte, Philippines, committed to providing accessible, quality education 
                                        across multiple levels. It was founded in 1989 by spouses Vicente C. Arriesgado, Sr. and Maria Clara A. 
                                        Arriesgado, MD with the mission of serving students—especially those less fortunate—by offering 
                                        affordable tuition and strong academic support.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - Contact Information with Icons -->
                        <div class="footer-right">
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Bonifacio St., Magugpo Poblacion,<br>Tagum City, Davao del Norte, Philippines</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:support@acfi.edu.ph">support@acfi.edu.ph</a>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone-alt"></i>
                                <a href="tel:+63842161234">(084) 216-1234</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Copyright Section - Full Width White Background -->
                <div class="copyright-fullwidth">
                    <div class="copyright-container">
                        <div class="copyright-text">
                            Copyright © 2026. <strong>ACFI – Arriesgado College Foundation, Inc.</strong> All Rights Reserved
                        </div>
                        <div class="legal-links">
                            <a href="#">Terms and Conditions</a>
                            <span class="separator">|</span>
                            <a href="#">Privacy Policy</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <style>
        /* Welcome Footer Styles - Pink Background (#ff1894) */
        .welcome-footer {
            background: #ff1894;
            color: white;
            margin-top: 50px;
            padding: 50px 0 0;
            font-family: 'Poppins', sans-serif;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }

        /* Main Footer Content - Flex Layout */
        .footer-main {
            display: flex;
            justify-content: space-between;
            gap: 60px;
            margin-bottom: 40px;
        }

        /* Left Side - Logo + Vertical Line + Paragraph */
        .footer-left {
            flex: 1.5;
        }

        .logo-paragraph-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 25px;
        }

        /* Logo Styles */
        .footer-logo-wrapper {
            flex-shrink: 0;
        }

        .footer-logo-img {
            width: 100px;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .footer-logo-img:hover {
            transform: scale(1.05);
        }

        /* Vertical Line */
        .vertical-line {
            width: 3px;
            height: auto;
            align-self: stretch;
            background: linear-gradient(180deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,1) 50%, rgba(255,255,255,0.2) 100%);
            border-radius: 3px;
            flex-shrink: 0;
        }

        /* Paragraph Wrapper */
        .footer-paragraph-wrapper {
            flex: 1;
        }

        .footer-paragraph {
            color: white;
            font-size: 17px;
            line-height: 1.8;
            margin: 0;
            text-align: left;
            opacity: 0.95;
            font-weight: 400;
        }

        /* Right Side - Contact Information */
        .footer-right {
            flex: 0.8;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            color: white;
            font-size: 16px;
            line-height: 1.6;
        }

        .contact-item i {
            font-size: 22px;
            color: white;
            min-width: 28px;
            margin-top: 2px;
        }

        .contact-item a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s ease;
            font-size: 16px;
        }

        .contact-item a:hover {
            opacity: 0.9;
            text-decoration: underline;
        }

        .contact-item span {
            flex: 1;
            font-size: 16px;
        }

        /* Copyright Section */
        .copyright-fullwidth {
            background: white;
            width: 100%;
            margin-top: 30px;
            padding: 25px 0;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
        }

        .copyright-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .copyright-text {
            color: #212529;
            font-size: 16px;
            font-weight: 400;
        }

        .copyright-text strong {
            color: #ff1894;
            font-weight: 700;
            font-size: 16px;
        }

        .legal-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .legal-links a {
            color: #212529;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .legal-links a:hover {
            color: #ff1894;
        }

        .separator {
            color: #ddd;
            font-size: 16px;
            font-weight: 300;
        }

        /* Responsive Design for Footer */
        @media (max-width: 1200px) {
            .logo-paragraph-wrapper {
                gap: 20px;
            }
            
            .footer-logo-img {
                width: 85px;
            }
        }

        @media (max-width: 992px) {
            .footer-main {
                flex-direction: column;
                gap: 35px;
            }

            .footer-left, .footer-right {
                width: 100%;
            }

            .logo-paragraph-wrapper {
                gap: 20px;
            }

            .footer-logo-img {
                width: 80px;
            }

            .footer-paragraph {
                font-size: 16px;
            }
        }

        @media (max-width: 768px) {
            .logo-paragraph-wrapper {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

            .vertical-line {
                width: 80%;
                height: 3px;
                align-self: center;
                background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,1) 50%, rgba(255,255,255,0.2) 100%);
            }

            .footer-logo-img {
                width: 100px;
            }

            .footer-paragraph {
                font-size: 15px;
                text-align: center;
            }

            .contact-item {
                font-size: 15px;
                justify-content: center;
            }

            .copyright-container {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .legal-links {
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !mobileBtn.contains(event.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-open');
            }
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>