<x-layouts.app title="Ubah User">

    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Ubah Pengguna</flux:heading>
            <flux:subheading>Perbarui informasi pengguna</flux:subheading>
        </div>

        {{-- Form --}}
        <flux:card>
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Personal Information --}}
                <div class="space-y-4">
                    <flux:heading size="lg">Informasi Pribadi</flux:heading>

                    {{-- Name --}}
                    <div>
                        <flux:label for="name">Nama Lengkap *</flux:label>
                        <flux:input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            required
                            placeholder="Masukkan nama lengkap"
                        />
                        @error('name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <flux:label for="email">Alamat Email *</flux:label>
                        <flux:input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            placeholder="email@contoh.com"
                        />
                        @error('email')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="password">Password Baru</flux:label>
                            <flux:input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Kosongkan jika tidak ingin mengubah password"
                            />
                            <flux:description>Kosongkan jika tidak ingin mengubah password</flux:description>
                            @error('password')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="password_confirmation">Konfirmasi Password Baru</flux:label>
                            <flux:input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Masukkan ulang password baru"
                            />
                        </div>
                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">Informasi Kontak</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="no_hp">Nomor Telepon</flux:label>
                            <flux:input
                                id="no_hp"
                                name="no_hp"
                                type="text"
                                value="{{ old('no_hp', $user->no_hp) }}"
                                placeholder="08123456789"
                            />
                            @error('no_hp')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="whatsapp">Nomor WhatsApp</flux:label>
                            <flux:input
                                id="whatsapp"
                                name="whatsapp"
                                type="text"
                                value="{{ old('whatsapp', $user->whatsapp) }}"
                                placeholder="08123456789"
                            />
                            @error('whatsapp')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <flux:label for="alamat">Alamat</flux:label>
                        <flux:textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</flux:textarea>
                        @error('alamat')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                {{-- Role & Status --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">Role & Status</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="role">Role Pengguna *</flux:label>
                            <flux:select id="role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="manager_operasional_rss" {{ old('role', $user->role) === 'manager_operasional_rss' ? 'selected' : '' }}>Manager Operasional RSS</option>
                                <option value="rss" {{ old('role', $user->role) === 'rss' ? 'selected' : '' }}>RSS</option>
                                <option value="hd_rss" {{ old('role', $user->role) === 'hd_rss' ? 'selected' : '' }}>HD RSS</option>
                                <option value="engineer" {{ old('role', $user->role) === 'engineer' ? 'selected' : '' }}>Engineer</option>
                                <option value="mitra" {{ old('role', $user->role) === 'mitra' ? 'selected' : '' }}>Mitra</option>
                            </flux:select>
                            @error('role')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="is_active">Status</flux:label>
                            <flux:select id="is_active" name="is_active">
                                <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
                            </flux:select>
                            @error('is_active')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Company Information (for Mitra) --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">Informasi Perusahaan (Opsional - untuk Mitra)</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="company_name">Nama Perusahaan</flux:label>
                            <flux:input
                                id="company_name"
                                name="company_name"
                                type="text"
                                value="{{ old('company_name', $user->company_name) }}"
                                placeholder="PT Contoh"
                            />
                            @error('company_name')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="contract_number">Nomor Kontrak</flux:label>
                            <flux:input
                                id="contract_number"
                                name="contract_number"
                                type="text"
                                value="{{ old('contract_number', $user->contract_number) }}"
                                placeholder="CNT/2024/001"
                            />
                            @error('contract_number')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="contract_start">Tanggal Mulai Kontrak</flux:label>
                            <flux:input
                                id="contract_start"
                                name="contract_start"
                                type="date"
                                value="{{ old('contract_start', $user->contract_start?->format('Y-m-d')) }}"
                            />
                            @error('contract_start')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="contract_end">Tanggal Akhir Kontrak</flux:label>
                            <flux:input
                                id="contract_end"
                                name="contract_end"
                                type="date"
                                value="{{ old('contract_end', $user->contract_end?->format('Y-m-d')) }}"
                            />
                            @error('contract_end')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 border-t pt-6">
                    <flux:button variant="ghost" href="{{ route('admin.users.index') }}" wire:navigate>
                        Batal
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Simpan
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Hapus User --}}
        <flux:card class="border-red-200">
            <div class="space-y-3">
                <flux:heading size="lg" class="text-red-600">Zona Berbahaya</flux:heading>
                <p class="text-sm text-gray-600">
                    Setelah Anda menghapus pengguna ini, semua data mereka akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger">
                        Hapus User
                    </flux:button>
                </form>
            </div>
        </flux:card>
    </div>
    
</x-layouts.app>
