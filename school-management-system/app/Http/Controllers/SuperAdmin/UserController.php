<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    public function index(Request $request)
    {
        $users = User::with(['roles', 'school'])
            ->when($request->search, fn($q) => $q->where('name','like','%'.$request->search.'%')->orWhere('email','like','%'.$request->search.'%'))
            ->when($request->school_id, fn($q) => $q->where('school_id', $request->school_id))
            ->when($request->role, fn($q) => $q->whereHas('roles', fn($r) => $r->where('name', $request->role)))
            ->latest()->paginate(25)->withQueryString();

        $schools = School::orderBy('name')->get();
        $roles   = Role::all();
        return view('super-admin.users.index', compact('users', 'schools', 'roles'));
    }
}
