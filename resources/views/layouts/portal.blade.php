<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IPESS Portal') | IPESS - JOSTUM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/cipess/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/ipess-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $user = auth()->user();
    $role = $user?->role;
@endphp
<div class="portal-wrapper">
    <!-- Responsive Portal Sidebar -->
    <aside class="portal-sidebar p-3 d-none d-lg-flex no-print">
        <a href="{{ route('home') }}" class="text-decoration-none mb-3 pb-3 border-bottom border-light border-opacity-10">
            <x-logo-ipess height="40" :light="true" />
        </a>

        <div class="mb-3 px-2 py-2 rounded bg-white bg-opacity-10">
            <div class="small fw-semibold text-white text-truncate">{{ $user->name }}</div>
            <div class="small text-warning" style="font-size: 0.76rem;">
                <i class="bi bi-person-badge me-1"></i>{{ $user->role_label }}
            </div>
            @if($user->staff_or_matric_no)
                <div class="text-light opacity-75" style="font-size: 0.72rem;">ID: {{ $user->staff_or_matric_no }}</div>
            @endif
        </div>

        <nav class="nav flex-column flex-grow-1">
            <div class="text-uppercase text-light opacity-50 px-2 mb-1" style="font-size: 0.7rem; letter-spacing: 0.08em;">Role Workspace</div>

            @if(in_array($role, ['applicant', 'student', 'public', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('applicant.dashboard', 'applicant.applications.*') ? 'active' : '' }}" href="{{ route('applicant.dashboard') }}">
                    <i class="bi bi-file-earmark-text"></i> Applicant Portal
                </a>
                <a class="nav-link {{ request()->routeIs('applicant.apply') ? 'active' : '' }}" href="{{ route('applicant.apply') }}">
                    <i class="bi bi-plus-circle"></i> New Application
                </a>
            @endif

            @if(in_array($role, ['student', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('student.*') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                    <i class="bi bi-mortarboard"></i> Student / Trainee Desk
                </a>
            @endif

            @if(in_array($role, ['admissions', 'management', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('admissions.*') ? 'active' : '' }}" href="{{ route('admissions.dashboard') }}">
                    <i class="bi bi-clipboard2-check"></i> Admissions &amp; Registry
                </a>
            @endif

            @if(in_array($role, ['unit_coordinator', 'management', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('coordinator.*') ? 'active' : '' }}" href="{{ route('coordinator.dashboard') }}">
                    <i class="bi bi-diagram-3"></i> Unit Coordinator Desk
                </a>
            @endif

            @if(in_array($role, ['bursary', 'management', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('bursary.*') ? 'active' : '' }}" href="{{ route('bursary.dashboard') }}">
                    <i class="bi bi-cash-coin"></i> Bursary &amp; Finance
                </a>
            @endif

            @if(in_array($role, ['safeguards', 'management', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('safeguards.admin.*') ? 'active' : '' }}" href="{{ route('safeguards.admin.dashboard') }}">
                    <i class="bi bi-shield-check"></i> Safeguards Committee
                </a>
            @endif

            @if(in_array($role, ['media_editor', 'management', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('cms.*') ? 'active' : '' }}" href="{{ route('cms.dashboard') }}">
                    <i class="bi bi-newspaper"></i> Media &amp; CMS Editor
                </a>
            @endif

            @if(in_array($role, ['management', 'super_admin']))
                <a class="nav-link {{ request()->routeIs('management.dashboard') ? 'active' : '' }}" href="{{ route('management.dashboard') }}">
                    <i class="bi bi-graph-up-arrow"></i> Executive Analytics
                </a>
            @endif

            @if($role === 'super_admin')
                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-gear-wide-connected"></i> Super Admin &amp; MySQLi
                </a>
            @endif

            <div class="text-uppercase text-light opacity-50 px-2 mt-3 mb-1" style="font-size: 0.7rem; letter-spacing: 0.08em;">Public Website</div>
            <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-globe2"></i> View Public Site</a>
            <a class="nav-link" href="{{ route('safeguards.index') }}"><i class="bi bi-shield-exclamation"></i> Safeguards Form</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-3 pt-3 border-top border-light border-opacity-10">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Sign Out
            </button>
        </form>
    </aside>

    <!-- Main Content Column -->
    <div class="portal-main">
        <header class="portal-topbar d-flex justify-content-between align-items-center gap-3 no-print">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobilePortalNav">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold">@yield('page_title', 'Portal Dashboard')</h5>
                    <div class="small text-muted">@yield('page_subtitle', 'IPESS - JOSTUM Institutional Management Portal')</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge ipess-badge-soft d-none d-sm-inline-block"><i class="bi bi-calendar3 me-1"></i>{{ $siteSettings['academic_session'] ?? '2026/2027' }}</span>
                <a href="{{ route('home') }}" class="btn btn-outline-ipess btn-sm"><i class="bi bi-house me-1"></i>Website</a>
            </div>
        </header>

        <div class="p-3 p-md-4 flex-grow-1">
            <x-flash-toasts />

            @yield('content')
        </div>
    </div>
</div>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start text-bg-dark no-print" tabindex="-1" id="mobilePortalNav" style="background-color: var(--ipess-forest-dark) !important;">
    <div class="offcanvas-header border-bottom border-light border-opacity-10">
        <x-logo-ipess height="34" :light="true" />
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div class="mb-3 small">
            <div class="fw-bold">{{ $user->name }}</div>
            <div class="text-warning">{{ $user->role_label }}</div>
        </div>
        <div class="d-grid gap-2">
            <a class="btn btn-outline-light btn-sm text-start" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>My Dashboard</a>
            <a class="btn btn-outline-light btn-sm text-start" href="{{ route('home') }}"><i class="bi bi-globe2 me-2"></i>Public Website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-warning btn-sm w-100 text-dark fw-semibold"><i class="bi bi-box-arrow-left me-1"></i>Sign Out</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
