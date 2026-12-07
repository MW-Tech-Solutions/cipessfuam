<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadershipProfile extends Model
{
    public const CATEGORIES = [
        'principal_officer' => 'Principal Officer',
        'centre_leadership' => 'Centre Leadership',
        'deputy_leader' => 'Deputy Centre Leader',
        'management_committee' => 'Management Committee',
    ];

    protected $fillable = [
        'full_name',
        'titles_credentials',
        'designation',
        'category',
        'unit_name',
        'bio',
        'photo_path',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('display_order');
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
