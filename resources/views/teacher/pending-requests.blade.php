@extends('layouts.app')

@section('title', 'Pending Enrollment Requests - ACFI')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Pending Enrollment Requests</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($pendingRequests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Student ID</th>
                                        <th>Course</th>
                                        <th>Requested Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingRequests as $request)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle fa-2x me-2" style="color: #FF1493;"></i>
                                                <div>
                                                    <strong>{{ $request->student->first_name }} {{ $request->student->last_name }}</strong>
                                                    <br>
                                                    <small>{{ $request->student->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: #FF1493; color: white; padding: 5px 10px;">
                                                {{ $request->student->student_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $request->course->course_code }}</strong>
                                            <br>
                                            <small>{{ $request->course->course_name }}</small>
                                        </td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1" style="color: #FF1493;"></i>
                                            {{ $request->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <form action="{{ route('teacher.enrollment.approve', $request) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-success btn-sm me-1" onclick="return confirm('Approve this enrollment request?')">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $request->id }}">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Reject Modal -->
                                    <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header" style="background: linear-gradient(135deg, #FF69B4, #FF1493); color: white;">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        Reject Enrollment Request
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('teacher.enrollment.reject', $request) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to reject enrollment for:</p>
                                                        <p class="fw-bold">{{ $request->student->first_name }} {{ $request->student->last_name }} - {{ $request->course->course_code }}</p>
                                                        <div class="mb-3">
                                                            <label for="notes" class="form-label">Reason (Optional):</label>
                                                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Enter reason for rejection..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Reject Request</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination if needed -->
                        @if(method_exists($pendingRequests, 'links'))
                            <div class="mt-3">
                                {{ $pendingRequests->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x mb-3" style="color: #FFE4F0;"></i>
                            <h5>No Pending Requests</h5>
                            <p class="text-muted">There are no pending enrollment requests at the moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th {
        background: #FFF9FC;
        color: #FF1493;
        font-weight: 600;
        border-bottom: 2px solid #FFE4F0;
    }

    .table td {
        vertical-align: middle;
    }

    .btn-group {
        display: flex;
        gap: 5px;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .modal-header {
        border-radius: 15px 15px 0 0;
    }

    .btn-close-white {
        filter: brightness(0) invert(1);
    }
</style>
@endsection