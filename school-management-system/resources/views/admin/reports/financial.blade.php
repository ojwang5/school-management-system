@extends('layouts.app')
@section('title', 'Financial Report')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}" class="text-decoration-none">Reports</a></li><li class="breadcrumb-item active">Financial</li>@endsection
@section('content')
<div class="card mb-4">
    <div class="card-header">Filter</div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Term</label>
                <select name="term_id" class="form-select">
                    <option value="">All Terms</option>
                    @foreach($terms as $term)<option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-bar-chart me-2"></i>Generate</button>
                <a href="{{ route('admin.reports.financial') }}?{{ http_build_query(request()->all() + ['export' => 'pdf']) }}" class="btn btn-danger"><i class="bi bi-file-pdf me-2"></i>Export PDF</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-center p-4" style="background:linear-gradient(135deg,#065f46,#059669);color:#fff;"><h3 class="fw-bold">UGX {{ number_format($summary['total_collected']) }}</h3><small>Total Collected</small></div></div>
    <div class="col-md-4"><div class="card text-center p-4" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;"><h3 class="fw-bold">UGX {{ number_format($summary['total_due']) }}</h3><small>Total Due</small></div></div>
    <div class="col-md-4"><div class="card text-center p-4" style="background:linear-gradient(135deg,#7c2d12,#dc2626);color:#fff;"><h3 class="fw-bold">UGX {{ number_format($summary['total_balance']) }}</h3><small>Outstanding Balance</small></div></div>
</div>

@if($summary['by_method']->count())
<div class="card mb-4">
    <div class="card-header">Payment by Method</div>
    <div class="card-body p-0">
        <table class="table mb-0"><thead class="bg-light"><tr><th>Payment Method</th><th>Total Collected (UGX)</th></tr></thead>
        <tbody>
            @foreach($summary['by_method'] as $method => $amount)
            <tr><td>{{ ucfirst(str_replace('_',' ',$method)) }}</td><td class="fw-semibold text-success">{{ number_format($amount) }}</td></tr>
            @endforeach
        </tbody></table>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">Payment Records ({{ $payments->count() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="bg-light"><tr><th>Receipt</th><th>Student</th><th>Term</th><th>Due</th><th>Paid</th><th>Balance</th><th>Method</th><th>Date</th></tr></thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td><code>{{ $p->receipt_number }}</code></td>
                    <td>{{ $p->student?->full_name }}</td>
                    <td>{{ $p->term?->name }}</td>
                    <td>{{ number_format($p->amount_due) }}</td>
                    <td class="text-success fw-semibold">{{ number_format($p->amount_paid) }}</td>
                    <td class="{{ $p->balance > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($p->balance) }}</td>
                    <td>{{ ucfirst(str_replace('_',' ',$p->payment_method)) }}</td>
                    <td>{{ $p->payment_date?->format('d M Y') }}</td>
                </tr>
                @empty<tr><td colspan="8" class="text-center text-muted py-4">No payments found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
