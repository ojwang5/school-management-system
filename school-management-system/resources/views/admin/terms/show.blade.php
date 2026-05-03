@extends('layouts.app')
@section('title', $term->name)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.terms.index') }}" class="text-decoration-none">Terms</a></li>
<li class="breadcrumb-item active">{{ $term->name }}</li>
@endsection
@section('page-actions')
<a href="{{ route('admin.terms.edit', $term) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
<form action="{{ route('admin.terms.destroy', $term) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this term?')">
    @csrf @method('DELETE')
    <button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
</form>
@endsection
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
    <div class="card-header">Term Details</div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Name</dt><dd class="col-sm-8">{{ $term->name }}</dd>
            <dt class="col-sm-4">Academic Year</dt><dd class="col-sm-8">{{ $term->academicYear?->name }}</dd>
            <dt class="col-sm-4">Start Date</dt><dd class="col-sm-8">{{ $term->start_date?->format('d M Y') }}</dd>
            <dt class="col-sm-4">End Date</dt><dd class="col-sm-8">{{ $term->end_date?->format('d M Y') }}</dd>
            <dt class="col-sm-4">Status</dt>
            <dd class="col-sm-8">
                @if($term->is_current)
                    <span class="badge bg-success">Current Term</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </dd>
        </dl>
    </div>
</div>
</div>
</div>
@endsection
