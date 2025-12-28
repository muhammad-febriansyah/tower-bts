<x-layouts.app title="Detail Log Aktivitas">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Log Aktivitas</flux:heading>
                <flux:subheading>Informasi lengkap tentang aktivitas ini</flux:subheading>
            </div>
            <flux:button href="{{ route('admin.activity-logs.index') }}" wire:navigate icon="arrow-left" variant="outline">
                Kembali
            </flux:button>
        </div>

        {{-- Activity Information --}}
        <flux:card>
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Informasi Aktivitas</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    {{-- Activity Type --}}
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tipe Aktivitas</dt>
                        <dd class="mt-1">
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
                        </dd>
                    </div>

                    {{-- Module --}}
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Modul</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($log->module) }}</dd>
                    </div>

                    {{-- Description --}}
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $log->description ?? '-' }}</dd>
                    </div>

                    {{-- Timestamp --}}
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Waktu</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $log->created_at->format('d M Y, H:i:s') }}
                            <span class="text-gray-500">({{ $log->created_at->diffForHumans() }})</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </flux:card>

        {{-- User Information --}}
        <flux:card>
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Informasi Pengguna</h3>
                @if($log->user)
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nama</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $log->user->name }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $log->user->email }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Role</dt>
                            <dd class="mt-1">
                                <flux:badge
                                    :color="match($log->user->role) {
                                        'admin' => 'red',
                                        'manager_operasional_rss' => 'purple',
                                        'rss' => 'blue',
                                        'hd_rss' => 'yellow',
                                        'engineer' => 'green',
                                        'mitra' => 'gray',
                                        default => 'gray'
                                    }">
                                    {{ str_replace('_', ' ', ucfirst($log->user->role)) }}
                                </flux:badge>
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-gray-500">Aktivitas sistem (tidak ada pengguna terkait)</p>
                @endif
            </div>
        </flux:card>

        {{-- Subject Information --}}
        @if($log->subject)
        <flux:card>
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Subject</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tipe</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ class_basename($log->subject_type) }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $log->subject_id }}</dd>
                    </div>
                </dl>
            </div>
        </flux:card>
        @endif

        {{-- Technical Information --}}
        <flux:card>
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Informasi Teknis</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    {{-- IP Address --}}
                    <div>
                        <dt class="text-sm font-medium text-gray-500">IP Address</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $log->ip_address ?? '-' }}</dd>
                    </div>

                    {{-- Location --}}
                    @if($log->latitude && $log->longitude)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Lokasi</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $log->latitude }}, {{ $log->longitude }}
                            <a href="https://www.google.com/maps?q={{ $log->latitude }},{{ $log->longitude }}"
                               target="_blank"
                               class="ml-2 text-blue-600 hover:text-blue-800">
                                Lihat di Maps
                            </a>
                        </dd>
                    </div>
                    @endif

                    {{-- Device Info --}}
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Device / Browser</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono break-all">{{ $log->device_info ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </flux:card>

        {{-- Properties --}}
        @if($log->properties && count($log->properties) > 0)
        <flux:card>
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Properties</h3>
                <pre class="bg-gray-50 rounded-lg p-4 overflow-x-auto text-sm"><code>{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</code></pre>
            </div>
        </flux:card>
        @endif
    </div>
</x-layouts.app>
