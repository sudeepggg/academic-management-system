@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4 class="mb-4 fw-bold">
                <i class="bi bi-book"></i> Create Course
            </h4>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Course Name --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Name</label>
                        <input type="text" name="course_name"
                               class="form-control @error('course_name') is-invalid @enderror"
                               value="{{ old('course_name') }}" required>
                    </div>

                    {{-- Course Code --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Code</label>
                        <input type="text" name="course_code"
                               class="form-control @error('course_code') is-invalid @enderror"
                               value="{{ old('course_code') }}" required>
                    </div>

                    {{-- Credit Hours --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Credit Hours</label>
                        <input type="number" name="credit_hours"
                               class="form-control @error('credit_hours') is-invalid @enderror"
                               value="{{ old('credit_hours') }}" required>
                    </div>

                    {{-- Teacher --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teacher</label>
                        <select name="teacher_id"
                                class="form-control @error('teacher_id') is-invalid @enderror"
                                required>
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Semester (IMPORTANT FIX) --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Semester</label>
                        <select name="semester"
                                class="form-control @error('semester') is-invalid @enderror"
                                required>
                            <option value="">Select Semester</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="Semester {{ $i }}"
                                    {{ old('semester') == "Semester $i" ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3">{{ old('description') }}</textarea>
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('courses.index') }}" class="btn btn-light me-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        Save Course
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
