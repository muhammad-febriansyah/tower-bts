<x-layouts.app title="Laporan Engineer">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Laporan Engineer</flux:heading>
                <flux:subheading>Performa dan statistik engineer</flux:subheading>
            </div>
            <flux:button href="{{ route('admin.reports.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                Kembali
            </flux:button>
        </div>

        {{-- Engineers Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Engineer
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Tiket
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tiket Selesai
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tingkat Penyelesaian
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($engineers as $engineer)
                            @php
                                $completionRate = $engineer->trouble_tickets_assigned_count > 0
                                    ? ($engineer->completed_tickets / $engineer->trouble_tickets_assigned_count) * 100
                                    : 0;
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-blue-600 font-semibold text-sm">
                                                    {{ $engineer->initials() }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $engineer->name }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $engineer->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">
                                    {{ str_replace('_', ' ', $engineer->role) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    {{ number_format($engineer->trouble_tickets_assigned_count) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                    {{ number_format($engineer->completed_tickets) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                            @php
                                                $barColor = $completionRate >= 75 ? 'bg-green-500' :
                                                            ($completionRate >= 50 ? 'bg-yellow-500' : 'bg-red-500');
                                            @endphp
                                            <div class="{{ $barColor }} h-2 rounded-full"
                                                 style="width: {{ $completionRate }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ number_format($completionRate, 1) }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge color="{{ $engineer->is_active ? 'green' : 'red' }}" size="sm">
                                        {{ $engineer->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </flux:badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data engineer
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </flux:card>

        {{-- Summary Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <flux:card>
                <div class="text-center">
                    <flux:heading size="sm" class="text-gray-500 mb-2">Total Engineer</flux:heading>
                    <div class="text-3xl font-bold text-blue-600">
                        {{ number_format($engineers->count()) }}
                    </div>
                </div>
            </flux:card>

            <flux:card>
                <div class="text-center">
                    <flux:heading size="sm" class="text-gray-500 mb-2">Engineer Aktif</flux:heading>
                    <div class="text-3xl font-bold text-green-600">
                        {{ number_format($engineers->where('is_active', true)->count()) }}
                    </div>
                </div>
            </flux:card>

            <flux:card>
                <div class="text-center">
                    <flux:heading size="sm" class="text-gray-500 mb-2">Total Tiket Ditangani</flux:heading>
                    <div class="text-3xl font-bold text-purple-600">
                        {{ number_format($engineers->sum('trouble_tickets_assigned_count')) }}
                    </div>
                </div>
            </flux:card>
        </div>
    </div>
</x-layouts.app>
