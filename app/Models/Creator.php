<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Creator extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'creators';
    protected $fillable = [
        'instagram_user_pk',
        'instagram_username',
        'instagram_full_name',
        'instagram_is_verified',
        'instagram_follower_count',
        'instagram_is_private',
        'instagram_biography',
        'instagram_media_count',
        'instagram_external_url',
        'instagram_contact_email',
        'instagram_contact_phone_number',
    ];

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'followings', 'creator_id', 'user_id');
    }

    public function uniqueIds(): array
    {
        return ['guid'];
    }
}
