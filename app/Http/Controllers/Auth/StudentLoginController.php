<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.student-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find student by email or student number
        $student = Student::where('email', $request->login)
                    ->orWhere('student_number', $request->login)
                    ->first();

        if (!$student) {
            return back()->withErrors([
                'login' => 'No account found with this email or student number.',
            ]);
        }

        // Check password
        if (!Hash::check($request->password, $student->password)) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ]);
        }

        // Log the student in
        Auth::guard('student')->login($student, $request->filled('remember'));

        return redirect()->intended(route('student.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}