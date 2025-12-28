@blaze

@aware([ 'variant' ])

@props([
    'variant' => 'default',
])

@php
$variant = $variant !== 'default' && Flux::componentExists('radio.variants.' . $variant)
    ? $variant
    : 'default';
@endphp

<flux:delegate-component :component="'radio.variants.' . $variant">{{ $slot }}</flux:delegate-component>
