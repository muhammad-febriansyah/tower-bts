<x-layouts.app title="Detail Pengguna">

    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-start">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Pengguna</flux:heading>
                <flux:subheading>Informasi lengkap pengguna</flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button variant="ghost" href="{{ route('admin.users.edit', $user) }}" wire:navigate icon="pencil">
                    Ubah
                </flux:button>
                <flux:button variant="ghost" href="{{ route('admin.users.index') }}" wire:navigate>
                    Kembali ke Daftar
                </flux:button>
            </div>
        </div>

        {{-- User Profile Card --}}
        <flux:card>
            <div class="flex items-start gap-6">
                {{-- Avatar --}}
                <div class="flex-shrink-0">
                    <div class="h-24 w-24 rounded-full bg-blue-500 flex items-center justify-center text-white text-3xl font-semibold">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                </div>

                {{-- User Info --}}
                <div class="flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <flux:heading size="lg" class="mb-1">{{ $user->name }}</flux:heading>
                            <div class="flex items-center gap-3 mb-3">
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
                                <flux:badge :color="$user->is_active ? 'green' : 'red'">
                                    {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </flux:badge>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Email:</span>
                            <span class="ml-2 font-medium">{{ $user->email }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Bergabung:</span>
                            <span class="ml-2 font-medium">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </flux:card>

        {{-- Contact Information --}}
        <flux:card>
            <flux:heading size="lg" class="mb-4">Informasi Kontak</flux:heading>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-500">Nomor Telepon</label>
                    <p class="mt-1 text-sm">{{ $user->no_hp ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">WhatsApp</label>
                    <p class="mt-1 text-sm">{{ $user->whatsapp ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500">Alamat</label>
                    <p class="mt-1 text-sm">{{ $user->alamat ?? '-' }}</p>
                </div>
            </div>
        </flux:card>

        {{-- Company Information (for Mitra) --}}
        @if($user->role === 'mitra')
            <flux:card>
                <flux:heading size="lg" class="mb-4">Informasi Perusahaan</flux:heading>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Perusahaan</label>
                        <p class="mt-1 text-sm">{{ $user->company_name ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nomor Kontrak</label>
                        <p class="mt-1 text-sm">{{ $user->contract_number ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Mulai Kontrak</label>
                        <p class="mt-1 text-sm">{{ $user->contract_start?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Akhir Kontrak</label>
                        <p class="mt-1 text-sm">{{ $user->contract_end?->format('d M Y') ?? '-' }}</p>
                    </div>
                </div>
            </flux:card>
        @endif

        {{-- Statistics (for Engineers/Mitra) --}}
        @if(in_array($user->role, ['engineer', 'mitra']))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <flux:card>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Tiket Ditugaskan</p>
                            <p class="text-2xl font-bold mt-1">{{ $user->assignedTroubleTickets()->count() }}</p>
                        </div>
                        <flux:icon.ticket class="size-8 text-blue-500" variant="outline" />
                    </div>
                </flux:card>

                <flux:card>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Tiket Selesai</p>
                            <p class="text-2xl font-bold mt-1">{{ $user->assignedTroubleTickets()->where('status', 'completed')->count() }}</p>
                        </div>
                        <flux:icon.check-circle class="size-8 text-green-500" variant="outline" />
                    </div>
                </flux:card>

                <flux:card>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Permintaan Budget</p>
                            <p class="text-2xl font-bold mt-1">{{ $user->budgetRequests()->count() }}</p>
                        </div>
                        <flux:icon.banknotes class="size-8 text-yellow-500" variant="outline" />
                    </div>
                </flux:card>
            </div>
        @endif

        {{-- Recent Activities - HIDDEN --}}
        {{--
        <flux:card>
            <flux:heading size="lg" class="mb-4">Aktivitas Terbaru</flux:heading>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aktivitas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modul</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($user->activityLogs()->latest()->limit(10)->get() as $activity)
                            <tr>
                                <td class="px-4 py-3">
                                    <flux:badge
                                        :color="match($activity->activity_type) {
                                            'create' => 'green',
                                            'update' => 'blue',
                                            'delete' => 'red',
                                            'login' => 'purple',
                                            default => 'gray'
                                        }"
                                        size="sm">
                                        {{ ucfirst($activity->activity_type) }}
                                    </flux:badge>
                                </td>
                                <td class="px-4 py-3 text-sm capitalize">{{ str_replace('_', ' ', $activity->module) }}</td>
                                <td class="px-4 py-3 text-sm">{{ $activity->description }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $activity->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-sm text-gray-500 text-center">Tidak ada aktivitas terbaru</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </flux:card>
        --}}

        {{-- Account Information --}}
        <flux:card>
            <flux:heading size="lg" class="mb-4">Informasi Akun</flux:heading>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-500">ID Pengguna</label>
                    <p class="mt-1 text-sm font-mono">{{ $user->id }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Status Akun</label>
                    <p class="mt-1">
                        <flux:badge :color="$user->is_active ? 'green' : 'red'">
                            {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </flux:badge>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Dibuat Pada</label>
                    <p class="mt-1 text-sm">{{ $user->created_at->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Terakhir Diperbarui</label>
                    <p class="mt-1 text-sm">{{ $user->updated_at->format('d M Y H:i') }}</p>
                </div>
                @if($user->email_verified_at)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email Terverifikasi</label>
                        <p class="mt-1 text-sm">{{ $user->email_verified_at->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>
        </flux:card>
    </div>
    
</x-layouts.app>
