<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassLevel;
use App\Models\AcademicYear;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:principal|headteacher|bursar')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Student::with(['classes' => function ($q) {
            $q->wherePivot('academic_year_id', AcademicYear::current()?->id);
        }]);

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('student_id', 'like', "%$search%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->class_level_id) {
            $currentYear = AcademicYear::current();
            $query->whereHas('classes', function ($q) use ($request, $currentYear) {
                $q->where('class_level_id', $request->class_level_id)
                  ->wherePivot('academic_year_id', $currentYear?->id);
            });
        }

        $students  = $query->latest()->paginate(20)->withQueryString();
        $classes   = ClassLevel::orderBy('name')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes      = ClassLevel::orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.students.create', compact('classes', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'           => 'required|string|max:100',
            'last_name'            => 'required|string|max:100',
            'middle_name'          => 'nullable|string|max:100',
            'date_of_birth'        => 'required|date',
            'gender'               => 'required|in:male,female',
            'guardian_name'        => 'required|string|max:150',
            'guardian_phone'       => 'required|string|max:20',
            'guardian_email'       => 'nullable|email',
            'guardian_relationship'=> 'required',
            'admission_date'       => 'required|date',
            'class_level_id'       => 'required|exists:class_levels,id',
            'academic_year_id'     => 'required|exists:academic_years,id',
        ]);

        $studentId = 'STU-' . strtoupper(Str::random(6));

        $student = Student::create([
            'student_id'            => $studentId,
            'first_name'            => $request->first_name,
            'last_name'             => $request->last_name,
            'middle_name'           => $request->middle_name,
            'date_of_birth'         => $request->date_of_birth,
            'gender'                => $request->gender,
            'nationality'           => $request->nationality ?? 'Ugandan',
            'religion'              => $request->religion,
            'blood_group'           => $request->blood_group,
            'address'               => $request->address,
            'guardian_name'         => $request->guardian_name,
            'guardian_phone'        => $request->guardian_phone,
            'guardian_email'        => $request->guardian_email,
            'guardian_relationship' => $request->guardian_relationship,
            'medical_conditions'    => $request->medical_conditions,
            'admission_date'        => $request->admission_date,
            'status'                => 'active',
        ]);

        $student->classes()->attach($request->class_level_id, [
            'academic_year_id' => $request->academic_year_id,
        ]);

        AuditLog::record('student_created', Student::class, $student->id);

        return redirect()->route('admin.students.show', $student)
            ->with('success', 'Student registered successfully. ID: ' . $studentId);
    }

    public function show(Student $student)
    {
        $student->load(['classes', 'feePayments.term', 'examResults.subject', 'examResults.exam', 'attendances']);
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes      = ClassLevel::orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes', 'academicYears'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:male,female',
            'guardian_name' => 'required|string|max:150',
            'guardian_phone'=> 'required|string|max:20',
        ]);

        $old = $student->toArray();
        $student->update($request->except(['class_level_id', 'academic_year_id', '_token', '_method']));

        AuditLog::record('student_updated', Student::class, $student->id, $old, $student->toArray());

        return redirect()->route('admin.students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        AuditLog::record('student_deleted', Student::class, $student->id);
        $student->delete();
        return redirect()->route('admin.students.index')
            ->with('success', 'Student record deleted.');
    }
}
