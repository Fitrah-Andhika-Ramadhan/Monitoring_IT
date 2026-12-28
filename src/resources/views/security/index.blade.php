<x-layouts.app title="Security Queue" subtitle="Antrean kerentanan · tutup kritis ≤7 hari · log akses data produksi">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">+ Tambah temuan</button>
    </x-slot>

    {{-- Summary tiles --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl {{ $criticalOpen > 0 ? 'bg-[#FEE2E2]' : 'bg-[#ECFDF5]' }} flex items-center justify-center text-2xl font-extrabold {{ $criticalOpen > 0 ? 'text-[#DC2626]' : 'text-[#166534]' }}">{{ $criticalOpen }}</div>
            <div>
                <p class="text-sm font-bold {{ $criticalOpen > 0 ? 'text-[#991B1B]' : 'text-[#166534]' }}">Kritis open</p>
                <p class="text-xs {{ $criticalOpen > 0 ? 'text-[#B91C1C]' : 'text-[#166534]' }}">{{ $criticalOpen > 0 ? 'Harus tutup ≤7 hari' : 'Aman ✓' }}</p>
            </div>
        </div>
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl {{ $highOpen > 0 ? 'bg-[#FEF3C7]' : 'bg-[#ECFDF5]' }} flex items-center justify-center text-2xl font-extrabold {{ $highOpen > 0 ? 'text-[#92400E]' : 'text-[#166534]' }}">{{ $highOpen }}</div>
            <div>
                <p class="text-sm font-bold">Tinggi open</p>
                <p class="text-xs text-[#6B7280]">Prioritas berikutnya</p>
            </div>
        </div>
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#ECFDF5] flex items-center justify-center text-xl font-extrabold text-[#166534]">{{ round($avgClosureDays,1) }}</div>
            <div>
                <p class="text-sm font-bold text-[#166534]">Rata-rata tutup</p>
                <p class="text-xs text-[#166534]">Kritis/tinggi · target ≤7 hari {{ $avgClosureDays <= 7 ? '✓' : '⚠' }}</p>
            </div>
        </div>
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EFF6FF] flex items-center justify-center text-2xl font-extrabold text-[#1E40AF]">{{ $totalThisMonth }}</div>
            <div>
                <p class="text-sm font-bold text-[#1E40AF]">Total bulan ini</p>
                <p class="text-xs text-[#1E40AF]">Semua tingkat</p>
            </div>
        </div>
    </div>

    {{-- Vulnerability table --}}
    <div class="rc-card overflow-hidden mb-6">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <h2 class="text-sm font-bold text-[#0F766E]">Register Kerentanan</h2>
        </div>
        @if($vulns->isEmpty())
        <div class="text-center py-16 text-[#9CA3AF]">
            <p class="text-4xl mb-3">🔒</p>
            <p class="text-sm font-semibold text-[#374151]">Tidak ada kerentanan tercatat</p>
            <p class="text-xs mt-1">Tambah temuan saat ditemukan, atau tunggu webhook dari aplikasi produksi</p>
        </div>
        @else
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Temuan</th>
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Tingkat</th>
                    <th class="text-left px-4 py-3">Ditemukan</th>
                    <th class="text-left px-4 py-3">Umur</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach($vulns as $v)
                <tr @class(['hover:bg-[#F9FAFB]','bg-[#FEF2F2]'=>$v->severity==='critical'&&$v->status!=='closed'])>
                    <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $v->title }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $v->system }}</td>
                    <td class="px-4 py-3">
                        @if($v->severity==='critical') <span class="rc-badge-danger text-[9px]">KRITIS</span>
                        @elseif($v->severity==='high') <span class="rc-badge-warning text-[9px]">TINGGI</span>
                        @elseif($v->severity==='medium') <span class="rc-badge-info text-[9px]">SEDANG</span>
                        @else <span class="rc-badge-neutral text-[9px]">RENDAH</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $v->found_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-xs font-bold {{ $v->is_overdue ? 'text-[#DC2626]' : 'text-[#374151]' }}">
                        {{ $v->age_days }} hari {{ $v->is_overdue ? '⚠' : '' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($v->status==='open') <span class="rc-badge-danger text-[9px]">OPEN</span>
                        @elseif($v->status==='in_progress') <span class="rc-badge-warning text-[9px]">IN PROGRESS</span>
                        @else <span class="rc-badge-success text-[9px]">CLOSED ✓</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($v->status!=='closed')
                        <button class="text-xs text-[#0F766E] font-semibold hover:underline">Mark fixed</button>
                        @else
                        <span class="text-xs text-[#9CA3AF]">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Access log --}}
    <div class="rc-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <div>
                <h2 class="text-sm font-bold text-[#0F766E]">Log Akses & Insiden</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Tercatat otomatis dari webhook · kepatuhan UU 27/2022 PDP</p>
            </div>
            <button class="rc-btn-outline text-xs py-2">+ Catat akses</button>
        </div>
        @if($accessLogs->isEmpty())
        <div class="text-center py-12 text-[#9CA3AF]">
            <p class="text-3xl mb-2">📋</p>
            <p class="text-sm font-semibold">Belum ada log tercatat</p>
            <p class="text-xs mt-1">Log akan muncul otomatis saat webhook uptime/error diterima</p>
        </div>
        @else
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Waktu</th>
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Deskripsi</th>
                    <th class="text-left px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach($accessLogs as $log)
                <tr class="hover:bg-[#F9FAFB]">
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $log->occurred_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $log->system }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $log->description }}</td>
                    <td class="px-4 py-3">
                        @if($log->status==='open') <span class="rc-badge-warning text-[9px]">OPEN</span>
                        @else <span class="rc-badge-success text-[9px]">CLOSED</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-layouts.app>
