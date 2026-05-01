{{-- FILE: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MediCare') — MediCare Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        :root {
            --teal:   #0d9488;
            --teal-d: #0f766e;
            --teal-l: #ccfbf1;
            --navy:   #0f172a;
            --slate:  #64748b;
        }
        body { font-family: 'DM Sans', sans-serif; background: #f8fafc; }
        .brand { font-family: 'DM Serif Display', serif; }
        .nav-link {
            display:flex; align-items:center; gap:.5rem; padding:.55rem 1rem;
            border-radius:.5rem; color:#94a3b8; font-size:.875rem; font-weight:500;
            transition: all .15s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(13,148,136,.12); color:#0d9488;
        }
        .nav-link.active { font-weight:600; }
        .badge {
            display:inline-flex; align-items:center; padding:.15rem .55rem;
            border-radius:9999px; font-size:.7rem; font-weight:600;
        }
        .card { background:#fff; border-radius:.875rem; box-shadow:0 1px 4px rgba(0,0,0,.07); border:1px solid #f1f5f9; }
        .btn-primary {
            background:var(--teal); color:#fff; padding:.5rem 1.25rem;
            border-radius:.5rem; font-size:.875rem; font-weight:600;
            transition: background .15s; display:inline-flex; align-items:center; gap:.4rem;
        }
        .btn-primary:hover { background:var(--teal-d); }
        .btn-secondary {
            background:#f1f5f9; color:#475569; padding:.5rem 1.25rem;
            border-radius:.5rem; font-size:.875rem; font-weight:600;
            transition: background .15s; display:inline-flex; align-items:center; gap:.4rem;
        }
        .btn-secondary:hover { background:#e2e8f0; }
        .form-input {
            width:100%; border:1px solid #e2e8f0; border-radius:.5rem; padding:.55rem .85rem;
            font-size:.875rem; color:#0f172a; background:#fff; transition: border-color .15s;
        }
        .form-input:focus { outline:none; border-color:#0d9488; box-shadow:0 0 0 3px rgba(13,148,136,.1); }
        .form-label { display:block; font-size:.8rem; font-weight:600; color:#475569; margin-bottom:.3rem; text-transform:uppercase; letter-spacing:.04em; }
        .status-pending   { background:#fef3c7; color:#92400e; }
        .status-confirmed { background:#dbeafe; color:#1e40af; }
        .status-ongoing   { background:#d1fae5; color:#065f46; }
        .status-completed { background:#f0fdf4; color:#166534; }
        .status-cancelled { background:#fee2e2; color:#991b1b; }
        .status-available { background:#d1fae5; color:#065f46; }
        .status-on_leave  { background:#fef3c7; color:#92400e; }
        .status-fully_booked{ background:#fee2e2; color:#991b1b; }
        .sidebar { width:240px; min-height:100vh; background:var(--navy); position:fixed; top:0; left:0; z-index:40; }
        .main-content { margin-left:240px; min-height:100vh; }
        @media(max-width:768px){
            .sidebar { transform:translateX(-100%); }
            .main-content { margin-left:0; }
        }
        table { border-collapse:collapse; width:100%; }
        th { background:#f8fafc; font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em; color:#64748b; padding:.75rem 1rem; text-align:left; border-bottom:1px solid #e2e8f0; }
        td { padding:.75rem 1rem; border-bottom:1px solid #f1f5f9; font-size:.875rem; color:#334155; vertical-align:middle; }
        tr:hover td { background:#f8fafc; }
        .alert-success { background:#d1fae5; border:1px solid #a7f3d0; color:#065f46; border-radius:.5rem; padding:.75rem 1rem; font-size:.875rem; }
        .alert-error   { background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; border-radius:.5rem; padding:.75rem 1rem; font-size:.875rem; }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar flex flex-col">
    <div class="px-6 py-5 border-b border-white/10">
        <div class="brand text-white text-xl">MediCare</div>
        <div class="text-xs text-slate-400 mt-0.5">Clinic Management System</div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-0.5">
        @php
            $current = request()->route()->getName();
        @endphp

        <a href="{{ route('dashboard') }}" class="nav-link {{ str_starts_with($current, 'dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie w-5"></i> Dashboard
        </a>

        <div class="px-3 pt-4 pb-1">
            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Patients & Doctors</span>
        </div>
        <a href="{{ route('patients.index') }}" class="nav-link {{ str_starts_with($current, 'patients') ? 'active' : '' }}">
            <i class="fas fa-users w-5"></i> Patient Directory
        </a>
        <a href="{{ route('doctors.index') }}" class="nav-link {{ str_starts_with($current, 'doctors') ? 'active' : '' }}">
            <i class="fas fa-user-md w-5"></i> Doctor Manager
        </a>

        <div class="px-3 pt-4 pb-1">
            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Scheduling</span>
        </div>
        <a href="{{ route('appointments.index') }}" class="nav-link {{ str_starts_with($current, 'appointments') ? 'active' : '' }}">
            <i class="fas fa-calendar-check w-5"></i> Appointment Desk
        </a>

        <div class="px-3 pt-4 pb-1">
            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Resources</span>
        </div>
        <a href="{{ route('rooms.index') }}" class="nav-link {{ str_starts_with($current, 'rooms') ? 'active' : '' }}">
            <i class="fas fa-door-open w-5"></i> Treatment Rooms
        </a>
        <a href="{{ route('inventory.index') }}" class="nav-link {{ str_starts_with($current, 'inventory') ? 'active' : '' }}">
            <i class="fas fa-boxes w-5"></i> Medical Supplies
        </a>

        <div class="px-3 pt-4 pb-1">
            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Finance</span>
        </div>
        <a href="{{ route('billing.index') }}" class="nav-link {{ str_starts_with($current, 'billing') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar w-5"></i> Billing Center
        </a>
    </nav>

    <div class="px-4 py-4 border-t border-white/10">
        <div class="text-xs text-slate-500 text-center">{{ now()->format('l, M d Y') }}</div>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-content">
    {{-- Topbar --}}
    <header class="bg-white border-b border-slate-100 sticky top-0 z-30 px-6 py-3 flex items-center justify-between">
        <div>
            <h1 class="text-lg font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
            @hasSection('page-subtitle')
            <p class="text-xs text-slate-400">@yield('page-subtitle')</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-400">{{ now()->format('h:i A') }}</span>
            <div class="w-8 h-8 bg-teal-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-teal-600 text-xs"></i>
            </div>
        </div>
    </header>

    {{-- Flash messages --}}
    <div class="px-6 pt-4">
        @if(session('success'))
            <div class="alert-success mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-error mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert-error mb-4">
                <div class="flex items-center gap-2 mb-1"><i class="fas fa-exclamation-triangle"></i> <strong>Please fix the following:</strong></div>
                <ul class="list-disc list-inside space-y-0.5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <main class="px-6 pb-10 pt-2">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
