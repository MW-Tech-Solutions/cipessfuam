<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\SubmitPaymentProofRequest;
use App\Http\Requests\UploadApplicationDocumentRequest;
use App\Models\AcademicTrack;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\InvoicePayment;
use App\Models\Unit;
use App\Services\AdmissionService;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function __construct(private readonly AdmissionService $admissionService)
    {
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $applications = $user->applications()
            ->with(['academicTrack', 'unit', 'documents', 'invoice', 'enrollment'])
            ->latest()
            ->get();

        $openTracks = AcademicTrack::where('is_active', true)->where('admission_status', 'open')->get();

        return view('portal.applicant.dashboard', compact('applications', 'openTracks'));
    }

    public function create(Request $request): View
    {
        $tracks = AcademicTrack::where('is_active', true)->orderBy('id')->get();
        $units = Unit::orderBy('id')->get();
        $selectedTrackId = $request->query('track_id');
        $selectedUnitId = $request->query('unit_id');

        return view('portal.applicant.apply', [
            'tracks' => $tracks,
            'units' => $units,
            'application' => null,
            'selectedTrackId' => $selectedTrackId,
            'selectedUnitId' => $selectedUnitId,
        ]);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $track = AcademicTrack::findOrFail($data['academic_track_id']);
        $status = $data['action_mode'] === 'submit' ? 'submitted' : 'draft';

        $application = Application::create([
            'application_number' => $this->admissionService->generateApplicationNumber($track),
            'user_id' => auth()->id(),
            'academic_track_id' => $data['academic_track_id'],
            'unit_id' => $data['unit_id'],
            'surname' => $data['surname'],
            'first_name' => $data['first_name'],
            'other_names' => $data['other_names'] ?? null,
            'gender' => $data['gender'],
            'date_of_birth' => $data['date_of_birth'],
            'nationality' => $data['nationality'],
            'state_of_origin' => $data['state_of_origin'],
            'lga' => $data['lga'],
            'sector_background' => $data['sector_background'],
            'organization_name' => $data['organization_name'] ?? null,
            'current_rank' => $data['current_rank'] ?? null,
            'highest_qualification' => $data['highest_qualification'],
            'institution_attended' => $data['institution_attended'],
            'graduation_year' => $data['graduation_year'],
            'cgpa_or_grade' => $data['cgpa_or_grade'],
            'nysc_status' => $data['nysc_status'],
            'status' => $status,
        ]);

        // Process optional document uploads submitted with the wizard
        if ($request->hasFile('documents')) {
            $types = $request->input('document_types', []);
            foreach ($request->file('documents') as $index => $file) {
                if (! $file) {
                    continue;
                }
                $docType = $types[$index] ?? 'Academic Certificate';
                if (! in_array($docType, ApplicationDocument::DOCUMENT_TYPES, true)) {
                    $docType = 'Academic Certificate';
                }
                $path = $file->store('applications/' . $application->id, 'public');
                ApplicationDocument::create([
                    'application_id' => $application->id,
                    'document_type' => $docType,
                    'file_path' => $path,
                    'original_filename' => $file->getClientOriginalName(),
                    'verification_status' => 'pending',
                ]);
            }
        }

        if ($status === 'submitted') {
            $this->admissionService->ensureInvoiceForApplication($application);
        }

        AuditLogger::log('application.created', $application, null, [
            'application_number' => $application->application_number,
            'status' => $status,
        ]);

        return redirect()->route('applicant.applications.show', $application)
            ->with('success', $status === 'submitted'
                ? "Application {$application->application_number} submitted successfully."
                : "Application draft {$application->application_number} saved.");
    }

    public function show(Application $application): View
    {
        $this->authorize('view', $application);
        $application->load(['academicTrack', 'unit', 'documents', 'invoice', 'enrollment', 'reviewer']);

        return view('portal.applicant.show', compact('application'));
    }

    public function edit(Application $application): View
    {
        $this->authorize('update', $application);
        $tracks = AcademicTrack::where('is_active', true)->orderBy('id')->get();
        $units = Unit::orderBy('id')->get();

        return view('portal.applicant.apply', [
            'tracks' => $tracks,
            'units' => $units,
            'application' => $application,
            'selectedTrackId' => $application->academic_track_id,
            'selectedUnitId' => $application->unit_id,
        ]);
    }

    public function update(StoreApplicationRequest $request, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);
        $data = $request->validated();
        $status = $data['action_mode'] === 'submit' ? 'submitted' : 'draft';

        $application->update([
            'academic_track_id' => $data['academic_track_id'],
            'unit_id' => $data['unit_id'],
            'surname' => $data['surname'],
            'first_name' => $data['first_name'],
            'other_names' => $data['other_names'] ?? null,
            'gender' => $data['gender'],
            'date_of_birth' => $data['date_of_birth'],
            'nationality' => $data['nationality'],
            'state_of_origin' => $data['state_of_origin'],
            'lga' => $data['lga'],
            'sector_background' => $data['sector_background'],
            'organization_name' => $data['organization_name'] ?? null,
            'current_rank' => $data['current_rank'] ?? null,
            'highest_qualification' => $data['highest_qualification'],
            'institution_attended' => $data['institution_attended'],
            'graduation_year' => $data['graduation_year'],
            'cgpa_or_grade' => $data['cgpa_or_grade'],
            'nysc_status' => $data['nysc_status'],
            'status' => $status,
        ]);

        if ($status === 'submitted') {
            $this->admissionService->ensureInvoiceForApplication($application);
        }

        AuditLogger::log('application.updated', $application, null, ['status' => $status]);

        return redirect()->route('applicant.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    public function uploadDocument(UploadApplicationDocumentRequest $request, Application $application): RedirectResponse
    {
        $this->authorize('view', $application);
        if ($application->user_id !== auth()->id() && auth()->user()->role !== 'super_admin') {
            abort(403);
        }

        $file = $request->file('file');
        $path = $file->store('applications/' . $application->id, 'public');

        $doc = ApplicationDocument::create([
            'application_id' => $application->id,
            'document_type' => $request->validated('document_type'),
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'verification_status' => 'pending',
        ]);

        if ($application->status === 'queried') {
            $application->update(['status' => 'submitted']);
        }

        AuditLogger::log('application.document_uploaded', $doc, null, [
            'application_id' => $application->id,
            'document_type' => $doc->document_type,
        ]);

        return back()->with('success', 'Credential document uploaded and queued for Admissions verification.');
    }

    public function submitPaymentProof(SubmitPaymentProofRequest $request, InvoicePayment $invoice): RedirectResponse
    {
        $this->authorize('view', $invoice);
        if ($invoice->user_id !== auth()->id() && auth()->user()->role !== 'super_admin') {
            abort(403);
        }

        $path = $request->file('payment_proof')->store('payments', 'public');

        $invoice->update([
            'remita_rrr' => $request->validated('remita_rrr'),
            'payment_proof_path' => $path,
            'status' => 'pending_verification',
        ]);

        AuditLogger::log('invoice.payment_proof_submitted', $invoice, null, [
            'remita_rrr' => $invoice->remita_rrr,
        ]);

        return back()->with('success', 'Remita RRR and payment receipt submitted to the IPESS Bursary Desk for verification.');
    }

    public function admissionLetter(Application $application): View
    {
        $this->authorize('view', $application);
        if ($application->status !== 'admitted') {
            abort(403, 'Admission letter is only available for admitted applications.');
        }

        $application->load(['academicTrack', 'unit', 'enrollment', 'invoice', 'user']);

        return view('portal.applicant.admission-letter', compact('application'));
    }
}
