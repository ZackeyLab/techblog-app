<header class="sticky top-0 z-1000 bg-surface text-primary border-b border-border p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-2">

        {{-- ロゴ --}}
        <a href="{{ url('/') }}" class="flex gap-2 items-center justify-center">
            <img
                src="{{ asset('images/icon.png') }}?v=2"
                alt="{{ config('app.name') }}"
                class="size-8 object-contain"
            >
            <p class="text-xl font-bold">
                {{ config('app.name') }}
            </p>
        </a>

        
        <div class="flex items-center gap-2">

            {{-- ナビゲーション --}}
            <x-layouts.nav class="hidden mobile:flex" />

            {{-- ユーザー情報 --}}
            @auth
                <x-ui.button href="{{ route('users.show', auth()->user()) }}" variant="surface">
                    <div class="flex items-center gap-1">
                        <x-lucide-circle-user-round class="size-4" />
                        <p>{{ auth()->user()->name }}</p>
                    </div>
                </x-ui.button>
            @else
                <x-ui.button variant="primary" :href="route('login')" aria-label="ログイン">
                    <x-lucide-log-in class="size-6" />
                </x-ui.button>
            @endauth
        </div>

    </div>
</header>
