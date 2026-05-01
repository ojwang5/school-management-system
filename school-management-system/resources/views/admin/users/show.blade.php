@extends('layouts.app')
@section('title', 'User Profile')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li><li class="breadcrumb-item active">{{ $user->name }}</li>@endsection
@section('page-actions')<a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card text-center py-4">
    <div class="card-body">
        <img src="{{ $user->avatar_url }}" class="rounded-circle mb-3" width="100" height="100" alt="">
        <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
        <p class="text-muted mb-2">{{ $user->email }}</p>
        @foreach($user->roles as $role)<span class="badge bg-primary me-1">{{ ucfirst($role->name) }}</span>@endforeach
        <hr>
        <div class="text-start">
            <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Phone</span><span class="small">{{ $user->phone ?? '—' }}</span></div>
            <div class="mb-2 d-flex justify-content-between"><span class="text-muted small">Status</span><span class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}-subtle text-{{ $user->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($user->status) }}</span></div>
            <div class="d-flex justify-content-between"><span class="text-muted small">Joined</span><span class="small">{{ $user->created_at->format('d M Y') }}</span></div>
        </div>
    </div>
</div>
</div></div>
@endsection
