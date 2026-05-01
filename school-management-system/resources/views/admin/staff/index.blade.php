@extends('layouts.app')
@section('title', 'Staff Management')
@section('page-actions')
<a href="{{ route('admin.staff.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Add Staff</a>
@endsection
@section('breadcrumb')
<li class="breadcrumb-item active">Staff</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or ID..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    @foreach(['teacher','admin','bursar','support'] as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr><th>Staff ID</th><th>Name</th><th>Type</th><th>Phone</th><th>Qualification</th><th>Joining Date</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                    <tr>
                        <td><code>{{ $member->staff_id }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $member->photo_url }}" class="rounded-circle" width="32" height="32" alt="">
                                <div>
                                    <div class="fw-semibold">{{ $member->full_name }}</div>
                                    <small class="text-muted">{{ $member->user?->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($member->type) }}</span></td>
                        <td>{{ $member->phone }}</td>
                        <td>{{ $member->qualification ?? '—' }}</td>
                        <td>{{ $member->joining_date?->format('d M Y') }}</td>
                        <td><span class="badge bg-{{ $member->status === 'active' ? 'success' : 'secondary' }}-subtle text-{{ $member->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($member->status) }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.staff.show', $member) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.staff.edit', $member) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.staff.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this staff member?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">No staff members found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($staff->hasPages())<div class="card-footer">{{ $staff->links() }}</div>@endif
</div>
@endsection
