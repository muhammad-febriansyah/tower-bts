<x-layouts.app title="Detail Permintaan Anggaran">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail Permintaan Anggaran</flux:heading>
                <flux:subheading>{{ $budget->request_number }}</flux:subheading>
            </div>
            <flux:button href="{{ route('admin.budget.confirmation.index') }}" variant="ghost" icon="arrow-left">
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

                {{-- Dokumentasi Foto dari Trouble Ticket --}}
                @if($budget->troubleTicket && ($budget->troubleTicket->foto_before || $budget->troubleTicket->foto_after))
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Dokumentasi Foto</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($budget->troubleTicket->foto_before)
                        <div class="relative group">
                            <img
                                src="{{ Storage::url($budget->troubleTicket->foto_before) }}"
                                alt="Foto Sebelum"
                                class="w-full h-64 object-cover rounded-lg border border-gray-200"
                            />
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all rounded-lg flex items-center justify-center">
                                <a
                                    href="{{ Storage::url($budget->troubleTicket->foto_before) }}"
                                    target="_blank"
                                    class="opacity-0 group-hover:opacity-100 text-white bg-blue-600 px-4 py-2 rounded text-sm font-medium"
                                >
                                    Lihat Full
                                </a>
                            </div>
                            <p class="text-sm font-semibold text-gray-700 mt-2">Foto Sebelum</p>
                        </div>
                        @endif

                        @if($budget->troubleTicket->foto_after)
                        <div class="relative group">
                            <img
                                src="{{ Storage::url($budget->troubleTicket->foto_after) }}"
                                alt="Foto Sesudah"
                                class="w-full h-64 object-cover rounded-lg border border-gray-200"
                            />
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all rounded-lg flex items-center justify-center">
                                <a
                                    href="{{ Storage::url($budget->troubleTicket->foto_after) }}"
                                    target="_blank"
                                    class="opacity-0 group-hover:opacity-100 text-white bg-blue-600 px-4 py-2 rounded text-sm font-medium"
                                >
                                    Lihat Full
                                </a>
                            </div>
                            <p class="text-sm font-semibold text-gray-700 mt-2">Foto Sesudah</p>
                        </div>
                        @endif
                    </div>
                </flux:card>
                @endif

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

                {{-- Action Buttons --}}
                @if($budget->status === 'pending')
                <flux:card class="bg-gray-50">
                    <flux:heading size="lg" class="mb-4">Aksi Konfirmasi</flux:heading>

                    <div class="space-y-4">
                        {{-- Approve Form --}}
                        <form method="POST" action="{{ route('admin.budget.confirmation.approve', $budget->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui permintaan anggaran ini?')">
                            @csrf
                            <div class="space-y-3">
                                <flux:label for="approve_notes">Catatan (Opsional)</flux:label>
                                <flux:textarea
                                    id="approve_notes"
                                    name="confirmation_notes"
                                    rows="3"
                                    placeholder="Tambahkan catatan jika diperlukan..."
                                />
                                <flux:button type="submit" variant="primary" class="w-full" icon="check-circle">
                                    Setujui Permintaan
                                </flux:button>
                            </div>
                        </form>

                        <div class="border-t pt-4">
                            {{-- Reject Form --}}
                            <form method="POST" action="{{ route('admin.budget.confirmation.reject', $budget->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menolak permintaan anggaran ini?')">
                                @csrf
                                <div class="space-y-3">
                                    <flux:label for="reject_notes">Alasan Penolakan *</flux:label>
                                    <flux:textarea
                                        id="reject_notes"
                                        name="confirmation_notes"
                                        rows="3"
                                        required
                                        placeholder="Masukkan alasan penolakan..."
                                    />
                                    <flux:button type="submit" variant="danger" class="w-full" icon="x-circle">
                                        Tolak Permintaan
                                    </flux:button>
                                </div>
                            </form>
                        </div>
                    </div>
                </flux:card>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
