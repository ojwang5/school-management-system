<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Staff;
use App\Models\FeePayment;
use App\Models\StudentAttendance;
use App\Models\Term;
use App\Models\ClassLevel;
use App\Models\ExamResult;
use App\Models\Exam;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        return view('admin.reports.index');
    }

    public function financialReport(Request $request)
    {
        $termId = $request->term_id;
        $terms  = Term::with('academicYear')->get();

        $payments = FeePayment::with(['student', 'term'])
            ->when($termId, fn ($q) => $q->where('term_id', $termId))
            ->orderBy('payment_date')
            ->get();

        $summary = [
            'total_collected' => $payments->sum('amount_paid'),
            'total_due'       => $payments->sum('amount_due'),
            'total_balance'   => $payments->sum('balance'),
            'by_method'       => $payments->groupBy('payment_method')->map->sum('amount_paid'),
        ];

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.financial-pdf', compact('payments', 'summary', 'termId', 'terms'));
            return $pdf->download('financial-report.pdf');
        }

        return view('admin.reports.financial', compact('payments', 'summary', 'terms', 'termId'));
    }

    public function attendanceReport(Request $request)
    {
        $termId  = $request->term_id;
        $terms   = Term::with('academicYear')->get();
        $classes = ClassLevel::orderBy('name')->get();

        $reportData = collect();
        if ($termId) {
            $students = Student::with(['attendances' => function ($q) use ($termId) {
                $q->where('term_id', $termId);
            }])->where('status', 'active')->get();

            $reportData = $students->map(function ($student) {
                $total   = $student->attendances->count();
                $present = $student->attendances->where('status', 'present')->count();
                return [
                    'name'       => $student->full_name,
                    'student_id' => $student->student_id,
                    'total'      => $total,
                    'present'    => $present,
                    'absent'     => $total - $present,
                    'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                ];
            })->sortByDesc('percentage');
        }

        return view('admin.reports.attendance', compact('reportData', 'terms', 'classes', 'termId'));
    }

    public function performanceReport(Request $request)
    {
        $examId  = $request->exam_id;
        $exams   = Exam::with('term')->get();
        $classes = ClassLevel::orderBy('name')->get();

        $results = collect();
        if ($examId) {
            $results = ExamResult::with(['student', 'subject', 'classLevel'])
                ->where('exam_id', $examId)
                ->when($request->class_level_id, fn ($q) => $q->where('class_level_id', $request->class_level_id))
                ->get()
                ->groupBy('student_id');
        }

        return view('admin.reports.performance', compact('results', 'exams', 'classes', 'examId'));
    }
}
