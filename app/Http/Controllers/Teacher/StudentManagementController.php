<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:teacher');
    }

    /**
     * Display list of students by program
     */
    public function index(Request $request)
    {
        $teacher = Auth::guard('teacher')->user();
        
        $query = Student::query();
        
        // Filter by program if specified
        if ($request->has('program') && $request->program != '') {
            $query->where('program_type', $request->program);
        }
        
        $students = $query->orderBy('program_type')
                         ->orderBy('year_level')
                         ->orderBy('last_name')
                         ->get();
        
        $programs = Student::getAvailablePrograms();
        
        return view('teacher.students.index', compact('students', 'programs'));
    }

    /**
     * Show form to edit student year level
     */
    public function editYearLevel(Student $student)
    {
        return view('teacher.students.edit-year', compact('student'));
    }

    /**
     * Update student year level
     */
    public function updateYearLevel(Request $request, Student $student)
    {
        $request->validate([
            'year_level' => 'required|integer|min:1|max:4',
        ]);

        $student->year_level = $request->year_level;
        $student->save();

        return redirect()->route('teacher.students.index')
            ->with('success', "{$student->first_name} {$student->last_name}'s year level updated to Year {$student->year_level}");
    }

    /**
     * Bulk update year level for multiple students
     */
    public function bulkUpdateYearLevel(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'year_level' => 'required|integer|min:1|max:4',
        ]);

        $count = Student::whereIn('id', $request->student_ids)
            ->update(['year_level' => $request->year_level]);

        return back()->with('success', "$count students updated to Year {$request->year_level}");
    }

    /**
     * View students by program
     */
    public function byProgram($program)
    {
        $students = Student::where('program_type', $program)
                          ->orderBy('year_level')
                          ->orderBy('last_name')
                          ->get();
        
        $programs = Student::getAvailablePrograms();
        $programName = $programs[$program] ?? $program;
        
        return view('teacher.students.by-program', compact('students', 'programName', 'program'));
    }
}