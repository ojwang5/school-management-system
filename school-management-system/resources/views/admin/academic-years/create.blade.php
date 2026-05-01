@extends('layouts.app')
@section('title', 'Add Academic Year')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.academic-years.index') }}" class="text-decoration-none">Academic Years</a></li><li class="breadcrumb-item active">Add</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">New Academic Year</div>
    <div class="card-body">
        <form action="{{ route('admin.academic-years.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Year Name *</label><input type="text" name="name" class="form-control" placeholder="e.g. 2024-2025" required value="{{ old('name') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Start Date *</label><input type="date" name="start_date" class="form-control" required value="{{ old('start_date') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">End Date *</label><input type="date" name="end_date" class="form-control" required value="{{ old('end_date') }}"></div>
            <div class="mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1"><label class="form-check-label" for="is_current">Set as Current Year</label></div></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-plus me-2"></i>Create</button><a href="{{ route('admin.academic-years.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
