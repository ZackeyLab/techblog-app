<footer class="sticky bottom-0 z-1000 bg-primary-soft text-primary border-t border-border p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between">

        {{-- ロゴ --}}
        <img
            src="{{ asset('images/logo.png') }}"
            alt="{{ config('app.name') }}"
            class="w-auto h-10 object-contain"
        >

        {{-- ナビゲーションリンク --}}
        <nav class="flex gap-8 items-center">

            <a href="{{ route('home') }}" class="flex flex-col items-center">
                <x-lucide-home class="size-8" />
                <p class="text-xs font-bold">ホーム</p>
            </a>

        </nav>

    </div>
</footer>
