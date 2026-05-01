@extends('layouts.app')
@section('title', $class->full_name)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}" class="text-decoration-none">Classes</a></li><li class="breadcrumb-item active">{{ $class->full_name }}</li>@endsection
@section('page-actions')
<a href="{{ route('admin.classes.assign-subjects', $class) }}" class="btn btn-info btn-sm"><i class="bi bi-book me-1"></i> Assign Subjects</a>
<a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="display-4 text-primary mb-2"><i class="bi bi-building"></i></div>
                <h5 class="fw-bold">{{ $class->full_name }}</h5>
                <p class="text-muted">Capacity: {{ $class->capacity }} students</p>
                @if($class->classTeacher)<p class="mb-0 small"><i class="bi bi-person-circle me-1"></i>{{ $class->classTeacher->name }}</p>@endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">Students ({{ $class->students->count() }})</div>
            <div class="card-body p-0">
                <div class="table-responsive"><table class="table mb-0"><thead class="bg-light"><tr><th>ID</th><th>Name</th><th>Gender</th></tr></thead>
                <tbody>
                @forelse($class->students as $student)
                <tr><td><code>{{ $student->student_id }}</code></td><td><a href="{{ route('admin.students.show', $student) }}" class="text-decoration-none">{{ $student->full_name }}</a></td><td>{{ ucfirst($student->gender) }}</td></tr>
                @empty<tr><td colspan="3" class="text-center text-muted py-3">No students in this class.</td></tr>@endforelse
                </tbody></table></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Assigned Subjects</div>
            <div class="card-body p-0">
                <div class="table-responsive"><table class="table mb-0"><thead class="bg-light"><tr><th>Subject</th><th>Code</th></tr></thead>
                <tbody>
                @forelse($class->subjects as $subject)
                <tr><td>{{ $subject->name }}</td><td><code>{{ $subject->code }}</code></td></tr>
                @empty<tr><td colspan="2" class="text-center text-muted py-3">No subjects assigned.</td></tr>@endforelse
                </tbody></table></div>
            </div>
        </div>
    </div>
</div>
@endsection
