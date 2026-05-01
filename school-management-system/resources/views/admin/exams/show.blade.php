@extends('layouts.app')
@section('title', $exam->name)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exams.index') }}" class="text-decoration-none">Exams</a></li><li class="breadcrumb-item active">{{ $exam->name }}</li>@endsection
@section('page-actions')
<a href="{{ route('admin.exam-results.create') }}?exam_id={{ $exam->id }}" class="btn btn-success btn-sm"><i class="bi bi-pencil me-1"></i> Enter Results</a>
<a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">{{ $exam->name }}</h6>
                <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Type</span><span class="badge bg-warning text-dark">{{ strtoupper($exam->type) }}</span></div>
                <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Term</span><span class="small">{{ $exam->term?->name }}</span></div>
                <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Start Date</span><span class="small">{{ $exam->start_date?->format('d M Y') }}</span></div>
                <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">End Date</span><span class="small">{{ $exam->end_date?->format('d M Y') }}</span></div>
                <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Total Marks</span><span class="small fw-semibold">{{ $exam->total_marks }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted small">Pass Marks</span><span class="small fw-semibold text-success">{{ $exam->pass_marks }}</span></div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Results ({{ $exam->results->count() }})</div>
            <div class="card-body p-0">
                <div class="table-responsive"><table class="table mb-0">
                    <thead class="bg-light"><tr><th>Student</th><th>Class</th><th>Subject</th><th>Marks</th><th>Grade</th></tr></thead>
                    <tbody>
                        @forelse($exam->results as $result)
                        <tr>
                            <td>{{ $result->student?->full_name }}</td>
                            <td>{{ $result->classLevel?->name }}</td>
                            <td>{{ $result->subject?->name }}</td>
                            <td>{{ $result->marks_obtained }}</td>
                            <td><span class="badge bg-{{ $result->grade <= 'B' ? 'success' : ($result->grade <= 'D' ? 'warning' : 'danger') }}-subtle text-{{ $result->grade <= 'B' ? 'success' : ($result->grade <= 'D' ? 'warning' : 'danger') }}">{{ $result->grade }}</span></td>
                        </tr>
                        @empty<tr><td colspan="5" class="text-center text-muted py-4">No results entered yet.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</div>
@endsection
