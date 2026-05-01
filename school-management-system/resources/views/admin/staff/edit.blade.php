@extends('layouts.app')
@section('title', 'Edit Staff')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}" class="text-decoration-none">Staff</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<form action="{{ route('admin.staff.update', $staff) }}" method="POST">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Edit Staff Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">First Name *</label><input type="text" name="first_name" class="form-control" value="{{ $staff->first_name }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Last Name *</label><input type="text" name="last_name" class="form-control" value="{{ $staff->last_name }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Phone *</label><input type="tel" name="phone" class="form-control" value="{{ $staff->phone }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Role</label>
                            <select name="role" class="form-select">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ $staff->user?->hasRole($role->name) ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Type</label>
                            <select name="type" class="form-select">
                                @foreach(['teacher','admin','bursar','support'] as $t)
                                    <option value="{{ $t }}" {{ $staff->type === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                @foreach(['active','inactive','on_leave'] as $s)
                                    <option value="{{ $s }}" {{ $staff->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Salary (UGX)</label><input type="number" name="salary" class="form-control" value="{{ $staff->salary }}"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Qualification</label><input type="text" name="qualification" class="form-control" value="{{ $staff->qualification }}"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bi bi-save me-2"></i>Save Changes</button>
                    <a href="{{ route('admin.staff.show', $staff) }}" class="btn btn-outline-secondary w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
