<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Student;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminAnalytics();
        } elseif ($user->isTeacher()) {
            return $this->teacherAnalytics($user);
        } else {
            return $this->studentAnalytics($user);
        }
    }

    private function adminAnalytics()
    {
        $gradeDistribution = Mark::select('grade', DB::raw('count(*) as count'))
            ->whereNotNull('grade')
            ->groupBy('grade')
            ->get();
        
        $stats = Mark::selectRaw("
            COUNT(*) as total,
            SUM(CASE 
                WHEN (final_marks / total_marks) * 100 >= 50 THEN 1 
                ELSE 0 
            END) as passed
        ")->first();

        $passRate = ($stats->passed / $stats->total) * 100;
 

        $courseEnrollment = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(10)
            ->get();

        $averageMarks = Mark::select('course_id')
            ->selectRaw('AVG(total_marks) as avg_marks')
            ->with('course')
            ->groupBy('course_id')
            ->get();
        
        $topStudents = Mark::select(
            'marks.*',
            'courses.course_code',
            'courses.course_name as course_name'
        )
        ->join('enrollments', 'marks.student_id', '=', 'enrollments.student_id')
        ->join('courses', 'enrollments.course_id', '=', 'courses.id')
        ->orderBy('marks.student_id')
        ->orderBy('marks.final_marks', 'desc')
        ->take(5)
        ->get();
        
        
        $studentIds = $topStudents->pluck('student_id');

        $students = Student::whereIn('id', $studentIds)
            ->pluck('cgpa', 'id');

        $topStudents->map(function ($item) use ($students) {
            $item->cgpa = $students[$item->student_id] ?? null;
            return $item;
        });

        return view('analytics.admin', compact('gradeDistribution', 'courseEnrollment', 'averageMarks', 'passRate', 'topStudents'));
    }

    private function teacherAnalytics($user)
    {
        $courses = $user->courses()->get();
        $courseIds = $courses->pluck('id');

        $gradeDistribution = Mark::whereIn('course_id', $courseIds)
            ->select('grade', DB::raw('count(*) as count'))
            ->whereNotNull('grade')
            ->groupBy('grade')
            ->get();

        $coursePerformance = Mark::whereIn('course_id', $courseIds)
            ->select('course_id')
            ->selectRaw('AVG(total_marks) as avg_marks')
            ->with('course')
            ->groupBy('course_id')
            ->get();

        $courses = Mark::selectRaw("
            courses.id as course_id,
            courses.course_name as course_name,
            COUNT(*) as total,

            SUM(
                CASE 
                    WHEN (
                        (
                            COALESCE(assignment_marks, 0) + 
                            COALESCE(mid_term_marks, 0) + 
                            COALESCE(final_marks, 0)
                        ) /
                        NULLIF(
                            (CASE WHEN assignment_marks IS NOT NULL THEN 1 ELSE 0 END +
                            CASE WHEN mid_term_marks IS NOT NULL THEN 1 ELSE 0 END +
                            CASE WHEN final_marks IS NOT NULL THEN 1 ELSE 0 END),
                            0
                        )
                    ) >= 50 
                    THEN 1 
                    ELSE 0 
                END
            ) as passed
        ")
        ->join('courses', 'marks.course_id', '=', 'courses.id')
        ->where('courses.teacher_id', $user->id)
        ->groupBy('courses.id', 'courses.course_name')
        ->get()
        ->map(function ($item) {
            $item->pass_rate = $item->total > 0
                ? round(($item->passed / $item->total) * 100, 2)
                : 0;
            return $item;
        })
        ->sortByDesc('pass_rate')
        ->take(3);

        $low_scoring_students = Mark::orderBy('total_marks', 'asc')
            ->take(3)
            ->get();

        $high_scoring_students = Mark::orderBy('total_marks', 'desc')
            ->take(3)
            ->get();
        return view('analytics.teacher', compact('gradeDistribution', 'coursePerformance', 'courses', 'low_scoring_students', 'high_scoring_students'));
    }

    private function studentAnalytics($user)
    {
        $student = $user->student;
        $marks = Mark::where('student_id', $student->id)
            ->with('course')
            ->get();

        $coursePerformance = $marks->map(function ($mark) {
            return [
                'course' => $mark->course->course_name,
                'marks' => $mark->total_marks,
                'grade' => $mark->grade,
            ];
        });

        $highestMarks = Mark::with('course')
            ->orderByDesc('total_marks')
            ->first();

        $studentId = $student->id;

        
        $courses = DB::table('courses')
            ->join('marks', 'courses.id', '=', 'marks.course_id')
            ->where('marks.student_id', $student->id)
            ->select('courses.id', 'courses.course_name')
            ->distinct()
            ->get();

        $selectedCourseId = request('course_id') ?? $courses->first()->id ?? null;

        $topperStudent = DB::table('marks')
            ->where('course_id', $selectedCourseId)
            ->whereRaw('total_marks = (
                SELECT MAX(total_marks)
                FROM marks
                WHERE course_id = ?
            )', [$selectedCourseId])
            ->select(
                'student_id as topper_student_id',
                'total_marks as highest_marks'
            )
            ->first();
        
        $labels = $marks->map(fn($m) => $m->course->course_name);
        $assignment = $marks->pluck('assignment_marks');
        $midterm = $marks->pluck('mid_term_marks');
        $final = $marks->pluck('final_marks');
        
        $averageMarks = $marks->avg('total_marks');
        return view('analytics.student', compact(
            'coursePerformance',
            'averageMarks',
            'marks',
            'highestMarks',
            'topperStudent',
            'courses',
            'selectedCourseId',
            'labels',
            'assignment',
            'midterm',
            'final'));
    }
}
