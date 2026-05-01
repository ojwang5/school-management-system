@extends('layouts.app')
@section('title', 'Attendance Report')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}" class="text-decoration-none">Reports</a></li><li class="breadcrumb-item active">Attendance</li>@endsection
@section('content')
<div class="card mb-4">
    <div class="card-header">Filter</div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4"><label class="form-label fw-semibold">Term</label>
                <select name="term_id" class="form-select">
                    <option value="">Select term</option>
                    @foreach($terms as $term)<option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex align-items-end"><button type="submit" class="btn btn-primary"><i class="bi bi-bar-chart me-2"></i>Generate</button></div>
        </form>
    </div>
</div>
@if($reportData->count())
<div class="card">
    <div class="card-header">Attendance Summary</div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="bg-light"><tr><th>Student</th><th>ID</th><th>Days Recorded</th><th>Present</th><th>Absent</th><th>Attendance Rate</th></tr></thead>
            <tbody>
                @foreach($reportData as $row)
                <tr>
                    <td class="fw-semibold">{{ $row['name'] }}</td>
                    <td><code>{{ $row['student_id'] }}</code></td>
                    <td>{{ $row['total'] }}</td>
                    <td class="text-success">{{ $row['present'] }}</td>
                    <td class="text-danger">{{ $row['absent'] }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:6px;min-width:80px;">
                                <div class="progress-bar bg-{{ $row['percentage'] >= 80 ? 'success' : ($row['percentage'] >= 60 ? 'warning' : 'danger') }}" style="width:{{ $row['percentage'] }}%"></div>
                            </div>
                            <span class="fw-semibold small">{{ $row['percentage'] }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</div>
@elseif($termId)
<div class="card"><div class="card-body text-center text-muted py-5">No attendance data for selected term.</div></div>
@endif
@endsection
