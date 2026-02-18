@extends('layouts.app')

@section('title', 'Processed Requests - ACFI')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background: linear-gradient(135deg, #FF69B4, #FF1493); color: white;">
                    <h4 class="mb-0">Processed Enrollment Requests</h4>
                </div>
                <div class="card-body">
                    @if($processedRequests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Status</th>
                                        <th>Processed Date</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($processedRequests as $request)
                                    <tr>
                                        <td>
                                            <strong>{{ $request->student->first_name }} {{ $request->student->last_name }}</strong>
                                            <br>
                                            <small>{{ $request->student->student_number }}</small>
                                        </td>
                                        <td>
                                            {{ $request->course->course_code }}
                                            <br>
                                            <small>{{ $request->course->course_name }}</small>
                                        </td>
                                        <td>
                                            @if($request->status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>{{ $request->approved_at ? $request->approved_at->format('M d, Y h:i A') : 'N/A' }}</td>
                                        <td>{{ $request->notes ?? 'No notes' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-4x mb-3" style="color: #FFE4F0;"></i>
                            <h5>No Processed Requests</h5>
                            <p class="text-muted">No enrollment requests have been processed yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection