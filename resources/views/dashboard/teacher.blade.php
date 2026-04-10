@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="fw-bold mb-2">
                <i class="bi bi-person-chalkboard me-2 text-primary"></i>Teacher Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}. Monitor your courses and student performance from one place.</p>
        </div>
        <a href="{{ route('marks.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Record Marks
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">My Courses</p>
                        <h3 class="fw-bold mb-1">{{ $courses->count() }}</h3>
                        <small class="text-muted">Courses currently assigned</small>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-journal-bookmark-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Students</p>
                        <h3 class="fw-bold mb-1">{{ $totalStudents }}</h3>
                        <small class="text-muted">Across all your assigned courses</small>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Average Marks</p>
                        <h3 class="fw-bold mb-1">{{ round($averageGrade ?? 0, 2) }}</h3>
                        <small class="text-muted">Overall average score trend</small>
                    </div>
                    <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <div>
            <h5 class="mb-1 fw-semibold">My Courses</h5>
            <small class="text-muted">Course overview with enrollment details</small>
        </div>
        <a href="{{ route('marks.index') }}" class="btn btn-sm btn-outline-primary">Manage Marks</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Credit Hours</th>
                    <th>Students Enrolled</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td class="fw-semibold">{{ $course->course_code }}</td>
                        <td>{{ $course->course_name }}</td>
                        <td>
                            <span class="badge bg-info-subtle text-info border rounded-pill px-3 py-2">
                                {{ $course->credit_hours }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success border rounded-pill px-3 py-2">
                                {{ $course->enrollments->count() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No courses assigned</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
