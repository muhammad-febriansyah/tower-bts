<x-layouts.app title="Ubah Tim Khusus">
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Ubah Tim Khusus</flux:heading>
            <flux:subheading>Perbarui informasi tim khusus</flux:subheading>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <flux:callout variant="success">
                {{ session('success') }}
            </flux:callout>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <flux:callout variant="danger">
                {{ session('error') }}
            </flux:callout>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <flux:callout variant="danger">
                <div class="font-semibold mb-2">Terdapat kesalahan dalam form:</div>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </flux:callout>
        @endif

        {{-- Form --}}
        <flux:card>
            <form method="POST" action="{{ route('admin.special-teams.update', $specialTeam) }}" class="space-y-6">
                @csrf
                @method('PUT')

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
                            value="{{ old('team_name', $specialTeam->team_name) }}"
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
                            <option value="civil" {{ old('team_type', $specialTeam->team_type) === 'civil' ? 'selected' : '' }}>Civil</option>
                            <option value="elektrik" {{ old('team_type', $specialTeam->team_type) === 'elektrik' ? 'selected' : '' }}>Elektrik</option>
                            <option value="mekanikal" {{ old('team_type', $specialTeam->team_type) === 'mekanikal' ? 'selected' : '' }}>Mekanikal</option>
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
                            value="{{ old('area_kerja', $specialTeam->area_kerja) }}"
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
                            <option value="1" {{ old('is_active', $specialTeam->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active', $specialTeam->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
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

        {{-- Delete Team --}}
        <flux:card class="border-red-200">
            <div class="space-y-3">
                <flux:heading size="lg" class="text-red-600">Zona Berbahaya</flux:heading>
                <p class="text-sm text-gray-600">
                    Setelah Anda menghapus tim ini, semua data terkait akan terpengaruh. Tindakan ini tidak dapat dibatalkan.
                </p>
                <form method="POST" action="{{ route('admin.special-teams.destroy', $specialTeam) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tim khusus ini? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger">
                        Hapus Tim Khusus
                    </flux:button>
                </form>
            </div>
        </flux:card>
    </div>
</x-layouts.app>
