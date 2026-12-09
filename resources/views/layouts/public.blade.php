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
    <!-- LINE 1: Executive Institutional Top Utility Strip (Strict 1-Line on Mobile & Desktop) -->
    <div class="ipess-utility-bar no-print">
        <div class="container">
            <div class="ipess-utility-inner">
                <div class="ipess-utility-left">
                    <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['official_phone'] ?? '+2348066321522') }}" class="ipess-utility-item">
                        <i class="bi bi-telephone-fill text-warning"></i>
                        <span>{{ $siteSettings['official_phone'] ?? '+234 8066 321 522' }}</span>
                    </a>
                    <a href="mailto:{{ $siteSettings['official_email'] ?? 'cipess@cipessfuam.edu.ng' }}" class="ipess-utility-item d-none d-md-inline-flex">
                        <i class="bi bi-envelope-fill text-warning"></i>
                        <span>{{ $siteSettings['official_email'] ?? 'cipess@cipessfuam.edu.ng' }}</span>
                    </a>
                    <span class="ipess-live-pill d-none d-xl-inline-flex">
                        <span class="ipess-live-dot"></span>
                        {{ $siteSettings['admission_banner_status'] ?? '2026/2027 Admissions Open' }}
                    </span>
                </div>

                <div class="ipess-utility-right">
                    <a href="{{ route('safeguards.index') }}" class="ipess-utility-safeguard">
                        <i class="bi bi-shield-exclamation"></i>
                        <span class="d-none d-sm-inline">Safeguards Report</span>
                        <span class="d-inline d-sm-none">Safeguards</span>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="ipess-utility-cta">
                            <i class="bi bi-speedometer2"></i> My Portal
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="ipess-utility-item">
                            <i class="bi bi-box-arrow-in-right text-warning"></i>
                            <span class="d-none d-sm-inline">Portal Login</span>
                            <span class="d-inline d-sm-none">Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="ipess-utility-outline d-none d-md-inline-flex">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- LINE 2: Main Sticky Navigation Bar (Strict 1-Line Mobile Row + Modern Dropdowns) -->
    <nav class="navbar navbar-expand-lg ipess-navbar sticky-top no-print">
        <div class="container">
            <div class="ipess-nav-header-row">
                <a class="navbar-brand py-0 me-0 ipess-brand-wrap" href="{{ route('home') }}">
                    <x-logo-ipess height="44" />
                </a>

                <div class="d-flex align-items-center gap-2 d-lg-none">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-ipess btn-sm rounded-pill px-3 py-1">
                            <i class="bi bi-grid-1x2-fill me-1"></i>Portal
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-ipess btn-sm rounded-pill px-3 py-1">
                            Apply
                        </a>
                    @endauth
                    <button class="navbar-toggler ipess-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ipessMainNav" aria-controls="ipessMainNav" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                </div>
            </div>

            <div class="collapse navbar-collapse" id="ipessMainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 pt-3 pt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('about', 'management') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Governance
                        </a>
                        <ul class="dropdown-menu ipess-dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('about') }}">
                                    <span class="ipess-dd-icon"><i class="bi bi-bank"></i></span>
                                    <span>
                                        <strong class="d-block">About IPESS &amp; SPESSE</strong>
                                        <small class="text-muted">Institutional mandate &amp; vision</small>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('management') }}">
                                    <span class="ipess-dd-icon"><i class="bi bi-people"></i></span>
                                    <span>
                                        <strong class="d-block">Management Committee</strong>
                                        <small class="text-muted">Principal officers &amp; directorate</small>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('units.show', 'programs') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Academics
                        </a>
                        <ul class="dropdown-menu ipess-dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('programs') }}">
                                    <span class="ipess-dd-icon"><i class="bi bi-layers"></i></span>
                                    <span>
                                        <strong class="d-block">Academic Tracks (A – E)</strong>
                                        <small class="text-muted">Executive, PGD, MSc, PhD &amp; BSc</small>
                                    </span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('units.show', 'procurement-management') }}">
                                    <span class="ipess-dd-icon"><i class="bi bi-briefcase"></i></span>
                                    <span><strong class="d-block">Procurement Management</strong></span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('units.show', 'environmental-sustainability') }}">
                                    <span class="ipess-dd-icon"><i class="bi bi-tree"></i></span>
                                    <span><strong class="d-block">Environmental Sustainability</strong></span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('units.show', 'sustainable-social-development') }}">
                                    <span class="ipess-dd-icon"><i class="bi bi-people-fill"></i></span>
                                    <span><strong class="d-block">Sustainable Social Development</strong></span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('media.*') ? 'active' : '' }}" href="{{ route('media.index') }}">Media</a>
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
                    <li class="nav-item ms-lg-2 d-none d-lg-block">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-ipess btn-sm rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-ipess btn-sm rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-pencil-square me-1"></i> Apply Now
                            </a>
                        @endauth
                    </li>
                    <li class="nav-item d-lg-none mt-2 pt-2 border-top d-flex gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-ipess btn-sm flex-fill">My Portal Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-ipess btn-sm flex-fill">Portal Login</a>
                            <a href="{{ route('register') }}" class="btn btn-ipess btn-sm flex-fill">Apply Now</a>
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
