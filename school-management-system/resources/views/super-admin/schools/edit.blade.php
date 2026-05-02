@extends('layouts.super-admin')
@section('title', 'Edit School')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('super-admin.schools.index') }}" class="text-decoration-none">Schools</a></li><li class="breadcrumb-item"><a href="{{ route('super-admin.schools.show', $school) }}" class="text-decoration-none">{{ $school->name }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card">
    <div class="card-header">Edit: {{ $school->name }}</div>
    <div class="card-body">
        <form action="{{ route('super-admin.schools.update', $school) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">School Name *</label><input type="text" name="name" class="form-control" value="{{ $school->name }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Motto</label><input type="text" name="motto" class="form-control" value="{{ $school->motto }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" value="{{ $school->email }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Phone *</label><input type="tel" name="phone" class="form-control" value="{{ $school->phone }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Website</label><input type="url" name="website" class="form-control" value="{{ $school->website }}"></div>
                <div class="col-12"><label class="form-label fw-semibold">Address *</label><textarea name="address" class="form-control" rows="2" required>{{ $school->address }}</textarea></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Currency</label>
                    <select name="currency" class="form-select">
                        @foreach(['UGX'=>'UGX — Uganda Shilling','KES'=>'KES — Kenya Shilling','TZS'=>'TZS — Tanzania Shilling','USD'=>'USD — US Dollar'] as $code=>$label)
                            <option value="{{ $code }}" {{ $school->currency===$code?'selected':''}}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Subscription Plan</label>
                    <select name="subscription_plan" class="form-select">
                        @foreach(['basic','standard','premium'] as $p)<option value="{{ $p }}" {{ $school->subscription_plan===$p?'selected':''}}>{{ ucfirst($p) }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['active','inactive','suspended'] as $s)<option value="{{ $s }}" {{ $school->status===$s?'selected':''}}>{{ ucfirst($s) }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12"><label class="form-label fw-semibold">Notes</label><textarea name="notes" class="form-control" rows="2">{{ $school->notes }}</textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Changes</button><a href="{{ route('super-admin.schools.show', $school) }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
