<x-layouts.app title="Buat Permintaan MBP">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Buat Permintaan MBP</flux:heading>
                <flux:subheading>Mobile Backup Power Request</flux:subheading>
            </div>
            <flux:button href="{{ route('mbp.index') }}" variant="ghost" icon="arrow-left">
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
        <form method="POST" action="{{ route('mbp.store') }}">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main Form --}}
                <div class="lg:col-span-2">
                    <flux:card>
                        <flux:heading size="lg" class="mb-4">Informasi MBP</flux:heading>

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
                                <p class="text-xs text-gray-500 mt-1">Ketik untuk mencari site</p>
                            </div>

                            {{-- Keterangan Gangguan --}}
                            <div>
                                <flux:label for="keterangan_gangguan">Keterangan Gangguan/Kebutuhan *</flux:label>
                                <flux:textarea
                                    id="keterangan_gangguan"
                                    name="keterangan_gangguan"
                                    rows="5"
                                    required
                                    placeholder="Jelaskan kondisi site dan alasan membutuhkan MBP..."
                                >{{ old('keterangan_gangguan') }}</flux:textarea>
                            </div>

                            {{-- Engineer Assignment (Optional) --}}
                            <div>
                                <flux:label for="engineer_id">Assign ke Engineer (Opsional)</flux:label>
                                <select id="engineer_id" name="engineer_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Assign Nanti --</option>
                                    @foreach($engineers as $engineer)
                                        <option value="{{ $engineer->id }}" {{ old('engineer_id') == $engineer->id ? 'selected' : '' }}>
                                            {{ $engineer->name }} ({{ ucfirst($engineer->role) }})
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Bisa di-assign nanti dari halaman detail</p>
                            </div>
                        </div>
                    </flux:card>
                </div>

                {{-- Sidebar --}}
                <div>
                    <flux:card class="bg-gray-50">
                        <div class="space-y-3">
                            <flux:button type="submit" variant="primary" class="w-full">
                                Simpan
                            </flux:button>
                            <flux:button href="{{ route('mbp.index') }}" variant="ghost" class="w-full">
                                Batal
                            </flux:button>
                        </div>
                    </flux:card>

                    {{-- Info --}}
                    <flux:card class="bg-blue-50 border-blue-200 mt-6">
                        <div class="flex items-start gap-2 text-blue-800 text-xs">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px; max-width: 16px; max-height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="font-semibold mb-1">Informasi:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>MBP request untuk site yang membutuhkan backup power</li>
                                    <li>Nomor MBP akan di-generate otomatis</li>
                                    <li>Engineer bisa di-assign saat membuat atau nanti</li>
                                </ul>
                            </div>
                        </div>
                    </flux:card>
                </div>
            </div>
        </form>
    </div>

    @push('styles')
    <!-- Select2 CSS -->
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
        .select2-dropdown {
            border-color: #d1d5db;
            border-radius: 0.5rem;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #3b82f6;
        }
    </style>
    @endpush

    @push('scripts')
    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#site_id').select2({
                placeholder: '-- Pilih Site --',
                allowClear: true,
                width: '100%',
                templateResult: formatSiteOption,
                templateSelection: formatSiteSelection
            });

            $('#engineer_id').select2({
                placeholder: '-- Assign Nanti --',
                allowClear: true,
                width: '100%'
            });

            function formatSiteOption(site) {
                if (!site.id) {
                    return site.text;
                }

                var $option = $(site.element);
                var area = $option.data('area');
                var region = $option.data('region');

                var $result = $(
                    '<div class="select2-result-site">' +
                        '<div class="font-semibold">' + site.text + '</div>' +
                        (area ? '<div class="text-xs text-gray-500">Area: ' + area + (region ? ' | Region: ' + region : '') + '</div>' : '') +
                    '</div>'
                );

                return $result;
            }

            function formatSiteSelection(site) {
                return site.text;
            }
        });
    </script>
    @endpush
</x-layouts.app>
