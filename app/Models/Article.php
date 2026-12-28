<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * 技術記事（Article）
 *
 * 記事に関する情報を管理
 */
class Article extends Model
{
    use HasUlids;

    protected $fillable = [
        'user_id',
        'category_id',
        'media_id',
        'title',
        'content',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    // ================================================================
    // リレーション
    // ================================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // ================================================================
    // アクセサ
    // ================================================================

    /**
     * 公開済みかどうかを判定
     */
    public function isPublished(): bool
    {
        return $this->is_published && $this->published_at?->lte(now());
    }

    /**
     * 公開予定かどうかを判定
     */
    public function isScheduled(): bool
    {
        return $this->is_published && $this->published_at?->gt(now());
    }

    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->isPublished() => 'published',
                $this->isScheduled() => 'scheduled',
                $this->published_at !== null => 'private',
                default => 'draft',
            }
        );
    }

    // 公開までの残り時間
    public function timeUntilPublished(): ?string
    {
        if (!$this->isScheduled()) {
            return null;
        }

        return $this->published_at->copy()->locale('ja')->diffForHumans(
            now(),
            CarbonInterface::DIFF_ABSOLUTE,
            false,
            2
        );
    }

    // ================================================================
    // スコープ
    // ================================================================

    // フィルタ
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        // タイトル検索
        if (filled($filters['search'] ?? null)) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        // カテゴリ
        if (filled($filters['category'] ?? null)) {
            $query->where('category_id', $filters['category']);
        }

        // タグ
        if (filled($filters['tag'] ?? null)) {
            $query->whereHas('tags', function (Builder $query) use ($filters) {
                $query->where('tags.id', $filters['tag']);
            });
        }

        // 作成者
        if (filled($filters['user'] ?? null)) {
            $query->where('user_id', $filters['user']);
        }

        // 公開状態
        $now = now();
        match ($filters['status'] ?? null) {
            'draft' => $query->where('is_published', false)->whereNull('published_at'),
            'scheduled' => $query->where('is_published', true)->where('published_at', '>', $now),
            'published' => $query->where('is_published', true)->where('published_at', '<=', $now),
            'private' => $query->where('is_published', false)->where('published_at', '<=', $now),
            default => $query,
        };

        return $query;
    }

    // ソート
    public function scopeSort(Builder $query, ?string $sortBy = null, ?string $sortOrder = null): Builder
    {
        $sortBy = in_array($sortBy, [
            'title',
            'created_at',
            'updated_at',
            'published_at',
        ], true) ? $sortBy : 'created_at';

        $sortOrder = $sortOrder === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sortBy, $sortOrder)->orderBy('id', $sortOrder);
    }

    // 公開済みの記事のみ取得（API用）
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('published_at', '<=', now());
    }
}
