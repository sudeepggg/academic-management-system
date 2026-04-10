@extends('layouts.app')

@section('title', 'Enroll Student')

@section('content')
<div class="card p-4">
    <h4>Enroll Student to Course</h4>

    <form action="{{ route('enrollment.enroll') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Student</label>
                <select name="student_id" class="form-control" required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Course</label>
                <select name="course_id" class="form-control" required>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">
                            {{ $course->course_code }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button class="btn btn-primary">Enroll</button>
    </form>
</div>
@endsection
