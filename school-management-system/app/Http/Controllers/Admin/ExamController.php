<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $exams = Exam::with(['term.academicYear'])->latest()->paginate(20);
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $terms        = Term::with('academicYear')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.exams.create', compact('terms', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:150',
            'type'             => 'required|in:cat,midterm,final,mock,national',
            'term_id'          => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'total_marks'      => 'required|integer|min:1',
            'pass_marks'       => 'required|integer|min:1',
        ]);

        $exam = Exam::create($request->all());
        AuditLog::record('exam_created', Exam::class, $exam->id);

        return redirect()->route('admin.exams.index')->with('success', 'Exam created successfully.');
    }

    public function show(Exam $exam)
    {
        $exam->load(['results.student', 'results.subject', 'results.classLevel', 'term']);
        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $terms        = Term::with('academicYear')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.exams.edit', compact('exam', 'terms', 'academicYears'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'name'        => 'required|string|max:150',
            'type'        => 'required|in:cat,midterm,final,mock,national',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'total_marks' => 'required|integer|min:1',
            'pass_marks'  => 'required|integer|min:1',
        ]);

        $exam->update($request->all());
        return redirect()->route('admin.exams.index')->with('success', 'Exam updated.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'Exam deleted.');
    }
}
