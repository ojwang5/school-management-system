@extends('layouts.app')
@section('title', 'Add Subject')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">Subjects</a></li><li class="breadcrumb-item active">Add</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card">
    <div class="card-header">New Subject</div>
    <div class="card-body">
        <form action="{{ route('admin.subjects.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Subject Name *</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Subject Code *</label><input type="text" name="code" class="form-control" required value="{{ old('code') }}" placeholder="e.g. MATH101"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
            <div class="mb-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_elective" id="is_elective" value="1" {{ old('is_elective') ? 'checked' : '' }}><label class="form-check-label" for="is_elective">Elective Subject</label></div></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-plus me-2"></i>Add Subject</button><a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
