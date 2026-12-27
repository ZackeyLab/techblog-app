@php
    $categoryOptions = $categories->pluck('name', 'id')->prepend('未選択', '');
    $tagOptions = $tags->pluck('name', 'id');

    $editing = request('mode') === 'edit'
        && auth()->user()->can('update', $article);
@endphp


<x-layouts.app title="ブログ詳細">
{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <a href="{{ route('articles.index') }}" 
        class="flex justify-center items-center gap-2 text-primary-soft mr-auto">
        <x-lucide-chevron-left class="size-4" />
        <p>一覧に戻る</p>
    </a>
    <x-ui.title title="ブログ詳細" icon="file-text" size="lg"/>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 更新操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="技術記事情報" size="md" icon="info" />

        @can('update', $article)
            <form action="{{ route('articles.update', $article) }}"
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('更新してもよろしいですか？')"
            >
                @csrf
                @method('PUT')
                <x-form.input
                    name="title"
                    label="タイトル"
                    :value="$article->title"
                />
                <x-form.select
                    name="category_id"
                    label="カテゴリ"
                    :options="$categoryOptions"
                    :value="$article->category_id"
                />
                <x-form.multiselect
                    name="tag_ids"
                    label="タグ"
                    :options="$tagOptions"
                    :value="$article->tags->modelKeys()"
                />
                <x-form.media-select
                    name="media_id"
                    label="サムネイル"
                    :items="$mediaItems"
                    :value="$article->media_id"
                />
                <x-form.button variant="primary">更新する</x-form.button>
            </form>
        @else
            <x-ui.content title="タイトル">
                {{ $article->title }}
            </x-ui.content>
            <x-ui.content title="カテゴリ">
                {{ $article->category?->name ?? '未選択' }}
            </x-ui.content>
            <x-ui.content title="タグ">
                {{ $article->tags->pluck('name')->join('、') ?: '未選択' }}
            </x-ui.content>
        @endcan

        <x-ui.divider />

        {{-- 基本情報 --}}
        <div class="grid grid-cols-1 @wide:grid-cols-2 gap-2">
            <x-ui.content title="閲覧数">
                {{ $article->views }}
            </x-ui.content>
            <x-ui.content title="作成者">
                {{ $article->user->name }}
            </x-ui.content>
            <x-ui.content title="作成日時">
                {{ $article->created_at->format('Y/m/d H:i') }}
            </x-ui.content>
            <x-ui.content title="更新日時">
                {{ $article->updated_at->format('Y/m/d H:i') }}
            </x-ui.content>
        </div>

    </x-ui.frame>
    
    <!-- 公開操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="公開設定" size="md" icon="calendar-clock" />
        
        <div class="grid grid-cols-1 gap-2 @wide:grid-cols-2">
            <x-ui.content title="公開状態">
                <x-articles.status :article="$article" />
            </x-ui.content>
            @if ($article->published_at)
                <x-ui.content :title="match ($article->status) {
                    'scheduled' => '公開予定日時',
                    'private' => '前回の公開日時',
                    default => '公開日時',
                }">
                    {{ $article->published_at->format('Y/m/d H:i') }}
                </x-ui.content>
            @endif
        </div>
        {{-- 公開予約・予約変更 --}}
        @can('schedule', $article)
            <form action="{{ route('articles.schedule', $article) }}" 
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('公開予定日時を設定してもよろしいですか？')"
            >
                @csrf
                @method('PATCH')
                <x-form.input
                    type="datetime-local"
                    name="published_at"
                    label="公開予定日時"
                    :value="$article->isScheduled()
                        ? $article->published_at->timezone('Asia/Tokyo')->format('Y-m-d\TH:i')
                        : ''"
                    required
                />
                <x-form.button variant="primary">
                    {{ $article->isScheduled() ? '予約日時を更新' : '予約日時を設定' }}
                </x-form.button>
            </form>
        @endcan
        {{-- 即時公開 --}}
        @can('publish', $article)
            <form action="{{ route('articles.publish', $article) }}" 
                method="POST"
                class="flex flex-col"
                onsubmit="return confirm('今すぐ公開してもよろしいですか？')"
            >
                @csrf
                @method('PATCH')
                <x-form.button variant="safe">今すぐ公開する</x-form.button>
            </form>
        @endcan
        {{-- 予約取消 --}}
        @can('cancelSchedule', $article)
            <form action="{{ route('articles.cancel-schedule', $article) }}" 
                method="POST"
                class="flex flex-col"
                onsubmit="return confirm('予約を取り消してもよろしいですか？')"
            >
                @csrf
                @method('PATCH')
                <x-form.button variant="caution">予約を取り消す</x-form.button>
            </form>
        @endcan
        {{-- 非公開化 --}}
        @can('unpublish', $article)
            <form action="{{ route('articles.unpublish', $article) }}" 
                method="POST"
                class="flex flex-col"
                onsubmit="return confirm('非公開にしてもよろしいですか？')"
            >
                @csrf
                @method('PATCH')
                <x-form.button variant="caution">非公開にする</x-form.button>
            </form>
        @endcan

    </x-ui.frame>

    <!-- 削除操作 -->
    @can('delete', $article)
        <x-ui.frame mobile>
            <x-ui.title title="技術記事の削除" size="md" icon="trash"/>
            <form action="{{ route('articles.destroy', $article) }}"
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
    @can('update', $article)
        <x-ui.title title="記事本文" size="md" icon="pencil" >
            @if ($editing)
                <x-form.button
                    form="article-content-form"
                    variant="primary"
                    type="submit"
                >
                    保存してプレビュー
                </x-form.button>
            @else
                <x-ui.button
                    type="link"
                    variant="primary"
                    href="{{ route('articles.show', [
                        'article' => $article,
                        'mode' => 'edit',
                    ]) }}"
                >
                    編集する
                </x-ui.button>
            @endif
        </x-ui.title>
        <x-ui.divider />
    @endcan
    @if ($editing)
        <form
            id="article-content-form"
            action="{{ route('articles.update', $article) }}"
            method="POST"
            class="flex flex-col gap-2"
        >
            @csrf
            @method('PUT')

            <textarea
                name="content"
                wrap="off"
                spellcheck="false"
                class="w-full min-w-0 h-[70dvh] min-h-96
                    p-4 rounded-lg border border-border
                    font-mono text-base leading-relaxed
                    whitespace-pre overflow-auto resize-y"
            >{{ old('content', $article->content) }}</textarea>

            @error('content')
                <p class="text-sm text-danger">{{ $message }}</p>
            @enderror
        </form>
    @else
        <x-articles.preview :content="$article->content" />
    @endif
</x-ui.frame>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
