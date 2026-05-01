@extends('layouts.app')
@section('title', 'Exam Results')
@section('page-actions')<a href="{{ route('admin.exam-results.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Enter Results</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Exam Results</li>@endsection
@section('content')
<div class="card mb-3">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-3"><select name="exam_id" class="form-select form-select-sm"><option value="">All Exams</option>@foreach($exams as $exam)<option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>{{ $exam->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><select name="class_level_id" class="form-select form-select-sm"><option value="">All Classes</option>@foreach($classes as $class)<option value="{{ $class->id }}" {{ request('class_level_id') == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>@endforeach</select></div>
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i> Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>Student</th><th>Exam</th><th>Subject</th><th>Class</th><th>Marks</th><th>Grade</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($results as $result)
                <tr>
                    <td>{{ $result->student?->full_name }}</td>
                    <td>{{ $result->exam?->name }}</td>
                    <td>{{ $result->subject?->name }}</td>
                    <td>{{ $result->classLevel?->name }}</td>
                    <td>{{ $result->marks_obtained }}</td>
                    <td><span class="badge bg-primary">{{ $result->grade }}</span></td>
                    <td>
                        <form action="{{ route('admin.exam-results.destroy', $result) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-5">No results found.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
    @if($results->hasPages())<div class="card-footer">{{ $results->links() }}</div>@endif
</div>
@endsection
