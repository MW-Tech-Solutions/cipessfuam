@extends('layouts.portal')

@section('title', 'Bursary & Finance Desk')
@section('page_title', 'Bursary & Finance Desk')
@section('page_subtitle', 'Verify Remita RRR receipts, apply World Bank Grants or JOSTUM Staff Waivers, and export reconciliation CSVs')

@section('content')
<!-- Financial KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Total Gross Billed</div>
            <div class="h5 fw-bold text-dark mb-0">NGN {{ number_format($summary['total_billed'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Verified Collections</div>
            <div class="h5 fw-bold text-success mb-0">NGN {{ number_format($summary['total_verified'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Pending Verification</div>
            <div class="h5 fw-bold text-warning mb-0">{{ $summary['pending_verification'] }} Invoice(s)</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="ipess-card p-3">
            <div class="small text-muted">Grant / Staff Waivers</div>
            <div class="h5 fw-bold text-forest mb-0">{{ $summary['waived_count'] }} Waived</div>
        </div>
    </div>
</div>

<!-- Filters & Export -->
<div class="ipess-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <form method="GET" action="{{ route('bursary.dashboard') }}" class="d-flex flex-wrap gap-2">
        <select name="status" class="form-select form-select-sm" style="width: 180px;">
            <option value="">All Payment Statuses</option>
            @foreach(['unpaid', 'pending_verification', 'verified', 'waived'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
            @endforeach
        </select>
        <select name="waiver" class="form-select form-select-sm" style="width: 220px;">
            <option value="">All Waiver Types</option>
            @foreach(\App\Models\InvoicePayment::WAIVER_TYPES as $k => $v)
                <option value="{{ $k }}" @selected($waiver === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-ipess btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
    </form>
    <a href="{{ route('bursary.export-csv') }}" class="btn btn-ipess btn-sm">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Financial Reconciliation CSV
    </a>
</div>

<!-- Invoices & Verification Table -->
<div class="ipess-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Reference &amp; Applicant</th>
                    <th>Track / Unit</th>
                    <th>Gross / Net</th>
                    <th>RRR &amp; Proof</th>
                    <th>Bursary Verification &amp; Waiver Control</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $inv->reference_code }}</div>
                            <div>{{ $inv->user?->name }}</div>
                            <span class="badge {{ $inv->status_badge_class }} text-uppercase">{{ str_replace('_', ' ', $inv->status) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-dark">{{ $inv->application?->academicTrack?->track_code }}</span>
                            <div class="text-muted">{{ $inv->application?->unit?->name }}</div>
                        </td>
                        <td>
                            <div>Gross: NGN {{ number_format($inv->amount, 2) }}</div>
                            <div class="fw-bold text-forest">Net: NGN {{ number_format($inv->net_payable, 2) }}</div>
                        </td>
                        <td>
                            <div>RRR: <code>{{ $inv->remita_rrr ?? 'None' }}</code></div>
                            @if($inv->payment_proof_path)
                                <a href="{{ asset('storage/' . $inv->payment_proof_path) }}" target="_blank" class="small text-primary">
                                    <i class="bi bi-paperclip"></i> View Receipt
                                </a>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('bursary.invoices.verify', $inv) }}" class="row g-1 align-items-center">
                                @csrf
                                <div class="col-md-4">
                                    <select name="waiver_type" class="form-select form-select-sm">
                                        @foreach(\App\Models\InvoicePayment::WAIVER_TYPES as $wk => $wl)
                                            <option value="{{ $wk }}" @selected($inv->waiver_type === $wk)>{{ $wl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="remita_rrr" value="{{ $inv->remita_rrr }}" class="form-control form-control-sm" placeholder="Remita RRR">
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-select form-select-sm">
                                        @foreach(['unpaid', 'pending_verification', 'verified', 'waived'] as $st)
                                            <option value="{{ $st }}" @selected($inv->status === $st)>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-ipess btn-sm">Save</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $invoices->links() }}</div>
</div>
@endsection
