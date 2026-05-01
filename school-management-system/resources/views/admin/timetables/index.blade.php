@extends('layouts.app')
@section('title', 'Timetable')
@section('page-actions')<a href="{{ route('admin.timetables.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i> Add Entry</a>@endsection
@section('breadcrumb')<li class="breadcrumb-item active">Timetable</li>@endsection
@section('content')
<div class="card mb-4">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><select name="class_level_id" class="form-select form-select-sm"><option value="">Select Class</option>@foreach($classes as $class)<option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>@endforeach</select></div>
            <div class="col-md-auto"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-calendar-week me-1"></i>View Timetable</button></div>
        </form>
    </div>
</div>

@if($timetable->count())
@foreach(['monday','tuesday','wednesday','thursday','friday','saturday'] as $day)
@if(isset($timetable[$day]) && $timetable[$day]->count())
<div class="card mb-3">
    <div class="card-header fw-bold text-capitalize" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;">{{ $day }}</div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead class="bg-light"><tr><th>Time</th><th>Subject</th><th>Teacher</th><th>Room</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($timetable[$day] as $entry)
                <tr>
                    <td><strong>{{ $entry->start_time }} - {{ $entry->end_time }}</strong></td>
                    <td>{{ $entry->subject?->name }}</td>
                    <td>{{ $entry->teacher?->name }}</td>
                    <td>{{ $entry->room ?? '—' }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.timetables.edit', $entry) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.timetables.destroy', $entry) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</div>
@endif
@endforeach
@elseif($classId)
<div class="card"><div class="card-body text-center text-muted py-5"><i class="bi bi-calendar-x" style="font-size:3rem;"></i><p class="mt-3">No timetable entries for this class.</p></div></div>
@endif
@endsection
