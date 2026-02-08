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
                            <flux:label>Tipe Budget</flux:label>
                            @php
                                $typeColors = [
                                    'trouble_ticket' => 'red',
                                    'lumpsum' => 'blue',
                                    'shopping_list' => 'green'
                                ];
                                $typeLabels = [
                                    'trouble_ticket' => 'Trouble Ticket',
                                    'lumpsum' => 'Lumpsum',
                                    'shopping_list' => 'Shopping List'
                                ];
                                $typeColor = $typeColors[$budget->referensi_type] ?? 'gray';
                                $typeLabel = $typeLabels[$budget->referensi_type] ?? 'Unknown';
                            @endphp
                            <flux:badge color="{{ $typeColor }}" size="lg">
                                {{ $typeLabel }}
                            </flux:badge>
                        </div>

                        @if($budget->referensi_type === 'trouble_ticket' && $budget->troubleTicket)
                            <div>
                                <flux:label>Trouble Ticket</flux:label>
                                <p class="text-gray-900">
                                    {{ $budget->troubleTicket->ticket_number }}
                                    - {{ $budget->troubleTicket->judul_masalah }}
                                </p>
                            </div>

                            @if($budget->troubleTicket->site)
                            <div>
                                <flux:label>Site</flux:label>
                                <p class="text-gray-900">
                                    {{ $budget->troubleTicket->site->site_name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $budget->troubleTicket->site->area }}, {{ $budget->troubleTicket->site->regional }}
                                </p>
                            </div>
                            @endif
                        @elseif($budget->referensi_type === 'lumpsum' && $budget->lumpsumItem)
                            <div>
                                <flux:label>Item Lumpsum</flux:label>
                                <p class="text-gray-900">{{ $budget->lumpsumItem->description }}</p>
                            </div>

                            <div>
                                <flux:label>Regional</flux:label>
                                <p class="text-gray-900">{{ $budget->lumpsumItem->regional ?? '-' }}</p>
                            </div>

                            @if($budget->quantity)
                            <div>
                                <flux:label>Quantity</flux:label>
                                <p class="text-gray-900">{{ $budget->quantity }} unit</p>
                            </div>
                            @endif

                            <div>
                                <flux:label>Nilai Per Bulan</flux:label>
                                <p class="text-gray-900">Rp {{ number_format($budget->lumpsumItem->nilai_per_bulan, 0, ',', '.') }}</p>
                            </div>
                        @elseif($budget->referensi_type === 'shopping_list' && $budget->shoppingListItem)
                            <div>
                                <flux:label>Kode COR</flux:label>
                                <p class="text-gray-900">{{ $budget->shoppingListItem->kode_cor }}</p>
                            </div>

                            <div>
                                <flux:label>Deskripsi Pekerjaan</flux:label>
                                <p class="text-gray-900">{{ $budget->shoppingListItem->deskripsi_pekerjaan }}</p>
                            </div>

                            <div>
                                <flux:label>Regional</flux:label>
                                <p class="text-gray-900">{{ $budget->shoppingListItem->regional ?? '-' }}</p>
                            </div>

                            @if($budget->quantity)
                            <div>
                                <flux:label>Quantity</flux:label>
                                <p class="text-gray-900">{{ $budget->quantity }} {{ $budget->shoppingListItem->satuan ?? 'unit' }}</p>
                            </div>
                            @endif

                            <div>
                                <flux:label>Harga Satuan</flux:label>
                                <p class="text-gray-900">Rp {{ number_format($budget->shoppingListItem->harga_total, 0, ',', '.') }}</p>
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

                        {{-- Harga Pembanding dari Database --}}
                        @php
                            $hargaDatabase = 0;
                            $quantity = $budget->quantity ?? 1;
                            $selisih = 0;
                            $selisihPersen = 0;

                            if($budget->referensi_type === 'lumpsum' && $budget->lumpsumItem) {
                                $hargaDatabase = $budget->lumpsumItem->nilai_per_bulan * $quantity;
                            } elseif($budget->referensi_type === 'shopping_list' && $budget->shoppingListItem) {
                                $hargaDatabase = $budget->shoppingListItem->harga_total * $quantity;
                            }

                            if($hargaDatabase > 0) {
                                $selisih = $budget->estimasi_biaya - $hargaDatabase;
                                $selisihPersen = ($selisih / $hargaDatabase) * 100;
                            }
                        @endphp

                        @if($hargaDatabase > 0)
                        <div class="border-t pt-4">
                            <flux:label>Harga Database (Pembanding)</flux:label>
                            <p class="text-2xl font-bold text-gray-700">
                                Rp {{ number_format($hargaDatabase, 0, ',', '.') }}
                            </p>

                            @if(abs($selisihPersen) > 10)
                                <div class="mt-2 p-3 rounded-lg {{ $selisih > 0 ? 'bg-yellow-50 border border-yellow-200' : 'bg-green-50 border border-green-200' }}">
                                    <div class="flex items-start gap-2">
                                        @if($selisih > 0)
                                            <svg class="w-5 h-5 text-yellow-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        @endif
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold {{ $selisih > 0 ? 'text-yellow-800' : 'text-green-800' }}">
                                                @if($selisih > 0)
                                                    Estimasi LEBIH TINGGI dari harga database
                                                @else
                                                    Estimasi lebih rendah dari harga database
                                                @endif
                                            </p>
                                            <p class="text-sm {{ $selisih > 0 ? 'text-yellow-700' : 'text-green-700' }} mt-1">
                                                Selisih: Rp {{ number_format(abs($selisih), 0, ',', '.') }}
                                                ({{ number_format(abs($selisihPersen), 1) }}%)
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="mt-2 p-3 rounded-lg bg-blue-50 border border-blue-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <p class="text-sm font-semibold text-blue-800">
                                            Harga sesuai dengan database
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endif

                        @if($budget->approved_amount && $budget->status !== 'pending')
                        <div class="border-t pt-4">
                            <flux:label>Jumlah Disetujui</flux:label>
                            <p class="text-2xl font-bold text-green-600">
                                Rp {{ number_format($budget->approved_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        @endif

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

                        @if($budget->requester)
                        <div class="border-t pt-3">
                            <flux:label>Saldo Budget Saat Ini</flux:label>
                            @php
                                $currentBalance = $budget->requester->budget_balance ?? 0;
                                $isBalanceSufficient = $currentBalance >= ($budget->approved_amount ?? $budget->estimasi_biaya);
                            @endphp
                            <p class="text-2xl font-bold {{ $isBalanceSufficient ? 'text-green-600' : 'text-red-600' }}">
                                Rp {{ number_format($currentBalance, 0, ',', '.') }}
                            </p>
                            @if(!$isBalanceSufficient && $budget->status === 'pending')
                                <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded">
                                    <p class="text-xs text-red-700">
                                        <strong>Peringatan:</strong> Saldo tidak cukup. Pertimbangkan untuk transfer budget terlebih dahulu atau sesuaikan approved amount.
                                    </p>
                                </div>
                            @endif
                        </div>
                        @endif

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
                                <div>
                                    <flux:label for="approved_amount">Jumlah Disetujui (Rp)</flux:label>
                                    @php
                                        $hargaDatabase = 0;
                                        $quantity = $budget->quantity ?? 1;
                                        if($budget->referensi_type === 'lumpsum' && $budget->lumpsumItem) {
                                            $hargaDatabase = $budget->lumpsumItem->nilai_per_bulan * $quantity;
                                        } elseif($budget->referensi_type === 'shopping_list' && $budget->shoppingListItem) {
                                            $hargaDatabase = $budget->shoppingListItem->harga_total * $quantity;
                                        }
                                        $defaultAmount = $hargaDatabase > 0 ? $hargaDatabase : $budget->estimasi_biaya;
                                    @endphp
                                    <flux:input
                                        id="approved_amount"
                                        name="approved_amount"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        value="{{ old('approved_amount', $defaultAmount) }}"
                                        required
                                        placeholder="Masukkan jumlah yang disetujui..."
                                    />
                                    <p class="text-xs text-gray-500 mt-1">
                                        Default: Rp {{ number_format($defaultAmount, 0, ',', '.') }}
                                        @if($hargaDatabase > 0)
                                            (Harga Database)
                                        @else
                                            (Estimasi Engineer)
                                        @endif
                                    </p>
                                </div>

                                <div>
                                    <flux:label for="approve_notes">Catatan (Opsional)</flux:label>
                                    <flux:textarea
                                        id="approve_notes"
                                        name="confirmation_notes"
                                        rows="3"
                                        placeholder="Tambahkan catatan jika diperlukan..."
                                    />
                                </div>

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
