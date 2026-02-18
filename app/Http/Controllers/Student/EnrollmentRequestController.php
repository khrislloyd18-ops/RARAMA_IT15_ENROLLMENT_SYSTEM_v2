<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\EnrollmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    /**
     * Show available courses for enrollment
     */
    public function availableCourses()
    {
        $student = Auth::guard('student')->user();
        
        // Get active courses with available slots
        $courses = Course::where('status', 'active')
            ->with('teacher')
            ->withCount('students')
            ->get()
            ->filter(function ($course) {
                return $course->students_count < $course->capacity;
            });

        // Get IDs of courses the student has already requested or enrolled
        $requestedCourseIds = EnrollmentRequest::where('student_id', $student->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('course_id')
            ->toArray();

        $enrolledCourseIds = $student->courses()->pluck('course_id')->toArray();
        
        $excludedCourseIds = array_merge($requestedCourseIds, $enrolledCourseIds);

        return view('student.available-courses', compact('courses', 'excludedCourseIds'));
    }

    /**
     * Submit enrollment request
     */
    public function requestEnrollment(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $student = Auth::guard('student')->user();
        $courseId = $request->course_id;

        // Check if already enrolled
        if ($student->courses()->where('course_id', $courseId)->exists()) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        // Check if already has pending request
        $existingRequest = EnrollmentRequest::where('student_id', $student->id)
            ->where('course_id', $courseId)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'You already have a pending request for this course.');
        }

        // Check if course has available slots
        $course = Course::findOrFail($courseId);
        if ($course->students()->count() >= $course->capacity) {
            return back()->with('error', 'This course is already full.');
        }

        // Create enrollment request
        EnrollmentRequest::create([
            'student_id' => $student->id,
            'course_id' => $courseId,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Enrollment request submitted successfully.');
    }

    /**
     * View student's enrollment requests and enrolled courses
     */
    public function myEnrollments()
    {
        $student = Auth::guard('student')->user();
        
        $pendingRequests = EnrollmentRequest::with('course')
            ->where('student_id', $student->id)
            ->where('status', 'pending')
            ->get();

        $approvedRequests = EnrollmentRequest::with('course')
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->get();

        $enrolledCourses = $student->courses()->with('teacher')->get();

        return view('student.my-enrollments', compact('pendingRequests', 'approvedRequests', 'enrolledCourses'));
    }

    /**
     * Cancel a pending enrollment request
     */
    public function cancelRequest(EnrollmentRequest $enrollmentRequest)
    {
        $student = Auth::guard('student')->user();
        
        if ($enrollmentRequest->student_id !== $student->id || $enrollmentRequest->status !== 'pending') {
            return back()->with('error', 'You cannot cancel this request.');
        }

        $enrollmentRequest->delete();

        return back()->with('success', 'Enrollment request cancelled.');
    }
}