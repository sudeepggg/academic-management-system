<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->isTeacher()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        if (auth()->user()->isAdmin()) {
            $courses = Course::with('teacher', 'enrollments')->paginate(15);
        } else {
            $courses = Course::where('teacher_id', auth()->id())
                ->with('teacher', 'enrollments')
                ->paginate(15);
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $teachers = User::whereHas('role', function ($q) {
            $q->where('name', 'Teacher');
        })->get();

        return view('courses.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:255|unique:courses,course_code',
            'credit_hours' => 'required|integer|min:1|max:6',
            'teacher_id' => 'required|exists:users,id',
            'description' => 'nullable|string|max:1000',
            'semester' => 'required|in:Semester 1,Semester 2,Semester 3,Semester 4,Semester 5,Semester 6,Semester 7,Semester 8',
        ]);

        Course::create([
            'course_name' => trim($validated['course_name']),
            'course_code' => strtoupper(trim($validated['course_code'])),
            'credit_hours' => $validated['credit_hours'],
            'teacher_id' => $validated['teacher_id'],
            'description' => $validated['description'] ?? null,
            'semester' => $validated['semester'],
        ]);

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $course->load('teacher', 'students.user', 'enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $teachers = User::whereHas('role', function ($q) {
            $q->where('name', 'Teacher');
        })->get();

        return view('courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, Course $course)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:255|unique:courses,course_code,' . $course->id,
            'credit_hours' => 'required|integer|min:1|max:6',
            'teacher_id' => 'required|exists:users,id',
            'description' => 'nullable|string|max:1000',
            'semester' => 'required|in:Semester 1,Semester 2,Semester 3,Semester 4,Semester 5,Semester 6,Semester 7,Semester 8',
        ]);

        $course->update([
            'course_name' => trim($validated['course_name']),
            'course_code' => strtoupper(trim($validated['course_code'])),
            'credit_hours' => $validated['credit_hours'],
            'teacher_id' => $validated['teacher_id'],
            'description' => $validated['description'] ?? null,
            'semester' => $validated['semester'],
        ]);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}
