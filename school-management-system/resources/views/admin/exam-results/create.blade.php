@extends('layouts.app')
@section('title', 'Enter Exam Results')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exam-results.index') }}" class="text-decoration-none">Results</a></li><li class="breadcrumb-item active">Enter</li>@endsection
@section('content')
<form action="{{ route('admin.exam-results.store') }}" method="POST" id="resultsForm">
    @csrf
    <div class="card mb-4">
        <div class="card-header">Select Exam & Class</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label fw-semibold">Exam *</label>
                    <select name="exam_id" class="form-select" id="examSelect" required>
                        <option value="">Select exam</option>
                        @foreach($exams as $exam)<option value="{{ $exam->id }}" data-total="{{ $exam->total_marks }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>{{ $exam->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Subject *</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select subject</option>
                        @foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Class *</label>
                    <select name="class_level_id" class="form-select" id="classSelect" required>
                        <option value="">Select class</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->full_name }}</option>@endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card d-none" id="studentsCard">
        <div class="card-header">Enter Marks <small class="text-muted" id="totalMarksLabel"></small></div>
        <div class="card-body p-0">
            <div class="table-responsive"><table class="table mb-0">
                <thead class="bg-light"><tr><th>Student Name</th><th>Student ID</th><th>Marks Obtained</th><th>Remarks</th></tr></thead>
                <tbody id="studentsTableBody"></tbody>
            </table></div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Results</button></div>
    </div>
</form>
@endsection
@push('scripts')
<script>
document.getElementById('classSelect').addEventListener('change', loadStudents);
function loadStudents() {
    const classId = document.getElementById('classSelect').value;
    const examSelect = document.getElementById('examSelect');
    const totalMarks = examSelect.options[examSelect.selectedIndex]?.dataset?.total || '100';
    if (!classId) return;

    document.getElementById('totalMarksLabel').__totalMarks = totalMarks;
    document.getElementById('totalMarksLabel').textContent = '(out of ' + totalMarks + ')';

    fetch(`{{ route('admin.exam-results.students-by-class') }}?class_level_id=${classId}`)
        .then(r => r.json())
        .then(students => {
            const tbody = document.getElementById('studentsTableBody');
            tbody.innerHTML = '';
            students.forEach((s, i) => {
                tbody.innerHTML += `
                <tr>
                    <td>${s.first_name} ${s.last_name}</td>
                    <td><code>${s.student_id}</code></td>
                    <td><input type="number" name="results[${i}][marks_obtained]" class="form-control form-control-sm" max="${totalMarks}" min="0" step="0.5" style="width:100px;" required>
                        <input type="hidden" name="results[${i}][student_id]" value="${s.id}"></td>
                    <td><input type="text" name="results[${i}][remarks]" class="form-control form-control-sm" placeholder="Optional"></td>
                </tr>`;
            });
            document.getElementById('studentsCard').classList.remove('d-none');
        });
}
</script>
@endpush
