@extends('layouts.portal')

@section('title', 'Safeguards & Grievance Committee Desk')
@section('page_title', 'Safeguards & Grievance Committee Desk')
@section('page_subtitle', 'Confidential case management for Grievance Redress, SEAH/Misconduct, and Journey Management Advisories')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="ipess-card p-3"><div class="small text-muted">Total Tickets</div><div class="h4 fw-bold mb-0">{{ $counts['total'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="ipess-card p-3"><div class="small text-muted">Open / Investigating</div><div class="h4 fw-bold text-primary mb-0">{{ $counts['open'] + $counts['investigating'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="ipess-card p-3"><div class="small text-muted">Escalated Cases</div><div class="h4 fw-bold text-danger mb-0">{{ $counts['escalated'] }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="ipess-card p-3"><div class="small text-muted">Resolved / Closed</div><div class="h4 fw-bold text-success mb-0">{{ $counts['resolved'] }}</div></div></div>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('safeguards.admin.dashboard') }}" class="ipess-card p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-4">
            <select name="category" class="form-select form-select-sm">
                <option value="">All Safeguard Categories</option>
                @foreach(\App\Models\SafeguardTicket::CATEGORIES as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="priority" class="form-select form-select-sm">
                <option value="">All Priorities</option>
                @foreach(\App\Models\SafeguardTicket::PRIORITIES as $pk => $pl)
                    <option value="{{ $pk }}" @selected($priority === $pk)>{{ $pl }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(\App\Models\SafeguardTicket::STATUSES as $sk => $sl)
                    <option value="{{ $sk }}" @selected($status === $sk)>{{ $sl }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-ipess btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </div>
</form>

<!-- Ticket Cards -->
<div class="d-grid gap-3">
    @forelse($tickets as $ticket)
        <div class="ipess-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <code class="fw-bold me-2">{{ $ticket->tracking_token }}</code>
                    <span class="badge ipess-badge-gold me-1">{{ $ticket->category }}</span>
                    <span class="badge {{ $ticket->priority_badge_class }} text-uppercase me-1">{{ $ticket->priority }}</span>
                    <span class="badge {{ $ticket->status_badge_class }} text-uppercase">{{ $ticket->status }}</span>
                </div>
                <div class="small text-muted">{{ $ticket->created_at->format('M d, Y h:i A') }}</div>
            </div>

            <h6 class="fw-bold mb-1">{{ $ticket->subject }}</h6>
            <p class="small text-secondary mb-2">{{ $ticket->description }}</p>

            <div class="small text-muted mb-3">
                <strong>Reporter:</strong>
                @if($ticket->is_anonymous)
                    <span class="badge bg-secondary">Anonymous Submission</span>
                @else
                    {{ $ticket->reporter_name ?? 'N/A' }} ({{ $ticket->reporter_email ?? 'No email' }} | {{ $ticket->reporter_phone ?? 'No phone' }})
                @endif
                | <strong>Location:</strong> {{ $ticket->location ?? 'N/A' }}
                @if($ticket->evidence_path)
                    | <a href="{{ asset('storage/' . $ticket->evidence_path) }}" target="_blank" class="text-primary fw-semibold"><i class="bi bi-paperclip"></i> Evidence Attachment</a>
                @endif
            </div>

            <form method="POST" action="{{ route('safeguards.admin.tickets.update', $ticket) }}" class="p-3 bg-light rounded border">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Workflow Status</label>
                        <select name="status" class="form-select form-select-sm">
                            @foreach(\App\Models\SafeguardTicket::STATUSES as $sk => $sl)
                                <option value="{{ $sk }}" @selected($ticket->status === $sk)>{{ $sl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Priority</label>
                        <select name="priority" class="form-select form-select-sm">
                            @foreach(\App\Models\SafeguardTicket::PRIORITIES as $pk => $pl)
                                <option value="{{ $pk }}" @selected($ticket->priority === $pk)>{{ $pl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Assigned Officer</label>
                        <select name="assigned_to" class="form-select form-select-sm">
                            <option value="">Unassigned</option>
                            @foreach($officers as $off)
                                <option value="{{ $off->id }}" @selected($ticket->assigned_to === $off->id)>{{ $off->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-ipess btn-sm w-100"><i class="bi bi-save me-1"></i>Update Case</button>
                    </div>
                    <div class="col-12 mt-2">
                        <textarea name="resolution_notes" rows="2" class="form-control form-control-sm" placeholder="Committee resolution notes visible to the reporter on the tracking page...">{{ $ticket->resolution_notes }}</textarea>
                    </div>
                </div>
            </form>
        </div>
    @empty
        <div class="ipess-card p-5 text-center text-muted">No safeguard tickets found for the selected filter.</div>
    @endforelse
</div>

<div class="mt-3">{{ $tickets->links() }}</div>
@endsection
