@extends('layouts.app')
@section('title', 'Announcement')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.announcements.index') }}" class="text-decoration-none">Announcements</a></li><li class="breadcrumb-item active">View</li>@endsection
@section('page-actions')
<a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>{{ $announcement->title }}</span>
        <span class="badge bg-primary">{{ ucfirst($announcement->audience) }}</span>
    </div>
    <div class="card-body">
        <div class="mb-3 text-muted small d-flex gap-3">
            <span><i class="bi bi-person me-1"></i>{{ $announcement->creator?->name }}</span>
            <span><i class="bi bi-calendar me-1"></i>{{ $announcement->created_at->format('d M Y, H:i') }}</span>
            <span>@if($announcement->is_published)<span class="badge bg-success">Published</span>@else<span class="badge bg-secondary">Draft</span>@endif</span>
        </div>
        <div class="p-3 bg-light rounded">{!! nl2br(e($announcement->content)) !!}</div>
    </div>
</div>
</div></div>
@endsection
