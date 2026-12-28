@props(['status' => 'todo'])

@php
    $map = [
        'doing'    => ['rc-badge-info',    'DOING'],
        'waiting'  => ['rc-badge-warning', 'WAIT APPR.'],
        'done'     => ['rc-badge-success', 'DONE ✓'],
        'todo'     => ['rc-badge-neutral', 'TO DO'],
        'backlog'  => ['rc-badge-neutral', 'BACKLOG'],
    ];
    [$classes, $label] = $map[strtolower($status)] ?? ['rc-badge-neutral', strtoupper($status)];
@endphp

<span class="rc-badge {{ $classes }} text-[9px]">{{ $label }}</span>
