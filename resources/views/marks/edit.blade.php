@extends('layouts.app')

@section('title', 'Edit Marks')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="mb-3 fw-bold">Edit Marks</h4>

        <form action="{{ route('marks.update', $mark) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <strong>Student:</strong> {{ $mark->student->user->name }} <br>
                <strong>Course:</strong> {{ $mark->course->course_code }}
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Assignment</label>
                    <input type="number" name="assignment_marks" min="0" max="100"
                        value="{{ $mark->assignment_marks }}" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Mid Term</label>
                    <input type="number" name="mid_term_marks" min="0" max="100"
                        value="{{ $mark->mid_term_marks }}" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Final</label>
                    <input type="number" name="final_marks" min="0" max="100"
                        value="{{ $mark->final_marks }}" class="form-control">
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('marks.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
