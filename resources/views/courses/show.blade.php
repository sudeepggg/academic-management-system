@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<a href="{{ route('courses.index') }}" class="btn btn-secondary mb-3">← Back</a>

<div class="card p-4 mb-4">
    <h3>{{ $course->course_name }}</h3>
    <p class="text-muted">{{ $course->course_code }}</p>

    <p><strong>Teacher:</strong> {{ $course->teacher->name }}</p>
    <p><strong>Credits:</strong> {{ $course->credit_hours }}</p>
    <p><strong>Semester:</strong> {{ $course->semester }}</p>
</div>

<div class="card p-4">
    <h5>Enrolled Students</h5>

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($course->students as $student)
                <tr>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->user->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
