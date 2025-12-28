<x-layouts.app title="Tambah Tim Khusus">
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Tambah Tim Khusus Baru</flux:heading>
            <flux:subheading>Buat tim khusus untuk pekerjaan spesialis</flux:subheading>
        </div>

        {{-- Form --}}
        <flux:card>
            <form method="POST" action="{{ route('admin.special-teams.store') }}" class="space-y-6">
                @csrf

                {{-- Team Information --}}
                <div class="space-y-4">
                    <flux:heading size="lg">Informasi Tim</flux:heading>

                    {{-- Team Name --}}
                    <div>
                        <flux:label for="team_name">Nama Tim *</flux:label>
                        <flux:input
                            id="team_name"
                            name="team_name"
                            type="text"
                            value="{{ old('team_name') }}"
                            required
                            placeholder="Masukkan nama tim"
                        />
                        @error('team_name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Team Type --}}
                    <div>
                        <flux:label for="team_type">Tipe Tim *</flux:label>
                        <flux:select id="team_type" name="team_type" required>
                            <option value="">Pilih Tipe Tim</option>
                            <option value="civil" {{ old('team_type') === 'civil' ? 'selected' : '' }}>Civil</option>
                            <option value="elektrik" {{ old('team_type') === 'elektrik' ? 'selected' : '' }}>Elektrik</option>
                            <option value="mekanikal" {{ old('team_type') === 'mekanikal' ? 'selected' : '' }}>Mekanikal</option>
                        </flux:select>
                        @error('team_type')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Area Kerja --}}
                    <div>
                        <flux:label for="area_kerja">Area Kerja *</flux:label>
                        <flux:input
                            id="area_kerja"
                            name="area_kerja"
                            type="text"
                            value="{{ old('area_kerja') }}"
                            required
                            placeholder="Masukkan area kerja tim"
                        />
                        @error('area_kerja')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <flux:label for="is_active">Status</flux:label>
                        <flux:select id="is_active" name="is_active">
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </flux:select>
                        @error('is_active')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 border-t pt-6">
                    <flux:button variant="ghost" href="{{ route('admin.special-teams.index') }}" wire:navigate>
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
