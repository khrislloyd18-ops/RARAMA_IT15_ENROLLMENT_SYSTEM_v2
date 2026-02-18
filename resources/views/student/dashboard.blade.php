@extends('layouts.app')

@section('title', 'Student Dashboard - ACFI')

@section('content')
<div class="student-dashboard">
    <!-- Student Header with Program Info -->
    <div class="student-header">
        <div class="header-left">
            <div class="student-avatar">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="student-info">
                <h1>{{ $student->first_name }} {{ $student->last_name }}</h1>
                <div class="student-details">
                    <span><i class="fas fa-id-card"></i> {{ $student->student_number }}</span>
                    <span><i class="fas fa-envelope"></i> {{ $student->email }}</span>
                </div>
                <!-- Program Information - NEW -->
                <div class="program-info">
                    <span class="program-badge">
                        <i class="fas fa-graduation-cap"></i> {{ $student->program_display }}
                    </span>
                    <span class="year-badge">
                        <i class="fas fa-calendar-alt"></i> {{ $student->year_level_display }}
                    </span>
                </div>
            </div>
        </div>
        <div class="header-right">
            <div class="date-display">
                <i class="far fa-calendar-alt"></i> {{ now()->format('l, F j, Y') }}
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="welcome-card">
        <h2>Welcome back, {{ $student->first_name }}!</h2>
        <p>Track your academic progress and enrollments here.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $enrolledCourses->count() }}</div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $pendingRequests }}</div>
                <div class="stat-label">Pending Requests</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="action-buttons">
        <a href="{{ route('student.courses.available') }}" class="action-btn">
            <i class="fas fa-search"></i> Browse Courses
        </a>
        <a href="{{ route('student.enrollments') }}" class="action-btn">
            <i class="fas fa-list"></i> My Enrollments
        </a>
    </div>

    <!-- My Courses Section -->
    <div class="section-header">
        <h2>My Enrolled Courses</h2>
        <a href="{{ route('student.enrollments') }}" class="view-all">View All</a>
    </div>

    @if($enrolledCourses->count() > 0)
        <div class="courses-grid">
            @foreach($enrolledCourses as $course)
                <div class="course-card">
                    <div class="course-header">
                        <h3>{{ $course->course_name }}</h3>
                        <span class="course-code">{{ $course->course_code }}</span>
                    </div>
                    <div class="course-body">
                        <p><i class="fas fa-chalkboard-teacher"></i> {{ $course->teacher->full_name ?? 'TBA' }}</p>
                        <p><i class="far fa-calendar-alt"></i> Enrolled: {{ $course->pivot->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="course-footer">
                        <a href="{{ route('courses.show', $course) }}" class="view-btn">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <h3>No Enrollments Yet</h3>
            <p>Browse available courses to get started.</p>
            <a href="{{ route('student.courses.available') }}" class="primary-btn">Browse Courses</a>
        </div>
    @endif
</div>

<style>
    .student-dashboard {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Student Header */
    .student-header {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        flex-wrap: wrap;
        gap: 20px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .student-avatar i {
        font-size: 50px;
    }

    .student-info h1 {
        margin: 0 0 5px 0;
        font-size: 24px;
    }

    .student-details {
        display: flex;
        gap: 15px;
        font-size: 14px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .student-details i {
        margin-right: 5px;
    }

    .program-info {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .program-badge, .year-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .header-right {
        background: rgba(255,255,255,0.2);
        padding: 10px 20px;
        border-radius: 30px;
    }

    /* Welcome Card */
    .welcome-card {
        background: white;
        border-left: 4px solid #FF1493;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .welcome-card h2 {
        margin: 0 0 5px 0;
        color: #333;
        font-size: 20px;
    }

    .welcome-card p {
        margin: 0;
        color: #666;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border: 1px solid #FFE4F0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(255,20,147,0.1);
        border-color: #FF1493;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #FF1493;
        line-height: 1.2;
    }

    .stat-label {
        color: #666;
        font-size: 14px;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 12px 25px;
        background: white;
        border: 2px solid #FFE4F0;
        border-radius: 30px;
        color: #FF1493;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
    }

    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .section-header h2 {
        margin: 0;
        font-size: 20px;
        color: #FF1493;
    }

    .view-all {
        color: #FF1493;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .view-all:hover {
        gap: 8px;
    }

    /* Courses Grid */
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .course-card {
        background: white;
        border: 1px solid #FFE4F0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
    }

    .course-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(255,20,147,0.1);
        border-color: #FF1493;
    }

    .course-header {
        background: #FFF9FC;
        padding: 15px;
        border-bottom: 1px solid #FFE4F0;
    }

    .course-header h3 {
        margin: 0 0 5px 0;
        font-size: 16px;
    }

    .course-code {
        font-size: 12px;
        color: #FF1493;
        background: white;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .course-body {
        padding: 15px;
    }

    .course-body p {
        margin: 5px 0;
        color: #666;
        font-size: 14px;
    }

    .course-body i {
        color: #FF1493;
        width: 20px;
    }

    .course-footer {
        padding: 15px;
        border-top: 1px solid #FFE4F0;
    }

    .view-btn {
        display: block;
        text-align: center;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        padding: 8px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s;
    }

    .view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255,20,147,0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #FFF9FC;
        border: 2px dashed #FFE4F0;
        border-radius: 12px;
    }

    .empty-state i {
        font-size: 48px;
        color: #FFE4F0;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        margin: 0 0 10px 0;
        color: #333;
    }

    .empty-state p {
        color: #666;
        margin: 0 0 20px 0;
    }

    .primary-btn {
        display: inline-block;
        padding: 12px 30px;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .primary-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255,20,147,0.3);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .courses-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .student-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .courses-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }

        .student-details {
            flex-direction: column;
            gap: 5px;
        }
    }
</style>
@endsection