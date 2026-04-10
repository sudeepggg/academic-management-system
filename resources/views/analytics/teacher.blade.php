@extends('layouts.app')

@section('title', 'Teacher Analytics')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-bar-chart-line me-2 text-primary"></i>Teacher Analytics
    </h2>
    <p class="text-muted mb-0">Review grade patterns and course performance across your assigned courses.</p>
</div>

<!-- KPI CARDS -->
<div class="row g-4 mb-4">
    @forelse($courses as $course)
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <h6>Pass Rate of Course</h6>
                <h5 class="fw-bold">{{ $course->course_name }}</h5>

                <h4 class="fw-bold
                    @if($course->pass_rate < 35) text-danger 
                    @elseif($course->pass_rate < 70) text-primary 
                    @else text-success 
                    @endif">
                    {{ $course->pass_rate }} %
                </h4>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                No course data available.
            </div>
        </div>
    @endforelse

    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3 h-100">
            <h2 font-weight="bold">Low Scoring Students</h2>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student ID</th>
                        <th>Marks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($low_scoring_students as $low_scoring_student)
                    <tr class="{{ $low_scoring_student->marks < 40 ? 'table-danger' : '' }}">
                        <td>{{ $low_scoring_student->id }}</td>
                        <td>{{ $low_scoring_student->total_marks }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3 h-100">
            <h2 font-weight="bold">High Scoring Students</h2>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student ID</th>
                        <th>Marks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($high_scoring_students as $high_scoring_student)
                    <tr class="{{ $high_scoring_student->marks < 40 ? 'table-danger' : '' }}">
                        <td>{{ $high_scoring_student->id }}</td>
                        <td>{{ $high_scoring_student->total_marks }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Grade Distribution
            </div>
            <div class="card-body">
                <canvas id="gradeChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Course Performance
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="220"></canvas>
            </div>
        </div>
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

new Chart(document.getElementById('performanceChart'), {
    type: 'bar',
    data: {
        labels: [
            @foreach($coursePerformance as $c)
                '{{ $c->course->course_code }}',
            @endforeach
        ],
        datasets: [{
            label: 'Average Marks',
            data: [
                @foreach($coursePerformance as $c)
                    {{ round($c->avg_marks, 2) }},
                @endforeach
            ],
            maxBarThickness: 100,
            backgroundColor: 'rgba(102, 126, 234, 0.7)',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});
</script>
@endsection
