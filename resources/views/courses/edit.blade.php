@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4 class="mb-4 fw-bold">
                <i class="bi bi-pencil-square"></i> Edit Course
            </h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Name</label>
                        <input type="text" name="course_name"
                               value="{{ old('course_name', $course->course_name) }}"
                               class="form-control @error('course_name') is-invalid @enderror"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Code</label>
                        <input type="text" name="course_code"
                               value="{{ old('course_code', $course->course_code) }}"
                               class="form-control @error('course_code') is-invalid @enderror"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Credit Hours</label>
                        <input type="number" name="credit_hours"
                               value="{{ old('credit_hours', $course->credit_hours) }}"
                               class="form-control @error('credit_hours') is-invalid @enderror"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teacher</label>
                        <select name="teacher_id"
                                class="form-control @error('teacher_id') is-invalid @enderror"
                                required>
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Semester</label>
                        <select name="semester"
                                class="form-control @error('semester') is-invalid @enderror"
                                required>
                            <option value="">Select Semester</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="Semester {{ $i }}"
                                    {{ old('semester', $course->semester) == "Semester $i" ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3">{{ old('description', $course->description) }}</textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('courses.index') }}" class="btn btn-light me-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        Update Course
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
