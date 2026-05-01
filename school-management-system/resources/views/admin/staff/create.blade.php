@extends('layouts.app')
@section('title', 'Add Staff Member')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}" class="text-decoration-none">Staff</a></li>
<li class="breadcrumb-item active">Add New</li>
@endsection
@section('content')
<form action="{{ route('admin.staff.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Personal & Employment Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">First Name *</label><input type="text" name="first_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Last Name *</label><input type="text" name="last_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Phone *</label><input type="tel" name="phone" class="form-control" placeholder="+256..." required></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Gender *</label>
                            <select name="gender" class="form-select" required>
                                <option value="male">Male</option><option value="female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Staff Type *</label>
                            <select name="type" class="form-select" required>
                                @foreach(['teacher','admin','bursar','support'] as $t)
                                    <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">System Role *</label>
                            <select name="role" class="form-select" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Date of Birth</label><input type="date" name="date_of_birth" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Joining Date *</label><input type="date" name="joining_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Salary (UGX)</label><input type="number" name="salary" class="form-control" step="1000"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Qualification</label><input type="text" name="qualification" class="form-control" placeholder="e.g. B.Ed, M.Sc"></div>
                        <div class="col-12"><label class="form-label fw-semibold">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info small mb-3"><i class="bi bi-info-circle me-1"></i>Default password: <strong>password123</strong>. User must change on first login.</div>
                    <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bi bi-person-plus me-2"></i>Add Staff Member</button>
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
