@props([
    'label' => null,
    'name' => '',
    'id' => null,
    'value' => '',
    'placeholder' => 'Pilih tanggal',
    'required' => false,
    'format' => 'Y-m-d',
    'displayFormat' => 'd M Y',
])

@php
    $inputId = $id ?? $name;
@endphp

<div>
    @if($label)
        <flux:label for="{{ $inputId }}">{{ $label }}</flux:label>
    @endif

    <flux:input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="text"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
        x-data
        x-init="
            flatpickr($el, {
                dateFormat: '{{ $format }}',
                altInput: true,
                altFormat: '{{ $displayFormat }}',
                allowInput: true,
                locale: {
                    firstDayOfWeek: 1,
                    weekdays: {
                        shorthand: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                        longhand: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']
                    },
                    months: {
                        shorthand: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                        longhand: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
                    }
                }
            });
        "
    />

    @error($name)
        <flux:error>{{ $message }}</flux:error>
    @enderror
</div>
