@extends('layouts.app')
@section('title', 'Edit Term')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.terms.index') }}" class="text-decoration-none">Terms</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">Edit Term: {{ $term->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.terms.update', $term) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Academic Year *</label>
                <select name="academic_year_id" class="form-select" required>
                    @foreach($academicYears as $year)<option value="{{ $year->id }}" {{ $term->academic_year_id == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>@endforeach
                </select>
            </div>
            <div class="mb-3"><label class="form-label fw-semibold">Term Name *</label><input type="text" name="name" class="form-control" value="{{ $term->name }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Start Date *</label><input type="date" name="start_date" class="form-control" value="{{ $term->start_date?->format('Y-m-d') }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">End Date *</label><input type="date" name="end_date" class="form-control" value="{{ $term->end_date?->format('Y-m-d') }}" required></div>
            <div class="mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1" {{ $term->is_current ? 'checked' : '' }}><label class="form-check-label" for="is_current">Set as Current Term</label></div></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.terms.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
