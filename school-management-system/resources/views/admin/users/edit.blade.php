@extends('layouts.app')
@section('title', 'Edit User')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">Edit User: {{ $user->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Full Name *</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="tel" name="phone" class="form-control" value="{{ $user->phone }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select">
                    @foreach($roles as $role)<option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>@endforeach
                </select>
            </div>
            <div class="mb-3"><label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="mb-3"><label class="form-label fw-semibold">New Password <small class="text-muted">(leave blank to keep)</small></label><input type="password" name="password" class="form-control" minlength="8"></div>
            <div class="mb-4"><label class="form-label fw-semibold">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
