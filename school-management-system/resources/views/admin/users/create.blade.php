@extends('layouts.app')
@section('title', 'Create User')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">New System User</div>
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Full Name *</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+256..."></div>
            <div class="mb-3"><label class="form-label fw-semibold">Role *</label>
                <select name="role" class="form-select" required>
                    <option value="">Select role</option>
                    @foreach($roles as $role)<option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>@endforeach
                </select>
            </div>
            <div class="mb-3"><label class="form-label fw-semibold">Password *</label><input type="password" name="password" class="form-control" required minlength="8"></div>
            <div class="mb-4"><label class="form-label fw-semibold">Confirm Password *</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Create User</button><a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
