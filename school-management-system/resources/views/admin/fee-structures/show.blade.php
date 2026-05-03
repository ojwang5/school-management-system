@extends('layouts.app')
@section('title', 'Fee Structure: '.$feeStructure->name)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.fee-structures.index') }}" class="text-decoration-none">Fee Structures</a></li>
<li class="breadcrumb-item active">{{ $feeStructure->name }}</li>
@endsection
@section('page-actions')
<a href="{{ route('admin.fee-structures.edit', $feeStructure) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
<form action="{{ route('admin.fee-structures.destroy', $feeStructure) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this fee structure?')">
    @csrf @method('DELETE')
    <button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
</form>
@endsection
@section('content')
<div class="row justify-content-center">
<div class="col-md-7">
<div class="card">
    <div class="card-header">Fee Structure Details</div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Name</dt><dd class="col-sm-8">{{ $feeStructure->name }}</dd>
            <dt class="col-sm-4">Class</dt><dd class="col-sm-8">{{ $feeStructure->classLevel?->name }} {{ $feeStructure->classLevel?->stream }}</dd>
            <dt class="col-sm-4">Term</dt><dd class="col-sm-8">{{ $feeStructure->term?->name }} — {{ $feeStructure->term?->academicYear?->name }}</dd>
            <dt class="col-sm-4">Tuition Fee</dt><dd class="col-sm-8">UGX {{ number_format($feeStructure->tuition_fee) }}</dd>
            <dt class="col-sm-4">Boarding Fee</dt><dd class="col-sm-8">UGX {{ number_format($feeStructure->boarding_fee ?? 0) }}</dd>
            <dt class="col-sm-4">Activity Fee</dt><dd class="col-sm-8">UGX {{ number_format($feeStructure->activity_fee ?? 0) }}</dd>
            <dt class="col-sm-4">Exam Fee</dt><dd class="col-sm-8">UGX {{ number_format($feeStructure->exam_fee ?? 0) }}</dd>
            <dt class="col-sm-4 fw-bold">Total</dt><dd class="col-sm-8 fw-bold text-success fs-5">UGX {{ number_format($feeStructure->total ?? ($feeStructure->tuition_fee + ($feeStructure->boarding_fee ?? 0) + ($feeStructure->activity_fee ?? 0) + ($feeStructure->exam_fee ?? 0))) }}</dd>
        </dl>
    </div>
</div>
</div>
</div>
@endsection
