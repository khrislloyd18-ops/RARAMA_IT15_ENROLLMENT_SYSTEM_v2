<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of all enrollments
     */
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course'])->latest()->get();
        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new enrollment
     */
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.create', compact('students', 'courses'));
    }

    /**
     * Store a newly created enrollment
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        // Check for duplicate enrollment
        $exists = Enrollment::where('student_id', $request->student_id)
                            ->where('course_id', $request->course_id)
                            ->exists();
        
        if ($exists) {
            return back()->with('error', 'Student is already enrolled in this course.');
        }

        // Check course capacity
        $course = Course::findOrFail($request->course_id);
        $enrolledCount = Enrollment::where('course_id', $request->course_id)->count();
        
        if ($enrolledCount >= $course->capacity) {
            return back()->with('error', 'Course has reached maximum capacity.');
        }

        // Create enrollment
        Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id
        ]);

        return redirect()->route('enrollments.index')
                         ->with('success', 'Student enrolled successfully.');
    }

    /**
     * Remove the specified enrollment
     */
    public function destroy(Student $student, Course $course)
    {
        $enrollment = Enrollment::where('student_id', $student->id)
                                 ->where('course_id', $course->id)
                                 ->first();
        
        if ($enrollment) {
            $enrollment->delete();
            return back()->with('success', 'Enrollment removed successfully.');
        }

        return back()->with('error', 'Enrollment not found.');
    }
}