@extends('layouts.app')
@section('title', 'Edit Academic Year')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.academic-years.index') }}" class="text-decoration-none">Academic Years</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">Edit: {{ $academicYear->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.academic-years.update', $academicYear) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Year Name *</label><input type="text" name="name" class="form-control" value="{{ $academicYear->name }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Start Date *</label><input type="date" name="start_date" class="form-control" value="{{ $academicYear->start_date?->format('Y-m-d') }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">End Date *</label><input type="date" name="end_date" class="form-control" value="{{ $academicYear->end_date?->format('Y-m-d') }}" required></div>
            <div class="mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1" {{ $academicYear->is_current ? 'checked' : '' }}><label class="form-check-label" for="is_current">Set as Current Year</label></div></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.academic-years.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
