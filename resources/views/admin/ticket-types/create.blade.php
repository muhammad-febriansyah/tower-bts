<x-layouts.app title="Tambah Jenis Tiket">
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Tambah Jenis Tiket Baru</flux:heading>
            <flux:subheading>Buat jenis tiket baru untuk sistem</flux:subheading>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <flux:card class="bg-red-50 border-red-200">
                <div class="text-red-800">
                    <p class="font-semibold mb-2">Terdapat kesalahan dalam form:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </flux:card>
        @endif

        {{-- Form --}}
        <flux:card>
            <form method="POST" action="{{ route('admin.ticket-types.store') }}" class="space-y-6">
                @csrf

                {{-- Ticket Type Information --}}
                <div class="space-y-4">
                    <flux:heading size="lg">Informasi Jenis Tiket</flux:heading>

                    {{-- Name --}}
                    <div>
                        <flux:label for="name">Nama Jenis Tiket *</flux:label>
                        <flux:input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            placeholder="Contoh: Kebersihan, Corrective"
                        />
                        <flux:description>Nama jenis tiket yang akan ditampilkan</flux:description>
                        @error('name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Code --}}
                    <div>
                        <flux:label for="code">Kode *</flux:label>
                        <flux:input
                            id="code"
                            name="code"
                            type="text"
                            value="{{ old('code') }}"
                            required
                            placeholder="Contoh: kebersihan, corrective"
                        />
                        <flux:description>Kode unik untuk jenis tiket (gunakan huruf kecil dan underscore)</flux:description>
                        @error('code')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <flux:label for="description">Deskripsi</flux:label>
                        <flux:textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Deskripsi singkat tentang jenis tiket ini"
                        >{{ old('description') }}</flux:textarea>
                        @error('description')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Order --}}
                    <div>
                        <flux:label for="order">Urutan Tampilan</flux:label>
                        <flux:input
                            id="order"
                            name="order"
                            type="number"
                            min="0"
                            value="{{ old('order', 0) }}"
                            placeholder="0"
                        />
                        <flux:description>Urutan tampilan di dropdown (angka lebih kecil akan muncul lebih dulu)</flux:description>
                        @error('order')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Is Active --}}
                    <div>
                        <flux:label>Status</flux:label>
                        <div class="flex items-center mt-2">
                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                {{ old('is_active', true) ? 'checked' : '' }}
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                            />
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Aktif
                            </label>
                        </div>
                        <flux:description>Jenis tiket yang aktif akan muncul di form pembuatan tiket</flux:description>
                        @error('is_active')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 border-t pt-6">
                    <flux:button variant="ghost" href="{{ route('admin.ticket-types.index') }}" wire:navigate>
                        Batal
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Simpan
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</x-layouts.app>
