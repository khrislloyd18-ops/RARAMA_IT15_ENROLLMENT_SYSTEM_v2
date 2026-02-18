@extends('layouts.app')

@section('title', 'All Enrollments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">All Enrollments</h2>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Enrollment
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Student No.</th>
                    <th>Course</th>
                    <th>Enrolled Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $enrollment)
                <tr>
                    <td>
                        {{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}
                    </td>
                    <td>{{ $enrollment->student->student_number }}</td>
                    <td>
                        {{ $enrollment->course->course_code }} - {{ $enrollment->course->course_name }}
                    </td>
                    <td>{{ $enrollment->created_at->format('M d, Y h:i A') }}</td>
                    <td>
                        <form action="{{ route('enrollments.destroy', [$enrollment->student, $enrollment->course]) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Remove this enrollment?')">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">
                        <i class="fas fa-user-plus fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No enrollments found</p>
                        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                            Create New Enrollment
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection