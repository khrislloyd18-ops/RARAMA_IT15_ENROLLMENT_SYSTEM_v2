@extends('layouts.app')

@section('title', 'Available Courses - ACFI')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Available Courses for Enrollment</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    
                    <div class="row">
                        @forelse($courses as $course)
                            @if(!in_array($course->id, $excludedCourseIds))
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5>{{ $course->course_code }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <h6>{{ $course->course_name }}</h6>
                                            <p>Teacher: {{ $course->teacher->full_name ?? 'TBA' }}</p>
                                            <p>Capacity: {{ $course->students_count }}/{{ $course->capacity }}</p>
                                        </div>
                                        <div class="card-footer">
                                            <form action="{{ route('student.enrollment.request') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    Request Enrollment
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-12">
                                <p class="text-center">No courses available at the moment.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection