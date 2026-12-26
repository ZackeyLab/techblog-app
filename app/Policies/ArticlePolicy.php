<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Article;

/**
 * ArticlePolicy
 *
 * 主に登録・更新・削除の３つの操作に対する権限を管理
 */
class ArticlePolicy
{
    // 登録
    public function store(User $user): bool
    {
        return true;
    }

    // 更新
    public function update(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && !$article->isPublished();
    }

    // 削除
    public function delete(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && !$article->isPublished();
    }

    // 即公開化
    public function publish(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && !$article->isPublished();
    }

    // 非公開化
    public function unpublish(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && $article->isPublished();
    }

    // 予約登録・予約変更
    public function schedule(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && !$article->isPublished();
    }

    // 予約取消
    public function cancelSchedule(User $user, Article $article): bool
    {
        return $user->id === $article->user_id && $article->isScheduled();
    }
}
