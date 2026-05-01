@extends('layouts.app')
@section('title', 'Fee Structures')
@section('page-actions')<a href="{{ route('admin.fee-structures.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Add Structure</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Fee Structures</li>@endsection
@section('content')
<div class="card"><div class="card-body p-0">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="bg-light"><tr><th>Name</th><th>Class</th><th>Term</th><th>Tuition</th><th>Boarding</th><th>Other</th><th>Total</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($feeStructures as $fs)
            <tr>
                <td class="fw-semibold">{{ $fs->name }}</td>
                <td>{{ $fs->classLevel?->full_name }}</td>
                <td>{{ $fs->term?->name }}</td>
                <td>{{ number_format($fs->tuition_fee) }}</td>
                <td>{{ number_format($fs->boarding_fee) }}</td>
                <td>{{ number_format($fs->exam_fee + $fs->activity_fee + $fs->library_fee + $fs->other_fees) }}</td>
                <td class="fw-bold text-primary">UGX {{ number_format($fs->total) }}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.fee-structures.edit', $fs) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.fee-structures.destroy', $fs) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </div>
                </td>
            </tr>
            @empty<tr><td colspan="8" class="text-center text-muted py-5">No fee structures defined.</td></tr>@endforelse
        </tbody>
    </table></div>
</div></div>
@endsection
