<x-layouts.app title="Trouble Tickets">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Trouble Tickets</flux:heading>
                <flux:subheading>Kelola dan pantau trouble tickets</flux:subheading>
            </div>
            @if(in_array(auth()->user()->role, ['hd_rss', 'admin']))
                <flux:button href="{{ route('tickets.create') }}" variant="primary" icon="plus">
                    Buat Ticket Baru
                </flux:button>
            @endif
        </div>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('tickets.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <flux:label for="status">Status</flux:label>
                        <flux:select id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Terbuka</option>
                            <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Ditugaskan</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Terselesaikan</option>
                            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                        </flux:select>
                    </div>

                    <div>
                        <flux:label for="jenis_tt">Jenis TT</flux:label>
                        <flux:select id="jenis_tt" name="jenis_tt">
                            <option value="">Semua Jenis</option>
                            @foreach($ticketTypes as $type)
                                <option value="{{ $type->code }}" {{ request('jenis_tt') === $type->code ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </flux:select>
                    </div>

                    <div class="md:col-span-2">
                        <flux:label for="search">Cari</flux:label>
                        <flux:input
                            id="search"
                            name="search"
                            type="text"
                            placeholder="No Ticket, Site, Judul..."
                            value="{{ request('search') }}"
                        />
                    </div>
                </div>

                <div class="flex gap-3">
                    <flux:button type="submit" variant="primary">
                        Filter
                    </flux:button>
                    <flux:button href="{{ route('tickets.index') }}" variant="ghost">
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Export Buttons --}}
        <div class="flex gap-3 justify-end">
            <flux:button
                href="{{ route('tickets.export.excel', request()->all()) }}"
                variant="outline"
                icon="document-arrow-down">
                Ekspor Excel
            </flux:button>
            <flux:button
                href="{{ route('tickets.export.pdf', request()->all()) }}"
                variant="outline"
                icon="document-text">
                Ekspor PDF
            </flux:button>
        </div>

        {{-- Tickets Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No Ticket
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Site
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Judul Masalah
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tipe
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
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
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
                                    {{-- {{ $ticket->site->site_id ?? 'N/A' }}<br> --}}
                                    {{ $ticket->site->site_name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ Str::limit($ticket->judul_masalah, 50) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->jenis_tt)) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $ticket->engineer->name ?? 'Belum ditugaskan' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'open' => 'yellow',
                                            'assigned' => 'blue',
                                            'in_progress' => 'purple',
                                            'resolved' => 'green',
                                            'closed' => 'gray'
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
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <flux:button
                                        href="{{ route('tickets.show', $ticket->id) }}"
                                        variant="primary"
                                        size="sm"
                                        icon="eye"
                                    >
                                        Detail
                                    </flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data trouble ticket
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
