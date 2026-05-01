@extends('layouts.app')
@section('title', 'New Announcement')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.announcements.index') }}" class="text-decoration-none">Announcements</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card">
    <div class="card-header">Post Announcement</div>
    <div class="card-body">
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Title *</label><input type="text" name="title" class="form-control" placeholder="Announcement title..." required value="{{ old('title') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Content *</label><textarea name="content" class="form-control" rows="6" placeholder="Write your announcement..." required>{{ old('content') }}</textarea></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Audience *</label>
                    <select name="audience" class="form-select" required>
                        <option value="all">All (Students, Staff, Parents)</option>
                        <option value="students">Students Only</option>
                        <option value="staff">Staff Only</option>
                        <option value="parents">Parents Only</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" checked><label class="form-check-label fw-semibold" for="is_published">Publish Immediately</label></div></div>
            </div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-megaphone me-2"></i>Post Announcement</button><a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
