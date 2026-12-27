<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;
use App\Models\Media;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Article\IndexRequest;
use App\Http\Requests\Article\ScheduleRequest;
use App\Http\Requests\Article\StoreRequest;
use App\Http\Requests\Article\UpdateRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;
use App\Models\User;

class ArticleController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $validated = $request->validated();

        $articles = Article::query()->with('user', 'category', 'tags')
            ->filter($validated)
            ->sort($validated['sort_by'] ?? null, $validated['sort_order'] ?? null)
            ->paginate(10)->withQueryString();

        $categories = Category::all();
        $tags = Tag::all();
        $users = User::all();
        
        return view('articles.index', compact('articles', 'categories', 'tags', 'users'));
    }

    public function show(Article $article): View
    {
        $categories = Category::all();
        $tags = Tag::all();
        $users = User::all();
        $mediaItems = Media::latest()->get();
        return view('articles.show', compact('article', 'categories', 'tags', 'users', 'mediaItems'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        Gate::authorize('store', Article::class);

        $validated = $request->validated();

        $article = Article::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'content' => "# はじめに\n\n本文を入力してください。",
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', '記事を作成しました。');
    }

    public function update(UpdateRequest $request, Article $article): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $article);

        $validated = $request->validated();

        DB::transaction(function () use ($article, $validated) {
            if (array_key_exists('tag_ids', $validated)) {
                $article->tags()->sync($validated['tag_ids']);
                unset($validated['tag_ids']);
            }

            $article->update($validated);
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('articles.show', $article)
            ->with('success', '記事を更新しました。');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        DB::transaction(function () use ($article) {
            $article->tags()->detach();
            $article->delete();
        });

        return redirect()->route('articles.index')
            ->with('success', '記事を削除しました。');
    }

    // --------------------------------

    // 即時公開
    public function publish(Article $article): RedirectResponse
    {
        Gate::authorize('publish', $article);

        $article->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', '記事を公開しました。');
    }

    // 非公開化
    public function unpublish(Article $article): RedirectResponse
    {
        Gate::authorize('unpublish', $article);

        $article->update([
            'is_published' => false,
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', '記事を非公開にしました。');
    }

    // 公開予約・予約変更
    public function schedule(ScheduleRequest $request, Article $article): RedirectResponse
    {
        Gate::authorize('schedule', $article);

        $publishedAt = Carbon::createFromFormat(
            '!Y-m-d\TH:i',
            $request->validated('published_at'),
            'Asia/Tokyo'
        )->setTimezone(config('app.timezone'));

        if ($publishedAt->lte(now())) {
            throw ValidationException::withMessages([
                'published_at' => '未来の日時を指定してください。',
            ]);
        }

        $article->update([
            'is_published' => true,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', '公開を予約しました。');
    }

    // 予約取消
    public function cancelSchedule(Article $article): RedirectResponse
    {
        Gate::authorize('cancelSchedule', $article);

        $article->update([
            'is_published' => false,
            'published_at' => null,
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', '公開予約を取り消しました。');
    }




}
