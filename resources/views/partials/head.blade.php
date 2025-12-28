<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ?? ($appSettings->site_name ?? config('app.name')) }}</title>

@if($appSettings->logo)
    <link rel="icon" href="{{ Storage::url($appSettings->logo) }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ Storage::url($appSettings->logo) }}">
@else
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
@endif

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

{{-- Flatpickr CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/light.css">

@vite(['resources/css/app.css', 'resources/js/app.js'])

{{-- Flatpickr JS --}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    if (localStorage.getItem('flux_appearance')) {
        localStorage.setItem('flux_appearance', 'light');
    }
    document.documentElement.classList.remove('dark');
</script>

@fluxAppearance

<style>
    /* Style for menu items */
    [data-test="sidebar-menu-button"] + div a[href*="profile.edit"] {
        color: #2563eb !important;
    }
    [data-test="sidebar-menu-button"] + div a[href*="profile.edit"] svg {
        color: #2563eb !important;
    }
    [data-test="logout-button"] {
        color: #dc2626 !important;
    }
    [data-test="logout-button"] svg {
        color: #dc2626 !important;
    }
    /* Hover effects */
    [data-test="sidebar-menu-button"] + div a[href*="profile.edit"]:hover {
        background-color: #eff6ff !important;
    }
    [data-test="logout-button"]:hover {
        background-color: #fef2f2 !important;
    }
</style>

{{-- Additional Styles from pages --}}
@stack('styles')
