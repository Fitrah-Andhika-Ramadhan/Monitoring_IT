<x-layouts.app title="Releases & Deploy" subtitle="Checklist rilis konsisten, deploy terlacak, tiap langkah otomatis jadi data KPI">
    <x-slot:headerAction>
        <button class="rc-btn-primary">+ Rilis baru</button>
    </x-slot>

    <div class="grid grid-cols-3 gap-5">

        {{-- Releases table --}}
        <div class="rc-card p-5 col-span-1">
            <h2 class="text-sm font-bold text-[#0F766E] mb-1">Semua rilis</h2>
            <p class="text-xs text-[#6B7280] mb-4">Rollback bulan ini: 1/12 (8%) — target ≤10%</p>

            <div class="space-y-1">
                {{-- Header --}}
                <div class="grid grid-cols-3 gap-2 px-3 py-2 bg-[#F3F4F6] rounded-lg text-xs font-bold text-[#374151]">
                    <span>Versi</span><span>Tanggal</span><span>Hasil</span>
                </div>

                @foreach ([
                    ['v2.4','—','in_progress'],
                    ['v2.3','18 Des','success'],
                    ['v2.2','28 Nov','rollback'],
                    ['v2.1','14 Nov','success'],
                    ['v2.0','1 Nov','success'],
                    ['v1.9','20 Okt','success'],
                ] as [$ver,$date,$result])
                <div @class([
                    'grid grid-cols-3 gap-2 px-3 py-2.5 rounded-lg text-sm cursor-pointer',
                    'bg-[#EFF6FF] border border-[#0F766E]' => $result==='in_progress',
                    'bg-[#FEF2F2]' => $result==='rollback',
                    'bg-white hover:bg-[#F9FAFB]' => $result==='success',
                ])>
                    <span class="font-bold text-[#1D4ED8]">{{ $ver }}</span>
                    <span class="text-[#374151]">{{ $date }}</span>
                    @if($result==='in_progress') <span class="rc-badge-warning text-[9px] w-fit">IN PROGRESS</span>
                    @elseif($result==='success') <span class="rc-badge-success text-[9px] w-fit">SUKSES ✓</span>
                    @else <span class="rc-badge-danger text-[9px] w-fit">ROLLBACK</span>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- KPI tiles --}}
            <div class="grid grid-cols-2 gap-3 mt-5">
                <div class="bg-[#ECFDF5] rounded-xl p-3 border border-[#D1FAE5]">
                    <p class="text-xs text-[#166534] font-bold">On-schedule</p>
                    <p class="text-2xl font-extrabold text-[#166534]">83%</p>
                    <p class="text-[10px] text-[#166534]">target ≥85% · 5 dari 6</p>
                </div>
                <div class="bg-[#FEF2F2] rounded-xl p-3 border border-[#FCA5A5]">
                    <p class="text-xs text-[#991B1B] font-bold">Rollback rate</p>
                    <p class="text-2xl font-extrabold text-[#991B1B]">8%</p>
                    <p class="text-[10px] text-[#991B1B]">target ≤10% · 1 dari 12</p>
                </div>
            </div>
            <p class="text-[10px] text-[#9CA3AF] mt-2">Dihitung otomatis dari pipeline — tidak ada form KPI terpisah</p>
        </div>

        {{-- Release checklist detail --}}
        <div class="rc-card p-5 col-span-2" x-data="{ rollbackConfirm: false }">
            <div class="flex items-center justify-between mb-1">
                <h2 class="text-base font-extrabold text-[#1F2937]">Rilis berjalan — v2.4 Career RC3ID</h2>
                <span class="rc-badge-warning">IN PROGRESS</span>
            </div>
            <p class="text-xs text-[#6B7280] mb-4">Dibuat: 22 Des 2026 · Staf: Fitrah · Tiket: #T-214, #T-209</p>
            <hr class="border-[#E5E7EB] mb-5">

            {{-- Steps --}}
            <div class="space-y-3">
                @foreach ([
                    ['1','Uji fungsi (unit test & manual)','Semua test suite hijau · cek manual fitur gambar hero','done','22 Des 08.30',''],
                    ['2','Deploy ke staging','URL: staging.career.rc3id.ac.id/v2.4 · Git: v2.4-staging','done','22 Des 09.00',''],
                    ['3','Persetujuan atasan','Review halaman staging sebelum deploy produksi','waiting','Menunggu Koord. IT',''],
                    ['4','Deploy ke produksi','Tersedia setelah langkah 3 disetujui','locked','',''],
                    ['5','Catatan rilis + tag Git','Tulis ringkasan perubahan · Git tag v2.4 otomatis','locked','',''],
                    ['6','Update status dokumentasi','Tandai README Career RC3ID sudah diperbarui · update KPI Docs','locked','',''],
                ] as [$num,$step,$desc,$state,$meta,$_])
                <div @class([
                    'rounded-xl px-5 py-4 border',
                    'bg-[#ECFDF5] border-[#A7F3D0]' => $state==='done',
                    'bg-[#EFF6FF] border-[#0F766E] border-2' => $state==='waiting',
                    'bg-[#F9FAFB] border-[#E5E7EB]' => $state==='locked',
                ])>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p @class([
                                'text-sm font-bold',
                                'text-[#166534]' => $state==='done',
                                'text-[#1E40AF]' => $state==='waiting',
                                'text-[#9CA3AF]' => $state==='locked',
                            ])>
                                @if($state==='done') ✓ @elseif($state==='waiting') ◐ @else ☐ @endif
                                {{ $num }}. {{ $step }}
                            </p>
                            <p class="text-xs mt-1 {{ $state==='locked' ? 'text-[#9CA3AF]' : ($state==='done' ? 'text-[#166534]' : 'text-[#1E40AF]') }}">{{ $desc }}</p>
                            @if($meta)
                            <p class="text-[10px] mt-1 {{ $state==='done' ? 'text-[#166534]' : 'text-[#1E40AF]' }}">{{ $meta }}</p>
                            @endif
                        </div>

                        @if($state==='waiting')
                        <div class="flex gap-2 flex-shrink-0">
                            <button class="rc-btn-primary text-xs py-1.5 px-3">✓ Setujui</button>
                            <button class="rc-btn-outline text-xs py-1.5 px-3">⏸ Tunda</button>
                        </div>
                        @elseif($state==='locked' && $num==='4')
                        <button disabled class="bg-[#E5E7EB] text-[#9CA3AF] text-xs py-1.5 px-3 rounded-lg cursor-not-allowed">⇧ Deploy produksi</button>
                        @endif
                    </div>
                </div>
                @endforeach

                {{-- Rollback --}}
                <div class="rounded-xl px-5 py-4 border border-[#E5E7EB] bg-white">
                    <p class="text-sm font-bold text-[#9CA3AF]">☐ 7. Rollback (bila gagal)</p>
                    <p class="text-xs text-[#9CA3AF] mt-1">Aktifkan hanya jika deploy produksi bermasalah</p>
                    <div class="mt-3" x-show="!rollbackConfirm">
                        <button @click="rollbackConfirm = true"
                                class="bg-[#FEE2E2] border border-[#FCA5A5] text-[#991B1B] text-xs font-bold py-1.5 px-4 rounded-lg hover:bg-red-100 transition-colors">
                            ↩ Rollback ke v2.3
                        </button>
                    </div>
                    <div x-show="rollbackConfirm" class="mt-3 bg-[#FEF2F2] rounded-lg p-3 text-sm text-[#991B1B]">
                        ⚠ Konfirmasi rollback ke v2.3? Tindakan ini tidak bisa dibatalkan.
                        <div class="flex gap-2 mt-2">
                            <button class="rc-btn-danger text-xs py-1.5 px-3">Ya, rollback sekarang</button>
                            <button @click="rollbackConfirm = false" class="rc-btn-outline text-xs py-1.5 px-3">Batal</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deploy log --}}
            <hr class="border-[#E5E7EB] mt-5 mb-4">
            <h3 class="text-sm font-bold text-[#0F766E] mb-3">Log deploy</h3>
            <div class="space-y-2 relative pl-6">
                <div class="absolute left-2 top-1 bottom-1 w-px bg-[#E5E7EB]"></div>
                @foreach ([
                    ['22 Des 09.00','Deploy staging v2.4 · Git: a3c89f2','teal'],
                    ['22 Des 08.30','Test suite passed (12/12)','teal'],
                    ['28 Nov 14.15','Rollback v2.2 → v2.1 (storage link error)','gray'],
                    ['18 Nov 10.00','Deploy produksi v2.3 sukses','teal'],
                ] as [$time,$desc,$color])
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 {{ $color==='teal' ? 'bg-[#0F766E]' : 'bg-[#9CA3AF]' }} -ml-5 relative z-10"></div>
                    <div>
                        <p class="text-xs font-semibold text-[#374151]">{{ $desc }}</p>
                        <p class="text-[10px] text-[#9CA3AF]">{{ $time }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <p class="text-[10px] text-[#9CA3AF] mt-3">Riwayat deploy terekam otomatis dari pipeline — tidak ada input log terpisah</p>
        </div>
    </div>
</x-layouts.app>
