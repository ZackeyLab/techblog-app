<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\IndexRequest;
use App\Http\Requests\Category\StoreRequest;
use App\Http\Requests\Category\UpdateRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $validated = $request->validated();

        $categories = Category::query()->with('articles')
            ->filter($validated)
            ->sort($validated['sort_by'] ?? null, $validated['sort_order'] ?? null)
            ->paginate(20)->withQueryString();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $category->loadCount('articles');

        return view('categories.show', compact('category'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $category = Category::create($validated);

        return redirect()->route('categories.show', $category)
            ->with('success', 'カテゴリを追加しました。');
    }

    public function update(UpdateRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();

        $category->update($validated);

        return redirect()->route('categories.show', $category)
            ->with('success', 'カテゴリ情報を更新しました。');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()
                ->with('error', '使用中のカテゴリは削除できません。');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリを削除しました。');
    }
}
