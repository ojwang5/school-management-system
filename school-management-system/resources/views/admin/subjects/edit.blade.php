@extends('layouts.app')
@section('title', 'Edit Subject')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">Subjects</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">Edit Subject: {{ $subject->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Subject Name *</label><input type="text" name="name" class="form-control" value="{{ $subject->name }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Subject Code *</label><input type="text" name="code" class="form-control" value="{{ $subject->code }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Description</label><textarea name="description" class="form-control" rows="3">{{ $subject->description }}</textarea></div>
            <div class="mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_elective" id="is_elective" value="1" {{ $subject->is_elective ? 'checked' : '' }}><label class="form-check-label" for="is_elective">Elective Subject</label></div></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
