<x-layouts.app
    title="My Day"
    subtitle="{{ now()->isoFormat('dddd, D MMMM YYYY') }} · mulai dari sini, semua di satu layar"
>
    <x-slot:headerAction>
        <a href="{{ route('tickets') }}?new=1" class="rc-btn-primary">+ New ticket</a>
    </x-slot>

    {{-- ── Baseline badge ─────────────────────────── --}}
    <div class="mb-5 flex items-center gap-2 bg-[#FEF3C7] border border-[#F59E0B] text-[#92400E] text-xs font-semibold px-4 py-2 rounded-lg w-fit">
        ⚠ Baseline Mode aktif · bulan ke-2 dari 3 · target KPI masih usulan
    </div>

    <div class="grid grid-cols-3 gap-5">

        {{-- ── Kolom kiri (2/3) ───────────────────── --}}
        <div class="col-span-2 flex flex-col gap-5">

            {{-- Active tickets --}}
            <div class="rc-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-[#0F766E]">Tiket aktif</h2>
                    <a href="{{ route('tickets') }}" class="text-xs text-[#0F766E] hover:underline">Lihat semua →</a>
                </div>

                <div class="space-y-2">
                    @forelse ($activeTickets ?? [] as $ticket)
                        <div class="flex items-center justify-between bg-[#F9FAFB] rounded-lg px-4 py-3 border border-[#E5E7EB]">
                            <div>
                                <p class="text-sm font-semibold text-[#1F2937]">#{{ $ticket->code }} · {{ $ticket->title }}</p>
                                <p class="text-xs text-[#6B7280] mt-0.5">{{ $ticket->system }} · {{ $ticket->requester }} · tenggat {{ $ticket->due_date?->format('d M') }}</p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <x-priority-badge :priority="$ticket->priority" />
                                <x-status-badge :status="$ticket->status" />
                            </div>
                        </div>
                    @empty
                        {{-- placeholder data --}}
                        @foreach ([
                            ['T-214','Gambar hero rusak di Career portal','Career RC3ID','SDM','23 Des','high','doing'],
                            ['T-211','Update plugin CMS SiGaP TB','SiGaP TB','Internal','25 Des','medium','waiting'],
                            ['T-208','Akses data laporan ATS untuk peneliti','ATS','Peneliti','27 Des','medium','todo'],
                        ] as [$code,$title,$system,$req,$due,$prio,$status])
                        <div class="flex items-center justify-between bg-[#F9FAFB] rounded-lg px-4 py-3 border border-[#E5E7EB]">
                            <div>
                                <p class="text-sm font-semibold text-[#1F2937]">#{{ $code }} · {{ $title }}</p>
                                <p class="text-xs text-[#6B7280] mt-0.5">{{ $system }} · {{ $req }} · tenggat {{ $due }}</p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($prio==='high') <span class="rc-badge-danger">HIGH</span>
                                @elseif($prio==='medium') <span class="rc-badge-warning">MEDIUM</span>
                                @else <span class="rc-badge-neutral">LOW</span> @endif

                                @if($status==='doing') <span class="rc-badge-info">DOING</span>
                                @elseif($status==='waiting') <span class="rc-badge-warning">WAIT APPR.</span>
                                @else <span class="rc-badge-neutral">TO DO</span> @endif
                            </div>
                        </div>
                        @endforeach
                    @endforelse
                </div>

                <p class="text-xs text-[#9CA3AF] mt-3">
                    Selesai tepat waktu bulan ini:
                    <span class="font-bold text-[#166534]">46 / 50 (92%)</span>
                    · dari papan ini, tanpa form terpisah
                </p>
            </div>

            {{-- Release in progress --}}
            <div class="rc-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-[#0F766E]">Rilis berjalan — v2.4 Career RC3ID</h2>
                    <span class="rc-badge-warning">IN PROGRESS</span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    @foreach ([
                        ['Uji fungsi lulus','done'],
                        ['Staging deploy lulus','done'],
                        ['Persetujuan atasan — menunggu','waiting'],
                        ['Deploy ke produksi','todo'],
                        ['Catatan rilis + tag Git','todo'],
                        ['Update dokumentasi sistem','todo'],
                    ] as [$step, $state])
                    <div @class([
                        'rounded-lg px-4 py-3 text-sm font-medium',
                        'bg-[#ECFDF5] text-[#166534]' => $state === 'done',
                        'bg-[#FFFBEB] text-[#92400E] border border-[#F59E0B]' => $state === 'waiting',
                        'bg-[#F9FAFB] text-[#9CA3AF] border border-[#E5E7EB]' => $state === 'todo',
                    ])>
                        @if($state==='done') ✓ @elseif($state==='waiting') ◐ @else ☐ @endif
                        {{ $step }}
                    </div>
                    @endforeach
                </div>

                <p class="text-xs text-[#9CA3AF] mt-3">Terkait: #T-214, #T-209 · checklist ini otomatis jadi data KPI rilis</p>
            </div>

            {{-- Scheduled today --}}
            <div class="rc-card px-5 py-4 flex items-center gap-4">
                <span class="text-sm font-bold text-[#0F766E] mr-2">Terjadwal hari ini</span>
                <span class="rc-badge-info px-3 py-1.5 rounded-lg text-xs">▣ Cek hasil backup mingguan</span>
                <span class="rc-badge-warning px-3 py-1.5 rounded-lg text-xs">◔ SSL career.rc3id.ac.id: 12 hari lagi</span>
            </div>

            {{-- IDP mini --}}
            <div class="rc-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold text-[#0F766E]">IDP saya — jalur server</h2>
                    <span class="text-xs text-[#6B7280]">Bulan 5/12 · Tahap 2/4</span>
                </div>
                <div class="w-full bg-[#E5E7EB] rounded-full h-2 mb-4">
                    <div class="bg-[#0F766E] h-2 rounded-full" style="width: 42%"></div>
                </div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach ([
                        ['1 · Fondasi','done','Staging verified'],
                        ['2 · Operasional','active','Uji restore minggu ini'],
                        ['3 · Keamanan','locked','Bulan 7–9'],
                        ['4 · Lanjutan','locked','Bulan 10–12'],
                    ] as [$label,$state,$sub])
                    <div @class([
                        'rounded-lg p-3 text-xs font-semibold',
                        'bg-[#ECFDF5] border border-[#16A34A] text-[#166534]' => $state==='done',
                        'bg-[#FFFBEB] border border-[#F59E0B] text-[#92400E]' => $state==='active',
                        'bg-[#F3F4F6] border border-[#E5E7EB] text-[#9CA3AF]' => $state==='locked',
                    ])>
                        {{ $label }}
                        <p class="font-normal mt-1">{{ $sub }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Kolom kanan (1/3) ──────────────────── --}}
        <div class="flex flex-col gap-5">

            {{-- Live alerts --}}
            <div class="rc-card p-5">
                <h2 class="text-sm font-bold text-[#0F766E] mb-3">Alert langsung</h2>
                <div class="space-y-2">
                    <div class="bg-[#FEF2F2] rounded-lg px-4 py-3">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-2 h-2 rounded-full bg-[#DC2626] inline-block"></span>
                            <span class="text-sm font-bold text-[#991B1B]">rc3id.ac.id — respons lambat</span>
                        </div>
                        <p class="text-xs text-[#B91C1C]">2.1s · 07.42 · tangani dari sini</p>
                    </div>
                    <div class="bg-[#FFFBEB] rounded-lg px-4 py-3">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-2 h-2 rounded-full bg-[#F59E0B] inline-block"></span>
                            <span class="text-sm font-bold text-[#92400E]">SSL career — perpanjang 12 hari</span>
                        </div>
                        <p class="text-xs text-[#B45309]">career.rc3id.ac.id · kedaluwarsa 3 Jan 2027</p>
                    </div>
                </div>
            </div>

            {{-- Security queue --}}
            <div class="rc-card p-5">
                <h2 class="text-sm font-bold text-[#0F766E] mb-3">Antrean keamanan</h2>
                <div class="space-y-2">
                    <div class="bg-[#FEF2F2] rounded-lg px-4 py-3">
                        <p class="text-sm font-bold text-[#991B1B]">XSS reflektif di form ATS · KRITIS</p>
                        <p class="text-xs text-[#B91C1C] mt-1">Umur <span class="font-bold">4 hari</span> (target tutup ≤7) · patch tersedia</p>
                    </div>
                    <div class="bg-[#F9FAFB] rounded-lg px-4 py-3 border border-[#E5E7EB]">
                        <p class="text-sm font-semibold text-[#374151]">Dependensi usang CMS · TINGGI</p>
                        <p class="text-xs text-[#6B7280] mt-1">Umur 2 hari</p>
                    </div>
                </div>
            </div>

            {{-- Auto work log draft --}}
            <div class="rc-card p-5" id="worklog" x-data="{ confirmed: false }">
                <h2 class="text-sm font-bold text-[#0F766E]">Draf log kerja otomatis</h2>
                <p class="text-xs text-[#6B7280] mb-3">Terekam dari tiket/rilis/alert — koreksi ≤ 2 menit</p>

                <div class="space-y-2">
                    @foreach ([
                        ['#T-214 perbaikan gambar hero','1 · Fitur/Kerjakan','2.0 j'],
                        ['Tangani alert respons lambat','9 · Server web','0.5 j'],
                        ['Checklist rilis v2.4 (staging)','6 · Uji/rilis','1.5 j'],
                        ['Patch kerentanan XSS','3 · Keamanan','ongoing'],
                    ] as [$act,$cat,$dur])
                    <div class="bg-[#F9FAFB] rounded-lg px-3 py-2.5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#1F2937]">{{ $act }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $cat }}</p>
                        </div>
                        <span class="text-xs font-bold text-[#374151] flex-shrink-0 ml-2">{{ $dur }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 flex gap-2">
                    <button
                        @click="confirmed = true"
                        :class="confirmed ? 'bg-[#166534] cursor-default' : 'rc-btn-primary'"
                        class="flex-1 py-2.5 rounded-lg text-sm font-bold text-white transition-all"
                    >
                        <span x-show="!confirmed">Konfirmasi hari</span>
                        <span x-show="confirmed">✓ Tersimpan</span>
                    </button>
                </div>
                <p class="text-xs text-[#9CA3AF] mt-2 text-center">HR melihat data ini otomatis</p>
            </div>
        </div>
    </div>
</x-layouts.app>
