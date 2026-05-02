<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Staff;
use App\Models\Announcement;
use App\Models\FeePayment;
use App\Models\Exam;
use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Super admins go to the hub dashboard
        if (auth()->user()->hasRole('super_admin')) {
            return redirect()->route('super-admin.dashboard');
        }

        $stats = [
            'total_students'  => Student::where('status', 'active')->count(),
            'total_staff'     => Staff::where('status', 'active')->count(),
            'total_revenue'   => FeePayment::sum('amount_paid'),
            'pending_balance' => FeePayment::sum('balance'),
        ];

        $recentAnnouncements = Announcement::where('is_published', true)
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = FeePayment::with('student', 'term')
            ->latest()
            ->take(5)
            ->get();

        $currentYear = AcademicYear::current();
        $currentTerm = Term::current();

        $upcomingExams = Exam::with('term')
            ->where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'stats', 'recentAnnouncements', 'recentPayments',
            'currentYear', 'currentTerm', 'upcomingExams'
        ));
    }
}
