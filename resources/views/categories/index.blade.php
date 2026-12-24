@php
    $usageOptions = [
        'is_used' => '使用中',
        'not_used' => '未使用',
        '' => 'すべて',
    ];
    $sortOptions = [
        'created_at' => '追加順',
        'updated_at' => '更新順',
        'articles_count' => '使用数順',
    ];
@endphp



<x-layouts.app title="カテゴリ一覧">

<!-- トップ -->
<x-slot:top>
    <x-ui.title title="カテゴリ一覧" icon="folder" size="lg" />
</x-slot>



<!-- サイドバー -->
<x-slot:side>
    <!-- 操作 -->
    <x-ui.frame>
        <x-ui.title title="新規追加" size="sm" />
        <form action="{{ route('categories.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <x-form.input name="name" label="カテゴリ名" />
            <x-form.button variant="primary">追加</x-form.button>
        </form>
    </x-ui.frame>

    <!-- フィルタ -->
    <x-ui.frame>
        <x-ui.title title="フィルタ" size="sm" />
        <form action="{{ route('categories.index') }}" method="GET" class="flex flex-col gap-4">

            <x-form.input name="search" label="名前を検索" class="col-span-full" />
            <x-form.button variant="primary">検索</x-form.button>


            <x-form.select
                name="usage"
                label="使用状況"
                :options="$usageOptions"
                instant="true"
            />
            <x-ui.button type="link" href="{{ route('categories.index') }}" variant="secondary">
                リセット
            </x-ui.button>

        </form>
    </x-ui.frame>

    <!-- ソート -->
    <x-ui.frame>
        <x-ui.title title="ソート" size="sm" />
        <x-form.sort
            :action="route('categories.index')"
            :options="$sortOptions"
            :preserve="['search', 'usage']"
        />
    </x-ui.frame>

</x-slot>



<!-- メイン-->
<x-ui.frame variant="secondary" type="fill">
    <x-ui.content title="ページネーション" class="font-bold">
        全 {{ $categories->total() }} 件
    </x-ui.content>
</x-ui.frame>

<div class="grid sm:gap-2 grid-cols-1 @wide:grid-cols-2">
    @forelse ($categories as $category)
        <x-ui.frame>
            <x-ui.title title="{{ $category->name }}" size="sm" >
                <a href="{{ route('categories.show', $category) }}">
                    <x-lucide-arrow-right class="size-6" />
                </a>
            </x-ui.title>
        </x-ui.frame>
    @empty
        <x-ui.content title="カテゴリが存在しません。"/>
    @endforelse
</div>




</x-layouts.app>
