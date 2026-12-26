<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::query()->with('user', 'category', 'tags');

        // 検索
        if ($request->filled('search')) {
            $articles->where(
                'title', 'like', '%' . $request->input('search') . '%'
            );
        }
        // カテゴリでのフィルタ
        if ($request->filled('category')) {
            $articles->where('category_id', $request->input('category'));
        }
        // タグでのフィルタ
        if ($request->filled('tag')) {
            $articles->whereHas('tags', function ($query) use ($request) {
                $query->where('id', $request->input('tag'));
            });
        }

        $articles = $articles->paginate(10);



        $categories = Category::all();
        $tags = Tag::all();
        return view('articles.index', compact('articles', 'categories', 'tags'));
    }

    public function show(Article $article): View
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('articles.show', compact('article', 'categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
        ]);

        $article = Article::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => "# はじめに\n\n本文を入力してください。",
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', '記事を作成しました。');
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'content' => 'required|string',
        ]);

        $article->update($validated);

        return redirect()->route('articles.show', $article)
            ->with('success', '記事を更新しました。');
    }
}
