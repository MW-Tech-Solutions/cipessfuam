<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    public const DOCUMENT_TYPES = [
        'Passport Photo',
        'Academic Certificate',
        'Academic Transcript',
        'NYSC Certificate',
        'Employment Letter',
        'ID Card',
    ];

    protected $fillable = [
        'application_id',
        'document_type',
        'file_path',
        'original_filename',
        'verification_status',
        'rejection_reason',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->verification_status) {
            'verified' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }
}
