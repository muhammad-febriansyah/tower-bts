@props([
    'class' => '',
])

<div {{ $attributes->class([
    'bg-white dark:bg-neutral-800 rounded-lg shadow-sm border border-neutral-200 dark:border-neutral-700 p-6',
    $class
]) }}>
    {{ $slot }}
</div>
