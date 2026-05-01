@extends('layouts.app')
@section('title', 'Create Exam')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exams.index') }}" class="text-decoration-none">Exams</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card">
    <div class="card-header">New Examination</div>
    <div class="card-body">
        <form action="{{ route('admin.exams.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">Exam Name *</label><input type="text" name="name" class="form-control" placeholder="e.g. Term 1 Final Exam" required value="{{ old('name') }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Exam Type *</label>
                    <select name="type" class="form-select" required>
                        @foreach(['cat'=>'CAT','midterm'=>'Mid-Term','final'=>'Final','mock'=>'Mock','national'=>'National'] as $val => $label)
                            <option value="{{ $val }}" {{ old('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Academic Year *</label>
                    <select name="academic_year_id" class="form-select" required>
                        @foreach($academicYears as $year)<option value="{{ $year->id }}" {{ $year->is_current ? 'selected' : '' }}>{{ $year->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Term *</label>
                    <select name="term_id" class="form-select" required>
                        @foreach($terms as $term)<option value="{{ $term->id }}" {{ $term->is_current ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Total Marks</label><input type="number" name="total_marks" class="form-control" value="{{ old('total_marks', 100) }}" min="1"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Start Date *</label><input type="date" name="start_date" class="form-control" required value="{{ old('start_date') }}"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">End Date *</label><input type="date" name="end_date" class="form-control" required value="{{ old('end_date') }}"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Pass Marks</label><input type="number" name="pass_marks" class="form-control" value="{{ old('pass_marks', 50) }}" min="1"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-plus me-2"></i>Create Exam</button><a href="{{ route('admin.exams.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
