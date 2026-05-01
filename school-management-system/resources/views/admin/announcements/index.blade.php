@extends('layouts.app')
@section('title', 'Announcements')
@section('page-actions')<a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> New Announcement</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Announcements</li>@endsection
@section('content')
<div class="card"><div class="card-body p-0">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead class="bg-light"><tr><th>Title</th><th>Audience</th><th>Published</th><th>Created By</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($announcements as $ann)
            <tr>
                <td class="fw-semibold">{{ $ann->title }}</td>
                <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($ann->audience) }}</span></td>
                <td>@if($ann->is_published)<span class="badge bg-success-subtle text-success">Published</span>@else<span class="badge bg-secondary-subtle text-secondary">Draft</span>@endif</td>
                <td>{{ $ann->creator?->name }}</td>
                <td>{{ $ann->created_at->format('d M Y') }}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.announcements.show', $ann) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.announcements.edit', $ann) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </div>
                </td>
            </tr>
            @empty<tr><td colspan="6" class="text-center text-muted py-5">No announcements posted yet.</td></tr>@endforelse
        </tbody>
    </table></div>
</div></div>
@endsection
