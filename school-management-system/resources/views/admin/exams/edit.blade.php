@extends('layouts.app')
@section('title', 'Edit Exam')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exams.index') }}" class="text-decoration-none">Exams</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card">
    <div class="card-header">Edit: {{ $exam->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.exams.update', $exam) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">Exam Name *</label><input type="text" name="name" class="form-control" value="{{ $exam->name }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Exam Type *</label>
                    <select name="type" class="form-select" required>
                        @foreach(['cat','midterm','final','mock','national'] as $t)
                            <option value="{{ $t }}" {{ $exam->type === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Total Marks</label><input type="number" name="total_marks" class="form-control" value="{{ $exam->total_marks }}"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Start Date *</label><input type="date" name="start_date" class="form-control" value="{{ $exam->start_date?->format('Y-m-d') }}" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">End Date *</label><input type="date" name="end_date" class="form-control" value="{{ $exam->end_date?->format('Y-m-d') }}" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Pass Marks</label><input type="number" name="pass_marks" class="form-control" value="{{ $exam->pass_marks }}"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.exams.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
