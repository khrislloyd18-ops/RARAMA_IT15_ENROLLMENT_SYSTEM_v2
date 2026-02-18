@extends('layouts.teacher')

@section('title', 'Pending Enrollment Requests - Teacher Portal')

@section('content')
<!-- Top Header -->
<div class="top-header">
    <div class="page-title">
        <h2>Pending Enrollment Requests</h2>
        <p class="date-display">{{ now()->format('l, F j, Y') }}</p>
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<!-- Error Message -->
@if(session('error'))
    <div class="alert-error">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
@endif

<!-- Pending Requests List -->
@if(isset($pendingRequests) && $pendingRequests->count() > 0)
    <div class="requests-container">
        @foreach($pendingRequests as $request)
            <div class="request-card">
                <div class="request-header">
                    <div class="student-info">
                        <div class="student-avatar">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="student-details">
                            <h4>{{ $request->student->first_name }} {{ $request->student->last_name }}</h4>
                            <div class="student-meta">
                                <span><i class="fas fa-id-card"></i> {{ $request->student->student_number }}</span>
                                <span><i class="fas fa-envelope"></i> {{ $request->student->email }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="request-badge">
                        <span class="badge-pending">Pending</span>
                    </div>
                </div>

                <div class="request-body">
                    <div class="course-info">
                        <div class="course-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="course-details">
                            <h5>{{ $request->course->course_name }}</h5>
                            <p class="course-code">{{ $request->course->course_code }}</p>
                            <p class="course-meta">
                                <span><i class="fas fa-users"></i> {{ $request->course->students_count ?? 0 }}/{{ $request->course->capacity }} enrolled</span>
                                <span><i class="fas fa-clock"></i> Requested {{ $request->created_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="request-footer">
                    <div class="action-buttons">
                        <form action="{{ route('teacher.enrollment.approve', $request) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn-approve" onclick="return confirm('Approve enrollment for {{ $request->student->first_name }} {{ $request->student->last_name }}?')">
                                <i class="fas fa-check"></i> Approve
                            </button>
                        </form>
                        
                        <button type="button" class="btn-reject" onclick="openRejectModal({{ $request->id }})">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </div>
                </div>
            </div>

            <!-- Reject Modal for each request -->
            <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Reject Enrollment Request</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('teacher.enrollment.reject', $request) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <p>Are you sure you want to reject enrollment for <strong>{{ $request->student->first_name }} {{ $request->student->last_name }}</strong> in <strong>{{ $request->course->course_code }}</strong>?</p>
                                <div class="form-group mt-3">
                                    <label for="notes{{ $request->id }}">Reason (Optional):</label>
                                    <textarea class="form-control" id="notes{{ $request->id }}" name="notes" rows="3" placeholder="Enter reason for rejection..."></textarea>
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
    </div>

    <!-- Pagination if needed -->
    @if(method_exists($pendingRequests, 'links'))
        <div class="pagination-wrapper">
            {{ $pendingRequests->links() }}
        </div>
    @endif
@else
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-inbox"></i>
        </div>
        <h3>No Pending Requests</h3>
        <p>There are no pending enrollment requests at the moment.</p>
        <a href="{{ route('teacher.dashboard') }}" class="btn-primary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
@endif

<style>
    /* Alert Styles */
    .alert-success {
        background: #E8F5E9;
        border: 1px solid #A5D6A7;
        color: #2E7D32;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-error {
        background: #FFE4E9;
        border: 1px solid #FFB6C1;
        color: #FF1493;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Requests Container */
    .requests-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Request Card */
    .request-card {
        background: white;
        border: 1px solid #FFE4F0;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s;
        box-shadow: 0 2px 10px rgba(255, 20, 147, 0.05);
    }

    .request-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(255, 20, 147, 0.15);
        border-color: #FF1493;
    }

    /* Request Header */
    .request-header {
        background: linear-gradient(135deg, #FFF0F7, #FFE4F0);
        padding: 20px;
        border-bottom: 2px solid #FF1493;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .student-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        box-shadow: 0 4px 8px rgba(255, 20, 147, 0.2);
    }

    .student-details h4 {
        margin: 0 0 5px 0;
        font-size: 16px;
        color: #333;
        font-weight: 600;
    }

    .student-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .student-meta span {
        font-size: 13px;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .student-meta i {
        color: #FF1493;
        font-size: 12px;
    }

    .badge-pending {
        background: #FF1493;
        color: white;
        padding: 6px 15px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Request Body */
    .request-body {
        padding: 20px;
        border-bottom: 1px solid #FFE4F0;
    }

    .course-info {
        display: flex;
        gap: 15px;
    }

    .course-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #FFF0F7, #FFE4F0);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FF1493;
        font-size: 20px;
        flex-shrink: 0;
    }

    .course-details h5 {
        margin: 0 0 5px 0;
        font-size: 16px;
        color: #333;
        font-weight: 600;
    }

    .course-code {
        font-size: 12px;
        color: #FF1493;
        background: #FFF0F7;
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        margin-bottom: 8px;
    }

    .course-meta {
        display: flex;
        gap: 20px;
        margin: 0;
        font-size: 13px;
        color: #666;
    }

    .course-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .course-meta i {
        color: #FF1493;
        font-size: 12px;
    }

    /* Request Footer */
    .request-footer {
        padding: 20px;
        background: #FFF9FC;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }

    .btn-approve {
        background: linear-gradient(135deg, #28a745, #218838);
        border: none;
        border-radius: 8px;
        color: white;
        padding: 10px 25px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-approve:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, #dc3545, #c82333);
        border: none;
        border-radius: 8px;
        color: white;
        padding: 10px 25px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-reject:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border: 2px dashed #FFE4F0;
        border-radius: 20px;
        max-width: 600px;
        margin: 0 auto;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: #FFF9FC;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
    }

    .empty-icon i {
        font-size: 50px;
        color: #FFE4F0;
    }

    .empty-state h3 {
        margin: 0 0 10px 0;
        font-size: 24px;
        color: #333;
        font-weight: 600;
    }

    .empty-state p {
        margin: 0 0 25px 0;
        color: #999;
        font-size: 16px;
    }

    .btn-primary {
        display: inline-block;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 16px;
        border: none;
        overflow: hidden;
    }

    .modal-header {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
        border: none;
        padding: 15px 20px;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-body {
        padding: 25px;
    }

    .modal-footer {
        border-top: 1px solid #FFE4F0;
        padding: 15px 25px;
    }

    .form-control {
        border: 2px solid #FFE4F0;
        border-radius: 8px;
        padding: 10px 15px;
    }

    .form-control:focus {
        border-color: #FF1493;
        box-shadow: none;
        outline: none;
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
    }

    .btn-danger {
        background: #dc3545;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .request-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .student-meta {
            flex-direction: column;
            gap: 5px;
        }

        .course-meta {
            flex-direction: column;
            gap: 5px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-approve, .btn-reject {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    function openRejectModal(requestId) {
        const modal = new bootstrap.Modal(document.getElementById('rejectModal' + requestId));
        modal.show();
    }
</script>
@endsection