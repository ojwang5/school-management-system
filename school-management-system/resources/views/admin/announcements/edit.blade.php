@extends('layouts.app')
@section('title', 'Edit Announcement')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.announcements.index') }}" class="text-decoration-none">Announcements</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card">
    <div class="card-header">Edit Announcement</div>
    <div class="card-body">
        <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Title *</label><input type="text" name="title" class="form-control" value="{{ $announcement->title }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Content *</label><textarea name="content" class="form-control" rows="6" required>{{ $announcement->content }}</textarea></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Audience</label>
                    <select name="audience" class="form-select">
                        @foreach(['all','students','staff','parents'] as $a)<option value="{{ $a }}" {{ $announcement->audience === $a ? 'selected' : '' }}>{{ ucfirst($a) }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ $announcement->is_published ? 'checked' : '' }}><label class="form-check-label fw-semibold" for="is_published">Published</label></div></div>
            </div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
