<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $programs = Student::getAvailablePrograms();
        return view('auth.register', compact('programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users', 'unique:students'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'program_type' => ['required', 'string', 'in:nursing,midwifery,business_admin,elementary_ed,secondary_ed,technology_livelihood'],
        ]);

        try {
            // Create User
            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Create Student with program and default year level 1
            $student = Student::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'program_type' => $request->program_type,
                'year_level' => 1, // Default to 1st year
            ]);

            event(new Registered($user));
            
            // Log the student in using the student guard
            Auth::guard('student')->login($student);

            return redirect()->route('student.dashboard')->with('success', 
                'Registration successful! Your student number is: ' . $student->student_number
            );

        } catch (\Exception $e) {
            // If something goes wrong, delete the user if it was created
            if (isset($user)) {
                $user->delete();
            }
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'Registration failed: ' . $e->getMessage()]);
        }
    }
}