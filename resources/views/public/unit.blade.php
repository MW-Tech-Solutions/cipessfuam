@extends('layouts.public')

@section('title', $unit->name . ' Unit | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi {{ $unit->icon_class }} me-1"></i>{{ $unit->code }} Academic Unit</span>
        <h1 class="fw-bold text-white mb-2">{{ $unit->name }}</h1>
        <p class="text-light opacity-90 mb-0" style="max-width: 720px;">{{ $unit->tagline }}</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ipess-card p-4 mb-4">
                    <h4 class="fw-bold text-forest mb-3">Unit Overview &amp; Mandate</h4>
                    <p class="text-secondary">{{ $unit->overview }}</p>

                    <h6 class="fw-bold mt-4 mb-3">Strategic Training Objectives</h6>
                    <ul class="list-unstyled d-grid gap-2">
                        @foreach($unit->objectives ?? [] as $obj)
                            <li class="d-flex align-items-start gap-2 small">
                                <i class="bi bi-check-circle-fill text-forest mt-1"></i>
                                <span>{{ $obj }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="ipess-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold mb-0">Unit Curriculum &amp; Courses</h4>
                        <span class="badge ipess-badge-soft">{{ $courses->count() }} Courses</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Code</th>
                                    <th>Course Title &amp; Synopsis</th>
                                    <th>Track</th>
                                    <th>Units</th>
                                    <th>Facilitator</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses as $course)
                                    <tr>
                                        <td><span class="badge bg-dark">{{ $course->course_code }}</span></td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $course->course_title }}</div>
                                            <div class="text-muted">{{ $course->synopsis }}</div>
                                        </td>
                                        <td><span class="badge ipess-badge-soft">{{ $course->academicTrack?->track_code }}</span></td>
                                        <td>{{ $course->credit_units }} ({{ $course->semester }})</td>
                                        <td>{{ $course->facilitator_name ?? 'IPESS Faculty' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ipess-card p-4 mb-4">
                    <h6 class="fw-bold text-forest mb-3">Apply Under {{ $unit->name }}</h6>
                    <p class="small text-muted">Available across Tracks A, B, C, D, and E. Select your preferred track during application.</p>
                    <a href="{{ auth()->check() ? route('applicant.apply', ['unit_id' => $unit->id]) : route('register') }}" class="btn btn-ipess w-100 mb-2">
                        <i class="bi bi-pencil-square me-1"></i>Apply to This Unit
                    </a>
                    @if($unit->prospectus_pdf_path)
                        <a href="{{ asset('storage/' . $unit->prospectus_pdf_path) }}" target="_blank" class="btn btn-outline-ipess w-100">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Download Unit Prospectus
                        </a>
                    @else
                        <a href="{{ route('programs') }}" class="btn btn-outline-ipess w-100">
                            <i class="bi bi-layers me-1"></i>Compare Tracks A - E
                        </a>
                    @endif
                </div>

                <div class="ipess-card p-4">
                    <h6 class="fw-bold mb-3">Explore Other Units</h6>
                    <div class="d-grid gap-2">
                        @foreach($otherUnits as $other)
                            <a href="{{ route('units.show', $other->slug) }}" class="btn btn-light border text-start d-flex align-items-center gap-2">
                                <i class="bi {{ $other->icon_class }} text-forest"></i>
                                <span class="small fw-semibold">{{ $other->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
