<footer class="sticky bottom-0 z-1000 bg-primary-soft text-primary border-t border-border p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between">

        {{-- ナビゲーションリンク --}}
        <nav class="w-full flex gap-4 items-center justify-between">

            <a href="{{ route('home') }}" class="flex flex-col items-center">
                <x-lucide-home class="size-8" />
                <p class="text-xs font-bold">ホーム</p>
            </a>
            <a href="{{ route('articles.index') }}" class="flex flex-col items-center">
                <x-lucide-file-text class="size-8" />
                <p class="text-xs font-bold">記事</p>
            </a>
            <a href="{{ route('media.index') }}" class="flex flex-col items-center">
                <x-lucide-image class="size-8" />
                <p class="text-xs font-bold">画像</p>
            </a>
            <a href="{{ route('categories.index') }}" class="flex flex-col items-center">
                <x-lucide-folder class="size-8" />
                <p class="text-xs font-bold">カテゴリー</p>
            </a>
            <a href="{{ route('tags.index') }}" class="flex flex-col items-center">
                <x-lucide-tag class="size-8" />
                <p class="text-xs font-bold">タグ</p>
            </a>
            <a href="{{ route('users.index') }}" class="flex flex-col items-center">
                <x-lucide-user class="size-8" />
                <p class="text-xs font-bold">ユーザー</p>
            </a>

        </nav>

    </div>
</footer>
