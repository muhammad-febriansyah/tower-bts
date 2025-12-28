<x-layouts.app title="Manajemen Pengguna">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Manajemen Pengguna</flux:heading>
                <flux:subheading>Kelola semua pengguna sistem dan peran mereka</flux:subheading>
            </div>
            <x-admin-can-edit>
                <flux:button href="{{ route('admin.users.create') }}" wire:navigate icon="plus">
                    Tambah Pengguna
                </flux:button>
            </x-admin-can-edit>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <flux:callout variant="success">
                {{ session('success') }}
            </flux:callout>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <flux:callout variant="danger">
                {{ session('error') }}
            </flux:callout>
        @endif

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Search --}}
                <div>
                    <flux:input
                        name="search"
                        placeholder="Cari berdasarkan nama atau email..."
                        value="{{ request('search') }}"
                        icon="magnifying-glass"
                    />
                </div>

                {{-- Role Filter --}}
                <div>
                    <flux:select name="role" placeholder="Filter berdasarkan peran">
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager_operasional_rss" {{ request('role') === 'manager_operasional_rss' ? 'selected' : '' }}>Manager Operasional RSS</option>
                        <option value="rss" {{ request('role') === 'rss' ? 'selected' : '' }}>RSS</option>
                        <option value="hd_rss" {{ request('role') === 'hd_rss' ? 'selected' : '' }}>HD RSS</option>
                        <option value="engineer" {{ request('role') === 'engineer' ? 'selected' : '' }}>Engineer</option>
                        <option value="mitra" {{ request('role') === 'mitra' ? 'selected' : '' }}>Mitra</option>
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
                    <flux:button type="button" variant="ghost" href="{{ route('admin.users.index') }}" wire:navigate>
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Users Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terdaftar</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $index => $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $users->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge
                                        :color="match($user->role) {
                                            'admin' => 'red',
                                            'manager_operasional_rss' => 'purple',
                                            'rss' => 'blue',
                                            'hd_rss' => 'yellow',
                                            'engineer' => 'green',
                                            'mitra' => 'gray',
                                            default => 'gray'
                                        }">
                                        {{ str_replace('_', ' ', ucfirst($user->role)) }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->no_hp ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">{{ $user->whatsapp ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge :color="$user->is_active ? 'green' : 'red'" size="sm">
                                        {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        {{-- Button Lihat - Blue --}}
                                        <a href="{{ route('admin.users.show', $user) }}"
                                           wire:navigate
                                           style="background-color: #3B82F6 !important; color: white !important;"
                                           class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-blue-500 hover:bg-blue-600 rounded-md transition-colors">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                            Lihat
                                        </a>

                                        <x-admin-can-edit>
                                            {{-- Button Ubah - Orange --}}
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                               wire:navigate
                                               style="background-color: #F97316 !important; color: white !important;"
                                               class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 rounded-md transition-colors">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                                Ubah
                                            </a>

                                            {{-- Button Toggle Status --}}
                                            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="inline">
                                                @csrf
                                                @if($user->is_active)
                                                    {{-- Nonaktifkan - Red --}}
                                                    <button type="submit"
                                                            style="background-color: #EF4444 !important; color: white !important;"
                                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-md transition-colors"
                                                            onclick="return confirm('Apakah Anda yakin ingin menonaktifkan pengguna ini?')">
                                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                        Nonaktifkan
                                                    </button>
                                                @else
                                                    {{-- Aktifkan - Green --}}
                                                    <button type="submit"
                                                            style="background-color: #10B981 !important; color: white !important;"
                                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-green-500 hover:bg-green-600 rounded-md transition-colors"
                                                            onclick="return confirm('Apakah Anda yakin ingin mengaktifkan pengguna ini?')">
                                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                        Aktifkan
                                                    </button>
                                                @endif
                                            </form>
                                        </x-admin-can-edit>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada pengguna ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($users->hasPages())
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
