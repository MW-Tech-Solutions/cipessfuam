<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SafeguardTicket extends Model
{
    public const CATEGORIES = [
        'Grievance Redress',
        'Sexual Harassment & Misconduct',
        'Journey Management Advisory',
    ];

    public const PRIORITIES = [
        'standard' => 'Standard',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    public const STATUSES = [
        'open' => 'Open',
        'investigating' => 'Investigating',
        'escalated' => 'Escalated',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'tracking_token',
        'category',
        'is_anonymous',
        'reporter_name',
        'reporter_email',
        'reporter_phone',
        'incident_date',
        'location',
        'subject',
        'description',
        'evidence_path',
        'priority',
        'status',
        'resolution_notes',
        'assigned_to',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'incident_date' => 'date',
            'resolved_at' => 'datetime',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'open' => 'bg-info text-dark',
            'investigating' => 'bg-primary',
            'escalated' => 'bg-danger',
            'resolved' => 'bg-success',
            'closed' => 'bg-secondary',
            default => 'bg-secondary',
        };
    }

    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'urgent' => 'bg-danger',
            'high' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }
}
