@extends('layouts.teacher')

@section('title', 'My Courses - Teacher Portal')

@section('content')
<!-- Top Header -->
<div class="top-header">
    <div class="page-title">
        <h2>My Courses</h2>
        <p class="date-display">{{ now()->format('l, F j, Y') }}</p>
    </div>
</div>

<!-- Header Actions -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <p style="color: #666; margin: 0;">Manage and monitor your courses</p>
    <a href="{{ route('teacher.courses.create') }}" style="background: linear-gradient(135deg, #FF69B4, #FF1493); color: white; padding: 10px 20px; border-radius: 50px; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600;">
        <i class="fas fa-plus-circle"></i> Create New Course
    </a>
</div>

<!-- Success Message -->
@if(session('success'))
    <div style="background: #E8F5E9; border: 1px solid #A5D6A7; color: #2E7D32; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<!-- Error Message -->
@if(session('error'))
    <div style="background: #FFE4E9; border: 1px solid #FFB6C1; color: #FF1493; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
@endif

<!-- Courses List -->
@if($courses->count() > 0)
    <div class="courses-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 25px;">
        @foreach($courses as $course)
            <div class="course-card" style="background: white; border: 1px solid #FFE4F0; border-radius: 16px; overflow: hidden; transition: all 0.3s;">
                <!-- Course Header -->
                <div style="background: linear-gradient(135deg, #FFF0F7, #FFE4F0); padding: 20px; border-bottom: 2px solid #FF1493;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h3 style="margin: 0; font-size: 18px; color: #333; font-weight: 600;">{{ $course->course_name }}</h3>
                        <span style="background: #FF1493; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{ $course->course_code }}</span>
                    </div>
                    <div style="display: flex; gap: 20px; color: #666; font-size: 13px;">
                        <span><i class="fas fa-users" style="color: #FF1493; width: 16px;"></i> {{ $course->students_count }} enrolled</span>
                        <span><i class="fas fa-chair" style="color: #FF1493; width: 16px;"></i> {{ $course->capacity - $course->students_count }} slots</span>
                    </div>
                </div>

                <!-- Course Body -->
                <div style="padding: 20px;">
                    <p style="color: #666; margin-bottom: 15px; line-height: 1.6;">
                        {{ $course->description ?? 'No description available for this course.' }}
                    </p>

                    <!-- Capacity Progress Bar -->
                    @php
                        $percentage = ($course->students_count / $course->capacity) * 100;
                        $status = $percentage >= 100 ? 'Full' : ($percentage >= 75 ? 'Almost Full' : 'Available');
                        $statusColor = $percentage >= 100 ? '#dc3545' : ($percentage >= 75 ? '#ffc107' : '#28a745');
                    @endphp
                    <div style="margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span style="font-size: 12px; color: #666;">Capacity</span>
                            <span style="font-size: 12px; color: {{ $statusColor }}; font-weight: 600;">{{ $status }}</span>
                        </div>
                        <div style="width: 100%; height: 8px; background: #FFE4F0; border-radius: 4px; overflow: hidden;">
                            <div style="width: {{ min($percentage, 100) }}%; height: 100%; background: linear-gradient(90deg, #FF69B4, #FF1493); border-radius: 4px;"></div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 10px; margin-top: 15px;">
                        <a href="{{ route('teacher.courses.show', $course) }}" 
                           style="flex: 1; text-align: center; background: linear-gradient(135deg, #FF69B4, #FF1493); color: white; padding: 12px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('teacher.courses.edit', $course) }}" 
                           style="flex: 1; text-align: center; background: white; border: 1px solid #FFE4F0; color: #FF1493; padding: 12px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('teacher.courses.destroy', $course) }}" method="POST" style="flex: 0.5;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="width: 100%; background: white; border: 1px solid #dc3545; color: #dc3545; padding: 12px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination if needed -->
    @if(method_exists($courses, 'links'))
        <div style="margin-top: 30px;">
            {{ $courses->links() }}
        </div>
    @endif
@else
    <!-- Empty State -->
    <div style="text-align: center; padding: 80px 20px; background: white; border: 2px dashed #FFE4F0; border-radius: 20px;">
        <i class="fas fa-book-open" style="font-size: 80px; color: #FFE4F0; margin-bottom: 25px;"></i>
        <h3 style="color: #333; font-size: 24px; margin-bottom: 15px;">No Courses Yet</h3>
        <p style="color: #999; margin-bottom: 25px; max-width: 500px; margin-left: auto; margin-right: auto;">
            Get started by creating your first course. You can add course details, set capacity, and manage enrollments.
        </p>
        <a href="{{ route('teacher.courses.create') }}" style="display: inline-block; background: linear-gradient(135deg, #FF69B4, #FF1493); color: white; padding: 15px 40px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 16px;">
            <i class="fas fa-plus-circle me-2"></i>Create Your First Course
        </a>
    </div>
@endif

<style>
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .courses-grid {
            grid-template-columns: 1fr !important;
        }
        
        [style*="display: flex; justify-content: space-between;"] {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start !important;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-buttons a,
        .action-buttons form {
            width: 100%;
        }
    }
</style>
@endsection