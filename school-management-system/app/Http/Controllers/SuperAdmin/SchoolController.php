<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\FeePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SchoolController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    public function index(Request $request)
    {
        $schools = School::withCount(['students', 'staff', 'users'])
            ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
        return view('super-admin.schools.index', compact('schools'));
    }

    public function create()
    {
        return view('super-admin.schools.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:200',
            'address'        => 'required|string',
            'phone'          => 'required|string|max:30',
            'email'          => 'required|email|unique:schools,email',
            'admin_name'     => 'required|string|max:100',
            'admin_email'    => 'required|email|unique:users,email',
            'admin_password' => 'required|min:8|confirmed',
            'admin_role'     => 'required|in:principal,headteacher',
        ]);

        $school = School::create($request->only([
            'name','motto','address','phone','email','website',
            'currency','subscription_plan','notes'
        ]));

        $admin = User::create([
            'name'      => $request->admin_name,
            'email'     => $request->admin_email,
            'password'  => Hash::make($request->admin_password),
            'phone'     => $request->admin_phone,
            'school_id' => $school->id,
            'status'    => 'active',
        ]);
        $admin->assignRole($request->admin_role);

        return redirect()->route('super-admin.schools.show', $school)
            ->with('success', "School \"{$school->name}\" created with admin account.");
    }

    public function show(School $school)
    {
        $school->load(['users.roles', 'students', 'staff']);
        $stats = [
            'students'   => $school->students()->where('status','active')->count(),
            'staff'      => $school->staff()->where('status','active')->count(),
            'users'      => $school->users()->count(),
            'revenue'    => $school->feePayments()->sum('amount_paid'),
            'balance'    => $school->feePayments()->sum('balance'),
            'classes'    => $school->classLevels()->count(),
        ];
        $recentUsers = $school->users()->with('roles')->latest()->take(10)->get();
        return view('super-admin.schools.show', compact('school', 'stats', 'recentUsers'));
    }

    public function edit(School $school)
    {
        return view('super-admin.schools.edit', compact('school'));
    }

    public function update(Request $request, School $school)
    {
        $request->validate([
            'name'    => 'required|string|max:200',
            'address' => 'required|string',
            'phone'   => 'required|string|max:30',
            'email'   => 'required|email|unique:schools,email,'.$school->id,
        ]);
        $school->update($request->except(['_token','_method']));
        return redirect()->route('super-admin.schools.show', $school)
            ->with('success', 'School updated successfully.');
    }

    public function destroy(School $school)
    {
        $school->delete();
        return redirect()->route('super-admin.schools.index')
            ->with('success', 'School deleted.');
    }

    public function toggleStatus(School $school)
    {
        $school->update([
            'status' => $school->status === 'active' ? 'suspended' : 'active'
        ]);
        return back()->with('success', "School status updated to {$school->status}.");
    }

    public function createUser(School $school)
    {
        $roles = Role::whereNotIn('name', ['super_admin'])->get();
        return view('super-admin.schools.create-user', compact('school', 'roles'));
    }

    public function storeUser(Request $request, School $school)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'phone'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'phone'     => $request->phone,
            'school_id' => $school->id,
            'status'    => 'active',
        ]);
        $user->assignRole($request->role);

        return redirect()->route('super-admin.schools.show', $school)
            ->with('success', "User {$user->name} added to {$school->name}.");
    }

    public function impersonate(School $school)
    {
        $admin = $school->users()->whereHas('roles', function($q) {
            $q->whereIn('name', ['principal','headteacher','admin']);
        })->first();

        if (!$admin) {
            return back()->with('error', 'No admin user found for this school.');
        }

        session(['impersonating_school_id' => $school->id, 'impersonator_id' => auth()->id()]);
        auth()->login($admin);
        return redirect()->route('dashboard')->with('success', "Viewing as {$school->name}");
    }
}
