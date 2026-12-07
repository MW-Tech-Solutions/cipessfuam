@extends('layouts.public')

@section('title', 'Academic Tracks (A - E) | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-layers-fill me-1"></i>SPESSE Curriculum Framework</span>
        <h1 class="fw-bold text-white mb-2">Academic &amp; Executive Tracks (A - E)</h1>
        <p class="text-light opacity-90 mb-0">Compare durations, entry requirements, sponsorship status, and tuition across all five IPESS tracks.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('programs') }}" class="btn btn-sm {{ !$category ? 'btn-ipess' : 'btn-outline-ipess' }}">All Tracks</a>
            <a href="{{ route('programs', ['category' => 'executive_short']) }}" class="btn btn-sm {{ $category === 'executive_short' ? 'btn-ipess' : 'btn-outline-ipess' }}">Executive &amp; Certificate (A - B)</a>
            <a href="{{ route('programs', ['category' => 'academic_degree']) }}" class="btn btn-sm {{ $category === 'academic_degree' ? 'btn-ipess' : 'btn-outline-ipess' }}">Degree &amp; Postgraduate (C - E)</a>
        </div>

        <div class="ipess-card p-4 mb-5">
            <h5 class="fw-bold mb-3">Track A - E Comparison Matrix</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Track</th>
                            <th>Programme Title</th>
                            <th>Duration &amp; Delivery</th>
                            <th>Entry Requirements</th>
                            <th>Funding &amp; Fee</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tracks as $track)
                            <tr>
                                <td><span class="badge bg-dark">{{ $track->track_code }}</span></td>
                                <td class="fw-semibold">{{ $track->title }}</td>
                                <td>
                                    <div>{{ $track->duration }}</div>
                                    <div class="text-muted">{{ $track->delivery_mode }}</div>
                                </td>
                                <td>{{ $track->entry_requirements }}</td>
                                <td>
                                    <div class="badge ipess-badge-soft mb-1">{{ $track->funding_label }}</div>
                                    <div class="fw-semibold">
                                        {{ $track->funding_type === 'world_bank_sponsored' ? 'Grant Covered' : 'NGN ' . number_format($track->fee_amount, 2) }}
                                    </div>
                                </td>
                                <td><span class="badge {{ $track->status_badge_class }} text-uppercase">{{ $track->admission_status }}</span></td>
                                <td>
                                    @if($track->admission_status === 'open')
                                        <a href="{{ auth()->check() ? route('applicant.apply', ['track_id' => $track->id]) : route('register') }}" class="btn btn-ipess btn-sm">Apply</a>
                                    @else
                                        <span class="text-muted">Not Open</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <h4 class="fw-bold mb-3">Courses by Academic Unit</h4>
        <div class="row g-4">
            @foreach($units as $unit)
                <div class="col-lg-4">
                    <div class="ipess-card h-100 p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi {{ $unit->icon_class }} text-forest fs-4"></i>
                            <h5 class="fw-bold mb-0">{{ $unit->name }}</h5>
                        </div>
                        <ul class="list-group list-group-flush small">
                            @foreach($unit->courses as $course)
                                <li class="list-group-item px-0">
                                    <div class="d-flex justify-content-between">
                                        <strong class="text-forest">{{ $course->course_code }}</strong>
                                        <span class="badge ipess-badge-soft">{{ $course->academicTrack?->track_code }}</span>
                                    </div>
                                    <div>{{ $course->course_title }}</div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
