<x-layouts.app title="Detail Transfer Budget">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Transfer Budget</flux:heading>
                <flux:subheading>{{ $transfer->transfer_number }}</flux:subheading>
            </div>
            <flux:button href="{{ route('budget-transfers.index') }}" variant="ghost" icon="arrow-left">
                Kembali
            </flux:button>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <flux:card class="bg-green-50 border-green-200">
                <div class="flex items-center text-green-800">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </flux:card>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Information --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Transfer Info --}}
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Informasi Transfer</flux:heading>

                    <div class="space-y-4">
                        <div>
                            <flux:label>Nomor Transfer</flux:label>
                            <p class="text-gray-900 font-semibold text-lg">{{ $transfer->transfer_number }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <flux:label>Dari RSS</flux:label>
                                <p class="text-gray-900 font-medium">{{ $transfer->fromRss->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $transfer->fromRss->email ?? '' }}</p>
                            </div>

                            <div>
                                <flux:label>Ke Engineer</flux:label>
                                <p class="text-gray-900 font-medium">{{ $transfer->toEngineer->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $transfer->toEngineer->email ?? '' }}</p>
                            </div>
                        </div>

                        <div>
                            <flux:label>Jumlah Transfer</flux:label>
                            <p class="text-3xl font-bold text-green-600">
                                Rp {{ number_format($transfer->jumlah, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <flux:label>Tanggal Transfer</flux:label>
                            <p class="text-gray-900">{{ $transfer->transferred_at->format('d F Y H:i') }} WIB</p>
                        </div>

                        @if($transfer->catatan)
                        <div>
                            <flux:label>Catatan</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $transfer->catatan }}</p>
                        </div>
                        @endif
                    </div>
                </flux:card>

                {{-- Budget Request Info --}}
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Budget Request Terkait</flux:heading>

                    <div class="space-y-4">
                        <div>
                            <flux:label>Nomor Request</flux:label>
                            <p class="text-gray-900 font-semibold">{{ $transfer->budgetRequest->request_number ?? 'N/A' }}</p>
                        </div>

                        @if($transfer->budgetRequest->troubleTicket)
                        <div>
                            <flux:label>Trouble Ticket</flux:label>
                            <p class="text-gray-900">{{ $transfer->budgetRequest->troubleTicket->ticket_number ?? 'N/A' }}</p>
                            @if($transfer->budgetRequest->troubleTicket->judul_masalah)
                            <p class="text-sm text-gray-600">{{ $transfer->budgetRequest->troubleTicket->judul_masalah }}</p>
                            @endif
                        </div>
                        @endif

                        @if($transfer->budgetRequest->troubleTicket && $transfer->budgetRequest->troubleTicket->site)
                        <div>
                            <flux:label>Site</flux:label>
                            <p class="text-gray-900">
                                {{-- {{ $transfer->budgetRequest->troubleTicket->site->site_id }} - --}}
                                {{ $transfer->budgetRequest->troubleTicket->site->site_name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $transfer->budgetRequest->troubleTicket->site->area ?? '' }}
                            </p>
                        </div>
                        @endif

                        <div>
                            <flux:label>Spesifikasi</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $transfer->budgetRequest->detil_spesifikasi ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <flux:label>Estimasi Biaya Original</flux:label>
                            <p class="text-2xl font-bold text-blue-600">
                                Rp {{ number_format($transfer->budgetRequest->estimasi_biaya ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </flux:card>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Status Card --}}
                <flux:card class="bg-green-50 border-green-200">
                    <div class="text-center">
                        <svg class="w-16 h-16 mx-auto text-green-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <flux:heading size="md" class="text-green-800 mb-1">Transfer Berhasil</flux:heading>
                        <p class="text-sm text-green-700">Dana telah ditransfer ke engineer</p>
                    </div>
                </flux:card>

                {{-- Summary --}}
                <flux:card>
                    <flux:heading size="md" class="mb-4">Ringkasan</flux:heading>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dibuat:</span>
                            <span class="font-semibold">{{ $transfer->created_at->format('d M Y') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Ditransfer:</span>
                            <span class="font-semibold">{{ $transfer->transferred_at->format('d M Y') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Status Budget:</span>
                            <flux:badge color="blue" size="sm">
                                {{ ucfirst($transfer->budgetRequest->status ?? 'N/A') }}
                            </flux:badge>
                        </div>
                    </div>
                </flux:card>

                {{-- Actions --}}
                <flux:card class="bg-gray-50">
                    <div class="space-y-2">
                        <flux:button href="{{ route('budget-transfers.index') }}" variant="ghost" class="w-full">
                            Lihat Semua Transfer
                        </flux:button>
                        <flux:button href="{{ route('budgets.show', $transfer->budget_request_id) }}" variant="ghost" class="w-full">
                            Lihat Budget Request
                        </flux:button>
                    </div>
                </flux:card>
            </div>
        </div>
    </div>
</x-layouts.app>
