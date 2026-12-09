<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KursusKu - Belajar Teknologi')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root{--kk-navy:#0f172a;--kk-navy2:#142b49;--kk-blue:#0284c7;--kk-sky:#38bdf8;--kk-bg:#f4f7fb;--kk-muted:#64748b;--kk-border:#dbe5f0}
        *{box-sizing:border-box} body{margin:0;font-family:'Inter',sans-serif;background:radial-gradient(circle at 10% 5%,rgba(56,189,248,.10),transparent 28%),linear-gradient(135deg,#eef6ff 0%,#f4f7fb 50%,#eaf3fc 100%);color:var(--kk-navy);font-size:14px}
        a{text-decoration:none} input,select,textarea,button{font:inherit}
        .kk-header{background:linear-gradient(110deg,var(--kk-navy),var(--kk-navy2));border-bottom:1px solid #243b5a;color:white}
        .kk-logo{width:43px;height:43px;border-radius:12px;display:grid;place-items:center;color:white;font-size:23px;font-weight:800;background:linear-gradient(135deg,var(--kk-sky),var(--kk-blue));box-shadow:0 5px 14px rgba(56,189,248,.25)}
        .kk-nav{background:#142b49;border-bottom:1px solid #263e5e}
        .kk-nav a{display:inline-flex;align-items:center;color:#cbd5e1;transition:.2s;border-radius:8px;padding:10px 12px;font-size:12px;font-weight:650;white-space:nowrap}
        .kk-nav a:hover,.kk-nav a.active{color:#38bdf8;background:rgba(56,189,248,.10)}
        .kk-main{width:min(1050px,calc(100% - 36px));min-height:calc(100vh - 190px);margin:auto;padding:30px 0 44px}
        .kk-footer{background:linear-gradient(110deg,var(--kk-navy),var(--kk-navy2));border-top:3px solid var(--kk-blue);color:#cbd5e1}
        .kk-page-title{margin:0 0 22px}.kk-eyebrow{color:var(--kk-blue);font-size:10px;font-weight:800;letter-spacing:1.3px;text-transform:uppercase}.kk-page-title h1{font-size:25px;letter-spacing:-.7px;color:#102b4c;font-weight:800;margin:7px 0}.kk-page-title p{font-size:13px;color:#526781;line-height:1.7}
        .kk-panel{background:linear-gradient(145deg,#fff,#f8fbff);border:1px solid #d7e8f7;border-radius:13px;padding:20px;box-shadow:0 10px 28px rgba(15,50,85,.07)}
        .kk-panel h2{color:#123456;font-size:16px;font-weight:750}.kk-input{width:100%;border:1px solid #cbddec;border-radius:8px;background:#f8fbff;padding:10px 11px;color:#123456;font-size:12px;outline:none}.kk-input:focus{border-color:var(--kk-blue);box-shadow:0 0 0 3px rgba(2,132,199,.13);background:#fff}
        .kk-btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:9px 14px;font-size:12px;font-weight:700;cursor:pointer}.kk-btn-primary{background:linear-gradient(135deg,#0284c7,#0369a1);color:white;box-shadow:0 4px 10px rgba(2,132,199,.18)}.kk-btn-light{background:#edf4fa;color:#24415f;border:1px solid #d7e4f0}
        table{width:100%;border-collapse:collapse}thead th{background:linear-gradient(90deg,#123456,#075985);color:#fff;text-align:left;font-size:11px;font-weight:700;padding:12px 11px;white-space:nowrap;border-bottom:2px solid #38bdf8}tbody td{font-size:12px;color:#334155;padding:12px 11px;border-bottom:1px solid #e1ebf5}tbody tr:nth-child(even){background:#f5faff}tbody tr:hover{background:#eaf6ff}
        .kk-main .bg-white{background:linear-gradient(145deg,#fff,#f8fbff)!important;border-color:#d7e8f7!important;box-shadow:0 5px 18px rgba(15,50,85,.045)}
        /* Kompatibilitas komponen halaman lama agar Course/Enrollment tetap satu desain */
        .page-content{min-height:calc(100vh - 190px);padding:30px 0 44px}
        .page-heading{margin:0 0 22px}.page-heading .eyebrow{color:var(--kk-blue);font-size:10px;font-weight:800;letter-spacing:1.3px;text-transform:uppercase}.page-heading h1{font-size:25px;color:#102b4c;margin:7px 0;font-weight:800;letter-spacing:-.7px}.page-heading p{color:#526781;font-size:13px;line-height:1.7}
        .panel{background:linear-gradient(145deg,#fff,#f8fbff);border:1px solid #d7e8f7;border-radius:13px;padding:20px;box-shadow:0 10px 28px rgba(15,50,85,.07)}.panel-header{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:17px}.panel-header h2{font-size:16px;color:#123456;font-weight:750}.panel-header p{color:#64748b;font-size:11px;margin-top:5px}
        .btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:9px 14px;font-size:12px;font-weight:700;cursor:pointer}.btn-primary{color:white;background:linear-gradient(135deg,#0284c7,#0369a1);box-shadow:0 4px 10px rgba(2,132,199,.18)}.btn-light{background:#edf4fa;color:#24415f;border:1px solid #d7e4f0}
        .table-wrap{width:100%;overflow-x:auto}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}.form-group{display:flex;flex-direction:column;gap:7px}.form-group.full{grid-column:1/-1}.form-group label{color:#123456;font-size:12px;font-weight:700}.form-control{width:100%;padding:10px 11px;border:1px solid #cbddec;border-radius:8px;background:#f8fbff;color:#123456;font-size:12px}.form-control:focus{outline:none;border-color:#0284c7;box-shadow:0 0 0 3px rgba(2,132,199,.13);background:#fff}.form-actions{display:flex;gap:9px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid #edf1f6}.empty-state{text-align:center;padding:30px 15px;color:#64748b;font-size:12px}.status{display:inline-block;padding:5px 9px;border-radius:20px;font-size:10px;font-weight:700;text-transform:capitalize}.status-open{background:#dcfce7;color:#15803d}.status-draft{background:#fef3c7;color:#a16207}.status-closed{background:#fee2e2;color:#b91c1c}.alert{padding:11px 14px;border-radius:8px;margin-bottom:16px;font-size:12px}.alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
        .kk-main input:not([type=checkbox]):not([type=radio]),.kk-main select,.kk-main textarea{font-family:inherit}
        .kk-main .text-sky-700{color:#0369a1}.kk-main .bg-sky-700{background:#0284c7}.kk-main .hover\:bg-sky-800:hover{background:#0369a1}
        @media(max-width:650px){.kk-main{width:calc(100% - 24px);padding:22px 0 32px}.kk-nav-inner{gap:2px}.kk-nav a{font-size:11px;padding:8px}.kk-page-title h1{font-size:21px}.kk-panel{padding:14px}}
    </style>
</head>
<body class="antialiased">
@php
    $user = auth()->user();
    $nav = [
        ['Beranda', 'dashboard', 'dashboard'],
        ['Course', 'courses.index', 'courses.*'],
        ['Participant', 'participants.index', 'participants.*'],
        ['Enrollment', 'enrollments.manage', 'enrollments.*'],
        ['Laporan', 'reports.show', 'reports.*'],
        ['Analitik', 'analytics', 'analytics'],
        ['Profil Saya', 'profile', 'profile'],
    ];
    if ($user && $user->isAdmin()) {
        $nav[] = ['Kelola Akun', 'users.index', 'users.*'];
        $nav[] = ['Audit Log', 'audit-logs.index', 'audit-logs.*'];
    }
@endphp
<header class="kk-header">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
        <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center gap-3">
            <span class="kk-logo">K</span>
            <span><span class="block text-white text-lg font-extrabold tracking-tight">KursusKu</span><span class="block text-sky-200 text-xs mt-0.5">Laravel MVC</span></span>
        </a>
        @if ($user)
            <div class="flex items-center gap-3 text-sm text-white">
                <span class="hidden sm:block text-right leading-tight"><span class="block font-semibold">{{ $user->name }}</span><span class="block text-xs text-sky-200 capitalize mt-1">{{ $user->role }}</span></span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border border-sky-300/40 px-3 py-2 text-xs font-semibold text-sky-100 hover:bg-white/10">Logout</button></form>
            </div>
        @else
            <a href="{{ route('login') }}" class="rounded-lg border border-sky-300/40 px-3 py-2 text-xs font-semibold text-sky-100">Login</a>
        @endif
    </div>
</header>
@if($user)
<nav class="kk-nav"><div class="max-w-6xl mx-auto px-4 py-2 flex flex-wrap items-center gap-1 kk-nav-inner">
    @foreach ($nav as [$label, $route, $pattern])
        @if (Route::has($route))
            @php $href = $route === 'reports.show' ? route($route, 'enrollments') : route($route); @endphp
            <a href="{{ $href }}" class="{{ request()->routeIs($pattern) || ($route === 'dashboard' && request()->routeIs('beranda')) ? 'active' : '' }}">{{ $label }}</a>
        @endif
    @endforeach
</div></nav>
@endif
<main class="kk-main">
    @if (session('success'))<div class="mb-5 rounded-xl border border-sky-200 bg-sky-50 text-sky-800 px-4 py-3 text-sm">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="kk-footer"><div class="max-w-6xl mx-auto px-4 py-5 flex flex-wrap justify-between items-center gap-3 text-xs"><strong class="text-white text-sm">KursusKu</strong><span>© 2026 KursusKu. All Rights Reserved.</span></div></footer>
</body>
</html>
