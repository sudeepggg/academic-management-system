@extends('layouts.app')

@section('title', 'Marks')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-file-earmark-check"></i> Marks
            </h4>
            <p class="text-muted mb-0">View and manage student marks and grades.</p>
        </div>

        @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
            <a href="{{ route('marks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Record Marks
            </a>
        @endif
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-3">

            @if($marks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Assignment</th>
                                <th>Mid</th>
                                <th>Final</th>
                                <th>Total</th>
                                <th>Grade</th>

                                @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($marks as $mark)
                                <tr>
                                    <td>{{ $mark->student->user->name }}</td>
                                    <td>{{ $mark->course->course_code }}</td>
                                    <td>{{ $mark->assignment_marks ?? '-' }}</td>
                                    <td>{{ $mark->mid_term_marks ?? '-' }}</td>
                                    <td>{{ $mark->final_marks ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $mark->total_marks ?? '-' }}</td>

                                    <td>
                                        @php
                                            $gradeClass = match($mark->grade) {
                                                'A+', 'A' => 'success',
                                                'B' => 'info',
                                                'C' => 'warning',
                                                'D', 'F' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp

                                        <span class="badge bg-{{ $gradeClass }}">
                                            {{ $mark->grade ?? '-' }}
                                        </span>
                                    </td>

                                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('marks.edit', $mark) }}" class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>

                                                <form action="{{ route('marks.destroy', $mark) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete marks?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    No marks found
                </div>
            @endif

        </div>
    </div>

    <div class="mt-4">
        {{ $marks->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
