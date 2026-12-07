@extends('layouts.portal')

@section('title', 'Certificate of Completion')
@section('page_title', 'Institutional Certificate of Completion')
@section('page_subtitle', 'Printable SPESSE Centre of Excellence certificate preview')

@section('content')
<div class="d-flex justify-content-end mb-3 no-print gap-2">
    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <button type="button" onclick="window.print()" class="btn btn-ipess btn-sm"><i class="bi bi-printer me-1"></i>Print Certificate</button>
</div>

<div class="ipess-card print-sheet p-5 mx-auto text-center" style="max-width: 900px; border: 6px double #0B4F32;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <x-logo-ipess height="46" />
        <x-logo-spesse height="38" />
        <x-logo-worldbank height="38" />
    </div>

    <div class="text-uppercase small fw-bold text-gold mb-2" style="letter-spacing: 0.16em;">
        Joseph Sarwuan Tarka University, Makurdi (JOSTUM)
    </div>
    <h2 class="fw-extrabold text-forest text-uppercase mb-3">Certificate of Completion</h2>
    <p class="small text-muted mb-2">This is to certify that</p>
    <h3 class="fw-bold text-dark border-bottom border-success d-inline-block px-4 pb-2 mb-3">
        {{ $enrollment->user->name }}
    </h3>
    <div class="small text-muted mb-3">Trainee / Matriculation ID: <strong>{{ $enrollment->matric_or_trainee_id }}</strong></div>

    <p class="mx-auto mb-4" style="max-width: 680px;">
        has satisfactorily fulfilled the academic and professional capacity requirements of the
        <strong>Institute of Procurement, Environmental and Social Standards (IPESS)</strong> under the World Bank SPESSE Project in:
    </p>

    <div class="p-3 rounded bg-light border d-inline-block mb-4 px-5">
        <div class="fw-bold text-forest fs-5">{{ $enrollment->academicTrack->track_code }}: {{ $enrollment->academicTrack->title }}</div>
        <div class="small text-muted">Specialization Unit: {{ $enrollment->unit->name }} | Session: {{ $enrollment->academic_session }}</div>
    </div>

    <div class="row mt-5 pt-4 text-center small">
        <div class="col-md-4">
            <div class="fw-bold text-forest fst-italic">Engr. Prof. Isaac N. Itodo</div>
            <div class="border-top mt-1 pt-1">
                <strong>ENGR. PROF. ISAAC N. ITODO</strong><br>
                <span class="text-muted">Vice-Chancellor, JOSTUM</span>
            </div>
        </div>
        <div class="col-md-4 my-3 my-md-0">
            <i class="bi bi-patch-check-fill text-gold" style="font-size: 3rem;"></i>
            <div class="text-muted" style="font-size: 0.72rem;">CERT ID: {{ strtoupper(substr(md5($enrollment->matric_or_trainee_id), 0, 10)) }}</div>
        </div>
        <div class="col-md-4">
            <div class="fw-bold text-forest fst-italic">Prof. Lami Angela Nnamonu</div>
            <div class="border-top mt-1 pt-1">
                <strong>PROF. LAMI ANGELA NNAMONU</strong><br>
                <span class="text-muted">Centre Leader &amp; Director, IPESS</span>
            </div>
        </div>
    </div>
</div>
@endsection
