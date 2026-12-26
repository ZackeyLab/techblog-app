@php
    $categoryOptions = $categories
        ->pluck('name', 'id')->prepend('すべて', '');
    $tagOptions = $tags->pluck('name', 'id')->prepend('すべて', '');
    $sortOptions = [
        'created_at' => '追加順',
        'updated_at' => '更新順',
    ];


@endphp

<x-layouts.app title="記事一覧">

<!-- トップ -->
<x-slot:top>
    <x-ui.title title="ブログ一覧" icon="file-text" size="lg" />
</x-slot>

<!-- サイドバー -->
<x-slot:side>
    <!-- 操作 -->
    <x-ui.frame>
        <x-ui.title title="作成フォーム" size="sm" />
        <form action="{{ route('articles.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <x-form.input name="title" label="ブログタイトル" />
            <x-form.button variant="primary">登録する</x-form.button>
        </form>
    </x-ui.frame>

    <!-- フィルタ -->
    <x-ui.frame>
        <x-ui.title title="フィルタ" size="sm" />
        <form action="{{ route('articles.index') }}" method="GET" class="flex flex-col gap-4">
            <x-form.search name="search" label="名前を検索" />
            <div class="grid gap-2 grid-cols-1 @wide:grid-cols-2">
                <x-form.select
                    name="category"
                    label="カテゴリ"
                    :options="$categoryOptions"
                    :value="request('category', '')"
                    :instant="true"
                />
                <x-form.select
                    name="tag"
                    label="タグ"
                    :options="$tagOptions"
                    :value="request('tag', '')"
                    :instant="true"
                />
            </div>
            <x-ui.button type="link" href="{{ route('articles.index') }}" variant="secondary">
                リセット
            </x-ui.button>

        </form>
    </x-ui.frame>

    <!-- ソート -->
    <x-ui.frame>
        <x-ui.title title="ソート" size="sm" />
        <x-form.sort
            :action="route('articles.index')"
            :options="$sortOptions"
            :preserve="['search', 'category', 'tag']"
        />
    </x-ui.frame>
</x-slot>

<!-- メイン-->
<x-ui.frame variant="secondary" type="fill">
    <x-ui.content title="ページネーション" class="font-bold">
        全 {{ $articles->total() }} 件
    </x-ui.content>
</x-ui.frame>

<div class="grid sm:gap-2 grid-cols-1 @wide:grid-cols-2">
    @forelse ($articles as $article)
        <x-ui.frame>
            <x-ui.title title="{{ $article->title }}" size="sm" >
                <a href="{{ route('articles.show', $article) }}">
                    <x-lucide-arrow-right class="size-6" />
                </a>
            </x-ui.title>
        </x-ui.frame>
    @empty
        <x-ui.content title="記事が存在しません。"/>
    @endforelse
</div>



</x-layouts.app>
