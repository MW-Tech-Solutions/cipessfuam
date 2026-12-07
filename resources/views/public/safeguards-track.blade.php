@extends('layouts.public')

@section('title', 'Track Safeguards Token | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-shield-check me-1"></i>Case Progress Lookup</span>
        <h1 class="fw-bold text-white mb-2">Track Safeguards &amp; Grievance Status</h1>
        <p class="text-light opacity-90 mb-0">Enter your unique tracking token to view live committee status and resolution updates.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form method="GET" action="{{ route('safeguards.track') }}" class="ipess-card p-4 mb-4">
                    <label class="form-label fw-semibold small">Tracking Token</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                        <input type="text" name="token" value="{{ $token }}" class="form-control form-control-lg" placeholder="Enter token e.g. SGM-2026-84920" required>
                        <button type="submit" class="btn btn-ipess px-4">Check Status</button>
                    </div>
                </form>

                @if($notFound)
                    <div class="alert alert-warning border-0 shadow-sm">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>No Safeguards record was found matching token <strong>{{ $token }}</strong>. Please verify the code and try again.
                    </div>
                @endif

                @if($ticket)
                    <div class="ipess-card p-4 p-md-5">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                            <div>
                                <div class="small text-muted">Tracking Token</div>
                                <h4 class="fw-bold text-forest mb-0">{{ $ticket->tracking_token }}</h4>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge {{ $ticket->priority_badge_class }} text-uppercase">{{ $ticket->priority }} Priority</span>
                                <span class="badge {{ $ticket->status_badge_class }} text-uppercase">{{ $ticket->status }}</span>
                            </div>
                        </div>

                        <div class="row g-3 small mb-4">
                            <div class="col-md-6"><strong>Category:</strong> {{ $ticket->category }}</div>
                            <div class="col-md-6"><strong>Submitted:</strong> {{ $ticket->created_at->format('M d, Y h:i A') }}</div>
                            <div class="col-md-6"><strong>Reporting Mode:</strong> {{ $ticket->is_anonymous ? 'Anonymous' : 'Identified' }}</div>
                            <div class="col-md-6"><strong>Location:</strong> {{ $ticket->location ?? 'Not specified' }}</div>
                        </div>

                        <h6 class="fw-bold">Subject</h6>
                        <p class="text-dark">{{ $ticket->subject }}</p>

                        <h6 class="fw-bold">Committee Resolution &amp; Progress Notes</h6>
                        <div class="p-3 rounded bg-light border small">
                            @if($ticket->resolution_notes)
                                {{ $ticket->resolution_notes }}
                            @else
                                <span class="text-muted">Your case is queued with the IPESS Safeguards &amp; Grievance Committee for review.</span>
                            @endif
                        </div>

                        @if($ticket->resolved_at)
                            <div class="small text-success fw-semibold mt-3">
                                <i class="bi bi-check-circle-fill me-1"></i>Marked Resolved on {{ $ticket->resolved_at->format('F d, Y h:i A') }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
