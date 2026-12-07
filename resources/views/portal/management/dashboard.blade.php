@extends('layouts.portal')

@section('title', 'Centre Management Executive Analytics')
@section('page_title', 'Centre Management Executive Analytics')
@section('page_subtitle', 'World Bank SPESSE M&E Reporting — Admissions, Gender Parity, Sector Representation, and Finance')

@section('content')
<!-- Executive KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4 col-xl-2">
        <div class="ipess-card p-3 h-100">
            <div class="small text-muted">Total Applications</div>
            <div class="h3 fw-bold text-forest mb-0">{{ $totalApplications }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2">
        <div class="ipess-card p-3 h-100">
            <div class="small text-muted">Admitted</div>
            <div class="h3 fw-bold text-success mb-0">{{ $totalAdmitted }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2">
        <div class="ipess-card p-3 h-100">
            <div class="small text-muted">Active Enrollments</div>
            <div class="h3 fw-bold text-primary mb-0">{{ $totalEnrollments }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2">
        <div class="ipess-card p-3 h-100">
            <div class="small text-muted">WB Full Grants</div>
            <div class="h3 fw-bold text-gold mb-0">{{ $worldBankWaivers }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2">
        <div class="ipess-card p-3 h-100">
            <div class="small text-muted">Verified Tuition</div>
            <div class="h6 fw-bold text-forest mb-0 mt-1">NGN {{ number_format($verifiedRevenue, 0) }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2">
        <div class="ipess-card p-3 h-100">
            <div class="small text-muted">Open Safeguards</div>
            <div class="h3 fw-bold text-danger mb-0">{{ $openSafeguards }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Gender Parity Breakdown (World Bank SPESSE Indicator) -->
    <div class="col-lg-5">
        <div class="ipess-card p-4 h-100">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-gender-ambiguous me-2"></i>Gender Parity Breakdown (SPESSE M&amp;E)</h6>
            <div class="mb-3">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                    <span>Female Applicants ({{ $genderParity['female'] }})</span>
                    <span class="text-forest">{{ $genderParity['female_pct'] }}%</span>
                </div>
                <div class="progress" style="height: 12px;">
                    <div class="progress-bar bg-success" style="width: {{ $genderParity['female_pct'] }}%"></div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                    <span>Male Applicants ({{ $genderParity['male'] }})</span>
                    <span class="text-primary">{{ $genderParity['male_pct'] }}%</span>
                </div>
                <div class="progress" style="height: 12px;">
                    <div class="progress-bar bg-primary" style="width: {{ $genderParity['male_pct'] }}%"></div>
                </div>
            </div>
            <p class="small text-muted mb-0 mt-3">
                <i class="bi bi-info-circle me-1"></i>Tracks female participation targets across Procurement, Environmental, and Social Standards cohorts for World Bank Implementation Support Missions.
            </p>
        </div>
    </div>

    <!-- Sector Representation Breakdown -->
    <div class="col-lg-7">
        <div class="ipess-card p-4 h-100">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-building me-2"></i>Sector Representation Breakdown</h6>
            @foreach($sectorStats as $row)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">{{ $row['sector'] }}</span>
                        <span>{{ $row['count'] }} ({{ $row['pct'] }}%)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" style="width: {{ $row['pct'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Applications & Admissions by Track A - E -->
    <div class="col-lg-7">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-layers me-2"></i>Performance by Academic Track (A - E)</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Track</th><th>Programme</th><th>Applications</th><th>Admitted</th><th>Enrolled</th></tr>
                    </thead>
                    <tbody>
                        @foreach($trackStats as $t)
                            <tr>
                                <td><span class="badge bg-dark">{{ $t->track_code }}</span></td>
                                <td>{{ $t->title }}</td>
                                <td>{{ $t->applications_count }}</td>
                                <td class="text-success fw-semibold">{{ $t->admitted_count }}</td>
                                <td class="fw-semibold">{{ $t->enrollments_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Performance by Core Unit -->
    <div class="col-lg-5">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-diagram-3 me-2"></i>Performance by Core Unit</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Unit</th><th>Courses</th><th>Apps</th><th>Admitted</th></tr>
                    </thead>
                    <tbody>
                        @foreach($unitStats as $u)
                            <tr>
                                <td class="fw-semibold">{{ $u->name }}</td>
                                <td>{{ $u->courses_count }}</td>
                                <td>{{ $u->applications_count }}</td>
                                <td class="text-success fw-semibold">{{ $u->admitted_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
