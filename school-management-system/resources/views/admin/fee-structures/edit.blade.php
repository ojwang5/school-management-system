@extends('layouts.app')
@section('title', 'Edit Fee Structure')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.fee-structures.index') }}" class="text-decoration-none">Fee Structures</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card">
    <div class="card-header">Edit: {{ $feeStructure->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.fee-structures.update', $feeStructure) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12"><label class="form-label fw-semibold">Name *</label><input type="text" name="name" class="form-control" value="{{ $feeStructure->name }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tuition Fee *</label><input type="number" name="tuition_fee" class="form-control" value="{{ $feeStructure->tuition_fee }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Boarding Fee</label><input type="number" name="boarding_fee" class="form-control" value="{{ $feeStructure->boarding_fee }}"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Activity Fee</label><input type="number" name="activity_fee" class="form-control" value="{{ $feeStructure->activity_fee }}"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Exam Fee</label><input type="number" name="exam_fee" class="form-control" value="{{ $feeStructure->exam_fee }}"></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Library Fee</label><input type="number" name="library_fee" class="form-control" value="{{ $feeStructure->library_fee }}"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Other Fees</label><input type="number" name="other_fees" class="form-control" value="{{ $feeStructure->other_fees }}"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.fee-structures.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
