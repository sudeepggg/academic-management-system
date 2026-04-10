@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3><i class="bi bi-book"></i> Courses</h3>


    @if(auth()->user()->isAdmin() || auth()->user()->isTeacher())
    <a href="{{ route('enrollment.create') }}" class="btn btn-success">
        + Enroll Student
    </a>
@endif

    @if(auth()->user()->isAdmin())
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Add Course
        </a>
    @endif
</div>

<div class="row">
    @foreach($courses as $course)
        <div class="col-md-4 mb-4">
            <div class="card p-3 h-100 shadow-sm">

                <h5>{{ $course->course_name }}</h5>
                <small class="text-muted">{{ $course->course_code }}</small>

                <hr>

                <p><strong>Teacher:</strong> {{ $course->teacher->name }}</p>
                <p><strong>Credits:</strong> {{ $course->credit_hours }}</p>

                <div class="mt-auto">
                    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info w-100 mb-2">View</a>

                    @if(auth()->user()->isAdmin())
                        <div class="d-flex gap-2">
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm w-50">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="w-50">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm w-100">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    @endforeach
</div>

{{ $courses->links() }}
@endsection
