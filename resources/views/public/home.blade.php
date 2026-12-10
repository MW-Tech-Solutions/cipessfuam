@extends('layouts.public')

@section('title', 'IPESS - JOSTUM | Institute of Procurement, Environmental and Social Standards')

@section('content')
<!-- Active Official Admission Notice Horizontal Marquee Strip (Auto-hides if expired) -->
@if($activeAnnouncement)
    <div class="ipess-notice-bar py-2">
        <div class="container d-flex align-items-center gap-3">
            <span class="badge bg-warning text-dark fw-bold px-2 py-1 flex-shrink-0 shadow-sm">
                <i class="bi bi-megaphone-fill me-1"></i>Official Notice
            </span>
            <div class="ipess-marquee-viewport">
                <div class="ipess-marquee-track">
                    <span class="d-inline-flex align-items-center gap-2">
                        <strong class="text-dark">{{ $activeAnnouncement->title }}</strong>
                        <span class="text-muted">•</span>
                        <span class="text-secondary">{{ \Illuminate\Support\Str::limit($activeAnnouncement->summary, 110) }}</span>
                        <a href="{{ route('media.show', $activeAnnouncement->slug) }}" class="text-forest fw-bold text-decoration-none ms-1">
                            Read Full Notice <i class="bi bi-arrow-right"></i>
                        </a>
                    </span>
                    <span class="d-inline-flex align-items-center gap-2" aria-hidden="true">
                        <strong class="text-dark">{{ $activeAnnouncement->title }}</strong>
                        <span class="text-muted">•</span>
                        <span class="text-secondary">{{ \Illuminate\Support\Str::limit($activeAnnouncement->summary, 110) }}</span>
                        <a href="{{ route('media.show', $activeAnnouncement->slug) }}" class="text-forest fw-bold text-decoration-none ms-1">
                            Read Full Notice <i class="bi bi-arrow-right"></i>
                        </a>
                    </span>
                </div>
            </div>
        </div>
    </div>
@endif

@php
    $trainedMetric = $metrics->firstWhere('display_order', 1) ?? $metrics->first();
    $facultyMetric = $metrics->firstWhere('display_order', 3);
    $currentSession = $siteSettings['academic_session'] ?? '2026/2027';
@endphp
<!-- HERO SECTION: Real IPESS-JOSTUM Campus Photo + Very Light Glass Overlay + Pill Search Bar -->
<section class="ipess-hero-campus" style="background-image: url('{{ asset('images/cipess/hero-campus.jpg') }}');">
    <div class="ipess-hero-light-glass"></div>
    <div class="container ipess-hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8 col-xl-7">
                <div class="ipess-hero-glass-panel">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge rounded-pill bg-white text-forest fw-bold px-3 py-2 shadow-sm">
                            <i class="bi bi-award-fill text-gold me-1"></i> World Bank SPESSE Centre of Excellence
                        </span>
                        <span class="ipess-pulse-badge">
                            <span class="ipess-pulse-dot"></span>
                            {{ $siteSettings['admission_banner_status'] ?? ($currentSession . ' Admissions Open') }}
                        </span>
                    </div>

                    <h1 class="display-5 fw-extrabold text-white mb-2" style="line-height: 1.13; text-shadow: 0 2px 16px rgba(4, 30, 18, 0.38);">
                        Advancing Excellence in <span class="ipess-hero-headline-gold">Procurement, Environmental &amp; Social Standards</span>
                    </h1>

                    <p class="text-white opacity-95 mb-3" style="font-size: 0.98rem; text-shadow: 0 1px 10px rgba(4, 30, 18, 0.4);">
                        Hosted at <strong>Joseph Sarwuan Tarka University, Makurdi (JOSTUM)</strong>—discover accredited Tracks A–E programmes for public officers, industry practitioners, and degree scholars.
                    </p>

                    <!-- Signature Glowing Pill Search Bar -->
                    <form method="GET" action="{{ route('programs') }}" class="ipess-hero-search-pill mb-3">
                        <i class="bi bi-search text-forest fs-5"></i>
                        <input type="text" name="q" placeholder="Search Tracks A–E, Procurement, Environmental, Social, PGD, MSc..." aria-label="Search IPESS programmes">
                        <button type="submit" class="btn btn-ipess fw-bold">Search</button>
                    </form>

                    <!-- Micro-Glass Trust Chips -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="ipess-hero-chip"><i class="bi bi-check-circle-fill text-warning"></i>World Bank Sponsored (Track B)</span>
                        <span class="ipess-hero-chip"><i class="bi bi-check-circle-fill text-warning"></i>Subsidized Executive &amp; PG Tracks</span>
                        @if($trainedMetric)
                            <span class="ipess-hero-chip"><i class="bi bi-check-circle-fill text-warning"></i>{{ number_format($trainedMetric->metric_value) }}{{ $trainedMetric->suffix }} {{ $trainedMetric->label }}</span>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top border-white border-opacity-25">
                        <a href="{{ auth()->check() ? route('applicant.apply') : route('register') }}" class="btn btn-ipess-gold-glow btn-sm px-4 py-2">
                            <i class="bi bi-pencil-square me-1"></i>Apply Now
                        </a>
                        <a href="{{ route('programs') }}" class="btn btn-ipess-glass-light btn-sm px-4 py-2">
                            <i class="bi bi-layers me-1"></i>View All Tracks
                        </a>
                        <div class="ms-lg-auto d-none d-sm-flex align-items-center gap-2">
                            <x-logo-spesse height="28" :light="true" />
                            <x-logo-worldbank height="28" :light="true" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 FLOATING OVERLAP FEATURE CARDS: Three Core IPESS Units -->
<section class="ipess-overlap-deck pb-5">
    <div class="container">
        <div class="row g-4">
            @php
                $unitIconStyles = [
                    'PROC' => 'ipess-soft-icon-emerald',
                    'ENV' => 'ipess-soft-icon-gold',
                    'SOC' => 'ipess-soft-icon-teal',
                ];
            @endphp
            @foreach($units as $unit)
                <div class="col-lg-4">
                    <div class="ipess-overlap-card d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="ipess-soft-icon {{ $unitIconStyles[$unit->code] ?? 'ipess-soft-icon-emerald' }}">
                                <i class="bi {{ $unit->icon_class }}"></i>
                            </div>
                            <span class="badge ipess-badge-soft px-3 py-2">{{ $unit->code }} UNIT</span>
                        </div>
                        <h5 class="fw-extrabold mb-2">{{ $unit->name }}</h5>
                        <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($unit->tagline, 125) }}</p>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('units.show', $unit->slug) }}" class="text-forest fw-bold text-decoration-none small">
                                Explore Unit &amp; Courses <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ auth()->check() ? route('applicant.apply', ['unit_id' => $unit->id]) : route('register') }}" class="btn btn-outline-ipess btn-sm px-3">Apply</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ACADEMIC & EXECUTIVE TRACKS (A - E) -->
<section class="py-5 bg-white border-top border-bottom" id="tracks-section">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Structured Progression</span>
                <h2 class="fw-extrabold mb-1">Academic &amp; Executive Tracks (A – E)</h2>
                <p class="text-muted mb-0">Transparent sponsorship, tuition schedules, and direct online admissions across all five tracks.</p>
            </div>
            <div class="btn-group" role="group" aria-label="Filter academic tracks">
                <button type="button" class="btn btn-ipess btn-sm track-filter-btn active px-3" data-filter="all">All Tracks ({{ $tracks->count() }})</button>
                <button type="button" class="btn btn-outline-ipess btn-sm track-filter-btn px-3" data-filter="executive_short">Executive &amp; Certificate</button>
                <button type="button" class="btn btn-outline-ipess btn-sm track-filter-btn px-3" data-filter="academic_degree">PGD, MSc, PhD &amp; BSc</button>
            </div>
        </div>

        <div class="row g-4" id="tracksGrid">
            @foreach($tracks as $track)
                <div class="col-lg-6 track-item" data-category="{{ $track->category }}">
                    <div class="ipess-modern-card h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-dark px-3 py-2">{{ $track->track_code }}</span>
                                <span class="badge ipess-badge-soft px-2 py-2">{{ $track->funding_label }}</span>
                            </div>
                            <span class="badge {{ $track->status_badge_class }} text-uppercase px-2 py-2">{{ $track->admission_status }}</span>
                        </div>

                        <h5 class="fw-extrabold mb-2">{{ $track->title }}</h5>
                        <p class="small text-muted mb-3">{{ $track->target_audience }}</p>

                        <div class="row g-2 small text-secondary p-3 rounded-3 bg-light mb-3">
                            <div class="col-6">
                                <i class="bi bi-clock text-forest me-1"></i><strong>Duration:</strong> {{ $track->duration }}
                            </div>
                            <div class="col-6">
                                <i class="bi bi-cash-stack text-forest me-1"></i><strong>Tuition:</strong>
                                @if($track->funding_type === 'world_bank_sponsored')
                                    <span class="text-success fw-bold">World Bank Grant</span>
                                @else
                                    NGN {{ number_format($track->fee_amount, 2) }}
                                @endif
                            </div>
                        </div>

                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                            <span class="small text-muted">
                                <i class="bi bi-calendar-event text-forest me-1"></i>
                                Deadline: {{ $track->application_deadline ? $track->application_deadline->format('M d, Y') : 'TBA' }}
                            </span>
                            @if($track->admission_status === 'open')
                                <a href="{{ auth()->check() ? route('applicant.apply', ['track_id' => $track->id]) : route('register') }}" class="btn btn-ipess btn-sm px-3">
                                    Apply for Track <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border px-3 py-2">{{ ucfirst($track->admission_status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- WHY CHOOSE IPESS - JOSTUM (Modern 3x2 Feature Grid) -->
<section class="py-5">
    <div class="container py-lg-2">
        <div class="text-center mb-5">
            <span class="badge ipess-badge-soft px-3 py-2 mb-2">Institutional Advantage</span>
            <h2 class="fw-extrabold mb-2">Why Choose IPESS – JOSTUM?</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 640px;">
                Built to deliver world-class PESS competencies with transparent governance, digital admissions, and real-world MDA readiness.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="ipess-modern-card p-4 h-100">
                    <div class="ipess-soft-icon ipess-soft-icon-emerald mb-3"><i class="bi bi-globe2"></i></div>
                    <h6 class="fw-extrabold mb-2">World Bank SPESSE Backing</h6>
                    <p class="small text-muted mb-0">Globally benchmarked curricula developed in partnership with the World Bank, NUC, and the Federal Ministry of Finance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="ipess-modern-card p-4 h-100">
                    <div class="ipess-soft-icon ipess-soft-icon-gold mb-3"><i class="bi bi-award-fill"></i></div>
                    <h6 class="fw-extrabold mb-2">Transparent Grants &amp; Waivers</h6>
                    <p class="small text-muted mb-0">Clear Track B World Bank sponsorship, subsidized executive and postgraduate fees, and Remita-verified bursary processing.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="ipess-modern-card p-4 h-100">
                    <div class="ipess-soft-icon ipess-soft-icon-teal mb-3"><i class="bi bi-mortarboard-fill"></i></div>
                    <h6 class="fw-extrabold mb-2">Accredited JOSTUM Qualifications</h6>
                    <p class="small text-muted mb-0">Earn recognized executive certificates, advanced diplomas, PGD, MSc, PhD, and 4-year BSc degrees from JOSTUM.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="ipess-modern-card p-4 h-100">
                    <div class="ipess-soft-icon ipess-soft-icon-emerald mb-3"><i class="bi bi-person-workspace"></i></div>
                    <h6 class="fw-extrabold mb-2">
                        @if($facultyMetric)
                            {{ number_format($facultyMetric->metric_value) }}{{ $facultyMetric->suffix }} {{ $facultyMetric->label }}
                        @else
                            Expert Faculty &amp; Industry Advisors
                        @endif
                    </h6>
                    <p class="small text-muted mb-0">Learn directly from senior university professors, BPP procurement specialists, EIA scientists, and social safeguards practitioners.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="ipess-modern-card p-4 h-100">
                    <div class="ipess-soft-icon ipess-soft-icon-gold mb-3"><i class="bi bi-laptop"></i></div>
                    <h6 class="fw-extrabold mb-2">End-to-End Digital Portal</h6>
                    <p class="small text-muted mb-0">Track applications in real time, resolve credential queries online, register courses, and print official admission letters.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="ipess-modern-card p-4 h-100">
                    <div class="ipess-soft-icon ipess-soft-icon-teal mb-3"><i class="bi bi-shield-check"></i></div>
                    <h6 class="fw-extrabold mb-2">Confidential Safeguards Desk</h6>
                    <p class="small text-muted mb-0">Dedicated Grievance Redress, SEAH prevention, and Journey Management reporting with anonymous token tracking.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FROM THE CENTRE LEADER'S DESK (Airy Soft-Tinted Editorial Showcase) -->
<section class="py-5 ipess-section-soft border-top border-bottom">
    <div class="container py-lg-2">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-lg-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-4">
                    @php
                        $clPhoto = $centreLeader?->photo_path ? asset('storage/' . $centreLeader->photo_path) : asset('images/cipess/about-right.png');
                    @endphp
                    <div class="ipess-card overflow-hidden border shadow-sm mx-auto" style="max-width: 340px;">
                        <div class="position-relative bg-light" style="aspect-ratio: 1 / 1;">
                            <img src="{{ $clPhoto }}"
                                 alt="{{ $centreLeader->full_name ?? 'PROFESSOR LAMI ANGELA NNAMONU' }}"
                                 class="w-100 h-100 d-block"
                                 style="object-fit: cover; object-position: center top;">
                            <span class="badge ipess-badge-gold position-absolute top-0 start-0 m-3 shadow-sm px-3 py-2">Centre Directorate</span>
                        </div>
                        <div class="p-3 bg-white border-top">
                            <h6 class="fw-extrabold text-dark mb-0">{{ $centreLeader->full_name ?? 'PROFESSOR LAMI ANGELA NNAMONU' }}</h6>
                            <div class="small text-gold fw-semibold">{{ $centreLeader->titles_credentials ?? 'FICCON, FCSN' }}</div>
                            <div class="small text-forest fw-medium mt-1"><i class="bi bi-award-fill text-gold me-1"></i>{{ $centreLeader->designation ?? 'Centre Leader and Director, IPESS' }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <span class="badge ipess-badge-soft px-3 py-2 mb-2"><i class="bi bi-chat-quote-fill me-1"></i>From the Centre Leader's Desk</span>
                    <h2 class="fw-extrabold mb-3">Building Sustainable National Capacity Under SPESSE</h2>
                    <p class="text-secondary mb-4" style="line-height: 1.8;">
                        {{ \Illuminate\Support\Str::limit($siteSettings['centre_leader_welcome'] ?? '', 580) }}
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <button type="button" class="btn btn-ipess px-4 py-2" data-bs-toggle="modal" data-bs-target="#welcomeAddressModal">
                            <i class="bi bi-file-text me-2"></i>Read Full Welcome Address
                        </button>
                        <a href="{{ route('management') }}" class="btn btn-outline-ipess px-4 py-2">
                            <i class="bi bi-people me-2"></i>Meet the Management Committee
                        </a>
                    </div>
                    <div class="pt-3 border-top d-flex flex-wrap align-items-center gap-3">
                        <x-logo-jostum height="36" />
                        <x-logo-spesse height="32" />
                        <x-logo-worldbank height="32" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VERIFIED M&E IMPACT COUNTERS BAR -->
<section class="ipess-impact-bar py-5">
    <div class="container">
        <div class="row g-4 text-center">
            @foreach($metrics as $metric)
                <div class="col-6 col-lg-3">
                    <div class="p-3">
                        <i class="bi {{ $metric->icon_class }} fs-2 text-warning mb-2 d-block"></i>
                        <div class="display-5 fw-extrabold text-white">
                            {{ number_format($metric->metric_value) }}{{ $metric->suffix }}
                        </div>
                        <div class="small text-light opacity-75 mt-1 fw-medium">{{ $metric->label }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- MANAGEMENT COMMITTEE GRID -->
<section class="py-5 bg-white border-bottom">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Institutional Governance</span>
                <h2 class="fw-extrabold mb-1">IPESS – JOSTUM Management Committee</h2>
                <p class="text-muted mb-0">Principal University Sponsor, Centre Directorate, and Deputy Centre Leaders.</p>
            </div>
            <a href="{{ route('management') }}" class="btn btn-outline-ipess btn-sm px-3">Full Governance Directory <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @foreach($leaders as $leader)
                @php
                    $isTopTwo = in_array($leader->display_order, [1, 2], true);
                    $initials = collect(explode(' ', $leader->full_name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                    $photoUrl = $leader->photo_path ? asset('storage/' . $leader->photo_path) : '';
                @endphp

                @if($isTopTwo)
                    <div class="col-lg-6">
                        <div class="ipess-modern-card h-100 overflow-hidden border-success border-opacity-50">
                            <div class="row g-0 h-100">
                                <div class="col-sm-5 bg-light position-relative">
                                    <div class="w-100 h-100" style="aspect-ratio: 1 / 1; min-height: 240px;">
                                        @if($photoUrl)
                                            <img src="{{ $photoUrl }}" alt="{{ $leader->full_name }}" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center top;">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-success-subtle text-forest fw-extrabold display-5">{{ $initials }}</div>
                                        @endif
                                    </div>
                                    <span class="badge ipess-badge-gold position-absolute top-0 start-0 m-2 shadow-sm">{{ $leader->category_label }}</span>
                                </div>
                                <div class="col-sm-7 p-4 d-flex flex-column">
                                    <h6 class="fw-extrabold mb-0">{{ $leader->full_name }}</h6>
                                    <div class="small text-gold fw-semibold mb-1">{{ $leader->titles_credentials }}</div>
                                    <div class="small fw-semibold text-forest mb-2">{{ $leader->designation }}</div>
                                    <p class="small text-secondary flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($leader->bio, 155) }}</p>
                                    <div class="pt-2 border-top">
                                        <button type="button"
                                                class="btn btn-outline-ipess btn-sm w-100"
                                                data-bs-toggle="modal"
                                                data-bs-target="#leaderProfileModal"
                                                data-name="{{ $leader->full_name }}"
                                                data-credentials="{{ $leader->titles_credentials }}"
                                                data-designation="{{ $leader->designation }}"
                                                data-category="{{ $leader->category_label }}"
                                                data-unit="{{ $leader->unit_name ?? 'IPESS - JOSTUM' }}"
                                                data-bio="{{ $leader->bio }}"
                                                data-photo="{{ $photoUrl }}"
                                                data-initials="{{ $initials }}">
                                            <i class="bi bi-arrows-fullscreen me-1"></i>View Full Profile
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-md-6 col-lg-3">
                        <div class="ipess-modern-card h-100 overflow-hidden d-flex flex-column">
                            <div class="position-relative bg-light" style="aspect-ratio: 1 / 1;">
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $leader->full_name }}" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center top;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-success-subtle text-forest fw-extrabold display-5">{{ $initials }}</div>
                                @endif
                                <span class="badge ipess-badge-soft position-absolute top-0 start-0 m-2 shadow-sm">{{ $leader->category_label }}</span>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h6 class="fw-bold mb-0">{{ $leader->full_name }}</h6>
                                <div class="small text-muted mb-1">{{ $leader->titles_credentials }}</div>
                                <div class="small fw-semibold text-forest mb-2">{{ $leader->designation }}</div>
                                <p class="small text-secondary flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($leader->bio, 90) }}</p>
                                <div class="pt-2 border-top">
                                    <button type="button"
                                            class="btn btn-outline-ipess btn-sm w-100"
                                            data-bs-toggle="modal"
                                            data-bs-target="#leaderProfileModal"
                                            data-name="{{ $leader->full_name }}"
                                            data-credentials="{{ $leader->titles_credentials }}"
                                            data-designation="{{ $leader->designation }}"
                                            data-category="{{ $leader->category_label }}"
                                            data-unit="{{ $leader->unit_name ?? 'IPESS - JOSTUM' }}"
                                            data-bio="{{ $leader->bio }}"
                                            data-photo="{{ $photoUrl }}"
                                            data-initials="{{ $initials }}">
                                        <i class="bi bi-arrows-fullscreen me-1"></i>View Full Profile
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<x-leader-profile-modal />

<!-- LATEST NEWS, EVENTS & QUARTERLY BULLETINS -->
<section class="py-5">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Communications &amp; Publications</span>
                <h2 class="fw-extrabold mb-1">Latest News, Events &amp; Bulletins</h2>
                <p class="text-muted mb-0">Stay informed with SPESSE updates, admissions notices, and quarterly institutional publications.</p>
            </div>
            <a href="{{ route('media.index') }}" class="btn btn-outline-ipess btn-sm px-3">View All Publications <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @foreach($latestPosts as $post)
                <div class="col-md-6 col-lg-3">
                    <div class="ipess-modern-card h-100 overflow-hidden d-flex flex-column">
                        @if($post->cover_image_path)
                            <img src="{{ asset('storage/' . $post->cover_image_path) }}" alt="{{ $post->title }}" class="w-100" style="height: 155px; object-fit: cover;">
                        @else
                            <div class="px-4 py-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                                <span class="badge ipess-badge-soft">{{ $post->type_label }}</span>
                                <span class="small text-muted">{{ $post->published_at?->format('M d, Y') }}</span>
                            </div>
                        @endif
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            @if($post->cover_image_path)
                                <div class="d-flex justify-content-between align-items-center mb-2 small">
                                    <span class="badge ipess-badge-soft">{{ $post->type_label }}</span>
                                    <span class="text-muted">{{ $post->published_at?->format('M d, Y') }}</span>
                                </div>
                            @endif
                            <h6 class="fw-bold mb-2">{{ $post->title }}</h6>
                            <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($post->summary, 110) }}</p>
                            <a href="{{ route('media.show', $post->slug) }}" class="small fw-bold text-forest text-decoration-none mt-2">
                                Read Article <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FREQUENTLY ASKED QUESTIONS -->
<section class="py-5 bg-white border-top">
    <div class="container py-lg-2">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Help &amp; Guidance</span>
                <h2 class="fw-extrabold mb-3">Frequently Asked Questions</h2>
                <p class="text-muted small mb-4">
                    Answers on the World Bank SPESSE mandate, Track A–E eligibility, 200-level transfer CGPA 2.00 policy, and Safeguards reporting.
                </p>
                <a href="{{ route('faqs') }}" class="btn btn-ipess btn-sm px-4"><i class="bi bi-search me-1"></i>Browse All FAQs</a>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="homeFaqAccordion">
                    @foreach($faqs as $idx => $faq)
                        <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }} fw-semibold small" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem{{ $faq->id }}">
                                    <span class="badge ipess-badge-soft me-2">{{ $faq->category }}</span> {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="faqItem{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#homeFaqAccordion">
                                <div class="accordion-body small text-secondary">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DARK ROUNDED CTA BANNER RIGHT ABOVE FOOTER -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="ipess-cta-banner p-4 p-lg-5 d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div class="d-flex align-items-start gap-3" style="max-width: 660px;">
                <div class="rounded-circle bg-white bg-opacity-10 d-none d-sm-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                    <i class="bi bi-send-fill text-warning fs-4"></i>
                </div>
                <div>
                    <h3 class="fw-extrabold text-white mb-1">Ready to Advance Your Career in PESS Standards?</h3>
                    <p class="small text-light opacity-90 mb-0">
                        Apply online for {{ $currentSession }} open tracks or contact the IPESS – JOSTUM Secretariat for institutional MDA nominations and programme inquiries.
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ auth()->check() ? route('applicant.apply') : route('register') }}" class="btn btn-light text-forest fw-bold px-4 py-2">
                    Start Application <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light px-4 py-2">
                    Contact Secretariat
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Full Welcome Address Modal -->
<div class="modal fade" id="welcomeAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-forest"><i class="bi bi-bank me-2"></i>Welcome Address from the Centre Leader &amp; Director</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <x-logo-ipess height="42" />
                    <div class="ms-auto">
                        <x-logo-spesse height="34" />
                    </div>
                </div>
                <div style="white-space: pre-line;" class="text-dark">{{ $siteSettings['centre_leader_welcome'] ?? '' }}</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('register') }}" class="btn btn-ipess btn-sm">Begin Application</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.track-filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.track-filter-btn').forEach(function (b) {
                b.classList.remove('btn-ipess', 'active');
                b.classList.add('btn-outline-ipess');
            });
            this.classList.remove('btn-outline-ipess');
            this.classList.add('btn-ipess', 'active');

            var filter = this.dataset.filter;
            document.querySelectorAll('.track-item').forEach(function (item) {
                if (filter === 'all' || item.dataset.category === filter) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });
</script>
@endpush
