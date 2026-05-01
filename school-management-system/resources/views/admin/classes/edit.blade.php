@extends('layouts.app')
@section('title', 'Edit Class')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}" class="text-decoration-none">Classes</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
    <div class="card-header">Edit Class: {{ $class->full_name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.classes.update', $class) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Class Name *</label><input type="text" name="name" class="form-control" value="{{ $class->name }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Stream</label><input type="text" name="stream" class="form-control" value="{{ $class->stream }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Section</label><input type="text" name="section" class="form-control" value="{{ $class->section }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Capacity</label><input type="number" name="capacity" class="form-control" value="{{ $class->capacity }}" min="1"></div>
            <div class="mb-4"><label class="form-label fw-semibold">Class Teacher</label>
                <select name="class_teacher_id" class="form-select">
                    <option value="">Unassigned</option>
                    @foreach($teachers as $teacher)<option value="{{ $teacher->id }}" {{ $class->class_teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>@endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button>
                <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
