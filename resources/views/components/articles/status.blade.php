@props(['article'])

@php
    [$label, $style] = match ($article->status) {
        'published' => ['公開中', 'variant-safe-soft'],
        'scheduled' => ['公開予約', 'variant-caution-soft'],
        'private' => ['非公開', 'variant-danger-soft'],
        default => ['下書き', 'variant-secondary-soft'],
    };
@endphp

<span {{ $attributes->class([
    'inline-flex px-2 py-0.5 rounded-md text-xs font-bold',
    $style,
]) }}>
    {{ $label }}
</span>