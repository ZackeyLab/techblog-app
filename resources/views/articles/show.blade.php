@php
    $categoryOptions = $categories
        ->pluck('name', 'id')->prepend('未選択', '');
@endphp


<x-layouts.app title="ブログ詳細">

<x-slot:top>
    <x-ui.title title="ブログ詳細" icon="file-text" size="lg">
        <x-ui.button variant="secondary" size="lg"
            href="{{ route('articles.index') }}"
        >一覧に戻る</x-ui.button>
    </x-ui.title>
</x-slot>

<x-slot:side>
    <!-- 操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="編集フォーム" size="sm" />
        <form action="{{ route('articles.update', $article) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')
            <x-form.input name="title" label="タイトル" :value="$article->title" />
            <x-form.select
                name="category_id"
                label="カテゴリ"
                :options="$categoryOptions"
                :value="$article->category_id"
            />


            <x-form.button variant="primary">更新する</x-form.button>
        </form>
    </x-ui.frame>
    <!-- 操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="削除フォーム" size="sm" />
        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('DELETE')
            <x-form.button variant="danger">削除する</x-form.button>
            <p class="text-sm text-primary-soft">削除すると元に戻せません。</p>
        </form>
    </x-ui.frame>
</x-slot>

<!-- メイン-->
<x-ui.frame variant="secondary" type="fill">
    <x-ui.content title="{{ $article->title }}" class="font-bold">
        タイトル
    </x-ui.content>
</x-ui.frame>

<x-ui.frame>
    <x-ui.content title="更新日">{{ $article->updated_at }}</x-ui.content>
    <x-ui.content title="登録日" >{{ $article->created_at }}</x-ui.content>
    <div>{{ $article->content}}</div>
</x-ui.frame>

</x-layouts.app>
