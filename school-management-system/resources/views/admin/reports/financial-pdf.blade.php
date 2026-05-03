<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
h2 { text-align: center; margin-bottom: 4px; }
p.subtitle { text-align: center; color: #555; margin: 0 0 16px; }
table { width: 100%; border-collapse: collapse; }
th { background: #1e3a5f; color: #fff; padding: 6px 8px; text-align: left; }
td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
tr:nth-child(even) td { background: #f8fafc; }
.summary { margin-top: 20px; }
.summary table { width: 280px; float: right; }
.summary td { font-weight: bold; }
</style>
</head>
<body>
<h2>Financial Report</h2>
<p class="subtitle">Generated: {{ now()->format('d M Y, H:i') }}</p>
<table>
    <thead><tr><th>Receipt</th><th>Student</th><th>Term</th><th>Amount Due</th><th>Paid</th><th>Balance</th><th>Method</th><th>Date</th></tr></thead>
    <tbody>
    @foreach($payments as $p)
    <tr>
        <td>{{ $p->receipt_number }}</td>
        <td>{{ $p->student?->full_name }}</td>
        <td>{{ $p->term?->name }}</td>
        <td>{{ number_format($p->amount_due) }}</td>
        <td>{{ number_format($p->amount_paid) }}</td>
        <td>{{ number_format($p->balance) }}</td>
        <td>{{ ucfirst($p->payment_method) }}</td>
        <td>{{ $p->payment_date?->format('d/m/Y') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
<div class="summary">
    <table>
        <tr><td>Total Collected:</td><td>UGX {{ number_format($summary['total_collected']) }}</td></tr>
        <tr><td>Total Due:</td><td>UGX {{ number_format($summary['total_due']) }}</td></tr>
        <tr><td>Outstanding Balance:</td><td>UGX {{ number_format($summary['total_balance']) }}</td></tr>
    </table>
</div>
</body>
</html>
