<x-layouts.app title="Reports — HR View" subtitle="Dihitung otomatis dari pekerjaan · tidak ada input tambahan">
    <div x-data="{ tab: 'kpi' }" class="flex flex-col gap-5">

        <div class="flex gap-2 flex-wrap">
            @foreach([['kpi','KPI Bulanan'],['abk','Data ABK'],['decision','Keputusan 12 Bulan'],['validation','Validasi Jabatan']] as [$key,$label])
            <button @click="tab='{{ $key }}'"
                    :class="tab==='{{ $key }}' ? 'bg-[#0F766E] text-white' : 'bg-white text-[#374151] border border-[#E5E7EB] hover:border-[#0F766E]'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold transition-colors">{{ $label }}</button>
            @endforeach
        </div>

        {{-- KPI Bulanan --}}
        <div x-show="tab==='kpi'" x-cloak>
            <div class="bg-[#FEF3C7] border border-[#F59E0B] rounded-lg px-5 py-2.5 mb-5 text-sm text-[#92400E] font-semibold">
                ⚠ Baseline Mode aktif — target KPI masih usulan, final ditetapkan setelah 3 bulan data
            </div>
            <div class="grid grid-cols-4 gap-4 mb-4">
                @foreach([
                    ['Tiket on-time',$onTimePct.'%','≥90%',$onTimePct>=90?'success':'warning'],
                    ['Rilis on-schedule',$onSchedPct.'%','≥85%',$onSchedPct>=85?'success':'warning'],
                    ['Rollback rate',$rollbackRate.'%','≤10%',$rollbackRate<=10?'success':'danger'],
                    ['Backup triwulan',$backupPass?'Lulus ✓':'Belum','1×/kwt',$backupPass?'success':'danger'],
                ] as [$label,$val,$target,$type])
                @php $colors=['success'=>['bg-[#ECFDF5]','text-[#166534]'],'warning'=>['bg-[#FEF3C7]','text-[#92400E]'],'danger'=>['bg-[#FEE2E2]','text-[#991B1B]']]; [$bg,$tc]=$colors[$type]; @endphp
                <div class="rc-card p-5 {{ $bg }} border-0">
                    <p class="text-xs text-[#6B7280] mb-1">{{ $label }}</p>
                    <p class="text-3xl font-extrabold {{ $tc }}">{{ $val }}</p>
                    <p class="text-xs text-[#9CA3AF] mt-1">Target {{ $target }}</p>
                </div>
                @endforeach
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="rc-card p-5">
                    <p class="text-xs text-[#6B7280] mb-1">Vuln. kritis open</p>
                    <p class="text-3xl font-extrabold {{ $criticalOpen>0?'text-[#DC2626]':'text-[#166534]' }}">{{ $criticalOpen }}</p>
                    <p class="text-xs text-[#9CA3AF] mt-1">Target: 0 open > 7 hari</p>
                </div>
                <div class="rc-card p-5">
                    <p class="text-xs text-[#6B7280] mb-1">Avg closure vuln.</p>
                    <p class="text-3xl font-extrabold {{ $avgVulnAge<=7?'text-[#166534]':'text-[#DC2626]' }}">{{ round($avgVulnAge,1) }} hr</p>
                    <p class="text-xs text-[#9CA3AF] mt-1">Target ≤7 hari</p>
                </div>
                <div class="rc-card p-5">
                    <p class="text-xs text-[#6B7280] mb-1">Total tiket selesai</p>
                    <p class="text-3xl font-extrabold text-[#0F766E]">{{ $doneTix }}</p>
                    <p class="text-xs text-[#9CA3AF] mt-1">{{ $onTimeTix }} on-time bulan ini</p>
                </div>
            </div>
        </div>

        {{-- ABK --}}
        <div x-show="tab==='abk'" x-cloak>
            <div class="rc-card p-6">
                <h2 class="text-sm font-bold text-[#0F766E] mb-4">Data ABK dari Log Kerja</h2>
                @if($abk->sum('minutes') === 0)
                <div class="text-center py-12 text-[#9CA3AF]">
                    <p class="text-3xl mb-2">📊</p>
                    <p class="text-sm font-semibold">Belum ada log kerja bulan ini</p>
                    <p class="text-xs mt-1">Log kerja terisi otomatis saat Anda mengerjakan tiket & rilis</p>
                </div>
                @else
                <div class="space-y-2">
                    @foreach($abk as $item)
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-[#374151] w-52 flex-shrink-0">{{ $item['category'] }}. {{ $item['label'] }}</span>
                        <div class="flex-1 bg-[#E5E7EB] rounded-full h-2">
                            <div class="bg-[#0F766E] h-2 rounded-full" style="width:{{ $item['pct'] }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-[#374151] w-10">{{ $item['pct'] }}%</span>
                        <span class="text-xs text-[#9CA3AF] w-20">{{ round($item['minutes']/60,1) }} jam</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Keputusan 12 Bulan --}}
        <div x-show="tab==='decision'" x-cloak>
            <div class="bg-[#FEF3C7] border border-[#F59E0B] rounded-lg px-5 py-3 mb-5 text-sm text-[#92400E]">
                Laporan keputusan lengkap tersedia di akhir Bulan 12 berdasarkan data ABK dan IDP aktual.
            </div>
            <div class="grid grid-cols-3 gap-4">
                @foreach([
                    ['1','Tetap Programmer Web + DevOps','Cocok bila beban server tetap kecil.','info'],
                    ['2','Web & Infrastructure Engineer','Perlu ABK, revisi jabatan, evaluasi grade.','warning'],
                    ['3','SysAdmin Terpisah','Bila beban server sangat besar.','neutral'],
                ] as [$num,$title,$desc,$type])
                @php $s=['info'=>'border-[#BFDBFE] bg-[#EFF6FF] text-[#1E40AF]','warning'=>'border-[#F59E0B] bg-[#FFFBEB] text-[#92400E]','neutral'=>'border-[#E5E7EB] bg-[#F9FAFB] text-[#374151]'][$type]; @endphp
                <div class="rounded-xl border-2 p-5 {{ $s }}">
                    <span class="text-xs font-bold mb-2 block">Opsi {{ $num }}</span>
                    <p class="text-sm font-extrabold mb-2">{{ $title }}</p>
                    <p class="text-xs">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Validasi Jabatan --}}
        <div x-show="tab==='validation'" x-cloak>
            <div class="rc-card p-5">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-sm font-bold text-[#1F2937]">Staf IT — Programmer Web (RC3ID)</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5">Checklist validasi & pengesahan analisis jabatan</p>
                    </div>
                    <span class="rc-badge-danger text-xs px-3 py-1">DRAF → target Mar 2027</span>
                </div>
                <div class="space-y-2 mb-6">
                    @foreach([
                        ['Wawancara pemegang jabatan & atasan','HR','14 Des 2026','done'],
                        ['Log kerja 2–4 minggu (data ABK)','Fitrah','31 Des 2026','done'],
                        ['Konfirmasi pengelola server RC3ID','Fitrah (Koord. IT)','27 Des 2026','in_progress'],
                        ['Tetapkan grade & status kepegawaian','HR','10 Jan 2027','in_progress'],
                        ['Selaraskan KPI dengan FR-HR-1.3','HR','31 Jan 2027','todo'],
                        ['Susun IDP bersama','HR + Fitrah','28 Feb 2027','todo'],
                        ['Pengesahan Manager SDM & Kepala RC3ID','Manager SDM','31 Mar 2027','todo'],
                    ] as [$item,$pic,$due,$status])
                    <div @class(['flex items-center justify-between rounded-lg px-4 py-3','bg-[#ECFDF5]'=>$status==='done','bg-[#FFFBEB]'=>$status==='in_progress','bg-[#F9FAFB] border border-[#E5E7EB]'=>$status==='todo'])>
                        <div class="flex items-center gap-3">
                            <span @class(['w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold flex-shrink-0','bg-[#166534] text-white'=>$status==='done','bg-[#F59E0B] text-white'=>$status==='in_progress','bg-[#E5E7EB] text-[#9CA3AF]'=>$status==='todo'])>
                                {{ $status==='done' ? '✓' : ($status==='in_progress' ? '◐' : '○') }}
                            </span>
                            <span class="text-xs font-semibold {{ $status==='todo' ? 'text-[#9CA3AF]' : 'text-[#374151]' }}">{{ $item }}</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs flex-shrink-0 ml-4">
                            <span class="text-[#6B7280]">{{ $pic }}</span>
                            <span class="text-[#6B7280]">{{ $due }}</span>
                            @if($status==='done') <span class="rc-badge-success text-[9px]">SELESAI</span>
                            @elseif($status==='in_progress') <span class="rc-badge-warning text-[9px]">BERJALAN</span>
                            @else <span class="rc-badge-neutral text-[9px]">BELUM</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="flex gap-3">
                    <button class="rc-btn-primary text-xs py-2">↓ Ekspor PDF</button>
                    <button class="rc-btn-outline text-xs py-2">Simpan ke Drive SDM</button>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
