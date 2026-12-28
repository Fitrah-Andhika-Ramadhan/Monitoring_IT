<x-layouts.app title="IDP Progress" subtitle="Jalur pengembangan infrastruktur server 12 bulan · dikelola sendiri">

    {{-- Header progress --}}
    <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl px-6 py-4 flex items-center justify-between mb-6">
        <div>
            <p class="text-sm font-bold text-[#1E40AF]">
                {{ $stages->where('status','active')->count() ? 'Tahap ' . $stages->firstWhere('status','active')->stage_number . ' sedang berjalan' : 'Belum dimulai' }}
            </p>
            <p class="text-xs text-[#1D4ED8] mt-1">Pola belajar 70-20-10 · 70% praktik · 20% mentor · 10% pelatihan formal</p>
        </div>
        <div class="text-right">
            <p class="text-xs text-[#6B7280] mb-1">{{ $progressPct }}% ({{ $currentMonth }}/{{ $totalMonths }} bulan)</p>
            <div class="w-48 bg-[#DBEAFE] rounded-full h-2">
                <div class="bg-[#0F766E] h-2 rounded-full" style="width:{{ $progressPct }}%"></div>
            </div>
        </div>
    </div>

    {{-- 4 Stage cards --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        @foreach($stages as $stage)
        @php
        $stateStyle = [
            'done'   => 'bg-[#ECFDF5] border-[#16A34A] text-[#166534]',
            'active' => 'bg-[#FFFBEB] border-[#F59E0B] text-[#92400E]',
            'locked' => 'bg-[#F3F4F6] border-[#E5E7EB] text-[#9CA3AF]',
        ][$stage->status];
        $badgeStyle = ['done'=>'bg-[#166534] text-white','active'=>'bg-[#F59E0B] text-white','locked'=>'bg-[#9CA3AF] text-white'][$stage->status];
        $badgeLabel = ['done'=>'SELESAI ✓','active'=>'BERJALAN ◉','locked'=>'🔒 TERKUNCI'][$stage->status];
        @endphp
        <div class="rounded-xl border-2 p-4 flex flex-col {{ $stateStyle }}">
            <span class="text-[9px] font-bold px-2 py-0.5 rounded-full w-fit mb-3 {{ $badgeStyle }}">{{ $badgeLabel }}</span>
            <p class="text-base font-extrabold mb-0.5">Tahap {{ $stage->stage_number }}</p>
            <p class="text-sm font-bold mb-0.5">{{ $stage->label }}</p>
            <p class="text-xs mb-3">{{ $stage->period }}</p>
            <hr class="border-current opacity-20 mb-3">
            <p class="text-xs font-bold mb-1">Kegiatan:</p>
            @foreach($stage->activities ?? [] as $act)
            <p class="text-xs mb-0.5">· {{ $act }}</p>
            @endforeach
            <hr class="border-current opacity-20 my-3">
            <p class="text-xs font-bold mb-2">Gate akses:</p>
            @if($stage->gate_open)
                <span class="text-[9px] bg-[#166534] text-white px-3 py-1.5 rounded-lg font-bold">▼ {{ $stage->gate_description }} — TERBUKA</span>
            @else
                <span class="text-[9px] bg-white/40 px-3 py-1.5 rounded-lg font-semibold opacity-70">🔒 {{ $stage->gate_description }}</span>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Evidence table --}}
    <div class="rc-card p-5 mb-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                @php $activeStage = $stages->firstWhere('status','active') ?? $stages->first(); @endphp
                <h2 class="text-sm font-bold text-[#0F766E]">
                    Bukti Kompetensi — Tahap {{ $activeStage?->stage_number }} ({{ $activeStage?->label }})
                </h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Unggah bukti → gate akses terbuka otomatis setelah semua terisi</p>
            </div>
            <button class="rc-btn-primary text-xs py-2">↑ Unggah bukti</button>
        </div>

        @php
        $allEvidences = $stages->flatMap(fn($s) => $s->evidences->map(fn($e) => ['stage'=>$s,'evidence'=>$e]));
        @endphp

        @if($allEvidences->isEmpty())
        <div class="text-center py-10 text-[#9CA3AF]">
            <p class="text-3xl mb-2">📋</p>
            <p class="text-sm font-semibold">Belum ada bukti diunggah</p>
            <p class="text-xs mt-1">Klik tombol "Unggah bukti" untuk mulai Tahap 1</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                    <tr class="text-xs font-bold text-[#374151]">
                        <th class="text-left px-4 py-3">Bukti</th>
                        <th class="text-left px-4 py-3">Tahap</th>
                        <th class="text-left px-4 py-3">Diunggah</th>
                        <th class="text-left px-4 py-3">Status</th>
                        <th class="text-left px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    @foreach($allEvidences as $item)
                    @php $e = $item['evidence']; $s = $item['stage']; @endphp
                    <tr @class(['hover:bg-[#F9FAFB]','bg-[#ECFDF5]'=>$e->status==='verified','bg-[#FFFBEB]'=>$e->status==='submitted'])>
                        <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $e->title }}</td>
                        <td class="px-4 py-3 text-xs text-[#374151]">Tahap {{ $s->stage_number }} · {{ $s->label }}</td>
                        <td class="px-4 py-3 text-xs text-[#374151]">{{ $e->submitted_at?->format('d M Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($e->status==='verified') <span class="rc-badge-success text-[9px]">DITERIMA ✓</span>
                            @elseif($e->status==='submitted') <span class="rc-badge-warning text-[9px]">DIKIRIM</span>
                            @else <span class="rc-badge-neutral text-[9px]">MENUNGGU</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($e->status==='submitted')
                                <button class="rc-btn-primary text-[9px] py-1 px-3">✓ Verifikasi</button>
                            @elseif($e->status==='missing')
                                <button class="text-xs text-[#0F766E] hover:underline">Unggah</button>
                            @else
                                <span class="text-xs text-[#9CA3AF]">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Warning & Mentor --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-[#FEF2F2] border border-[#FCA5A5] rounded-xl px-5 py-4">
            <p class="text-sm font-bold text-[#991B1B] mb-1">⚠ Perhatian</p>
            <p class="text-xs text-[#B91C1C]">Hak admin penuh <strong>tidak diberikan</strong> sebelum Tahap 3 lulus. Gate akses terbuka otomatis setelah semua bukti tahap terisi.</p>
        </div>
        <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl px-5 py-4">
            <p class="text-sm font-bold text-[#1E40AF] mb-1">Mentor & Dukungan Eksternal</p>
            <p class="text-xs text-[#1D4ED8] mb-1">Tahap 2: Magang singkat DSTI UNPAD (bila memungkinkan)</p>
            <p class="text-xs text-[#1D4ED8]">Tahap 4: Ikatan dinas tertulis sebelum sertifikasi berbayar</p>
        </div>
    </div>

</x-layouts.app>
