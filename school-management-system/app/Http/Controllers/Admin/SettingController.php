<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct() { $this->middleware('auth'); $this->middleware('role:principal|headteacher|super_admin'); }

    public function index()
    {
        $setting = SchoolSetting::first() ?? new SchoolSetting();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:200',
            'address' => 'required|string',
            'phone'   => 'required|string|max:30',
            'email'   => 'required|email',
        ]);

        $schoolId = auth()->user()->school_id;
        SchoolSetting::updateOrCreate(
            ['school_id' => $schoolId],
            $request->except(['_token', '_method', 'logo'])
        );

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved.');
    }
}
