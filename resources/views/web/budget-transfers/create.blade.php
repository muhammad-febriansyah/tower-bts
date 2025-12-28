<x-layouts.app title="Buat Transfer Budget">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Buat Transfer Budget</flux:heading>
                <flux:subheading>Transfer budget ke engineer untuk permintaan yang sudah disetujui</flux:subheading>
            </div>
            <flux:button href="{{ route('budget-transfers.index') }}" variant="ghost" icon="arrow-left">
                Kembali
            </flux:button>
        </div>

        {{-- Alert Messages --}}
        @if(session('error'))
            <flux:card class="bg-red-50 border-red-200">
                <div class="flex items-center text-red-800">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" style="width: 20px; height: 20px; min-width: 20px; min-height: 20px; max-width: 20px; max-height: 20px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            </flux:card>
        @endif

        @if($errors->any())
            <flux:card class="bg-red-50 border-red-200">
                <div class="text-red-800">
                    <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </flux:card>
        @endif

        {{-- Info Card --}}
        @if($budgetRequests->isEmpty())
            <flux:card class="bg-yellow-50 border-yellow-200">
                <div class="flex items-start gap-3 text-yellow-800">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="width: 20px; height: 20px; min-width: 20px; min-height: 20px; max-width: 20px; max-height: 20px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm flex-1">
                        <p class="font-semibold mb-1">Tidak Ada Budget Request yang Siap Ditransfer</p>
                        <p>Saat ini tidak ada permintaan budget yang sudah disetujui (approved) dan belum ditransfer.</p>
                        <p class="mt-2">
                            <a href="{{ route('admin.budget.confirmation.index') }}" class="underline font-semibold">
                                Lihat Konfirmasi Anggaran
                            </a>
                        </p>
                    </div>
                </div>
            </flux:card>

            <div class="flex gap-3 justify-center">
                <flux:button href="{{ route('budget-transfers.index') }}" variant="ghost">
                    Kembali ke Daftar Transfer
                </flux:button>
                <flux:button href="{{ route('admin.budget.confirmation.index') }}" variant="primary">
                    Konfirmasi Anggaran
                </flux:button>
            </div>
        @else
            {{-- Transfer Form --}}
            <form method="POST" action="{{ route('budget-transfers.store') }}">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Main Form --}}
                    <div class="lg:col-span-2 space-y-6">
                        <flux:card>
                            <flux:heading size="lg" class="mb-4">Informasi Transfer</flux:heading>

                            <div class="space-y-4">
                                {{-- Budget Request Selection --}}
                                <div>
                                    <flux:label for="budget_request_id">Pilih Budget Request *</flux:label>
                                    <flux:select id="budget_request_id" name="budget_request_id" required>
                                        <option value="">-- Pilih Budget Request --</option>
                                        @foreach($budgetRequests as $request)
                                            <option value="{{ $request->id }}"
                                                    data-amount="{{ $request->estimasi_biaya }}"
                                                    data-engineer="{{ $request->requester->name }}"
                                                    data-site="{{ $request->troubleTicket->site->site_name ?? 'N/A' }}"
                                                    {{ old('budget_request_id') == $request->id ? 'selected' : '' }}>
                                                {{ $request->request_number }} - Rp {{ number_format($request->estimasi_biaya, 0, ',', '.') }} - {{ $request->requester->name }}
                                            </option>
                                        @endforeach
                                    </flux:select>
                                    <p class="text-xs text-gray-500 mt-1">Pilih budget request yang sudah approved</p>
                                </div>

                                {{-- Amount --}}
                                <div>
                                    <flux:label for="jumlah">Jumlah Transfer *</flux:label>
                                    <flux:input
                                        id="jumlah"
                                        name="jumlah"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        placeholder="0"
                                        value="{{ old('jumlah') }}"
                                        required
                                    />
                                    <p class="text-xs text-gray-500 mt-1">Masukkan jumlah yang akan ditransfer (bisa partial atau full)</p>
                                </div>

                                {{-- Notes --}}
                                <div>
                                    <flux:label for="catatan">Catatan</flux:label>
                                    <flux:textarea
                                        id="catatan"
                                        name="catatan"
                                        rows="4"
                                        placeholder="Tambahkan catatan transfer (opsional)..."
                                    >{{ old('catatan') }}</flux:textarea>
                                </div>
                            </div>
                        </flux:card>
                    </div>

                    {{-- Sidebar --}}
                    <div class="space-y-6">
                        <flux:card class="bg-gray-50">
                            <div class="space-y-3">
                                <flux:button type="submit" variant="primary" class="w-full">
                                    Simpan
                                </flux:button>
                                <flux:button href="{{ route('budget-transfers.index') }}" variant="ghost" class="w-full">
                                    Batal
                                </flux:button>
                            </div>
                        </flux:card>

                        {{-- Info --}}
                        <flux:card class="bg-yellow-50 border-yellow-200">
                            <div class="flex items-start gap-2 text-yellow-800 text-xs">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px; max-width: 16px; max-height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div class="flex-1">
                                    <p class="font-semibold mb-1">Catatan:</p>
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Transfer akan langsung masuk ke engineer</li>
                                        <li>Status budget berubah menjadi "transferred"</li>
                                        <li>Nomor transfer akan digenerate otomatis</li>
                                    </ul>
                                </div>
                            </div>
                        </flux:card>
                    </div>
                </div>
            </form>
        @endif
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('budget_request_id');
            const amountInput = document.getElementById('jumlah');

            selectElement?.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                if (selected.value) {
                    const amount = selected.dataset.amount;
                    amountInput.value = amount;
                } else {
                    amountInput.value = '';
                }
            });
        });
    </script>
    @endpush
</x-layouts.app>
