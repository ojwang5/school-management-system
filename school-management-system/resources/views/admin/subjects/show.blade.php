@extends('layouts.app')
@section('title', $subject->name)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">Subjects</a></li>
<li class="breadcrumb-item active">{{ $subject->name }}</li>
@endsection
@section('page-actions')
<a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
<form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this subject?')">
    @csrf @method('DELETE')
    <button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
</form>
@endsection
@section('content')
<div class="row">
<div class="col-md-5">
<div class="card mb-4">
    <div class="card-header">Subject Details</div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-5">Name</dt><dd class="col-sm-7">{{ $subject->name }}</dd>
            <dt class="col-sm-5">Code</dt><dd class="col-sm-7"><code>{{ $subject->code }}</code></dd>
            <dt class="col-sm-5">Type</dt><dd class="col-sm-7"><span class="badge bg-{{ $subject->is_elective ? 'warning' : 'primary' }}">{{ $subject->is_elective ? 'Elective' : 'Compulsory' }}</span></dd>
            <dt class="col-sm-5">Classes</dt><dd class="col-sm-7">{{ $subject->classes->count() }}</dd>
        </dl>
    </div>
</div>
</div>
<div class="col-md-7">
<div class="card">
    <div class="card-header">Classes Teaching This Subject ({{ $subject->classes->count() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="bg-light"><tr><th>Class</th><th>Stream</th></tr></thead>
            <tbody>
                @forelse($subject->classes as $cls)
                <tr>
                    <td><a href="{{ route('admin.classes.show', $cls) }}" class="text-decoration-none">{{ $cls->name }}</a></td>
                    <td>{{ $cls->stream }}</td>
                </tr>
                @empty<tr><td colspan="2" class="text-center text-muted py-3">No classes assigned.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
</div>
</div>
@endsection
