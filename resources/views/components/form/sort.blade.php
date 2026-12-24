@props([
    'action',
    'options',
    'default' => 'created_at',
    'preserve' => [],
])

<form action="{{ $action }}" method="GET" class="grid grid-cols-2 gap-2">

    <!-- ソート保持 -->
    @foreach ( $preserve as $name )
        <input type="hidden" name="{{ $name }}" value="{{ request()->query($name) }}">
    @endforeach

    <!-- ソートボタン -->
    <x-form.select
        name="sort_by"
        :options="$options"
        :value="request('sort_by', $default)"
        :instant="true"
    />

    <!-- ソートボタン -->
    <x-form.select
        name="sort_order"
        :options="['asc' => '昇順', 'desc' => '降順']"
        :value="request('sort_order', 'desc')"
        :instant="true"
    />
</form>
