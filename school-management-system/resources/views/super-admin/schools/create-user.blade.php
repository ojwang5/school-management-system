@extends('layouts.super-admin')
@section('title', 'Add User to '.$school->name)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('super-admin.schools.index') }}" class="text-decoration-none">Schools</a></li><li class="breadcrumb-item"><a href="{{ route('super-admin.schools.show', $school) }}" class="text-decoration-none">{{ $school->name }}</a></li><li class="breadcrumb-item active">Add User</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<div class="alert alert-info mb-4"><i class="bi bi-buildings me-2"></i>Adding user to: <strong>{{ $school->name }}</strong></div>
<div class="card">
    <div class="card-header">New School User</div>
    <div class="card-body">
        <form action="{{ route('super-admin.schools.store-user', $school) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Full Name *</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Phone</label><input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+256..."></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Role *</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select role</option>
                        @foreach($roles as $role)<option value="{{ $role->name }}" {{ old('role')===$role->name?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$role->name)) }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Password *</label><input type="password" name="password" class="form-control" required minlength="8"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Confirm Password *</label><input type="password" name="password_confirmation" class="form-control" required></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Add User</button><a href="{{ route('super-admin.schools.show', $school) }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div>
</div></div>
@endsection
