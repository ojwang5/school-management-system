<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\Staff;
use App\Models\FeePayment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    public function index()
    {
        $stats = [
            'total_schools'   => School::count(),
            'active_schools'  => School::where('status', 'active')->count(),
            'total_users'     => User::whereNotNull('school_id')->count(),
            'total_students'  => Student::count(),
            'total_staff'     => Staff::count(),
            'total_revenue'   => FeePayment::sum('amount_paid'),
        ];

        $schools = School::withCount(['students', 'staff', 'users'])
            ->orderBy('name')
            ->get();

        $recentSchools = School::latest()->take(5)->get();

        return view('super-admin.dashboard', compact('stats', 'schools', 'recentSchools'));
    }
}
