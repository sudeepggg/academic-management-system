@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar bg-primary text-white rounded-circle" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 2rem;">
                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                </div>
                <h4>{{ $student->user->name }}</h4>
                <p class="text-muted">{{ $student->user->email }}</p>

                <hr>

                <div class="text-start">
                    <p><strong>Phone:</strong> {{ $student->user->phone ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ $student->user->address ?? 'N/A' }}</p>
                    <p><strong>Registration #:</strong> {{ $student->registration_number }}</p>
                    <p><strong>Enrollment Year:</strong> {{ $student->enrollment_year }}</p>
                    <p><strong>Department:</strong> {{ $student->department ?? 'N/A' }}</p>
                    <p><strong>CGPA:</strong> <span class="badge bg-warning">{{ $student->cgpa }}</span></p>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Enrolled Courses ({{ $student->enrollments->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Teacher</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->enrollments as $enrollment)
                            <tr>
                                <td><strong>{{ $enrollment->course->course_code }}</strong></td>
                                <td>{{ $enrollment->course->course_name }}</td>
                                <td>
                                    @if($enrollment->course->teacher)
                                        {{ $enrollment->course->teacher->name }}
                                    @else
                                        <span class="badge bg-secondary">Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $enrollment->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Not enrolled in any course</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Marks & Grades ({{ $student->marks->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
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
                        @forelse($student->marks as $mark)
                            <tr>
                                <td><strong>{{ $mark->course->course_code }}</strong></td>
                                <td>{{ $mark->assignment_marks ?? '-' }}</td>
                                <td>{{ $mark->mid_term_marks ?? '-' }}</td>
                                <td>{{ $mark->final_marks ?? '-' }}</td>
                                <td><strong>{{ $mark->total_marks ?? '-' }}</strong></td>
                                <td>
                                    @if($mark->grade)
                                        <span class="badge bg-{{ $mark->grade == 'A+' ? 'success' : ($mark->grade == 'A' ? 'success' : ($mark->grade == 'B' ? 'info' : ($mark->grade == 'C' ? 'warning' : 'danger'))) }}">
                                            {{ $mark->grade }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">No marks recorded</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
