<x-layouts.app title="カテゴリー詳細">



<x-slot:top>
    <x-ui.title title="カテゴリ詳細" icon="folder" size="lg">
        <x-ui.button variant="secondary" size="lg" href="{{ route('categories.index') }}">一覧に戻る</x-ui.button>
    </x-ui.title>
</x-slot>



<x-slot:side>
    <!-- 操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="編集フォーム" size="sm" />
        <form action="{{ route('categories.update', $category) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')
            <x-form.input name="name" label="カテゴリ名" :value="$category->name" />
            <x-form.button variant="primary">更新する</x-form.button>
        </form>
    </x-ui.frame>
    <!-- 操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="削除フォーム" size="sm" />
        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('DELETE')
            <x-form.button variant="danger">削除する</x-form.button>
            <p class="text-sm text-primary-soft">削除すると元に戻せません。</p>
        </form>
    </x-ui.frame>
</x-slot>

<!-- メイン-->
<x-ui.frame variant="secondary" type="fill">
    <x-ui.content title="{{ $category->name }}" class="font-bold">
        カテゴリ
    </x-ui.content>
</x-ui.frame>

<x-ui.frame>
    <x-ui.content title="使用しているブログの数">{{ $category->articles_count }}</x-ui.content>
    <x-ui.content title="更新日">{{ $category->updated_at }}</x-ui.content>
    <x-ui.content title="登録日" >{{ $category->created_at }}</x-ui.content>
</x-ui.frame>

</x-layouts.app>
