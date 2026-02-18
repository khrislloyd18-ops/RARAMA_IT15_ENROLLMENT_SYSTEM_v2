@extends('layouts.app')

@section('title', 'Enrollment Successful')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Enrollment Successful!</h4>
                </div>
                <div class="card-body text-center">
                    
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    </div>
                    
                    <h3 class="mb-3">Thank You, {{ Auth::user()->name }}!</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <p class="mb-4">Your enrollment has been confirmed. You are now officially enrolled in the selected courses.</p>
                    
                    <h5 class="mb-3">Your Recent Enrollments:</h5>
                    
                    <div class="list-group mb-4">
                        @forelse($recentEnrollments as $enrollment)
                            <div class="list-group-item">
                                {{ $enrollment->course_code }} - {{ $enrollment->course_name }}
                            </div>
                        @empty
                            <p class="text-muted">No recent enrollments found.</p>
                        @endforelse
                    </div>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                        </a>
                        <a href="{{ route('student.enrollment.available') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle"></i> Enroll in More Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection