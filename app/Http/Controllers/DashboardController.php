<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Mark;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard($user);
        } else {
            return $this->studentDashboard($user);
        }
    }

    private function adminDashboard()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalTeachers = User::whereHas('role', function ($q) {
            $q->where('name', 'Teacher');
        })->count();
        $totalEnrollments = Enrollment::count();

        $recentStudents = Student::with('user')->latest()->take(5)->get();
        $recentCourses = Course::latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalStudents',
            'totalCourses',
            'totalTeachers',
            'totalEnrollments',
            'recentStudents',
            'recentCourses'
        ));
    }

    private function teacherDashboard($user)
    {
        $courses = $user->courses()->with('enrollments')->get();
        $courseIds = $courses->pluck('id');

        $totalStudents = Enrollment::whereIn('course_id', $courseIds)->count();

        $averageGrade = Mark::whereIn('course_id', $courseIds)
            ->avg('total_marks');

        $gradeDistribution = Mark::whereIn('course_id', $courseIds)
            ->selectRaw('grade, COUNT(*) as count')
            ->groupBy('grade')
            ->get();

        return view('dashboard.teacher', compact(
            'courses',
            'totalStudents',
            'averageGrade',
            'gradeDistribution'
        ));
    }

    private function studentDashboard($user)
    {
        $student = $user->student;

        if (!$student) {
            return redirect('/dashboard')->with('error', 'Student profile not found.');
        }

        $enrollments = $student->enrollments()->with('course')->get();

        $marks = Mark::where('student_id', $student->id)
            ->with('course')
            ->get();

        $gradeMap = [
            'A+' => 4.0,
            'A'  => 3.7,
            'B'  => 3.0,
            'C'  => 2.0,
            'D'  => 1.0,
            'F'  => 0.0,
        ];

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($marks as $mark) {
            if (isset($gradeMap[$mark->grade])) {
                $credits = $mark->course->credit_hours ?? 1;

                $totalPoints += $gradeMap[$mark->grade] * $credits;
                $totalCredits += $credits;
            }
        }

        $cgpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;

        return view('dashboard.student', compact(
            'enrollments',
            'marks',
            'cgpa'
        ));
    }
}
