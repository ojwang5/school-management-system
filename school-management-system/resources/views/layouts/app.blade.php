<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'School Management System') }} - @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bs-primary: #1e3a5f;
            --sidebar-width: 260px;
        }
        body { background-color: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a5f 0%, #16305b 100%);
            position: fixed;
            top: 0; left: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar .brand { padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand h5 { color: #fff; font-weight: 700; margin: 0; font-size: 1rem; }
        .sidebar .brand small { color: rgba(255,255,255,0.6); font-size: 0.75rem; }
        .sidebar .nav-section { padding: 1rem 1rem 0.25rem; color: rgba(255,255,255,0.45); font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 0.55rem 1.25rem; border-radius: 0; display: flex; align-items: center; gap: 0.65rem; font-size: 0.875rem; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.15); color: #fff; }
        .sidebar .nav-link i { font-size: 1rem; width: 1.25rem; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 0.75rem 1.5rem; position: sticky; top: 0; z-index: 999; }
        .page-header { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; color: #1e3a5f; margin: 0; }
        .page-header .breadcrumb { margin: 0; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f4f8; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; font-weight: 600; }
        .stat-card { border-radius: 12px; padding: 1.5rem; color: #fff; }
        .stat-card .stat-icon { font-size: 2.5rem; opacity: 0.3; }
        .stat-card h3 { font-size: 2rem; font-weight: 700; margin: 0; }
        .stat-card p { margin: 0; opacity: 0.85; font-size: 0.9rem; }
        .table th { font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; border-bottom-width: 1px; }
        .badge { font-weight: 500; }
        .btn { border-radius: 8px; font-size: 0.875rem; }
        .form-control, .form-select { border-radius: 8px; font-size: 0.875rem; }
        .alert { border-radius: 10px; border: none; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <div class="d-flex align-items-center gap-2">
                <div style="width:38px;height:38px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-mortarboard text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <h5>{{ auth()->user()->school?->name ?? \App\Models\SchoolSetting::get()?->name ?? config('app.name') }}</h5>
                    <small>Management System</small>
                </div>
            </div>
        </div>

        <div class="py-2">
            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section">Academic</div>
            <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Students
            </a>
            <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Staff
            </a>
            <a href="{{ route('admin.classes.index') }}" class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Classes
            </a>
            <a href="{{ route('admin.subjects.index') }}" class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Subjects
            </a>
            <a href="{{ route('admin.timetables.index') }}" class="nav-link {{ request()->routeIs('admin.timetables.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Timetable
            </a>

            <div class="nav-section">Attendance</div>
            <a href="{{ route('admin.attendance.index') }}" class="nav-link {{ request()->routeIs('admin.attendance.index') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> View Attendance
            </a>
            <a href="{{ route('admin.attendance.mark-students') }}" class="nav-link {{ request()->routeIs('admin.attendance.mark-students') ? 'active' : '' }}">
                <i class="bi bi-check-square"></i> Mark Students
            </a>
            <a href="{{ route('admin.attendance.mark-staff') }}" class="nav-link {{ request()->routeIs('admin.attendance.mark-staff') ? 'active' : '' }}">
                <i class="bi bi-check2-circle"></i> Mark Staff
            </a>

            <div class="nav-section">Examinations</div>
            <a href="{{ route('admin.exams.index') }}" class="nav-link {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> Exams
            </a>
            <a href="{{ route('admin.exam-results.index') }}" class="nav-link {{ request()->routeIs('admin.exam-results.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i> Results
            </a>

            <div class="nav-section">Finance</div>
            <a href="{{ route('admin.fee-structures.index') }}" class="nav-link {{ request()->routeIs('admin.fee-structures.*') ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i> Fee Structures
            </a>
            <a href="{{ route('admin.fee-payments.index') }}" class="nav-link {{ request()->routeIs('admin.fee-payments.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Payments
            </a>

            <div class="nav-section">Communication</div>
            <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i> Announcements
            </a>

            <div class="nav-section">Reports</div>
            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Reports
            </a>

            <div class="nav-section">System</div>
            <a href="{{ route('admin.academic-years.index') }}" class="nav-link {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Academic Years
            </a>
            <a href="{{ route('admin.terms.index') }}" class="nav-link {{ request()->routeIs('admin.terms.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-range"></i> Terms
            </a>
            @hasanyrole('principal|headteacher|super_admin')
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Users
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            @endhasanyrole
        </div>
    </nav>

    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                @yield('page-title-small')
            </div>
            <div class="d-flex align-items-center gap-3">
                @php $currentTerm = \App\Models\Term::current(); @endphp
                @if($currentTerm)
                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        <i class="bi bi-calendar2-check me-1"></i> {{ $currentTerm->name }} — {{ $currentTerm->academicYear->name }}
                    </span>
                @endif
                <div class="dropdown">
                    <button class="btn btn-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="32" height="32" alt="">
                        <span class="d-none d-md-inline fw-semibold text-dark">{{ auth()->user()->name }}</span>
                        <i class="bi bi-chevron-down text-muted small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1>@yield('title', 'Dashboard')</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 mt-1" style="font-size:0.8rem;">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    @yield('page-actions')
                </div>
            </div>
        </div>

        <div class="px-4 pb-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
