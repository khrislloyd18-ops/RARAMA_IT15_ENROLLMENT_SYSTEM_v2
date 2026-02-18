@extends('layouts.teacher')

@section('title', 'Dashboard - Teacher Portal')

@section('content')
<!-- Top Header -->
<div class="top-header">
    <div class="page-title">
        <h2>Dashboard</h2>
        <p class="date-display">{{ now()->format('l, F j, Y') }}</p>
    </div>
</div>

<!-- Welcome Message -->
<div class="welcome-message">
    <h3>Welcome back, {{ $teacher->first_name }}!</h3>
    <p>Here's what's happening with your courses today.</p>
</div>

<!-- Quick Actions -->
<div class="quick-actions-section">
    <h3>Quick Actions</h3>
    <div class="action-cards">
        <a href="{{ route('teacher.courses.create') }}" class="action-card">
            <div class="action-icon">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div class="action-text">
                <h4>Create Course</h4>
                <p>Add a new course to your list</p>
            </div>
        </a>

        <a href="{{ route('teacher.courses.index') }}" class="action-card">
            <div class="action-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="action-text">
                <h4>My Courses</h4>
                <p>Manage your existing courses</p>
            </div>
        </a>

        <a href="{{ route('teacher.enrollment.pending') }}" class="action-card">
            <div class="action-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="action-text">
                <h4>Pending Requests</h4>
                <p>Review enrollment requests</p>
                @if($pendingRequests > 0)
                    <span class="badge-pill">{{ $pendingRequests }}</span>
                @endif
            </div>
        </a>
    </div>
</div>

<!-- My Courses Section -->
<div class="courses-section">
    <div class="section-header">
        <h3>My Courses</h3>
        <a href="{{ route('teacher.courses.index') }}" class="view-all">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if($courses->count() > 0)
        <div class="courses-grid">
            @foreach($courses->take(3) as $course)
                <div class="course-card">
                    <div class="course-header">
                        <div class="course-info">
                            <h4>{{ $course->course_name }}</h4>
                            <span class="course-code">{{ $course->course_code }}</span>
                        </div>
                        <span class="capacity-badge">{{ $course->students_count }}/{{ $course->capacity }}</span>
                    </div>
                    <div class="course-body">
                        <p><i class="fas fa-users"></i> {{ $course->students_count }} Students Enrolled</p>
                        <p><i class="fas fa-chair"></i> {{ $course->capacity - $course->students_count }} Slots Available</p>
                    </div>
                    <div class="course-footer">
                        <a href="{{ route('teacher.courses.show', $course) }}" class="view-btn">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <h4>No Courses Yet</h4>
            <p>Create your first course to get started.</p>
        </div>
    @endif
</div>

<style>
    /* Additional styles for dashboard */
    .courses-section {
        margin-bottom: 30px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-header h3 {
        margin: 0;
        font-size: 18px;
        color: #333;
        font-weight: 600;
    }

    .view-all {
        color: #FF1493;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s;
    }

    .view-all:hover {
        gap: 8px;
    }

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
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
        box-shadow: 0 5px 20px rgba(255, 20, 147, 0.15);
        border-color: #FF1493;
    }

    .course-header {
        background: linear-gradient(135deg, #FFF0F7, #FFE4F0);
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 1px solid #FFE4F0;
    }

    .course-info h4 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: #333;
        font-weight: 600;
    }

    .course-code {
        font-size: 11px;
        color: #FF1493;
        background: white;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .capacity-badge {
        background: #FF1493;
        color: white;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    .course-body {
        padding: 15px;
    }

    .course-body p {
        margin: 5px 0;
        font-size: 12px;
        color: #666;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .course-body p i {
        color: #FF1493;
        width: 16px;
        font-size: 12px;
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
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
    }

    .view-btn i {
        font-size: 11px;
        margin-left: 3px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 2px dashed #FFE4F0;
        border-radius: 12px;
    }

    .empty-state i {
        font-size: 48px;
        color: #FFE4F0;
        margin-bottom: 15px;
    }

    .empty-state h4 {
        margin: 0 0 10px 0;
        color: #333;
        font-weight: 600;
    }

    .empty-state p {
        margin: 0;
        color: #999;
        font-size: 14px;
    }

    @media (max-width: 1024px) {
        .courses-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .courses-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection