@extends('layouts.app')
@section('title', 'Students')

@section('page-actions')
<a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-person-plus me-1"></i> Register Student
</a>
@endsection

@section('breadcrumb')
<li class="breadcrumb-item active">Students</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form action="" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name or ID..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="class_level_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_level_id') == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ request('status') === 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="transferred" {{ request('status') === 'transferred' ? 'selected' : '' }}>Transferred</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Class</th>
                        <th>Guardian</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td><code>{{ $student->student_id }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $student->photo_url }}" class="rounded-circle" width="32" height="32" alt="">
                                <span class="fw-semibold">{{ $student->full_name }}</span>
                            </div>
                        </td>
                        <td>{{ ucfirst($student->gender) }}</td>
                        <td>{{ $student->classes->first()?->full_name ?? '—' }}</td>
                        <td>{{ $student->guardian_name }}</td>
                        <td>{{ $student->guardian_phone }}</td>
                        <td>
                            <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'secondary' }}-subtle text-{{ $student->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
    <div class="card-footer">{{ $students->links() }}</div>
    @endif
</div>
@endsection
