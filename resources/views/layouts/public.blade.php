<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IPESS - JOSTUM | Centre of Excellence')</title>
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
    <!-- Institutional Top Utility Bar -->
    <div class="ipess-utility-bar py-2 no-print">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span><i class="bi bi-telephone-fill text-warning me-1"></i> {{ $siteSettings['official_phone'] ?? '+234 8066 321 522' }}</span>
                <span><i class="bi bi-envelope-fill text-warning me-1"></i> <a href="mailto:{{ $siteSettings['official_email'] ?? 'cipess@cipessfuam.edu.ng' }}">{{ $siteSettings['official_email'] ?? 'cipess@cipessfuam.edu.ng' }}</a></span>
                <span class="d-none d-lg-inline-flex align-items-center badge rounded-pill text-bg-success bg-opacity-75 fw-normal">
                    <i class="bi bi-broadcast me-1"></i> {{ $siteSettings['admission_banner_status'] ?? '2026/2027 Admissions Open' }}
                </span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('safeguards.index') }}" class="fw-semibold text-warning">
                    <i class="bi bi-shield-exclamation me-1"></i> Safeguards Quick Report
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-warning text-dark fw-semibold py-0 px-2">
                        <i class="bi bi-speedometer2 me-1"></i> My Portal
                    </a>
                @else
                    <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i> Portal Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light py-0 px-2">Register</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Single Unified Bootstrap 5 Navigation Bar -->
    <nav class="navbar navbar-expand-lg ipess-navbar sticky-top no-print">
        <div class="container">
            <a class="navbar-brand py-1" href="{{ route('home') }}">
                <x-logo-ipess height="46" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ipessMainNav" aria-controls="ipessMainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="ipessMainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('about', 'management') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Governance
                        </a>
                        <ul class="dropdown-menu border shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('about') }}"><i class="bi bi-bank me-2 text-forest"></i>About IPESS &amp; SPESSE</a></li>
                            <li><a class="dropdown-item" href="{{ route('management') }}"><i class="bi bi-people me-2 text-forest"></i>Management Committee</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('units.show', 'programs') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Academics
                        </a>
                        <ul class="dropdown-menu border shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('programs') }}"><i class="bi bi-layers me-2 text-forest"></i>Academic Tracks (A - E)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('units.show', 'procurement-management') }}"><i class="bi bi-briefcase me-2 text-forest"></i>Procurement Management</a></li>
                            <li><a class="dropdown-item" href="{{ route('units.show', 'environmental-sustainability') }}"><i class="bi bi-tree me-2 text-forest"></i>Environmental Sustainability</a></li>
                            <li><a class="dropdown-item" href="{{ route('units.show', 'sustainable-social-development') }}"><i class="bi bi-people-fill me-2 text-forest"></i>Sustainable Social Development</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('media.*') ? 'active' : '' }}" href="{{ route('media.index') }}">Media &amp; Bulletins</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('safeguards.*') ? 'active' : '' }}" href="{{ route('safeguards.index') }}">Safeguards</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('faqs') ? 'active' : '' }}" href="{{ route('faqs') }}">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-ipess btn-sm px-3">
                                <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-ipess btn-sm px-3">
                                <i class="bi bi-pencil-square me-1"></i> Apply Now
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Global Floating Auto-Dismiss Toast Notifications -->
    <x-flash-toasts />

    <main>
        @yield('content')
    </main>

    <!-- 4-Column Institutional Footer -->
    <footer class="ipess-footer pt-5 pb-4 mt-5 no-print">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <x-logo-ipess height="44" :light="true" />
                    </div>
                    <p class="small mb-3">
                        A World Bank-sponsored Centre of Excellence under the Sustainable Procurement, Environmental and Social Standards Enhancement (SPESSE) Project at Joseph Sarwuan Tarka University, Makurdi (JOSTUM).
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <x-logo-spesse height="32" :light="true" />
                        <x-logo-worldbank height="32" :light="true" />
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <h6 class="mb-3">Institutional</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right me-1"></i>About IPESS</a></li>
                        <li><a href="{{ route('management') }}"><i class="bi bi-chevron-right me-1"></i>Management Committee</a></li>
                        <li><a href="{{ route('programs') }}"><i class="bi bi-chevron-right me-1"></i>Academic Tracks A - E</a></li>
                        <li><a href="{{ route('media.index') }}"><i class="bi bi-chevron-right me-1"></i>News &amp; Bulletins</a></li>
                        <li><a href="{{ route('faqs') }}"><i class="bi bi-chevron-right me-1"></i>FAQs</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <h6 class="mb-3">Core Units &amp; Safeguards</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('units.show', 'procurement-management') }}"><i class="bi bi-briefcase me-1"></i>Procurement Management</a></li>
                        <li><a href="{{ route('units.show', 'environmental-sustainability') }}"><i class="bi bi-tree me-1"></i>Environmental Sustainability</a></li>
                        <li><a href="{{ route('units.show', 'sustainable-social-development') }}"><i class="bi bi-people me-1"></i>Sustainable Social Development</a></li>
                        <li><a href="{{ route('safeguards.index') }}" class="text-warning"><i class="bi bi-shield-check me-1"></i>Submit Safeguards Report</a></li>
                        <li><a href="{{ route('safeguards.track') }}"><i class="bi bi-search me-1"></i>Track Grievance Token</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="mb-3">Contact Secretariat</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><i class="bi bi-geo-alt-fill text-warning me-2"></i>{{ $siteSettings['campus_address'] ?? 'IPESS Complex, JOSTUM, Makurdi, Benue State' }}</li>
                        <li><i class="bi bi-telephone-fill text-warning me-2"></i>{{ $siteSettings['official_phone'] ?? '+234 8066 321 522' }}</li>
                        <li><i class="bi bi-envelope-fill text-warning me-2"></i>{{ $siteSettings['official_email'] ?? 'cipess@cipessfuam.edu.ng' }}</li>
                        <li><i class="bi bi-clock-fill text-warning me-2"></i>{{ $siteSettings['office_hours'] ?? 'Mon - Fri: 8:00 AM - 5:00 PM' }}</li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small text-secondary">
                <span>&copy; {{ date('Y') }} Institute of Procurement, Environmental and Social Standards (IPESS), JOSTUM. All rights reserved.</span>
                <span><i class="bi bi-shield-lock me-1"></i> Powered by World Bank SPESSE Capacity Initiative</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
