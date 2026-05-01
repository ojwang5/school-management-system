@extends('layouts.app')
@section('title', 'User Management')
@section('page-actions')<a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Add User</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Users</li>@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or email..." value="{{ request('search') }}"></div>
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button><a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Roles</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $user->avatar_url }}" class="rounded-circle" width="32" height="32" alt="">
                            <span class="fw-semibold">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '—' }}</td>
                    <td>@foreach($user->roles as $role)<span class="badge bg-primary me-1">{{ ucfirst($role->name) }}</span>@endforeach</td>
                    <td><span class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}-subtle text-{{ $user->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($user->status) }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-5">No users found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
</div>
@endsection
