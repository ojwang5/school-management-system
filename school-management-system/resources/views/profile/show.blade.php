@extends('layouts.app')
@section('title', 'My Profile')
@section('breadcrumb')<li class="breadcrumb-item active">Profile</li>@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center py-4">
            <div class="card-body">
                <img src="{{ $user->avatar_url }}" class="rounded-circle mb-3" width="100" height="100" alt="">
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                @foreach($user->roles as $role)<span class="badge bg-primary me-1">{{ ucfirst($role->name) }}</span>@endforeach
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">Update Profile</div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Full Name *</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Phone</label><input type="tel" name="phone" class="form-control" value="{{ $user->phone }}" placeholder="+256..."></div>
                    </div>
                    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update Profile</button></div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Change Password</div>
            <div class="card-body">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-semibold">Current Password *</label><input type="password" name="current_password" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">New Password *</label><input type="password" name="password" class="form-control" required minlength="8"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Confirm New Password *</label><input type="password" name="password_confirmation" class="form-control" required></div>
                    </div>
                    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-shield-lock me-2"></i>Change Password</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
