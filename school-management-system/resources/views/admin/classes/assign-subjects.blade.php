@extends('layouts.app')
@section('title', 'Assign Subjects - ' . $class->full_name)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}" class="text-decoration-none">Classes</a></li><li class="breadcrumb-item"><a href="{{ route('admin.classes.show', $class) }}" class="text-decoration-none">{{ $class->full_name }}</a></li><li class="breadcrumb-item active">Assign Subjects</li>@endsection
@section('content')
<form action="{{ route('admin.classes.store-subjects', $class) }}" method="POST">
    @csrf
    <div class="card mb-4">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-md-4"><label class="form-label fw-semibold mb-0">Academic Year *</label></div>
                <div class="col-md-4">
                    <select name="academic_year_id" class="form-select form-select-sm" required>
                        @foreach($academicYears as $year)<option value="{{ $year->id }}" {{ $year->is_current ? 'selected':'' }}>{{ $year->name }}</option>@endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="bg-light"><tr><th><input type="checkbox" id="checkAll"></th><th>Subject</th><th>Code</th><th>Assign Teacher</th></tr></thead>
                    <tbody>
                        @foreach($subjects as $subject)
                        <tr>
                            <td><input type="checkbox" name="subjects[{{ $subject->id }}]" value="{{ $subject->id }}" class="subject-check" {{ $class->subjects->contains($subject) ? 'checked' : '' }}></td>
                            <td>{{ $subject->name }}</td>
                            <td><code>{{ $subject->code }}</code></td>
                            <td>
                                <select name="subjects[{{ $subject->id }}]" class="form-select form-select-sm">
                                    <option value="">Unassigned</option>
                                    @foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ $teacher->name }}</option>@endforeach
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Assignments</button>
            <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </div>
</form>
@endsection
