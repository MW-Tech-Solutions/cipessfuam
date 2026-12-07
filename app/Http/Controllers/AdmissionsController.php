<?php

namespace App\Http\Controllers;

use App\Models\AcademicTrack;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Unit;
use App\Services\AdmissionService;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdmissionsController extends Controller
{
    public function __construct(private readonly AdmissionService $admissionService)
    {
    }

    public function dashboard(Request $request): View
    {
        $filters = [
            'track_id' => $request->query('track_id'),
            'unit_id' => $request->query('unit_id'),
            'sector' => $request->query('sector'),
            'status' => $request->query('status'),
            'q' => trim((string) $request->query('q', '')),
        ];

        $applications = Application::with(['academicTrack', 'unit', 'user', 'invoice', 'enrollment'])
            ->when($filters['track_id'], fn ($q) => $q->where('academic_track_id', $filters['track_id']))
            ->when($filters['unit_id'], fn ($q) => $q->where('unit_id', $filters['unit_id']))
            ->when($filters['sector'], fn ($q) => $q->where('sector_background', $filters['sector']))
            ->when($filters['status'], fn ($q) => $q->where('status', $filters['status']))
            ->when($filters['q'] !== '', function ($q) use ($filters) {
                $s = $filters['q'];
                $q->where(function ($sub) use ($s) {
                    $sub->where('application_number', 'like', "%{$s}%")
                        ->orWhere('surname', 'like', "%{$s}%")
                        ->orWhere('first_name', 'like', "%{$s}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'total' => Application::count(),
            'submitted' => Application::whereIn('status', ['submitted', 'under_review'])->count(),
            'queried' => Application::where('status', 'queried')->count(),
            'recommended' => Application::where('status', 'recommended')->count(),
            'admitted' => Application::where('status', 'admitted')->count(),
        ];

        $tracks = AcademicTrack::orderBy('id')->get();
        $units = Unit::orderBy('id')->get();

        return view('portal.admissions.dashboard', compact('applications', 'counts', 'tracks', 'units', 'filters'));
    }

    public function show(Application $application): View
    {
        $this->authorize('view', $application);
        $application->load(['academicTrack', 'unit', 'user', 'documents', 'invoice', 'enrollment', 'reviewer']);

        return view('portal.admissions.show', compact('application'));
    }

    public function verifyDocument(Request $request, ApplicationDocument $document): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', Rule::in(['verified', 'rejected'])],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $document->update([
            'verification_status' => $validated['verification_status'],
            'rejection_reason' => $validated['verification_status'] === 'rejected'
                ? ($validated['rejection_reason'] ?? 'Document did not meet legibility or authenticity requirements.')
                : null,
        ]);

        AuditLogger::log('admissions.document_reviewed', $document, null, $validated);

        return back()->with('success', "Document marked as {$validated['verification_status']}.");
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('admit', $application);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['under_review', 'queried', 'recommended', 'admitted', 'rejected'])],
            'admin_remark' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = $this->admissionService->transitionStatus(
            $application,
            $validated['status'],
            auth()->user(),
            $validated['admin_remark'] ?? null
        );

        $msg = $updated->status === 'admitted' && $updated->enrollment
            ? "Applicant admitted. Assigned Matric/Trainee ID: {$updated->enrollment->matric_or_trainee_id}"
            : "Application status updated to " . ucfirst(str_replace('_', ' ', $updated->status)) . ".";

        return back()->with('success', $msg);
    }
}
