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

<x-layouts.app title="画像一覧">
{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <x-ui.title title="画像一覧" icon="image" size="lg" />

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="画像の作成" size="md" icon="plus" />
        <form action="{{ route('media.store') }}" 
            method="POST"
            enctype="multipart/form-data"
            class="flex flex-col gap-2"
            onsubmit="return confirm('登録してもよろしいですか？')"
        >
            @csrf
            <x-form.input name="name" label="画像名" />
            <x-form.image name="image" label="画像" />
            <x-form.button variant="primary">登録する</x-form.button>
        </form>
    </x-ui.frame>

    <!-- フィルタ -->
    <x-ui.frame mobile>
        <x-ui.title title="フィルタ" size="md" icon="list-filter" />
        <form action="{{ route('media.index') }}" method="GET" class="flex flex-col gap-2">
            <x-form.search name="search" label="名前を検索" />
            <x-form.select
                name="usage"
                label="使用状況"
                :options="$usageOptions"
                :value="request('usage', '')"
                :instant="true"
            />
            <x-ui.button type="link" href="{{ route('media.index') }}" variant="secondary">
                リセット
            </x-ui.button>
        </form>
    </x-ui.frame>

    <!-- ソート -->
    <x-ui.frame mobile>
        <x-ui.title title="ソート" size="md" icon="arrow-down-up" />
        <x-form.sort
            :action="route('media.index')"
            :options="$sortOptions"
            :preserve="['search', 'usage']"
        />
    </x-ui.frame>

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile variant="secondary" type="fill">
    
    <x-ui.title title="ページネーション" size="md">
        全 {{ $media->total() }} 件
    </x-ui.title>

</x-ui.frame>

<div class="grid grid-cols-1 @wide:grid-cols-2 mobile:gap-2">
    @forelse ($media as $item)
        <x-ui.frame mobile>
            <x-ui.title title="{{ $item->name }}" size="md" >
                <a href="{{ route('media.show', $item) }}">
                    <x-lucide-arrow-right class="size-6" />
                </a>
            </x-ui.title>
            <div class="w-full aspect-video overflow-hidden rounded-lg bg-primary-bg">
                <img
                    src="{{ $item->url() }}"
                    alt="{{ $item->name }}"
                    class="w-full h-full object-contain"
                />
            </div>
        </x-ui.frame>
    @empty
        <div class="w-full p-4">
            <p>画像が存在しません。新しく作成するか、フィルタを調整して下さい。</p>
        </div>
    @endforelse
</div>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
