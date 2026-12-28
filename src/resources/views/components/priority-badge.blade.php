@props(['priority' => 'medium'])

@php
    $classes = match(strtolower($priority)) {
        'high', 'tinggi'   => 'rc-badge-danger',
        'low', 'rendah'    => 'rc-badge-neutral',
        default            => 'rc-badge-warning',
    };
    $label = match(strtolower($priority)) {
        'high'   => 'HIGH',
        'tinggi' => 'TINGGI',
        'low'    => 'LOW',
        'rendah' => 'RENDAH',
        default  => 'MEDIUM',
    };
@endphp

<span class="rc-badge {{ $classes }} text-[9px]">{{ $label }}</span>
