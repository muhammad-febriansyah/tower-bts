<x-layouts.app title="Detail Permintaan Anggaran">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Permintaan Anggaran</flux:heading>
                <flux:subheading>{{ $budget->request_number }}</flux:subheading>
            </div>
            <flux:button href="{{ route('budgets.index') }}" variant="ghost" icon="arrow-left">
                Kembali
            </flux:button>
        </div>

        {{-- Status Badge --}}
        <div class="flex items-center gap-4">
            @php
                $statusColors = [
                    'pending' => 'yellow',
                    'approved' => 'green',
                    'rejected' => 'red',
                    'transferred' => 'blue'
                ];
                $color = $statusColors[$budget->status] ?? 'gray';
            @endphp
            <flux:badge color="{{ $color }}" size="lg">
                {{ ucfirst($budget->status) }}
            </flux:badge>
            @if($budget->confirmed_at)
                <span class="text-sm text-gray-500">
                    Dikonfirmasi {{ $budget->confirmed_at->format('d M Y H:i') }} oleh {{ $budget->confirmer->name ?? 'N/A' }}
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Information --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Budget Request Info --}}
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Informasi Permintaan</flux:heading>

                    <div class="space-y-4">
                        <div>
                            <flux:label>Nomor Request</flux:label>
                            <p class="text-gray-900 font-semibold">{{ $budget->request_number }}</p>
                        </div>

                        <div>
                            <flux:label>Trouble Ticket</flux:label>
                            <p class="text-gray-900">
                                {{ $budget->troubleTicket->ticket_number ?? 'N/A' }}
                                @if($budget->troubleTicket)
                                    - {{ $budget->troubleTicket->judul_masalah }}
                                @endif
                            </p>
                        </div>

                        @if($budget->troubleTicket && $budget->troubleTicket->site)
                        <div>
                            <flux:label>Site</flux:label>
                            <p class="text-gray-900">
                                {{-- {{ $budget->troubleTicket->site->site_id }} - --}}{{ $budget->troubleTicket->site->site_name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $budget->troubleTicket->site->area }}, {{ $budget->troubleTicket->site->regional }}
                            </p>
                        </div>
                        @endif

                        <div>
                            <flux:label>Detail Spesifikasi</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $budget->detil_spesifikasi }}</p>
                        </div>

                        <div>
                            <flux:label>Estimasi Biaya</flux:label>
                            <p class="text-2xl font-bold text-blue-600">
                                Rp {{ number_format($budget->estimasi_biaya, 0, ',', '.') }}
                            </p>
                        </div>

                        @if($budget->catatan_rss)
                        <div>
                            <flux:label>Catatan RSS</flux:label>
                            <p class="text-gray-900">{{ $budget->catatan_rss }}</p>
                        </div>
                        @endif

                        @if($budget->confirmation_notes)
                        <div>
                            <flux:label>Catatan Konfirmasi</flux:label>
                            <p class="text-gray-900">{{ $budget->confirmation_notes }}</p>
                        </div>
                        @endif
                    </div>
                </flux:card>

                {{-- Transfer Info if exists --}}
                @if($budget->budgetTransfer)
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Informasi Transfer</flux:heading>

                    <div class="space-y-4">
                        <div>
                            <flux:label>Jumlah Transfer</flux:label>
                            <p class="text-2xl font-bold text-green-600">
                                Rp {{ number_format($budget->budgetTransfer->jumlah_transfer, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <flux:label>Tanggal Transfer</flux:label>
                            <p class="text-gray-900">
                                {{ $budget->budgetTransfer->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                </flux:card>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Requester Info --}}
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Pemohon</flux:heading>

                    <div class="space-y-3">
                        <div>
                            <flux:label>Nama</flux:label>
                            <p class="text-gray-900">{{ $budget->requester->name ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <flux:label>Email</flux:label>
                            <p class="text-gray-900">{{ $budget->requester->email ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <flux:label>Role</flux:label>
                            <p class="text-gray-900">{{ ucfirst($budget->requester->role ?? 'N/A') }}</p>
                        </div>

                        <div>
                            <flux:label>Tanggal Pengajuan</flux:label>
                            <p class="text-gray-900">{{ $budget->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </flux:card>

                {{-- Note for Engineer/Mitra --}}
                @if(in_array(auth()->user()->role, ['engineer', 'mitra']))
                <flux:card class="bg-blue-50 border-blue-200">
                    <div class="flex items-start gap-3 text-blue-800">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-sm">
                            <p class="font-semibold mb-1">Info</p>
                            <p>Permintaan budget Anda sedang diproses. Anda akan mendapat notifikasi jika ada update status.</p>
                        </div>
                    </div>
                </flux:card>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
