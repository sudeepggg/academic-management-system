<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $teacherRole = Role::where('name', 'teacher')->first();

        if (!$teacherRole) {
            return redirect('/dashboard')->with('error', 'Teacher role not found in roles table.');
        }

        $teachers = User::withCount('courses')
            ->where('role_id', $teacherRole->id)
            ->latest()
            ->paginate(10);

        return view('teachers.index', compact('teachers'));

    }

    public function create()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        return view('teachers.create');
    }

    public function store(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $teacherRole = Role::where('name', 'teacher')->first();

        if (!$teacherRole) {
            return redirect()->route('teachers.index')->with('error', 'Teacher role not found in roles table.');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'role_id' => $teacherRole->id,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully.');
    }

    public function show(User $teacher)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $teacher->load('courses');

        return view('teachers.show', compact('teacher'));
    }

    public function edit(User $teacher)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->id,
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(User $teacher)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        if ($teacher->courses()->count() > 0) {
            return redirect()->route('teachers.index')->with('error', 'Cannot delete teacher with assigned courses.');
        }

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
}
