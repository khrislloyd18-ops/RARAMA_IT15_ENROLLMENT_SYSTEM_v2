@extends('layouts.app')

@section('title', 'My Courses')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h3>My Enrolled Courses</h3>
                    <p class="mb-0">View all courses you are currently enrolled in.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Course List</h5>
                </div>
                <div class="card-body">
                    @if($enrolledCourses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Enrolled Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($enrolledCourses as $course)
                                        <tr>
                                            <td>{{ $course->course_code }}</td>
                                            <td>{{ $course->course_name }}</td>
                                            <td>{{ $course->pivot->created_at->format('M d, Y') }}</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $enrolledCourses->links() }}
                        </div>
                    @else
                        <p class="text-muted">You are not enrolled in any courses yet.</p>
                        <a href="{{ route('student.enrollment.available') }}" class="btn btn-success">
                            Browse Available Courses
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Enrolled:</span>
                        <span class="fw-bold">{{ $enrolledCourses->total() }}</span>
                    </div>
                    <hr>
                    <a href="{{ route('student.enrollment.available') }}" class="btn btn-success w-100">
                        <i class="fas fa-plus-circle"></i> Enroll in New Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection