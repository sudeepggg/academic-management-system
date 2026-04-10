@extends('layouts.app')

@section('title', 'My Analytics')

@section('content')

<h2 class="fw-bold mb-4">
    <i class="bi bi-graph-up text-primary"></i> My Performance
</h2>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3 shadow-sm border-0 h-100">
            <h6 class="text-muted">Your Highest Marks</h6>
            <h6 class="text-muted">Course:<br>{{ $highestMarks->course->course_name }}</h6>
            <h3>{{$highestMarks->total_marks}}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 shadow-sm border-0 h-100">
            <form method="GET">
                <select name="course_id" onchange="this.form.submit()">
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
                            {{ $course->course_name }}
                        </option>
                    @endforeach
                </select>
            </form>
            @if($topperStudent)
            <div class="card">
                <h3>Topper</h3>
                <p>Student ID: {{ $topperStudent->topper_student_id }}</p>
                <p>Marks: {{ $topperStudent->highest_marks }}</p>
            </div>
        @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 shadow-sm border-0 h-100">
            <h6 class="text-muted">Average Marks</h6>
            <h3>{{ round($averageMarks,2) }}</h3>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">Course-wise Marks</div>
    <div class="card-body">
        <canvas id="marksChart"></canvas>
    </div>
</div>

@endsection

@section('scripts')
<script>
new Chart(document.getElementById('marksChart'), {
    type: 'bar',
    data: {    
        labels: {!! json_encode($labels) !!},
        datasets: [
            {
                label: 'Assingment Marks',
                data: {!! json_encode($assignment) !!},
                    backgroundColor: '#4e73df'
            },
                        {
                label: 'Midterm Marks',
                data: {!! json_encode($midterm) !!},
                    backgroundColor: '#1cc88a'
            },
                        {
                label: 'Final Marks',
                data: {!! json_encode($final) !!},
                    backgroundColor: '#f6c23e'
            },

        ]
    }
});

</script>
@endsection
