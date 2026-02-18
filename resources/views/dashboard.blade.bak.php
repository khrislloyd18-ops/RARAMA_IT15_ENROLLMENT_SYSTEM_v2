@extends('layouts.app')

@section('title', 'Teacher Dashboard - ACFI')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h2 class="dashboard-title">
            <i class="fas fa-chalkboard-teacher"></i> Teacher Dashboard
        </h2>
        <p class="dashboard-welcome">
            Welcome back, <strong>{{ $teacher->full_name }}</strong>! 
            <span class="teacher-id">Employee ID: {{ $teacher->employee_number }}</span>
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $courses->count() }}</div>
                <div class="stat-label">My Courses</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $totalStudents }}</div>
                <div class="stat-label">Total Students</div>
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

    <div class="dashboard-card">
        <div class="card-header">
            <h3>My Courses</h3>
            <a href="{{ route('teacher.courses.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Add Course
            </a>
        </div>
        <div class="card-body">
            @if($courses->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Students</th>
                                <th>Capacity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $course)
                            <tr>
                                <td>{{ $course->course_code }}</td>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $course->students_count }}</td>
                                <td>{{ $course->capacity }}</td>
                                <td>
                                    @if($course->students_count >= $course->capacity)
                                        <span class="badge bg-danger">Full</span>
                                    @else
                                        <span class="badge bg-success">{{ $course->capacity - $course->students_count }} slots</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('teacher.courses.edit', $course) }}" class="btn-action">Edit</a>
                                    <a href="{{ route('teacher.courses.show', $course) }}" class="btn-action">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">You haven't created any courses yet.</p>
            @endif
        </div>
    </div>
</div>

<style>
    .dashboard-container { padding: 20px; }
    .dashboard-title {
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        border: 2px solid #FFE4F0;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
    }
    .stat-value { font-size: 28px; font-weight: 700; color: #FF1493; }
    .btn-add {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        padding: 8px 16px;
        border-radius: 25px;
        text-decoration: none;
        font-size: 14px;
    }
</style>
@endsection