<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $subjects = Subject::withCount('classes')->paginate(20);
        return view('admin.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $schoolId = auth()->user()->school_id;
        $request->validate([
            'name'        => 'required|string|max:100',
            'code'        => "required|string|max:20|unique:subjects,code,NULL,id,school_id,{$schoolId}",
            'is_elective' => 'boolean',
        ]);

        Subject::create($request->all());
        return redirect()->route('admin.subjects.index')->with('success', 'Subject created.');
    }

    public function show(Subject $subject)
    {
        $subject->load('classes');
        return view('admin.subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $schoolId = auth()->user()->school_id;
        $request->validate([
            'name' => 'required|string|max:100',
            'code' => "required|string|max:20|unique:subjects,code,{$subject->id},id,school_id,{$schoolId}",
        ]);
        $subject->update($request->all());
        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted.');
    }
}
