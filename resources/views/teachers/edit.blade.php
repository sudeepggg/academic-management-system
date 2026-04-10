@extends('layouts.app')

@section('title', 'Edit Teacher')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-2">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Teacher
        </h3>
        <p class="text-muted mb-0">Update teacher account details.</p>
    </div>

    <form action="{{ route('teachers.update', $teacher) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $teacher->address) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control">
                <small class="text-muted">Leave blank to keep current password.</small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="text-end">
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Teacher</button>
        </div>
    </form>
</div>
@endsection
