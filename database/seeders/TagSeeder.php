<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        // デフォルトのタグを作成(ファクトリを使用しない)
        Tag::firstOrCreate([
            'name' => 'タグ１'
        ]);
        Tag::firstOrCreate([
            'name' => 'タグ２'
        ]);
        Tag::firstOrCreate([
            'name' => 'タグ３'
        ]);
    }
}
