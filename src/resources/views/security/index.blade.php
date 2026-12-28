<x-layouts.app title="Security Queue" subtitle="Antrean kerentanan · tutup kritis ≤7 hari · log akses data produksi">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">+ Tambah temuan</button>
    </x-slot>

    {{-- Summary tiles --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#FEE2E2] flex items-center justify-center text-2xl font-extrabold text-[#DC2626]">2</div>
            <div>
                <p class="text-sm font-bold text-[#991B1B]">Kritis open</p>
                <p class="text-xs text-[#B91C1C]">Harus tutup ≤7 hari</p>
            </div>
        </div>
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#FEF3C7] flex items-center justify-center text-2xl font-extrabold text-[#92400E]">3</div>
            <div>
                <p class="text-sm font-bold text-[#92400E]">Tinggi open</p>
                <p class="text-xs text-[#92400E]">Prioritas berikutnya</p>
            </div>
        </div>
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#ECFDF5] flex items-center justify-center text-2xl font-extrabold text-[#166534]">5.2</div>
            <div>
                <p class="text-sm font-bold text-[#166534]">Rata-rata tutup</p>
                <p class="text-xs text-[#166534]">Kritis/tinggi · target ≤7 hari ✓</p>
            </div>
        </div>
        <div class="rc-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EFF6FF] flex items-center justify-center text-2xl font-extrabold text-[#1E40AF]">12</div>
            <div>
                <p class="text-sm font-bold text-[#1E40AF]">Total bulan ini</p>
                <p class="text-xs text-[#1E40AF]">Semua tingkat</p>
            </div>
        </div>
    </div>

    {{-- Vulnerability register --}}
    <div class="rc-card overflow-hidden mb-6">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <h2 class="text-sm font-bold text-[#0F766E]">Register Kerentanan</h2>
            <div class="flex gap-2">
                @foreach(['Semua tingkat ▾','Semua sistem ▾','Semua status ▾'] as $f)
                <button class="border border-[#E5E7EB] rounded-lg px-3 py-1.5 text-xs text-[#374151] hover:border-[#0F766E]">{{ $f }}</button>
                @endforeach
            </div>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Temuan</th>
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Tingkat</th>
                    <th class="text-left px-4 py-3">Ditemukan</th>
                    <th class="text-left px-4 py-3">Umur</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Ditugaskan</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @php
                $vulns = [
                    ['XSS reflektif di form pelamar ATS','ATS','critical','18 Des','4 hari','open','Fitrah'],
                    ['SQL injection potensi di filter tiket','Career RC3ID','critical','19 Des','3 hari','open','Fitrah'],
                    ['Dependensi lodash versi lama','Career RC3ID','high','20 Des','2 hari','open','Fitrah'],
                    ['Rate limiting belum aktif di API','rc3id.ac.id','high','21 Des','1 hari','in_progress','Fitrah'],
                    ['Error log terlalu verbose (expose stack trace)','SiGaP TB','high','15 Des','7 hari','in_progress','Fitrah'],
                    ['CSRF token tidak divalidasi endpoint download','SiGaP TB','medium','15 Des','7 hari','in_progress','Fitrah'],
                    ['Log error terlalu verbose di console','rc3id.ac.id','low','10 Des','12 hari','closed','Fitrah'],
                    ['Header X-Frame-Options tidak diset','SiGaP TB','low','5 Des','17 hari','closed','Fitrah'],
                ];
                $levelColor = ['critical'=>'rc-badge-danger','high'=>'rc-badge-warning','medium'=>'rc-badge-info','low'=>'rc-badge-neutral'];
                $levelLabel = ['critical'=>'KRITIS','high'=>'TINGGI','medium'=>'SEDANG','low'=>'RENDAH'];
                @endphp

                @foreach($vulns as [$finding,$sys,$level,$found,$age,$status,$person])
                @php
                    $isOverdue = in_array($level,['critical','high']) && $status!=='closed' && (int)$age > 7;
                    $isUrgent  = in_array($level,['critical']) && $status!=='closed';
                @endphp
                <tr @class(['hover:bg-[#F9FAFB]','bg-[#FEF2F2]'=>$isUrgent])>
                    <td class="px-4 py-3 text-xs font-semibold text-[#1F2937] max-w-xs">{{ $finding }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $sys }}</td>
                    <td class="px-4 py-3">
                        <span class="{{ $levelColor[$level] }} rc-badge text-[9px]">{{ $levelLabel[$level] }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $found }}</td>
                    <td class="px-4 py-3 text-xs font-bold {{ $isUrgent ? 'text-[#DC2626]' : ($isOverdue ? 'text-[#F59E0B]' : 'text-[#374151]') }}">
                        {{ $age }} @if($isUrgent) ⚠ @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($status==='open') <span class="rc-badge-danger text-[9px]">OPEN</span>
                        @elseif($status==='in_progress') <span class="rc-badge-warning text-[9px]">IN PROGRESS</span>
                        @else <span class="rc-badge-success text-[9px]">CLOSED ✓</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $person }}</td>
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
        <p class="text-[10px] text-[#9CA3AF] px-4 py-3">Umur dihitung otomatis dari tanggal temuan · KPI "kerentanan kritis ≤7 hari" diisi dari tabel ini</p>
    </div>

    {{-- Production access log --}}
    <div class="rc-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <div>
                <h2 class="text-sm font-bold text-[#0F766E]">Log Akses Data Produksi</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Dicatat saat akses dilakukan · kepatuhan UU 27/2022 PDP · least privilege</p>
            </div>
            <button class="rc-btn-outline text-xs py-2">+ Catat akses</button>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Waktu</th>
                    <th class="text-left px-4 py-3">Siapa</th>
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Keperluan</th>
                    <th class="text-left px-4 py-3">Disetujui</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach([
                    ['22 Des 09.00','Fitrah','Database ATS','Deploy patch XSS reflektif','Koord. IT'],
                    ['20 Des 14.30','Fitrah','Database Career','Uji restore backup bulanan','Koord. IT'],
                    ['18 Des 11.00','Fitrah','File storage','Deploy rilis v2.3','Koord. IT'],
                    ['15 Des 10.15','Fitrah','Database SiGaP TB','Migrasi skema tabel dokumen','Koord. IT'],
                ] as [$time,$who,$sys,$reason,$approver])
                <tr class="hover:bg-[#F9FAFB]">
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $time }}</td>
                    <td class="px-4 py-3 text-xs font-semibold text-[#374151]">{{ $who }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $sys }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $reason }}</td>
                    <td class="px-4 py-3 text-xs text-[#166534] font-semibold">{{ $approver }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-layouts.app>
