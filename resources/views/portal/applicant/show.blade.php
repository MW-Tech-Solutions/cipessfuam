@extends('layouts.portal')

@section('title', 'Application Dossier ' . $application->application_number)
@section('page_title', 'Application Dossier: ' . $application->application_number)
@section('page_subtitle', $application->academicTrack->track_code . ' — ' . $application->unit->name)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Application Summary Card -->
        <div class="ipess-card p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <span class="badge {{ $application->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $application->status) }}</span>
                    <h5 class="fw-bold mt-2 mb-0">{{ $application->full_name }}</h5>
                </div>
                <div class="d-flex gap-2">
                    @if(in_array($application->status, ['draft', 'queried']))
                        <a href="{{ route('applicant.applications.edit', $application) }}" class="btn btn-warning btn-sm text-dark fw-semibold">
                            <i class="bi bi-pencil me-1"></i>Edit Application
                        </a>
                    @endif
                    @if($application->status === 'admitted')
                        <a href="{{ route('applicant.admission-letter', $application) }}" class="btn btn-ipess btn-sm">
                            <i class="bi bi-printer me-1"></i>Print Admission Letter
                        </a>
                    @endif
                </div>
            </div>

            @if($application->admin_remark)
                <div class="alert {{ $application->status === 'queried' ? 'alert-warning' : 'alert-info' }} small">
                    <i class="bi bi-chat-left-text-fill me-1"></i><strong>Admissions Remark:</strong> {{ $application->admin_remark }}
                </div>
            @endif

            <div class="row g-3 small">
                <div class="col-md-6"><strong>Academic Track:</strong> {{ $application->academicTrack->track_code }} — {{ $application->academicTrack->title }}</div>
                <div class="col-md-6"><strong>Core Unit:</strong> {{ $application->unit->name }}</div>
                <div class="col-md-4"><strong>Gender:</strong> {{ $application->gender }}</div>
                <div class="col-md-4"><strong>Date of Birth:</strong> {{ $application->date_of_birth->format('M d, Y') }}</div>
                <div class="col-md-4"><strong>State / LGA:</strong> {{ $application->state_of_origin }} / {{ $application->lga }}</div>
                <div class="col-md-6"><strong>Sector:</strong> {{ $application->sector_background }}</div>
                <div class="col-md-6"><strong>Organization:</strong> {{ $application->organization_name ?? 'N/A' }} ({{ $application->current_rank ?? 'N/A' }})</div>
                <div class="col-md-6"><strong>Qualification:</strong> {{ $application->highest_qualification }} ({{ $application->graduation_year }})</div>
                <div class="col-md-6"><strong>Institution:</strong> {{ $application->institution_attended }}</div>
                <div class="col-md-6"><strong>CGPA / Grade:</strong> {{ $application->cgpa_or_grade }}</div>
                <div class="col-md-6"><strong>NYSC Status:</strong> {{ $application->nysc_status }}</div>
            </div>
        </div>

        <!-- Document Verification & Query Resolution Panel -->
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-folder-check me-2"></i>Uploaded Credentials &amp; Query Resolution</h6>

            <div class="table-responsive mb-4">
                <table class="table table-sm align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Document Type</th>
                            <th>Filename</th>
                            <th>Verification Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($application->documents as $doc)
                            <tr>
                                <td class="fw-semibold">{{ $doc->document_type }}</td>
                                <td>{{ $doc->original_filename }}</td>
                                <td>
                                    <span class="badge {{ $doc->status_badge_class }} text-uppercase">{{ $doc->verification_status }}</span>
                                    @if($doc->rejection_reason)
                                        <div class="text-danger mt-1">{{ $doc->rejection_reason }}</div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm py-0">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center py-3">No credentials uploaded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('applicant.applications.documents.store', $application) }}" enctype="multipart/form-data" class="p-3 bg-light rounded border">
                @csrf
                <div class="small fw-semibold mb-2">Upload / Re-upload Credential Document (PDF, JPG, PNG, max 5MB)</div>
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <select name="document_type" class="form-select form-select-sm" required>
                            @foreach(\App\Models\ApplicationDocument::DOCUMENT_TYPES as $dtype)
                                <option value="{{ $dtype }}">{{ $dtype }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="file" name="file" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-ipess btn-sm"><i class="bi bi-upload me-1"></i>Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Invoice & Remita / Grant Waiver Card -->
        <div class="ipess-card p-4 mb-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-cash-coin me-2"></i>Tuition Invoice &amp; Grant Status</h6>
            @if($application->invoice)
                @php $inv = $application->invoice; @endphp
                <div class="small d-grid gap-2 mb-3">
                    <div class="d-flex justify-content-between"><span class="text-muted">Reference:</span><strong>{{ $inv->reference_code }}</strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Gross Fee:</span><span>NGN {{ number_format($inv->amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Waiver:</span><span class="badge ipess-badge-soft">{{ $inv->waiver_label }}</span></div>
                    <div class="d-flex justify-content-between border-top pt-2"><span class="fw-bold">Net Payable:</span><strong class="text-forest">NGN {{ number_format($inv->net_payable, 2) }}</strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Status:</span><span class="badge {{ $inv->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $inv->status) }}</span></div>
                    @if($inv->remita_rrr)
                        <div class="d-flex justify-content-between"><span class="text-muted">Remita RRR:</span><code>{{ $inv->remita_rrr }}</code></div>
                    @endif
                </div>

                @if(in_array($inv->status, ['unpaid', 'pending_verification']) && $inv->net_payable > 0)
                    <form method="POST" action="{{ route('applicant.invoices.proof', $inv) }}" enctype="multipart/form-data" class="border-top pt-3">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Remita RRR Number</label>
                            <input type="text" name="remita_rrr" value="{{ old('remita_rrr', $inv->remita_rrr) }}" class="form-control form-control-sm" required placeholder="e.g. 3408-9217-6642">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Upload Payment Receipt (PDF/JPG/PNG)</label>
                            <input type="file" name="payment_proof" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <button type="submit" class="btn btn-ipess btn-sm w-100">
                            <i class="bi bi-check2-circle me-1"></i>Submit Payment Proof
                        </button>
                    </form>
                @endif
            @else
                <p class="small text-muted mb-0">An official invoice or World Bank grant waiver record is generated automatically once you submit your application.</p>
            @endif
        </div>

        @if($application->enrollment)
            <div class="ipess-card p-4 border-success">
                <h6 class="fw-bold text-success mb-2"><i class="bi bi-award-fill me-2"></i>Admission Confirmed</h6>
                <div class="small mb-2"><strong>Matric / Trainee ID:</strong><br><code>{{ $application->enrollment->matric_or_trainee_id }}</code></div>
                <div class="small mb-3"><strong>Session:</strong> {{ $application->enrollment->academic_session }}</div>
                <a href="{{ route('applicant.admission-letter', $application) }}" class="btn btn-ipess btn-sm w-100">
                    <i class="bi bi-printer me-1"></i>View Printable Admission Letter
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
