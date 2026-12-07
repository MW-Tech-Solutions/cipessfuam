<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = [
        'code',
        'name',
        'slug',
        'icon_class',
        'tagline',
        'overview',
        'objectives',
        'prospectus_pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'objectives' => 'array',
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

    public function coordinators(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'unit_coordinator');
    }
}
