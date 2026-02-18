@extends('layouts.app')

@section('title', 'Courses - ACFI')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Available Courses</h1>

    <div class="row">
        @forelse($courses as $course)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">{{ $course->course_code }}</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">{{ $course->course_name }}</h6>
                        <p class="card-text text-muted small">
                            {{ Str::limit($course->description ?? 'No description available.', 100) }}
                        </p>
                        <p class="mb-1"><i class="fas fa-chalkboard-teacher text-pink"></i> {{ $course->teacher->full_name ?? 'TBA' }}</p>
                        <p class="mb-0"><i class="fas fa-users text-pink"></i> {{ $course->students_count ?? 0 }} enrolled</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No courses available at the moment.
                </div>
            </div>
        @endforelse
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
</style>
@endsection