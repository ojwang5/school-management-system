@extends('layouts.app')
@section('title', 'Payment Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.fee-payments.index') }}" class="text-decoration-none">Payments</a></li><li class="breadcrumb-item active">{{ $feePayment->receipt_number }}</li>@endsection
@section('page-actions')<a href="{{ route('admin.fee-payments.receipt', $feePayment) }}" class="btn btn-primary btn-sm" target="_blank"><i class="bi bi-printer me-1"></i> Print Receipt</a>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Payment Record</span>
        <code>{{ $feePayment->receipt_number }}</code>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><label class="text-muted small">Student</label><p class="fw-semibold mb-0">{{ $feePayment->student?->full_name }}</p><small class="text-muted">{{ $feePayment->student?->student_id }}</small></div>
            <div class="col-md-6"><label class="text-muted small">Term</label><p class="fw-semibold mb-0">{{ $feePayment->term?->name }}</p><small class="text-muted">{{ $feePayment->term?->academicYear?->name }}</small></div>
            <div class="col-md-4"><label class="text-muted small">Amount Due</label><p class="fw-semibold mb-0">UGX {{ number_format($feePayment->amount_due) }}</p></div>
            <div class="col-md-4"><label class="text-muted small">Amount Paid</label><p class="fw-semibold mb-0 text-success">UGX {{ number_format($feePayment->amount_paid) }}</p></div>
            <div class="col-md-4"><label class="text-muted small">Balance</label><p class="fw-semibold mb-0 {{ $feePayment->balance > 0 ? 'text-danger' : 'text-success' }}">UGX {{ number_format($feePayment->balance) }}</p></div>
            <div class="col-md-6"><label class="text-muted small">Payment Method</label><p class="fw-semibold mb-0">{{ ucfirst(str_replace('_',' ',$feePayment->payment_method)) }}</p></div>
            <div class="col-md-6"><label class="text-muted small">Payment Date</label><p class="fw-semibold mb-0">{{ $feePayment->payment_date?->format('d M Y') }}</p></div>
            @if($feePayment->transaction_reference)<div class="col-md-6"><label class="text-muted small">Transaction Reference</label><p class="fw-semibold mb-0"><code>{{ $feePayment->transaction_reference }}</code></p></div>@endif
            @if($feePayment->notes)<div class="col-12"><label class="text-muted small">Notes</label><p class="mb-0">{{ $feePayment->notes }}</p></div>@endif
            <div class="col-12"><label class="text-muted small">Received By</label><p class="fw-semibold mb-0">{{ $feePayment->receivedBy?->name }}</p></div>
        </div>
    </div>
</div>
</div></div>
@endsection
