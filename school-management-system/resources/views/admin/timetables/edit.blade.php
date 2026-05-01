@extends('layouts.app')
@section('title', 'Edit Timetable Entry')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}" class="text-decoration-none">Timetable</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card">
    <div class="card-header">Edit Timetable Entry</div>
    <div class="card-body">
        <form action="{{ route('admin.timetables.update', $timetable) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Class *</label>
                    <select name="class_level_id" class="form-select" required>
                        @foreach($classes as $class)<option value="{{ $class->id }}" {{ $timetable->class_level_id == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Subject *</label>
                    <select name="subject_id" class="form-select" required>
                        @foreach($subjects as $subject)<option value="{{ $subject->id }}" {{ $timetable->subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Teacher *</label>
                    <select name="teacher_user_id" class="form-select" required>
                        @foreach($teachers as $teacher)<option value="{{ $teacher->id }}" {{ $timetable->teacher_user_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Day *</label>
                    <select name="day" class="form-select" required>
                        @foreach(['monday','tuesday','wednesday','thursday','friday','saturday'] as $day)
                            <option value="{{ $day }}" {{ $timetable->day === $day ? 'selected' : '' }}>{{ ucfirst($day) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Start Time *</label><input type="time" name="start_time" class="form-control" value="{{ $timetable->start_time }}" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">End Time *</label><input type="time" name="end_time" class="form-control" value="{{ $timetable->end_time }}" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Room</label><input type="text" name="room" class="form-control" value="{{ $timetable->room }}"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save</button><a href="{{ route('admin.timetables.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
