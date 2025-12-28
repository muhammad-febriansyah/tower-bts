<x-layouts.app title="Laporan Trouble Ticket">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Laporan Trouble Ticket</flux:heading>
                <flux:subheading>Daftar dan analisis trouble ticket</flux:subheading>
            </div>
            <flux:button href="{{ route('admin.reports.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                Kembali
            </flux:button>
        </div>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('admin.reports.tickets') }}" class="space-y-4">
                <flux:heading size="lg">Filter</flux:heading>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <flux:label for="status">Status</flux:label>
                        <flux:select id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Terbuka</option>
                            <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Ditugaskan</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Tertunda</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </flux:select>
                    </div>

                    <div>
                        <flux:label for="date_from">Tanggal Dari</flux:label>
                        <flux:input
                            id="date_from"
                            name="date_from"
                            type="date"
                            value="{{ request('date_from') }}"
                        />
                    </div>

                    <div>
                        <flux:label for="date_to">Tanggal Sampai</flux:label>
                        <flux:input
                            id="date_to"
                            name="date_to"
                            type="date"
                            value="{{ request('date_to') }}"
                        />
                    </div>
                </div>

                <div class="flex gap-3">
                    <flux:button type="submit" variant="primary">
                        Terapkan Filter
                    </flux:button>
                    <flux:button href="{{ route('admin.reports.tickets') }}" variant="ghost">
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Tickets Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ticket ID
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Site
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Engineer
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tickets as $ticket)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $ticket->ticket_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $ticket->site->site_name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $ticket->engineer->name ?? 'Belum ditugaskan' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'open' => 'blue',
                                            'assigned' => 'indigo',
                                            'in_progress' => 'yellow',
                                            'pending' => 'orange',
                                            'completed' => 'green',
                                            'cancelled' => 'red'
                                        ];
                                        $color = $statusColors[$ticket->status] ?? 'gray';
                                    @endphp
                                    <flux:badge color="{{ $color }}" size="sm">
                                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $ticket->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data ticket
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($tickets->hasPages())
                <div class="mt-4 px-6 py-3 border-t">
                    {{ $tickets->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
