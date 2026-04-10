@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4 class="mb-4 fw-bold">
                <i class="bi bi-person-plus"></i> Add Student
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

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required>
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required>
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}">
                    </div>

                    {{-- Registration Number --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Registration No</label>
                        <input type="text" name="registration_number"
                               class="form-control @error('registration_number') is-invalid @enderror"
                               value="{{ old('registration_number') }}" required>
                    </div>

                    {{-- Enrollment Year --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Enrollment Year</label>
                        <input type="number" name="enrollment_year"
                               class="form-control @error('enrollment_year') is-invalid @enderror"
                               value="{{ old('enrollment_year') }}" required>
                    </div>

                    {{-- Department --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Department</label>
                        <input type="text" name="department"
                               class="form-control @error('department') is-invalid @enderror"
                               value="{{ old('department') }}" required>
                    </div>

                    {{-- Address --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="address"
                               class="form-control @error('address') is-invalid @enderror"
                               value="{{ old('address') }}">
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('students.index') }}" class="btn btn-light me-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        Save Student
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
