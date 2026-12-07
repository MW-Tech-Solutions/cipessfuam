@extends('layouts.portal')

@section('title', 'Student / Trainee Dashboard')
@section('page_title', 'Enrolled Student / Trainee Portal')
@section('page_subtitle', 'Course registration, facilitator syllabus, assessment grades, and official documents')

@section('content')
@if(!$enrollment)
    <div class="ipess-card p-5 text-center">
        <i class="bi bi-mortarboard fs-1 text-forest d-block mb-2"></i>
        <h5 class="fw-bold">No Active Enrollment Record Found</h5>
        <p class="small text-muted mb-3">Once your application is admitted by IPESS Admissions, your Matriculation/Trainee ID and course registration desk will appear here.</p>
        <a href="{{ route('applicant.dashboard') }}" class="btn btn-ipess btn-sm">Go to Applicant Portal</a>
    </div>
@else
    <!-- Matriculation / Trainee Summary Banner -->
    <div class="ipess-card p-4 mb-4 border-start border-4 border-success">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge ipess-badge-gold mb-1">{{ $enrollment->academic_session }} Academic Session</span>
                <h4 class="fw-bold text-forest mb-1">{{ $enrollment->matric_or_trainee_id }}</h4>
                <div class="small text-muted">
                    <strong>{{ $enrollment->academicTrack->track_code }}:</strong> {{ $enrollment->academicTrack->title }} |
                    <strong>Unit:</strong> {{ $enrollment->unit->name }} |
                    <strong>Status:</strong> <span class="badge bg-success text-uppercase">{{ $enrollment->enrollment_status }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('student.course-form') }}" class="btn btn-outline-ipess btn-sm">
                    <i class="bi bi-printer me-1"></i>Course Reg. Form
                </a>
                <a href="{{ route('student.certificate') }}" class="btn btn-ipess btn-sm">
                    <i class="bi bi-award me-1"></i>Certificate of Completion
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Course Registration & Grades Table -->
        <div class="col-lg-7">
            <div class="ipess-card p-4 h-100">
                <h6 class="fw-bold text-forest mb-3"><i class="bi bi-journal-check me-2"></i>Registered Courses &amp; Assessment Results</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Course Title &amp; Facilitator</th>
                                <th>Units</th>
                                <th>Status</th>
                                <th>Score / Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollment->courseRegistrations as $reg)
                                <tr>
                                    <td><span class="badge bg-dark">{{ $reg->course->course_code }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $reg->course->course_title }}</div>
                                        <div class="text-muted">{{ $reg->course->facilitator_name ?? 'IPESS Faculty' }}</div>
                                    </td>
                                    <td>{{ $reg->course->credit_units }}</td>
                                    <td><span class="badge {{ $reg->status === 'completed' ? 'bg-success' : ($reg->status === 'approved' ? 'bg-primary' : 'bg-warning text-dark') }} text-uppercase">{{ $reg->status }}</span></td>
                                    <td>
                                        @if($reg->score !== null)
                                            <strong>{{ $reg->score }}%</strong> <span class="badge ipess-badge-soft">{{ $reg->grade }}</span>
                                        @else
                                            <span class="text-muted">In Progress</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No courses registered yet. Select courses from the right panel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Register Available Courses -->
        <div class="col-lg-5">
            <div class="ipess-card p-4 h-100">
                <h6 class="fw-bold text-forest mb-3"><i class="bi bi-plus-square me-2"></i>Register Track &amp; Unit Courses</h6>
                <form method="POST" action="{{ route('student.courses.register') }}">
                    @csrf
                    <div class="list-group list-group-flush mb-3 small">
                        @forelse($availableCourses as $course)
                            @php $already = in_array($course->id, $registeredCourseIds, true); @endphp
                            <label class="list-group-item px-0 d-flex align-items-start gap-2">
                                <input type="checkbox" class="form-check-input mt-1" name="course_ids[]" value="{{ $course->id }}" @checked($already) @disabled($already)>
                                <div>
                                    <div class="fw-semibold">{{ $course->course_code }} — {{ $course->course_title }}</div>
                                    <div class="text-muted">{{ $course->credit_units }} Credit Units | {{ $course->semester }} | {{ $course->facilitator_name ?? 'Faculty' }}</div>
                                    @if($already)
                                        <span class="badge bg-success-subtle text-success border mt-1">Already Registered</span>
                                    @endif
                                </div>
                            </label>
                        @empty
                            <div class="text-muted py-3">No additional courses configured for this track and unit yet.</div>
                        @endforelse
                    </div>
                    @if($availableCourses->whereNotIn('id', $registeredCourseIds)->count() > 0)
                        <button type="submit" class="btn btn-ipess btn-sm w-100">
                            <i class="bi bi-check2-circle me-1"></i>Submit Course Registration
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
