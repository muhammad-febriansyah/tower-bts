<x-layouts.app title="Pengaturan Aplikasi">
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Pengaturan Aplikasi</flux:heading>
            <flux:subheading>Kelola informasi aplikasi dan konfigurasi sistem</flux:subheading>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <flux:callout variant="success">
                {{ session('success') }}
            </flux:callout>
        @endif

        {{-- Form --}}
        <flux:card>
            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- General Information --}}
                <div class="space-y-4">
                    <flux:heading size="lg">Informasi Umum</flux:heading>

                    {{-- Site Name --}}
                    <div>
                        <flux:label for="site_name">Nama Aplikasi</flux:label>
                        <flux:input
                            id="site_name"
                            name="site_name"
                            type="text"
                            value="{{ old('site_name', $setting->site_name) }}"
                            placeholder="e.g., Tower BTS Management System"
                        />
                        <flux:description>Nama aplikasi yang akan ditampilkan di header dan halaman login</flux:description>
                        @error('site_name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <flux:label for="email">Email Kontak</flux:label>
                        <flux:input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $setting->email) }}"
                            placeholder="contact@example.com"
                        />
                        <flux:description>Email yang akan digunakan untuk komunikasi sistem</flux:description>
                        @error('email')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <flux:label for="phone">Nomor Telepon</flux:label>
                        <flux:input
                            id="phone"
                            name="phone"
                            type="text"
                            value="{{ old('phone', $setting->phone) }}"
                            placeholder="08123456789"
                        />
                        <flux:description>Nomor telepon untuk kontak darurat atau support</flux:description>
                        @error('phone')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <flux:label for="address">Alamat</flux:label>
                        <flux:textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Masukkan alamat lengkap kantor">{{ old('address', $setting->address) }}</flux:textarea>
                        <flux:description>Alamat lengkap kantor atau perusahaan</flux:description>
                        @error('address')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <flux:label for="desc">Deskripsi</flux:label>
                        <flux:textarea
                            id="desc"
                            name="desc"
                            rows="4"
                            placeholder="Masukkan deskripsi aplikasi atau perusahaan">{{ old('desc', $setting->desc) }}</flux:textarea>
                        <flux:description>Deskripsi singkat tentang aplikasi atau perusahaan</flux:description>
                        @error('desc')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                {{-- Logo --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">Logo Aplikasi</flux:heading>

                    {{-- Current Logo --}}
                    @if($setting->logo)
                        <div>
                            <flux:label>Logo Saat Ini</flux:label>
                            <div class="mt-2 flex items-center gap-4">
                                <img src="{{ Storage::url($setting->logo) }}" alt="Current Logo" class="h-20 w-auto border rounded-lg p-2 bg-white">
                                <div class="text-sm text-gray-500">
                                    <p>File: {{ basename($setting->logo) }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Upload New Logo --}}
                    <div>
                        <flux:input
                            id="logo"
                            name="logo"
                            type="file"
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml"
                        >
                            <flux:label>Upload Logo Baru (Opsional)</flux:label>
                            <flux:description>Format: JPG, PNG, GIF, SVG. Maksimal: 2MB</flux:description>
                        </flux:input>
                        @error('logo')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 border-t pt-6">
                    <flux:button type="submit" variant="primary">
                        Simpan
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</x-layouts.app>
