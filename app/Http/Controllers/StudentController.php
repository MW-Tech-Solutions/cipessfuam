<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\Enrollment;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function dashboard(): View
    {
        $user = auth()->user();
        $enrollment = Enrollment::with(['academicTrack', 'unit', 'application.invoice', 'courseRegistrations.course'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        $availableCourses = collect();
        $registeredCourseIds = [];

        if ($enrollment) {
            $availableCourses = Course::where('unit_id', $enrollment->unit_id)
                ->where('academic_track_id', $enrollment->academic_track_id)
                ->orderBy('semester')
                ->orderBy('course_code')
                ->get();

            $registeredCourseIds = $enrollment->courseRegistrations->pluck('course_id')->toArray();
        }

        return view('portal.student.dashboard', compact('enrollment', 'availableCourses', 'registeredCourseIds'));
    }

    public function registerCourses(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $enrollment = Enrollment::where('user_id', $user->id)->latest()->firstOrFail();

        $validated = $request->validate([
            'course_ids' => ['required', 'array', 'min:1'],
            'course_ids.*' => ['integer', 'exists:courses,id'],
        ]);

        $added = 0;
        foreach ($validated['course_ids'] as $courseId) {
            $course = Course::where('id', $courseId)
                ->where('unit_id', $enrollment->unit_id)
                ->first();

            if (! $course) {
                continue;
            }

            CourseRegistration::firstOrCreate(
                [
                    'enrollment_id' => $enrollment->id,
                    'course_id' => $course->id,
                    'session' => $enrollment->academic_session,
                ],
                ['status' => 'registered']
            );
            $added++;
        }

        AuditLogger::log('student.courses_registered', $enrollment, null, ['count' => $added]);

        return back()->with('success', "Course registration updated ({$added} course(s) processed) and routed to your Unit Coordinator for approval.");
    }

    public function printCourseForm(): View
    {
        $enrollment = Enrollment::with(['user', 'academicTrack', 'unit', 'courseRegistrations.course'])
            ->where('user_id', auth()->id())
            ->latest()
            ->firstOrFail();

        return view('portal.student.course-form', compact('enrollment'));
    }

    public function printCertificate(): View
    {
        $enrollment = Enrollment::with(['user', 'academicTrack', 'unit', 'courseRegistrations.course'])
            ->where('user_id', auth()->id())
            ->latest()
            ->firstOrFail();

        return view('portal.student.certificate', compact('enrollment'));
    }
}
