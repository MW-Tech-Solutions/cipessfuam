<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoicePayment extends Model
{
    protected $table = 'invoices_payments';

    public const WAIVER_TYPES = [
        'none' => 'No Waiver (Standard Fee)',
        'world_bank_full_grant' => 'World Bank SPESSE Full Grant',
        'jostum_staff_waiver' => 'JOSTUM Staff Tuition Waiver (50%)',
    ];

    protected $fillable = [
        'reference_code',
        'application_id',
        'user_id',
        'amount',
        'waiver_type',
        'net_payable',
        'remita_rrr',
        'payment_proof_path',
        'status',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'net_payable' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getWaiverLabelAttribute(): string
    {
        return self::WAIVER_TYPES[$this->waiver_type] ?? $this->waiver_type;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'verified', 'waived' => 'bg-success',
            'pending_verification' => 'bg-warning text-dark',
            default => 'bg-danger',
        };
    }
}
