<x-layouts.app title="Tim Khusus">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Tim Khusus</flux:heading>
                <flux:subheading>Kelola tim khusus untuk pekerjaan spesialis</flux:subheading>
            </div>
            <x-admin-can-edit>
                <flux:button href="{{ route('admin.special-teams.create') }}" wire:navigate icon="plus">
                    Tambah Tim
                </flux:button>
            </x-admin-can-edit>
        </div>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('admin.special-teams.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Search --}}
                <div>
                    <flux:input
                        name="search"
                        placeholder="Cari berdasarkan nama tim atau area..."
                        value="{{ request('search') }}"
                        icon="magnifying-glass"
                    />
                </div>

                {{-- Team Type Filter --}}
                <div>
                    <flux:select name="team_type" placeholder="Filter berdasarkan tipe">
                        <option value="">Semua Tipe</option>
                        <option value="civil" {{ request('team_type') === 'civil' ? 'selected' : '' }}>Civil</option>
                        <option value="elektrik" {{ request('team_type') === 'elektrik' ? 'selected' : '' }}>Elektrik</option>
                        <option value="mekanikal" {{ request('team_type') === 'mekanikal' ? 'selected' : '' }}>Mekanikal</option>
                    </flux:select>
                </div>

                {{-- Status Filter --}}
                <div>
                    <flux:select name="status" placeholder="Filter berdasarkan status">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </flux:select>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">
                        Filter
                    </flux:button>
                    <flux:button type="button" variant="ghost" href="{{ route('admin.special-teams.index') }}" wire:navigate>
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Teams Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Tim</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area Kerja</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($teams as $index => $team)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $teams->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $team->team_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge
                                        :color="match($team->team_type) {
                                            'civil' => 'blue',
                                            'elektrik' => 'yellow',
                                            'mekanikal' => 'purple',
                                            default => 'gray'
                                        }">
                                        {{ ucfirst($team->team_type) }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $team->area_kerja }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge :color="$team->is_active ? 'green' : 'red'" size="sm">
                                        {{ $team->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $team->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            href="{{ route('admin.special-teams.show', $team) }}"
                                            wire:navigate
                                            icon="eye">
                                            Lihat
                                        </flux:button>
                                        <x-admin-can-edit>
                                            <flux:button
                                                size="sm"
                                                variant="primary"
                                                href="{{ route('admin.special-teams.edit', $team) }}"
                                                wire:navigate
                                                icon="pencil">
                                                Ubah
                                            </flux:button>
                                            <form method="POST" action="{{ route('admin.special-teams.destroy', $team) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <flux:button
                                                    type="submit"
                                                    size="sm"
                                                    variant="filled"
                                                    color="red"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus tim ini?')">
                                                    Hapus
                                                </flux:button>
                                            </form>
                                        </x-admin-can-edit>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada tim khusus ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($teams->hasPages())
                <div class="mt-4">
                    {{ $teams->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
