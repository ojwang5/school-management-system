@extends('layouts.app')
@section('title', 'Reports & Analytics')
@section('breadcrumb')<li class="breadcrumb-item active">Reports</li>@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="display-4 text-success mb-3"><i class="bi bi-cash-coin"></i></div>
                <h5 class="fw-bold">Financial Report</h5>
                <p class="text-muted">View fee collections, balances, and payment summaries by term.</p>
                <a href="{{ route('admin.reports.financial') }}" class="btn btn-success">Generate Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="display-4 text-info mb-3"><i class="bi bi-clipboard-check"></i></div>
                <h5 class="fw-bold">Attendance Report</h5>
                <p class="text-muted">Analyze student attendance rates, absenteeism, and trends by term.</p>
                <a href="{{ route('admin.reports.attendance') }}" class="btn btn-info text-white">Generate Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="display-4 text-warning mb-3"><i class="bi bi-graph-up"></i></div>
                <h5 class="fw-bold">Performance Report</h5>
                <p class="text-muted">Analyze student exam performance, grade distribution, and rankings.</p>
                <a href="{{ route('admin.reports.performance') }}" class="btn btn-warning">Generate Report</a>
            </div>
        </div>
    </div>
</div>
@endsection
