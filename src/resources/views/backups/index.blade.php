<x-layouts.app title="Backups" subtitle="Jadwal backup, uji pemulihan triwulanan, dan verifikasi integritas data">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">▶ Jalankan uji restore</button>
    </x-slot>

    {{-- Summary tiles --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        @foreach([
            ['Backup aktif','3 sistem','Harian & mingguan','success'],
            ['Restore test terakhir','12 Nov 2026','Semua lulus ✓','success'],
            ['Restore test berikutnya','Feb 2027','Triwulanan','info'],
            ['KPI Backup','Lulus','1× per triwulan · target ✓','success'],
        ] as [$label,$value,$sub,$type])
        @php
        $colors = ['success'=>['bg-[#ECFDF5]','text-[#166534]'],'info'=>['bg-[#EFF6FF]','text-[#1E40AF]']];
        [$bg,$tc] = $colors[$type];
        @endphp
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">{{ $label }}</p>
            <p class="text-xl font-extrabold {{ $tc }} mb-1">{{ $value }}</p>
            <p class="text-xs text-[#9CA3AF]">{{ $sub }}</p>
        </div>
        @endforeach
    </div>

    {{-- Backup schedule per system --}}
    <div class="rc-card p-5 mb-5">
        <h2 class="text-sm font-bold text-[#0F766E] mb-4">Jadwal & Status Backup Per Sistem</h2>
        <div class="grid grid-cols-3 gap-4">
            @foreach([
                ['Database Career RC3ID','Harian 02.00','22 Des 02.00','Sukses','Feb 2027','ok'],
                ['Database SiGaP TB','Harian 02.15','22 Des 02.15','Sukses','Feb 2027','ok'],
                ['File storage rc3id.ac.id','Mingguan Senin 03.00','20 Des 03.00','Sukses','Feb 2027','ok'],
            ] as [$name,$schedule,$last,$result,$nextTest,$status])
            <div class="bg-[#F9FAFB] border border-[#E5E7EB] rounded-xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A]"></span>
                    <p class="text-sm font-bold text-[#1F2937]">{{ $name }}</p>
                </div>
                <div class="space-y-1.5 text-xs text-[#374151]">
                    <div class="flex justify-between">
                        <span class="text-[#6B7280]">Frekuensi</span>
                        <span class="font-semibold">{{ $schedule }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#6B7280]">Backup terakhir</span>
                        <span class="font-semibold text-[#166534]">{{ $last }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#6B7280]">Hasil</span>
                        <span class="rc-badge-success text-[9px]">{{ $result }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#6B7280]">Uji restore berikutnya</span>
                        <span class="font-semibold">{{ $nextTest }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Restore test history --}}
    <div class="rc-card overflow-hidden mb-5">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <div>
                <h2 class="text-sm font-bold text-[#0F766E]">Riwayat Uji Pemulihan (Restore Test)</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Wajib 1× per triwulan · hasil otomatis masuk KPI backup</p>
            </div>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Hasil</th>
                    <th class="text-left px-4 py-3">Durasi restore</th>
                    <th class="text-left px-4 py-3">Dikerjakan</th>
                    <th class="text-left px-4 py-3">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach([
                    ['12 Nov 2026','Database Career RC3ID','Lulus','4m 12s','Fitrah','Semua tabel verified, 0 error'],
                    ['12 Nov 2026','Database SiGaP TB','Lulus','2m 48s','Fitrah','Semua tabel verified, 0 error'],
                    ['12 Nov 2026','File storage rc3id.ac.id','Lulus','8m 03s','Fitrah','File count match, checksum OK'],
                    ['15 Agu 2026','Database Career RC3ID','Lulus','4m 55s','Fitrah','—'],
                    ['15 Agu 2026','Database SiGaP TB','Lulus','3m 02s','Fitrah','—'],
                    ['15 Agu 2026','File storage rc3id.ac.id','Lulus','9m 11s','Fitrah','—'],
                ] as [$date,$sys,$result,$dur,$by,$note])
                <tr class="hover:bg-[#F9FAFB]">
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $date }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $sys }}</td>
                    <td class="px-4 py-3"><span class="rc-badge-success text-[9px]">{{ $result }}</span></td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $dur }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $by }}</td>
                    <td class="px-4 py-3 text-xs text-[#9CA3AF]">{{ $note }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p class="text-[10px] text-[#9CA3AF] px-4 py-3">Kolom "Hasil" otomatis mengisi KPI backup di dashboard HR — tidak ada form terpisah</p>
    </div>

    {{-- Runbook --}}
    <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl px-5 py-4">
        <p class="text-sm font-bold text-[#1E40AF] mb-2">Runbook Pemulihan Backup</p>
        <div class="grid grid-cols-3 gap-4 text-xs text-[#1D4ED8]">
            <div>
                <p class="font-bold mb-1">1. Siapkan environment</p>
                <p>Pastikan staging server aktif · Konfirmasi dengan atasan sebelum restore ke produksi</p>
            </div>
            <div>
                <p class="font-bold mb-1">2. Jalankan restore</p>
                <p>Gunakan backup file terbaru · Verifikasi checksum · Jalankan migrasi bila perlu</p>
            </div>
            <div>
                <p class="font-bold mb-1">3. Verifikasi & catat</p>
                <p>Hitung jumlah baris tabel utama · Screenshot hasil · Catat di tabel di atas</p>
            </div>
        </div>
    </div>

</x-layouts.app>
