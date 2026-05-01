<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassLevel;
use App\Models\User;
use App\Models\Subject;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class ClassLevelController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $classes = ClassLevel::with(['classTeacher', 'students'])->paginate(20);
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = User::role('teacher')->get();
        return view('admin.classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
        ]);

        ClassLevel::create($request->all());
        return redirect()->route('admin.classes.index')->with('success', 'Class created.');
    }

    public function show(ClassLevel $class)
    {
        $currentYear = AcademicYear::current();
        $class->load(['classTeacher', 'subjects', 'students' => function ($q) use ($currentYear) {
            $q->wherePivot('academic_year_id', $currentYear?->id);
        }]);
        return view('admin.classes.show', compact('class'));
    }

    public function edit(ClassLevel $class)
    {
        $teachers = User::role('teacher')->get();
        return view('admin.classes.edit', compact('class', 'teachers'));
    }

    public function update(Request $request, ClassLevel $class)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $class->update($request->all());
        return redirect()->route('admin.classes.index')->with('success', 'Class updated.');
    }

    public function destroy(ClassLevel $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted.');
    }

    public function assignSubjects(ClassLevel $class)
    {
        $subjects     = Subject::orderBy('name')->get();
        $teachers     = User::role('teacher')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.classes.assign-subjects', compact('class', 'subjects', 'teachers', 'academicYears'));
    }

    public function storeSubjects(Request $request, ClassLevel $class)
    {
        $request->validate([
            'subjects'         => 'required|array',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $syncData = [];
        foreach ($request->subjects as $subjectId => $teacherId) {
            $syncData[$subjectId] = [
                'teacher_user_id'  => $teacherId ?: null,
                'academic_year_id' => $request->academic_year_id,
            ];
        }

        $class->subjects()->syncWithoutDetaching($syncData);

        return redirect()->route('admin.classes.show', $class)->with('success', 'Subjects assigned.');
    }
}
