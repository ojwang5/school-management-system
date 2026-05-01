@extends('layouts.app')
@section('title', 'Subjects')
@section('page-actions')<a href="{{ route('admin.subjects.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Add Subject</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Subjects</li>@endsection
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Name</th><th>Code</th><th>Type</th><th>Classes</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($subjects as $subject)
                <tr>
                    <td class="fw-semibold">{{ $subject->name }}</td>
                    <td><code>{{ $subject->code }}</code></td>
                    <td><span class="badge bg-{{ $subject->is_elective ? 'warning' : 'primary' }}-subtle text-{{ $subject->is_elective ? 'warning' : 'primary' }}">{{ $subject->is_elective ? 'Elective' : 'Core' }}</span></td>
                    <td>{{ $subject->classes_count }}</td>
                    <td>{{ Str::limit($subject->description, 50) ?? '—' }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-5">No subjects found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($subjects->hasPages())<div class="card-footer">{{ $subjects->links() }}</div>@endif
</div>
@endsection
