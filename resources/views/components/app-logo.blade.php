@if ($appSettings->logo)
    <img src="{{ Storage::url($appSettings->logo) }}" alt="{{ $appSettings->site_name }}"
        class="h-16 w-auto max-w-full object-contain">
@else
    <div class="flex w-full h-24 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
        <x-app-logo-icon class="size-14 fill-current text-white dark:text-black" />
    </div>
@endif
