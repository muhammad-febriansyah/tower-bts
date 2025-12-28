<x-layouts.app title="Log Aktivitas">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Log Aktivitas</flux:heading>
                <flux:subheading>Pantau semua aktivitas pengguna dalam sistem</flux:subheading>
            </div>
        </div>

        {{-- Filters --}}
        <flux:card>
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Activity Type Filter --}}
                <div>
                    <flux:select name="activity_type" placeholder="Filter berdasarkan tipe">
                        <option value="">Semua Tipe</option>
                        <option value="create" {{ request('activity_type') === 'create' ? 'selected' : '' }}>Create</option>
                        <option value="update" {{ request('activity_type') === 'update' ? 'selected' : '' }}>Update</option>
                        <option value="delete" {{ request('activity_type') === 'delete' ? 'selected' : '' }}>Delete</option>
                        <option value="view" {{ request('activity_type') === 'view' ? 'selected' : '' }}>View</option>
                        <option value="login" {{ request('activity_type') === 'login' ? 'selected' : '' }}>Login</option>
                        <option value="logout" {{ request('activity_type') === 'logout' ? 'selected' : '' }}>Logout</option>
                    </flux:select>
                </div>

                {{-- Module Filter --}}
                <div>
                    <flux:select name="module" placeholder="Filter berdasarkan modul">
                        <option value="">Semua Modul</option>
                        <option value="user" {{ request('module') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="site" {{ request('module') === 'site' ? 'selected' : '' }}>Site</option>
                        <option value="report" {{ request('module') === 'report' ? 'selected' : '' }}>Report</option>
                        <option value="special-team" {{ request('module') === 'special-team' ? 'selected' : '' }}>Special Team</option>
                    </flux:select>
                </div>

                {{-- Start Date --}}
                <div>
                    <x-datepicker
                        name="start_date"
                        :value="request('start_date')"
                        placeholder="Pilih tanggal mulai"
                    />
                </div>

                {{-- End Date --}}
                <div>
                    <x-datepicker
                        name="end_date"
                        :value="request('end_date')"
                        placeholder="Pilih tanggal akhir"
                    />
                </div>

                {{-- Actions --}}
                <div class="flex gap-2 md:col-span-4">
                    <flux:button type="submit" variant="primary">
                        Filter
                    </flux:button>
                    <flux:button type="button" variant="ghost" href="{{ route('admin.activity-logs.index') }}" wire:navigate>
                        Reset
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Activity Logs Table --}}
        <flux:card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($activityLogs as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($log->user)
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8">
                                                <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-semibold">
                                                    {{ strtoupper(substr($log->user->name, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $log->user->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $log->user->email }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-500">System</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <flux:badge
                                        :color="match($log->activity_type) {
                                            'create' => 'green',
                                            'update' => 'blue',
                                            'delete' => 'red',
                                            'view' => 'gray',
                                            'login' => 'purple',
                                            'logout' => 'yellow',
                                            default => 'gray'
                                        }">
                                        {{ ucfirst($log->activity_type) }}
                                    </flux:badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ ucfirst($log->module) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 max-w-xs truncate">
                                        {{ $log->description ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-500">{{ $log->ip_address ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $log->created_at->format('d M Y') }}</div>
                                    <div class="text-sm text-gray-500">{{ $log->created_at->format('H:i:s') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        href="{{ route('admin.activity-logs.show', $log) }}"
                                        wire:navigate
                                        icon="eye">
                                        Detail
                                    </flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada log aktivitas ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($activityLogs->hasPages())
                <div class="mt-4">
                    {{ $activityLogs->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts.app>
