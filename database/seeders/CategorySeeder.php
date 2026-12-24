<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // デフォルトのカテゴリを作成(ファクトリを使用しない)
        Category::firstOrCreate([
            'name' => 'カテゴリ１'
        ]);
        Category::firstOrCreate([
            'name' => 'カテゴリ２'
        ]);
        Category::firstOrCreate([
            'name' => 'カテゴリ３'
        ]);
    }
}
