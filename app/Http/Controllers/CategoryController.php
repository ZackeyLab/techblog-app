<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->withCount('articles');

        // 名前検索
        if ($request->filled('search')) {
            $categories->where(
                'name', 'like', '%' . $request->input('search') . '%'
            );
        }

        // 使用状況
        if ($request->input('usage') === 'is_used') {
            $categories->has('articles');
        } elseif ($request->input('usage') === 'not_used') {
            $categories->doesntHave('articles');
        }

        // ソート
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');

        if (!in_array($sortBy, ['name', 'created_at', 'updated_at', 'articles_count'], true)) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'desc';
        }

        $categories = $categories
            ->orderBy($sortBy, $sortOrder)
            ->paginate(20)
            ->withQueryString();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        return view('categories.show', compact('category'));
    }

    public function store(): RedirectResponse
    {
        $category = Category::create(request()->validate([
            'name' => 'required|string|max:50',
        ]));

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリを追加しました。');
    }

    public function update(Category $category): RedirectResponse
    {
        $category->update(request()->validate([
            'name' => 'required|string|max:50',
        ]));

        return redirect()->route('categories.show', $category)
            ->with('success', 'カテゴリ情報を更新しました。');
    }

    public function destroy(Category $category): RedirectResponse
    {

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリを削除しました。');
    }
}
