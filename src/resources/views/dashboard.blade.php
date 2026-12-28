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
                    @forelse ($activeTickets as $ticket)
                        <div class="flex items-center justify-between bg-[#F9FAFB] rounded-lg px-4 py-3 border border-[#E5E7EB]">
                            <div>
                                <p class="text-sm font-semibold text-[#1F2937]">#{{ $ticket->code }} · {{ $ticket->title }}</p>
                                <p class="text-xs text-[#6B7280] mt-0.5">{{ $ticket->system }} · {{ $ticket->requester }} · tenggat {{ $ticket->due_date?->format('d M') ?? '—' }}</p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <x-priority-badge :priority="$ticket->priority" />
                                <x-status-badge :status="$ticket->status" />
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-[#9CA3AF]">
                            <p class="text-3xl mb-2">✓</p>
                            <p class="text-sm font-semibold">Tidak ada tiket aktif</p>
                            <p class="text-xs mt-1">Buat tiket baru atau tunggu laporan masuk</p>
                            <a href="{{ route('tickets') }}?new=1" class="inline-block mt-3 rc-btn-primary text-xs py-1.5 px-4">+ New ticket</a>
                        </div>
                    @endforelse
                </div>

                <p class="text-xs text-[#9CA3AF] mt-3">
                    Selesai tepat waktu bulan ini:
                    <span class="font-bold text-[#166534]">{{ $onTimeTix }} / {{ $doneTix }} ({{ $onTimePct }}%)</span>
                    · dari papan ini, tanpa form terpisah
                </p>
            </div>

            {{-- Release in progress --}}
            <div class="rc-card p-5">
                @if($activeRelease)
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-[#0F766E]">Rilis berjalan — {{ $activeRelease->version }} {{ $activeRelease->system }}</h2>
                    <span class="rc-badge-warning">IN PROGRESS · {{ $activeRelease->progress }}%</span>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ([
                        ['Uji fungsi', $activeRelease->step_unit_test ? 'done' : 'todo'],
                        ['Staging deploy', $activeRelease->step_staging ? 'done' : 'todo'],
                        ['Deploy ke produksi', $activeRelease->step_deployed ? 'done' : 'todo'],
                        ['Catatan rilis + tag Git', $activeRelease->step_release_notes ? 'done' : 'todo'],
                        ['Update dokumentasi', $activeRelease->step_docs_updated ? 'done' : 'todo'],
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

                <p class="text-xs text-[#9CA3AF] mt-3">Checklist ini otomatis jadi data KPI rilis</p>
                @else
                <div class="text-center py-8 text-[#9CA3AF]">
                    <p class="text-3xl mb-2">🚀</p>
                    <p class="text-sm font-semibold">Tidak ada rilis aktif</p>
                    <a href="{{ route('releases') }}" class="inline-block mt-3 rc-btn-primary text-xs py-1.5 px-4">+ Buat rilis baru</a>
                </div>
                @endif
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
                    @foreach ($idpStages as $stage)
                    @php
                        $label = $stage->stage_number . ' · ' . $stage->label;
                        $state = $stage->status;
                        $sub   = $stage->period;
                    @endphp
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
                    @forelse($uptimeAlerts as $alert)
                    <div class="bg-[#FEF2F2] rounded-lg px-4 py-3">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-2 h-2 rounded-full bg-[#DC2626] inline-block"></span>
                            <span class="text-sm font-bold text-[#991B1B]">{{ $alert->system }}</span>
                        </div>
                        <p class="text-xs text-[#B91C1C]">{{ $alert->description }} · {{ $alert->occurred_at->diffForHumans() }}</p>
                    </div>
                    @empty
                    <div class="text-center py-4 text-[#9CA3AF]">
                        <span class="text-2xl">✅</span>
                        <p class="text-xs mt-1">Semua sistem normal</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Security queue --}}
            <div class="rc-card p-5">
                <h2 class="text-sm font-bold text-[#0F766E] mb-3">Antrean keamanan</h2>
                <div class="space-y-2">
                    @forelse($securityQueue as $vuln)
                    <div class="{{ $vuln->severity === 'critical' ? 'bg-[#FEF2F2]' : 'bg-[#F9FAFB] border border-[#E5E7EB]' }} rounded-lg px-4 py-3">
                        <p class="text-sm font-bold {{ $vuln->severity === 'critical' ? 'text-[#991B1B]' : 'text-[#374151]' }}">
                            {{ Str::limit($vuln->title, 50) }} · {{ strtoupper($vuln->severity) }}
                        </p>
                        <p class="text-xs {{ $vuln->is_overdue ? 'text-[#DC2626] font-bold' : 'text-[#6B7280]' }} mt-1">
                            Umur {{ $vuln->age_days }} hari {{ $vuln->is_overdue ? '⚠ lewat target!' : '(target ≤7 hari)' }}
                        </p>
                    </div>
                    @empty
                    <div class="text-center py-4 text-[#9CA3AF]">
                        <span class="text-2xl">🔒</span>
                        <p class="text-xs mt-1">Tidak ada kerentanan open</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Auto work log draft --}}
            <div class="rc-card p-5" id="worklog" x-data="{ confirmed: false }">
                <h2 class="text-sm font-bold text-[#0F766E]">Draf log kerja otomatis</h2>
                <p class="text-xs text-[#6B7280] mb-3">Terekam dari tiket/rilis/alert — koreksi ≤ 2 menit</p>

                <div class="space-y-2">
                    @forelse($workLogDraft as $log)
                    <div class="bg-[#F9FAFB] rounded-lg px-3 py-2.5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#1F2937]">{{ $log->activity }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $log->task_category }} · {{ $log->category_label }}</p>
                        </div>
                        <span class="text-xs font-bold text-[#374151] flex-shrink-0 ml-2">{{ $log->duration_hours }} j</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-[#9CA3AF]">
                        <p class="text-xs">Belum ada log kerja hari ini</p>
                        <p class="text-[10px] mt-1">Log terisi otomatis saat Anda mengerjakan tiket & rilis</p>
                    </div>
                    @endforelse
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
