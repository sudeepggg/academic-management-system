@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-5" style="background: linear-gradient(135deg, rgba(102,126,234,0.12) 0%, rgba(118,75,162,0.12) 100%);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill text-bg-light border px-3 py-2 mb-3">
                            Academic Management Platform
                        </span>

                        <h1 class="fw-bold mb-3" style="color:#4f46e5;">
                            Welcome to Academic Management System
                        </h1>

                        <p class="text-muted fs-5 mb-4">
                            Manage students, teachers, courses, marks, and analytics from one professional dashboard.
                        </p>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                            </a>

                            <a href="{{ route('analytics') }}" class="btn btn-outline-primary btn-lg px-4">
                                <i class="bi bi-bar-chart-line me-2"></i>View Analytics
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm h-100 bg-white">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white"
                                         style="width: 64px; height: 64px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <i class="bi bi-mortarboard-fill fs-2"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1 fw-bold">System Overview</h5>
                                        <p class="text-muted mb-0">A centralized academic workflow</p>
                                    </div>
                                </div>

                                <div class="row g-3 text-center">
                                    <div class="col-6">
                                        <div class="p-3 rounded-4" style="background:#f8fafc;">
                                            <div class="fw-bold fs-4 text-primary">3</div>
                                            <small class="text-muted">User Roles</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-4" style="background:#f8fafc;">
                                            <div class="fw-bold fs-4 text-success">4</div>
                                            <small class="text-muted">Core Modules</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-4" style="background:#f8fafc;">
                                            <div class="fw-bold fs-4 text-warning">1</div>
                                            <small class="text-muted">Analytics Hub</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-4" style="background:#f8fafc;">
                                            <div class="fw-bold fs-4 text-info">100%</div>
                                            <small class="text-muted">Integrated Flow</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center mb-3"
                     style="width: 52px; height: 52px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <h5 class="fw-semibold">Student Management</h5>
                <p class="text-muted mb-0">Store and manage student records, enrollment details, and profiles.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center mb-3"
                     style="width: 52px; height: 52px;">
                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                </div>
                <h5 class="fw-semibold">Course Tracking</h5>
                <p class="text-muted mb-0">Create and organize academic courses with teacher assignments.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center mb-3"
                     style="width: 52px; height: 52px;">
                    <i class="bi bi-file-earmark-check-fill fs-4"></i>
                </div>
                <h5 class="fw-semibold">Marks & Grades</h5>
                <p class="text-muted mb-0">Record, update, and monitor student marks with grading support.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center mb-3"
                     style="width: 52px; height: 52px;">
                    <i class="bi bi-bar-chart-line-fill fs-4"></i>
                </div>
                <h5 class="fw-semibold">Analytics</h5>
                <p class="text-muted mb-0">View insights, performance trends, and academic summaries visually.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-1 fw-semibold">
                    <i class="bi bi-stars me-2 text-primary"></i>Why Use This System?
                </h5>
                <small class="text-muted">A centralized solution for academic operations</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 h-100" style="background:#f8fafc;">
                            <h6 class="fw-semibold">Centralized Records</h6>
                            <p class="text-muted mb-0">Keep student, teacher, course, and marks data in one place.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 h-100" style="background:#f8fafc;">
                            <h6 class="fw-semibold">Role-Based Access</h6>
                            <p class="text-muted mb-0">Admins, teachers, and students get their own focused dashboard views.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 h-100" style="background:#f8fafc;">
                            <h6 class="fw-semibold">Performance Tracking</h6>
                            <p class="text-muted mb-0">Quickly analyze academic results and identify trends.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 h-100" style="background:#f8fafc;">
                            <h6 class="fw-semibold">Clean Workflow</h6>
                            <p class="text-muted mb-0">Manage daily academic operations efficiently through one interface.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-1 fw-semibold">
                    <i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Links
                </h5>
                <small class="text-muted">Jump to key sections</small>
            </div>
            <div class="card-body d-grid gap-3">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary text-start py-3">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>

                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('students.index') }}" class="btn btn-outline-primary text-start py-3">
                        <i class="bi bi-people-fill me-2"></i>Students
                    </a>

                    @if(Route::has('teachers.index'))
                        <a href="{{ route('teachers.index') }}" class="btn btn-outline-warning text-start py-3">
                            <i class="bi bi-person-workspace me-2"></i>Teachers
                        </a>
                    @endif

                    <a href="{{ route('courses.index') }}" class="btn btn-outline-success text-start py-3">
                        <i class="bi bi-journal-bookmark-fill me-2"></i>Courses
                    </a>

                    <a href="{{ route('marks.index') }}" class="btn btn-outline-info text-start py-3">
                        <i class="bi bi-file-earmark-check me-2"></i>Marks
                    </a>
                @elseif(auth()->check() && auth()->user()->isTeacher())
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-success text-start py-3">
                        <i class="bi bi-journal-bookmark-fill me-2"></i>My Courses
                    </a>

                    <a href="{{ route('marks.index') }}" class="btn btn-outline-info text-start py-3">
                        <i class="bi bi-file-earmark-check me-2"></i>Manage Marks
                    </a>
                @elseif(auth()->check())
                    <a href="{{ route('marks.index') }}" class="btn btn-outline-info text-start py-3">
                        <i class="bi bi-file-earmark-check me-2"></i>My Marks
                    </a>
                @endif

                <a href="{{ route('analytics') }}" class="btn btn-outline-secondary text-start py-3">
                    <i class="bi bi-bar-chart-line me-2"></i>Analytics
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
