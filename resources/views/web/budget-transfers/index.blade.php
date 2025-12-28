<x-layouts.app title="Transfer Budget">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Transfer Budget</flux:heading>
                <flux:subheading>Daftar transfer budget ke engineer</flux:subheading>
            </div>
            @if(in_array(auth()->user()->role, ['rss', 'manager_operasional_rss']))
            <flux:button href="{{ route('budget-transfers.create') }}" variant="primary" icon="plus">
                Buat Transfer
            </flux:button>
            @endif
        </div>

        {{-- Total Summary --}}
        <flux:card>
            <div class="text-center">
                <flux:heading size="sm" class="text-gray-500 mb-2">Total Transfer</flux:heading>
                <div class="text-4xl font-bold text-green-600">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </div>
            </div>
        </flux:card>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('budget-transfers.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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

                    <div>
                        <flux:label for="search">Cari</flux:label>
                        <flux:input
                            id="search"
                            name="search"
                            type="text"
                            placeholder="No Transfer, Request, Engineer..."
                            value="{{ request('search') }}"
                        />
                    </div>
                </div>

                <div class="flex gap-3">
                    <flux:button type="submit" variant="primary">
                        Filter
                    </flux:button>
                    <flux:button href="{{ route('budget-transfers.index') }}" variant="ghost">
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Transfers Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No Transfer
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Budget Request
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Dari RSS
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ke Engineer
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jumlah
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Transfer
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($transfers as $transfer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $transfer->transfer_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $transfer->budgetRequest->request_number ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $transfer->fromRss->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $transfer->toEngineer->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                    Rp {{ number_format($transfer->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $transfer->transferred_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <flux:button
                                        href="{{ route('budget-transfers.show', $transfer->id) }}"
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
                                    Tidak ada data transfer budget
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($transfers->hasPages())
                <div class="mt-4 px-6 py-3 border-t">
                    {{ $transfers->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
