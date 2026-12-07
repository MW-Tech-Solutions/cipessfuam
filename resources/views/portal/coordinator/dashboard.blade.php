@extends('layouts.portal')

@section('title', 'Unit Coordinator Desk')
@section('page_title', 'Unit Coordinator Desk: ' . $unit->name)
@section('page_subtitle', 'Review unit applications, manage courses & facilitators, and approve student registrations')

@section('content')
@if(in_array(auth()->user()->role, ['super_admin', 'management']))
    <form method="GET" action="{{ route('coordinator.dashboard') }}" class="ipess-card p-3 mb-4 d-flex flex-wrap align-items-center gap-2">
        <span class="small fw-semibold"><i class="bi bi-diagram-3 text-forest me-1"></i>Switch Academic Unit View:</span>
        <select name="unit_id" class="form-select form-select-sm" style="max-width: 300px;" onchange="this.form.submit()">
            @foreach($allUnits as $u)
                <option value="{{ $u->id }}" @selected($u->id === $unit->id)>[{{ $u->code }}] {{ $u->name }}</option>
            @endforeach
        </select>
    </form>
@endif

<!-- Tabbed Coordinator Workspace -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#coordApps" type="button"><i class="bi bi-file-earmark-person me-1"></i>Unit Applications ({{ $applications->total() }})</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#coordCourses" type="button"><i class="bi bi-journal-bookmark me-1"></i>Courses &amp; Facilitators ({{ $courses->count() }})</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#coordRegs" type="button"><i class="bi bi-check2-all me-1"></i>Student Registrations ({{ $registrations->total() }})</button></li>
</ul>

<div class="tab-content">
    <!-- Tab 1: Unit Applications -->
    <div class="tab-pane fade show active" id="coordApps">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3">Applications Routed to {{ $unit->name }}</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Application No.</th>
                            <th>Candidate</th>
                            <th>Track &amp; Qual.</th>
                            <th>Status</th>
                            <th>Coordinator Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                <td class="fw-bold">{{ $app->application_number }}</td>
                                <td>{{ $app->full_name }}<div class="text-muted">{{ $app->sector_background }}</div></td>
                                <td><span class="badge bg-dark">{{ $app->academicTrack->track_code }}</span> {{ $app->highest_qualification }}</td>
                                <td><span class="badge {{ $app->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $app->status) }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('coordinator.applications.recommend', $app) }}" class="d-flex gap-1">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" style="width: 145px;">
                                            <option value="under_review" @selected($app->status === 'under_review')>Under Review</option>
                                            <option value="recommended" @selected($app->status === 'recommended')>Recommend</option>
                                            <option value="queried" @selected($app->status === 'queried')>Query</option>
                                        </select>
                                        <input type="text" name="admin_remark" class="form-control form-control-sm" placeholder="Remark..." value="{{ $app->admin_remark }}">
                                        <button class="btn btn-ipess btn-sm" type="submit">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No applications routed to this unit yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $applications->links() }}</div>
        </div>
    </div>

    <!-- Tab 2: Courses & Facilitators -->
    <div class="tab-pane fade" id="coordCourses">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">{{ $unit->name }} Curriculum</h6>
                    @foreach($courses as $course)
                        <form method="POST" action="{{ route('coordinator.courses.update', $course) }}" class="p-3 border rounded mb-3 small">
                            @csrf
                            @method('PUT')
                            <div class="row g-2 align-items-center">
                                <div class="col-md-2"><span class="badge bg-dark">{{ $course->course_code }}</span><div class="text-muted">{{ $course->academicTrack?->track_code }}</div></div>
                                <div class="col-md-4"><input type="text" name="course_title" value="{{ $course->course_title }}" class="form-control form-control-sm" required></div>
                                <div class="col-md-3"><input type="text" name="facilitator_name" value="{{ $course->facilitator_name }}" class="form-control form-control-sm" placeholder="Facilitator Name"></div>
                                <div class="col-md-1"><input type="number" name="credit_units" value="{{ $course->credit_units }}" min="1" max="6" class="form-control form-control-sm" required></div>
                                <div class="col-md-2">
                                    <select name="semester" class="form-select form-select-sm">
                                        @foreach(['First', 'Second', 'Module'] as $sem)
                                            <option value="{{ $sem }}" @selected($course->semester === $sem)>{{ $sem }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-10"><input type="text" name="synopsis" value="{{ $course->synopsis }}" class="form-control form-control-sm" required></div>
                                <div class="col-md-2 d-grid"><button type="submit" class="btn btn-outline-ipess btn-sm">Update</button></div>
                            </div>
                        </form>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Add New Unit Course</h6>
                    <form method="POST" action="{{ route('coordinator.courses.store') }}">
                        @csrf
                        <input type="hidden" name="unit_id" value="{{ $unit->id }}">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Academic Track</label>
                            <select name="academic_track_id" class="form-select form-select-sm" required>
                                @foreach($tracks as $t)
                                    <option value="{{ $t->id }}">{{ $t->track_code }} — {{ $t->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Course Code</label>
                                <input type="text" name="course_code" class="form-control form-control-sm" required placeholder="e.g. PRC-709">
                            </div>
                            <div class="col-3">
                                <label class="form-label small fw-semibold">Units</label>
                                <input type="number" name="credit_units" value="3" min="1" max="6" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-3">
                                <label class="form-label small fw-semibold">Sem.</label>
                                <select name="semester" class="form-select form-select-sm">
                                    <option value="First">First</option>
                                    <option value="Second">Second</option>
                                    <option value="Module">Module</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Course Title</label>
                            <input type="text" name="course_title" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Facilitator Name</label>
                            <input type="text" name="facilitator_name" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Course Synopsis</label>
                            <textarea name="synopsis" rows="3" class="form-control form-control-sm" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-ipess btn-sm w-100"><i class="bi bi-plus-circle me-1"></i>Add Course</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: Student Course Registrations & Grading -->
    <div class="tab-pane fade" id="coordRegs">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3">Approve Course Registrations &amp; Record Scores</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student &amp; Matric ID</th>
                            <th>Course</th>
                            <th>Session</th>
                            <th>Status &amp; Assessment Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $reg)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $reg->enrollment->user->name }}</div>
                                    <div class="text-muted">{{ $reg->enrollment->matric_or_trainee_id }}</div>
                                </td>
                                <td><strong>{{ $reg->course->course_code }}</strong> — {{ $reg->course->course_title }}</td>
                                <td>{{ $reg->session }}</td>
                                <td>
                                    <form method="POST" action="{{ route('coordinator.registrations.update', $reg) }}" class="d-flex flex-wrap gap-2 align-items-center">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                            @foreach(['registered', 'approved', 'completed'] as $st)
                                                <option value="{{ $st }}" @selected($reg->status === $st)>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" step="0.01" min="0" max="100" name="score" value="{{ $reg->score }}" class="form-control form-control-sm" style="width: 100px;" placeholder="Score %">
                                        @if($reg->grade)
                                            <span class="badge ipess-badge-soft">Grade {{ $reg->grade }}</span>
                                        @endif
                                        <button type="submit" class="btn btn-ipess btn-sm">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No student course registrations in this unit yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $registrations->links() }}</div>
        </div>
    </div>
</div>
@endsection
