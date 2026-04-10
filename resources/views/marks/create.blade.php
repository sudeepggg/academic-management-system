@extends('layouts.app')

@section('title', 'Record Marks')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="mb-3 fw-bold">Record Marks</h4>

        <form action="{{ route('marks.store') }}" method="POST">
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

                <div class="col-md-4 mb-3">
                    <label>Assignment (0–100)</label>
                    <input type="number" name="assignment_marks" min="0" max="100" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Mid Term (0–100)</label>
                    <input type="number" name="mid_term_marks" min="0" max="100" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Final (0–100)</label>
                    <input type="number" name="final_marks" min="0" max="100" class="form-control">
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('marks.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
