@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="fw-bold mb-2">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>Admin Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}. Here is your academic system overview.</p>
        </div>
        <a href="{{ route('analytics') }}" class="btn btn-primary">
            <i class="bi bi-bar-chart-line me-1"></i> View Analytics
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Students</p>
                        <h3 class="fw-bold mb-1">{{ $totalStudents }}</h3>
                        <small class="text-muted">Registered in the system</small>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Courses</p>
                        <h3 class="fw-bold mb-1">{{ $totalCourses }}</h3>
                        <small class="text-muted">Academic courses available</small>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-book-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Teachers</p>
                        <h3 class="fw-bold mb-1">{{ $totalTeachers }}</h3>
                        <small class="text-muted">Teaching staff records</small>
                    </div>
                    <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-person-chalkboard fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Enrollments</p>
                        <h3 class="fw-bold mb-1">{{ $totalEnrollments }}</h3>
                        <small class="text-muted">Active academic enrollments</small>
                    </div>
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <div>
                    <h5 class="mb-1 fw-semibold">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Recent Students
                    </h5>
                    <small class="text-muted">Latest student profiles added to the system</small>
                </div>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Year</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                            <tr>
                                <td class="fw-semibold">{{ $student->user->name }}</td>
                                <td>{{ $student->user->email }}</td>
                                <td>
                                    <span class="badge bg-info-subtle text-info border rounded-pill px-3 py-2">
                                        {{ $student->enrollment_year }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No students yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <div>
                    <h5 class="mb-1 fw-semibold">
                        <i class="bi bi-journal-bookmark-fill me-2 text-success"></i>Recent Courses
                    </h5>
                    <small class="text-muted">Most recently created course records</small>
                </div>
                <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Teacher</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCourses as $course)
                            <tr>
                                <td class="fw-semibold">{{ $course->course_code }}</td>
                                <td>{{ Str::limit($course->course_name, 26) }}</td>
                                <td>{{ $course->teacher->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No courses yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-1 fw-semibold">
            <i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Actions
        </h5>
        <small class="text-muted">Jump directly to common admin tasks</small>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('students.create') }}" class="btn btn-outline-primary w-100 py-3">
                    <i class="bi bi-person-plus me-2"></i>Add Student
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('teachers.create') }}" class="btn btn-outline-warning w-100 py-3">
                    <i class="bi bi-person-workspace me-2"></i>Add Teacher
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('courses.create') }}" class="btn btn-outline-success w-100 py-3">
                    <i class="bi bi-plus-circle me-2"></i>Add Course
                </a>
            </div>

            <div class="col-md-6 col-xl-3">
                <a href="{{ route('marks.index') }}" class="btn btn-outline-info w-100 py-3">
                    <i class="bi bi-file-earmark-check me-2"></i>Manage Marks
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
