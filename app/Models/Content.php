<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends Model
{
    use HasUuids;

    protected $table = 'contents';

    protected $fillable = [
        'guid',
        'instagram_pk',
        'instagram_id',
        'instagram_code',
        'instagram_taken_at',
        'instagram_location',
        'instagram_comments_count',
        'instagram_likes_count',
        'instagram_views_count',
        'instagram_caption',
        'type',
        'media',
        'thumbnail_img_path',
        'creator_id',
        'status',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Creator::class);
    }

    protected function casts(): array
    {
        return [
            'media' => 'json'
        ];
    }

    public function uniqueIds(): array
    {
        return ['guid'];
    }
}
