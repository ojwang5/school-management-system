@extends('layouts.app')
@section('title', 'Examinations')
@section('page-actions')<a href="{{ route('admin.exams.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Create Exam</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Exams</li>@endsection
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Name</th><th>Type</th><th>Term</th><th>Start Date</th><th>End Date</th><th>Total Marks</th><th>Pass Marks</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($exams as $exam)
                <tr>
                    <td class="fw-semibold">{{ $exam->name }}</td>
                    <td><span class="badge bg-warning text-dark">{{ strtoupper($exam->type) }}</span></td>
                    <td>{{ $exam->term?->name }}<br><small class="text-muted">{{ $exam->term?->academicYear?->name }}</small></td>
                    <td>{{ $exam->start_date?->format('d M Y') }}</td>
                    <td>{{ $exam->end_date?->format('d M Y') }}</td>
                    <td>{{ $exam->total_marks }}</td>
                    <td>{{ $exam->pass_marks }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.exams.show', $exam) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Delete exam?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="8" class="text-center text-muted py-5">No exams found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($exams->hasPages())<div class="card-footer">{{ $exams->links() }}</div>@endif
</div>
@endsection
