<?php

namespace App\Http\Controllers;

use App\Models\AcademicTrack;
use App\Models\Application;
use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\Unit;
use App\Services\AdmissionService;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoordinatorController extends Controller
{
    public function __construct(private readonly AdmissionService $admissionService)
    {
    }

    protected function resolveUnit(?int $requestedUnitId = null): Unit
    {
        $user = auth()->user();
        if ($user->role === 'unit_coordinator' && $user->unit_id) {
            return Unit::findOrFail($user->unit_id);
        }

        if ($requestedUnitId) {
            return Unit::findOrFail($requestedUnitId);
        }

        return Unit::orderBy('id')->firstOrFail();
    }

    public function dashboard(Request $request): View
    {
        $unit = $this->resolveUnit($request->integer('unit_id') ?: null);
        $allUnits = Unit::orderBy('id')->get();
        $tracks = AcademicTrack::orderBy('id')->get();

        $applications = Application::with(['academicTrack', 'user', 'enrollment'])
            ->where('unit_id', $unit->id)
            ->latest()
            ->paginate(10, ['*'], 'apps_page');

        $courses = Course::with('academicTrack')
            ->where('unit_id', $unit->id)
            ->orderBy('academic_track_id')
            ->orderBy('course_code')
            ->get();

        $registrations = CourseRegistration::with(['enrollment.user', 'course'])
            ->whereHas('course', fn ($q) => $q->where('unit_id', $unit->id))
            ->latest()
            ->paginate(12, ['*'], 'regs_page');

        return view('portal.coordinator.dashboard', compact('unit', 'allUnits', 'tracks', 'applications', 'courses', 'registrations'));
    }

    public function recommendApplication(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('review', $application);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['recommended', 'queried', 'under_review'])],
            'admin_remark' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->admissionService->transitionStatus(
            $application,
            $validated['status'],
            auth()->user(),
            $validated['admin_remark'] ?? null
        );

        return back()->with('success', "Application {$application->application_number} updated to {$validated['status']}.");
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $unit = $this->resolveUnit($request->integer('unit_id') ?: null);

        $validated = $request->validate([
            'academic_track_id' => ['required', 'exists:academic_tracks,id'],
            'course_code' => ['required', 'string', 'max:32', 'unique:courses,course_code'],
            'course_title' => ['required', 'string', 'max:255'],
            'credit_units' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', Rule::in(['First', 'Second', 'Module'])],
            'facilitator_name' => ['nullable', 'string', 'max:150'],
            'synopsis' => ['required', 'string'],
        ]);

        $course = Course::create(array_merge($validated, ['unit_id' => $unit->id]));
        AuditLogger::log('coordinator.course_created', $course);

        return back()->with('success', "Course {$course->course_code} added to {$unit->name}.");
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        $user = auth()->user();
        if ($user->role === 'unit_coordinator' && $user->unit_id !== $course->unit_id) {
            abort(403);
        }

        $validated = $request->validate([
            'course_title' => ['required', 'string', 'max:255'],
            'credit_units' => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', Rule::in(['First', 'Second', 'Module'])],
            'facilitator_name' => ['nullable', 'string', 'max:150'],
            'synopsis' => ['required', 'string'],
        ]);

        $course->update($validated);
        AuditLogger::log('coordinator.course_updated', $course);

        return back()->with('success', "Course {$course->course_code} updated.");
    }

    public function updateRegistration(Request $request, CourseRegistration $registration): RedirectResponse
    {
        $user = auth()->user();
        if ($user->role === 'unit_coordinator' && $user->unit_id !== $registration->course->unit_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['registered', 'approved', 'completed'])],
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $score = isset($validated['score']) && $validated['score'] !== '' ? (float) $validated['score'] : null;
        $grade = CourseRegistration::computeGrade($score);

        $registration->update([
            'status' => $validated['status'],
            'score' => $score,
            'grade' => $grade,
        ]);

        AuditLogger::log('coordinator.registration_updated', $registration, null, [
            'status' => $registration->status,
            'score' => $score,
            'grade' => $grade,
        ]);

        return back()->with('success', 'Student course registration updated.');
    }
}
