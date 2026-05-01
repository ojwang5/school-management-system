@extends('layouts.app')
@section('title', 'Fee Payments')
@section('page-actions')<a href="{{ route('admin.fee-payments.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Record Payment</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Payments</li>@endsection
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card text-center p-3" style="background:linear-gradient(135deg,#065f46,#059669);color:#fff;">
            <h3 class="fw-bold mb-0">UGX {{ number_format($totalCollected) }}</h3>
            <small>Total Collected</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-center p-3" style="background:linear-gradient(135deg,#7c2d12,#dc2626);color:#fff;">
            <h3 class="fw-bold mb-0">UGX {{ number_format($totalBalance) }}</h3>
            <small>Total Outstanding Balance</small>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search student or receipt..." value="{{ request('search') }}"></div>
            <div class="col-md-3"><select name="term_id" class="form-select form-select-sm"><option value="">All Terms</option>@foreach($terms as $term)<option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach</select></div>
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button><a href="{{ route('admin.fee-payments.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Receipt No.</th><th>Student</th><th>Term</th><th>Amount Due</th><th>Amount Paid</th><th>Balance</th><th>Method</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td><code>{{ $payment->receipt_number }}</code></td>
                    <td>{{ $payment->student?->full_name }}</td>
                    <td>{{ $payment->term?->name }}</td>
                    <td>{{ number_format($payment->amount_due) }}</td>
                    <td class="text-success fw-semibold">{{ number_format($payment->amount_paid) }}</td>
                    <td class="{{ $payment->balance > 0 ? 'text-danger' : 'text-success' }} fw-semibold">{{ number_format($payment->balance) }}</td>
                    <td>{{ ucfirst(str_replace('_',' ',$payment->payment_method)) }}</td>
                    <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.fee-payments.show', $payment) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.fee-payments.receipt', $payment) }}" class="btn btn-outline-success" target="_blank"><i class="bi bi-printer"></i></a>
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="9" class="text-center text-muted py-5">No payments found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($payments->hasPages())<div class="card-footer">{{ $payments->links() }}</div>@endif
</div>
@endsection
