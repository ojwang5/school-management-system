@extends('layouts.super-admin')
@section('title', 'All Users')
@section('breadcrumb')<li class="breadcrumb-item active">Users</li>@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or email..." value="{{ request('search') }}"></div>
            <div class="col-md-3"><select name="school_id" class="form-select form-select-sm"><option value="">All Schools</option>@foreach($schools as $s)<option value="{{ $s->id }}" {{ request('school_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><select name="role" class="form-select form-select-sm"><option value="">All Roles</option>@foreach($roles as $r)<option value="{{ $r->name }}" {{ request('role')===$r->name?'selected':'' }}>{{ ucfirst($r->name) }}</option>@endforeach</select></div>
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button><a href="{{ route('super-admin.users.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>User</th><th>Email</th><th>School</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $user->avatar_url }}" class="rounded-circle" width="32" height="32" alt="">
                            <span class="fw-semibold">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td><small>{{ $user->email }}</small></td>
                    <td>
                        @if($user->school)<a href="{{ route('super-admin.schools.show', $user->school) }}" class="text-decoration-none text-primary small">{{ $user->school->name }}</a>
                        @else<span class="badge bg-purple-subtle" style="background:#ede9fe;color:#7c3aed;">Hub Admin</span>@endif
                    </td>
                    <td>@foreach($user->roles as $r)<span class="badge bg-primary me-1">{{ ucfirst($r->name) }}</span>@endforeach</td>
                    <td><span class="badge bg-{{ $user->status==='active'?'success':'secondary' }}-subtle text-{{ $user->status==='active'?'success':'secondary' }}">{{ ucfirst($user->status) }}</span></td>
                    <td><small>{{ $user->created_at->format('d M Y') }}</small></td>
                </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-5">No users found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
</div>
@endsection
