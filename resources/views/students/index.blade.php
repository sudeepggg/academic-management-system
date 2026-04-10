@extends('layouts.app')

@section('title', 'Students Management')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="mb-2 fw-bold">
                <i class="bi bi-people-fill me-2 text-primary"></i>Students Management
            </h2>
            <p class="text-muted mb-0">Manage all student records, enrollment details, and academic overview.</p>
        </div>

        <a href="{{ route('students.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-1"></i> Add New Student
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-2">Students on This Page</p>
                <h3 class="fw-bold mb-0">{{ $students->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-2">Current Page</p>
                <h3 class="fw-bold mb-0">{{ $students->currentPage() }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-2">Total Loaded Records</p>
                <h3 class="fw-bold mb-0">{{ $students->total() }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div>
            <h5 class="mb-1 fw-semibold">Student Records</h5>
            <small class="text-muted">Browse all available student profiles in the system.</small>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill border">
            Page {{ $students->currentPage() }} of {{ $students->lastPage() }}
        </span>
    </div>

    <div class="card-body pb-0">
        <div class="alert alert-light border d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill text-primary"></i>
            <span>You can view, edit, or remove student records from the actions column.</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Reg. No.</th>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Year</th>
                    <th>Department</th>
                    <th>Courses</th>
                    <th>CGPA</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td class="ps-4 fw-semibold">
                            {{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}
                        </td>

                        <td>
                            <span class="fw-semibold text-dark">{{ $student->registration_number }}</span>
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div
                                    class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                    style="width: 42px; height: 42px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $student->user->name }}</div>
                                    <small class="text-muted">Student Profile</small>
                                </div>
                            </div>
                        </td>

                        <td>{{ $student->user->email }}</td>
                        <td>{{ $student->user->phone ?? '-' }}</td>

                        <td>
                            <span class="badge bg-info-subtle text-info border px-3 py-2 rounded-pill">
                                {{ $student->enrollment_year }}
                            </span>
                        </td>

                        <td>
                            <span class="text-dark">{{ $student->department ?? '-' }}</span>
                        </td>

                        <td>
                            <span class="badge bg-success-subtle text-success border px-3 py-2 rounded-pill">
                                {{ $student->enrollments->count() }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-warning-subtle text-warning border px-3 py-2 rounded-pill">
                                {{ $student->cgpa }}
                            </span>
                        </td>

                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this student?')"
                                        title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="py-4">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <h5 class="mt-3 mb-2">No students found</h5>
                                <p class="text-muted mb-3">There are no student records available right now.</p>
                                <a href="{{ route('students.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Add First Student
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $students->links() }}
</div>
@endsection
