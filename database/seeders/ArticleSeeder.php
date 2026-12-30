<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('is_admin', true)->firstOrFail();

        $articles = [
            // 下書き
            [
                'title' => '下書きの記事',
                'is_published' => false,
                'published_at' => null,
            ],

            // 公開予約
            [
                'title' => '公開予約の記事',
                'is_published' => true,
                'published_at' => now()->addDays(3),
            ],

            // 公開中
            [
                'title' => '公開中の記事',
                'is_published' => true,
                'published_at' => now()->subDays(1),
            ],

            // 非公開
            [
                'title' => '非公開の記事',
                'is_published' => false,
                'published_at' => now()->subDays(3),
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'title' => $article['title'],
                ],
                [
                    'content' => "## はじめに\n\nこれはテスト記事です。",
                    'is_published' => $article['is_published'],
                    'published_at' => $article['published_at'],
                ]
            );
        }
    }
}
