@extends('layouts.portal')

@section('title', 'Admissions & Registry Desk')
@section('page_title', 'Admissions & Registry Desk')
@section('page_subtitle', 'Screen Track A-E applications, verify credentials, raise queries, and issue admissions')

@section('content')
<!-- KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Total Applications</div>
            <div class="h3 fw-bold text-forest mb-0">{{ $counts['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Pending Screening</div>
            <div class="h3 fw-bold text-primary mb-0">{{ $counts['submitted'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Queried Dossiers</div>
            <div class="h3 fw-bold text-warning mb-0">{{ $counts['queried'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Admitted Candidates</div>
            <div class="h3 fw-bold text-success mb-0">{{ $counts['admitted'] }}</div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admissions.dashboard') }}" class="ipess-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Search Applicant / Ref</label>
            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control form-control-sm" placeholder="Name or IPESS/2026/...">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Track</label>
            <select name="track_id" class="form-select form-select-sm">
                <option value="">All Tracks</option>
                @foreach($tracks as $t)
                    <option value="{{ $t->id }}" @selected($filters['track_id'] == $t->id)>{{ $t->track_code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Unit</label>
            <select name="unit_id" class="form-select form-select-sm">
                <option value="">All Units</option>
                @foreach($units as $u)
                    <option value="{{ $u->id }}" @selected($filters['unit_id'] == $u->id)>{{ $u->code }} — {{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Sector</label>
            <select name="sector" class="form-select form-select-sm">
                <option value="">All Sectors</option>
                @foreach(\App\Models\Application::SECTORS as $s)
                    <option value="{{ $s }}" @selected($filters['sector'] === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Application::STATUSES as $k => $v)
                    <option value="{{ $k }}" @selected($filters['status'] === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-ipess btn-sm"><i class="bi bi-funnel"></i></button>
        </div>
    </div>
</form>

<!-- Applications Queue Table -->
<div class="ipess-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Application No.</th>
                    <th>Applicant &amp; Sector</th>
                    <th>Track &amp; Unit</th>
                    <th>CGPA / Qual.</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $app->application_number }}</div>
                            @if($app->enrollment)
                                <div class="text-success" style="font-size: 0.72rem;">{{ $app->enrollment->matric_or_trainee_id }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $app->full_name }} ({{ $app->gender }})</div>
                            <div class="text-muted">{{ $app->sector_background }}</div>
                        </td>
                        <td>
                            <span class="badge bg-dark">{{ $app->academicTrack->track_code }}</span>
                            <div>{{ $app->unit->name }}</div>
                        </td>
                        <td>
                            <div>{{ $app->highest_qualification }}</div>
                            <div class="text-muted">{{ $app->cgpa_or_grade }}</div>
                        </td>
                        <td><span class="badge {{ $app->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $app->status) }}</span></td>
                        <td>
                            <a href="{{ route('admissions.applications.show', $app) }}" class="btn btn-outline-ipess btn-sm">
                                <i class="bi bi-folder2-open me-1"></i>Inspect
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No applications match the current filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $applications->links() }}</div>
</div>
@endsection
