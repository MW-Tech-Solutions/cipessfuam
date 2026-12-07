@extends('layouts.portal')

@section('title', $application ? 'Edit Application' : 'New Application Wizard')
@section('page_title', $application ? 'Update Application ' . $application->application_number : '5-Step Application Wizard')
@section('page_subtitle', 'Complete all five sections to submit your IPESS-JOSTUM application')

@section('content')
<div class="ipess-card p-4">
    <!-- Wizard Step Indicator -->
    <div class="row g-2 mb-4 text-center small" id="wizardStepsBar">
        <div class="col"><div class="p-2 rounded border fw-semibold wizard-pill bg-success text-white" data-step="1">1. Track &amp; Unit</div></div>
        <div class="col"><div class="p-2 rounded border fw-semibold wizard-pill bg-light text-muted" data-step="2">2. Personal &amp; Sector</div></div>
        <div class="col"><div class="p-2 rounded border fw-semibold wizard-pill bg-light text-muted" data-step="3">3. Academic &amp; NYSC</div></div>
        <div class="col"><div class="p-2 rounded border fw-semibold wizard-pill bg-light text-muted" data-step="4">4. Credentials</div></div>
        <div class="col"><div class="p-2 rounded border fw-semibold wizard-pill bg-light text-muted" data-step="5">5. Declaration</div></div>
    </div>

    <form method="POST" action="{{ $application ? route('applicant.applications.update', $application) : route('applicant.applications.store') }}" enctype="multipart/form-data" id="applicationWizardForm">
        @csrf
        @if($application)
            @method('PUT')
        @endif

        <!-- STEP 1: Track & Unit Selection -->
        <div class="wizard-pane" data-step="1">
            <h5 class="fw-bold text-forest mb-3"><i class="bi bi-layers me-2"></i>Step 1: Select Academic Track &amp; Core Unit</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Academic Track (A - E)</label>
                    <select name="academic_track_id" class="form-select" required>
                        <option value="">-- Choose Academic Track --</option>
                        @foreach($tracks as $track)
                            <option value="{{ $track->id }}" @selected(old('academic_track_id', $selectedTrackId) == $track->id)>
                                {{ $track->track_code }}: {{ $track->title }} ({{ strtoupper($track->admission_status) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Specialized IPESS Unit</label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">-- Choose Core Unit --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id', $selectedUnitId) == $unit->id)>
                                [{{ $unit->code }}] {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- STEP 2: Personal & Sector Biodata -->
        <div class="wizard-pane d-none" data-step="2">
            <h5 class="fw-bold text-forest mb-3"><i class="bi bi-person-vcard me-2"></i>Step 2: Personal &amp; Sector Biodata</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Surname</label>
                    <input type="text" name="surname" value="{{ old('surname', $application?->surname) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $application?->first_name) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Other Names (Optional)</label>
                    <input type="text" name="other_names" value="{{ old('other_names', $application?->other_names) }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="Male" @selected(old('gender', $application?->gender) === 'Male')>Male</option>
                        <option value="Female" @selected(old('gender', $application?->gender) === 'Female')>Female</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $application?->date_of_birth?->format('Y-m-d')) }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nationality</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $application?->nationality ?? 'Nigerian') }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">State of Origin</label>
                    <input type="text" name="state_of_origin" value="{{ old('state_of_origin', $application?->state_of_origin) }}" class="form-control" required placeholder="e.g., Benue">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Local Government Area (LGA)</label>
                    <input type="text" name="lga" value="{{ old('lga', $application?->lga) }}" class="form-control" required placeholder="e.g., Makurdi">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Sector Background</label>
                    <select name="sector_background" class="form-select" required>
                        @foreach(\App\Models\Application::SECTORS as $sector)
                            <option value="{{ $sector }}" @selected(old('sector_background', $application?->sector_background) === $sector)>{{ $sector }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Organization / MDA Name</label>
                    <input type="text" name="organization_name" value="{{ old('organization_name', $application?->organization_name) }}" class="form-control" placeholder="e.g., Federal Ministry of Works">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Current Rank / Designation</label>
                    <input type="text" name="current_rank" value="{{ old('current_rank', $application?->current_rank) }}" class="form-control" placeholder="e.g., Senior Procurement Officer">
                </div>
            </div>
        </div>

        <!-- STEP 3: Academic & NYSC Qualifications -->
        <div class="wizard-pane d-none" data-step="3">
            <h5 class="fw-bold text-forest mb-3"><i class="bi bi-mortarboard me-2"></i>Step 3: Academic &amp; NYSC Qualifications</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Highest Qualification</label>
                    <input type="text" name="highest_qualification" value="{{ old('highest_qualification', $application?->highest_qualification) }}" class="form-control" required placeholder="e.g., BSc Economics, HND Civil Engineering, WASSCE">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Institution Attended</label>
                    <input type="text" name="institution_attended" value="{{ old('institution_attended', $application?->institution_attended) }}" class="form-control" required placeholder="e.g., Joseph Sarwuan Tarka University, Makurdi">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Graduation Year</label>
                    <input type="text" name="graduation_year" value="{{ old('graduation_year', $application?->graduation_year) }}" class="form-control" required placeholder="e.g., 2021">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">CGPA / Class of Degree / Grade</label>
                    <input type="text" name="cgpa_or_grade" value="{{ old('cgpa_or_grade', $application?->cgpa_or_grade) }}" class="form-control" required placeholder="e.g., 3.85 / 5.00 (2:1)">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NYSC Status</label>
                    <select name="nysc_status" class="form-select" required>
                        @foreach(['Completed', 'Exempted', 'Currently Serving', 'Not Applicable (School Leaver / UTME)'] as $nysc)
                            <option value="{{ $nysc }}" @selected(old('nysc_status', $application?->nysc_status) === $nysc)>{{ $nysc }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- STEP 4: Credential Uploads -->
        <div class="wizard-pane d-none" data-step="4">
            <h5 class="fw-bold text-forest mb-3"><i class="bi bi-cloud-upload me-2"></i>Step 4: Credential Uploads (PDF, JPG, PNG — max 5MB each)</h5>
            <p class="small text-muted">Upload your supporting credentials now or add/replace them later from your Application Dossier.</p>
            @foreach(['Passport Photo', 'Academic Certificate', 'NYSC Certificate', 'Employment Letter'] as $idx => $docType)
                <div class="row g-2 align-items-center mb-3 p-3 border rounded bg-light">
                    <div class="col-md-4">
                        <input type="hidden" name="document_types[{{ $idx }}]" value="{{ $docType }}">
                        <span class="fw-semibold small"><i class="bi bi-file-earmark-arrow-up text-forest me-1"></i>{{ $docType }}</span>
                    </div>
                    <div class="col-md-8">
                        <input type="file" name="documents[{{ $idx }}]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
            @endforeach
        </div>

        <!-- STEP 5: Declaration & Submit -->
        <div class="wizard-pane d-none" data-step="5">
            <h5 class="fw-bold text-forest mb-3"><i class="bi bi-check2-square me-2"></i>Step 5: Applicant Declaration &amp; Final Submission</h5>
            <div class="p-4 rounded bg-light border mb-3 small">
                <p class="mb-2">I hereby declare that all personal, professional, and academic information provided in this application to the <strong>Institute of Procurement, Environmental and Social Standards (IPESS), Joseph Sarwuan Tarka University, Makurdi (JOSTUM)</strong> is true, accurate, and complete.</p>
                <p class="mb-0">I understand that any falsification of academic credentials or employment records will lead to immediate disqualification or withdrawal of admission in line with JOSTUM Senate and World Bank SPESSE integrity standards.</p>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="declaration_accepted" value="1" id="declarationCheck">
                <label class="form-check-label small fw-semibold" for="declarationCheck">
                    I agree to the institutional declaration above and authorize IPESS Admissions to verify my submitted credentials.
                </label>
            </div>
            <input type="hidden" name="action_mode" id="actionModeInput" value="submit">
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-outline-secondary" onclick="document.getElementById('actionModeInput').value='draft';">
                    <i class="bi bi-save me-1"></i>Save as Draft
                </button>
                <button type="submit" class="btn btn-ipess px-4" onclick="document.getElementById('actionModeInput').value='submit';">
                    <i class="bi bi-send-check me-1"></i>Submit Official Application
                </button>
            </div>
        </div>

        <!-- Wizard Navigation Controls -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="prevStepBtn" disabled>
                <i class="bi bi-arrow-left me-1"></i>Previous Step
            </button>
            <button type="button" class="btn btn-ipess btn-sm" id="nextStepBtn">
                Next Step <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 5;

    function renderStep(step) {
        currentStep = step;
        document.querySelectorAll('.wizard-pane').forEach(p => {
            p.classList.toggle('d-none', parseInt(p.dataset.step, 10) !== currentStep);
        });
        document.querySelectorAll('.wizard-pill').forEach(pill => {
            const s = parseInt(pill.dataset.step, 10);
            pill.classList.remove('bg-success', 'text-white', 'bg-light', 'text-muted', 'border-success');
            if (s === currentStep) {
                pill.classList.add('bg-success', 'text-white');
            } else if (s < currentStep) {
                pill.classList.add('bg-light', 'text-forest', 'border-success');
            } else {
                pill.classList.add('bg-light', 'text-muted');
            }
        });
        document.getElementById('prevStepBtn').disabled = currentStep === 1;
        document.getElementById('nextStepBtn').classList.toggle('d-none', currentStep === totalSteps);
    }

    document.getElementById('nextStepBtn').addEventListener('click', () => {
        if (currentStep < totalSteps) renderStep(currentStep + 1);
    });
    document.getElementById('prevStepBtn').addEventListener('click', () => {
        if (currentStep > 1) renderStep(currentStep - 1);
    });
    document.querySelectorAll('.wizard-pill').forEach(pill => {
        pill.style.cursor = 'pointer';
        pill.addEventListener('click', () => renderStep(parseInt(pill.dataset.step, 10)));
    });
</script>
@endpush
