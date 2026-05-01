@extends('layouts.app')
@section('title', 'Attendance')
@section('page-actions')
<a href="{{ route('admin.attendance.mark-students') }}" class="btn btn-primary btn-sm"><i class="bi bi-check-square me-1"></i> Mark Students</a>
<a href="{{ route('admin.attendance.mark-staff') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-check2-circle me-1"></i> Mark Staff</a>
@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Attendance</li>@endsection
@section('content')
<div class="card mb-3">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="student" {{ $type === 'student' ? 'selected' : '' }}>Student Attendance</option>
                    <option value="staff" {{ $type === 'staff' ? 'selected' : '' }}>Staff Attendance</option>
                </select>
            </div>
            <div class="col-md-3"><input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}"></div>
            @if($type === 'student')
            <div class="col-md-3">
                <select name="class_level_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)<option value="{{ $class->id }}" {{ $classLevelId == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>@endforeach
                </select>
            </div>
            @endif
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i> Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            @if($type === 'student')
            <thead class="bg-light"><tr><th>Student</th><th>Class</th><th>Status</th><th>Remarks</th></tr></thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ $att->student?->full_name }}</td>
                    <td>{{ $att->classLevel?->full_name }}</td>
                    <td><span class="badge bg-{{ $att->status === 'present' ? 'success' : ($att->status === 'absent' ? 'danger' : 'warning') }}-subtle text-{{ $att->status === 'present' ? 'success' : ($att->status === 'absent' ? 'danger' : 'warning') }}">{{ ucfirst($att->status) }}</span></td>
                    <td>{{ $att->remarks ?? '—' }}</td>
                </tr>
                @empty<tr><td colspan="4" class="text-center text-muted py-5">No attendance records for this date.</td></tr>@endforelse
            </tbody>
            @else
            <thead class="bg-light"><tr><th>Staff Member</th><th>Status</th><th>Check In</th><th>Check Out</th></tr></thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ $att->staff?->full_name }}</td>
                    <td><span class="badge bg-{{ $att->status === 'present' ? 'success' : 'danger' }}-subtle text-{{ $att->status === 'present' ? 'success' : 'danger' }}">{{ ucfirst($att->status) }}</span></td>
                    <td>{{ $att->check_in ?? '—' }}</td>
                    <td>{{ $att->check_out ?? '—' }}</td>
                </tr>
                @empty<tr><td colspan="4" class="text-center text-muted py-5">No attendance records for this date.</td></tr>@endforelse
            </tbody>
            @endif
        </table></div>
    </div>
    @if($attendances->hasPages())<div class="card-footer">{{ $attendances->links() }}</div>@endif
</div>
@endsection
