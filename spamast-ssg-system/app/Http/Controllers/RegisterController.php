<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    // Show registration form
    public function index()
    {
        return view('register');
    }

    // Register a new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'     => 'required|string|max:50|unique:students,student_id',
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|max:255|unique:students,email|unique:users,email',
            'password'       => 'required|string|min:8|confirmed',
            'course'         => 'nullable|string|max:100',
            'year_level'     => 'nullable|string|max:50',
            'contact_number' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated) {

            // Always assign the Student role for public registration
            $studentRole = Role::where('name', 'student')->firstOrFail();

            // Save student information
            Student::create([
                'student_id'     => $validated['student_id'],
                'name'           => $validated['name'],
                'email'          => $validated['email'],
                'password'       => $validated['password'],
                'course'         => $validated['course'] ?? null,
                'year_level'     => $validated['year_level'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
            ]);

            // Create student login account
            User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => $validated['password'],
                'role'     => 'student',
                'role_id'  => $studentRole->id,
            ]);
        });

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please login.');
    }
}
