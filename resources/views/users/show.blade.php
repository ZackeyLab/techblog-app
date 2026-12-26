<x-layouts.app title="ユーザー詳細">

{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <x-ui.title title="ユーザー詳細" icon="user-round" size="lg">
        @can('viewAny', App\Models\User::class)
        <x-ui.button href="{{ route('users.index') }}" variant="secondary">
            ユーザー一覧
        </x-ui.button>
        @endcan
    </x-ui.title>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 更新操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="ユーザー情報" size="md" icon="info" />

        @can('update', $user)
            <form action="{{ route('users.update', $user) }}" 
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('更新してもよろしいですか？')"
            >
                @csrf
                @method('PUT')
                <x-form.input
                    name="name"
                    label="名前"
                    :value="$user->name"
                />
                <x-form.input
                    name="email"
                    label="メールアドレス"
                    :value="$user->email"
                />
                <x-form.input
                    name="password"
                    label="新しいパスワード"
                    type="password"
                    autocomplete="new-password"
                    placeholder="変更する場合のみ入力"
                />
                <x-form.input
                    name="password_confirmation"
                    label="パスワード確認"
                    type="password"
                    autocomplete="new-password"
                />
                <x-form.button variant="primary">更新する</x-form.button>
            </form>
        @else
            <x-ui.content title="名前">
                {{ $user->name }}
            </x-ui.content>
            <x-ui.content title="メールアドレス">
                {{ $user->email }}
            </x-ui.content>
        @endcan

        <x-ui.divider />
        {{-- 基本情報 --}}
        <div class="grid grid-cols-1 @wide:grid-cols-2 gap-2">
            <x-ui.content title="作成日時">
                {{ $user->created_at->format('Y/m/d H:i') }}
            </x-ui.content>
            <x-ui.content title="更新日時">
                {{ $user->updated_at->format('Y/m/d H:i') }}
            </x-ui.content>
        </div>

    </x-ui.frame>

    <!-- ログアウト -->
    @if (auth()->id() === $user->id)
        <x-ui.frame mobile>
            <x-ui.title title="ログアウト" size="md" icon="log-out"/>
            <form action="{{ route('logout') }}" method="POST" class="flex flex-col gap-2">
                @csrf
                <x-form.button variant="secondary">ログアウト</x-form.button>
            </form>
        </x-ui.frame>
    @endif


    <!-- 削除操作 -->
    @can('delete', $user)
        <x-ui.frame mobile>
            <x-ui.title title="ユーザーの削除" size="md" icon="trash"/>
            <form action="{{ route('users.destroy', $user) }}"
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('削除してもよろしいですか？')"
            >
                @csrf
                @method('DELETE')
                <x-form.button variant="danger">削除する</x-form.button>
            </form>
            <p class="text-sm text-primary-soft">削除すると元に戻せません。</p>
        </x-ui.frame>
    @endcan

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile>
    ここに記事を作った数などの統計が来る予定です
</x-ui.frame>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
