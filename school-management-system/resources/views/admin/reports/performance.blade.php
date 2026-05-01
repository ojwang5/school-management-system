@extends('layouts.app')
@section('title', 'Performance Report')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}" class="text-decoration-none">Reports</a></li><li class="breadcrumb-item active">Performance</li>@endsection
@section('content')
<div class="card mb-4">
    <div class="card-header">Filter</div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4"><label class="form-label fw-semibold">Exam</label>
                <select name="exam_id" class="form-select">
                    <option value="">Select exam</option>
                    @foreach($exams as $exam)<option value="{{ $exam->id }}" {{ $examId == $exam->id ? 'selected' : '' }}>{{ $exam->name }} ({{ $exam->term?->name }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-4"><label class="form-label fw-semibold">Class</label>
                <select name="class_level_id" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)<option value="{{ $class->id }}" {{ request('class_level_id') == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex align-items-end"><button type="submit" class="btn btn-primary"><i class="bi bi-bar-chart me-2"></i>Generate</button></div>
        </form>
    </div>
</div>
@if($results->count())
<div class="card">
    <div class="card-header">Student Performance</div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="bg-light"><tr><th>Student</th><th>Total Marks</th><th>Subjects</th><th>Average</th><th>Top Grade</th></tr></thead>
            <tbody>
                @foreach($results as $studentId => $studentResults)
                @php
                    $student = $studentResults->first()->student;
                    $totalMarks = $studentResults->sum('marks_obtained');
                    $avgMarks = $studentResults->avg('marks_obtained');
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $student?->full_name }}</td>
                    <td>{{ $totalMarks }}</td>
                    <td>{{ $studentResults->count() }}</td>
                    <td>{{ round($avgMarks, 1) }}</td>
                    <td><span class="badge bg-primary">{{ $studentResults->first()->grade }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</div>
@elseif($examId)
<div class="card"><div class="card-body text-center text-muted py-5">No results found for selected exam.</div></div>
@endif
@endsection
