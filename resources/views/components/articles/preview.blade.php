@props([
    'content' => '',
])

<div {{ $attributes->class('article-content overflow-x-auto') }}>
    {!! Str::markdown($content, [
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
    ]) !!}
</div>