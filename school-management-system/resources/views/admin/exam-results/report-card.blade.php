@extends('layouts.app')
@section('title', 'Report Card')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exam-results.index') }}" class="text-decoration-none">Results</a></li><li class="breadcrumb-item active">Report Card</li>@endsection
@section('page-actions')<button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer me-1"></i> Print</button>@endsection
@section('content')
<div class="card" style="max-width:800px;margin:0 auto;">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold">{{ \App\Models\SchoolSetting::get()?->name ?? config('app.name') }}</h4>
            <p class="text-muted mb-1">STUDENT REPORT CARD</p>
            <hr>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <p><strong>Student:</strong> {{ $student->full_name }}</p>
                <p><strong>Student ID:</strong> <code>{{ $student->student_id }}</code></p>
                <p><strong>Class:</strong> {{ $student->currentClass()?->full_name ?? '—' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Exam:</strong> {{ $exam->name }}</p>
                <p><strong>Term:</strong> {{ $exam->term?->name }}</p>
                <p><strong>Academic Year:</strong> {{ $exam->academicYear?->name }}</p>
            </div>
        </div>
        <div class="table-responsive mb-4">
            <table class="table table-bordered">
                <thead class="bg-light"><tr><th>Subject</th><th>Marks Obtained</th><th>Total Marks</th><th>Grade</th><th>Remarks</th></tr></thead>
                <tbody>
                    @foreach($results as $result)
                    <tr>
                        <td>{{ $result->subject?->name }}</td>
                        <td class="fw-semibold">{{ $result->marks_obtained }}</td>
                        <td>{{ $exam->total_marks }}</td>
                        <td><strong>{{ $result->grade }}</strong></td>
                        <td>{{ $result->remarks ?? '—' }}</td>
                    </tr>
                    @endforeach
                    <tr class="bg-light fw-bold">
                        <td>TOTAL</td>
                        <td>{{ $totalMarks }}</td>
                        <td>{{ $totalPossible }}</td>
                        <td colspan="2">Overall: {{ $percentage }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="row text-center">
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h4 class="fw-bold text-primary">{{ $totalMarks }}/{{ $totalPossible }}</h4>
                    <small class="text-muted">Total Score</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h4 class="fw-bold {{ $percentage >= 50 ? 'text-success' : 'text-danger' }}">{{ $percentage }}%</h4>
                    <small class="text-muted">Percentage</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h4 class="fw-bold text-warning">{{ $percentage >= 80 ? 'Distinction' : ($percentage >= 60 ? 'Credit' : ($percentage >= 50 ? 'Pass' : 'Fail')) }}</h4>
                    <small class="text-muted">Result</small>
                </div>
            </div>
        </div>
        <div class="mt-4 pt-4">
            <div class="row text-center">
                <div class="col-md-4"><div style="border-top:1px solid #333;padding-top:5px;margin-top:40px;">Class Teacher</div></div>
                <div class="col-md-4"><div style="border-top:1px solid #333;padding-top:5px;margin-top:40px;">Head Teacher</div></div>
                <div class="col-md-4"><div style="border-top:1px solid #333;padding-top:5px;margin-top:40px;">Parent/Guardian</div></div>
            </div>
        </div>
    </div>
</div>
@endsection
