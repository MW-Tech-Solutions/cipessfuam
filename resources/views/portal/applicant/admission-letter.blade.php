@extends('layouts.portal')

@section('title', 'Official Admission Letter')
@section('page_title', 'Official Provisional Admission Letter')
@section('page_subtitle', 'Print or save this institutional offer as PDF')

@section('content')
<div class="d-flex justify-content-end mb-3 no-print gap-2">
    <a href="{{ route('applicant.applications.show', $application) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Dossier
    </a>
    <button type="button" onclick="window.print()" class="btn btn-ipess btn-sm">
        <i class="bi bi-printer me-1"></i>Print / Save PDF
    </button>
</div>

<div class="ipess-card print-sheet p-4 p-md-5 mx-auto" style="max-width: 860px;">
    <!-- Official Letterhead with Inline SVG Crests -->
    <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-4 border-bottom border-2 border-success">
        <x-logo-ipess height="52" />
        <x-logo-jostum height="46" />
    </div>

    <div class="d-flex justify-content-between small text-muted mb-4">
        <div>
            <strong>Ref:</strong> {{ $application->application_number }}<br>
            <strong>Matric / Trainee ID:</strong> <span class="text-dark fw-bold">{{ $application->enrollment?->matric_or_trainee_id ?? 'Assigned on Registration' }}</span>
        </div>
        <div class="text-end">
            <strong>Date:</strong> {{ ($application->enrollment?->admitted_at ?? now())->format('F d, Y') }}<br>
            <strong>Session:</strong> {{ $application->enrollment?->academic_session ?? '2026/2027' }}
        </div>
    </div>

    <div class="text-center mb-4">
        <span class="badge ipess-badge-gold px-3 py-2 mb-2">WORLD BANK SPESSE CENTRE OF EXCELLENCE</span>
        <h4 class="fw-bold text-forest text-uppercase mb-0">Offer of Provisional Admission</h4>
    </div>

    <p class="small">Dear <strong>{{ $application->full_name }}</strong>,</p>

    <p class="small">
        I am pleased to inform you that following the review of your application and verification of your credentials, the Admissions Board of the <strong>Institute of Procurement, Environmental and Social Standards (IPESS)</strong>, Joseph Sarwuan Tarka University, Makurdi (JOSTUM), has offered you provisional admission for the <strong>{{ $application->enrollment?->academic_session ?? '2026/2027' }}</strong> academic session into the programme detailed below:
    </p>

    <table class="table table-bordered small my-4">
        <tbody>
            <tr>
                <th class="bg-light" style="width: 35%;">Academic Track</th>
                <td><strong>{{ $application->academicTrack->track_code }}</strong> — {{ $application->academicTrack->title }}</td>
            </tr>
            <tr>
                <th class="bg-light">Specialized Unit</th>
                <td>{{ $application->unit->name }} ({{ $application->unit->code }})</td>
            </tr>
            <tr>
                <th class="bg-light">Duration &amp; Delivery Mode</th>
                <td>{{ $application->academicTrack->duration }} | {{ $application->academicTrack->delivery_mode }}</td>
            </tr>
            <tr>
                <th class="bg-light">Funding / Tuition Status</th>
                <td>{{ $application->invoice?->waiver_label ?? $application->academicTrack->funding_label }} ({{ strtoupper($application->invoice?->status ?? 'Confirmed') }})</td>
            </tr>
        </tbody>
    </table>

    <p class="small">
        Please proceed to the IPESS Student / Trainee Portal using your registered credentials to complete your semester/module course registration. This offer is subject to presentation of original credentials at physical clearance.
    </p>

    <div class="row align-items-end mt-5 pt-4 border-top">
        <div class="col-md-7">
            <div class="fw-bold text-forest" style="font-style: italic;">Prof. Lami Angela Nnamonu</div>
            <div class="fw-bold small mt-1">PROFESSOR LAMI ANGELA NNAMONU (FICCON, FCSN)</div>
            <div class="small text-muted">Centre Leader and Director, IPESS - JOSTUM</div>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <div class="d-inline-block p-2 border rounded bg-light text-center small">
                <i class="bi bi-qr-code fs-2 text-forest d-block"></i>
                <div class="fw-semibold" style="font-size: 0.72rem;">VERIFICATION CODE</div>
                <code>{{ strtoupper(substr(md5($application->application_number . $application->id), 0, 12)) }}</code>
            </div>
        </div>
    </div>
</div>
@endsection
