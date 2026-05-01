@extends('layouts.app')
@section('title', 'Classes')
@section('page-actions')
<a href="{{ route('admin.classes.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Add Class</a>
@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Classes</li>@endsection
@section('content')
<div class="row g-3">
    @forelse($classes as $class)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $class->full_name }}</h6>
                        <small class="text-muted">Capacity: {{ $class->capacity }} students</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">{{ $class->students->count() }} Students</span>
                </div>
                @if($class->classTeacher)
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-person-circle text-muted"></i>
                    <small>Class Teacher: <strong>{{ $class->classTeacher->name }}</strong></small>
                </div>
                @endif
                <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-outline-primary btn-sm flex-grow-1"><i class="bi bi-eye me-1"></i>View</a>
                    <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" onsubmit="return confirm('Delete class?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card text-center py-5"><div class="card-body text-muted"><i class="bi bi-building" style="font-size:3rem;"></i><p class="mt-3">No classes created yet.</p></div></div></div>
    @endforelse
</div>
@endsection
