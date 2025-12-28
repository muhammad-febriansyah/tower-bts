<x-layouts.app :title="$title">
    <div class="flex items-center justify-center min-h-[60vh]">
        <div class="text-center space-y-6 max-w-md">
            {{-- Construction Icon --}}
            <div class="flex justify-center">
                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>

            {{-- Title --}}
            <div>
                <flux:heading size="xl" class="mb-2">{{ $title }}</flux:heading>
                <flux:subheading>{{ $message ?? 'Fitur ini akan segera hadir' }}</flux:subheading>
            </div>

            {{-- Message --}}
            <flux:card class="bg-blue-50 border-blue-200">
                <div class="flex items-start gap-3 text-blue-800">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm">
                        <p class="font-semibold mb-1">Informasi</p>
                        <p>Halaman ini sedang dalam tahap pengembangan. Untuk saat ini, fitur ini hanya tersedia melalui API Mobile.</p>
                    </div>
                </div>
            </flux:card>

            {{-- Actions --}}
            <div class="flex gap-3 justify-center">
                <flux:button href="{{ route('dashboard') }}" variant="primary" icon="home">
                    Kembali ke Dashboard
                </flux:button>

                @if(auth()->user()->role === 'admin')
                <flux:button href="{{ route('admin.budget.confirmation.index') }}" variant="ghost" icon="check-circle">
                    Konfirmasi Anggaran
                </flux:button>
                @endif
            </div>

            {{-- API Info (for RSS/Manager/HD RSS) --}}
            @if(in_array(auth()->user()->role, ['rss', 'manager_operasional_rss', 'hd_rss', 'engineer', 'mitra']))
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600 mb-2">Untuk saat ini, silakan gunakan:</p>
                <flux:badge color="blue" size="lg">
                    Mobile App (Flutter)
                </flux:badge>
            </div>
            @endif
        </div>
    </div>
</x-layouts.app>
