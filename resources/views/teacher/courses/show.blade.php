@extends('layouts.app')

@section('title', 'Course Details - ACFI')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Left Column - Course Info -->
        <div class="col-md-8">
            <!-- Course Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, #FF69B4, #FF1493); color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-book me-2"></i>{{ $course->course_name }}</h4>
                        <span class="badge bg-light text-dark p-2">{{ $enrolledCount }}/{{ $course->capacity }} Enrolled</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Course Code:</strong>
                            <p class="text-muted">{{ $course->course_code }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Capacity:</strong>
                            <p class="text-muted">{{ $course->capacity }} students</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Available Slots:</strong>
                            <p class="text-muted">{{ $availableSlots }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p class="text-muted">{{ $course->description ?? 'No description provided.' }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Status:</strong>
                        @if($enrolledCount >= $course->capacity)
                            <span class="badge bg-danger">Full</span>
                        @else
                            <span class="badge bg-success">{{ $availableSlots }} slots available</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Enrolled Students List with Remove Buttons -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Enrolled Students</h5>
                        @if($course->students->count() > 0)
                            <span class="badge bg-light text-dark">{{ $course->students->count() }} Students</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($course->students->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student #</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Enrolled Date</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($course->students as $student)
                                    <tr>
                                        <td>
                                            <span class="badge" style="background: #FF1493; color: white; padding: 5px 10px;">
                                                {{ $student->student_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle fa-2x me-2" style="color: #FF69B4;"></i>
                                                <div>
                                                    <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $student->email }}</td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1" style="color: #FF1493;"></i>
                                            {{ $student->pivot->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="text-center">
                                            <!-- REMOVE STUDENT BUTTON -->
                                            <form action="{{ route('teacher.courses.remove-student', [$course->id, $student->id]) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('⚠️ Are you sure you want to remove {{ $student->first_name }} {{ $student->last_name }} from this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-user-minus"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Display enrollment statistics -->
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>{{ $course->students->count() }}</strong> student(s) enrolled out of <strong>{{ $course->capacity }}</strong> capacity.
                            <strong>{{ $availableSlots }}</strong> slot(s) available.
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-user-graduate fa-4x mb-3" style="color: #FFE4F0;"></i>
                            <h5>No Enrolled Students</h5>
                            <p class="text-muted">No students are currently enrolled in this course.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Pending Requests & Actions -->
        <div class="col-md-4">
            <!-- Pending Requests Card -->
            @if($pendingRequests->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Pending Requests ({{ $pendingRequests->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($pendingRequests as $request)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $request->student->first_name }} {{ $request->student->last_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $request->student->student_number }}</small>
                                    </div>
                                    <small class="text-muted">{{ $request->created_at->format('M d') }}</small>
                                </div>
                                <div class="mt-2">
                                    <form action="{{ route('teacher.enrollment.approve', $request) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $request->id }}">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </div>
                            </div>

                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Reject Request</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('teacher.enrollment.reject', $request) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p>Reject enrollment for <strong>{{ $request->student->first_name }} {{ $request->student->last_name }}</strong>?</p>
                                                <div class="mb-3">
                                                    <label for="notes" class="form-label">Reason (Optional):</label>
                                                    <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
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
                </div>
            </div>
            @endif

            <!-- Actions Card -->
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Course Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('teacher.courses.edit', $course) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Course
                        </a>
                        <a href="{{ route('teacher.courses.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left me-2"></i>Back to Courses
                        </a>
                        <form action="{{ route('teacher.courses.destroy', $course) }}" method="POST" 
                              onsubmit="return confirm('⚠️ Are you sure you want to delete this course? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" {{ $course->students->count() > 0 ? 'disabled' : '' }}>
                                <i class="fas fa-trash me-2"></i>Delete Course
                            </button>
                        </form>
                        @if($course->students->count() > 0)
                            <small class="text-muted text-center">Cannot delete course with enrolled students. Remove all students first.</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: 2px solid #FFE4F0;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: 2px solid #FFE4F0;
    }
    
    .table th {
        background: #FFF9FC;
        color: #FF1493;
        font-weight: 600;
    }
    
    .btn-danger {
        background: #dc3545;
        border: none;
        transition: all 0.3s;
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }
    
    .list-group-item {
        border-left: none;
        border-right: none;
        border-color: #FFE4F0;
    }
    
    .list-group-item:first-child {
        border-top: none;
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
    
    .badge {
        font-size: 12px;
        padding: 5px 10px;
    }
    
    .modal-content {
        border-radius: 15px;
        border: none;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        color: white;
    }
    
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
</style>
@endsection