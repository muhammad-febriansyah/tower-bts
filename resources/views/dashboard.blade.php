<x-layouts.app title="Dashboard">

    @if(auth()->user()->role === 'admin')
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Dashboard</flux:heading>
            <flux:subheading>Ringkasan statistik sistem dan aktivitas</flux:subheading>
        </div>

        {{-- Statistics Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Users Stats --}}
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Pengguna</flux:heading>
                    <flux:icon.users class="size-8 text-blue-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_users']) }}</div>
                <div class="text-sm text-gray-500">
                    {{ number_format($stats['active_users']) }} aktif
                </div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Engineer</flux:heading>
                    <flux:icon.wrench-screwdriver class="size-8 text-green-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_engineers']) }}</div>
                <div class="text-sm text-gray-500">Personel lapangan</div>
            </flux:card>

            {{-- Sites Stats --}}
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Site</flux:heading>
                    <flux:icon.building-office class="size-8 text-purple-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_sites']) }}</div>
                <div class="text-sm text-gray-500">
                    {{ number_format($stats['active_sites']) }} aktif
                </div>
            </flux:card>

            {{-- Tickets Stats --}}
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Trouble Ticket</flux:heading>
                    <flux:icon.ticket class="size-8 text-red-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_trouble_tickets']) }}</div>
                <div class="text-sm text-gray-500">
                    {{ number_format($stats['open_tickets']) }} terbuka, {{ number_format($stats['in_progress_tickets']) }} dalam proses
                </div>
            </flux:card>

            {{-- Budget Stats --}}
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Budget Tertunda</flux:heading>
                    <flux:icon.banknotes class="size-8 text-yellow-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['pending_budget_requests']) }}</div>
                <div class="text-sm text-gray-500">Menunggu persetujuan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Budget Operasional</flux:heading>
                    <flux:icon.currency-dollar class="size-8 text-green-600" variant="outline" />
                </div>
                <div class="text-3xl font-bold">Rp {{ number_format($stats['total_budget_operasional']) }}</div>
                <div class="text-sm text-gray-500">Total dialokasikan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">MBP Aktif</flux:heading>
                    <flux:icon.bolt class="size-8 text-orange-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['active_mbp_requests']) }}</div>
                <div class="text-sm text-gray-500">Ditugaskan/Dalam proses</div>
            </flux:card>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Trouble Tickets by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Trouble Ticket Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($ticketsByStatus as $status => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $status) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full"
                                     style="width: {{ ($count / $stats['total_trouble_tickets']) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada tiket ditemukan</p>
                    @endforelse
                </div>
            </flux:card>

            {{-- Trouble Tickets by Type --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Trouble Ticket Berdasarkan Jenis</flux:heading>
                <div class="space-y-3">
                    @forelse($ticketsByType as $type => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $type) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-green-600 h-2.5 rounded-full"
                                     style="width: {{ ($count / $stats['total_trouble_tickets']) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada tiket ditemukan</p>
                    @endforelse
                </div>
            </flux:card>

            {{-- Budget Requests by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Permintaan Budget Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($budgetRequestsByStatus as $status => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $status) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                @php
                                    $color = match($status) {
                                        'pending' => 'bg-yellow-600',
                                        'approved' => 'bg-green-600',
                                        'rejected' => 'bg-red-600',
                                        default => 'bg-blue-600'
                                    };
                                @endphp
                                <div class="{{ $color }} h-2.5 rounded-full"
                                     style="width: {{ ($count / array_sum($budgetRequestsByStatus->toArray())) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada permintaan budget ditemukan</p>
                    @endforelse
                </div>
            </flux:card>

            {{-- Users by Role --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Pengguna Berdasarkan Role</flux:heading>
                <div class="space-y-3">
                    @forelse($usersByRole as $role => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $role) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-purple-600 h-2.5 rounded-full"
                                     style="width: {{ ($count / $stats['total_users']) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada pengguna ditemukan</p>
                    @endforelse
                </div>
            </flux:card>
        </div>

        {{-- Data Tables Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Recent Trouble Tickets --}}
            <flux:card>
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Trouble Ticket Terbaru</flux:heading>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID TT</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Site</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Engineer</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentTickets as $ticket)
                                <tr>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->ticket_number }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->site?->site_name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->engineer?->name ?? 'Belum ditugaskan' }}</td>
                                    <td class="px-3 py-2">
                                        <flux:badge
                                            :color="match($ticket->status) {
                                                'open' => 'yellow',
                                                'assigned' => 'blue',
                                                'in_progress' => 'purple',
                                                'completed' => 'green',
                                                'closed' => 'gray',
                                                default => 'gray'
                                            }"
                                            size="sm">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </flux:badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada tiket terbaru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>

            {{-- Pending Budget Requests --}}
            <flux:card>
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Permintaan Budget Tertunda</flux:heading>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">No Budget</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pendingBudgets as $budget)
                                <tr>
                                    <td class="px-3 py-2 text-sm">{{ $budget->no_budget }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $budget->requester?->name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-sm">Rp {{ number_format($budget->jumlah) }}</td>
                                    <td class="px-3 py-2">
                                        <flux:badge color="blue" size="sm">
                                            {{ $budget->troubleTicket ? 'TT' : 'Lumpsum' }}
                                        </flux:badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada permintaan budget tertunda</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>
        </div>
    </div>
    @elseif(auth()->user()->role === 'hd_rss')
    {{-- HD RSS Dashboard --}}
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Dashboard HD RSS</flux:heading>
            <flux:subheading>Manajemen Trouble Ticket dan Permintaan MBP</flux:subheading>
        </div>

        {{-- Statistics Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Trouble Ticket</flux:heading>
                    <flux:icon.ticket class="size-8 text-red-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_trouble_tickets']) }}</div>
                <div class="text-sm text-gray-500">Semua tiket</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Tiket Terbuka</flux:heading>
                    <flux:icon.exclamation-circle class="size-8 text-yellow-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['open_tickets']) }}</div>
                <div class="text-sm text-gray-500">Belum ditugaskan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Tiket Ditugaskan</flux:heading>
                    <flux:icon.user-circle class="size-8 text-blue-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['assigned_tickets']) }}</div>
                <div class="text-sm text-gray-500">Sudah ditugaskan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Dalam Proses</flux:heading>
                    <flux:icon.arrow-path class="size-8 text-purple-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['in_progress_tickets']) }}</div>
                <div class="text-sm text-gray-500">Sedang dikerjakan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">MBP Aktif</flux:heading>
                    <flux:icon.bolt class="size-8 text-orange-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['active_mbp_requests']) }}</div>
                <div class="text-sm text-gray-500">Ditugaskan/Proses</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">MBP Tertunda</flux:heading>
                    <flux:icon.clock class="size-8 text-yellow-600" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['pending_mbp']) }}</div>
                <div class="text-sm text-gray-500">Menunggu assignment</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Engineer</flux:heading>
                    <flux:icon.wrench-screwdriver class="size-8 text-green-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_engineers']) }}</div>
                <div class="text-sm text-gray-500">Personel lapangan</div>
            </flux:card>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Trouble Tickets by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Trouble Ticket Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($ticketsByStatus as $status => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $status) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                @php
                                    $color = match($status) {
                                        'open' => 'bg-yellow-600',
                                        'assigned' => 'bg-blue-600',
                                        'in_progress' => 'bg-purple-600',
                                        'completed' => 'bg-green-600',
                                        'closed' => 'bg-gray-600',
                                        default => 'bg-gray-600'
                                    };
                                    $totalTickets = array_sum($ticketsByStatus->toArray());
                                @endphp
                                <div class="{{ $color }} h-2.5 rounded-full"
                                     style="width: {{ $totalTickets > 0 ? ($count / $totalTickets) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada tiket ditemukan</p>
                    @endforelse
                </div>
            </flux:card>

            {{-- Quick Actions --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Aksi Cepat</flux:heading>
                <div class="space-y-3">
                    <flux:button variant="primary" href="{{ route('tickets.create') }}" wire:navigate icon="plus" class="w-full">
                        Buat Trouble Ticket Baru
                    </flux:button>
                    <flux:button variant="outline" href="{{ route('tickets.index') }}" wire:navigate icon="ticket" class="w-full">
                        Lihat Semua Trouble Ticket
                    </flux:button>
                    <flux:button variant="outline" href="{{ route('mbp.index') }}" wire:navigate icon="bolt" class="w-full">
                        Kelola Permintaan MBP
                    </flux:button>
                </div>
            </flux:card>
        </div>

        {{-- Data Tables Row --}}
        <div class="grid grid-cols-1 gap-6">
            {{-- Recent Trouble Tickets --}}
            <flux:card>
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Trouble Ticket Terbaru</flux:heading>
                    <flux:button variant="ghost" size="sm" href="{{ route('tickets.index') }}" wire:navigate>
                        Lihat Semua
                    </flux:button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID TT</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Site</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Engineer</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentTickets as $ticket)
                                <tr>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->ticket_number }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->site?->site_name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->engineer?->name ?? 'Belum ditugaskan' }}</td>
                                    <td class="px-3 py-2">
                                        <flux:badge
                                            :color="match($ticket->status) {
                                                'open' => 'yellow',
                                                'assigned' => 'blue',
                                                'in_progress' => 'purple',
                                                'completed' => 'green',
                                                'closed' => 'gray',
                                                default => 'gray'
                                            }"
                                            size="sm">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </flux:badge>
                                    </td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada tiket terbaru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>

            {{-- Recent MBP Requests --}}
            @if(isset($recentMbp))
            <flux:card>
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Permintaan MBP Terbaru</flux:heading>
                    <flux:button variant="ghost" size="sm" href="{{ route('mbp.index') }}" wire:navigate>
                        Lihat Semua
                    </flux:button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID MBP</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Engineer</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentMbp as $mbp)
                                <tr>
                                    <td class="px-3 py-2 text-sm">MBP-{{ str_pad($mbp->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $mbp->engineer?->name ?? 'Belum ditugaskan' }}</td>
                                    <td class="px-3 py-2">
                                        <flux:badge
                                            :color="match($mbp->status) {
                                                'submitted' => 'yellow',
                                                'assigned' => 'blue',
                                                'on_progress' => 'purple',
                                                'completed' => 'green',
                                                default => 'gray'
                                            }"
                                            size="sm">
                                            {{ ucfirst(str_replace('_', ' ', $mbp->status)) }}
                                        </flux:badge>
                                    </td>
                                    <td class="px-3 py-2 text-sm">{{ $mbp->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada permintaan MBP terbaru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>
            @endif
        </div>
    </div>
    @elseif(in_array(auth()->user()->role, ['rss', 'manager_operasional_rss']))
    {{-- RSS Dashboard --}}
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Dashboard RSS - {{ auth()->user()->area_kerja ?? 'Semua Area' }}</flux:heading>
            <flux:subheading>Manajemen Budget dan Monitoring Trouble Ticket untuk wilayah Anda</flux:subheading>
        </div>

        {{-- Statistics Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Budget Tertunda</flux:heading>
                    <flux:icon.banknotes class="size-8 text-yellow-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['pending_budget_requests']) }}</div>
                <div class="text-sm text-gray-500">Menunggu persetujuan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Disetujui Hari Ini</flux:heading>
                    <flux:icon.check-circle class="size-8 text-green-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['approved_today']) }}</div>
                <div class="text-sm text-gray-500">Budget yang disetujui</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Ditransfer</flux:heading>
                    <flux:icon.arrow-right-circle class="size-8 text-blue-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_transferred']) }}</div>
                <div class="text-sm text-gray-500">Budget tersalurkan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Trouble Ticket</flux:heading>
                    <flux:icon.ticket class="size-8 text-red-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_trouble_tickets']) }}</div>
                <div class="text-sm text-gray-500">
                    {{ number_format($stats['open_tickets']) }} terbuka, {{ number_format($stats['in_progress_tickets']) }} proses
                </div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">MBP Aktif</flux:heading>
                    <flux:icon.bolt class="size-8 text-orange-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['active_mbp_requests']) }}</div>
                <div class="text-sm text-gray-500">Sedang ditugaskan</div>
            </flux:card>

            <flux:card class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm" class="text-gray-500">Total Engineer</flux:heading>
                    <flux:icon.wrench-screwdriver class="size-8 text-purple-500" variant="outline" />
                </div>
                <div class="text-3xl font-bold">{{ number_format($stats['total_engineers']) }}</div>
                <div class="text-sm text-gray-500">Personel lapangan</div>
            </flux:card>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Budget Requests by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Permintaan Budget Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($budgetRequestsByStatus as $status => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $status) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                @php
                                    $color = match($status) {
                                        'pending' => 'bg-yellow-600',
                                        'approved' => 'bg-green-600',
                                        'rejected' => 'bg-red-600',
                                        'transferred' => 'bg-blue-600',
                                        default => 'bg-gray-600'
                                    };
                                    $totalBudgets = array_sum($budgetRequestsByStatus->toArray());
                                @endphp
                                <div class="{{ $color }} h-2.5 rounded-full"
                                     style="width: {{ $totalBudgets > 0 ? ($count / $totalBudgets) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada permintaan budget ditemukan</p>
                    @endforelse
                </div>
            </flux:card>

            {{-- Trouble Tickets by Status --}}
            <flux:card>
                <flux:heading size="lg" class="mb-4">Trouble Ticket Berdasarkan Status</flux:heading>
                <div class="space-y-3">
                    @forelse($ticketsByStatus as $status => $count)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $status) }}</span>
                                <span class="text-sm font-semibold">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                @php
                                    $totalTickets = array_sum($ticketsByStatus->toArray());
                                @endphp
                                <div class="bg-blue-600 h-2.5 rounded-full"
                                     style="width: {{ $totalTickets > 0 ? ($count / $totalTickets) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada tiket ditemukan</p>
                    @endforelse
                </div>
            </flux:card>
        </div>

        {{-- Data Tables Row --}}
        <div class="grid grid-cols-1 gap-6">
            {{-- Pending Budget Requests --}}
            <flux:card>
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Permintaan Budget Tertunda</flux:heading>
                    <flux:button variant="ghost" size="sm" href="{{ route('budgets.index') }}" wire:navigate>
                        Lihat Semua
                    </flux:button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">No Budget</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pendingBudgets as $budget)
                                <tr>
                                    <td class="px-3 py-2 text-sm">{{ $budget->no_budget }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $budget->requester?->name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-sm">Rp {{ number_format($budget->jumlah) }}</td>
                                    <td class="px-3 py-2">
                                        <flux:badge color="blue" size="sm">
                                            {{ $budget->troubleTicket ? 'TT' : 'Lumpsum' }}
                                        </flux:badge>
                                    </td>
                                    <td class="px-3 py-2 text-sm">{{ $budget->created_at->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2">
                                        <flux:button variant="ghost" size="xs" href="{{ route('budgets.show', $budget->id) }}" wire:navigate>
                                            Review
                                        </flux:button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada permintaan budget tertunda</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>

            {{-- Recent Trouble Tickets --}}
            <flux:card>
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Trouble Ticket Terbaru</flux:heading>
                    <flux:button variant="ghost" size="sm" href="{{ route('tickets.index') }}" wire:navigate>
                        Lihat Semua
                    </flux:button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID TT</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Site</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Engineer</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentTickets as $ticket)
                                <tr>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->ticket_number }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->site?->site_name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-sm">{{ $ticket->engineer?->name ?? 'Belum ditugaskan' }}</td>
                                    <td class="px-3 py-2">
                                        <flux:badge
                                            :color="match($ticket->priority) {
                                                'urgent' => 'red',
                                                'high' => 'orange',
                                                'medium' => 'yellow',
                                                'low' => 'blue',
                                                default => 'gray'
                                            }"
                                            size="sm">
                                            {{ ucfirst($ticket->priority) }}
                                        </flux:badge>
                                    </td>
                                    <td class="px-3 py-2">
                                        <flux:badge
                                            :color="match($ticket->status) {
                                                'open' => 'yellow',
                                                'assigned' => 'blue',
                                                'in_progress' => 'purple',
                                                'completed' => 'green',
                                                'closed' => 'gray',
                                                default => 'gray'
                                            }"
                                            size="sm">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </flux:badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada tiket terbaru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>
        </div>
    </div>
    @else
    {{-- Other roles see placeholder with info --}}
    <div class="space-y-6">
        <div>
            <flux:heading size="xl" class="mb-2">Dashboard</flux:heading>
            <flux:subheading>Selamat datang, {{ auth()->user()->name }}</flux:subheading>
        </div>

        <flux:card class="p-8 text-center">
            <flux:icon.device-phone-mobile class="size-16 mx-auto mb-4 text-gray-400" />
            <flux:heading size="lg" class="mb-2">Gunakan Mobile App</flux:heading>
            <p class="text-gray-600 mb-4">
                Role Anda ({{ auth()->user()->role }}) dirancang untuk menggunakan aplikasi mobile Flutter.
            </p>
            <p class="text-sm text-gray-500">
                Silakan download aplikasi mobile untuk mengakses fitur lengkap.
            </p>
        </flux:card>
    </div>
    @endif
</x-layouts.app>
