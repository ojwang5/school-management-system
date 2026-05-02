<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>School Hub — @yield('title', 'Super Admin')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-width: 260px; }
        body { background: #0f172a; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: var(--sidebar-width); min-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
            position: fixed; top: 0; left: 0; overflow-y: auto; z-index: 1000;
        }
        .sidebar .brand { padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar .hub-badge { background: linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; border-radius:8px; padding:2px 8px; font-size:0.7rem; font-weight:700; letter-spacing:0.05em; }
        .sidebar .nav-section { padding: .75rem 1rem .25rem; color: rgba(255,255,255,0.35); font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; }
        .sidebar .nav-link { color: rgba(255,255,255,0.65); padding: 0.6rem 1.25rem; display: flex; align-items: center; gap: 0.65rem; font-size: 0.875rem; transition: all 0.2s; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(99,102,241,0.15); color: #fff; border-left-color: #6366f1; }
        .sidebar .nav-link i { font-size: 1rem; width: 1.25rem; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; background: #f8fafc; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .75rem 1.5rem; display: flex; align-items: center; justify-content: space-between; }
        .topbar .hub-label { font-size: 0.75rem; color: #6366f1; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; }
        .page-header { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 1.25rem 1.5rem; }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; color: #0f172a; margin: 0; }
        .content-area { padding: 1.5rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.07); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; font-weight: 600; }
        .hub-stat { border-radius: 12px; padding: 1.5rem; color: #fff; }
        .table th { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .badge { font-weight: 500; }
        .btn { border-radius: 8px; font-size: 0.875rem; }
        .form-control, .form-select { border-radius: 8px; font-size: 0.875rem; }
        .alert { border-radius: 10px; border: none; }
    </style>
</head>
<body>
<nav class="sidebar">
    <div class="brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:40px;height:40px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-buildings text-white" style="font-size:1.3rem;"></i>
            </div>
            <div>
                <div class="text-white fw-bold" style="font-size:.95rem;">School Hub</div>
                <span class="hub-badge">SUPER ADMIN</span>
            </div>
        </div>
    </div>
    <div class="py-2">
        <div class="nav-section">Overview</div>
        <a href="{{ route('super-admin.dashboard') }}" class="nav-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Hub Dashboard
        </a>

        <div class="nav-section">Schools</div>
        <a href="{{ route('super-admin.schools.index') }}" class="nav-link {{ request()->routeIs('super-admin.schools.*') ? 'active' : '' }}">
            <i class="bi bi-buildings"></i> All Schools
        </a>
        <a href="{{ route('super-admin.schools.create') }}" class="nav-link">
            <i class="bi bi-plus-circle"></i> Add New School
        </a>

        <div class="nav-section">System</div>
        <a href="{{ route('super-admin.users.index') }}" class="nav-link {{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> All Users
        </a>
        <a href="{{ route('profile.show') }}" class="nav-link">
            <i class="bi bi-person-circle"></i> My Profile
        </a>
    </div>
    <div style="position:absolute;bottom:0;width:100%;padding:1rem;border-top:1px solid rgba(255,255,255,0.08);">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn w-100 text-start text-white-50 d-flex align-items-center gap-2" style="background:transparent;border:none;font-size:0.85rem;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</nav>

<div class="main-content">
    <div class="topbar">
        <span class="hub-label"><i class="bi bi-buildings me-1"></i> School Management Hub</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ auth()->user()->name }}</span>
            <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="32" height="32" alt="">
        </div>
    </div>

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1>@yield('title')</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 mt-1">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none">Hub</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">@yield('page-actions')</div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3"><i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3"><strong>Fix errors:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
