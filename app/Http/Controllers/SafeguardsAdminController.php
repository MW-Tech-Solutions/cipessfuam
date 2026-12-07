<?php

namespace App\Http\Controllers;

use App\Models\SafeguardTicket;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SafeguardsAdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $category = $request->query('category');
        $priority = $request->query('priority');
        $status = $request->query('status');

        $tickets = SafeguardTicket::with('assignee')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($priority, fn ($q) => $q->where('priority', $priority))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'total' => SafeguardTicket::count(),
            'open' => SafeguardTicket::where('status', 'open')->count(),
            'investigating' => SafeguardTicket::where('status', 'investigating')->count(),
            'escalated' => SafeguardTicket::where('status', 'escalated')->count(),
            'resolved' => SafeguardTicket::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $officers = User::whereIn('role', ['safeguards', 'management', 'super_admin'])->orderBy('name')->get();

        return view('portal.safeguards.dashboard', compact('tickets', 'counts', 'officers', 'category', 'priority', 'status'));
    }

    public function update(Request $request, SafeguardTicket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(SafeguardTicket::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(SafeguardTicket::PRIORITIES))],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'resolution_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $old = $ticket->only(['status', 'priority', 'assigned_to']);

        $ticket->update([
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'assigned_to' => $validated['assigned_to'] ?? auth()->id(),
            'resolution_notes' => $validated['resolution_notes'] ?? $ticket->resolution_notes,
            'resolved_at' => in_array($validated['status'], ['resolved', 'closed'], true) ? now() : null,
        ]);

        AuditLogger::log('safeguards.ticket_updated', $ticket, $old, $ticket->only(['status', 'priority', 'assigned_to']));

        return back()->with('success', "Safeguard ticket {$ticket->tracking_token} updated.");
    }
}
