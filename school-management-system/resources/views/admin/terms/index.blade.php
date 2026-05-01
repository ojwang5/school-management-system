@extends('layouts.app')
@section('title', 'Terms')
@section('page-actions')<a href="{{ route('admin.terms.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Add Term</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Terms</li>@endsection
@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Term</th><th>Academic Year</th><th>Start Date</th><th>End Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($terms as $term)
                <tr>
                    <td class="fw-semibold">{{ $term->name }}</td>
                    <td>{{ $term->academicYear?->name }}</td>
                    <td>{{ $term->start_date?->format('d M Y') }}</td>
                    <td>{{ $term->end_date?->format('d M Y') }}</td>
                    <td>@if($term->is_current)<span class="badge bg-success">Current</span>@else<span class="badge bg-secondary">Past</span>@endif</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.terms.edit', $term) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.terms.destroy', $term) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-5">No terms found.</td></tr>@endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
