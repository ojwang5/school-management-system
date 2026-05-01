@extends('layouts.app')
@section('title', 'Edit Payment')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.fee-payments.index') }}" class="text-decoration-none">Payments</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card">
    <div class="card-header">Edit Payment: {{ $feePayment->receipt_number }}</div>
    <div class="card-body">
        <form action="{{ route('admin.fee-payments.update', $feePayment) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Student *</label>
                    <select name="student_id" class="form-select" required>
                        @foreach($students as $student)<option value="{{ $student->id }}" {{ $feePayment->student_id == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->student_id }})</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Term *</label>
                    <select name="term_id" class="form-select" required>
                        @foreach($terms as $term)<option value="{{ $term->id }}" {{ $feePayment->term_id == $term->id ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Amount Due (UGX) *</label><input type="number" name="amount_due" class="form-control" value="{{ $feePayment->amount_due }}" required min="0"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Amount Paid (UGX) *</label><input type="number" name="amount_paid" class="form-control" value="{{ $feePayment->amount_paid }}" required min="0"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Payment Method *</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="cash" {{ $feePayment->payment_method === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="mtn_mobile_money" {{ $feePayment->payment_method === 'mtn_mobile_money' ? 'selected' : '' }}>MTN Mobile Money</option>
                        <option value="airtel_money" {{ $feePayment->payment_method === 'airtel_money' ? 'selected' : '' }}>Airtel Money</option>
                        <option value="bank" {{ $feePayment->payment_method === 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="other" {{ $feePayment->payment_method === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Payment Date *</label><input type="date" name="payment_date" class="form-control" value="{{ $feePayment->payment_date?->format('Y-m-d') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Transaction Reference</label><input type="text" name="transaction_reference" class="form-control" value="{{ $feePayment->transaction_reference }}"></div>
                <div class="col-12"><label class="form-label fw-semibold">Notes</label><textarea name="notes" class="form-control" rows="2">{{ $feePayment->notes }}</textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Changes</button><a href="{{ route('admin.fee-payments.show', $feePayment) }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
