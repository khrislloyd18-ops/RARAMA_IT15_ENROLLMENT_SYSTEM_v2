<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class PublicCourseController extends Controller
{
    /**
     * Display a listing of all courses (public view)
     */
    public function index()
    {
        $courses = Course::with('teacher')
                        ->where('status', 'active')
                        ->latest()
                        ->get();
        
        return view('courses.index', compact('courses'));
    }

    /**
     * Display the specified course (public view)
     */
    public function show(Course $course)
    {
        $course->load('teacher', 'students');
        return view('courses.show', compact('course'));
    }
}