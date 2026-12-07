@extends('layouts.public')

@section('title', 'About IPESS & SPESSE | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-bank me-1"></i>Institutional Mandate</span>
        <h1 class="fw-bold text-white mb-2">About IPESS - JOSTUM</h1>
        <p class="text-light opacity-90 mb-0" style="max-width: 720px;">
            The Institute of Procurement, Environmental and Social Standards (IPESS) at Joseph Sarwuan Tarka University, Makurdi (JOSTUM) is a World Bank-sponsored Centre of Excellence under the SPESSE Project.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="ipess-card p-4 p-md-5 mb-4">
                    <div class="mb-4 overflow-hidden rounded-3 border">
                        <img src="{{ asset('images/cipess/our-mandate.jpg') }}" alt="IPESS - JOSTUM Institutional Mandate" class="img-fluid w-100" style="max-height: 360px; object-fit: cover;">
                    </div>
                    <h3 class="fw-bold text-forest mb-3">Our SPESSE Mandate &amp; Raison d'etre</h3>
                    <p>
                        The Sustainable Procurement, Environmental and Social Standards Enhancement (SPESSE) Project is a flagship capacity-building partnership between the Federal Government of Nigeria, the National Universities Commission (NUC), and the World Bank. IPESS-JOSTUM was established to address critical national skill gaps in public procurement governance, environmental impact management, and social safeguards compliance.
                    </p>
                    <p>
                        Hosted by Joseph Sarwuan Tarka University, Makurdi (JOSTUM), the Institute delivers multidisciplinary short executive modules, advanced certificate tracks, postgraduate diplomas, professional and academic master's degrees, doctoral research, and undergraduate programmes tailored to Federal and State MDAs, private corporations, NGOs, and fresh graduates.
                    </p>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-light border h-100">
                                <h6 class="fw-bold text-forest"><i class="bi bi-eye-fill me-2 text-gold"></i>Our Vision</h6>
                                <p class="small text-secondary mb-0">To be Africa's foremost Centre of Excellence for training, research, and institutional advisory in Sustainable Procurement, Environmental, and Social Standards.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-light border h-100">
                                <h6 class="fw-bold text-forest"><i class="bi bi-bullseye me-2 text-gold"></i>Our Mission</h6>
                                <p class="small text-secondary mb-0">To produce ethically grounded, technically proficient PESS professionals through globally benchmarked curricula, digital governance tools, and strong public-private collaboration.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ipess-card p-4">
                    <h5 class="fw-bold mb-3">Three Academic Pillars</h5>
                    <div class="list-group list-group-flush">
                        @foreach($units as $unit)
                            <a href="{{ route('units.show', $unit->slug) }}" class="list-group-item list-group-item-action py-3 px-0 d-flex align-items-start gap-3">
                                <div class="ipess-icon-box flex-shrink-0"><i class="bi {{ $unit->icon_class }}"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $unit->name }} <span class="badge ipess-badge-soft ms-1">{{ $unit->code }}</span></div>
                                    <div class="small text-muted">{{ $unit->tagline }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ipess-card p-4 mb-4">
                    <h6 class="fw-bold text-forest mb-3">Institutional Partners</h6>
                    <div class="d-grid gap-3">
                        <x-logo-jostum height="44" />
                        <x-logo-spesse height="38" />
                        <x-logo-worldbank height="38" />
                    </div>
                </div>

                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Verified M&amp;E Impact</h6>
                    <div class="d-grid gap-3">
                        @foreach($metrics as $metric)
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                <span class="small text-muted"><i class="bi {{ $metric->icon_class }} text-forest me-2"></i>{{ $metric->label }}</span>
                                <span class="fw-bold text-forest">{{ number_format($metric->metric_value) }}{{ $metric->suffix }}</span>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('management') }}" class="btn btn-ipess btn-sm w-100 mt-4">View Management Committee</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
