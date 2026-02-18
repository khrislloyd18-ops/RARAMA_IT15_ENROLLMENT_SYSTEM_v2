@extends('layouts.app')

@section('title', 'My Enrollments - ACFI')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h4>My Enrolled Courses</h4>
                </div>
                <div class="card-body">
                    @if($enrolledCourses->count() > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Teacher</th>
                                    <th>Enrolled Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrolledCourses as $course)
                                <tr>
                                    <td>{{ $course->course_code }}</td>
                                    <td>{{ $course->course_name }}</td>
                                    <td>{{ $course->teacher->full_name ?? 'TBA' }}</td>
                                    <td>{{ $course->pivot->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>You are not enrolled in any courses yet.</p>
                    @endif
                </div>
            </div>
            
            @if($pendingRequests->count() > 0)
            <div class="card">
                <div class="card-header bg-warning">
                    <h4>Pending Requests ({{ $pendingRequests->count() }})</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Requested Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingRequests as $request)
                            <tr>
                                <td>{{ $request->course->course_code }}</td>
                                <td>{{ $request->course->course_name }}</td>
                                <td>{{ $request->created_at->format('M d, Y') }}</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <form action="{{ route('student.enrollment.cancel', $request) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this request?')">
                                            Cancel
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
            
            @if($approvedRequests->count() > 0)
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h4>Approved Requests</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Approved Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approvedRequests as $request)
                            <tr>
                                <td>{{ $request->course->course_code }}</td>
                                <td>{{ $request->course->course_name }}</td>
                                <td>{{ $request->approved_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection