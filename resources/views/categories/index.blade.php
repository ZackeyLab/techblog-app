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
{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <x-ui.title title="カテゴリ一覧" icon="folder" size="lg" />

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="カテゴリの作成" size="md" icon="plus" />
        <form action="{{ route('categories.store') }}" 
            method="POST"
            class="flex flex-col gap-2"
            onsubmit="return confirm('登録してもよろしいですか？')"
        >
            @csrf
            <x-form.input name="name" label="カテゴリ名" />
            <x-form.button variant="primary">登録する</x-form.button>
        </form>
    </x-ui.frame>

    <!-- フィルタ -->
    <x-ui.frame mobile>
        <x-ui.title title="フィルタ" size="md" icon="list-filter" />
        <form action="{{ route('categories.index') }}" method="GET" class="flex flex-col gap-2">
            <x-form.search name="search" label="名前を検索" />
            <x-form.select
                name="usage"
                label="使用状況"
                :options="$usageOptions"
                :value="request('usage', '')"
                :instant="true"
            />
            <x-ui.button type="link" href="{{ route('categories.index') }}" variant="secondary">
                リセット
            </x-ui.button>
        </form>
    </x-ui.frame>

    <!-- ソート -->
    <x-ui.frame mobile>
        <x-ui.title title="ソート" size="md" icon="arrow-down-up" />
        <x-form.sort
            :action="route('categories.index')"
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
        全 {{ $categories->total() }} 件
    </x-ui.title>

</x-ui.frame>

<div class="grid grid-cols-1 @wide:grid-cols-2 mobile:gap-2">
    @forelse ($categories as $category)
        <x-ui.frame mobile>
            <x-ui.title title="{{ $category->name }}" size="md" >
                <a href="{{ route('categories.show', $category) }}">
                    <x-lucide-arrow-right class="size-6" />
                </a>
            </x-ui.title>
            <div class="flex justify-start items-center gap-2">
                <x-ui.content :title="' 使用数：' . count($category->articles)" />
            </div>
        </x-ui.frame>
    @empty
        <div class="w-full p-4">
            <p>カテゴリが存在しません。新しく作成するか、フィルタを調整して下さい。</p>
        </div>
    @endforelse
</div>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
