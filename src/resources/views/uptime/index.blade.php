<x-layouts.app title="Operasional Web" subtitle="Uptime, SSL, kerentanan, backup — semua dari satu layar">

    {{-- Tab switcher --}}
    <div x-data="{ tab: 'uptime' }" class="flex flex-col gap-5">

        <div class="flex gap-2">
            @foreach ([['uptime','Uptime dan SSL'],['security','Antrean Keamanan'],['backup','Backup dan Restore']] as [$key,$label])
            <button @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}' ? 'bg-[#0F766E] text-white' : 'bg-[#F3F4F6] text-[#374151] hover:border-[#0F766E]'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold border border-transparent transition-colors">
                {{ $label }}
            </button>
            @endforeach
        </div>

        {{-- ── Tab: Uptime dan SSL ─────────────────── --}}
        <div x-show="tab === 'uptime'" x-cloak>
            {{-- Uptime section header --}}
            <h3 class="text-sm font-bold text-[#0F766E] mb-3 hidden">Uptime dan SSL aktif</h3>

            <div class="bg-[#ECFDF5] border border-[#D1FAE5] rounded-lg px-5 py-2.5 flex items-center justify-between mb-5">
                <span class="text-sm font-bold text-[#166534]">3 sistem aktif dipantau · 2 alert aktif · Rata-rata uptime: 99.4%</span>
                <button class="rc-btn-primary text-xs py-1.5">+ Tambah sistem</button>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-5">
                @foreach ([
                    ['rc3id.unpad.ac.id','warning','99.1%','Lambat 2.1s','2 insiden'],
                    ['career.rc3id.ac.id','ok','99.8%','OK','0 insiden'],
                    ['sigaptb.id','ok','99.6%','OK','1 insiden'],
                ] as [$host,$status,$uptime,$badge,$incidents])
                <div class="rc-card p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span @class([
                            'w-3 h-3 rounded-full flex-shrink-0',
                            'bg-[#F59E0B]' => $status==='warning',
                            'bg-[#16A34A]' => $status==='ok',
                        ])></span>
                        <span class="text-sm font-bold text-[#1F2937]">{{ $host }}</span>
                        @if($status==='warning')
                        <span class="rc-badge-warning ml-auto text-[9px]">LAMBAT</span>
                        @else
                        <span class="rc-badge-success ml-auto text-[9px]">OK</span>
                        @endif
                    </div>
                    <p class="text-xs text-[#6B7280] mb-1">Uptime 30 hari</p>
                    <p class="text-3xl font-extrabold {{ $status==='warning' ? 'text-[#92400E]' : 'text-[#0F766E]' }} mb-1">{{ $uptime }}</p>
                    <p class="text-xs text-[#9CA3AF]">Target ≥99% · {{ $incidents }}</p>
                    <div class="mt-3 h-1.5 bg-[#E5E7EB] rounded-full overflow-hidden">
                        <div class="{{ $status==='warning' ? 'bg-[#F59E0B]' : 'bg-[#0F766E]' }} h-full rounded-full"
                             style="width: {{ $status==='warning' ? '70' : '90' }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- SSL --}}
            <h3 class="text-sm font-bold text-[#0F766E] mb-3">Status SSL & Domain</h3>
            <div class="space-y-2 mb-5">
                <div class="flex items-center justify-between bg-[#FEF2F2] border border-[#FCA5A5] rounded-lg px-5 py-3">
                    <div class="flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#DC2626]"></span>
                        <div>
                            <p class="text-sm font-bold text-[#991B1B]">career.rc3id.ac.id — SSL kedaluwarsa 12 hari lagi</p>
                            <p class="text-xs text-[#B91C1C]">Perpanjang sebelum 3 Januari 2027 · Provider: Hostinger</p>
                        </div>
                    </div>
                    <button class="rc-btn-danger text-xs py-1.5 flex-shrink-0">Perpanjang SSL</button>
                </div>
                @foreach ([
                    ['rc3id.unpad.ac.id','14 Maret 2027'],
                    ['sigaptb.id','2 Februari 2027'],
                ] as [$host,$exp])
                <div class="flex items-center gap-3 bg-[#ECFDF5] border border-[#D1FAE5] rounded-lg px-5 py-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A]"></span>
                    <p class="text-sm text-[#166534] font-semibold">{{ $host }} — SSL aktif, kedaluwarsa {{ $exp }}</p>
                    <span class="ml-auto text-xs text-[#166534]">Auto-renew aktif ✓</span>
                </div>
                @endforeach
            </div>

            {{-- Incident history --}}
            <h3 class="text-sm font-bold text-[#0F766E] mb-3">Riwayat insiden & alert</h3>
            <div class="rc-card overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                        <tr class="text-xs font-bold text-[#374151]">
                            <th class="text-left px-4 py-3">Waktu</th>
                            <th class="text-left px-4 py-3">Sistem</th>
                            <th class="text-left px-4 py-3">Deskripsi</th>
                            <th class="text-left px-4 py-3">Durasi</th>
                            <th class="text-left px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach ([
                            ['22 Des 07.42','rc3id.ac.id','Respons lambat 2.1s','ongoing','open'],
                            ['18 Des 14.10','sigaptb.id','503 Service Unavailable','12 menit','closed'],
                            ['12 Des 03.21','rc3id.ac.id','SSL expired warning','4 jam','closed'],
                            ['28 Nov 14.15','career.rc3id.ac.id','Deploy v2.2 rollback','35 menit','closed'],
                        ] as [$time,$host,$desc,$dur,$status])
                        <tr class="hover:bg-[#F9FAFB]">
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $time }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $host }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $desc }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $dur }}</td>
                            <td class="px-4 py-3">
                                @if($status==='open')
                                <span class="rc-badge-warning text-[9px]">OPEN</span>
                                @else
                                <span class="rc-badge-success text-[9px]">CLOSED</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="text-[10px] text-[#9CA3AF] px-4 py-3">Alert masuk otomatis dari monitor uptime — tidak diketik manual</p>
            </div>
        </div>

        {{-- ── Tab: Security ────────────────────── --}}
        <div x-show="tab === 'security'" x-cloak>
            <div class="grid grid-cols-2 gap-4 mb-5">
                <div class="rc-card p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#FEE2E2] flex items-center justify-center text-2xl font-extrabold text-[#DC2626]">2</div>
                    <div>
                        <p class="text-sm font-bold text-[#991B1B]">Temuan kritis open</p>
                        <p class="text-xs text-[#B91C1C]">Harus tutup ≤7 hari</p>
                    </div>
                </div>
                <div class="rc-card p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#ECFDF5] flex items-center justify-center text-2xl font-extrabold text-[#166534]">5.2</div>
                    <div>
                        <p class="text-sm font-bold text-[#166534]">Rata-rata umur tutup</p>
                        <p class="text-xs text-[#166534]">Kritis/tinggi · target ≤7 hari ✓</p>
                    </div>
                </div>
            </div>

            <div class="rc-card overflow-hidden">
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
                        @foreach ([
                            ['XSS reflektif di form pelamar','ATS','critical','18 Des','4 hari','open'],
                            ['Dependensi lodash versi lama','Career RC3ID','high','20 Des','2 hari','open'],
                            ['CSRF token tidak divalidasi','sigaptb.id','medium','15 Des','7 hari','in_progress'],
                            ['Log error terlalu verbose','rc3id.ac.id','low','10 Des','12 hari','closed'],
                        ] as [$finding,$sys,$level,$found,$age,$status])
                        <tr @class(['hover:bg-[#F9FAFB]','bg-[#FEF2F2]'=>$level==='critical'&&$status!=='closed'])>
                            <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $finding }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $sys }}</td>
                            <td class="px-4 py-3">
                                @if($level==='critical') <span class="rc-badge-danger text-[9px]">KRITIS</span>
                                @elseif($level==='high') <span class="rc-badge-warning text-[9px]">TINGGI</span>
                                @elseif($level==='medium') <span class="rc-badge-info text-[9px]">SEDANG</span>
                                @else <span class="rc-badge-neutral text-[9px]">RENDAH</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $found }}</td>
                            <td class="px-4 py-3 text-xs font-bold {{ in_array($level,['critical','high'])&&$status!=='closed' ? 'text-[#DC2626]' : 'text-[#374151]' }}">{{ $age }}</td>
                            <td class="px-4 py-3">
                                @if($status==='open') <span class="rc-badge-danger text-[9px]">OPEN</span>
                                @elseif($status==='in_progress') <span class="rc-badge-warning text-[9px]">IN PROGRESS</span>
                                @else <span class="rc-badge-success text-[9px]">CLOSED</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($status!=='closed')
                                <button class="text-xs text-[#0F766E] font-semibold hover:underline">Mark fixed</button>
                                @else
                                <span class="text-xs text-[#9CA3AF]">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── Tab: Backup ──────────────────────── --}}
        <div x-show="tab === 'backup'" x-cloak>
            <div class="grid grid-cols-3 gap-4 mb-5">
                @foreach ([
                    ['Database Career RC3ID','Harian','22 Des 02.00','Lulus','Feb 2027','ok'],
                    ['Database SiGaP TB','Harian','22 Des 02.15','Lulus','Feb 2027','ok'],
                    ['File storage rc3id.ac.id','Mingguan','20 Des 03.00','Lulus','Feb 2027','ok'],
                ] as [$name,$freq,$last,$result,$nextTest,$status])
                <div class="rc-card p-5">
                    <p class="text-sm font-bold text-[#1F2937] mb-1">{{ $name }}</p>
                    <p class="text-xs text-[#6B7280] mb-3">Frekuensi: {{ $freq }}</p>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                        <span class="text-xs text-[#166534] font-semibold">Backup terakhir: {{ $last }}</span>
                    </div>
                    <p class="text-xs text-[#6B7280]">Uji restore terakhir: <span class="font-semibold text-[#166534]">{{ $result }}</span></p>
                    <p class="text-xs text-[#6B7280]">Uji berikutnya: <span class="font-semibold">{{ $nextTest }}</span></p>
                </div>
                @endforeach
            </div>

            <div class="rc-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-[#0F766E]">Riwayat uji pemulihan (restore test)</h3>
                    <button class="rc-btn-primary text-xs py-1.5">▶ Jalankan uji restore</button>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                        <tr class="text-xs font-bold text-[#374151]">
                            <th class="text-left px-4 py-2">Tanggal</th>
                            <th class="text-left px-4 py-2">Sistem</th>
                            <th class="text-left px-4 py-2">Hasil</th>
                            <th class="text-left px-4 py-2">Durasi restore</th>
                            <th class="text-left px-4 py-2">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach ([
                            ['12 Nov 2026','Database Career RC3ID','Lulus','4 menit 12 detik','Semua tabel verified'],
                            ['12 Nov 2026','Database SiGaP TB','Lulus','2 menit 48 detik','Semua tabel verified'],
                            ['15 Agu 2026','Database Career RC3ID','Lulus','4 menit 55 detik','—'],
                            ['15 Agu 2026','Database SiGaP TB','Lulus','3 menit 02 detik','—'],
                        ] as [$date,$sys,$result,$dur,$note])
                        <tr class="hover:bg-[#F9FAFB]">
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $date }}</td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $sys }}</td>
                            <td class="px-4 py-3"><span class="rc-badge-success text-[9px]">{{ $result }}</span></td>
                            <td class="px-4 py-3 text-xs text-[#374151]">{{ $dur }}</td>
                            <td class="px-4 py-3 text-xs text-[#9CA3AF]">{{ $note }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="text-[10px] text-[#9CA3AF] px-4 py-3">Uji restore triwulanan wajib · 1x per triwulan → data KPI backup otomatis terisi</p>
            </div>
        </div>

    </div>
</x-layouts.app>
