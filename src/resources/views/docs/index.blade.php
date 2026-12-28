<x-layouts.app title="Documentation" subtitle="Status dokumentasi sistem utama · diperbarui saat rilis · target 100% coverage">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">+ Tambah dokumen</button>
    </x-slot>

    {{-- Coverage summary --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Coverage keseluruhan</p>
            <p class="text-3xl font-extrabold text-[#B45309]">80%</p>
            <div class="w-full bg-[#E5E7EB] rounded-full h-2 mt-2">
                <div class="bg-[#F59E0B] h-2 rounded-full" style="width:80%"></div>
            </div>
            <p class="text-xs text-[#92400E] mt-1">Target: 100% · Kurang: 1 sistem</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Sistem terdokumentasi</p>
            <p class="text-3xl font-extrabold text-[#166534]">4 / 5</p>
            <p class="text-xs text-[#9CA3AF] mt-2">Semua sistem utama</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Diperbarui bulan ini</p>
            <p class="text-3xl font-extrabold text-[#0F766E]">3</p>
            <p class="text-xs text-[#9CA3AF] mt-2">Setelah rilis v2.3 & v2.4</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">KPI Dokumentasi</p>
            <p class="text-3xl font-extrabold text-[#B45309]">80%</p>
            <span class="rc-badge-warning text-[9px] mt-1">ACTION NEEDED</span>
        </div>
    </div>

    {{-- Systems docs table --}}
    <div class="rc-card overflow-hidden mb-5">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <h2 class="text-sm font-bold text-[#0F766E]">Status Dokumentasi Sistem Utama</h2>
            <p class="text-xs text-[#9CA3AF]">Update README/arsitektur di sini → KPI Docs otomatis naik</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Tipe dokumen</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Terakhir diperbarui</th>
                    <th class="text-left px-4 py-3">Rilis terkait</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach([
                    ['Career RC3ID / ATS','README, API docs, skema DB','ok','18 Des 2026','v2.3'],
                    ['rc3id.unpad.ac.id','README, panduan deploy, arsitektur','ok','15 Des 2026','v2.3'],
                    ['SiGaP TB Portal','README, panduan admin, arsitektur','outdated','5 Okt 2026','v1.8'],
                    ['Aplikasi internal RC3ID','README','ok','10 Nov 2026','v1.9'],
                    ['API integrasi (Google, MCP)','Dokumentasi endpoint, contoh request','ok','12 Des 2026','v2.3'],
                ] as [$sys,$type,$status,$updated,$release])
                <tr @class(['hover:bg-[#F9FAFB]','bg-[#FEF2F2]'=>$status==='outdated'])>
                    <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $sys }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $type }}</td>
                    <td class="px-4 py-3">
                        @if($status==='ok')
                            <span class="rc-badge-success text-[9px]">TERKINI ✓</span>
                        @else
                            <span class="rc-badge-danger text-[9px]">PERLU UPDATE</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs {{ $status==='outdated' ? 'text-[#DC2626] font-bold' : 'text-[#374151]' }}">{{ $updated }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $release }}</td>
                    <td class="px-4 py-3">
                        @if($status==='outdated')
                            <button class="rc-btn-primary text-[9px] py-1 px-3">Update sekarang</button>
                        @else
                            <button class="text-xs text-[#0F766E] hover:underline">Edit</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 bg-[#FEF3C7] border-t border-[#F59E0B]">
            <p class="text-xs text-[#92400E] font-semibold">⚠ Aksi diperlukan: README SiGaP TB portal belum diperbarui sejak Oktober. Update ini akan menaikkan KPI Dokumentasi dari 80% → 100%.</p>
        </div>
    </div>

    {{-- Release docs checklist --}}
    <div class="rc-card p-5">
        <h2 class="text-sm font-bold text-[#0F766E] mb-4">Checklist Dokumentasi Per Rilis</h2>
        <p class="text-xs text-[#6B7280] mb-4">Setiap kali rilis, langkah "Update status dokumentasi" di pipeline rilis otomatis membuka checklist ini</p>
        <div class="grid grid-cols-2 gap-3">
            @foreach([
                ['README diperbarui sesuai fitur baru','done'],
                ['Skema database diperbarui bila ada migrasi','done'],
                ['Dokumentasi API diperbarui bila ada endpoint baru','done'],
                ['Panduan deploy / runbook diperbarui','todo'],
                ['Arsitektur sistem diperbarui bila ada perubahan infra','todo'],
                ['Catatan rilis ditulis di CHANGELOG','done'],
            ] as [$item,$state])
            <div @class([
                'flex items-center gap-3 rounded-lg px-4 py-3',
                'bg-[#ECFDF5]' => $state==='done',
                'bg-[#F9FAFB] border border-[#E5E7EB]' => $state==='todo',
            ])>
                <span @class([
                    'w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0',
                    'bg-[#166534] text-white' => $state==='done',
                    'bg-[#E5E7EB] text-[#9CA3AF]' => $state==='todo',
                ])>{{ $state==='done' ? '✓' : '○' }}</span>
                <span class="text-xs {{ $state==='done' ? 'text-[#166534]' : 'text-[#9CA3AF]' }}">{{ $item }}</span>
            </div>
            @endforeach
        </div>
    </div>

</x-layouts.app>
