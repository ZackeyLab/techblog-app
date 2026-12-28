<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Article\IndexRequest;
use App\Http\Resources\V1\ArticleResource;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index(IndexRequest $request)
    {
        $validated = $request->validated();

        $articles = Article::published()
            ->with(['user', 'category', 'tags', 'media'])
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($validated['category'] ?? null, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->when($validated['tag'] ?? null, function ($query, $tag) {
                $query->whereHas('tags', function ($query) use ($tag) {
                    $query->where('tags.id', $tag);
                });
            })
            ->orderByDesc($validated['sort'] ?? 'published_at')
            ->orderByDesc('id')
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        return ArticleResource::collection($articles);
    }

    public function show(string $article)
    {
        $article = Article::published()
            ->with(['user', 'category', 'tags', 'media'])
            ->findOrFail($article);

        return new ArticleResource($article);
    }
}