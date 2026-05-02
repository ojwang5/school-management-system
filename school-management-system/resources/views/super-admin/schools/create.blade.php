@extends('layouts.super-admin')
@section('title', 'Add New School')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('super-admin.schools.index') }}" class="text-decoration-none">Schools</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-9">
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-buildings me-2"></i>School Information</div>
    <div class="card-body">
        <form action="{{ route('super-admin.schools.store') }}" method="POST" id="createForm">
            @csrf
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">School Name *</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="e.g. Kampala Senior Secondary School"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Motto</label><input type="text" name="motto" class="form-control" value="{{ old('motto') }}" placeholder="e.g. Excellence in Education"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Phone *</label><input type="tel" name="phone" class="form-control" required value="{{ old('phone') }}" placeholder="+256..."></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Website</label><input type="url" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://..."></div>
                <div class="col-12"><label class="form-label fw-semibold">Address *</label><textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Currency</label>
                    <select name="currency" class="form-select">
                        <option value="UGX">UGX — Uganda Shilling</option>
                        <option value="KES">KES — Kenya Shilling</option>
                        <option value="TZS">TZS — Tanzania Shilling</option>
                        <option value="USD">USD — US Dollar</option>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Subscription Plan</label>
                    <select name="subscription_plan" class="form-select">
                        <option value="basic">Basic (Free)</option>
                        <option value="standard">Standard</option>
                        <option value="premium">Premium</option>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-12"><label class="form-label fw-semibold">Notes</label><textarea name="notes" class="form-control" rows="2" placeholder="Internal notes...">{{ old('notes') }}</textarea></div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-gear me-2"></i>School Administrator Account</div>
        <div class="card-body">
            <div class="alert alert-info mb-3"><i class="bi bi-info-circle me-2"></i>Create the first admin account for this school (Principal or Head Teacher).</div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Admin Full Name *</label><input type="text" name="admin_name" class="form-control" required value="{{ old('admin_name') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Admin Email *</label><input type="email" name="admin_email" class="form-control" required value="{{ old('admin_email') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Admin Phone</label><input type="tel" name="admin_phone" class="form-control" value="{{ old('admin_phone') }}" placeholder="+256..."></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Admin Role *</label>
                    <select name="admin_role" class="form-select" required>
                        <option value="principal">Principal</option>
                        <option value="headteacher">Head Teacher</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Password *</label><input type="password" name="admin_password" class="form-control" required minlength="8"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Confirm Password *</label><input type="password" name="admin_password_confirmation" class="form-control" required></div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 px-3 pb-3"><button type="submit" class="btn btn-primary" form="createForm"><i class="bi bi-buildings me-2"></i>Create School & Admin</button><a href="{{ route('super-admin.schools.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
</div></div>
@endsection
