<?php

namespace App\Http\Controllers;

use App\Models\InvoicePayment;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BursaryController extends Controller
{
    public function dashboard(Request $request): View
    {
        $status = $request->query('status');
        $waiver = $request->query('waiver');

        $invoices = InvoicePayment::with(['user', 'application.academicTrack', 'application.unit', 'verifier'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($waiver, fn ($q) => $q->where('waiver_type', $waiver))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_billed' => (float) InvoicePayment::sum('amount'),
            'total_net_payable' => (float) InvoicePayment::sum('net_payable'),
            'total_verified' => (float) InvoicePayment::where('status', 'verified')->sum('net_payable'),
            'pending_verification' => InvoicePayment::where('status', 'pending_verification')->count(),
            'waived_count' => InvoicePayment::where('status', 'waived')->count(),
        ];

        return view('portal.bursary.dashboard', compact('invoices', 'summary', 'status', 'waiver'));
    }

    public function verify(Request $request, InvoicePayment $invoice): RedirectResponse
    {
        $this->authorize('verify', $invoice);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['unpaid', 'pending_verification', 'verified', 'waived'])],
            'waiver_type' => ['required', Rule::in(['none', 'world_bank_full_grant', 'jostum_staff_waiver'])],
            'remita_rrr' => ['nullable', 'string', 'max:64'],
        ]);

        $amount = (float) $invoice->amount;
        $netPayable = match ($validated['waiver_type']) {
            'world_bank_full_grant' => 0.00,
            'jostum_staff_waiver' => round($amount * 0.50, 2),
            default => $amount,
        };

        $finalStatus = $validated['waiver_type'] === 'world_bank_full_grant'
            ? 'waived'
            : $validated['status'];

        $old = $invoice->only(['status', 'waiver_type', 'net_payable', 'remita_rrr']);

        $invoice->update([
            'waiver_type' => $validated['waiver_type'],
            'net_payable' => $netPayable,
            'remita_rrr' => $validated['remita_rrr'] ?: $invoice->remita_rrr,
            'status' => $finalStatus,
            'verified_by' => in_array($finalStatus, ['verified', 'waived'], true) ? auth()->id() : null,
            'verified_at' => in_array($finalStatus, ['verified', 'waived'], true) ? now() : null,
        ]);

        AuditLogger::log('bursary.invoice_updated', $invoice, $old, $invoice->only(['status', 'waiver_type', 'net_payable', 'remita_rrr']));

        return back()->with('success', "Invoice {$invoice->reference_code} updated ({$finalStatus}).");
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'ipess-bursary-reconciliation-' . now()->format('Ymd-His') . '.csv';
        $invoices = InvoicePayment::with(['user', 'application.academicTrack', 'application.unit', 'verifier'])
            ->orderByDesc('id')
            ->get();

        AuditLogger::log('bursary.reconciliation_exported', null, null, ['count' => $invoices->count()]);

        return response()->streamDownload(function () use ($invoices) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Reference Code',
                'Application No',
                'Applicant / Student',
                'Track',
                'Unit',
                'Gross Amount (NGN)',
                'Waiver Type',
                'Net Payable (NGN)',
                'Remita RRR',
                'Status',
                'Verified By',
                'Verified At',
            ]);

            foreach ($invoices as $inv) {
                fputcsv($out, [
                    $inv->reference_code,
                    $inv->application?->application_number,
                    $inv->user?->name,
                    $inv->application?->academicTrack?->track_code,
                    $inv->application?->unit?->name,
                    $inv->amount,
                    $inv->waiver_label,
                    $inv->net_payable,
                    $inv->remita_rrr ?? 'N/A',
                    strtoupper($inv->status),
                    $inv->verifier?->name ?? 'Pending',
                    $inv->verified_at?->toDateTimeString() ?? '',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
