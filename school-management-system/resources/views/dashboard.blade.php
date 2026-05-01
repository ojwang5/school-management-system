@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #1e3a5f, #2563eb);">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p>Total Students</p>
                    <h3>{{ number_format($stats['total_students']) }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-person-badge"></i></div>
            </div>
            <a href="{{ route('admin.students.index') }}" class="text-white-50 text-decoration-none" style="font-size:0.8rem;">
                View all → </a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #065f46, #059669);">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p>Total Staff</p>
                    <h3>{{ number_format($stats['total_staff']) }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-people"></i></div>
            </div>
            <a href="{{ route('admin.staff.index') }}" class="text-white-50 text-decoration-none" style="font-size:0.8rem;">
                View all →</a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #7c2d12, #ea580c);">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p>Total Revenue (UGX)</p>
                    <h3>{{ number_format($stats['total_revenue']) }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            </div>
            <a href="{{ route('admin.fee-payments.index') }}" class="text-white-50 text-decoration-none" style="font-size:0.8rem;">
                View payments →</a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6d28d9, #8b5cf6);">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p>Outstanding Balance</p>
                    <h3>{{ number_format($stats['pending_balance']) }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <a href="{{ route('admin.fee-payments.index') }}" class="text-white-50 text-decoration-none" style="font-size:0.8rem;">
                View details →</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-coin me-2 text-primary"></i>Recent Payments</span>
                <a href="{{ route('admin.fee-payments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentPayments->count())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Receipt</th>
                                <th>Student</th>
                                <th>Amount Paid</th>
                                <th>Balance</th>
                                <th>Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPayments as $payment)
                            <tr>
                                <td><code>{{ $payment->receipt_number }}</code></td>
                                <td>{{ $payment->student?->full_name }}</td>
                                <td class="fw-semibold text-success">UGX {{ number_format($payment->amount_paid) }}</td>
                                <td>
                                    @if($payment->balance > 0)
                                        <span class="text-danger">{{ number_format($payment->balance) }}</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success">Cleared</span>
                                    @endif
                                </td>
                                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-cash-stack" style="font-size:2.5rem;"></i>
                    <p class="mt-2 mb-0">No payments recorded yet.</p>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pencil-square me-2 text-warning"></i>Upcoming Exams</span>
                <a href="{{ route('admin.exams.index') }}" class="btn btn-sm btn-outline-warning">View All</a>
            </div>
            <div class="card-body p-0">
                @if($upcomingExams->count())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr><th>Exam</th><th>Type</th><th>Term</th><th>Start Date</th><th>End Date</th></tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingExams as $exam)
                            <tr>
                                <td class="fw-semibold">{{ $exam->name }}</td>
                                <td><span class="badge bg-warning text-dark">{{ strtoupper($exam->type) }}</span></td>
                                <td>{{ $exam->term?->name }}</td>
                                <td>{{ $exam->start_date?->format('d M Y') }}</td>
                                <td>{{ $exam->end_date?->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-calendar-x" style="font-size:2.5rem;"></i>
                    <p class="mt-2 mb-0">No upcoming exams.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-megaphone me-2 text-info"></i>Announcements</span>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-sm btn-outline-info">View All</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentAnnouncements as $announcement)
                <div class="list-group-item border-0 py-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold" style="font-size:0.875rem;">{{ $announcement->title }}</span>
                        <span class="badge bg-{{ $announcement->audience === 'all' ? 'primary' : 'secondary' }}-subtle text-{{ $announcement->audience === 'all' ? 'primary' : 'secondary' }}" style="font-size:0.7rem;">
                            {{ ucfirst($announcement->audience) }}
                        </span>
                    </div>
                    <p class="text-muted mb-1" style="font-size:0.8rem;">{{ Str::limit($announcement->content, 80) }}</p>
                    <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-megaphone" style="font-size:2.5rem;"></i>
                    <p class="mt-2 mb-0 small">No announcements yet.</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-lightning me-2 text-success"></i>Quick Actions</span>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.students.create') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-person-plus me-2"></i>Register Student
                    </a>
                    <a href="{{ route('admin.fee-payments.create') }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-cash me-2"></i>Record Payment
                    </a>
                    <a href="{{ route('admin.attendance.mark-students') }}" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-clipboard-check me-2"></i>Mark Attendance
                    </a>
                    <a href="{{ route('admin.exam-results.create') }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil me-2"></i>Enter Results
                    </a>
                    <a href="{{ route('admin.announcements.create') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-megaphone me-2"></i>Post Announcement
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
