<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->isTeacher()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $students = Student::with('user', 'enrollments')->paginate(15);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isTeacher())) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        return view('students.create');
    }

    public function store(Request $request)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isTeacher())) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'registration_number' => 'required|string|max:255|unique:students,registration_number',
            'enrollment_year' => 'required|integer|min:1900|max:2100',
            'department' => 'required|string|max:255',
        ]);

        $studentRole = Role::where('name', 'Student')->first();

        if (!$studentRole) {
            return redirect()->route('students.index')->with('error', 'Student role not found.');
        }

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make('password123'),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role_id' => $studentRole->id,
        ]);

        Student::create([
            'user_id' => $user->id,
            'registration_number' => trim($validated['registration_number']),
            'enrollment_year' => $validated['enrollment_year'],
            'department' => trim($validated['department']),
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    public function show(Student $student)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isTeacher())) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $student->load('user', 'enrollments.course', 'marks.course');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isTeacher())) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isTeacher())) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $student->user_id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'enrollment_year' => 'required|integer|min:1900|max:2100',
            'department' => 'required|string|max:255',
        ]);

        $student->user()->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        $student->update([
            'enrollment_year' => $validated['enrollment_year'],
            'department' => trim($validated['department']),
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isTeacher())) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $student->delete();

        if ($student->user) {
            $student->user()->delete();
        }

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
