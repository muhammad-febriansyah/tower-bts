# Date Picker Component

Komponen date picker menggunakan Flatpickr dengan kustomisasi untuk Flux UI dan bahasa Indonesia.

## Cara Penggunaan

### Penggunaan Dasar
```blade
<x-datepicker
    name="tanggal"
    label="Pilih Tanggal"
    placeholder="Pilih tanggal"
/>
```

### Dengan Value
```blade
<x-datepicker
    name="tanggal_mulai"
    label="Tanggal Mulai"
    :value="old('tanggal_mulai', $data->tanggal_mulai?->format('Y-m-d'))"
    placeholder="Pilih tanggal mulai"
/>
```

### Required Field
```blade
<x-datepicker
    name="tanggal_wajib"
    label="Tanggal Wajib"
    required
/>
```

### Custom Format
```blade
<x-datepicker
    name="tanggal"
    label="Tanggal"
    format="Y-m-d"
    displayFormat="d M Y"
/>
```

## Props Available

- `name` (required) - Nama field
- `label` - Label untuk field
- `id` - ID untuk input (default: sama dengan name)
- `value` - Value default
- `placeholder` - Placeholder text (default: "Pilih tanggal")
- `required` - Boolean untuk required field
- `format` - Format data yang disimpan (default: "Y-m-d")
- `displayFormat` - Format yang ditampilkan ke user (default: "d M Y")

## Fitur

- ✅ Bahasa Indonesia
- ✅ Format tanggal Indonesia (d M Y)
- ✅ Integrasi dengan Flux UI
- ✅ Custom styling dengan Tailwind
- ✅ Support old() helper untuk form validation
- ✅ Automatic error message display
- ✅ Mobile friendly
- ✅ Keyboard navigation

## Contoh di Form

```blade
<form method="POST" action="{{ route('admin.users.store') }}">
    @csrf

    <div class="grid grid-cols-2 gap-4">
        <x-datepicker
            name="contract_start"
            label="Tanggal Mulai Kontrak"
            :value="old('contract_start')"
            placeholder="Pilih tanggal mulai"
        />

        <x-datepicker
            name="contract_end"
            label="Tanggal Akhir Kontrak"
            :value="old('contract_end')"
            placeholder="Pilih tanggal akhir"
        />
    </div>

    <flux:button type="submit">Simpan</flux:button>
</form>
```
