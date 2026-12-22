<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Media extends Model
{
    use HasUlids;

    protected $fillable = [
        'url',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
