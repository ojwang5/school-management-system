@extends('layouts.super-admin')
@section('title', 'All Schools')
@section('page-actions')<a href="{{ route('super-admin.schools.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Add School</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Schools</li>@endsection
@section('content')
<div class="card mb-3">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-5"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name..." value="{{ request('search') }}"></div>
            <div class="col-md-3"><select name="status" class="form-select form-select-sm"><option value="">All Status</option><option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option><option value="suspended" {{ request('status')=='suspended'?'selected':'' }}>Suspended</option><option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option></select></div>
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button><a href="{{ route('super-admin.schools.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>School</th><th>Contact</th><th>Plan</th><th>Students</th><th>Staff</th><th>Users</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($schools as $school)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $school->logo_url }}" class="rounded" width="38" height="38" alt="">
                            <div><div class="fw-semibold">{{ $school->name }}</div><small class="text-muted">{{ $school->email }}</small></div>
                        </div>
                    </td>
                    <td><small>{{ $school->phone }}</small></td>
                    <td><span class="badge bg-purple-subtle" style="background:#ede9fe;color:#7c3aed;">{{ ucfirst($school->subscription_plan) }}</span></td>
                    <td>{{ $school->students_count }}</td>
                    <td>{{ $school->staff_count }}</td>
                    <td>{{ $school->users_count }}</td>
                    <td>
                        @if($school->status==='active')<span class="badge bg-success-subtle text-success">Active</span>
                        @elseif($school->status==='suspended')<span class="badge bg-danger-subtle text-danger">Suspended</span>
                        @else<span class="badge bg-secondary-subtle text-secondary">Inactive</span>@endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('super-admin.schools.show', $school) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('super-admin.schools.edit', $school) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('super-admin.schools.toggle-status', $school) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-outline-{{ $school->status==='active'?'warning':'success' }}" title="{{ $school->status==='active'?'Suspend':'Activate' }}"><i class="bi bi-{{ $school->status==='active'?'pause':'play' }}-circle"></i></button></form>
                            <form action="{{ route('super-admin.schools.destroy', $school) }}" method="POST" onsubmit="return confirm('Delete school? All data will be lost.')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="8" class="text-center text-muted py-5"><i class="bi bi-buildings" style="font-size:3rem;opacity:.3;display:block;"></i>No schools found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($schools->hasPages())<div class="card-footer">{{ $schools->links() }}</div>@endif
</div>
@endsection
