<x-layouts.app title="Detail Tim Khusus">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Tim Khusus</flux:heading>
                <flux:subheading>Informasi lengkap tim khusus</flux:subheading>
            </div>
            <div class="flex gap-3">
                <flux:button variant="ghost" href="{{ route('admin.special-teams.index') }}" wire:navigate icon="arrow-left">
                    Kembali
                </flux:button>
                <flux:button variant="primary" href="{{ route('admin.special-teams.edit', $specialTeam) }}" wire:navigate icon="pencil">
                    Ubah
                </flux:button>
            </div>
        </div>

        {{-- Team Information --}}
        <flux:card>
            <div class="space-y-4">
                <flux:heading size="lg">Informasi Tim</flux:heading>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Tim</label>
                        <p class="mt-1 text-base font-semibold text-gray-900">{{ $specialTeam->team_name }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Tipe Tim</label>
                        <p class="mt-1">
                            <flux:badge
                                :color="match($specialTeam->team_type) {
                                    'civil' => 'blue',
                                    'elektrik' => 'yellow',
                                    'mekanikal' => 'green',
                                    default => 'gray'
                                }"
                                size="sm">
                                {{ ucfirst($specialTeam->team_type) }}
                            </flux:badge>
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Area Kerja</label>
                        <p class="mt-1 text-base text-gray-900">{{ $specialTeam->area_kerja }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <p class="mt-1">
                            <flux:badge :color="$specialTeam->is_active ? 'green' : 'red'" size="sm">
                                {{ $specialTeam->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </flux:badge>
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Dibuat Pada</label>
                        <p class="mt-1 text-base text-gray-900">{{ $specialTeam->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Terakhir Diperbarui</label>
                        <p class="mt-1 text-base text-gray-900">{{ $specialTeam->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </flux:card>

        {{-- Assignment History --}}
        <flux:card>
            <div class="space-y-4">
                <flux:heading size="lg">Riwayat Penugasan</flux:heading>

                @if($specialTeam->assignments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Trouble Ticket
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal Penugasan
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Catatan
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($specialTeam->assignments as $assignment)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $assignment->troubleTicket->ticket_number ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $assignment->assigned_at?->format('d M Y H:i') ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <flux:badge
                                                :color="match($assignment->status) {
                                                    'assigned' => 'blue',
                                                    'in_progress' => 'yellow',
                                                    'completed' => 'green',
                                                    'cancelled' => 'red',
                                                    default => 'gray'
                                                }"
                                                size="sm">
                                                {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                                            </flux:badge>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $assignment->notes ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">Belum ada penugasan untuk tim ini</p>
                    </div>
                @endif
            </div>
        </flux:card>

        {{-- Delete Team --}}
        <flux:card class="border-red-200">
            <div class="space-y-3">
                <flux:heading size="lg" class="text-red-600">Zona Berbahaya</flux:heading>
                <p class="text-sm text-gray-600">
                    Setelah Anda menghapus tim ini, semua data terkait akan terpengaruh. Tindakan ini tidak dapat dibatalkan.
                </p>
                <form method="POST" action="{{ route('admin.special-teams.destroy', $specialTeam) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tim khusus ini? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger">
                        Hapus Tim Khusus
                    </flux:button>
                </form>
            </div>
        </flux:card>
    </div>
</x-layouts.app>
