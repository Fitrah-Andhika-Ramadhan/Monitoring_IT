<x-layouts.app title="Reports — HR View" subtitle="Dihitung otomatis dari pekerjaan staf · tidak ada input tambahan dari staf IT">

    {{-- Tab switcher --}}
    <div x-data="{ tab: 'kpi' }" class="flex flex-col gap-5">

        <div class="flex gap-2">
            @foreach([['kpi','KPI Bulanan'],['fhrhr','FR-HR-1.3 Ekspor'],['decision','Keputusan 12 Bulan'],['validation','Validasi Jabatan']] as [$key,$label])
            <button @click="tab='{{ $key }}'"
                    :class="tab==='{{ $key }}' ? 'bg-[#0F766E] text-white' : 'bg-white text-[#374151] border border-[#E5E7EB] hover:border-[#0F766E]'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold transition-colors">
                {{ $label }}
            </button>
            @endforeach
        </div>

        {{-- ── Tab: KPI Bulanan ─────────────────── --}}
        <div x-show="tab==='kpi'" x-cloak>

            {{-- Baseline badge --}}
            <div class="bg-[#FEF3C7] border border-[#F59E0B] rounded-lg px-5 py-2.5 flex items-center gap-2 mb-5 text-sm">
                <span class="text-[#92400E] font-bold">⚠ Baseline Mode: Bulan 2 dari 3</span>
                <span class="text-[#92400E]">— Target KPI masih "Usulan", final ditetapkan akhir Bulan 3 berdasarkan data nyata</span>
            </div>

            {{-- KPI tile row 1 --}}
            <div class="grid grid-cols-4 gap-4 mb-4">
                @foreach([
                    ['Uptime aplikasi web','99.4%','≥99%','0.3','success'],
                    ['Tiket selesai tepat waktu','92%','≥90%','2.0','success'],
                    ['Rilis tepat jadwal','83%','≥85%','-2.0','warning'],
                    ['Umur kerentanan kritis','5 hari','≤7 hari','2','success'],
                ] as [$label,$val,$target,$delta,$type])
                @php
                $colors = [
                    'success' => ['dot'=>'bg-[#16A34A]','val'=>'text-[#0F172A]','bg'=>''],
                    'warning' => ['dot'=>'bg-[#F59E0B]','val'=>'text-[#B45309]','bg'=>'border-[#F59E0B]'],
                ];
                $c = $colors[$type];
                @endphp
                <div class="rc-card p-5 border {{ $c['bg'] }}">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $c['dot'] }}"></span>
                        <span class="text-xs text-[#6B7280]">{{ $label }}</span>
                    </div>
                    <p class="text-3xl font-extrabold {{ $c['val'] }} mb-1">{{ $val }}</p>
                    <p class="text-xs text-[#9CA3AF]">Target {{ $target }}</p>
                    @if($type==='warning')
                        <p class="text-xs text-[#92400E] font-semibold mt-2">▼ {{ $delta }} dari target</p>
                    @else
                        <p class="text-xs text-[#166534] mt-2">▲ +{{ $delta }}</p>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- KPI tile row 2 --}}
            <div class="grid grid-cols-3 gap-4 mb-5">
                @foreach([
                    ['Rollback / hotfix rate','8%','≤10%','success'],
                    ['Backup restore test','Lulus ✓','1× per triwulan','success'],
                    ['Dokumentasi sistem utama','80%','100%','action'],
                ] as [$label,$val,$target,$type])
                <div @class([
                    'rc-card p-5',
                    'border-[#DC2626]' => $type==='action',
                ])>
                    <p class="text-xs text-[#6B7280] mb-1">{{ $label }}</p>
                    <p class="text-2xl font-extrabold {{ $type==='action' ? 'text-[#991B1B]' : 'text-[#0F766E]' }} mb-1">{{ $val }}</p>
                    <p class="text-xs text-[#9CA3AF]">Target {{ $target }}</p>
                    @if($type==='action')
                    <div class="mt-3">
                        <span class="rc-badge-danger text-[9px]">ACTION NEEDED</span>
                        <p class="text-xs text-[#991B1B] mt-1">Update README SiGaP TB → 100%</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Full KPI table --}}
            <div class="rc-card overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
                    <h2 class="text-sm font-bold text-[#0F766E]">Tabel KPI Lengkap — Desember 2026</h2>
                    <p class="text-xs text-[#9CA3AF]">Semua nilai dihitung otomatis dari papan tiket, pipeline rilis, dan monitor uptime</p>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                        <tr class="text-xs font-bold text-[#374151]">
                            <th class="text-left px-4 py-3">KPI</th>
                            <th class="text-left px-4 py-3">Ukuran</th>
                            <th class="text-left px-4 py-3">Target *</th>
                            <th class="text-left px-4 py-3">Aktual</th>
                            <th class="text-left px-4 py-3">Tren</th>
                            <th class="text-left px-4 py-3">Status</th>
                            <th class="text-left px-4 py-3">Aksi owner</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach([
                            ['Uptime aplikasi web utama','Bulanan','≥99%','99.4%','▲','ok',null],
                            ['Tiket selesai tepat waktu','Per bulan','≥90%','92%','▲','ok',null],
                            ['Rilis tepat jadwal','Per rilis','≥85%','83%','▼','watch','Kunci config staging'],
                            ['Vuln. kritis tutup ≤7 hari','Per temuan','≤7 hari','5 hari','▲','ok',null],
                            ['Rollback / hotfix rate','Per rilis','≤10%','8%','▲','ok',null],
                            ['Backup restore test','Per triwulan','1× / kwt','Lulus','▲','ok',null],
                            ['Dokumentasi sistem utama','Per sistem','100%','80%','▼','action','Update README SiGaP TB'],
                        ] as [$kpi,$measure,$target,$actual,$trend,$status,$action])
                        <tr class="hover:bg-[#F9FAFB]">
                            <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $kpi }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $measure }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $target }}</td>
                            <td class="px-4 py-3 text-xs font-bold {{ $status==='action' ? 'text-[#991B1B]' : ($status==='watch' ? 'text-[#B45309]' : 'text-[#166534]') }}">{{ $actual }}</td>
                            <td class="px-4 py-3 text-xs {{ str_contains($trend,'▲') ? 'text-[#166534]' : 'text-[#DC2626]' }}">{{ $trend }}</td>
                            <td class="px-4 py-3">
                                @if($status==='ok') <span class="rc-badge-success text-[9px]">OK</span>
                                @elseif($status==='watch') <span class="rc-badge-warning text-[9px]">WATCH</span>
                                @else <span class="rc-badge-danger text-[9px]">ACTION</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs {{ $action ? 'text-[#0F766E] font-semibold' : 'text-[#9CA3AF]' }}">{{ $action ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="text-[10px] text-[#9CA3AF] px-4 py-3">* Target bertanda "Usulan" sampai akhir Bulan 3</p>
            </div>
        </div>

        {{-- ── Tab: FR-HR-1.3 ─────────────────── --}}
        <div x-show="tab==='fhrhr'" x-cloak>
            <div class="rc-card p-6 max-w-2xl">
                <h2 class="text-base font-extrabold text-[#1F2937] mb-1">Ekspor Form FR-HR-1.3</h2>
                <p class="text-xs text-[#6B7280] mb-5">Triwulanan · data diambil otomatis dari sistem · tidak perlu input ulang dari staf</p>
                <div class="space-y-3 mb-6">
                    @foreach([
                        ['Staf','Fitrah Andhika Ramadhan'],
                        ['Jabatan','Staf IT – Programmer Web'],
                        ['Unit','Unit IT / Sekretariat RC3ID UNPAD'],
                        ['Periode evaluasi','Oktober – Desember 2026'],
                        ['Atasan langsung','Koordinator Unit IT (konfirmasi diperlukan)'],
                    ] as [$label,$value])
                    <div class="flex gap-4">
                        <span class="text-xs text-[#6B7280] w-36 flex-shrink-0">{{ $label }}</span>
                        <span class="text-xs font-semibold text-[#1F2937]">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="bg-[#F9FAFB] rounded-xl p-4 mb-5">
                    <p class="text-xs font-bold text-[#374151] mb-3">Realisasi KPI (otomatis dari sistem)</p>
                    <div class="space-y-2">
                        @foreach([
                            ['Uptime','99.4%','≥99%','ok'],
                            ['Tiket on-time','92%','≥90%','ok'],
                            ['Rilis tepat jadwal','83%','≥85%','watch'],
                            ['Vuln. kritis','5 hari avg','≤7 hari','ok'],
                            ['Rollback rate','8%','≤10%','ok'],
                            ['Backup test','Lulus','1×/kwt','ok'],
                            ['Dokumentasi','80%','100%','action'],
                        ] as [$k,$v,$t,$s])
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#374151]">{{ $k }}</span>
                            <div class="flex items-center gap-3">
                                <span class="text-[#9CA3AF]">target: {{ $t }}</span>
                                <span class="font-bold {{ $s==='ok' ? 'text-[#166534]' : ($s==='watch' ? 'text-[#B45309]' : 'text-[#991B1B]') }}">{{ $v }}</span>
                                @if($s==='ok') <span class="rc-badge-success text-[9px]">OK</span>
                                @elseif($s==='watch') <span class="rc-badge-warning text-[9px]">WATCH</span>
                                @else <span class="rc-badge-danger text-[9px]">ACTION</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="flex gap-3">
                    <button class="rc-btn-primary">↓ Ekspor PDF FR-HR-1.3</button>
                    <button class="rc-btn-outline">Simpan ke Drive SDM</button>
                </div>
            </div>
        </div>

        {{-- ── Tab: Keputusan 12 Bulan ─────────── --}}
        <div x-show="tab==='decision'" x-cloak>
            <div class="bg-[#FEF3C7] border border-[#F59E0B] rounded-lg px-5 py-3 mb-5 text-sm text-[#92400E]">
                <strong>Bulan 5 dari 12</strong> — Laporan keputusan tersedia penuh di akhir Bulan 12 berdasarkan data ABK dan IDP aktual.
            </div>
            <div class="grid grid-cols-3 gap-4 mb-6">
                @foreach([
                    ['1','Tetap Programmer Web + DevOps','Cocok bila beban server tetap kecil. Tugas server tetap tambahan. Tidak perlu perubahan jabatan.','info'],
                    ['2','Web & Infrastructure Engineer','Perlu ABK, revisi analisis jabatan, evaluasi grade, adendum kontrak. Bila beban server terbukti besar.','warning'],
                    ['3','SysAdmin Terpisah + Rekrut','Bila beban server sangat besar. Programmer Web tetap perlu ada atau direkrut pengganti.','neutral'],
                ] as [$num,$title,$desc,$type])
                @php
                $styles = [
                    'info'    => 'border-[#BFDBFE] bg-[#EFF6FF]',
                    'warning' => 'border-[#F59E0B] bg-[#FFFBEB]',
                    'neutral' => 'border-[#E5E7EB] bg-[#F9FAFB]',
                ];
                $titleColor = ['info'=>'text-[#1E40AF]','warning'=>'text-[#92400E]','neutral'=>'text-[#374151]'];
                @endphp
                <div class="rounded-xl border-2 p-5 {{ $styles[$type] }}">
                    <span class="text-xs font-bold {{ $titleColor[$type] }} mb-2 block">Opsi {{ $num }}</span>
                    <p class="text-sm font-extrabold {{ $titleColor[$type] }} mb-3">{{ $title }}</p>
                    <p class="text-xs text-[#374151]">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
            <div class="rc-card p-5">
                <h3 class="text-sm font-bold text-[#0F766E] mb-4">Data ABK dari Log Kerja (sementara — 2 bulan)</h3>
                <div class="space-y-2">
                    @foreach([
                        ['1 · Pengembangan fitur',30,'30%'],
                        ['2 · Pemeliharaan & bug fix',20,'20%'],
                        ['3 · Keamanan aplikasi',10,'10%'],
                        ['4 · Integrasi & API',10,'10%'],
                        ['5 · Database',8,'8%'],
                        ['6 · Testing & rilis',7,'7%'],
                        ['7 · Dokumentasi',5,'5%'],
                        ['8 · Dukungan pengguna',5,'5%'],
                        ['9 · Hosting/server',5,'5%'],
                    ] as [$cat,$pct,$label])
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-[#374151] w-52 flex-shrink-0">{{ $cat }}</span>
                        <div class="flex-1 bg-[#E5E7EB] rounded-full h-2">
                            <div class="bg-[#0F766E] h-2 rounded-full" style="width:{{ $pct }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-[#374151] w-8">{{ $label }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4 flex gap-3">
                    <button class="rc-btn-primary text-xs py-2">Buka rapat keputusan</button>
                    <button class="rc-btn-outline text-xs py-2">↓ Unduh laporan 12 bulan (PDF)</button>
                </div>
            </div>
        </div>

        {{-- ── Tab: Validasi Jabatan ───────────── --}}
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
                        ['Wawancara pemegang jabatan & atasan (30–45 menit)','HR','14 Des 2026','done'],
                        ['Log kerja 2–4 minggu sebagai data ABK','Staf IT','31 Des 2026','done'],
                        ['Konfirmasi pengelola server RC3ID (internal/DSTI/cloud)','Koord. IT','27 Des 2026','in_progress'],
                        ['Tetapkan atasan langsung, grade, dan status kepegawaian','HR','10 Jan 2027','in_progress'],
                        ['Selaraskan KPI dengan form evaluasi FR-HR-1.3','HR','31 Jan 2027','todo'],
                        ['Susun IDP bersama pemegang jabatan & atasan','HR + Staf + Atasan','28 Feb 2027','todo'],
                        ['Pengesahan Manager SDM & Kepala RC3ID · arsip Drive SDM','Manager SDM','31 Mar 2027','todo'],
                    ] as [$item,$pic,$due,$status])
                    <div @class([
                        'flex items-center justify-between rounded-lg px-4 py-3',
                        'bg-[#ECFDF5]' => $status==='done',
                        'bg-[#FFFBEB]' => $status==='in_progress',
                        'bg-[#F9FAFB] border border-[#E5E7EB]' => $status==='todo',
                    ])>
                        <div class="flex items-center gap-3">
                            <span @class([
                                'w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold flex-shrink-0',
                                'bg-[#166534] text-white' => $status==='done',
                                'bg-[#F59E0B] text-white' => $status==='in_progress',
                                'bg-[#E5E7EB] text-[#9CA3AF]' => $status==='todo',
                            ])>{{ $status==='done' ? '✓' : ($status==='in_progress' ? '◐' : '○') }}</span>
                            <span class="text-xs font-semibold {{ $status==='done' ? 'text-[#166534]' : ($status==='in_progress' ? 'text-[#92400E]' : 'text-[#9CA3AF]') }}">{{ $item }}</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs flex-shrink-0 ml-4">
                            <span class="{{ $status==='todo' ? 'text-[#9CA3AF]' : 'text-[#374151]' }}">{{ $pic }}</span>
                            <span class="{{ $status==='todo' ? 'text-[#9CA3AF]' : 'text-[#374151]' }}">{{ $due }}</span>
                            @if($status==='done') <span class="rc-badge-success text-[9px]">SELESAI</span>
                            @elseif($status==='in_progress') <span class="rc-badge-warning text-[9px]">BERJALAN</span>
                            @else <span class="rc-badge-neutral text-[9px]">BELUM</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Signature block --}}
                <div class="border border-[#E5E7EB] rounded-xl overflow-hidden">
                    <div class="bg-[#F9FAFB] px-4 py-2 border-b border-[#E5E7EB]">
                        <p class="text-xs font-bold text-[#374151]">Blok Pengesahan</p>
                    </div>
                    <div class="grid grid-cols-3 divide-x divide-[#E5E7EB]">
                        @foreach([
                            ['Disusun oleh','HR RC3ID UNPAD',''],
                            ['Diperiksa oleh','Manager SDM',''],
                            ['Disahkan oleh','Kepala RC3ID UNPAD',''],
                        ] as [$role,$name,$date])
                        <div class="p-4">
                            <p class="text-xs text-[#6B7280] mb-1">{{ $role }}</p>
                            <p class="text-xs font-semibold text-[#374151]">{{ $name }}</p>
                            <p class="text-xs text-[#9CA3AF] mt-3">Tanggal: ___________</p>
                            <div class="mt-6 border-t border-dashed border-[#D1D5DB] pt-2">
                                <p class="text-[9px] text-[#9CA3AF]">Tanda tangan</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3 mt-4">
                    <button class="rc-btn-primary text-xs py-2">Simpan ke Drive SDM</button>
                    <button class="rc-btn-outline text-xs py-2">↓ Ekspor PDF</button>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
