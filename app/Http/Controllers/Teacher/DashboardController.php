<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\EnrollmentRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:teacher');
    }

    public function index()
    {
        // Check if teacher is authenticated
        if (!Auth::guard('teacher')->check()) {
            return redirect()->route('teacher.login');
        }

        $teacher = Auth::guard('teacher')->user();
        
        // Get teacher's courses with student counts
        $courses = Course::where('teacher_id', $teacher->id)
                        ->withCount('students')
                        ->latest()
                        ->get();
        
        // Total students across all courses
        $totalStudents = $courses->sum('students_count');
        
        // Pending enrollment requests for teacher's courses
        $pendingRequests = EnrollmentRequest::whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->where('status', 'pending')
            ->count();
        
        // Recent enrollment requests
        $recentRequests = EnrollmentRequest::with(['student', 'course'])
            ->whereHas('course', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('teacher.dashboard', compact(
            'teacher',
            'courses',
            'totalStudents',
            'pendingRequests',
            'recentRequests'
        ));
    }
}