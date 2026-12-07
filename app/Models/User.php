<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = [
        'super_admin' => 'Super Administrator',
        'management' => 'Centre Management',
        'admissions' => 'Admissions & Registry',
        'unit_coordinator' => 'Unit Coordinator',
        'bursary' => 'Bursary & Finance',
        'safeguards' => 'Safeguards & Grievance Desk',
        'media_editor' => 'Media & CMS Editor',
        'applicant' => 'Prospective Applicant',
        'student' => 'Enrolled Student / Trainee',
        'public' => 'Public User',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'unit_id',
        'staff_or_matric_no',
        'avatar_path',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeEnrollment(): HasOne
    {
        return $this->hasOne(Enrollment::class)->latestOfMany();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(InvoicePayment::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(PostBulletin::class, 'author_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(SafeguardTicket::class, 'assigned_to');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst(str_replace('_', ' ', $this->role));
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'super_admin' => 'admin.dashboard',
            'management' => 'management.dashboard',
            'admissions' => 'admissions.dashboard',
            'unit_coordinator' => 'coordinator.dashboard',
            'bursary' => 'bursary.dashboard',
            'safeguards' => 'safeguards.admin.dashboard',
            'media_editor' => 'cms.dashboard',
            'student' => 'student.dashboard',
            default => 'applicant.dashboard',
        };
    }
}
