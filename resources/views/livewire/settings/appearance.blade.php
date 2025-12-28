<?php

use Livewire\Volt\Component;

new class extends Component {
    public function mount()
    {
        $this->dispatch('set-appearance', appearance: 'light');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Appearance')" :subheading="__('Tema aplikasi telah diatur ke Light Mode')">
        <div class="flex items-center gap-4 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <flux:icon.sun class="size-6 text-blue-600 dark:text-blue-400" />
            <div>
                <h3 class="font-semibold text-blue-900 dark:text-blue-100">Light Mode Aktif</h3>
                <p class="text-sm text-blue-700 dark:text-blue-300">Aplikasi ini menggunakan tema terang secara default untuk memberikan pengalaman visual yang optimal.</p>
            </div>
        </div>
    </x-settings.layout>
</section>
