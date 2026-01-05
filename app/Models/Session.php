<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Session extends Model
{
    use HasUuids;

    protected $table = 'sessions';
    protected $fillable = [
        'guid',
        'user_id',
        'status'
    ];

    public function uniqueIds(): array
    {
        return ['guid',];
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
