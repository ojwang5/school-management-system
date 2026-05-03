<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $terms = Term::with('academicYear')->paginate(20);
        return view('admin.terms.index', compact('terms'));
    }

    public function create()
    {
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.terms.create', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:50',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
        ]);

        if ($request->boolean('is_current')) {
            Term::withoutGlobalScopes()->where('school_id', auth()->user()->school_id)->update(['is_current' => false]);
        }

        Term::create($request->all());
        return redirect()->route('admin.terms.index')->with('success', 'Term created.');
    }

    public function show(Term $term)
    {
        $term->load('academicYear');
        return view('admin.terms.show', compact('term'));
    }

    public function edit(Term $term)
    {
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.terms.edit', compact('term', 'academicYears'));
    }

    public function update(Request $request, Term $term)
    {
        if ($request->boolean('is_current')) {
            Term::where('id', '!=', $term->id)->update(['is_current' => false]);
        }
        $term->update($request->all());
        return redirect()->route('admin.terms.index')->with('success', 'Term updated.');
    }

    public function destroy(Term $term)
    {
        $term->delete();
        return redirect()->route('admin.terms.index')->with('success', 'Term deleted.');
    }
}
