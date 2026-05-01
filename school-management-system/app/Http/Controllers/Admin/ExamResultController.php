<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ClassLevel;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index(Request $request)
    {
        $exams    = Exam::with('term')->get();
        $classes  = ClassLevel::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        $results = ExamResult::with(['student', 'subject', 'exam', 'classLevel'])
            ->when($request->exam_id, fn ($q) => $q->where('exam_id', $request->exam_id))
            ->when($request->class_level_id, fn ($q) => $q->where('class_level_id', $request->class_level_id))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.exam-results.index', compact('results', 'exams', 'classes', 'subjects'));
    }

    public function create()
    {
        $exams    = Exam::with('term')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $classes  = ClassLevel::orderBy('name')->get();
        return view('admin.exam-results.create', compact('exams', 'subjects', 'classes'));
    }

    public function getStudentsByClass(Request $request)
    {
        $currentYear = AcademicYear::current();
        $students = Student::whereHas('classes', function ($q) use ($request, $currentYear) {
            $q->where('class_level_id', $request->class_level_id)
              ->wherePivot('academic_year_id', $currentYear?->id);
        })->where('status', 'active')->get(['id', 'first_name', 'last_name', 'student_id']);

        return response()->json($students);
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id'        => 'required|exists:exams,id',
            'subject_id'     => 'required|exists:subjects,id',
            'class_level_id' => 'required|exists:class_levels,id',
            'results'        => 'required|array',
            'results.*.student_id'     => 'required|exists:students,id',
            'results.*.marks_obtained' => 'required|numeric|min:0',
        ]);

        $exam = Exam::find($request->exam_id);

        foreach ($request->results as $row) {
            $grade = ExamResult::calculateGrade($row['marks_obtained'], $exam->total_marks);
            ExamResult::updateOrCreate(
                [
                    'exam_id'        => $request->exam_id,
                    'student_id'     => $row['student_id'],
                    'subject_id'     => $request->subject_id,
                    'class_level_id' => $request->class_level_id,
                ],
                [
                    'marks_obtained' => $row['marks_obtained'],
                    'grade'          => $grade,
                    'remarks'        => $row['remarks'] ?? null,
                    'recorded_by'    => auth()->id(),
                ]
            );
        }

        return redirect()->route('admin.exam-results.index')
            ->with('success', 'Results entered successfully.');
    }

    public function reportCard(Student $student, Exam $exam)
    {
        $results = ExamResult::with(['subject', 'classLevel'])
            ->where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->get();

        $totalMarks    = $results->sum('marks_obtained');
        $totalPossible = $results->count() * $exam->total_marks;
        $percentage    = $totalPossible > 0 ? round(($totalMarks / $totalPossible) * 100, 1) : 0;

        return view('admin.exam-results.report-card', compact('student', 'exam', 'results', 'totalMarks', 'totalPossible', 'percentage'));
    }

    public function destroy(ExamResult $examResult)
    {
        $examResult->delete();
        return back()->with('success', 'Result deleted.');
    }
}
