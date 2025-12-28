<x-layouts.app title="Laporan Budget">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Laporan Budget</flux:heading>
                <flux:subheading>Daftar dan analisis permintaan budget</flux:subheading>
            </div>
            <flux:button href="{{ route('admin.reports.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                Kembali
            </flux:button>
        </div>

        {{-- Total Summary --}}
        <flux:card>
            <div class="text-center">
                <flux:heading size="sm" class="text-gray-500 mb-2">Total Permintaan Budget</flux:heading>
                <div class="text-4xl font-bold text-blue-600">
                    Rp {{ number_format($totalAmount ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </flux:card>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('admin.reports.budget') }}" class="space-y-4">
                <flux:heading size="lg">Filter</flux:heading>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <flux:label for="status">Status</flux:label>
                        <flux:select id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Tertunda</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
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
                    <flux:button href="{{ route('admin.reports.budget') }}" variant="ghost">
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Budget Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No Request
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ticket
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pemohon
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jumlah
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
                        @forelse($budgets as $budget)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $budget->request_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $budget->troubleTicket->ticket_number ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $budget->requester->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($budget->estimasi_biaya, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'yellow',
                                            'approved' => 'green',
                                            'rejected' => 'red'
                                        ];
                                        $color = $statusColors[$budget->status] ?? 'gray';
                                    @endphp
                                    <flux:badge color="{{ $color }}" size="sm">
                                        {{ ucfirst($budget->status) }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $budget->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data budget
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($budgets->hasPages())
                <div class="mt-4 px-6 py-3 border-t">
                    {{ $budgets->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
