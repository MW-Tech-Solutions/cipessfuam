@extends('layouts.portal')

@section('title', 'Inspect Application ' . $application->application_number)
@section('page_title', 'Admissions Dossier Inspection')
@section('page_subtitle', $application->application_number . ' — ' . $application->full_name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admissions.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Admissions Queue
    </a>
</div>

<div class="row g-4">
    <!-- Left: Biodata & Documents -->
    <div class="col-lg-8">
        <div class="ipess-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h5 class="fw-bold mb-0">{{ $application->full_name }}</h5>
                <span class="badge {{ $application->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $application->status) }}</span>
            </div>
            <div class="row g-3 small">
                <div class="col-md-6"><strong>Track:</strong> {{ $application->academicTrack->track_code }} — {{ $application->academicTrack->title }}</div>
                <div class="col-md-6"><strong>Unit:</strong> {{ $application->unit->name }}</div>
                <div class="col-md-4"><strong>Gender:</strong> {{ $application->gender }}</div>
                <div class="col-md-4"><strong>DOB:</strong> {{ $application->date_of_birth->format('M d, Y') }}</div>
                <div class="col-md-4"><strong>Origin:</strong> {{ $application->state_of_origin }} ({{ $application->lga }})</div>
                <div class="col-md-6"><strong>Sector:</strong> {{ $application->sector_background }}</div>
                <div class="col-md-6"><strong>Organization:</strong> {{ $application->organization_name ?? 'N/A' }} ({{ $application->current_rank ?? 'N/A' }})</div>
                <div class="col-md-6"><strong>Qualification:</strong> {{ $application->highest_qualification }} ({{ $application->graduation_year }})</div>
                <div class="col-md-6"><strong>Institution:</strong> {{ $application->institution_attended }}</div>
                <div class="col-md-6"><strong>CGPA / Grade:</strong> <span class="badge ipess-badge-gold">{{ $application->cgpa_or_grade }}</span></div>
                <div class="col-md-6"><strong>NYSC Status:</strong> {{ $application->nysc_status }}</div>
            </div>
        </div>

        <!-- Per-Document Verification Table -->
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-file-earmark-check me-2"></i>Credential Verification Checklist</h6>
            @forelse($application->documents as $doc)
                <div class="p-3 border rounded mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <strong class="small">{{ $doc->document_type }}</strong>
                            <span class="badge {{ $doc->status_badge_class }} text-uppercase ms-2">{{ $doc->verification_status }}</span>
                            <div class="small text-muted">{{ $doc->original_filename }}</div>
                        </div>
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Open File
                        </a>
                    </div>
                    <form method="POST" action="{{ route('admissions.documents.verify', $doc) }}" class="row g-2 align-items-center">
                        @csrf
                        <div class="col-md-6">
                            <input type="text" name="rejection_reason" value="{{ $doc->rejection_reason }}" class="form-control form-control-sm" placeholder="Optional rejection reason if rejecting...">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" name="verification_status" value="verified" class="btn btn-success btn-sm">
                                <i class="bi bi-check-lg me-1"></i>Verify
                            </button>
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" name="verification_status" value="rejected" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-lg me-1"></i>Reject
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="text-muted small">No credentials uploaded by the applicant yet.</div>
            @endforelse
        </div>
    </div>

    <!-- Right: Decision & State Transition Panel -->
    <div class="col-lg-4">
        <div class="ipess-card p-4 mb-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-gavel me-2"></i>Admissions Decision Action</h6>
            <form method="POST" action="{{ route('admissions.applications.status', $application) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">New Workflow Status</label>
                    <select name="status" class="form-select" required>
                        <option value="under_review" @selected($application->status === 'under_review')>Under Review</option>
                        <option value="queried" @selected($application->status === 'queried')>Raise Query (Return to Applicant)</option>
                        <option value="recommended" @selected($application->status === 'recommended')>Recommend for Admission</option>
                        <option value="admitted" @selected($application->status === 'admitted')>Admit Candidate (Auto-Enroll &amp; Assign ID)</option>
                        <option value="rejected" @selected($application->status === 'rejected')>Reject Application</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Official Remark / Query Details</label>
                    <textarea name="admin_remark" rows="4" class="form-control form-control-sm" placeholder="Provide clear screening feedback or query instructions...">{{ old('admin_remark', $application->admin_remark) }}</textarea>
                </div>
                <button type="submit" class="btn btn-ipess w-100">
                    <i class="bi bi-check2-circle me-1"></i>Save Admissions Decision
                </button>
            </form>
        </div>

        @if($application->enrollment)
            <div class="ipess-card p-4 border-success">
                <h6 class="fw-bold text-success mb-2"><i class="bi bi-mortarboard-fill me-1"></i>Enrollment Record</h6>
                <div class="small"><strong>Matric / Trainee ID:</strong> <code>{{ $application->enrollment->matric_or_trainee_id }}</code></div>
                <div class="small"><strong>Session:</strong> {{ $application->enrollment->academic_session }}</div>
                <div class="small"><strong>Admitted:</strong> {{ $application->enrollment->admitted_at->format('M d, Y') }}</div>
            </div>
        @endif
    </div>
</div>
@endsection
