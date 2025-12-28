<x-layouts.app title="Ubah Site">
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl" class="mb-2">Ubah Site</flux:heading>
            <flux:subheading>Perbarui informasi site</flux:subheading>
        </div>

        {{-- Form --}}
        <flux:card>
            <form method="POST" action="{{ route('admin.sites.update', $site) }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Site Information --}}
                <div class="space-y-4">
                    <flux:heading size="lg">Site Information</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="site_id">Site ID *</flux:label>
                            <flux:input
                                id="site_id"
                                name="site_id"
                                type="text"
                                value="{{ old('site_id', $site->site_id) }}"
                                required
                                placeholder="e.g., SITE001"
                            />
                            @error('site_id')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="site_name">Site Name *</flux:label>
                            <flux:input
                                id="site_name"
                                name="site_name"
                                type="text"
                                value="{{ old('site_name', $site->site_name) }}"
                                required
                                placeholder="Enter site name"
                            />
                            @error('site_name')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="area">Area *</flux:label>
                            <flux:input
                                id="area"
                                name="area"
                                type="text"
                                value="{{ old('area', $site->area) }}"
                                required
                                placeholder="e.g., Jakarta Selatan"
                            />
                            @error('area')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="region">Region *</flux:label>
                            <flux:input
                                id="region"
                                name="region"
                                type="text"
                                value="{{ old('region', $site->region) }}"
                                required
                                placeholder="e.g., DKI Jakarta"
                            />
                            @error('region')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <flux:label for="alamat">Address *</flux:label>
                        <flux:textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            required
                            placeholder="Enter complete address">{{ old('alamat', $site->alamat) }}</flux:textarea>
                        @error('alamat')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                {{-- GPS Coordinates --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">GPS Coordinates</flux:heading>
                    <p class="text-sm text-gray-600">Klik pada peta untuk memilih lokasi, atau masukkan koordinat secara manual</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="latitude">Latitude</flux:label>
                            <flux:input
                                id="latitude"
                                name="latitude"
                                type="number"
                                step="0.00000001"
                                value="{{ old('latitude', $site->latitude) }}"
                                placeholder="-6.200000"
                            />
                            <flux:description>Range: -90 to 90</flux:description>
                            @error('latitude')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="longitude">Longitude</flux:label>
                            <flux:input
                                id="longitude"
                                name="longitude"
                                type="number"
                                step="0.00000001"
                                value="{{ old('longitude', $site->longitude) }}"
                                placeholder="106.816666"
                            />
                            <flux:description>Range: -180 to 180</flux:description>
                            @error('longitude')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>

                    {{-- Interactive Map --}}
                    <div class="mt-4">
                        <label class="text-sm font-medium text-gray-700 mb-2 block">Pilih Lokasi di Peta</label>
                        <div id="mapPicker" style="height: 400px; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;"></div>
                        <p class="text-xs text-gray-500 mt-2">💡 Tip: Klik pada peta untuk memindahkan marker, atau drag marker untuk posisi yang presisi</p>
                    </div>
                </div>

                {{-- Site Status & PIC --}}
                <div class="space-y-4 border-t pt-6">
                    <flux:heading size="lg">Site Status & PIC</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:label for="status">Site Status *</flux:label>
                            <flux:select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="active" {{ old('status', $site->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $site->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="maintenance" {{ old('status', $site->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </flux:select>
                            @error('status')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>

                        <div>
                            <flux:label for="pic_engineer_id">PIC Engineer</flux:label>
                            <flux:select id="pic_engineer_id" name="pic_engineer_id">
                                <option value="">Select Engineer</option>
                                @foreach($engineers as $engineer)
                                    <option value="{{ $engineer->id }}" {{ old('pic_engineer_id', $site->pic_engineer_id) == $engineer->id ? 'selected' : '' }}>
                                        {{ $engineer->name }} ({{ ucfirst($engineer->role) }})
                                    </option>
                                @endforeach
                            </flux:select>
                            @error('pic_engineer_id')
                                <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 border-t pt-6">
                    <flux:button variant="ghost" href="{{ route('admin.sites.index') }}" wire:navigate>
                        Batal
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Simpan
                    </flux:button>
                </div>
            </form>
        </flux:card>

        {{-- Hapus Site --}}
        <flux:card class="border-red-200">
            <div class="space-y-3">
                <flux:heading size="lg" class="text-red-600">Danger Zone</flux:heading>
                <p class="text-sm text-gray-600">
                    Once you delete this site, all related data will be affected. This action cannot be undone.
                </p>
                <form method="POST" action="{{ route('admin.sites.destroy', $site) }}" onsubmit="return confirm('Are you sure you want to delete this site? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger">
                        Hapus Site
                    </flux:button>
                </form>
            </div>
        </flux:card>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    <script>
        const defaultLat = -6.200000;
        const defaultLng = 106.816666;

        const currentLat = parseFloat(document.getElementById('latitude').value) || defaultLat;
        const currentLng = parseFloat(document.getElementById('longitude').value) || defaultLng;

        const map = L.map('mapPicker').setView([currentLat, currentLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
        }).addTo(map);

        let marker = null;

        if (document.getElementById('latitude').value && document.getElementById('longitude').value) {
            marker = L.marker([currentLat, currentLng], {
                draggable: true
            }).addTo(map);

            marker.bindPopup(`
                <div style="text-align: center;">
                    <strong>{{ $site->site_name }}</strong><br>
                    <small>${currentLat.toFixed(6)}, ${currentLng.toFixed(6)}</small>
                </div>
            `);

            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                document.getElementById('latitude').value = position.lat.toFixed(8);
                document.getElementById('longitude').value = position.lng.toFixed(8);

                marker.getPopup().setContent(`
                    <div style="text-align: center;">
                        <strong>{{ $site->site_name }}</strong><br>
                        <small>${position.lat.toFixed(6)}, ${position.lng.toFixed(6)}</small>
                    </div>
                `);
            });
        }

        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            document.getElementById('latitude').value = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            marker.bindPopup(`
                <div style="text-align: center;">
                    <strong>{{ $site->site_name }}</strong><br>
                    <small>${lat.toFixed(6)}, ${lng.toFixed(6)}</small>
                </div>
            `).openPopup();

            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                document.getElementById('latitude').value = position.lat.toFixed(8);
                document.getElementById('longitude').value = position.lng.toFixed(8);

                marker.getPopup().setContent(`
                    <div style="text-align: center;">
                        <strong>{{ $site->site_name }}</strong><br>
                        <small>${position.lat.toFixed(6)}, ${position.lng.toFixed(6)}</small>
                    </div>
                `);
            });
        });

        document.getElementById('latitude').addEventListener('change', updateMarkerFromInput);
        document.getElementById('longitude').addEventListener('change', updateMarkerFromInput);

        function updateMarkerFromInput() {
            const lat = parseFloat(document.getElementById('latitude').value);
            const lng = parseFloat(document.getElementById('longitude').value);

            if (lat && lng && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                if (marker) {
                    map.removeLayer(marker);
                }

                marker = L.marker([lat, lng], {
                    draggable: true
                }).addTo(map);

                map.setView([lat, lng], 13);

                marker.bindPopup(`
                    <div style="text-align: center;">
                        <strong>{{ $site->site_name }}</strong><br>
                        <small>${lat.toFixed(6)}, ${lng.toFixed(6)}</small>
                    </div>
                `);

                marker.on('dragend', function(e) {
                    const position = marker.getLatLng();
                    document.getElementById('latitude').value = position.lat.toFixed(8);
                    document.getElementById('longitude').value = position.lng.toFixed(8);

                    marker.getPopup().setContent(`
                        <div style="text-align: center;">
                            <strong>{{ $site->site_name }}</strong><br>
                            <small>${position.lat.toFixed(6)}, ${position.lng.toFixed(6)}</small>
                        </div>
                    `);
                });
            }
        }
    </script>
    @endpush
</x-layouts.app>
