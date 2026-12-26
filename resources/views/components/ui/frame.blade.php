@props([
    'variant' => 'surface',
    'type' => 'soft',
    'mobile' => false,
])

<div {{ $attributes->class(
    "variant-{$variant}-{$type} flex flex-col px-4 py-4 gap-2 sm:rounded-lg overflow-hidden"
) }}>
    {{ $slot }}
</div>
