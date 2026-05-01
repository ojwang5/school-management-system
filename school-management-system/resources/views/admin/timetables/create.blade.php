@extends('layouts.app')
@section('title', 'Add Timetable Entry')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}" class="text-decoration-none">Timetable</a></li><li class="breadcrumb-item active">Add Entry</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card">
    <div class="card-header">New Timetable Entry</div>
    <div class="card-body">
        <form action="{{ route('admin.timetables.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Class *</label>
                    <select name="class_level_id" class="form-select" required>
                        <option value="">Select class</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->full_name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Academic Year *</label>
                    <select name="academic_year_id" class="form-select" required>
                        @foreach($academicYears as $year)<option value="{{ $year->id }}" {{ $year->is_current ? 'selected' : '' }}>{{ $year->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Subject *</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select subject</option>
                        @foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Teacher *</label>
                    <select name="teacher_user_id" class="form-select" required>
                        <option value="">Select teacher</option>
                        @foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ $teacher->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Day *</label>
                    <select name="day" class="form-select" required>
                        @foreach(['monday','tuesday','wednesday','thursday','friday','saturday'] as $day)
                            <option value="{{ $day }}">{{ ucfirst($day) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label fw-semibold">Start Time *</label><input type="time" name="start_time" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">End Time *</label><input type="time" name="end_time" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Room</label><input type="text" name="room" class="form-control" placeholder="e.g. Room 101, Lab 2"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-plus me-2"></i>Add Entry</button><a href="{{ route('admin.timetables.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
        </form>
    </div>
</div></div></div>
@endsection
