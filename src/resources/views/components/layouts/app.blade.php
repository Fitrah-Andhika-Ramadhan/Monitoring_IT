<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'RC3ID IT Work Hub' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#F6F8FA] font-sans text-[#1F2937]" x-data>

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ─────────────────────────────────── --}}
    <aside class="w-60 flex-shrink-0 bg-[#0B3D39] flex flex-col overflow-y-auto">

        {{-- Logo --}}
        <div class="px-5 py-5 border-b border-white/10">
            <span class="text-white font-extrabold text-base tracking-tight">RC3ID IT Work Hub</span>
            <p class="text-[#5EEAD4] text-xs mt-0.5">{{ Auth::user()->name ?? 'Staf IT' }}</p>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5">
            @php
                $navItems = [
                    ['route' => 'dashboard',  'icon' => '☀', 'label' => 'My Day'],
                    ['route' => 'tickets',    'icon' => '▤', 'label' => 'Tickets Board'],
                    ['route' => 'releases',   'icon' => '⇧', 'label' => 'Releases & Deploy'],
                    ['route' => 'uptime',     'icon' => '◔', 'label' => 'Uptime & Alerts'],
                    ['route' => 'security',   'icon' => '⛨', 'label' => 'Security Queue'],
                    ['route' => 'backups',    'icon' => '▣', 'label' => 'Backups'],
                    ['route' => 'docs.index', 'icon' => '◫', 'label' => 'Documentation'],
                    ['route' => 'idp',        'icon' => '◈', 'label' => 'IDP Progress'],
                    ['route' => 'reports',    'icon' => '▦', 'label' => 'Reports (HR)'],
                ];
            @endphp

            @foreach ($navItems as $item)
                @if (Route::has($item['route']))
                    <a href="{{ route($item['route']) }}"
                       class="{{ request()->routeIs($item['route']) ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <span class="text-base w-5 text-center">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="sidebar-link opacity-50 cursor-not-allowed">
                        <span class="text-base w-5 text-center">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>

        {{-- Quick actions --}}
        <div class="px-3 py-4 border-t border-white/10">
            <div class="bg-[#0A3330] rounded-xl px-4 py-3">
                <p class="text-white text-xs font-bold mb-2">Quick actions</p>
                <div class="flex flex-col gap-1.5">
                    @if(Route::has('tickets'))
                    <a href="{{ route('tickets') }}?new=1"
                       class="text-[#5EEAD4] text-xs hover:text-white transition-colors">
                        + New ticket
                    </a>
                    @endif
                    @if(Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}#worklog"
                       class="text-[#5EEAD4] text-xs hover:text-white transition-colors">
                        + Log work
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </aside>

    {{-- ── Main area ──────────────────────────────── --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="bg-white border-b border-[#E5E7EB] px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 class="text-base font-bold text-[#1F2937]">{{ $title ?? 'My Day' }}</h1>
                <p class="text-xs text-[#6B7280]">{{ $subtitle ?? '' }}</p>
            </div>
            <div class="flex items-center gap-3">
                @if(isset($headerAction))
                    {{ $headerAction }}
                @endif
                <div class="w-8 h-8 rounded-full bg-[#0F766E] flex items-center justify-center text-white text-xs font-bold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'IT', 0, 2)) }}
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>

<x-flash />
</body>
</html>
