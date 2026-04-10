<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isTeacher()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $students = Student::with('user')->orderBy('id', 'desc')->get();

        if ($user->isAdmin()) {
            $courses = Course::with('teacher')->orderBy('course_code')->get();
        } else {
            $courses = $user->courses()->with('teacher')->orderBy('course_code')->get();
        }

        return view('enrollment.create', compact('students', 'courses'));
    }

    public function enroll(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isTeacher()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        if ($user->isTeacher()) {
            $isAssignedCourse = $user->courses()
                ->where('courses.id', $validated['course_id'])
                ->exists();

            if (!$isAssignedCourse) {
                return redirect()->route('dashboard')
                    ->with('error', 'You can only enroll students in your assigned courses.');
            }
        }

        $existing = Enrollment::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->first();

        if ($existing) {
            if ($existing->status === 'dropped') {
                $existing->update(['status' => 'active']);
                return back()->with('success', 'Student re-enrolled successfully!');
            }

            return back()->with('error', 'Student already enrolled in this course!');
        }

        Enrollment::create([
            'student_id' => $validated['student_id'],
            'course_id' => $validated['course_id'],
            'status' => 'active',
        ]);

        return back()->with('success', 'Student enrolled successfully!');
    }

    public function drop(Enrollment $enrollment)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isTeacher()) {
            return redirect('/dashboard')->with('error', 'Unauthorized');
        }

        if ($user->isTeacher()) {
            $isAssignedCourse = $user->courses()
                ->where('courses.id', $enrollment->course_id)
                ->exists();

            if (!$isAssignedCourse) {
                return redirect()->route('dashboard')
                    ->with('error', 'You can only drop enrollments from your assigned courses.');
            }
        }

        $enrollment->update(['status' => 'dropped']);

        return back()->with('success', 'Enrollment dropped successfully!');
    }
}
