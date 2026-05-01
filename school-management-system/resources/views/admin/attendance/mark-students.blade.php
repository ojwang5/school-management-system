@extends('layouts.app')
@section('title', 'Mark Student Attendance')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}" class="text-decoration-none">Attendance</a></li><li class="breadcrumb-item active">Mark Students</li>@endsection
@section('content')
<form action="{{ route('admin.attendance.store-students') }}" method="POST">
    @csrf
    <div class="card mb-4">
        <div class="card-header">Attendance Settings</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label fw-semibold">Date *</label><input type="date" name="date" class="form-control" value="{{ $date }}" id="attendanceDate" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Class *</label>
                    <select name="class_level_id" class="form-select" id="classSelect" required>
                        <option value="">Select class</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->full_name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Term *</label>
                    <select name="term_id" class="form-select" required>
                        <option value="">Select term</option>
                        @foreach($terms as $term)<option value="{{ $term->id }}" {{ $term->is_current ? 'selected' : '' }}>{{ $term->name }} - {{ $term->academicYear?->name }}</option>@endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @foreach($classes as $class)
    <div class="card mb-4 class-card d-none" id="class-{{ $class->id }}">
        <div class="card-header d-flex justify-content-between">
            <span>{{ $class->full_name }} — Students</span>
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-success btn-sm" onclick="markAll({{ $class->id }}, 'present')">All Present</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="markAll({{ $class->id }}, 'absent')">All Absent</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive"><table class="table mb-0">
                <thead class="bg-light"><tr><th>Name</th><th>Student ID</th><th>Status</th><th>Remarks</th></tr></thead>
                <tbody>
                    @forelse($class->students as $student)
                    <tr>
                        <td>{{ $student->full_name }}</td>
                        <td><code>{{ $student->student_id }}</code></td>
                        <td>
                            <select name="attendance[{{ $student->id }}][status]" class="form-select form-select-sm student-status-{{ $class->id }}" style="width:130px;">
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                                <option value="excused">Excused</option>
                            </select>
                        </td>
                        <td><input type="text" name="attendance[{{ $student->id }}][remarks]" class="form-control form-control-sm" placeholder="Optional"></td>
                    </tr>
                    @empty<tr><td colspan="4" class="text-center text-muted py-3">No students in this class.</td></tr>@endforelse
                </tbody>
            </table></div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Attendance</button></div>
    </div>
    @endforeach
</form>
@endsection
@push('scripts')
<script>
document.getElementById('classSelect').addEventListener('change', function() {
    document.querySelectorAll('.class-card').forEach(el => el.classList.add('d-none'));
    if (this.value) document.getElementById('class-' + this.value)?.classList.remove('d-none');
});
function markAll(classId, status) {
    document.querySelectorAll('.student-status-' + classId).forEach(sel => sel.value = status);
}
</script>
@endpush
