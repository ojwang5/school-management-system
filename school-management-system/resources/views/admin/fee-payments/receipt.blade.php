<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $feePayment->receipt_number }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <style>body{padding:20px;} @media print{.no-print{display:none;}}</style>
</head>
<body>
<div style="max-width:600px;margin:0 auto;border:2px solid #1e3a5f;padding:30px;border-radius:10px;">
    <div class="text-center mb-4">
        <h4 class="fw-bold" style="color:#1e3a5f;">{{ \App\Models\SchoolSetting::get()?->name ?? 'School Management System' }}</h4>
        <h5>PAYMENT RECEIPT</h5>
        <p class="text-muted">Receipt No: <strong>{{ $feePayment->receipt_number }}</strong></p>
        <hr>
    </div>
    <div class="row mb-3">
        <div class="col-6"><strong>Student:</strong> {{ $feePayment->student?->full_name }}<br><strong>ID:</strong> {{ $feePayment->student?->student_id }}</div>
        <div class="col-6"><strong>Term:</strong> {{ $feePayment->term?->name }}<br><strong>Date:</strong> {{ $feePayment->payment_date?->format('d M Y') }}</div>
    </div>
    <table class="table table-bordered mb-3">
        <tr><td><strong>Amount Due</strong></td><td class="text-end">UGX {{ number_format($feePayment->amount_due) }}</td></tr>
        <tr class="table-success"><td><strong>Amount Paid</strong></td><td class="text-end"><strong>UGX {{ number_format($feePayment->amount_paid) }}</strong></td></tr>
        <tr class="{{ $feePayment->balance > 0 ? 'table-danger' : '' }}"><td><strong>Balance</strong></td><td class="text-end">UGX {{ number_format($feePayment->balance) }}</td></tr>
    </table>
    <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_',' ',$feePayment->payment_method)) }}</p>
    @if($feePayment->transaction_reference)<p><strong>Transaction Ref:</strong> {{ $feePayment->transaction_reference }}</p>@endif
    <div class="mt-4 pt-3" style="border-top:1px solid #ddd;">
        <div class="row">
            <div class="col-6"><p class="mb-0 small">Received By: <strong>{{ $feePayment->receivedBy?->name }}</strong></p></div>
            <div class="col-6 text-end"><p class="mb-0 small text-muted">{{ \App\Models\SchoolSetting::get()?->phone }}</p></div>
        </div>
    </div>
    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-2"></i>Print Receipt</button>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
