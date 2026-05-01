@extends('layouts.app')
@section('title', 'System Settings')
@section('breadcrumb')<li class="breadcrumb-item active">Settings</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card">
    <div class="card-header"><i class="bi bi-gear me-2"></i>School Information</div>
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">School Name *</label><input type="text" name="name" class="form-control" value="{{ $setting->name }}" required placeholder="e.g. Kampala Senior Secondary School"></div>
                <div class="col-12"><label class="form-label fw-semibold">School Motto</label><input type="text" name="motto" class="form-control" value="{{ $setting->motto }}" placeholder="e.g. Knowledge, Excellence, Service"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" value="{{ $setting->email }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Phone *</label><input type="tel" name="phone" class="form-control" value="{{ $setting->phone }}" required placeholder="+256..."></div>
                <div class="col-12"><label class="form-label fw-semibold">Address *</label><textarea name="address" class="form-control" rows="2" required>{{ $setting->address }}</textarea></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Website</label><input type="url" name="website" class="form-control" value="{{ $setting->website }}" placeholder="https://..."></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Currency</label>
                    <select name="currency" class="form-select">
                        <option value="UGX" {{ $setting->currency === 'UGX' ? 'selected' : '' }}>UGX (Uganda Shilling)</option>
                        <option value="KES" {{ $setting->currency === 'KES' ? 'selected' : '' }}>KES (Kenya Shilling)</option>
                        <option value="TZS" {{ $setting->currency === 'TZS' ? 'selected' : '' }}>TZS (Tanzania Shilling)</option>
                        <option value="USD" {{ $setting->currency === 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                    </select>
                </div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Settings</button></div>
        </form>
    </div>
</div></div></div>
@endsection
