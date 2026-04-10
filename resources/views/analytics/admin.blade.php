@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-bar-chart-line text-primary me-2"></i>Analytics Dashboard
    </h2>
    <p class="text-muted">System-wide performance insights and trends</p>
</div>

<!-- KPI CARDS -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3">
            <h2 font-weight="bold">Pass Rate</h2>
            <h4 class="fw-bold
                @if($passRate < 35) text-danger 
                @elseif($passRate < 70) text-primary 
                @else text-success 
                @endif">
                {{ $passRate }} %
            </h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3">
            <h6 class="text-muted">Total Grades Recorded</h6>
            <h3 class="fw-bold">{{ $gradeDistribution->sum('count') }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3">
            <h6 class="text-muted">Average Marks</h6>
            <h3 class="fw-bold">
                {{ round($averageMarks->avg('avg_marks') ?? 0, 2) }}
            </h3>
        </div>
    </div>
</div>

<!-- CHARTS -->
    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">
                    Grade Distribution
                </div>
                <div class="card-body">
                    <canvas id="gradeChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">
                    Enrollment by Course
                </div>
                <div class="card-body">
                    <canvas id="enrollmentChart"></canvas>
                </div>
            </div>
        </div>

</div>

<!-- TABLE -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-semibold">
        Average Marks by Course
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Course</th>
                    <th>Average Marks</th>
                    <th>Progress Bar</th>
                </tr>
            </thead>

            <tbody>
                @foreach($averageMarks as $data)
                    <tr>
                        <td class="fw-semibold">{{ $data->course->course_code }}</td>
                        <td>{{ round($data->avg_marks,2) }}</td>
                        <td>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-semibold text-muted">Average Marks</small>
                                <small class="fw-bold">{{ number_format($data->avg_marks, 2) }}%</small>
                            </div>

                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar progress-bar-striped"
                                    role="progressbar"
                                    style="width: {{ $data->avg_marks }}%;
                                            background: linear-gradient(90deg, #4facfe, #00f2fe);"
                                    aria-valuenow="{{ $data->avg_marks }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
<br>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-semibold">
        Top Performing Students
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Rank</th>
                    <th>Student ID</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Marks Obtained</th>
                    <th>CGPA</th>
                </tr>
            </thead>

            <tbody>
                @foreach($topStudents as $index => $student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->course_code }}</td>
                        <td>{{ $student->course_name }}</td>
                        <td>{{ $student->final_marks }}</td>
                        <td>{{ $student->cgpa}}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>

new Chart(document.getElementById('gradeChart'), {
    type: 'doughnut',
    data: {
        labels: ['A+','A','B','C','D','F'],
        datasets: [{
            data: [
                {{ $gradeDistribution->where('grade','A+')->first()?->count ?? 0 }},
                {{ $gradeDistribution->where('grade','A')->first()?->count ?? 0 }},
                {{ $gradeDistribution->where('grade','B')->first()?->count ?? 0 }},
                {{ $gradeDistribution->where('grade','C')->first()?->count ?? 0 }},
                {{ $gradeDistribution->where('grade','D')->first()?->count ?? 0 }},
                {{ $gradeDistribution->where('grade','F')->first()?->count ?? 0 }}
            ],
            backgroundColor: [
                '#4ce600',
                '#339a00',
                '#94BFE5',
                '#FBC02D',
                '#F57C00',
                '#D32F2F'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.label || '';
                        if (label) label += ': ';

                        let value = context.parsed;
                        let sum = context.dataset.data.reduce((a, b) => a+b, 0);
                        let percentage = ((value / sum) * 100).toFixed(2) + '%';
                        return label + percentage + ' (' + value + ')';
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('enrollmentChart'), {
    type: 'bar',
    data: {
        labels: [
            @foreach($courseEnrollment as $c)
                '{{ $c->course_code }}',
            @endforeach
        ],
        datasets: [{
            label: 'Students',
            data: [
                @foreach($courseEnrollment as $c)
                    {{ $c->enrollments_count }},
                @endforeach
            ]
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision : 0
                }
            }
        }
    }
});

</script>
@endsection
