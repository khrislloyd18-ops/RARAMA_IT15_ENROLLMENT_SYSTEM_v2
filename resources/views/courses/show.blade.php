@extends('layouts.app')

@section('title', $course->course_name . ' - ACFI')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $course->course_code }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">{{ $course->course_name }}</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-pink mb-3">Course Code: {{ $course->course_code }}</h5>
                    
                    <div class="mb-4">
                        <h6>Description:</h6>
                        <p class="text-muted">{{ $course->description ?? 'No description available.' }}</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <p><i class="fas fa-chalkboard-teacher text-pink me-2"></i> <strong>Teacher:</strong> {{ $course->teacher->full_name ?? 'TBA' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p><i class="fas fa-users text-pink me-2"></i> <strong>Enrolled:</strong> {{ $course->students_count ?? 0 }} students</p>
                        </div>
                        <div class="col-sm-6">
                            <p><i class="fas fa-chair text-pink me-2"></i> <strong>Capacity:</strong> {{ $course->capacity }} slots</p>
                        </div>
                        <div class="col-sm-6">
                            <p><i class="fas fa-clock text-pink me-2"></i> <strong>Status:</strong> 
                                @if($course->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Course Information</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-calendar-alt text-pink me-2"></i> <strong>Created:</strong> {{ $course->created_at->format('M d, Y') }}</p>
                    <p><i class="fas fa-sync-alt text-pink me-2"></i> <strong>Updated:</strong> {{ $course->updated_at->format('M d, Y') }}</p>
                </div>
            </div>

            @auth
                @if(Auth::guard('student')->check())
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Enroll in this Course</h5>
                            <p class="text-muted small">Click below to request enrollment.</p>
                            <form action="{{ route('student.enrollment.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Request Enrollment
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endauth

            <div class="mt-3">
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i>Back to Courses
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .text-pink {
        color: #FF1493;
        width: 20px;
    }
    .btn-primary {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border: none;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255,20,147,0.3);
    }
    .card-header.bg-primary {
        background: linear-gradient(135deg, #FF69B4, #FF1493) !important;
    }
    .card-header.bg-info {
        background: linear-gradient(135deg, #17a2b8, #138496) !important;
    }
</style>
@endsection