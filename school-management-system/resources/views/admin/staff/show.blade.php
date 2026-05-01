@extends('layouts.app')
@section('title', 'Staff Profile')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}" class="text-decoration-none">Staff</a></li>
<li class="breadcrumb-item active">{{ $staff->full_name }}</li>
@endsection
@section('page-actions')
<a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card text-center mb-4">
            <div class="card-body py-4">
                <img src="{{ $staff->photo_url }}" class="rounded-circle mb-3" width="100" height="100" alt="">
                <h5 class="fw-bold mb-1">{{ $staff->full_name }}</h5>
                <p class="text-muted mb-2"><code>{{ $staff->staff_id }}</code></p>
                <span class="badge bg-primary">{{ ucfirst($staff->type) }}</span>
                <span class="badge bg-{{ $staff->status === 'active' ? 'success' : 'secondary' }} ms-1">{{ ucfirst($staff->status) }}</span>
                <hr>
                <div class="text-start">
                    <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Email</span><span class="small">{{ $staff->user?->email }}</span></div>
                    <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Phone</span><span class="small">{{ $staff->phone }}</span></div>
                    <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Gender</span><span class="small">{{ ucfirst($staff->gender) }}</span></div>
                    <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Qualification</span><span class="small">{{ $staff->qualification ?? '—' }}</span></div>
                    <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Joining Date</span><span class="small">{{ $staff->joining_date?->format('d M Y') }}</span></div>
                    @if($staff->salary)
                    <div class="d-flex justify-content-between"><span class="text-muted small">Salary</span><span class="small fw-semibold">UGX {{ number_format($staff->salary) }}</span></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Attendance Summary</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="bg-light"><tr><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th></tr></thead>
                        <tbody>
                            @forelse($staff->attendances->take(20) as $att)
                            <tr>
                                <td>{{ $att->date?->format('d M Y') }}</td>
                                <td><span class="badge bg-{{ $att->status === 'present' ? 'success' : 'danger' }}-subtle text-{{ $att->status === 'present' ? 'success' : 'danger' }}">{{ ucfirst($att->status) }}</span></td>
                                <td>{{ $att->check_in ?? '—' }}</td>
                                <td>{{ $att->check_out ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No attendance records.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
