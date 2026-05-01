@extends('layouts.app')
@section('title', 'Attendance Report')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}" class="text-decoration-none">Attendance</a></li><li class="breadcrumb-item active">Report</li>@endsection
@section('content')
<div class="card mb-4">
    <div class="card-header">Filters</div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="student" {{ $type === 'student' ? 'selected' : '' }}>Student Attendance</option>
                    <option value="staff" {{ $type === 'staff' ? 'selected' : '' }}>Staff Attendance</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="term_id" class="form-select">
                    <option value="">Select Term</option>
                    @foreach($terms as $term)<option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-auto"><button type="submit" class="btn btn-primary"><i class="bi bi-bar-chart me-2"></i>Generate Report</button></div>
        </form>
    </div>
</div>
@if($reportData->count())
<div class="card">
    <div class="card-header">Attendance Summary</div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="bg-light"><tr><th>Name</th><th>ID</th><th>Total Days</th><th>Present</th><th>Absent</th><th>Attendance %</th></tr></thead>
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
                            <div class="progress flex-grow-1" style="height:6px;">
                                <div class="progress-bar bg-{{ $row['percentage'] >= 80 ? 'success' : ($row['percentage'] >= 60 ? 'warning' : 'danger') }}" style="width:{{ $row['percentage'] }}%"></div>
                            </div>
                            <span class="small fw-semibold">{{ $row['percentage'] }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</div>
@elseif($termId)
<div class="card"><div class="card-body text-center text-muted py-5"><i class="bi bi-clipboard-x" style="font-size:3rem;"></i><p class="mt-3">No attendance data found for this term.</p></div></div>
@endif
@endsection
