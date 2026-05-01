@extends('layouts.app')
@section('title', 'Create Fee Structure')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.fee-structures.index') }}" class="text-decoration-none">Fee Structures</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card">
    <div class="card-header">New Fee Structure</div>
    <div class="card-body">
        <form action="{{ route('admin.fee-structures.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">Structure Name *</label><input type="text" name="name" class="form-control" placeholder="e.g. Senior 1 Term 1 Fees" required value="{{ old('name') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Class *</label>
                    <select name="class_level_id" class="form-select" required>
                        <option value="">Select class</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->full_name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Term *</label>
                    <select name="term_id" class="form-select" required>
                        <option value="">Select term</option>
                        @foreach($terms as $term)<option value="{{ $term->id }}" {{ $term->is_current ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tuition Fee (UGX) *</label><input type="number" name="tuition_fee" class="form-control" value="{{ old('tuition_fee', 0) }}" min="0" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Boarding Fee (UGX)</label><input type="number" name="boarding_fee" class="form-control" value="{{ old('boarding_fee', 0) }}" min="0"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Activity Fee (UGX)</label><input type="number" name="activity_fee" class="form-control" value="{{ old('activity_fee', 0) }}" min="0"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Exam Fee (UGX)</label><input type="number" name="exam_fee" class="form-control" value="{{ old('exam_fee', 0) }}" min="0"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Library Fee (UGX)</label><input type="number" name="library_fee" class="form-control" value="{{ old('library_fee', 0) }}" min="0"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Other Fees (UGX)</label><input type="number" name="other_fees" class="form-control" value="{{ old('other_fees', 0) }}" min="0"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-plus me-2"></i>Create</button><a href="{{ route('admin.fee-structures.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
