@php
    // フィルタ
    $categoryOptions = $categories->pluck('name', 'id')->prepend('すべて', '');
    $tagOptions = $tags->pluck('name', 'id')->prepend('すべて', '');
    $userOptions = $users->pluck('name', 'id')->prepend('すべて', '');
    $statusOptions = [
        '' => 'すべて',
        'draft' => '下書き',
        'scheduled' => '公開予約',
        'published' => '公開中',
        'private' => '非公開',
    ];
    // ソート
    $sortOptions = [
        'created_at' => '追加順',
        'updated_at' => '更新順',
        'published_at' => '公開日時順',
        'title' => 'タイトル順',
        'views' => '閲覧数順',
    ];
@endphp

<x-layouts.app title="記事一覧">
{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <x-ui.title title="ブログ一覧" icon="file-text" size="lg" />

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 登録操作 -->
    @can('store', App\Models\Article::class)
        <x-ui.frame mobile>
            <x-ui.title title="技術記事の作成" size="md" icon="plus" />
            <form action="{{ route('articles.store') }}"
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('登録してもよろしいですか？')"
            >
                @csrf
                <x-form.input name="title" label="タイトル" />
                <x-form.button variant="primary">登録する</x-form.button>
            </form>
        </x-ui.frame>
    @endcan

    <!-- フィルタ -->
    <x-ui.frame mobile>
        <x-ui.title title="フィルタ" size="md" icon="list-filter" />
        <form action="{{ route('articles.index') }}" method="GET" class="flex flex-col gap-2">
            <x-form.search name="search" label="タイトルを検索" />
            <div class="grid grid-cols-2 @wide:grid-cols-4 gap-2">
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
                <x-form.select
                    name="user"
                    label="ユーザー"
                    :options="$userOptions"
                    :value="request('user', '')"
                    :instant="true"
                />
                <x-form.select
                    name="status"
                    label="ステータス"
                    :options="$statusOptions"
                    :value="request('status', '')"
                    :instant="true"
                />
            </div>
            <x-ui.button type="link" href="{{ route('articles.index') }}" variant="secondary">
                リセット
            </x-ui.button>
        </form>
    </x-ui.frame>

    <!-- ソート -->
    <x-ui.frame mobile>
        <x-ui.title title="ソート" size="md" icon="arrow-down-up" />
        <x-form.sort
            :action="route('articles.index')"
            :options="$sortOptions"
            :preserve="['search', 'category', 'tag', 'user', 'status']"
        />
    </x-ui.frame>

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile variant="secondary" type="fill">

    <x-ui.title title="ページネーション" size="md">
        全 {{ $articles->total() }} 件
    </x-ui.title>
    
</x-ui.frame>

<div class="grid grid-cols-1 @wide:grid-cols-2 mobile:gap-2">
    @forelse ($articles as $article)
        <x-ui.frame mobile>

            <div class=" w-full flex items-center gap-2">
                {{-- サムネイル --}}
                <div class="h-12 aspect-video rounded-lg overflow-hidden bg-primary-bg shrink-0">
                    @if ($article->media)
                        <img
                            src="{{ $article->media->url() }}"
                            alt="{{ $article->media->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover"
                        />
                    @else
                        <div class="w-full h-full flex items-center
                            justify-center text-primary-soft">
                            <x-lucide-image class="size-8" />
                        </div>
                    @endif
                </div>
                {{-- タイトル＋公開 --}}
                <div class="flex-1 min-w-0 flex flex-col gap-2">
                    <x-ui.title title="{{ $article->title }}" size="md" >
                        <a href="{{ route('articles.show', $article) }}">
                            <x-lucide-chevron-right class="size-6" />
                        </a>
                    </x-ui.title>
                    <div class="flex justify-start items-center gap-2">
                        <x-articles.status :article="$article" />
                        @if ($article->status === 'scheduled')
                            <x-ui.content :title="'あと ' . $article->timeUntilPublished()" />
                        @endif
                    </div>
                </div>
            </div>

        </x-ui.frame>
    @empty
        <div class="w-full p-4">
            <p>記事が存在しません。新しく作成するか、フィルタを調整して下さい。</p>
        </div>
    @endforelse
</div>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
