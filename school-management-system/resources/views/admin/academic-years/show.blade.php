@extends('layouts.app')
@section('title', 'Academic Year')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.academic-years.index') }}" class="text-decoration-none">Academic Years</a></li><li class="breadcrumb-item active">{{ $academicYear->name }}</li>@endsection
@section('page-actions')<a href="{{ route('admin.academic-years.edit', $academicYear) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4"><div class="card text-center py-4"><div class="card-body"><div class="display-5 text-primary mb-2"><i class="bi bi-calendar3"></i></div><h5 class="fw-bold">{{ $academicYear->name }}</h5><p class="text-muted">{{ $academicYear->start_date?->format('d M Y') }} — {{ $academicYear->end_date?->format('d M Y') }}</p>@if($academicYear->is_current)<span class="badge bg-success">Current Year</span>@endif</div></div></div>
    <div class="col-md-8"><div class="card">
        <div class="card-header d-flex justify-content-between"><span>Terms</span><a href="{{ route('admin.terms.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus me-1"></i>Add Term</a></div>
        <div class="card-body p-0">
            <table class="table mb-0"><thead class="bg-light"><tr><th>Term</th><th>Start</th><th>End</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($academicYear->terms as $term)
                <tr><td class="fw-semibold">{{ $term->name }}</td><td>{{ $term->start_date?->format('d M Y') }}</td><td>{{ $term->end_date?->format('d M Y') }}</td><td>@if($term->is_current)<span class="badge bg-success">Current</span>@else<span class="badge bg-secondary">Past</span>@endif</td></tr>
                @empty<tr><td colspan="4" class="text-center text-muted py-3">No terms added yet.</td></tr>@endforelse
            </tbody></table>
        </div>
    </div></div>
</div>
@endsection
