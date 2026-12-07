<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostBulletin extends Model
{
    protected $table = 'posts_bulletins';

    public const TYPES = [
        'news' => 'News',
        'event' => 'Event',
        'bulletin' => 'Quarterly Bulletin',
        'announcement' => 'Announcement',
    ];

    protected $fillable = [
        'type',
        'title',
        'slug',
        'summary',
        'body',
        'cover_image_path',
        'attachment_pdf_path',
        'event_date',
        'expires_at',
        'is_featured',
        'status',
        'author_id',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'expires_at' => 'date',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublishedActive($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now()->toDateString());
            });
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }
}
