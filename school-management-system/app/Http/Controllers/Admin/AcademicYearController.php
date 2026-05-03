<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $academicYears = AcademicYear::with('terms')->orderByDesc('start_date')->paginate(10);
        return view('admin.academic-years.index', compact('academicYears'));
    }

    public function create()
    {
        return view('admin.academic-years.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:50',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
        ]);

        if ($request->boolean('is_current')) {
            AcademicYear::withoutGlobalScopes()->where('school_id', auth()->user()->school_id)->update(['is_current' => false]);
        }

        AcademicYear::create($request->all());
        return redirect()->route('admin.academic-years.index')->with('success', 'Academic year created.');
    }

    public function show(AcademicYear $academicYear)
    {
        $academicYear->load('terms');
        return view('admin.academic-years.show', compact('academicYear'));
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('admin.academic-years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        if ($request->boolean('is_current')) {
            AcademicYear::where('id', '!=', $academicYear->id)->update(['is_current' => false]);
        }

        $academicYear->update($request->all());
        return redirect()->route('admin.academic-years.index')->with('success', 'Academic year updated.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();
        return redirect()->route('admin.academic-years.index')->with('success', 'Academic year deleted.');
    }
}
