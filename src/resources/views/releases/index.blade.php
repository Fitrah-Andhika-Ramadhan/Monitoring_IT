<x-layouts.app title="Releases & Deploy" subtitle="Checklist rilis konsisten, deploy terlacak, tiap langkah otomatis jadi data KPI">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">+ Rilis baru</button>
    </x-slot>

    <div class="grid grid-cols-3 gap-5">

        {{-- Releases list --}}
        <div class="rc-card p-5 col-span-1">
            <h2 class="text-sm font-bold text-[#0F766E] mb-1">Semua rilis</h2>
            <p class="text-xs text-[#6B7280] mb-4">Rollback: {{ $rollbacks }}/{{ $thisMonth }} ({{ $rollbackRate }}%) — target ≤10%</p>

            @if($releases->isEmpty())
            <div class="text-center py-10 text-[#9CA3AF]">
                <p class="text-3xl mb-2">🚀</p>
                <p class="text-sm font-semibold">Belum ada rilis</p>
                <p class="text-xs mt-1">Buat rilis pertama Anda</p>
            </div>
            @else
            <div class="space-y-1 mb-4">
                <div class="grid grid-cols-3 gap-2 px-3 py-2 bg-[#F3F4F6] rounded-lg text-xs font-bold text-[#374151]">
                    <span>Versi</span><span>Tanggal</span><span>Hasil</span>
                </div>
                @foreach($releases->take(10) as $r)
                <div @class([
                    'grid grid-cols-3 gap-2 px-3 py-2.5 rounded-lg text-sm cursor-pointer',
                    'bg-[#EFF6FF] border border-[#0F766E]' => in_array($r->status,['draft','staging']),
                    'bg-[#FEF2F2]' => $r->status==='rolled_back',
                    'bg-white hover:bg-[#F9FAFB]' => $r->status==='production',
                ])>
                    <span class="font-bold text-[#1D4ED8] text-xs">{{ $r->version }}</span>
                    <span class="text-xs text-[#374151]">{{ $r->deployed_at?->format('d M') ?? '—' }}</span>
                    @if(in_array($r->status,['draft','staging'])) <span class="rc-badge-warning text-[9px]">{{ strtoupper($r->status) }}</span>
                    @elseif($r->status==='production') <span class="rc-badge-success text-[9px]">SUKSES ✓</span>
                    @else <span class="rc-badge-danger text-[9px]">ROLLBACK</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <div class="grid grid-cols-2 gap-3 mt-4">
                <div class="bg-[#ECFDF5] rounded-xl p-3 border border-[#D1FAE5]">
                    <p class="text-xs text-[#166534] font-bold">On-schedule</p>
                    <p class="text-2xl font-extrabold text-[#166534]">{{ $onSchedulePct }}%</p>
                    <p class="text-[10px] text-[#166534]">target ≥85%</p>
                </div>
                <div class="bg-[#FEF2F2] rounded-xl p-3 border border-[#FCA5A5]">
                    <p class="text-xs text-[#991B1B] font-bold">Rollback rate</p>
                    <p class="text-2xl font-extrabold text-[#991B1B]">{{ $rollbackRate }}%</p>
                    <p class="text-[10px] text-[#991B1B]">target ≤10%</p>
                </div>
            </div>
            <p class="text-[10px] text-[#9CA3AF] mt-2">Dihitung otomatis dari pipeline</p>
        </div>

        {{-- Release checklist --}}
        <div class="rc-card p-5 col-span-2" x-data="{ rollbackConfirm: false }">
            @if($activeRelease)
            <div class="flex items-center justify-between mb-1">
                <h2 class="text-base font-extrabold text-[#1F2937]">Rilis berjalan — {{ $activeRelease->version }} · {{ $activeRelease->system }}</h2>
                <span class="rc-badge-warning">{{ strtoupper($activeRelease->status) }} · {{ $activeRelease->progress }}%</span>
            </div>
            <p class="text-xs text-[#6B7280] mb-4">Pipeline rilis · solo mode: semua langkah dikelola sendiri</p>
            <hr class="border-[#E5E7EB] mb-4">
            <div class="space-y-3">
                @foreach([
                    ['Uji fungsi (unit test & manual)', $activeRelease->step_unit_test],
                    ['Deploy ke staging', $activeRelease->step_staging],
                    ['Deploy ke produksi', $activeRelease->step_deployed],
                    ['Catatan rilis + tag Git', $activeRelease->step_release_notes],
                    ['Update dokumentasi sistem', $activeRelease->step_docs_updated],
                ] as [$step, $done])
                <div @class([
                    'rounded-xl px-5 py-3 border',
                    'bg-[#ECFDF5] border-[#A7F3D0]' => $done,
                    'bg-[#F9FAFB] border-[#E5E7EB]' => !$done,
                ])>
                    <p class="text-sm font-semibold {{ $done ? 'text-[#166534]' : 'text-[#9CA3AF]' }}">
                        {{ $done ? '✓' : '☐' }} {{ $step }}
                    </p>
                </div>
                @endforeach

                <div class="rounded-xl px-5 py-3 border border-[#E5E7EB]">
                    <p class="text-sm font-semibold text-[#9CA3AF]">☐ Rollback (bila gagal)</p>
                    <div class="mt-2" x-show="!rollbackConfirm">
                        <button @click="rollbackConfirm=true" class="bg-[#FEE2E2] border border-[#FCA5A5] text-[#991B1B] text-xs font-bold py-1.5 px-4 rounded-lg">↩ Rollback</button>
                    </div>
                    <div x-show="rollbackConfirm" class="mt-2 bg-[#FEF2F2] rounded-lg p-3 text-xs text-[#991B1B]">
                        ⚠ Konfirmasi rollback ke versi sebelumnya?
                        <div class="flex gap-2 mt-2">
                            <button class="rc-btn-danger text-xs py-1.5 px-3">Ya, rollback</button>
                            <button @click="rollbackConfirm=false" class="rc-btn-outline text-xs py-1.5 px-3">Batal</button>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-16 text-[#9CA3AF]">
                <p class="text-4xl mb-3">🚀</p>
                <p class="text-sm font-semibold text-[#374151]">Tidak ada rilis aktif saat ini</p>
                <p class="text-xs mt-1">Klik "+ Rilis baru" untuk memulai pipeline rilis</p>
            </div>
            @endif
        </div>
    </div>
</x-layouts.app>
