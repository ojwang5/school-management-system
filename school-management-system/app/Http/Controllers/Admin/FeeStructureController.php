<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeStructure;
use App\Models\ClassLevel;
use App\Models\Term;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $feeStructures = FeeStructure::with(['classLevel', 'term.academicYear'])->paginate(20);
        return view('admin.fee-structures.index', compact('feeStructures'));
    }

    public function create()
    {
        $classes = ClassLevel::orderBy('name')->get();
        $terms   = Term::with('academicYear')->get();
        return view('admin.fee-structures.create', compact('classes', 'terms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:150',
            'class_level_id' => 'required|exists:class_levels,id',
            'term_id'        => 'required|exists:terms,id',
            'tuition_fee'    => 'required|numeric|min:0',
        ]);

        FeeStructure::create($request->all());
        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure created.');
    }

    public function show(FeeStructure $feeStructure)
    {
        return view('admin.fee-structures.show', compact('feeStructure'));
    }

    public function edit(FeeStructure $feeStructure)
    {
        $classes = ClassLevel::orderBy('name')->get();
        $terms   = Term::with('academicYear')->get();
        return view('admin.fee-structures.edit', compact('feeStructure', 'classes', 'terms'));
    }

    public function update(Request $request, FeeStructure $feeStructure)
    {
        $feeStructure->update($request->all());
        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure updated.');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();
        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure deleted.');
    }
}
