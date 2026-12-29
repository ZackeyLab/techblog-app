<?php

namespace App\Http\Controllers;

use App\Http\Requests\Media\IndexRequest;
use App\Http\Requests\Media\StoreRequest;
use App\Http\Requests\Media\UpdateRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\Media;

class MediaController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $validated = $request->validated();

        $media = Media::query()->with('articles')
            ->filter($validated)
            ->sort($validated['sort_by'] ?? null, $validated['sort_order'] ?? null)
            ->paginate(20)->withQueryString();

        return view('media.index', compact('media'));
    }

    public function show(Media $media): View
    {
        $media->loadCount('articles');
        
        return view('media.show', compact('media'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $path = $request->file('image')->store('media');

        if ($path === false) {
            return back()->with('error', '画像の保存に失敗しました。');
        }

        try {
            $media = Media::create([
                'name' => $request->validated('name'),
                'path' => $path,
            ]);
        } catch (\Throwable $e) {
            Storage::delete($path);
            throw $e;
        }

        return redirect()->route('media.show', $media)
            ->with('success', '画像を追加しました。');
    }

    public function update(UpdateRequest $request, Media $media): RedirectResponse
    {
        $validated = $request->validated();

        $data = ['name' => $validated['name'],];

        $oldPath = $media->path;
        $newPath = null;

        // 新しい画像を保存
        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('media');
            if ($newPath === false) {
                return back()->with('error', '画像の保存に失敗しました。');
            }
            $data['path'] = $newPath;
        }

        // DB更新
        try {
            $media->update($data);
        } catch (\Throwable $e) {
            if ($newPath !== null) {
                Storage::delete($newPath);
            }
            throw $e;
        }

        // 差し替え成功後に古い画像を削除
        if ($newPath !== null) {
            if (!Storage::delete($oldPath)) {
                return redirect()->route('media.show', $media)
                    ->with('error', '更新しましたが、旧画像の削除に失敗しました。');
            }
        }

        return redirect()->route('media.show', $media)
            ->with('success', '画像情報を更新しました。');
    }

    public function destroy(Media $media): RedirectResponse
    {
        if ($media->articles()->exists()) {
            return back()
                ->with('error', '使用中の画像は削除できません。');
        }

        $path = $media->path;
        $media->delete();
        if (!Storage::delete($path)) {
            return redirect()->route('media.index')
                ->with('error', '画像ファイルの削除に失敗しました。');
        }

        return redirect()->route('media.index')
            ->with('success', '画像を削除しました。');
    }

    public function file(Media $media)
    {
        abort_unless(Storage::exists($media->path), 404);

        return Storage::response($media->path);
    }
}
