<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Media extends Model
{
    use HasUlids;

    protected $table = 'media';

    protected $fillable = [
        'name',
        'path',
    ];

    // ================================================================
    // リレーション
    // ================================================================

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    // ================================================================
    // アクセサ
    // ================================================================
    
    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    // ================================================================
    // スコープ
    // ================================================================

    // フィルタ
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        // 名前検索
        if (filled($filters['search'] ?? null)) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        // 使用状況
        if (filled($filters['usage'] ?? null)) {
            if ($filters['usage'] === 'is_used') {
                $query->has('articles');
            } elseif ($filters['usage'] === 'not_used') {
                $query->doesntHave('articles');
            }
        }

        return $query;
    }

    // ソート
    public function scopeSort(Builder $query, ?string $sortBy = null, ?string $sortOrder = null): Builder
    {
        $sortBy = in_array($sortBy, [
            'name',
            'created_at',
            'updated_at',
            'articles_count',
        ], true) ? $sortBy : 'created_at';

        $sortOrder = $sortOrder === 'asc' ? 'asc' : 'desc';

        // 使用数順の場合のみ集計
        if ($sortBy === 'articles_count') {
            $query->withCount('articles');
        }

        return $query->orderBy($sortBy, $sortOrder)->orderBy('id', $sortOrder);
    }


}
