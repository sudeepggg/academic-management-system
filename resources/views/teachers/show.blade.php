@extends('layouts.app')

@section('title', 'Teacher Details')

@section('content')
<a href="{{ route('teachers.index') }}" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left me-1"></i> Back
</a>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">Teacher Profile</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $teacher->name }}</p>
                <p><strong>Email:</strong> {{ $teacher->email }}</p>
                <p><strong>Phone:</strong> {{ $teacher->phone ?? '-' }}</p>
                <p><strong>Address:</strong> {{ $teacher->address ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">Assigned Courses ({{ $teacher->courses->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Credits</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teacher->courses as $course)
                            <tr>
                                <td class="fw-semibold">{{ $course->course_code }}</td>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $course->credit_hours }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No courses assigned</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
