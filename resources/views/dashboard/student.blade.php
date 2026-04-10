@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="fw-bold mb-2">
                <i class="bi bi-mortarboard-fill me-2 text-primary"></i>My Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}. Track your courses and academic progress here.</p>
        </div>
        <a href="{{ route('marks.index') }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-text me-1"></i> View My Marks
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Courses Enrolled</p>
                        <h3 class="fw-bold mb-1">{{ $enrollments->count() }}</h3>
                        <small class="text-muted">Currently active course enrollments</small>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-book fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">CGPA</p>
                        <h3 class="fw-bold mb-1">{{ $cgpa }}</h3>
                        <small class="text-muted">Your current academic standing</small>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-1 fw-semibold">My Enrolled Courses</h5>
        <small class="text-muted">Overview of courses currently assigned to you</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Teacher</th>
                    <th>Credits</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $enrollment)
                    <tr>
                        <td class="fw-semibold">{{ $enrollment->course->course_code }}</td>
                        <td>{{ $enrollment->course->course_name }}</td>
                        <td>{{ $enrollment->course->teacher->name }}</td>
                        <td>
                            <span class="badge bg-info-subtle text-info border rounded-pill px-3 py-2">
                                {{ $enrollment->course->credit_hours }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $enrollment->status == 'active' ? 'success' : 'secondary' }}-subtle text-{{ $enrollment->status == 'active' ? 'success' : 'secondary' }} border rounded-pill px-3 py-2">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Not enrolled in any course</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-1 fw-semibold">My Marks & Grades</h5>
        <small class="text-muted">Latest recorded academic performance</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Course</th>
                    <th>Assignment</th>
                    <th>Mid Term</th>
                    <th>Final</th>
                    <th>Total</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                @forelse($marks as $mark)
                    <tr>
                        <td class="fw-semibold">{{ $mark->course->course_code }}</td>
                        <td>{{ $mark->assignment_marks ?? '-' }}</td>
                        <td>{{ $mark->mid_term_marks ?? '-' }}</td>
                        <td>{{ $mark->final_marks ?? '-' }}</td>
                        <td class="fw-bold">{{ $mark->total_marks ?? '-' }}</td>
                        <td>
                            @php
                                $gradeClass = match($mark->grade) {
                                    'A+', 'A' => 'success',
                                    'B' => 'info',
                                    'C' => 'warning',
                                    'D', 'F' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp

                            <span class="badge bg-{{ $gradeClass }}-subtle text-{{ $gradeClass }} border rounded-pill px-3 py-2">
                                {{ $mark->grade ?? 'N/A' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No marks recorded</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
