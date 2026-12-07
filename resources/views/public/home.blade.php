@extends('layouts.public')

@section('title', 'IPESS - JOSTUM | Institute of Procurement, Environmental and Social Standards')

@section('content')
<!-- Active Admission Announcement Strip (Auto-hides if expired) -->
@if($activeAnnouncement)
    <div class="bg-warning bg-opacity-25 border-bottom border-warning py-2">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div>
                <span class="badge bg-warning text-dark me-2"><i class="bi bi-megaphone-fill me-1"></i>Official Notice</span>
                <strong class="text-dark">{{ $activeAnnouncement->title }}</strong>
            </div>
            <a href="{{ route('media.show', $activeAnnouncement->slug) }}" class="text-forest fw-semibold text-decoration-none">
                Read Full Notice <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
@endif

<!-- Upgraded Flagship Institutional Hero Section -->
<section class="ipess-hero-flagship py-5">
    <div class="ipess-hero-bg-photo" id="heroBgPhoto" style="background-image: url('{{ asset('images/cipess/hero_2.jpg') }}');"></div>
    <div class="ipess-hero-overlay"></div>
    <div class="container ipess-hero-content py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                    <span class="badge rounded-pill bg-warning text-dark fw-bold px-3 py-2 shadow-sm">
                        <i class="bi bi-award-fill me-1"></i> World Bank-Sponsored SPESSE Centre of Excellence
                    </span>
                    <span class="badge rounded-pill bg-white bg-opacity-10 border border-light border-opacity-25 text-white px-3 py-2">
                        <i class="bi bi-broadcast text-warning me-1"></i> 2026/2027 Session Open
                    </span>
                </div>

                <h1 class="display-4 fw-extrabold text-white mb-3" style="line-height: 1.12;">
                    Building Africa's Next Generation of <span class="text-warning">PESS</span> Leaders
                </h1>
                <p class="lead text-light opacity-90 mb-4" style="max-width: 620px;">
                    The <strong>Institute of Procurement, Environmental and Social Standards (IPESS)</strong> at <strong>Joseph Sarwuan Tarka University, Makurdi (JOSTUM)</strong> delivers globally benchmarked executive, certificate, postgraduate, and degree programmes across Nigeria's public and private sectors.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ auth()->check() ? route('applicant.apply') : route('register') }}" class="btn btn-ipess-gold btn-lg px-4 py-3 shadow">
                        <i class="bi bi-pencil-square me-2"></i>Start 2026/2027 Application
                    </a>
                    <a href="{{ route('programs') }}" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="bi bi-layers me-2"></i>Explore Tracks A – E
                    </a>
                </div>

                <!-- Hero Quick Impact Pills & Partner Marks -->
                <div class="row g-2 g-md-3 mb-4">
                    <div class="col-4">
                        <div class="ipess-hero-stat-pill">
                            <div class="h4 fw-extrabold text-warning mb-0">1,053+</div>
                            <div class="small text-light opacity-75">Trained Professionals</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="ipess-hero-stat-pill">
                            <div class="h4 fw-extrabold text-white mb-0">Tracks A–E</div>
                            <div class="small text-light opacity-75">Executive to PhD &amp; BSc</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="ipess-hero-stat-pill">
                            <div class="h4 fw-extrabold text-warning mb-0">3 Units</div>
                            <div class="small text-light opacity-75">PROC • ENV • SOC</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 pt-2 border-top border-light border-opacity-10">
                    <x-logo-spesse height="34" :light="true" />
                    <x-logo-worldbank height="34" :light="true" />
                    <div class="ms-auto d-none d-md-flex align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 hero-slide-btn active" data-bg="{{ asset('images/cipess/hero_2.jpg') }}" title="Campus View 1">01</button>
                        <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 hero-slide-btn" data-bg="{{ asset('images/cipess/hero_1.jpg') }}" title="Campus View 2">02</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ipess-hero-glass text-dark p-4">
                    <div class="position-relative mb-3 overflow-hidden rounded-3 border">
                        <img src="{{ asset('images/cipess/our-mandate.jpg') }}" alt="IPESS - JOSTUM Campus & Training" class="w-100" style="height: 175px; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 end-0 p-2 px-3 text-white small fw-semibold" style="background: linear-gradient(transparent, rgba(6,45,28,0.92));">
                            <i class="bi bi-geo-alt-fill text-warning me-1"></i>IPESS Complex, JOSTUM, Makurdi
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <x-logo-jostum height="38" />
                        <span class="badge ipess-badge-soft">NUC &amp; WB</span>
                    </div>

                    <h6 class="fw-bold text-forest mb-2">
                        <i class="bi bi-shield-check me-2 text-gold"></i>Transparent Sponsorship &amp; Tuition Guide
                    </h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-3">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span><strong>Track B (Advanced Certificate):</strong> World Bank SPESSE Full Grant Sponsorship available for verified cohorts.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-forest mt-1"></i>
                            <span><strong>Tracks A, C &amp; D:</strong> Subsidized SPESSE tuition with JOSTUM staff waiver options via Bursary.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-gold mt-1"></i>
                            <span><strong>Track E (4-Year BSc):</strong> UTME, Direct Entry &amp; 200-Level Transfer (min. 2.00 CGPA).</span>
                        </li>
                    </ul>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                        <a href="{{ route('safeguards.index') }}" class="text-muted text-decoration-none"><i class="bi bi-shield-lock text-forest me-1"></i>Safeguards Portal</a>
                        <a href="{{ route('faqs') }}" class="fw-bold text-forest text-decoration-none">Read Fee FAQs <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Three Core Academic Units -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge ipess-badge-soft px-3 py-2 mb-2">Three Specialized Pillars</span>
            <h2 class="fw-bold">Core Academic &amp; Capacity Units</h2>
            <p class="text-muted mx-auto" style="max-width: 680px;">
                Every IPESS academic track is anchored within three specialized units led by senior professors and industry practitioners.
            </p>
        </div>

        <div class="row g-4">
            @foreach($units as $unit)
                <div class="col-lg-4">
                    <div class="ipess-card ipess-card-hover h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="ipess-icon-box">
                                <i class="bi {{ $unit->icon_class }}"></i>
                            </div>
                            <span class="badge ipess-badge-gold">{{ $unit->code }} UNIT</span>
                        </div>
                        <h4 class="fw-bold mb-2">{{ $unit->name }}</h4>
                        <p class="text-muted small mb-3">{{ $unit->tagline }}</p>
                        <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($unit->overview, 165) }}</p>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <a href="{{ route('units.show', $unit->slug) }}" class="text-forest fw-semibold text-decoration-none small">
                                View Mandate &amp; Courses <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ auth()->check() ? route('applicant.apply', ['unit_id' => $unit->id]) : route('register') }}" class="btn btn-sm btn-outline-ipess">Apply</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- From the Centre Leader's Desk -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-4">
                @php
                    $clPhoto = $centreLeader?->photo_path ? asset('storage/' . $centreLeader->photo_path) : asset('images/cipess/about-right.png');
                @endphp
                <div class="ipess-card overflow-hidden border shadow-sm mx-auto" style="max-width: 360px;">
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
                <p class="text-secondary" style="line-height: 1.75;">
                    {{ \Illuminate\Support\Str::limit($siteSettings['centre_leader_welcome'] ?? '', 560) }}
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <button type="button" class="btn btn-ipess px-4" data-bs-toggle="modal" data-bs-target="#welcomeAddressModal">
                        <i class="bi bi-file-text me-2"></i>Read Full Welcome Address
                    </button>
                    <a href="{{ route('management') }}" class="btn btn-outline-ipess px-4">
                        <i class="bi bi-people me-2"></i>Meet the Management Committee
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filterable Academic Tracks (A - E) Showcase -->
<section class="py-5" id="tracks-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Structured Progression</span>
                <h2 class="fw-bold mb-1">Academic &amp; Executive Tracks (A - E)</h2>
                <p class="text-muted mb-0">Filter programmes by category and apply directly into open 2026/2027 tracks.</p>
            </div>
            <div class="btn-group" role="group" aria-label="Filter academic tracks">
                <button type="button" class="btn btn-ipess btn-sm track-filter-btn active" data-filter="all">All Tracks (5)</button>
                <button type="button" class="btn btn-outline-ipess btn-sm track-filter-btn" data-filter="executive_short">Executive &amp; Certificate</button>
                <button type="button" class="btn btn-outline-ipess btn-sm track-filter-btn" data-filter="academic_degree">PGD, MSc, PhD &amp; BSc</button>
            </div>
        </div>

        <div class="row g-4" id="tracksGrid">
            @foreach($tracks as $track)
                <div class="col-lg-6 track-item" data-category="{{ $track->category }}">
                    <div class="ipess-card ipess-card-hover h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge bg-dark">{{ $track->track_code }}</span>
                            <div class="d-flex gap-2">
                                <span class="badge ipess-badge-soft">{{ $track->funding_label }}</span>
                                <span class="badge {{ $track->status_badge_class }} text-uppercase">{{ $track->admission_status }}</span>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $track->title }}</h5>
                        <p class="small text-muted mb-3">{{ $track->target_audience }}</p>
                        <div class="row g-2 small text-secondary mb-3">
                            <div class="col-6"><i class="bi bi-clock text-forest me-1"></i><strong>Duration:</strong> {{ $track->duration }}</div>
                            <div class="col-6">
                                <i class="bi bi-cash-stack text-forest me-1"></i><strong>Fee:</strong>
                                @if($track->funding_type === 'world_bank_sponsored')
                                    <span class="text-success fw-semibold">World Bank Grant</span>
                                @else
                                    NGN {{ number_format($track->fee_amount, 2) }}
                                @endif
                            </div>
                        </div>
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="small text-muted">
                                <i class="bi bi-calendar-event me-1"></i>
                                Deadline: {{ $track->application_deadline ? $track->application_deadline->format('M d, Y') : 'TBA' }}
                            </span>
                            @if($track->admission_status === 'open')
                                <a href="{{ auth()->check() ? route('applicant.apply', ['track_id' => $track->id]) : route('register') }}" class="btn btn-ipess btn-sm">
                                    <i class="bi bi-send me-1"></i>Apply for This Track
                                </a>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border">Applications {{ ucfirst($track->admission_status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Database-Driven M&E Impact Counters Bar -->
<section class="ipess-impact-bar py-5">
    <div class="container">
        <div class="row g-4 text-center">
            @foreach($metrics as $metric)
                <div class="col-6 col-lg-3">
                    <div class="p-3">
                        <i class="bi {{ $metric->icon_class }} fs-2 text-warning mb-2 d-block"></i>
                        <div class="display-6 fw-extrabold text-white">
                            {{ number_format($metric->metric_value) }}{{ $metric->suffix }}
                        </div>
                        <div class="small text-light opacity-75 mt-1">{{ $metric->label }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Management Committee Grid -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Institutional Governance</span>
                <h2 class="fw-bold mb-1">IPESS - JOSTUM Management Committee</h2>
                <p class="text-muted mb-0">Principal University Sponsor, Centre Directorate, and Deputy Centre Leaders.</p>
            </div>
            <a href="{{ route('management') }}" class="btn btn-outline-ipess btn-sm">Full Governance Directory <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @foreach($leaders as $leader)
                @php
                    $isTopTwo = in_array($leader->display_order, [1, 2], true);
                    $initials = collect(explode(' ', $leader->full_name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                    $photoUrl = $leader->photo_path ? asset('storage/' . $leader->photo_path) : '';
                @endphp

                @if($isTopTwo)
                    <!-- Side-by-side Executive Card for Principal Officer & Centre Leader (Zero Face Cropping) -->
                    <div class="col-lg-6">
                        <div class="ipess-card ipess-card-hover h-100 overflow-hidden border-success border-opacity-50">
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
                    <!-- Square 1:1 Portrait Card for Deputy Leaders & Deputy Director -->
                    <div class="col-md-6 col-lg-3">
                        <div class="ipess-card ipess-card-hover h-100 overflow-hidden d-flex flex-column">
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

<!-- Latest News, Events & Quarterly Bulletins -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Communications &amp; Publications</span>
                <h2 class="fw-bold mb-1">Latest News, Events &amp; Quarterly Bulletins</h2>
            </div>
            <a href="{{ route('media.index') }}" class="btn btn-outline-ipess btn-sm">View All Publications <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @foreach($latestPosts as $post)
                <div class="col-md-6 col-lg-3">
                    <div class="ipess-card ipess-card-hover h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge ipess-badge-soft">{{ $post->type_label }}</span>
                            <span class="small text-muted">{{ $post->published_at?->format('M d, Y') }}</span>
                        </div>
                        <h6 class="fw-bold mb-2">{{ $post->title }}</h6>
                        <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($post->summary, 115) }}</p>
                        <a href="{{ route('media.show', $post->slug) }}" class="small fw-semibold text-forest text-decoration-none mt-2">
                            Read More <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Accordion FAQs Preview -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <span class="badge ipess-badge-soft px-3 py-2 mb-2">Help &amp; Guidance</span>
                <h2 class="fw-bold mb-3">Frequently Asked Questions</h2>
                <p class="text-muted small mb-4">
                    Key information regarding the World Bank SPESSE mandate, Track A-E eligibility, 200-level transfer CGPA requirements, and confidential Safeguards reporting.
                </p>
                <a href="{{ route('faqs') }}" class="btn btn-ipess btn-sm"><i class="bi bi-search me-1"></i>Search All FAQs</a>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="homeFaqAccordion">
                    @foreach($faqs as $idx => $faq)
                        <div class="accordion-item border mb-2 rounded overflow-hidden">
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
    document.querySelectorAll('.hero-slide-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.hero-slide-btn').forEach(b => b.classList.remove('active', 'btn-warning', 'text-dark'));
            this.classList.add('active', 'btn-warning', 'text-dark');
            document.getElementById('heroBgPhoto').style.backgroundImage = "url('" + this.dataset.bg + "')";
        });
    });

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
