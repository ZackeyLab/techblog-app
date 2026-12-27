<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tag\IndexRequest;
use App\Http\Requests\Tag\StoreRequest;
use App\Http\Requests\Tag\UpdateRequest;
use App\Models\Tag;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TagController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $validated = $request->validated();

        $tags = Tag::query()->with('articles')
            ->filter($validated)
            ->sort($validated['sort_by'] ?? null, $validated['sort_order'] ?? null)
            ->paginate(20)->withQueryString();

        return view('tags.index', compact('tags'));
    }

    public function show(Tag $tag): View
    {
        $tag->loadCount('articles');

        return view('tags.show', compact('tag'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Tag::create($validated);

        return redirect()->route('tags.index')
            ->with('success', 'タグを作成しました。');
    }

    public function update(UpdateRequest $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validated();

        $tag->update($validated);

        return redirect()->route('tags.index')
            ->with('success', 'タグを更新しました。');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        if ($tag->articles()->exists()) {
            return back()
                ->with('error', '使用中のタグは削除できません。');
        }

        $tag->delete();

        return redirect()->route('tags.index')
            ->with('success', 'タグを削除しました。');
    }
}
