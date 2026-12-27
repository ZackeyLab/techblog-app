<x-layouts.app title="タグ詳細">
{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <a href="{{ route('tags.index') }}" 
        class="flex justify-center items-center gap-2 text-primary-soft mr-auto">
        <x-lucide-chevron-left class="size-4" />
        <p>一覧に戻る</p>
    </a>
    <x-ui.title title="タグ詳細" icon="tag" size="lg"/>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 更新操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="タグ情報" size="md" icon="info" />
        <form action="{{ route('tags.update', $tag) }}"
            method="POST"
            class="flex flex-col gap-4"
            onsubmit="return confirm('更新してもよろしいですか？')"
        >
            @csrf
            @method('PUT')
            <x-form.input name="name" label="タグ名" :value="$tag->name" />
            <x-form.button variant="primary">更新する</x-form.button>
        </form>
    </x-ui.frame>

    <!-- 削除操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="タグの削除" size="md" icon="trash"/>
        <form action="{{ route('tags.destroy', $tag) }}"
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


</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile>
    <x-ui.content title="使用しているブログの数">{{ $tag->articles_count }}</x-ui.content>
</x-ui.frame>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
