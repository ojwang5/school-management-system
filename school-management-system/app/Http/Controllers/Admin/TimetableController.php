<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\ClassLevel;
use App\Models\Subject;
use App\Models\User;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index(Request $request)
    {
        $classes = ClassLevel::orderBy('name')->get();
        $classId = $request->class_level_id;

        $timetable = $classId
            ? Timetable::with(['subject', 'teacher'])
                ->where('class_level_id', $classId)
                ->orderByRaw("FIELD(day,'monday','tuesday','wednesday','thursday','friday','saturday')")
                ->orderBy('start_time')
                ->get()
                ->groupBy('day')
            : collect();

        return view('admin.timetables.index', compact('classes', 'timetable', 'classId'));
    }

    public function create()
    {
        $classes       = ClassLevel::orderBy('name')->get();
        $subjects      = Subject::orderBy('name')->get();
        $teachers      = User::role('teacher')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.timetables.create', compact('classes', 'subjects', 'teachers', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_level_id'   => 'required|exists:class_levels,id',
            'subject_id'       => 'required|exists:subjects,id',
            'teacher_user_id'  => 'required|exists:users,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'day'              => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday',
            'start_time'       => 'required',
            'end_time'         => 'required|after:start_time',
        ]);

        Timetable::create($request->all());
        return redirect()->route('admin.timetables.index', ['class_level_id' => $request->class_level_id])
            ->with('success', 'Timetable entry added.');
    }

    public function show(Timetable $timetable)
    {
        return view('admin.timetables.show', compact('timetable'));
    }

    public function edit(Timetable $timetable)
    {
        $classes       = ClassLevel::orderBy('name')->get();
        $subjects      = Subject::orderBy('name')->get();
        $teachers      = User::role('teacher')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.timetables.edit', compact('timetable', 'classes', 'subjects', 'teachers', 'academicYears'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $timetable->update($request->all());
        return redirect()->route('admin.timetables.index')->with('success', 'Timetable updated.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return back()->with('success', 'Timetable entry deleted.');
    }
}
