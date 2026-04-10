@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4 class="mb-4 fw-bold">
                <i class="bi bi-pencil"></i> Edit Student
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

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', $student->user->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               required>
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $student->user->email) }}"
                               class="form-control @error('email') is-invalid @enderror"
                               required>
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $student->user->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror">
                    </div>

                    {{-- Enrollment Year --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Enrollment Year</label>
                        <input type="number" name="enrollment_year"
                               value="{{ old('enrollment_year', $student->enrollment_year) }}"
                               class="form-control @error('enrollment_year') is-invalid @enderror"
                               required>
                    </div>

                    {{-- Department --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Department</label>
                        <input type="text" name="department"
                               value="{{ old('department', $student->department) }}"
                               class="form-control @error('department') is-invalid @enderror"
                               required>
                    </div>

                    {{-- Address --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="address"
                               value="{{ old('address', $student->user->address) }}"
                               class="form-control @error('address') is-invalid @enderror">
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('students.index') }}" class="btn btn-light me-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        Update Student
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
