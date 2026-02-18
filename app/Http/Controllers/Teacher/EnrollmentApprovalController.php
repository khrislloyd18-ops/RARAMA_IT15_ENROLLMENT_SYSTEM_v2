<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\EnrollmentRequest;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnrollmentApprovalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:teacher');
    }

    public function pendingRequests()
    {
        $teacher = Auth::guard('teacher')->user();
        
        $pendingRequests = EnrollmentRequest::with(['student', 'course'])
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('teacher.pending-requests', compact('pendingRequests'));
    }

    public function approveRequest(EnrollmentRequest $enrollmentRequest)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($enrollmentRequest->course->teacher_id !== $teacher->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        if ($enrollmentRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $course = $enrollmentRequest->course;
        if ($course->students()->count() >= $course->capacity) {
            $enrollmentRequest->update([
                'status' => 'rejected',
                'notes' => 'Course is full',
                'processed_by' => $teacher->id,
                'approved_at' => now(),
            ]);
            
            return back()->with('error', 'Course is full. Request rejected.');
        }

        DB::transaction(function () use ($enrollmentRequest, $teacher) {
            Enrollment::create([
                'student_id' => $enrollmentRequest->student_id,
                'course_id' => $enrollmentRequest->course_id,
            ]);

            $enrollmentRequest->update([
                'status' => 'approved',
                'processed_by' => $teacher->id,
                'approved_at' => now(),
            ]);
        });

        return back()->with('success', 'Enrollment request approved.');
    }

    public function rejectRequest(Request $request, EnrollmentRequest $enrollmentRequest)
    {
        $request->validate([
            'notes' => 'nullable|string|max:255',
        ]);

        $teacher = Auth::guard('teacher')->user();
        
        if ($enrollmentRequest->course->teacher_id !== $teacher->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        if ($enrollmentRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $enrollmentRequest->update([
            'status' => 'rejected',
            'notes' => $request->notes ?? 'Request rejected',
            'processed_by' => $teacher->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Enrollment request rejected.');
    }

    public function processedRequests()
    {
        $teacher = Auth::guard('teacher')->user();
        
        $processedRequests = EnrollmentRequest::with(['student', 'course'])
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->whereIn('status', ['approved', 'rejected'])
            ->latest('approved_at')
            ->get();

        return view('teacher.processed-requests', compact('processedRequests'));
    }
}