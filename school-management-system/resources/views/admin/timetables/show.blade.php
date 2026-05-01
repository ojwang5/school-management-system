@extends('layouts.app')
@section('title', 'Timetable Entry')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}" class="text-decoration-none">Timetable</a></li><li class="breadcrumb-item active">Entry</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Timetable Entry</span>
        <a href="{{ route('admin.timetables.edit', $timetable) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    </div>
    <div class="card-body">
        <div class="mb-3 d-flex justify-content-between"><span class="text-muted">Day</span><strong class="text-capitalize">{{ $timetable->day }}</strong></div>
        <div class="mb-3 d-flex justify-content-between"><span class="text-muted">Time</span><strong>{{ $timetable->start_time }} — {{ $timetable->end_time }}</strong></div>
        <div class="mb-3 d-flex justify-content-between"><span class="text-muted">Class</span><strong>{{ $timetable->classLevel?->full_name }}</strong></div>
        <div class="mb-3 d-flex justify-content-between"><span class="text-muted">Subject</span><strong>{{ $timetable->subject?->name }}</strong></div>
        <div class="mb-3 d-flex justify-content-between"><span class="text-muted">Teacher</span><strong>{{ $timetable->teacher?->name }}</strong></div>
        @if($timetable->room)<div class="mb-3 d-flex justify-content-between"><span class="text-muted">Room</span><strong>{{ $timetable->room }}</strong></div>@endif
    </div>
</div>
</div></div>
@endsection
