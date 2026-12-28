<x-layouts.app title="IDP Progress" subtitle="Jalur pengembangan infrastruktur server 12 bulan · dikelola sendiri, atasan verifikasi bukti">

    {{-- Header progress --}}
    <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl px-6 py-4 flex items-center justify-between mb-6">
        <div>
            <p class="text-sm font-bold text-[#1E40AF]">Bulan 5 dari 12 · Tahap 2 dari 4 (Operasional) sedang berjalan</p>
            <p class="text-xs text-[#1D4ED8] mt-1">Pola belajar 70-20-10 · 70% praktik · 20% mentor · 10% pelatihan formal</p>
        </div>
        <div class="text-right">
            <p class="text-xs text-[#6B7280] mb-1">42% (5/12 bulan)</p>
            <div class="w-48 bg-[#DBEAFE] rounded-full h-2">
                <div class="bg-[#0F766E] h-2 rounded-full" style="width:42%"></div>
            </div>
        </div>
    </div>

    {{-- 4 Stage cards --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        @php
        $stages = [
            [
                'num'=>'1','label'=>'Fondasi','period'=>'Bulan 1–3','state'=>'done',
                'activities'=>['Linux dasar, web server, DNS','SSL & kursus online','Setup staging environment'],
                'evidence'=>[['Staging server berjalan + dokumentasi','done'],['Verifikasi atasan','done']],
                'gate'=>'Staging penuh','gate_state'=>'open',
            ],
            [
                'num'=>'2','label'=>'Operasional','period'=>'Bulan 4–6','state'=>'active',
                'activities'=>['Backup & pemulihan data','Monitoring uptime & log','Magang singkat DSTI UNPAD'],
                'evidence'=>[['Uji pemulihan backup lulus','submitted'],['Runbook insiden','missing']],
                'gate'=>'Deploy & monitor produksi web','gate_state'=>'locked',
            ],
            [
                'num'=>'3','label'=>'Keamanan','period'=>'Bulan 7–9','state'=>'locked',
                'activities'=>['Hardening server & firewall','Manajemen akses & Docker','Checklist keamanan produksi'],
                'evidence'=>[['Checklist hardening lulus tinjauan','missing'],['Review atasan','missing']],
                'gate'=>'Konfigurasi server web produksi','gate_state'=>'locked',
            ],
            [
                'num'=>'4','label'=>'Lanjutan','period'=>'Bulan 10–12','state'=>'locked',
                'activities'=>['Cloud & otomasi CI/CD','Sertifikasi (bila anggaran ada)','Proyek otomasi berjalan'],
                'evidence'=>[['Sertifikat atau proyek CI/CD','missing'],['Review final','missing']],
                'gate'=>'Evaluasi peran baru','gate_state'=>'locked',
            ],
        ];
        $stateStyle = [
            'done'   => 'bg-[#ECFDF5] border-[#16A34A] text-[#166534]',
            'active' => 'bg-[#FFFBEB] border-[#F59E0B] text-[#92400E]',
            'locked' => 'bg-[#F3F4F6] border-[#E5E7EB] text-[#9CA3AF]',
        ];
        $badgeStyle = [
            'done'      => 'bg-[#166534] text-white',
            'active'    => 'bg-[#F59E0B] text-white',
            'locked'    => 'bg-[#9CA3AF] text-white',
        ];
        $badgeLabel = ['done'=>'SELESAI ✓','active'=>'BERJALAN ◉','locked'=>'🔒 TERKUNCI'];
        @endphp

        @foreach($stages as $s)
        <div class="rounded-xl border-2 p-4 flex flex-col {{ $stateStyle[$s['state']] }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $badgeStyle[$s['state']] }}">
                    {{ $badgeLabel[$s['state']] }}
                </span>
            </div>
            <p class="text-base font-extrabold mb-0.5">Tahap {{ $s['num'] }}</p>
            <p class="text-sm font-bold mb-0.5">{{ $s['label'] }}</p>
            <p class="text-xs mb-3">{{ $s['period'] }}</p>
            <hr class="border-current opacity-20 mb-3">

            <p class="text-xs font-bold mb-1">Kegiatan:</p>
            @foreach($s['activities'] as $act)
            <p class="text-xs mb-0.5">· {{ $act }}</p>
            @endforeach
            <hr class="border-current opacity-20 my-3">

            <p class="text-xs font-bold mb-2">Gate akses:</p>
            @if($s['gate_state']==='open')
                <span class="text-xs bg-[#166534] text-white px-3 py-1.5 rounded-lg font-bold">▼ {{ $s['gate'] }} — TERBUKA</span>
            @else
                <span class="text-xs bg-white/40 px-3 py-1.5 rounded-lg font-semibold opacity-70">🔒 {{ $s['gate'] }}</span>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Evidence table --}}
    <div class="rc-card p-5 mb-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-[#0F766E]">Unggah Bukti Kompetensi — Tahap 2 (Aktif)</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Hanya pemegang jabatan yang mengunggah · atasan menandai "Diterima" · gate akses terbuka otomatis</p>
            </div>
            <button class="rc-btn-primary text-xs py-2">↑ Unggah bukti</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                    <tr class="text-xs font-bold text-[#374151]">
                        <th class="text-left px-4 py-3">Bukti</th>
                        <th class="text-left px-4 py-3">Tahap</th>
                        <th class="text-left px-4 py-3">Diunggah</th>
                        <th class="text-left px-4 py-3">File</th>
                        <th class="text-left px-4 py-3">Status</th>
                        <th class="text-left px-4 py-3">Aksi atasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    @foreach([
                        ['Staging server berjalan + dokumentasi arsitektur','1','10 Okt 2026','staging_docs.pdf','verified'],
                        ['Uji pemulihan backup — database aplikasi web','2','20 Des 2026','restore_test_des.pdf','submitted'],
                        ['Runbook insiden — panduan penanganan gangguan','2',null,null,'missing'],
                    ] as [$name,$stage,$date,$file,$status])
                    <tr @class([
                        'hover:bg-[#F9FAFB]',
                        'bg-[#ECFDF5]' => $status==='verified',
                        'bg-[#FFFBEB]' => $status==='submitted',
                    ])>
                        <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $name }}</td>
                        <td class="px-4 py-3 text-xs text-[#374151]">Tahap {{ $stage }}</td>
                        <td class="px-4 py-3 text-xs text-[#374151]">{{ $date ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs">
                            @if($file)
                                <a href="#" class="text-[#0F766E] underline">{{ $file }}</a>
                            @else
                                <span class="text-[#9CA3AF]">Belum diunggah</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($status==='verified') <span class="rc-badge-success text-[9px]">DITERIMA ✓</span>
                            @elseif($status==='submitted') <span class="rc-badge-warning text-[9px]">DIKIRIM</span>
                            @else <span class="rc-badge-neutral text-[9px]">MENUNGGU</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($status==='submitted')
                                <button class="rc-btn-primary text-[9px] py-1 px-3">Terima bukti</button>
                            @elseif($status==='missing')
                                <span class="text-xs text-[#9CA3AF]">Tunggu unggahan</span>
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

    {{-- Warning & Mentor notes --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-[#FEF2F2] border border-[#FCA5A5] rounded-xl px-5 py-4">
            <p class="text-sm font-bold text-[#991B1B] mb-1">⚠ Perhatian</p>
            <p class="text-xs text-[#B91C1C]">Hak admin penuh <strong>tidak diberikan</strong> sebelum Tahap 3 lulus verifikasi. Gate akses terbuka otomatis setelah atasan menandai semua bukti tahap "Diterima".</p>
        </div>
        <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl px-5 py-4">
            <p class="text-sm font-bold text-[#1E40AF] mb-1">Mentor & Dukungan Eksternal</p>
            <p class="text-xs text-[#1D4ED8] mb-2">Tahap 2: Magang singkat DSTI UNPAD dijadwalkan Januari 2027 (bila memungkinkan)</p>
            <p class="text-xs text-[#1D4ED8]">Tahap 4: Bila RC3ID membiayai sertifikasi, perjanjian ikatan dinas tertulis dibuat sebelum pendaftaran</p>
        </div>
    </div>

</x-layouts.app>
