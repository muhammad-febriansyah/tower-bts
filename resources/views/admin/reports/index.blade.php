<x-layouts.app title="Laporan & Analitik">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Laporan & Analitik</flux:heading>
                <flux:subheading>Ringkasan dan laporan sistem</flux:subheading>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Tiket</flux:heading>
                    <flux:icon.ticket class="size-8 text-blue-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_tickets']) }}</div>
                <div class="text-sm text-gray-500">
                    {{ number_format($stats['open_tickets']) }} terbuka
                </div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Tiket Selesai</flux:heading>
                    <flux:icon.check-circle class="size-8 text-green-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['completed_tickets']) }}</div>
                <div class="text-sm text-gray-500">Telah diselesaikan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Budget Request</flux:heading>
                    <flux:icon.banknotes class="size-8 text-yellow-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_budget_requests']) }}</div>
                <div class="text-sm text-gray-500">
                    {{ number_format($stats['pending_budgets']) }} tertunda
                </div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Engineer Aktif</flux:heading>
                    <flux:icon.users class="size-8 text-purple-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_engineers']) }}</div>
                <div class="text-sm text-gray-500">Total engineer</div>
            </flux:card>
        </div>

        {{-- Report Links --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <flux:card class="hover:shadow-lg transition-shadow cursor-pointer">
                <a href="{{ route('admin.reports.tickets') }}" wire:navigate class="block">
                    <div class="flex items-center justify-between mb-4">
                        <flux:heading size="lg">Laporan Tiket</flux:heading>
                        <flux:icon.arrow-right class="size-5 text-gray-400" />
                    </div>
                    <flux:subheading>Lihat laporan lengkap trouble ticket</flux:subheading>
                </a>
            </flux:card>

            <flux:card class="hover:shadow-lg transition-shadow cursor-pointer">
                <a href="{{ route('admin.reports.budget') }}" wire:navigate class="block">
                    <div class="flex items-center justify-between mb-4">
                        <flux:heading size="lg">Laporan Budget</flux:heading>
                        <flux:icon.arrow-right class="size-5 text-gray-400" />
                    </div>
                    <flux:subheading>Lihat laporan permintaan budget</flux:subheading>
                </a>
            </flux:card>

            <flux:card class="hover:shadow-lg transition-shadow cursor-pointer">
                <a href="{{ route('admin.reports.engineers') }}" wire:navigate class="block">
                    <div class="flex items-center justify-between mb-4">
                        <flux:heading size="lg">Laporan Engineer</flux:heading>
                        <flux:icon.arrow-right class="size-5 text-gray-400" />
                    </div>
                    <flux:subheading>Lihat performa engineer</flux:subheading>
                </a>
            </flux:card>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Tickets by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Trouble Ticket Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($ticketsByStatus as $item)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $item->status) }}</span>
                                <span class="text-sm font-semibold">{{ $item->total }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full"
                                     style="width: {{ ($item->total / $stats['total_tickets']) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada data tiket</p>
                    @endforelse
                </div>
            </flux:card>

            {{-- Budget by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Permintaan Budget Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($budgetsByStatus as $item)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $item->status) }}</span>
                                <span class="text-sm font-semibold">{{ $item->total }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                @php
                                    $color = match($item->status) {
                                        'pending' => 'bg-yellow-600',
                                        'approved' => 'bg-green-600',
                                        'rejected' => 'bg-red-600',
                                        default => 'bg-blue-600'
                                    };
                                @endphp
                                <div class="{{ $color }} h-2.5 rounded-full"
                                     style="width: {{ ($item->total / $stats['total_budget_requests']) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada data budget</p>
                    @endforelse
                </div>
            </flux:card>
        </div>
    </div>
</x-layouts.app>
