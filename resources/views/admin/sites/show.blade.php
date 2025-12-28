<x-layouts.app title="Site Details">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-start">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Site</flux:heading>
                <flux:subheading>Informasi lengkap tentang {{ $site->site_name }}</flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button variant="ghost" href="{{ route('admin.sites.edit', $site) }}" wire:navigate icon="pencil">
                    Ubah
                </flux:button>
                <flux:button variant="ghost" href="{{ route('admin.sites.index') }}" wire:navigate>
                    Back to List
                </flux:button>
            </div>
        </div>

        {{-- Site Overview --}}
        <flux:card>
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0">
                    <div class="h-24 w-24 rounded-lg bg-purple-500 flex items-center justify-center text-white text-xl font-semibold">
                        <flux:icon.building-office class="size-12" />
                    </div>
                </div>

                <div class="flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <flux:heading size="lg" class="mb-1">{{ $site->site_name }}</flux:heading>
                            {{-- <p class="text-sm text-gray-600 mb-3">ID: {{ $site->site_id }}</p> --}}
                            <div class="flex items-center gap-3">
                                <flux:badge
                                    :color="match($site->status) {
                                        'active' => 'green',
                                        'inactive' => 'red',
                                        'maintenance' => 'yellow',
                                        default => 'gray'
                                    }">
                                    {{ ucfirst($site->status) }}
                                </flux:badge>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 text-sm">
                        <div>
                            <span class="text-gray-500">Area:</span>
                            <span class="ml-2 font-medium">{{ $site->area }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Region:</span>
                            <span class="ml-2 font-medium">{{ $site->region }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </flux:card>

        {{-- Location Information --}}
        <flux:card>
            <flux:heading size="lg" class="mb-4">Location Information</flux:heading>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500">Address</label>
                    <p class="mt-1 text-sm">{{ $site->alamat }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Latitude</label>
                    <p class="mt-1 text-sm font-mono">{{ $site->latitude ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Longitude</label>
                    <p class="mt-1 text-sm font-mono">{{ $site->longitude ?? '-' }}</p>
                </div>
                @if($site->latitude && $site->longitude)
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500 mb-2 block">Map Location</label>
                        <div id="map" style="height: 400px; border-radius: 8px; overflow: hidden;"></div>
                        <p class="mt-2">
                            <a href="https://www.google.com/maps?q={{ $site->latitude }},{{ $site->longitude }}"
                               target="_blank"
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                Buka di Google Maps →
                            </a>
                        </p>
                    </div>
                @else
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 italic">Koordinat GPS belum diset untuk site ini</p>
                    </div>
                @endif
            </div>
        </flux:card>

        @if($site->latitude && $site->longitude)
        @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
            crossorigin=""/>
        @endpush

        @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
        <script>
            const map = L.map('map').setView([{{ $site->latitude }}, {{ $site->longitude }}], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19,
            }).addTo(map);

            const marker = L.marker([{{ $site->latitude }}, {{ $site->longitude }}]).addTo(map);

            marker.bindPopup(`
                <div style="text-align: center;">
                    <strong>{{ $site->site_name }}</strong><br>
                    <small>{{ $site->site_id }}</small><br>
                    <small class="text-gray-500">{{ $site->latitude }}, {{ $site->longitude }}</small>
                </div>
            `).openPopup();
        </script>
        @endpush
        @endif

        {{-- PIC Engineer --}}
        <flux:card>
            <flux:heading size="lg" class="mb-4">PIC Engineer</flux:heading>
            @if($site->picEngineer)
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr($site->picEngineer->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ $site->picEngineer->name }}</p>
                        <p class="text-sm text-gray-500">{{ $site->picEngineer->email }}</p>
                        <p class="text-sm text-gray-500">{{ $site->picEngineer->no_hp ?? '-' }}</p>
                    </div>
                    <div class="ml-auto">
                        <flux:badge color="green">
                            {{ str_replace('_', ' ', ucfirst($site->picEngineer->role)) }}
                        </flux:badge>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-500">No PIC Engineer assigned</p>
            @endif
        </flux:card>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <flux:card>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Trouble Tickets</p>
                        <p class="text-2xl font-bold mt-1">{{ $site->troubleTickets->count() }}</p>
                    </div>
                    <flux:icon.ticket class="size-8 text-blue-500" variant="outline" />
                </div>
            </flux:card>

            <flux:card>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Open Tickets</p>
                        <p class="text-2xl font-bold mt-1">{{ $site->troubleTickets->whereIn('status', ['open', 'assigned', 'in_progress'])->count() }}</p>
                    </div>
                    <flux:icon.exclamation-circle class="size-8 text-yellow-500" variant="outline" />
                </div>
            </flux:card>

            <flux:card>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">MBP Requests</p>
                        <p class="text-2xl font-bold mt-1">{{ $site->mbpRequests->count() }}</p>
                    </div>
                    <flux:icon.bolt class="size-8 text-orange-500" variant="outline" />
                </div>
            </flux:card>
        </div>

        {{-- Recent Trouble Tickets --}}
        <flux:card>
            <div class="flex justify-between items-center mb-4">
                <flux:heading size="lg">Recent Trouble Tickets</flux:heading>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID TT</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Engineer</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buatd</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($site->troubleTickets->take(10) as $ticket)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium">{{ $ticket->ticket_number }}</td>
                                <td class="px-4 py-3 text-sm capitalize">{{ $ticket->jenis_tt }}</td>
                                <td class="px-4 py-3 text-sm">{{ $ticket->engineer?->name ?? 'Unassigned' }}</td>
                                <td class="px-4 py-3">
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
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-sm text-gray-500 text-center">No trouble tickets found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </flux:card>

        {{-- Recent MBP Requests --}}
        <flux:card>
            <div class="flex justify-between items-center mb-4">
                <flux:heading size="lg">Recent MBP Requests</flux:heading>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Request ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Engineer</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buatd</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($site->mbpRequests->take(10) as $mbp)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium">{{ $mbp->request_id }}</td>
                                <td class="px-4 py-3 text-sm">{{ $mbp->engineer?->name ?? 'Unassigned' }}</td>
                                <td class="px-4 py-3">
                                    <flux:badge
                                        :color="match($mbp->status) {
                                            'pending' => 'yellow',
                                            'assigned' => 'blue',
                                            'on_progress' => 'purple',
                                            'completed' => 'green',
                                            'cancelled' => 'red',
                                            default => 'gray'
                                        }"
                                        size="sm">
                                        {{ ucfirst(str_replace('_', ' ', $mbp->status)) }}
                                    </flux:badge>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $mbp->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-sm text-gray-500 text-center">No MBP requests found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </flux:card>

        {{-- Site Information --}}
        <flux:card>
            <flux:heading size="lg" class="mb-4">Site Information</flux:heading>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- <div>
                    <label class="text-sm font-medium text-gray-500">Site ID</label>
                    <p class="mt-1 text-sm font-mono">{{ $site->site_id }}</p>
                </div> --}}
                <div>
                    <label class="text-sm font-medium text-gray-500">Status</label>
                    <p class="mt-1">
                        <flux:badge
                            :color="match($site->status) {
                                'active' => 'green',
                                'inactive' => 'red',
                                'maintenance' => 'yellow',
                                default => 'gray'
                            }">
                            {{ ucfirst($site->status) }}
                        </flux:badge>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Buatd At</label>
                    <p class="mt-1 text-sm">{{ $site->created_at->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Last Perbaruid</label>
                    <p class="mt-1 text-sm">{{ $site->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </flux:card>
    </div>
</x-layouts.app>
