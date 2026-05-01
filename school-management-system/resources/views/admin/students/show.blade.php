@extends('layouts.app')
@section('title', 'Student Profile')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}" class="text-decoration-none">Students</a></li>
<li class="breadcrumb-item active">{{ $student->full_name }}</li>
@endsection
@section('page-actions')
<a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
<form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete student?')">
    @csrf @method('DELETE')
    <button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i> Delete</button>
</form>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4 text-center">
            <div class="card-body py-4">
                <img src="{{ $student->photo_url }}" class="rounded-circle mb-3" width="100" height="100" alt="">
                <h5 class="fw-bold mb-1">{{ $student->full_name }}</h5>
                <p class="text-muted mb-2"><code>{{ $student->student_id }}</code></p>
                <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($student->status) }}</span>
                <hr>
                <div class="text-start">
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small">Gender</span>
                        <span class="small fw-semibold">{{ ucfirst($student->gender) }}</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small">Date of Birth</span>
                        <span class="small fw-semibold">{{ $student->date_of_birth?->format('d M Y') }}</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small">Nationality</span>
                        <span class="small fw-semibold">{{ $student->nationality }}</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small">Blood Group</span>
                        <span class="small fw-semibold">{{ $student->blood_group ?? 'Unknown' }}</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small">Current Class</span>
                        <span class="small fw-semibold">{{ $student->classes->first()?->full_name ?? '—' }}</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small">Admission Date</span>
                        <span class="small fw-semibold">{{ $student->admission_date?->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-people me-2"></i>Guardian Details</div>
            <div class="card-body">
                <p class="fw-semibold mb-1">{{ $student->guardian_name }}</p>
                <p class="text-muted mb-1 small">{{ ucfirst($student->guardian_relationship) }}</p>
                <p class="mb-1 small"><i class="bi bi-telephone me-1"></i>{{ $student->guardian_phone }}</p>
                @if($student->guardian_email)
                    <p class="mb-0 small"><i class="bi bi-envelope me-1"></i>{{ $student->guardian_email }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <ul class="nav nav-tabs mb-4" id="studentTab">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#payments">Payments</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#results">Exam Results</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#attendance">Attendance</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="payments">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <span>Fee Payments</span>
                        <a href="{{ route('admin.fee-payments.create') }}?student_id={{ $student->id }}" class="btn btn-sm btn-success"><i class="bi bi-plus me-1"></i>Record Payment</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light"><tr><th>Receipt</th><th>Term</th><th>Due</th><th>Paid</th><th>Balance</th><th>Method</th><th>Date</th></tr></thead>
                                <tbody>
                                    @forelse($student->feePayments as $payment)
                                    <tr>
                                        <td><code>{{ $payment->receipt_number }}</code></td>
                                        <td>{{ $payment->term?->name }}</td>
                                        <td>{{ number_format($payment->amount_due) }}</td>
                                        <td class="text-success fw-semibold">{{ number_format($payment->amount_paid) }}</td>
                                        <td class="{{ $payment->balance > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($payment->balance) }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                        <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center text-muted py-3">No payments recorded.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="results">
                <div class="card">
                    <div class="card-header">Exam Results</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light"><tr><th>Exam</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Remarks</th></tr></thead>
                                <tbody>
                                    @forelse($student->examResults as $result)
                                    <tr>
                                        <td>{{ $result->exam?->name }}</td>
                                        <td>{{ $result->subject?->name }}</td>
                                        <td>{{ $result->marks_obtained }}</td>
                                        <td><span class="badge bg-primary">{{ $result->grade }}</span></td>
                                        <td>{{ $result->remarks ?? '—' }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">No results recorded.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="attendance">
                <div class="card">
                    <div class="card-header">Attendance Record</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light"><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
                                <tbody>
                                    @forelse($student->attendances->take(20) as $att)
                                    <tr>
                                        <td>{{ $att->date?->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $att->status === 'present' ? 'success' : ($att->status === 'absent' ? 'danger' : 'warning') }}-subtle text-{{ $att->status === 'present' ? 'success' : ($att->status === 'absent' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($att->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $att->remarks ?? '—' }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">No attendance records.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
