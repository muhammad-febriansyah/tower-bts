<x-layouts.app title="Buat Trouble Ticket">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Buat Trouble Ticket</flux:heading>
                <flux:subheading>Form pembuatan trouble ticket baru</flux:subheading>
            </div>
            <flux:button href="{{ route('tickets.index') }}" variant="ghost" icon="arrow-left">
                Kembali
            </flux:button>
        </div>

        {{-- Error Messages --}}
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

        {{-- Form --}}
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main Form --}}
                <div class="lg:col-span-2 space-y-6">
                    <flux:card>
                        <flux:heading size="lg" class="mb-4">Informasi Ticket</flux:heading>

                        <div class="space-y-4">
                            {{-- Site Selection --}}
                            <div>
                                <flux:label for="site_id">Site *</flux:label>
                                <select id="site_id" name="site_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">-- Pilih Site --</option>
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}" {{ old('site_id') == $site->id ? 'selected' : '' }}
                                            data-area="{{ $site->area }}"
                                            data-region="{{ $site->region }}">
                                            {{ $site->site_id }} - {{ $site->site_name }} ({{ $site->area }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jenis Ticket --}}
                            <div>
                                <flux:label for="jenis_tt">Jenis Ticket *</flux:label>
                                <flux:select id="jenis_tt" name="jenis_tt" required>
                                    <option value="">-- Pilih Jenis Ticket --</option>
                                    @foreach($ticketTypes as $type)
                                        <option value="{{ $type->code }}" {{ old('jenis_tt') == $type->code ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </flux:select>
                            </div>

                            {{-- Priority --}}
                            <div>
                                <flux:label for="priority">Prioritas *</flux:label>
                                <flux:select id="priority" name="priority" required>
                                    <option value="">-- Pilih Prioritas --</option>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                    <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                                </flux:select>
                            </div>

                            {{-- Judul Masalah --}}
                            <div>
                                <flux:label for="judul_masalah">Judul Masalah *</flux:label>
                                <flux:input
                                    id="judul_masalah"
                                    name="judul_masalah"
                                    type="text"
                                    required
                                    placeholder="Contoh: Genset tidak bisa menyala"
                                    value="{{ old('judul_masalah') }}"
                                />
                            </div>

                            {{-- Deskripsi Masalah --}}
                            <div>
                                <flux:label for="deskripsi_masalah">Deskripsi Masalah</flux:label>
                                <flux:textarea
                                    id="deskripsi_masalah"
                                    name="deskripsi_masalah"
                                    rows="5"
                                    placeholder="Jelaskan detail masalah yang terjadi di site..."
                                >{{ old('deskripsi_masalah') }}</flux:textarea>
                            </div>

                            {{-- Work Time --}}
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <flux:label for="work_start_time">Jam Mulai (Opsional)</flux:label>
                                    <flux:input
                                        id="work_start_time"
                                        name="work_start_time"
                                        type="time"
                                        value="{{ old('work_start_time') }}"
                                    />
                                    <p class="text-xs text-gray-500 mt-1">Estimasi jam mulai pengerjaan</p>
                                </div>
                                <div>
                                    <flux:label for="work_end_time">Jam Selesai (Opsional)</flux:label>
                                    <flux:input
                                        id="work_end_time"
                                        name="work_end_time"
                                        type="time"
                                        value="{{ old('work_end_time') }}"
                                    />
                                    <p class="text-xs text-gray-500 mt-1">Estimasi jam selesai pengerjaan</p>
                                </div>
                            </div>

                            {{-- Catatan Tambahan --}}
                            <div>
                                <flux:label for="catatan_tambahan">Catatan Tambahan</flux:label>
                                <flux:textarea
                                    id="catatan_tambahan"
                                    name="catatan_tambahan"
                                    rows="3"
                                    placeholder="Catatan atau informasi tambahan..."
                                >{{ old('catatan_tambahan') }}</flux:textarea>
                            </div>
                        </div>
                    </flux:card>

                    <flux:card>
                        <flux:heading size="lg" class="mb-4">Assignment</flux:heading>

                        <div class="space-y-4">
                            {{-- Engineer Assignment (Optional) --}}
                            <div>
                                <flux:label for="engineer_id">Assign ke Engineer (Opsional)</flux:label>
                                <select id="engineer_id" name="engineer_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Pilih Engineer (Opsional) --</option>
                                    @foreach($engineers as $engineer)
                                        <option value="{{ $engineer->id }}" {{ old('engineer_id') == $engineer->id ? 'selected' : '' }}>
                                            {{ $engineer->name }} ({{ ucfirst($engineer->role) }})
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika ingin di-assign nanti oleh RSS/Manager</p>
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
                            <flux:button href="{{ route('tickets.index') }}" variant="ghost" class="w-full">
                                Batal
                            </flux:button>
                        </div>
                    </flux:card>

                    {{-- Info --}}
                    <flux:card class="bg-blue-50 border-blue-200">
                        <div class="flex items-start gap-2 text-blue-800 text-xs">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="font-semibold mb-1">Informasi:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Nomor ticket akan di-generate otomatis</li>
                                    <li>Engineer akan menerima notifikasi</li>
                                    <li>Status awal: ASSIGNED</li>
                                </ul>
                            </div>
                        </div>
                    </flux:card>
                </div>
            </div>
        </form>
    </div>

    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.5rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 26px;
            padding-left: 0;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #3b82f6;
            outline: 2px solid #3b82f6;
            outline-offset: 0;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#site_id').select2({
                placeholder: '-- Pilih Site --',
                allowClear: true,
                width: '100%'
            });

            $('#engineer_id').select2({
                placeholder: '-- Pilih Engineer --',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
    @endpush
</x-layouts.app>
