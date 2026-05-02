@extends('layouts.super-admin')
@section('title', $school->name)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('super-admin.schools.index') }}" class="text-decoration-none">Schools</a></li><li class="breadcrumb-item active">{{ $school->name }}</li>@endsection
@section('page-actions')
<a href="{{ route('super-admin.schools.create-user', $school) }}" class="btn btn-success btn-sm"><i class="bi bi-person-plus me-1"></i>Add User</a>
<a href="{{ route('super-admin.schools.edit', $school) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
<form action="{{ route('super-admin.schools.toggle-status', $school) }}" method="POST" class="d-inline">@csrf @method('PATCH')
    <button class="btn btn-{{ $school->status==='active'?'outline-warning':'outline-success' }} btn-sm">
        <i class="bi bi-{{ $school->status==='active'?'pause':'play' }}-circle me-1"></i>{{ $school->status==='active'?'Suspend':'Activate' }}
    </button>
</form>
@endsection
@section('content')
<div class="row g-4">
    {{-- School Info --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <img src="{{ $school->logo_url }}" class="rounded mb-3" width="80" height="80" alt="">
                <h5 class="fw-bold mb-1">{{ $school->name }}</h5>
                <p class="text-muted mb-2 small">{{ $school->motto }}</p>
                <span class="badge bg-{{ $school->status==='active'?'success':'danger' }}-subtle text-{{ $school->status==='active'?'success':'danger' }}">{{ ucfirst($school->status) }}</span>
            </div>
            <div class="card-body border-top">
                <div class="mb-2"><i class="bi bi-envelope text-muted me-2"></i><small>{{ $school->email }}</small></div>
                <div class="mb-2"><i class="bi bi-telephone text-muted me-2"></i><small>{{ $school->phone }}</small></div>
                <div class="mb-2"><i class="bi bi-geo-alt text-muted me-2"></i><small>{{ $school->address }}</small></div>
                @if($school->website)<div><i class="bi bi-globe text-muted me-2"></i><a href="{{ $school->website }}" class="small" target="_blank">{{ $school->website }}</a></div>@endif
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">Quick Stats</div>
            <div class="card-body p-0">
                @foreach([['Students',$stats['students'],'person-badge','primary'],['Staff',$stats['staff'],'briefcase','info'],['System Users',$stats['users'],'people','secondary'],['Classes',$stats['classes'],'mortarboard','warning']] as [$l,$v,$i,$c])
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <span class="text-muted small"><i class="bi bi-{{ $i }} me-2 text-{{ $c }}"></i>{{ $l }}</span>
                    <strong>{{ $v }}</strong>
                </div>
                @endforeach
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <span class="text-muted small"><i class="bi bi-cash-coin me-2 text-success"></i>Revenue</span>
                    <strong class="text-success">UGX {{ number_format($stats['revenue']) }}</strong>
                </div>
                <div class="d-flex align-items-center justify-content-between px-3 py-2">
                    <span class="text-muted small"><i class="bi bi-exclamation-circle me-2 text-danger"></i>Balance</span>
                    <strong class="text-danger">UGX {{ number_format($stats['balance']) }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <span>School Users ({{ $recentUsers->count() }})</span>
                <a href="{{ route('super-admin.schools.create-user', $school) }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Add User</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive"><table class="table mb-0">
                    <thead class="bg-light"><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead>
                    <tbody>
                        @forelse($recentUsers as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $user->avatar_url }}" class="rounded-circle" width="30" height="30" alt="">
                                    <span class="fw-semibold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td><small>{{ $user->email }}</small></td>
                            <td>@foreach($user->roles as $r)<span class="badge bg-primary me-1">{{ ucfirst($r->name) }}</span>@endforeach</td>
                            <td><span class="badge bg-{{ $user->status==='active'?'success':'secondary' }}-subtle text-{{ $user->status==='active'?'success':'secondary' }}">{{ ucfirst($user->status) }}</span></td>
                            <td><small>{{ $user->created_at->format('d M Y') }}</small></td>
                        </tr>
                        @empty<tr><td colspan="5" class="text-center text-muted py-4">No users yet. <a href="{{ route('super-admin.schools.create-user', $school) }}">Add first user</a>.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</div>
@endsection
