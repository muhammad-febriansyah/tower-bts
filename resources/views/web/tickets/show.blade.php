<x-layouts.app title="Detail Trouble Ticket">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Trouble Ticket</flux:heading>
                <flux:subheading>{{ $ticket->ticket_number }}</flux:subheading>
            </div>
            <flux:button href="{{ route('tickets.index') }}" variant="ghost" icon="arrow-left">
                Kembali
            </flux:button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Information --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Ticket Info --}}
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Informasi Ticket</flux:heading>

                    <div class="space-y-4">
                        <div>
                            <flux:label>Nomor Ticket</flux:label>
                            <p class="text-gray-900 font-semibold text-lg">{{ $ticket->ticket_number }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <flux:label>Jenis Ticket</flux:label>
                                @php
                                    $jenisColors = [
                                        'kebersihan' => 'blue',
                                        'corrective' => 'yellow',
                                        'curative' => 'orange',
                                        'preventive' => 'green'
                                    ];
                                    $color = $jenisColors[$ticket->jenis_tt] ?? 'gray';
                                @endphp
                                <flux:badge color="{{ $color }}">
                                    {{ ucfirst($ticket->jenis_tt) }}
                                </flux:badge>
                            </div>

                            <div>
                                <flux:label>Status</flux:label>
                                @php
                                    $statusColors = [
                                        'open' => 'yellow',
                                        'assigned' => 'blue',
                                        'in_progress' => 'purple',
                                        'resolved' => 'green',
                                        'closed' => 'gray'
                                    ];
                                    $color = $statusColors[$ticket->status] ?? 'gray';
                                @endphp
                                <flux:badge color="{{ $color }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </flux:badge>
                            </div>
                        </div>

                        <div>
                            <flux:label>Judul Masalah</flux:label>
                            <p class="text-gray-900 font-medium">{{ $ticket->judul_masalah }}</p>
                        </div>

                        <div>
                            <flux:label>Deskripsi Masalah</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $ticket->deskripsi_masalah ?? '-' }}</p>
                        </div>

                        @if($ticket->catatan_tambahan)
                        <div>
                            <flux:label>Catatan Tambahan</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $ticket->catatan_tambahan }}</p>
                        </div>
                        @endif
                    </div>
                </flux:card>

                {{-- Site Info --}}
                @if($ticket->site)
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Informasi Site</flux:heading>

                    <div class="space-y-4">
                        {{-- <div>
                            <flux:label>Site ID</flux:label>
                            <p class="text-gray-900 font-semibold">{{ $ticket->site->site_id }}</p>
                        </div> --}}

                        <div>
                            <flux:label>Nama Site</flux:label>
                            <p class="text-gray-900">{{ $ticket->site->site_name }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <flux:label>Area</flux:label>
                                <p class="text-gray-900">{{ $ticket->site->area ?? '-' }}</p>
                            </div>

                            <div>
                                <flux:label>Region</flux:label>
                                <p class="text-gray-900">{{ $ticket->site->region ?? '-' }}</p>
                            </div>
                        </div>

                        @if($ticket->site->alamat)
                        <div>
                            <flux:label>Alamat</flux:label>
                            <p class="text-gray-900">{{ $ticket->site->alamat }}</p>
                        </div>
                        @endif
                    </div>
                </flux:card>
                @endif

                {{-- Documentations --}}
                @if($ticket->documentations->isNotEmpty())
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Dokumentasi</flux:heading>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($ticket->documentations as $doc)
                            <div class="relative group">
                                <img
                                    src="{{ Storage::url($doc->file_path) }}"
                                    alt="Documentation"
                                    class="w-full h-32 object-cover rounded-lg border border-gray-200"
                                />
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all rounded-lg flex items-center justify-center">
                                    <a
                                        href="{{ Storage::url($doc->file_path) }}"
                                        target="_blank"
                                        class="opacity-0 group-hover:opacity-100 text-white bg-blue-600 px-3 py-1 rounded text-sm"
                                    >
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </flux:card>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Status Summary --}}
                <flux:card class="bg-gray-50">
                    <flux:heading size="md" class="mb-4">Ringkasan</flux:heading>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dibuat:</span>
                            <span class="font-semibold">{{ $ticket->created_at->format('d M Y') }}</span>
                        </div>

                        @if($ticket->assigned_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ditugaskan:</span>
                            <span class="font-semibold">{{ $ticket->assigned_at->format('d M Y') }}</span>
                        </div>
                        @endif

                        @if($ticket->resolved_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Diselesaikan:</span>
                            <span class="font-semibold">{{ $ticket->resolved_at->format('d M Y') }}</span>
                        </div>
                        @endif

                        @if($ticket->closed_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ditutup:</span>
                            <span class="font-semibold">{{ $ticket->closed_at->format('d M Y') }}</span>
                        </div>
                        @endif
                    </div>
                </flux:card>

                {{-- People Involved --}}
                <flux:card>
                    <flux:heading size="md" class="mb-4">Tim</flux:heading>

                    <div class="space-y-3">
                        <div>
                            <flux:label>Dibuat Oleh</flux:label>
                            <p class="text-gray-900 font-medium">{{ $ticket->creator->name }}</p>
                            <p class="text-sm text-gray-500">{{ $ticket->creator->email }}</p>
                        </div>

                        @if($ticket->engineer)
                        <div>
                            <flux:label>Engineer</flux:label>
                            <p class="text-gray-900 font-medium">{{ $ticket->engineer->name }}</p>
                            <p class="text-sm text-gray-500">{{ $ticket->engineer->email }}</p>
                        </div>
                        @endif

                        {{-- @if($ticket->specialTeamAssignment)
                        <div>
                            <flux:label>Tim Khusus</flux:label>
                            <p class="text-gray-900 font-medium">{{ $ticket->specialTeamAssignment->specialTeam->name ?? '-' }}</p>
                        </div>
                        @endif --}}
                    </div>
                </flux:card>

                {{-- Budget Request --}}
                @if($ticket->budgetRequests->isNotEmpty())
                <flux:card class="bg-blue-50 border-blue-200">
                    <flux:heading size="md" class="mb-3">Budget Request</flux:heading>

                    @foreach($ticket->budgetRequests as $budget)
                    <div class="mb-3 last:mb-0">
                        <p class="text-sm font-semibold text-gray-900">{{ $budget->request_number }}</p>
                        <p class="text-xs text-gray-600">Rp {{ number_format($budget->estimasi_biaya, 0, ',', '.') }}</p>
                        <flux:badge color="blue" size="sm" class="mt-1">
                            {{ ucfirst($budget->status) }}
                        </flux:badge>
                    </div>
                    @endforeach
                </flux:card>
                @endif

                {{-- Actions --}}
                <flux:card class="bg-gray-50">
                    <div class="space-y-2">
                        <flux:button href="{{ route('tickets.index') }}" variant="ghost" class="w-full">
                            Kembali ke Daftar
                        </flux:button>
                    </div>
                </flux:card>
            </div>
        </div>
    </div>
</x-layouts.app>
