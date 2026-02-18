<!-- resources/views/layouts/navigation.blade.php -->
<nav class="custom-navbar">
    <div class="nav-container">
        <!-- Logo and Brand -->
        <a class="nav-logo" href="{{ url('/') }}">
            <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="logo-img">
            <span class="brand-name">ACFI</span>
        </a>

        <!-- Hamburger Menu Button -->
        <button class="mobile-menu-btn" id="mobileMenuBtn" onclick="toggleMobileMenu()">
            <span class="hamburger-icon"></span>
            <span class="hamburger-icon"></span>
            <span class="hamburger-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="nav-links" id="navLinks">
            <!-- Public Links - Always Visible -->
            <a href="{{ route('students.index') }}" class="nav-link-btn btn-view">
                <i class="fas fa-user-graduate"></i>
                <span>View Students</span>
            </a>
            
            <a href="{{ route('courses.index') }}" class="nav-link-btn btn-view">
                <i class="fas fa-book-open"></i>
                <span>View Courses</span>
            </a>
            
            <!-- Authentication Links -->
            @auth
                <!-- User is logged in (via any guard) -->
                @if(Auth::guard('student')->check())
                    <a href="{{ route('student.dashboard') }}" class="nav-link-btn btn-dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                @elseif(Auth::guard('teacher')->check())
                    <a href="{{ route('teacher.dashboard') }}" class="nav-link-btn btn-dashboard">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Dashboard</span>
                    </a>
                @endif
                
                <form method="POST" action="{{ Auth::guard('student')->check() ? route('student.logout') : route('teacher.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link-btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <!-- User is not logged in -->
                <a href="{{ route('login.choice') }}" class="nav-link-btn btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
                
                <a href="{{ route('register') }}" class="nav-link-btn btn-register">
                    <i class="fas fa-user-plus"></i>
                    <span>Register</span>
                </a>
            @endauth
        </div>
    </div>
</nav>

<style>
    .custom-navbar {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 10px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        backdrop-filter: blur(10px);
    }

    .nav-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }

    .nav-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    .logo-img {
        height: 55px;
        width: auto;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .logo-img:hover {
        transform: scale(1.05);
    }

    .brand-name {
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-link-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .nav-link-btn i {
        font-size: 16px;
        width: 18px;
        text-align: center;
    }

    .btn-view {
        background: transparent;
        color: #FF1493;
        border: 2px solid #FF69B4;
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
    }

    .btn-login {
        background: transparent;
        border: 2px solid #FF69B4;
        color: #FF69B4;
    }

    .btn-login:hover {
        background: #FF69B4;
        color: white;
        transform: translateY(-2px);
    }

    .btn-register {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border: none;
        color: white;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
    }

    .btn-dashboard {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border: none;
        color: white;
    }

    .btn-dashboard:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
    }

    .btn-logout {
        background: transparent;
        border: 2px solid #FF1493;
        color: #FF1493;
    }

    .btn-logout:hover {
        background: #FF1493;
        color: white;
        transform: translateY(-2px);
    }

    .mobile-menu-btn {
        display: none;
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 10px;
        flex-direction: column;
        gap: 5px;
    }

    .hamburger-icon {
        width: 28px;
        height: 3px;
        background: #FF1493;
        border-radius: 3px;
        transition: all 0.3s ease;
    }

    @media (max-width: 992px) {
        .mobile-menu-btn {
            display: flex;
        }

        .nav-links {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            flex-direction: column;
            padding: 20px;
            margin-top: 10px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border: 2px solid #FFE4F0;
            z-index: 1000;
        }

        .nav-links.show {
            display: flex;
        }

        .nav-link-btn {
            width: 100%;
            justify-content: center;
            padding: 14px 20px;
            margin: 5px 0;
            white-space: normal;
            font-size: 16px;
        }

        .brand-name {
            font-size: 24px;
        }

        .logo-img {
            height: 45px;
        }
    }
</style>

<script>
    function toggleMobileMenu() {
        const navLinks = document.getElementById('navLinks');
        const hamburgerIcons = document.querySelectorAll('.hamburger-icon');
        
        navLinks.classList.toggle('show');
        
        if (navLinks.classList.contains('show')) {
            hamburgerIcons[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
            hamburgerIcons[1].style.opacity = '0';
            hamburgerIcons[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
        } else {
            hamburgerIcons[0].style.transform = 'none';
            hamburgerIcons[1].style.opacity = '1';
            hamburgerIcons[2].style.transform = 'none';
        }
    }

    document.addEventListener('click', function(event) {
        const navLinks = document.getElementById('navLinks');
        const menuBtn = document.getElementById('mobileMenuBtn');
        
        if (navLinks && menuBtn && !navLinks.contains(event.target) && !menuBtn.contains(event.target)) {
            navLinks.classList.remove('show');
            document.querySelectorAll('.hamburger-icon').forEach(icon => {
                icon.style.transform = 'none';
                icon.style.opacity = '1';
            });
        }
    });
</script>