<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactMetric extends Model
{
    protected $fillable = [
        'label',
        'metric_value',
        'suffix',
        'icon_class',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'metric_value' => 'integer',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('display_order');
    }
}
