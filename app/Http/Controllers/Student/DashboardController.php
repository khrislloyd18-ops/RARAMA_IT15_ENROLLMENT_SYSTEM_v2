<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    public function index()
    {
        $student = Auth::guard('student')->user();
        
        // Get student's enrolled courses
        $enrolledCourses = $student->courses()->with('teacher')->get();
        
        // Get pending enrollment requests
        $pendingRequests = $student->enrollmentRequests()
            ->where('status', 'pending')
            ->count();

        return view('student.dashboard', compact(
            'student',
            'enrolledCourses',
            'pendingRequests'
        ));
    }
}