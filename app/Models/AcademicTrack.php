<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicTrack extends Model
{
    public const FUNDING_LABELS = [
        'world_bank_sponsored' => 'World Bank SPESSE Sponsored',
        'subsidized' => 'SPESSE Subsidized Tuition',
        'self_sponsored' => 'Self / Organization Sponsored',
    ];

    protected $fillable = [
        'track_code',
        'title',
        'slug',
        'category',
        'duration',
        'delivery_mode',
        'target_audience',
        'entry_requirements',
        'fee_amount',
        'funding_type',
        'admission_status',
        'application_deadline',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fee_amount' => 'decimal:2',
            'application_deadline' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getFundingLabelAttribute(): string
    {
        return self::FUNDING_LABELS[$this->funding_type] ?? $this->funding_type;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->admission_status) {
            'open' => 'bg-success',
            'upcoming' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }
}
