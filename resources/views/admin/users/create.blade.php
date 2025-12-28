<x-layouts.app title="Buat User">

    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Buat Pengguna Baru</flux:heading>
            <flux:subheading>Tambahkan pengguna baru ke sistem</flux:subheading>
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
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
                @csrf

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
                            value="{{ old('name') }}"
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
                            value="{{ old('email') }}"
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
                            <flux:label for="password">Password *</flux:label>
                            <flux:input
                                id="password"
                                name="password"
                                type="password"
                                required
                                placeholder="Masukkan password"
                            />
                            @error('password')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="password_confirmation">Konfirmasi Password *</flux:label>
                            <flux:input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                placeholder="Masukkan ulang password"
                            />
                        </div>
                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">Informasi Kontak</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="no_hp">Nomor Telepon *</flux:label>
                            <flux:input
                                id="no_hp"
                                name="no_hp"
                                type="text"
                                value="{{ old('no_hp') }}"
                                required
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
                                value="{{ old('whatsapp') }}"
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
                            placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</flux:textarea>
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
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="manager_operasional_rss" {{ old('role') === 'manager_operasional_rss' ? 'selected' : '' }}>Manager Operasional RSS</option>
                                <option value="rss" {{ old('role') === 'rss' ? 'selected' : '' }}>RSS</option>
                                <option value="hd_rss" {{ old('role') === 'hd_rss' ? 'selected' : '' }}>HD RSS</option>
                                <option value="engineer" {{ old('role') === 'engineer' ? 'selected' : '' }}>Engineer</option>
                                <option value="mitra" {{ old('role') === 'mitra' ? 'selected' : '' }}>Mitra</option>
                            </flux:select>
                            @error('role')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="is_active">Status</flux:label>
                            <flux:select id="is_active" name="is_active">
                                <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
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
                                value="{{ old('company_name') }}"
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
                                value="{{ old('contract_number') }}"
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
                                value="{{ old('contract_start') }}"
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
                                value="{{ old('contract_end') }}"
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
    </div>
    
</x-layouts.app>
