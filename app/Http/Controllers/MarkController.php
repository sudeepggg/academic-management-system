<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->isAdmin()) {
            $marks = Mark::with('student.user', 'course')->paginate(20);
        } elseif ($user->isTeacher()) {
            $courseIds = $user->courses()->pluck('id');

            $marks = Mark::with('student.user', 'course')
                ->whereIn('course_id', $courseIds)
                ->paginate(20);
        } elseif ($user->isStudent()) {
            $student = $user->student;

            if (!$student) {
                return redirect('/dashboard')->with('error', 'Student profile not found.');
            }

            $marks = Mark::with('student.user', 'course')
                ->where('student_id', $student->id)
                ->paginate(20);
        } else {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        return view('marks.index', compact('marks'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isTeacher() && !$user->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $students = Student::with('user')->get();

        if ($user->isAdmin()) {
            $courses = Course::with('teacher')->get();
        } else {
            $courses = $user->courses()->with('teacher')->get();
        }

        return view('marks.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isTeacher() && !$user->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'assignment_marks' => 'nullable|numeric|min:0|max:100',
            'mid_term_marks' => 'nullable|numeric|min:0|max:100',
            'final_marks' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($user->isTeacher()) {
            $isAssignedCourse = $user->courses()
                ->where('courses.id', $validated['course_id'])
                ->exists();

            if (!$isAssignedCourse) {
                return redirect()->route('marks.index')->with('error', 'You can only manage marks for your assigned courses.');
            }
        }

        $existing = Mark::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->first();

        if ($existing) {
            $existing->update($validated);
            return redirect()->route('marks.index')->with('success', 'Existing marks updated successfully!');
        }

        Mark::create($validated);

        return redirect()->route('marks.index')->with('success', 'Marks recorded successfully!');
    }

    public function edit(Mark $mark)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isTeacher() && !$user->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        if ($user->isTeacher()) {
            $isAssignedCourse = $user->courses()
                ->where('courses.id', $mark->course_id)
                ->exists();

            if (!$isAssignedCourse) {
                return redirect()->route('marks.index')->with('error', 'You can only edit marks for your assigned courses.');
            }
        }

        $mark->load('student.user', 'course.teacher');

        if ($user->isAdmin()) {
            $students = Student::with('user')->get();
            $courses = Course::with('teacher')->get();
        } else {
            $students = Student::with('user')->get();
            $courses = $user->courses()->with('teacher')->get();
        }

        return view('marks.edit', compact('mark', 'students', 'courses'));
    }

    public function update(Request $request, Mark $mark)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isTeacher() && !$user->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        if ($user->isTeacher()) {
            $isAssignedCourse = $user->courses()
                ->where('courses.id', $mark->course_id)
                ->exists();

            if (!$isAssignedCourse) {
                return redirect()->route('marks.index')->with('error', 'You can only update marks for your assigned courses.');
            }
        }

        $validated = $request->validate([
            'assignment_marks' => 'nullable|numeric|min:0|max:100',
            'mid_term_marks' => 'nullable|numeric|min:0|max:100',
            'final_marks' => 'nullable|numeric|min:0|max:100',
        ]);

        $mark->update($validated);

        return redirect()->route('marks.index')->with('success', 'Marks updated successfully!');
    }

    public function destroy(Mark $mark)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isTeacher() && !$user->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        if ($user->isTeacher()) {
            $isAssignedCourse = $user->courses()
                ->where('courses.id', $mark->course_id)
                ->exists();

            if (!$isAssignedCourse) {
                return redirect()->route('marks.index')->with('error', 'You can only delete marks for your assigned courses.');
            }
        }

        $mark->delete();

        return redirect()->route('marks.index')->with('success', 'Marks deleted successfully!');
    }
}
