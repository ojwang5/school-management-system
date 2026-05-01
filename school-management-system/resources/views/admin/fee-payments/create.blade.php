@extends('layouts.app')
@section('title', 'Record Payment')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.fee-payments.index') }}" class="text-decoration-none">Payments</a></li><li class="breadcrumb-item active">Record</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card">
    <div class="card-header">New Fee Payment</div>
    <div class="card-body">
        <form action="{{ route('admin.fee-payments.store') }}" method="POST" id="paymentForm">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Student *</label>
                    <select name="student_id" class="form-select" id="studentSelect" required>
                        <option value="">Select student</option>
                        @foreach($students as $student)<option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->student_id }})</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Term *</label>
                    <select name="term_id" class="form-select" id="termSelect" required>
                        <option value="">Select term</option>
                        @foreach($terms as $term)<option value="{{ $term->id }}" {{ $term->is_current ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Amount Due (UGX) *</label>
                    <input type="number" name="amount_due" id="amountDue" class="form-control" required min="0" value="{{ old('amount_due') }}">
                    <small class="text-muted">Auto-filled from fee structure</small>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Amount Paid (UGX) *</label>
                    <input type="number" name="amount_paid" id="amountPaid" class="form-control" required min="0" value="{{ old('amount_paid') }}" oninput="calcBalance()">
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Balance</label>
                    <input type="text" id="balanceDisplay" class="form-control" readonly placeholder="Auto-calculated">
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Payment Method *</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="cash">Cash</option>
                        <option value="mtn_mobile_money">MTN Mobile Money</option>
                        <option value="airtel_money">Airtel Money</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Transaction Reference</label><input type="text" name="transaction_reference" class="form-control" value="{{ old('transaction_reference') }}" placeholder="Mobile money ref, etc."></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Payment Date *</label><input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required></div>
                <div class="col-12"><label class="form-label fw-semibold">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Record Payment</button><a href="{{ route('admin.fee-payments.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
@push('scripts')
<script>
function calcBalance() {
    const due = parseFloat(document.getElementById('amountDue').value) || 0;
    const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const balance = Math.max(0, due - paid);
    document.getElementById('balanceDisplay').value = 'UGX ' + balance.toLocaleString();
}
function loadFeeStructure() {
    const studentId = document.getElementById('studentSelect').value;
    const termId = document.getElementById('termSelect').value;
    if (!studentId || !termId) return;
    fetch(`{{ route('admin.fee-payments.get-fee-structure') }}?student_id=${studentId}&term_id=${termId}`)
        .then(r => r.json())
        .then(data => {
            if (data.total) {
                document.getElementById('amountDue').value = data.total;
                calcBalance();
            }
        });
}
document.getElementById('studentSelect').addEventListener('change', loadFeeStructure);
document.getElementById('termSelect').addEventListener('change', loadFeeStructure);
document.getElementById('amountDue').addEventListener('input', calcBalance);
</script>
@endpush
