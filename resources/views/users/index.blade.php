<x-layouts.app title="ユーザー一覧">

{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <x-ui.title title="ユーザー一覧" icon="user-round" size="lg"/>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 登録操作 -->
    @can('store', App\Models\User::class)
        <x-ui.frame mobile>
            <x-ui.title title="ユーザーの作成" size="md" icon="plus" />
            <form action="{{ route('users.store') }}"
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('登録してもよろしいですか？')"
            >
                @csrf
                <x-form.input name="name" label="名前" />
                <x-form.input name="email" label="メールアドレス" />
                <x-form.input name="password" label="パスワード" type="password" />
                <x-form.input name="password_confirmation" label="パスワード確認" type="password" />
                <x-form.button variant="primary">登録する</x-form.button>
            </form>
        </x-ui.frame>
    @endcan

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile variant="secondary" type="fill">

    <x-ui.title title="ページネーション" size="md">
        全 {{ $users->total() }} 件
    </x-ui.title>
    
</x-ui.frame>

<div class="grid grid-cols-1 @wide:grid-cols-2 mobile:gap-2">
    @forelse ($users as $user)
        <x-ui.frame mobile>
            <x-ui.title title="{{ $user->name }}" size="md" >
                <a href="{{ route('users.show', $user) }}">
                    <x-lucide-chevron-right class="size-6" />
                </a>
            </x-ui.title>
            <div>
                <p>{{ $user->email }}</p>
            </div>
        </x-ui.frame>
    @empty
        <div class="w-full p-4">
            <p>ユーザーが存在しません。新しく作成するか、フィルタを調整して下さい。</p>
        </div>
    @endforelse
</div>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
