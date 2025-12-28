<x-layouts.app title="Permintaan MBP">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Permintaan MBP</flux:heading>
                <flux:subheading>Mobile Backup Power Requests</flux:subheading>
            </div>
            @if(auth()->user()->role === 'hd_rss')
            <flux:button href="{{ route('mbp.create') }}" variant="primary" icon="plus">
                Buat Permintaan
            </flux:button>
            @endif
        </div>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('mbp.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:label for="status">Status</flux:label>
                        <flux:select id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="on_progress" {{ request('status') === 'on_progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </flux:select>
                    </div>

                    <div>
                        <flux:label for="search">Cari</flux:label>
                        <flux:input
                            id="search"
                            name="search"
                            type="text"
                            placeholder="Nomor MBP, Site..."
                            value="{{ request('search') }}"
                        />
                    </div>
                </div>

                <div class="flex gap-3">
                    <flux:button type="submit" variant="primary">
                        Filter
                    </flux:button>
                    <flux:button href="{{ route('mbp.index') }}" variant="ghost">
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- MBP Requests Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nomor MBP
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Site
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Keterangan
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
                        @forelse($mbpRequests as $mbp)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $mbp->mbp_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{-- {{ $mbp->site->site_id }} - --}}{{ $mbp->site->site_name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <div class="max-w-xs truncate">{{ $mbp->keterangan_gangguan }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $mbp->engineer->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'submitted' => 'yellow',
                                            'assigned' => 'blue',
                                            'on_progress' => 'purple',
                                            'completed' => 'green',
                                            'cancelled' => 'gray'
                                        ];
                                        $color = $statusColors[$mbp->status] ?? 'gray';
                                    @endphp
                                    <flux:badge color="{{ $color }}" size="sm">
                                        {{ ucfirst(str_replace('_', ' ', $mbp->status)) }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $mbp->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <flux:button
                                        href="{{ route('mbp.show', $mbp->id) }}"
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
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data permintaan MBP
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($mbpRequests->hasPages())
                <div class="mt-4 px-6 py-3 border-t">
                    {{ $mbpRequests->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
