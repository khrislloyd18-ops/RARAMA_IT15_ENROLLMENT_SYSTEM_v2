<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'ACFI - Arriesgado College Foundation, Inc.')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #FF69B4 0%, #FF1493 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .wrapper {
            padding-top: 70px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        /* Navigation Styles - Fixed Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(255, 20, 147, 0.1);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            text-decoration: none;
        }
        
        .navbar-logo {
            height: 40px;
            width: auto;
            border-radius: 8px;
        }
        
        .nav-link {
            color: #333 !important;
            font-weight: 500;
            padding: 8px 15px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white !important;
        }
        
        .nav-link i {
            margin-right: 5px;
        }
        
        /* Dropdown Styles */
        .dropdown-menu {
            border: 2px solid #FFE4F0;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(255, 20, 147, 0.15);
            padding: 10px 0;
            margin-top: 10px;
        }
        
        .dropdown-item {
            padding: 10px 20px;
            color: #333;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .dropdown-item:hover {
            background: #FFF9FC;
            color: #FF1493;
        }
        
        .dropdown-item i {
            color: #FF1493;
            width: 20px;
            margin-right: 8px;
        }
        
        .dropdown-divider {
            border-top: 2px solid #FFE4F0;
            margin: 8px 0;
        }
        
        .content-wrapper {
            flex: 1;
            min-height: calc(100vh - 70px);
        }
        
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(255, 20, 147, 0.2);
            margin: 0 auto;
            max-width: 1400px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
        }
        
        .alert-success {
            background: #E8F5E9;
            border: 1px solid #A5D6A7;
            color: #2E7D32;
            border-radius: 12px;
        }
        
        .alert-danger {
            background: #FFE4E9;
            border: 1px solid #FFB6C1;
            color: #FF1493;
            border-radius: 12px;
        }
        
        /* Table Styles */
        table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.05);
        }
        
        thead {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white;
        }
        
        thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 15px !important;
        }
        
        tbody tr:hover {
            background: #FFF9FC;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #FF69B4, #FF1493);
            color: white;
            border: none;
            padding: 20px 25px;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
            opacity: 0.8;
        }
        
        .modal-header .btn-close:hover {
            opacity: 1;
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .modal-footer {
            border-top: none;
            padding: 20px 25px 25px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .wrapper {
                padding-top: 60px;
            }
            
            .content-card {
                padding: 20px;
            }
            
            .navbar-brand {
                font-size: 14px;
            }
            
            .navbar-logo {
                height: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Fixed Navigation with Logo -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="navbar-logo me-2">
                    Arriesgado College Foundation, Inc.
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <!-- Public Navigation -->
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
                            
                            if($isStudent) {
                                $student = Auth::guard('student')->user();
                            }
                        @endphp
                        
                        @if($isLoggedIn)
                            @if($isStudent)
                                <!-- Student Dropdown -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="studentDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle me-1"></i>{{ $student->first_name }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('student.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                        <li><a class="dropdown-item" href="{{ route('student.courses.available') }}"><i class="fas fa-book"></i> Available Courses</a></li>
                                        <li><a class="dropdown-item" href="{{ route('student.enrollments') }}"><i class="fas fa-user-graduate"></i> My Enrollments</a></li>
                                        <li><a class="dropdown-item" href="{{ route('student.password.edit') }}"><i class="fas fa-key"></i> Change Password</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('student.logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @elseif($isTeacher)
                                <!-- Teacher Dropdown -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="teacherDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-chalkboard-teacher me-1"></i>Menu
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('teacher.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                        <li><a class="dropdown-item" href="{{ route('teacher.courses.index') }}"><i class="fas fa-book"></i> My Courses</a></li>
                                        <li><a class="dropdown-item" href="{{ route('teacher.courses.create') }}"><i class="fas fa-plus"></i> Create Course</a></li>
                                        <li><a class="dropdown-item" href="{{ route('teacher.enrollment.pending') }}"><i class="fas fa-clock"></i> Pending Requests</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('teacher.logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @endif
                        @else
                            <!-- Guest Menu -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login.choice') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i>Register
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-question-circle" style="font-size: 60px; color: #FF1493;"></i>
                    </div>
                    <h5 class="mb-3">Ready to Leave?</h5>
                    <p class="text-muted mb-0">Are you sure you want to logout from your account?</p>
                </div>
                <div class="modal-footer d-flex justify-content-center border-0">
                    <button type="button" class="btn btn-secondary px-4" style="border-radius: 50px;" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    
                    @php
                        $isTeacher = Auth::guard('teacher')->check();
                        $isStudent = Auth::guard('student')->check();
                    @endphp
                    
                    @if($isTeacher)
                        <form method="POST" action="{{ route('teacher.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary px-4" style="border-radius: 50px;">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    @elseif($isStudent)
                        <form method="POST" action="{{ route('student.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary px-4" style="border-radius: 50px;">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto-hide alerts -->
    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>