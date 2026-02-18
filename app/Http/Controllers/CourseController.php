<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\EnrollmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:teacher');
    }

    /**
     * Display a listing of the teacher's courses.
     */
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();
        $courses = Course::where('teacher_id', $teacher->id)
                        ->withCount('students')
                        ->latest()
                        ->get();
        
        return view('teacher.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('teacher.courses.create');
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request)
    {
        $teacher = Auth::guard('teacher')->user();

        $request->validate([
            'program_type' => 'required|string|in:nursing,midwifery,business_admin,elementary_ed,secondary_ed,technology_livelihood',
            'specialization' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:4',
            'semester' => 'required|in:1st,2nd,summer',
            'course_code' => 'required|unique:courses|max:20',
            'course_name' => 'required|max:255',
            'capacity' => 'required|integer|min:1|max:100',
            'description' => 'nullable|string',
        ]);

        Course::create([
            'program_type' => $request->program_type,
            'specialization' => $request->specialization,
            'year_level' => $request->year_level,
            'semester' => $request->semester,
            'course_code' => $request->course_code,
            'course_name' => $request->course_name,
            'capacity' => $request->capacity,
            'description' => $request->description,
            'teacher_id' => $teacher->id,
            'status' => 'active',
        ]);

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Course created successfully!');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access.');
        }

        // Load students with their enrollment pivot data
        $course->load(['students' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        
        $pendingRequests = $course->enrollmentRequests()->where('status', 'pending')->get();
        $enrolledCount = $course->students->count();
        $availableSlots = $course->capacity - $enrolledCount;

        return view('teacher.courses.show', compact('course', 'pendingRequests', 'enrolledCount', 'availableSlots'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access.');
        }

        return view('teacher.courses.edit', compact('course'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, Course $course)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access.');
        }

        $currentEnrollments = $course->students()->count();

        $request->validate([
            'program_type' => 'required|string|in:nursing,midwifery,business_admin,elementary_ed,secondary_ed,technology_livelihood',
            'specialization' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:4',
            'semester' => 'required|in:1st,2nd,summer',
            'course_code' => 'required|max:20|unique:courses,course_code,' . $course->id,
            'course_name' => 'required|max:255',
            'capacity' => 'required|integer|min:' . max(1, $currentEnrollments) . '|max:100',
            'description' => 'nullable|string',
        ]);

        $course->update([
            'program_type' => $request->program_type,
            'specialization' => $request->specialization,
            'year_level' => $request->year_level,
            'semester' => $request->semester,
            'course_code' => $request->course_code,
            'course_name' => $request->course_name,
            'capacity' => $request->capacity,
            'description' => $request->description,
        ]);

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized access.');
        }

        if ($course->students()->count() > 0) {
            return back()->with('error', 'Cannot delete course with enrolled students. Remove all students first.');
        }

        $course->delete();

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Remove a single student from the course
     */
    public function removeStudent(Course $course, Student $student)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($course->teacher_id !== $teacher->id) {
            return back()->with('error', 'Unauthorized access.');
        }
        
        if (!$course->students()->where('student_id', $student->id)->exists()) {
            return back()->with('error', 'Student is not enrolled in this course.');
        }
        
        $course->students()->detach($student->id);
        
        EnrollmentRequest::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->update([
                'status' => 'rejected', 
                'notes' => 'Removed by teacher',
                'approved_at' => now()
            ]);
        
        return back()->with('success', "Student {$student->first_name} {$student->last_name} removed from course successfully.");
    }

    /**
     * Remove multiple students from the course (Bulk operation)
     */
    public function removeMultipleStudents(Request $request, Course $course)
    {
        $teacher = Auth::guard('teacher')->user();
        
        if ($course->teacher_id !== $teacher->id) {
            return back()->with('error', 'Unauthorized access.');
        }
        
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id'
        ]);
        
        $count = count($request->student_ids);
        
        $course->students()->detach($request->student_ids);
        
        EnrollmentRequest::where('course_id', $course->id)
            ->whereIn('student_id', $request->student_ids)
            ->where('status', 'approved')
            ->update([
                'status' => 'rejected', 
                'notes' => 'Removed by teacher (bulk)',
                'approved_at' => now()
            ]);
        
        return back()->with('success', "$count students removed from course successfully.");
    }
}