@extends('layouts.app')
@section('title', 'Academic Years')
@section('page-actions')<a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Add Year</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Academic Years</li>@endsection
@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Name</th><th>Start Date</th><th>End Date</th><th>Terms</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($academicYears as $year)
                <tr>
                    <td class="fw-semibold">{{ $year->name }}</td>
                    <td>{{ $year->start_date?->format('d M Y') }}</td>
                    <td>{{ $year->end_date?->format('d M Y') }}</td>
                    <td>{{ $year->terms->count() }}</td>
                    <td>@if($year->is_current)<span class="badge bg-success">Current</span>@else<span class="badge bg-secondary">Past</span>@endif</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.academic-years.show', $year) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.academic-years.edit', $year) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.academic-years.destroy', $year) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-5">No academic years found.</td></tr>@endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
