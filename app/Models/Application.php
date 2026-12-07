<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'under_review' => 'Under Review',
        'queried' => 'Queried',
        'recommended' => 'Recommended',
        'admitted' => 'Admitted',
        'rejected' => 'Rejected',
    ];

    public const SECTORS = [
        'Federal Civil Service',
        'State Civil Service',
        'Private Sector',
        'NGO / Civil Society',
        'Academia',
        'Fresh Graduate',
    ];

    protected $fillable = [
        'application_number',
        'user_id',
        'academic_track_id',
        'unit_id',
        'surname',
        'first_name',
        'other_names',
        'gender',
        'date_of_birth',
        'nationality',
        'state_of_origin',
        'lga',
        'sector_background',
        'organization_name',
        'current_rank',
        'highest_qualification',
        'institution_attended',
        'graduation_year',
        'cgpa_or_grade',
        'nysc_status',
        'status',
        'admin_remark',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function academicTrack(): BelongsTo
    {
        return $this->belongsTo(AcademicTrack::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(InvoicePayment::class)->latestOfMany();
    }

    public function enrollment(): HasOne
    {
        return $this->hasOne(Enrollment::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->surname . ', ' . $this->first_name . ' ' . ($this->other_names ?? ''));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'bg-secondary',
            'submitted' => 'bg-info text-dark',
            'under_review' => 'bg-primary',
            'queried' => 'bg-warning text-dark',
            'recommended' => 'bg-indigo text-white',
            'admitted' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
