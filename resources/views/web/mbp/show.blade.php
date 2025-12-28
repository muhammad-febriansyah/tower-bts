<x-layouts.app title="Detail MBP Request">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Detail MBP Request</flux:heading>
                <flux:subheading>{{ $mbp->mbp_number }}</flux:subheading>
            </div>
            <flux:button href="{{ route('mbp.index') }}" variant="ghost" icon="arrow-left">
                Kembali
            </flux:button>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <flux:card class="bg-green-50 border-green-200">
                <div class="flex items-center text-green-800">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" style="width: 20px; height: 20px; min-width: 20px; min-height: 20px; max-width: 20px; max-height: 20px;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </flux:card>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Information --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- MBP Info --}}
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Informasi MBP</flux:heading>

                    <div class="space-y-4">
                        <div>
                            <flux:label>Nomor MBP</flux:label>
                            <p class="text-gray-900 font-semibold text-lg">{{ $mbp->mbp_number }}</p>
                        </div>

                        <div>
                            <flux:label>Site</flux:label>
                            <p class="text-gray-900 font-medium">{{-- {{ $mbp->site->site_id }} - --}}{{ $mbp->site->site_name }}</p>
                            @if($mbp->site->area)
                            <p class="text-sm text-gray-500">{{ $mbp->site->area }}, {{ $mbp->site->regional }}</p>
                            @endif
                        </div>

                        <div>
                            <flux:label>Keterangan Gangguan/Kebutuhan</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $mbp->keterangan_gangguan }}</p>
                        </div>

                        @if($mbp->catatan_engineer)
                        <div>
                            <flux:label>Catatan Engineer</flux:label>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $mbp->catatan_engineer }}</p>
                        </div>
                        @endif

                        @if($mbp->latitude_setup && $mbp->longitude_setup)
                        <div>
                            <flux:label>Lokasi Setup</flux:label>
                            <p class="text-gray-900">
                                Lat: {{ $mbp->latitude_setup }}, Long: {{ $mbp->longitude_setup }}
                            </p>
                            <a
                                href="https://www.google.com/maps?q={{ $mbp->latitude_setup }},{{ $mbp->longitude_setup }}"
                                target="_blank"
                                class="text-blue-600 text-sm hover:underline"
                            >
                                Lihat di Google Maps →
                            </a>
                        </div>
                        @endif>
                    </div>
                </flux:card>

                {{-- Installation Photos --}}
                @if($mbp->foto_instalasi)
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Foto Instalasi</flux:heading>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($mbp->foto_instalasi as $foto)
                            <div class="relative group">
                                <img
                                    src="{{ Storage::url($foto) }}"
                                    alt="Foto Instalasi"
                                    class="w-full h-32 object-cover rounded-lg border border-gray-200"
                                />
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all rounded-lg flex items-center justify-center">
                                    <a
                                        href="{{ Storage::url($foto) }}"
                                        target="_blank"
                                        class="opacity-0 group-hover:opacity-100 text-white bg-blue-600 px-3 py-1 rounded text-sm font-medium"
                                    >
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </flux:card>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Status Card --}}
                <flux:card class="{{ $mbp->status === 'completed' ? 'bg-green-50 border-green-200' : 'bg-blue-50 border-blue-200' }}">
                    <div class="text-center">
                        @php
                            $statusColors = [
                                'submitted' => ['color' => 'yellow', 'text' => 'Submitted', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                                'assigned' => ['color' => 'blue', 'text' => 'Assigned', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                'on_progress' => ['color' => 'purple', 'text' => 'On Progress', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                'completed' => ['color' => 'green', 'text' => 'Completed', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                'cancelled' => ['color' => 'gray', 'text' => 'Cancelled', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ];
                            $statusInfo = $statusColors[$mbp->status] ?? $statusColors['submitted'];
                        @endphp
                        <flux:badge color="{{ $statusInfo['color'] }}" size="lg" class="mb-2">
                            {{ $statusInfo['text'] }}
                        </flux:badge>
                        <p class="text-sm text-gray-700 mt-2">Status MBP Request</p>
                    </div>
                </flux:card>

                {{-- Timeline --}}
                <flux:card>
                    <flux:heading size="md" class="mb-4">Timeline</flux:heading>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dibuat:</span>
                            <span class="font-semibold">{{ $mbp->created_at->format('d M Y') }}</span>
                        </div>

                        @if($mbp->submitted_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Submitted:</span>
                            <span class="font-semibold">{{ $mbp->submitted_at->format('d M Y') }}</span>
                        </div>
                        @endif

                        @if($mbp->assigned_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Assigned:</span>
                            <span class="font-semibold">{{ $mbp->assigned_at->format('d M Y') }}</span>
                        </div>
                        @endif

                        @if($mbp->setup_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Setup:</span>
                            <span class="font-semibold">{{ $mbp->setup_at->format('d M Y') }}</span>
                        </div>
                        @endif

                        @if($mbp->completed_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Completed:</span>
                            <span class="font-semibold">{{ $mbp->completed_at->format('d M Y') }}</span>
                        </div>
                        @endif
                    </div>
                </flux:card>

                {{-- People --}}
                <flux:card>
                    <flux:heading size="md" class="mb-4">Tim</flux:heading>

                    <div class="space-y-3">
                        <div>
                            <flux:label>HD RSS</flux:label>
                            <p class="text-gray-900 font-medium">{{ $mbp->hdRss->name }}</p>
                            <p class="text-sm text-gray-500">{{ $mbp->hdRss->email }}</p>
                        </div>

                        @if($mbp->engineer)
                        <div>
                            <flux:label>Engineer</flux:label>
                            <p class="text-gray-900 font-medium">{{ $mbp->engineer->name }}</p>
                            <p class="text-sm text-gray-500">{{ $mbp->engineer->email }}</p>
                        </div>
                        @endif
                    </div>
                </flux:card>

                {{-- Assign Engineer (HD RSS only, if not assigned) --}}
                @if(auth()->user()->role === 'hd_rss' && $mbp->status === 'submitted' && !$mbp->engineer_id)
                <flux:card class="bg-yellow-50 border-yellow-200">
                    <flux:heading size="md" class="mb-3">Assign Engineer</flux:heading>

                    <form method="POST" action="{{ route('mbp.assign', $mbp->id) }}">
                        @csrf
                        <div class="space-y-3">
                            <flux:select name="engineer_id" required>
                                <option value="">-- Pilih Engineer --</option>
                                @foreach(\App\Models\User::whereIn('role', ['engineer', 'mitra'])->orderBy('name')->get() as $engineer)
                                    <option value="{{ $engineer->id }}">{{ $engineer->name }}</option>
                                @endforeach
                            </flux:select>
                            <flux:button type="submit" variant="primary" class="w-full">
                                Assign
                            </flux:button>
                        </div>
                    </form>
                </flux:card>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
