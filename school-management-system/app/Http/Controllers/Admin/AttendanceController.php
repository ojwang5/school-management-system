<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentAttendance;
use App\Models\StaffAttendance;
use App\Models\Student;
use App\Models\Staff;
use App\Models\ClassLevel;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $type = $request->type ?? 'student';
        $date = $request->date ?? today()->toDateString();
        $classLevelId = $request->class_level_id;

        $classes = ClassLevel::orderBy('name')->get();
        $terms   = Term::with('academicYear')->get();

        if ($type === 'student') {
            $query = StudentAttendance::with(['student', 'classLevel'])
                ->whereDate('date', $date);

            if ($classLevelId) {
                $query->where('class_level_id', $classLevelId);
            }

            $attendances = $query->paginate(30)->withQueryString();
        } else {
            $attendances = StaffAttendance::with('staff')
                ->whereDate('date', $date)
                ->paginate(30)->withQueryString();
        }

        return view('admin.attendance.index', compact('attendances', 'type', 'date', 'classes', 'classLevelId'));
    }

    public function markStudents(Request $request)
    {
        $classes = ClassLevel::with(['students' => function ($q) use ($request) {
            $currentYear = AcademicYear::current();
            $q->wherePivot('academic_year_id', $currentYear?->id);
        }])->get();

        $terms = Term::with('academicYear')->get();
        $date  = $request->date ?? today()->toDateString();

        return view('admin.attendance.mark-students', compact('classes', 'terms', 'date'));
    }

    public function storeStudents(Request $request)
    {
        $request->validate([
            'class_level_id' => 'required|exists:class_levels,id',
            'term_id'        => 'required|exists:terms,id',
            'date'           => 'required|date',
            'attendance'     => 'required|array',
        ]);

        foreach ($request->attendance as $studentId => $data) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id'     => $studentId,
                    'class_level_id' => $request->class_level_id,
                    'date'           => $request->date,
                ],
                [
                    'term_id'     => $request->term_id,
                    'status'      => $data['status'] ?? 'present',
                    'remarks'     => $data['remarks'] ?? null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Student attendance recorded successfully.');
    }

    public function markStaff(Request $request)
    {
        $staff = Staff::with('user')->where('status', 'active')->get();
        $date  = $request->date ?? today()->toDateString();
        return view('admin.attendance.mark-staff', compact('staff', 'date'));
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'date'       => 'required|date',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $staffId => $data) {
            StaffAttendance::updateOrCreate(
                ['staff_id' => $staffId, 'date' => $request->date],
                [
                    'status'    => $data['status'] ?? 'present',
                    'check_in'  => $data['check_in'] ?? null,
                    'check_out' => $data['check_out'] ?? null,
                    'remarks'   => $data['remarks'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.attendance.index', ['type' => 'staff'])
            ->with('success', 'Staff attendance recorded successfully.');
    }

    public function report(Request $request)
    {
        $type    = $request->type ?? 'student';
        $termId  = $request->term_id;
        $classes = ClassLevel::orderBy('name')->get();
        $terms   = Term::with('academicYear')->get();

        $reportData = collect();

        if ($type === 'student' && $termId) {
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
                    'absent'     => $student->attendances->where('status', 'absent')->count(),
                    'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                ];
            });
        }

        return view('admin.attendance.report', compact('reportData', 'type', 'classes', 'terms', 'termId'));
    }
}
