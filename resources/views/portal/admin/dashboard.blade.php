@extends('layouts.portal')

@section('title', 'Super Admin & System Integrity')
@section('page_title', 'Super Admin & System Integrity Console')
@section('page_subtitle', 'User & Role Administration, Site Settings, Audit Trail, and Native MySQLi Diagnostics & SQL Backup')

@section('content')
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#adminUsers" type="button"><i class="bi bi-people-fill me-1"></i>Users &amp; Roles</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#adminTracks" type="button"><i class="bi bi-cash-stack me-1"></i>Tracks &amp; Pricing</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#adminUnits" type="button"><i class="bi bi-diagram-3 me-1"></i>Core Units</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#adminSettings" type="button"><i class="bi bi-sliders me-1"></i>Site Settings</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#adminAudit" type="button"><i class="bi bi-journal-text me-1"></i>Audit Logs</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#adminMysqli" type="button"><i class="bi bi-database-check me-1"></i>MySQLi Health &amp; Backup</button></li>
</ul>

<div class="tab-content">
    <!-- Tab 1: Users & Roles -->
    <div class="tab-pane fade show active" id="adminUsers">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Create Staff / Portal Account</h6>
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf
                        <div class="mb-2"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control form-control-sm" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Phone</label><input type="text" name="phone" class="form-control form-control-sm"></div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Role</label>
                            <select name="role" class="form-select form-select-sm" required>
                                @foreach(\App\Models\User::ROLES as $rk => $rl)
                                    <option value="{{ $rk }}">{{ $rl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Assigned Unit (for Coordinators)</label>
                            <select name="unit_id" class="form-select form-select-sm">
                                <option value="">None</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Staff / Matric No.</label><input type="text" name="staff_or_matric_no" class="form-control form-control-sm"></div>
                        <div class="mb-3"><label class="form-label small fw-semibold">Initial Password</label><input type="password" name="password" class="form-control form-control-sm" required></div>
                        <button type="submit" class="btn btn-ipess btn-sm w-100"><i class="bi bi-person-plus me-1"></i>Create Account</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Registered Portal Accounts</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr><th>User</th><th>Role &amp; Unit Assignment</th><th>Status</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                @foreach($users as $u)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $u->name }}</div>
                                            <div class="text-muted">{{ $u->email }}</div>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-flex gap-1">
                                                @csrf
                                                <select name="role" class="form-select form-select-sm" style="width: 155px;">
                                                    @foreach(\App\Models\User::ROLES as $rk => $rl)
                                                        <option value="{{ $rk }}" @selected($u->role === $rk)>{{ $rl }}</option>
                                                    @endforeach
                                                </select>
                                                <select name="unit_id" class="form-select form-select-sm" style="width: 110px;">
                                                    <option value="">No Unit</option>
                                                    @foreach($units as $unit)
                                                        <option value="{{ $unit->id }}" @selected($u->unit_id === $unit->id)>{{ $unit->code }}</option>
                                                    @endforeach
                                                </select>
                                                <button class="btn btn-outline-ipess btn-sm" type="submit">Set</button>
                                            </form>
                                        </td>
                                        <td><span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">{{ $u->is_active ? 'Active' : 'Disabled' }}</span></td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                                @csrf
                                                <button class="btn btn-outline-secondary btn-sm py-0" type="submit">{{ $u->is_active ? 'Disable' : 'Enable' }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $users->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Dynamic Tracks & Tuition Pricing -->
    <div class="tab-pane fade" id="adminTracks">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-1"><i class="bi bi-cash-stack me-2"></i>Academic Tracks, Tuition Prices &amp; Admission Windows</h6>
            <p class="small text-muted mb-4">Changes made here immediately update the Homepage, Programs Comparison Matrix, Applicant Wizard, and newly generated Bursary invoices.</p>

            @foreach($tracks as $track)
                <form method="POST" action="{{ route('admin.tracks.update', $track) }}" class="p-3 border rounded-3 mb-3 bg-light small">
                    @csrf
                    @method('PUT')
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark px-3 py-2">{{ $track->track_code }}</span>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="trackActive{{ $track->id }}" @checked($track->is_active)>
                            <label class="form-check-label fw-semibold" for="trackActive{{ $track->id }}">Visible on Website</label>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold mb-1">Programme Title</label>
                            <input type="text" name="title" value="{{ $track->title }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">Tuition Fee (NGN)</label>
                            <input type="number" step="0.01" min="0" name="fee_amount" value="{{ $track->fee_amount }}" class="form-control form-control-sm fw-bold" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">Funding / Sponsorship Type</label>
                            <select name="funding_type" class="form-select form-select-sm" required>
                                @foreach(\App\Models\AcademicTrack::FUNDING_LABELS as $fk => $fl)
                                    <option value="{{ $fk }}" @selected($track->funding_type === $fk)>{{ $fl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">Admission Status</label>
                            <select name="admission_status" class="form-select form-select-sm" required>
                                <option value="open" @selected($track->admission_status === 'open')>Open</option>
                                <option value="upcoming" @selected($track->admission_status === 'upcoming')>Upcoming</option>
                                <option value="closed" @selected($track->admission_status === 'closed')>Closed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">Application Deadline</label>
                            <input type="date" name="application_deadline" value="{{ $track->application_deadline?->format('Y-m-d') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">Duration</label>
                            <input type="text" name="duration" value="{{ $track->duration }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">Delivery Mode</label>
                            <input type="text" name="delivery_mode" value="{{ $track->delivery_mode }}" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold mb-1">Target Audience</label>
                            <input type="text" name="target_audience" value="{{ $track->target_audience }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold mb-1">Entry Requirements</label>
                            <input type="text" name="entry_requirements" value="{{ $track->entry_requirements }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-ipess btn-sm"><i class="bi bi-save me-1"></i>Save Track</button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>

    <!-- Tab 3: Core Units & Prospectus PDFs -->
    <div class="tab-pane fade" id="adminUnits">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3"><i class="bi bi-diagram-3 me-2"></i>Core Academic Units &amp; Prospectus PDFs</h6>
            @foreach($units as $unit)
                <form method="POST" action="{{ route('admin.units.update', $unit) }}" enctype="multipart/form-data" class="p-3 border rounded-3 mb-3 bg-light small">
                    @csrf
                    @method('PUT')
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">[{{ $unit->code }}] Unit Name</label>
                            <input type="text" name="name" value="{{ $unit->name }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold mb-1">Tagline</label>
                            <input type="text" name="tagline" value="{{ $unit->tagline }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">Replace Prospectus PDF</label>
                            <input type="file" name="prospectus_pdf" class="form-control form-control-sm" accept=".pdf">
                        </div>
                    </div>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-10">
                            <label class="form-label fw-semibold mb-1">Unit Overview</label>
                            <textarea name="overview" rows="2" class="form-control form-control-sm" required>{{ $unit->overview }}</textarea>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-ipess btn-sm"><i class="bi bi-save me-1"></i>Save Unit</button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>

    <!-- Tab 4: Site Settings -->
    <div class="tab-pane fade" id="adminSettings">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3">Institutional Site Settings</h6>
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @foreach($settings as $s)
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-uppercase">{{ str_replace('_', ' ', $s->key) }}</label>
                        @if(strlen((string) $s->value) > 120)
                            <textarea name="settings[{{ $s->key }}]" rows="4" class="form-control form-control-sm">{{ $s->value }}</textarea>
                        @else
                            <input type="text" name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="form-control form-control-sm">
                        @endif
                    </div>
                @endforeach
                <button type="submit" class="btn btn-ipess btn-sm"><i class="bi bi-save me-1"></i>Save All Site Settings</button>
            </form>
        </div>
    </div>

    <!-- Tab 3: Audit Logs -->
    <div class="tab-pane fade" id="adminAudit">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3">System Audit Trail</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Timestamp</th><th>Actor</th><th>Action</th><th>Entity</th><th>IP Address</th></tr>
                    </thead>
                    <tbody>
                        @foreach($auditLogs as $log)
                            <tr>
                                <td>{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                                <td>{{ $log->user?->email ?? 'Guest / System' }}</td>
                                <td><code>{{ $log->action }}</code></td>
                                <td>{{ class_basename((string) $log->auditable_type) }} {{ $log->auditable_id ? '#' . $log->auditable_id : '' }}</td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $auditLogs->links() }}</div>
        </div>
    </div>

    <!-- Tab 4: MySQLi Health & SQL Backup -->
    <div class="tab-pane fade" id="adminMysqli">
        <div class="ipess-card p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h6 class="fw-bold text-forest mb-1"><i class="bi bi-database-fill-check me-2"></i>Native PHP MySQLi Health Diagnostics</h6>
                    <div class="small text-muted">Direct connection verified via <code>App\Services\MysqliConnectionService</code></div>
                </div>
                <a href="{{ route('admin.db.backup') }}" class="btn btn-ipess btn-sm">
                    <i class="bi bi-download me-1"></i>Download Full SQL Backup (.sql)
                </a>
            </div>

            @if($dbHealth['connected'])
                <div class="row g-3 small mb-4">
                    <div class="col-md-3"><div class="p-3 bg-light rounded border"><strong>Status:</strong> <span class="badge bg-success">CONNECTED</span> ({{ $dbHealth['latency_ms'] }} ms)</div></div>
                    <div class="col-md-3"><div class="p-3 bg-light rounded border"><strong>Database:</strong> {{ $dbHealth['database'] }}</div></div>
                    <div class="col-md-3"><div class="p-3 bg-light rounded border"><strong>Server:</strong> {{ $dbHealth['server_version'] }}</div></div>
                    <div class="col-md-3"><div class="p-3 bg-light rounded border"><strong>Charset / Collation:</strong> {{ $dbHealth['schema_charset'] }} / {{ $dbHealth['schema_collation'] }}</div></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle small mb-0">
                        <thead class="table-light">
                            <tr><th>Table Name</th><th>Engine</th><th>Exact Rows</th><th>Size (KB)</th><th>Collation</th><th>Legacy CSV Export</th></tr>
                        </thead>
                        <tbody>
                            @foreach($dbHealth['tables'] as $tbl)
                                <tr>
                                    <td><code>{{ $tbl['table_name'] }}</code></td>
                                    <td>{{ $tbl['engine'] }}</td>
                                    <td>{{ number_format($tbl['exact_rows']) }}</td>
                                    <td>{{ $tbl['size_kb'] }}</td>
                                    <td>{{ $tbl['table_collation'] }}</td>
                                    <td>
                                        @if(in_array($tbl['table_name'], ['users','units','academic_tracks','courses','applications','invoices_payments','enrollments','safeguard_tickets','posts_bulletins','impact_metrics','faqs','audit_logs']))
                                            <a href="{{ route('admin.db.export', $tbl['table_name']) }}" class="btn btn-outline-ipess btn-sm py-0">
                                                <i class="bi bi-filetype-csv me-1"></i>Export CSV
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-danger small mb-0">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i>MySQLi Connection Error: {{ $dbHealth['error'] }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
