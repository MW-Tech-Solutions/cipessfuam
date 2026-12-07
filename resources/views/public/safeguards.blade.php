@extends('layouts.public')

@section('title', 'Safeguards & Grievance Redress Portal | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-warning text-dark mb-2"><i class="bi bi-shield-lock-fill me-1"></i>Confidential Reporting Channel</span>
                <h1 class="fw-bold text-white mb-2">Safeguards &amp; Grievance Redress Portal</h1>
                <p class="text-light opacity-90 mb-0" style="max-width: 720px;">
                    Report grievances, Sexual Harassment &amp; Misconduct concerns, or Journey Management Advisories securely—either anonymously or with your contact details.
                </p>
            </div>
            <a href="{{ route('safeguards.track') }}" class="btn btn-outline-light">
                <i class="bi bi-search me-1"></i>Track Existing Token
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ipess-card p-4 p-md-5">
                    <h4 class="fw-bold text-forest mb-1">Submit a Safeguards Report</h4>
                    <p class="text-muted small mb-4">Upon submission, a unique Tracking Token (e.g., <code>SGM-2026-XXXXX</code>) is generated immediately so you can monitor committee resolution.</p>

                    <form method="POST" action="{{ route('safeguards.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Report Category</label>
                                <select name="category" class="form-select" required>
                                    @foreach(\App\Models\SafeguardTicket::CATEGORIES as $cat)
                                        <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Urgency / Priority</label>
                                <select name="priority" class="form-select" required>
                                    @foreach(\App\Models\SafeguardTicket::PRIORITIES as $key => $label)
                                        <option value="{{ $key }}" @selected(old('priority', 'standard') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3 p-3 bg-light rounded border">
                            <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="isAnonymousSwitch" name="is_anonymous" value="1" @checked(old('is_anonymous'))>
                            <label class="form-check-label fw-semibold small" for="isAnonymousSwitch">
                                Submit Anonymously (Your personal identity fields will not be stored)
                            </label>
                        </div>

                        <div id="reporterIdentityFields" class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Your Name (Optional)</label>
                                <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Email (Optional)</label>
                                <input type="email" name="reporter_email" value="{{ old('reporter_email') }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Phone (Optional)</label>
                                <input type="text" name="reporter_phone" value="{{ old('reporter_phone') }}" class="form-control">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Incident Date (Optional)</label>
                                <input type="date" name="incident_date" value="{{ old('incident_date') }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Location / Venue</label>
                                <input type="text" name="location" value="{{ old('location') }}" class="form-control" placeholder="e.g., IPESS Complex, Field Site, Makurdi">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Subject / Summary</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required placeholder="Brief title of the grievance or advisory">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Detailed Description</label>
                            <textarea name="description" rows="5" class="form-control" required placeholder="Provide complete factual details to assist the Safeguards Committee...">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Supporting Evidence (Optional: PDF, JPG, PNG, max 5MB)</label>
                            <input type="file" name="evidence_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <button type="submit" class="btn btn-ipess px-4 py-2">
                            <i class="bi bi-shield-check me-2"></i>Submit Confidential Report
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ipess-card p-4 mb-4">
                    <h6 class="fw-bold text-forest mb-3"><i class="bi bi-search me-2"></i>Already Have a Tracking Token?</h6>
                    <form method="GET" action="{{ route('safeguards.track') }}">
                        <div class="input-group mb-2">
                            <input type="text" name="token" class="form-control" placeholder="SGM-2026-84920" required>
                            <button class="btn btn-ipess" type="submit">Track</button>
                        </div>
                        <div class="small text-muted">Sample tokens: <code>SGM-2026-84920</code>, <code>SGM-2026-91405</code></div>
                    </form>
                </div>

                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3"><i class="bi bi-lock-fill me-2"></i>Non-Retaliation Guarantee</h6>
                    <p class="small text-secondary mb-0">
                        In alignment with World Bank Environmental and Social Standard 10 (ESS10) and JOSTUM institutional policy, all reports are handled with strict confidentiality by the Safeguards &amp; Grievance Committee without fear of retaliation.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const anonSwitch = document.getElementById('isAnonymousSwitch');
    const idFields = document.getElementById('reporterIdentityFields');
    function syncAnonState() {
        idFields.style.display = anonSwitch.checked ? 'none' : '';
    }
    anonSwitch.addEventListener('change', syncAnonState);
    syncAnonState();
</script>
@endpush
