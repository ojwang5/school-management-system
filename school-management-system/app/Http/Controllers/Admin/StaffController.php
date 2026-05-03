<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:principal|headteacher')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Staff::with('user');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('staff_id', 'like', "%$search%");
            });
        }

        if ($request->type) $query->where('type', $request->type);
        if ($request->status) $query->where('status', $request->status);

        $staff = $query->latest()->paginate(20)->withQueryString();
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'gender'        => 'required|in:male,female',
            'phone'         => 'required|string|max:20',
            'email'         => 'required|email|unique:users,email',
            'type'          => 'required|in:teacher,admin,bursar,support',
            'joining_date'  => 'required|date',
            'role'          => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name'      => $request->first_name . ' ' . $request->last_name,
            'email'     => $request->email,
            'password'  => Hash::make('password123'),
            'phone'     => $request->phone,
            'school_id' => auth()->user()->school_id,
            'status'    => 'active',
        ]);

        $user->assignRole($request->role);

        $staffId = 'STAFF-' . strtoupper(Str::random(5));

        $staff = Staff::create([
            'staff_id'      => $staffId,
            'user_id'       => $user->id,
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'type'          => $request->type,
            'joining_date'  => $request->joining_date,
            'salary'        => $request->salary,
            'status'        => 'active',
        ]);

        AuditLog::record('staff_created', Staff::class, $staff->id);

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member added. ID: ' . $staffId . '. Default password: password123');
    }

    public function show(Staff $staff)
    {
        $staff->load(['user', 'attendances']);
        return view('admin.staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $roles = Role::all();
        return view('admin.staff.edit', compact('staff', 'roles'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'gender'       => 'required|in:male,female',
            'phone'        => 'required|string|max:20',
            'joining_date' => 'required|date',
        ]);

        $old = $staff->toArray();
        $staff->update($request->except(['_token', '_method', 'role', 'email']));

        if ($request->role) {
            $staff->user->syncRoles([$request->role]);
        }

        AuditLog::record('staff_updated', Staff::class, $staff->id, $old, $staff->toArray());

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        AuditLog::record('staff_deleted', Staff::class, $staff->id);
        $staff->user?->delete();
        $staff->delete();
        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member removed.');
    }
}
