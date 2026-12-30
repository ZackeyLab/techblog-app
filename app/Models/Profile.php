<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $connection = 'users';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    // ================================================================
    // リレーション
    // ================================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ================================================================
    // アクセサ
    // ================================================================

    public function url(): ?string
    {
        return $this->avatar
            ? route('profile.file', $this)
            : null;
    }
}