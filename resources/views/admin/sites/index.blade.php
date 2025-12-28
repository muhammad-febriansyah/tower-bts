<x-layouts.app title="Manajemen Site">
    
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Manajemen Site</flux:heading>
                <flux:subheading>Kelola semua site tower BTS</flux:subheading>
            </div>
            <x-admin-can-edit>
                <flux:button href="{{ route('admin.sites.create') }}" wire:navigate icon="plus">
                    Tambah Site
                </flux:button>
            </x-admin-can-edit>
        </div>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('admin.sites.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                {{-- Search --}}
                <div>
                    <flux:input
                        name="search"
                        placeholder="Cari site..."
                        value="{{ request('search') }}"
                        icon="magnifying-glass"
                    />
                </div>

                {{-- Status Filter --}}
                <div>
                    <flux:select name="status" placeholder="Filter berdasarkan status">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </flux:select>
                </div>

                {{-- Area Filter --}}
                <div>
                    <flux:select name="area" placeholder="Filter berdasarkan area">
                        <option value="">Semua Area</option>
                        @foreach($areas as $area)
                            <option value="{{ $area }}" {{ request('area') === $area ? 'selected' : '' }}>{{ $area }}</option>
                        @endforeach
                    </flux:select>
                </div>

                {{-- Region Filter --}}
                <div>
                    <flux:select name="region" placeholder="Filter berdasarkan wilayah">
                        <option value="">Semua Wilayah</option>
                        @foreach($regions as $region)
                            <option value="{{ $region }}" {{ request('region') === $region ? 'selected' : '' }}>{{ $region }}</option>
                        @endforeach
                    </flux:select>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">
                        Filter
                    </flux:button>
                    <flux:button type="button" variant="ghost" href="{{ route('admin.sites.index') }}" wire:navigate>
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Sites Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Site</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area / Wilayah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PIC Engineer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($sites as $index => $site)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $sites->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $site->site_name }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($site->alamat, 50) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $site->area }}</div>
                                    <div class="text-sm text-gray-500">{{ $site->region }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $site->picEngineer?->name ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge
                                        :color="match($site->status) {
                                            'active' => 'green',
                                            'inactive' => 'red',
                                            'maintenance' => 'yellow',
                                            default => 'gray'
                                        }"
                                        size="sm">
                                        @php
                                            $statusLabel = match($site->status) {
                                                'active' => 'Aktif',
                                                'inactive' => 'Tidak Aktif',
                                                'maintenance' => 'Maintenance',
                                                default => ucfirst($site->status)
                                            };
                                        @endphp
                                        {{ $statusLabel }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <flux:button
                                            size="sm"
                                            variant="primary"
                                            href="{{ route('admin.sites.show', $site) }}"
                                            wire:navigate
                                            icon="eye">
                                            Lihat
                                        </flux:button>
                                        <x-admin-can-edit>
                                            <flux:button
                                                size="sm"
                                                variant="filled"
                                                href="{{ route('admin.sites.edit', $site) }}"
                                                wire:navigate
                                                icon="pencil">
                                                Ubah
                                            </flux:button>
                                        </x-admin-can-edit>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada site ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($sites->hasPages())
                <div class="mt-4">
                    {{ $sites->links() }}
                </div>
            @endif
        </flux:card>
    </div>
    
</x-layouts.app>
