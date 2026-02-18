@extends('layouts.app')

@section('title', 'Confirm Enrollment')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4 class="mb-0">Confirm Your Enrollment</h4>
                </div>
                <div class="card-body">
                    
                    @if(!empty($alreadyEnrolled))
                        <div class="alert alert-info">
                            <strong>Already Enrolled:</strong> 
                            {{ implode(', ', $alreadyEnrolled) }}
                        </div>
                    @endif
                    
                    @if(!empty($fullCourses))
                        <div class="alert alert-danger">
                            <strong>Course Full:</strong> 
                            {{ implode(', ', $fullCourses) }}
                        </div>
                    @endif
                    
                    @if(count($validCourses) > 0)
                        <div class="alert alert-success">
                            <strong>You are about to enroll in:</strong>
                        </div>
                        
                        <form action="{{ route('student.enrollment.finalize') }}" method="POST">
                            @csrf
                            
                            @foreach($validCourses as $course)
                                <input type="hidden" name="course_ids[]" value="{{ $course->id }}">
                            @endforeach
                            
                            <div class="list-group mb-4">
                                @foreach($validCourses as $course)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h5 class="mb-1">{{ $course->course_code }}</h5>
                                                <p class="mb-1">{{ $course->course_name }}</p>
                                            </div>
                                            <span class="badge bg-info">{{ $course->students()->count() }}/{{ $course->capacity }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="confirmation" id="confirmation" required>
                                <label class="form-check-label" for="confirmation">
                                    I confirm that I want to enroll in the selected courses. 
                                    This action cannot be undone.
                                </label>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('student.enrollment.available') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Go Back
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Confirm Enrollment
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <p>No valid courses selected for enrollment.</p>
                        </div>
                        <a href="{{ route('student.enrollment.available') }}" class="btn btn-primary">
                            Back to Course Selection
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection