@extends('layouts.app')
@section('title', 'Create Class')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}" class="text-decoration-none">Classes</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
    <div class="card-header">New Class</div>
    <div class="card-body">
        <form action="{{ route('admin.classes.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Class Name *</label><input type="text" name="name" class="form-control" placeholder="e.g. Senior 1, Form 2" required value="{{ old('name') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Stream</label><input type="text" name="stream" class="form-control" placeholder="e.g. A, B, Science" value="{{ old('stream') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Section</label><input type="text" name="section" class="form-control" placeholder="e.g. Arts, Commerce" value="{{ old('section') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Capacity</label><input type="number" name="capacity" class="form-control" value="{{ old('capacity', 40) }}" min="1"></div>
            <div class="mb-4"><label class="form-label fw-semibold">Class Teacher</label>
                <select name="class_teacher_id" class="form-select">
                    <option value="">Unassigned</option>
                    @foreach($teachers as $teacher)<option value="{{ $teacher->id }}" {{ old('class_teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>@endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-plus me-2"></i>Create Class</button>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
