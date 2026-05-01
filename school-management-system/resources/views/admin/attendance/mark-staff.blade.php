@extends('layouts.app')
@section('title', 'Mark Staff Attendance')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}" class="text-decoration-none">Attendance</a></li><li class="breadcrumb-item active">Mark Staff</li>@endsection
@section('content')
<form action="{{ route('admin.attendance.store-staff') }}" method="POST">
    @csrf
    <div class="card mb-4">
        <div class="card-header"><label class="fw-semibold">Date *</label></div>
        <div class="card-body"><input type="date" name="date" class="form-control" style="max-width:200px;" value="{{ $date }}" required></div>
    </div>
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span>Staff Members ({{ $staff->count() }})</span>
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-success btn-sm" onclick="document.querySelectorAll('.staff-status').forEach(s=>s.value='present')">All Present</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="document.querySelectorAll('.staff-status').forEach(s=>s.value='absent')">All Absent</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive"><table class="table mb-0">
                <thead class="bg-light"><tr><th>Name</th><th>Type</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Remarks</th></tr></thead>
                <tbody>
                    @forelse($staff as $member)
                    <tr>
                        <td>{{ $member->full_name }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($member->type) }}</span></td>
                        <td><select name="attendance[{{ $member->id }}][status]" class="form-select form-select-sm staff-status" style="width:120px;"><option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option><option value="on_leave">On Leave</option></select></td>
                        <td><input type="time" name="attendance[{{ $member->id }}][check_in]" class="form-control form-control-sm" style="width:120px;"></td>
                        <td><input type="time" name="attendance[{{ $member->id }}][check_out]" class="form-control form-control-sm" style="width:120px;"></td>
                        <td><input type="text" name="attendance[{{ $member->id }}][remarks]" class="form-control form-control-sm" placeholder="Optional"></td>
                    </tr>
                    @empty<tr><td colspan="6" class="text-center text-muted py-3">No active staff members.</td></tr>@endforelse
                </tbody>
            </table></div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Attendance</button></div>
    </div>
</form>
@endsection
