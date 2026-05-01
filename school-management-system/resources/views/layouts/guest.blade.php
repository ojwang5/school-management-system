<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'School Management System') }} - @yield('title', 'Login')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #16305b 50%, #0f2040 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .auth-header {
            background: linear-gradient(135deg, #1e3a5f, #16305b);
            padding: 2rem;
            text-align: center;
        }
        .auth-header .school-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .auth-body { padding: 2rem; }
        .form-control { border-radius: 8px; padding: 0.65rem 1rem; }
        .btn-primary { background: #1e3a5f; border-color: #1e3a5f; border-radius: 8px; padding: 0.65rem; font-weight: 600; }
        .btn-primary:hover { background: #16305b; border-color: #16305b; }
        .form-label { font-weight: 500; font-size: 0.875rem; color: #374151; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <div class="school-icon">
                <i class="bi bi-mortarboard text-white" style="font-size: 2rem;"></i>
            </div>
            <h4 class="text-white fw-bold mb-1">{{ \App\Models\SchoolSetting::get()?->name ?? config('app.name') }}</h4>
            <p class="text-white-50 mb-0" style="font-size:0.85rem;">School Management System</p>
        </div>
        <div class="auth-body">
            {{ $slot }}
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
