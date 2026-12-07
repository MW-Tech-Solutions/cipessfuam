@extends('layouts.portal')

@section('title', 'Applicant Dashboard')
@section('page_title', 'Applicant Portal')
@section('page_subtitle', 'Track your IPESS-JOSTUM applications, resolve credential queries, and view invoices')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Welcome, {{ auth()->user()->name }}</h5>
        <p class="small text-muted mb-0">Manage your Track A - E applications and credential submissions below.</p>
    </div>
    <a href="{{ route('applicant.apply') }}" class="btn btn-ipess">
        <i class="bi bi-plus-circle me-1"></i>Start New Application
    </a>
</div>

<div class="row g-4 mb-4">
    @forelse($applications as $app)
        @php
            $stages = ['draft', 'submitted', 'under_review', 'queried', 'recommended', 'admitted'];
            $currentIdx = array_search($app->status, $stages, true);
            $progressPct = $app->status === 'rejected' ? 100 : (($currentIdx !== false ? ($currentIdx + 1) : 1) / count($stages)) * 100;
        @endphp
        <div class="col-12">
            <div class="ipess-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <span class="badge bg-dark me-1">{{ $app->application_number }}</span>
                        <span class="badge ipess-badge-soft me-1">{{ $app->academicTrack->track_code }}</span>
                        <span class="badge {{ $app->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $app->status) }}</span>
                        <h5 class="fw-bold mt-2 mb-0">{{ $app->academicTrack->title }} — {{ $app->unit->name }}</h5>
                        <div class="small text-muted">Applicant: {{ $app->full_name }} | Submitted {{ $app->created_at->format('M d, Y') }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('applicant.applications.show', $app) }}" class="btn btn-outline-ipess btn-sm">
                            <i class="bi bi-eye me-1"></i>Open Dossier
                        </a>
                        @if(in_array($app->status, ['draft', 'queried']))
                            <a href="{{ route('applicant.applications.edit', $app) }}" class="btn btn-warning btn-sm text-dark fw-semibold">
                                <i class="bi bi-pencil me-1"></i>Edit / Resolve
                            </a>
                        @endif
                        @if($app->status === 'admitted')
                            <a href="{{ route('applicant.admission-letter', $app) }}" class="btn btn-ipess btn-sm">
                                <i class="bi bi-printer me-1"></i>Admission Letter
                            </a>
                        @endif
                    </div>
                </div>

                @if($app->status === 'queried' && $app->admin_remark)
                    <div class="alert alert-warning py-2 px-3 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Admissions Query:</strong> {{ $app->admin_remark }}
                    </div>
                @endif

                <!-- Visual Status Progress Tracker -->
                <div class="mb-2 d-flex justify-content-between small text-muted">
                    <span>Draft</span>
                    <span>Submitted</span>
                    <span>Under Review</span>
                    <span>Recommended</span>
                    <span>Admitted</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar {{ $app->status === 'rejected' ? 'bg-danger' : 'bg-success' }}" role="progressbar" style="width: {{ round($progressPct) }}%;"></div>
                </div>

                @if($app->invoice)
                    <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                        <span>
                            <i class="bi bi-receipt text-forest me-1"></i>
                            Invoice <strong>{{ $app->invoice->reference_code }}</strong> |
                            Net Payable: <strong>NGN {{ number_format($app->invoice->net_payable, 2) }}</strong>
                            ({{ $app->invoice->waiver_label }})
                        </span>
                        <span class="badge {{ $app->invoice->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $app->invoice->status) }}</span>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="ipess-card p-5 text-center">
                <i class="bi bi-file-earmark-plus fs-1 text-forest d-block mb-2"></i>
                <h5 class="fw-bold">No Applications Submitted Yet</h5>
                <p class="text-muted small mb-3">Choose from our open 2026/2027 SPESSE tracks and complete the 5-step online application wizard.</p>
                <a href="{{ route('applicant.apply') }}" class="btn btn-ipess">Start Application Wizard</a>
            </div>
        </div>
    @endforelse
</div>

<div class="ipess-card p-4">
    <h6 class="fw-bold text-forest mb-3"><i class="bi bi-layers me-2"></i>Currently Open Academic Tracks</h6>
    <div class="row g-3">
        @foreach($openTracks as $track)
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <span class="badge bg-dark me-1">{{ $track->track_code }}</span>
                        <span class="fw-semibold small">{{ $track->title }}</span>
                        <div class="small text-muted">{{ $track->duration }} | {{ $track->funding_label }}</div>
                    </div>
                    <a href="{{ route('applicant.apply', ['track_id' => $track->id]) }}" class="btn btn-outline-ipess btn-sm flex-shrink-0">Apply</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
